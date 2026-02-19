<?php
/**
 * Template Name: Sandbox Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header('inner'); 
$title_id=$Post->ID;
$page_id =25;
$title_data=get_page($title_id);
$title = $title_data->post_title;
$content = $title_data->post_content;
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID) );
$main_sandbox_content= get_post_meta($page_id, 'main_sandbox_content', TRUE);
?>
<div class="wpb_column vc_column_container vc_col-sm-12">
<div class="vc_column-inner">
<div class="wpb_wrapper">
<div class="vc_empty_space" style="height: 80px"><span class="vc_empty_space_inner"></span></div>
<div class="wpb_text_column wpb_content_element ">
<div class="wpb_wrapper">
<div class="content">
<h1><?php echo $title ;?></h1>
<div class="wpb_column vc_column_container vc_col-sm-12">
<div class="wpb_column vc_column_container vc_col-sm-7">
	<?php echo  strip_tags($main_sandbox_content, "<p><strong><h4></span><strong><ul><li><a><i>"); ?>
</div>
<div class="wpb_column vc_column_container vc_col-sm-5" style="padding: 20px;">
<img src="<?php echo $feat_image ; ?>" style="border-radius: 10px;">	
</div>
</div>
<br/>
<?php echo  strip_tags($content, "<p><strong><h4></span><strong><ul><li><a>");?>
<br/><br/>

</div>
</div>
</div>
</div>
</div>
</div>



<?php
get_footer();
