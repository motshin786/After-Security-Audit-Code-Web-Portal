<?php
/**
 * Template Name: News List Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
 
get_header('inner'); 
// Get the current page/post details
$title_id = get_the_ID();
$title_data = get_the_title($title_id);
$feat_image = wp_get_attachment_url(get_post_thumbnail_id($title_id));

$image_id = get_post_thumbnail_id($title_id);
$image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
$image_title = get_the_title($image_id);
$img_title = !empty($image_alt) ? $image_alt : (!empty($image_title) ? $image_title : '');
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<section class="elementor-section elementor-inner-section elementor-element elementor-section-boxed elementor-section-height-default elementor-section-height-default">
    <div class="elementor-container" style="display: block;"><br/><br/>
        <h2 style="color: #154360; font-size: 30px;"><?php echo esc_html($title_data); ?></h2>

        <div class="wpb_column vc_column_container vc_col-sm-12">
            <div class="vc_column-inner">
                <div class="wpb_wrapper">
                    <div class="vc_empty_space" style="height: 80px"><span class="vc_empty_space_inner"></span></div>
                    <div class="wpb_text_column wpb_content_element ">
                        <div class="wpb_wrapper">
                            <div class="content" style="width: 100%; float: left; display: block;">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th><b>Serial No.</b></th>
                                            <th><b>Title</b></th>
                                            <th><b>Type</b></th>
                                            <th><b>Size</b></th>
                                            <th><b>Date Published<br/>(DD-MM-YYYY)</b></th>
                                            <th><b>Document URL</b></th>
                                        </tr>
                                    </thead>
                               <tbody>
    <?php
    // Define query arguments
    $args = [
        'post_type' => 'news',
        'orderby' => 'date',
        'order' => 'DESC',
        'posts_per_page' => -1,
        'post_status' => 'publish',
    ];

    // Get posts based on arguments
    $news_posts = get_posts($args);
    $i = 1;

    if (!empty($news_posts)) :
        foreach ($news_posts as $post) :
            // Get metadata and fields
            $document_title = get_post_meta($post->ID, 'documents_title', true);
            $documents_url = get_field('external_link', $post->ID);
            $date_modified = get_post_meta($post->ID, 'date', true);
            $date_modifieds = !empty($date_modified) ? date('d-m-Y', strtotime($date_modified)) : 'N/A';

            // Handle file size and type
            $bytes = 'N/A';
            $ext = 'N/A';

            if (!empty($documents_url['url'])) {
                // Extract file extension
                $ext = pathinfo($documents_url['url'], PATHINFO_EXTENSION);

                // Convert URL to local path for file size calculation
                $file_path = str_replace(home_url('/'), ABSPATH, $documents_url['url']);

                // Check if file exists and calculate size
                if (file_exists($file_path)) {
                    $bytes = format_file_size(filesize($file_path)); // Use helper to format file size
                } else {
                    $bytes = 'File not found on server';
                }
            }
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td style="text-transform: capitalize;"><?php echo esc_html($document_title); ?></td>
                <td style="text-transform: capitalize;"><?php echo $ext === "pdf" ? $ext : 'NA'; ?></td>
                <td><?php echo $ext === "pdf" ? esc_html($bytes) : 'NA'; ?></td>
                <td><?php echo esc_html($date_modifieds); ?></td>
                <td>
                    <?php if (!empty($documents_url['url'])) { ?>
                        <a href="<?php echo esc_url($documents_url['url']); ?>" target="_blank" rel="noopener noreferrer">
                            <i class="fa fa-external-link" style="font-size:24px"></i>
                        </a>
                    <?php } else { ?>
                        N/A
                    <?php } ?>
                </td>
            </tr>
            <?php
            $i++;
        endforeach;
    else :
        echo '<tr><td colspan="6">No news found.</td></tr>';
    endif;

    // Helper function to format file size
    function format_file_size($bytes) {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            return $bytes . ' bytes';
        } elseif ($bytes == 1) {
            return '1 byte';
        } else {
            return 'N/A';
        }
    }
    ?>
</tbody>

                                </table>
                                <br /><br />
                                <div style="padding:13px 0 0 0; float:left;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
get_footer();
