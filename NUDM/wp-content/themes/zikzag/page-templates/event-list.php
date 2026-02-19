<?php
/**
* Template Name: Event List Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
get_header('inner'); 
$title_id=$Post->ID;
$title_data=get_page($title_id);
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID) );

$image_id = get_post_thumbnail_id($post->ID);
$image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true);
$image_title = get_the_title($image_id);
if($image_alt !='')
{
	$img_title = $image_alt;
	
}
else if($image_title !='')
{
	 $img_title = $image_title;
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<section class="elementor-section elementor-inner-section elementor-element elementor-element-f791ea2 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="f791ea2" data-element_type="section">
	<div class="elementor-container" style="display: block;">
	

	<h2 style="color: #154360; font-size: 30px;
"><?php echo $title_data=$post->post_title ;?></h2>

		

		<div class="wpb_column vc_column_container vc_col-sm-12">
			<div class="vc_column-inner">
				<div class="wpb_wrapper">
					<div class="vc_empty_space" style="height: 80px"><span class="vc_empty_space_inner"></span></div>
					<div class="wpb_text_column wpb_content_element ">
						<div class="wpb_wrapper">
							<div class="content" style="width: 100%;float: left;display: block;">


   
<table class="table table-bordered">
   <thead>
   <?php if (get_locale() == 'hi_IN') { ?>
    <tr>
        <th><b>क्रम संख्या</b></th>
        <th><b>शीर्षक</b></th>
		<th><b>प्रारूप</b></th>
		<th><b>आकार</b></th>
		<th><b>प्रकाशित तिथि<br/>(DD-MM-YYYY)</b></th>
		<th><b>दस्तावेज़/यूआरएल</b></th>
      </tr>
   <?php } else {  ?>
    <tr>
        <th><b>Serial No.</b></th>
        <th><b>Title</b></th>
		<th><b>Type</b></th>
		<th><b>Size</b></th>
		<th><b>Date Published<br/>(DD-MM-YYYY)</b></th>
		<th><b>Document URL</b></th>
      </tr>
   <?php }  ?>
     
</thead>
<tbody>
<?php $paged = (get_query_var('paged')) ? get_query_var('paged') : 1; ?>
<?php $args=array('post_type' =>'events','orderby' => 'date',  'order' => 'DESC', 'paged' => $paged, 'posts_per_page' => '-1','post_status'=>'publish');
                     query_posts( $args );
                     $i=1;
					while ( have_posts() ) : the_post();
					//$content = apply_filters('the_content', $post->post_content);
					//$title = apply_filters('the_title', $post->post_title);
					$document_title= get_post_meta($post->ID,'documents_title',true);
					$documents_url= get_field('external_link',$post->ID);
					$date_modified=get_post_meta($post->ID,'date',true);
					$date_modifieds = date('d/m/Y', strtotime($date_modified));
					
				
				    $bytes =  do_shortcode('[filesize]'.$documents_url['url'].'[/filesize]');	
				    $customurl = get_field($post->ID,'external_link',true);
			    	$ext = pathinfo($documents_url['url'], PATHINFO_EXTENSION);
					 
					
					

				 	?>
<tr>
<td><?php echo $i ?></td>
<td style="text-transform: capitalize;"><?php echo $document_title; ?></td>
<td style="text-transform: capitalize;"><?php if($ext=="pdf") { echo $ext ; } else { echo 'NA'; } ?></td>
<td><?php if($ext=="pdf") { echo $bytes ; } else { echo 'NA'; } ?></td>
<td><?php echo $date_modifieds ?></td>

<td>
<?php if($ext=="pdf") {?>
<a href="<?php echo $documents_url['url']; ?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-file-pdf-o" style="font-size:24px"></i></a>
<?php } else { ?>
<a href="<?php echo $documents_url['url']; ?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-external-link" style="font-size:24px"></i></a>
<?php }  ?>


</td>
</tr>
  <?php $i++; endwhile;?>
<?php wp_reset_query(); ?> 

</tbody>
</table> 
<br/><br/><div style="padding:13px 0 0 0; float:left;">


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
