<?php
/**
* Template Name: Standards Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
get_header('inner'); 
$title_id=$Post->ID;
$title_data=get_page($title_id);
$title = $title_data->post_title;
$content = $title_data->post_content;
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID) );
?>
<div class="wpb_column vc_column_container vc_col-sm-12">
<div class="vc_column-inner">
<div class="wpb_wrapper">
<div class="vc_empty_space" style="height: 80px"><span class="vc_empty_space_inner"></span></div>
<div class="wpb_text_column wpb_content_element ">
<div class="wpb_wrapper">
<div class="content">
	<h1 style="margin-bottom: 20px;"><?php echo $title ; ?></h1>
<?php echo  strip_tags($content, "<p><strong><h4></span><h3><h4><strong><span><ul><li><a><h2><b>");?>
</div>
</div>
</div>
</div>
</div>
</div>
<?php
get_footer();
