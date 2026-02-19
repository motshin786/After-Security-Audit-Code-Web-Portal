<?php
/**
 * Template Name: Consultation Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header('inner'); 
$title_id=$Post->ID;
$page_id =27;
$title_data=get_page($title_id);
$title = $title_data->post_title;
$content = $title_data->post_content;
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID) );
$ccsg_program_content= get_post_meta($page_id, 'ccsg_program_content', TRUE);
$ccsg_program_image = get_field('ccsg_program_image',$page_id );
$ccsg_program_image_second = get_field('ccsg_program_image_second',$page_id );
$nulp_content= get_post_meta($page_id, 'nulp_content', TRUE);
$NULPImage = get_field('NULP-Image',$page_id );
$nudm_consultation_heading= get_post_meta($page_id, 'nudm_consultation_heading', TRUE);
$nudm_consultation_content= get_post_meta($page_id, 'nudm_consultation_content', TRUE);
$NUDMImage = get_field('NUDM-Image',$page_id );
?>

<div class="wpb_column vc_column_container vc_col-sm-12">
<div class="vc_column-inner">
<div class="wpb_wrapper">
<div class="vc_empty_space" style="height: 80px"><span class="vc_empty_space_inner"></span></div>
<div class="wpb_text_column wpb_content_element ">
<div class="wpb_wrapper">
<div class="content">
<h1><?php echo $title ;?></h1>
<?php echo  strip_tags($content, "<p><strong><h4></span><hr>");?>
<p style="border-top:1px solid #000; height: 1px; width: 100%;float: left;">&nbsp;</p>
<br/>
<div class="wpb_column vc_column_container vc_col-sm-12">
<div class="wpb_column vc_column_container vc_col-sm-7" style="padding: 0px;">
<?php echo  strip_tags($ccsg_program_content, "<p><strong><h4></span><h3><img><div><figure><h5><a>");?>
</div>
<div class="wpb_column vc_column_container vc_col-sm-5" style="padding: 20px;">
	<img src="<?php echo $ccsg_program_image['url'] ; ?>" style="border-radius: 10px;max-width: 80%;float:right;padding: 10px;">	
	<img src="<?php echo $ccsg_program_image_second['url'] ; ?>" style="border-radius: 10px;float:right; padding: 10px;margin-top: 30px;">	

</div>
</div>
<p style="border-top:1px solid #000; height: 1px; width: 100%;float: left;">&nbsp;</p>
<br/>
<h3>States Responsive to CCSG Program</h3>
<?php echo do_shortcode( '[logo-showcase id="357" title="States responsive to CCSG Program"]' ); ?>

<br/>
</div>
<p style="border-top:1px solid #000; height: 1px; width: 100%;float: left;">&nbsp;</p>

<div class="wpb_column vc_column_container vc_col-sm-12">
<div class="wpb_column vc_column_container vc_col-sm-7" style="padding: 20px;">
<?php echo  strip_tags($nulp_content, "<p><strong><h4></span><h3><img><div><figure><h5><a><b>");?>
</div>
<div class="wpb_column vc_column_container vc_col-sm-5" style="padding: 20px;">
<img src="<?php echo $NULPImage['url'] ; ?>" style="border-radius: 10px;">	
</div>
</div>

<p style="border-top:1px solid #000; height: 1px; width: 100%;float: left; margin-top: 20px;">&nbsp;</p>
<br/>
<h3>Cities engaged during City Prepared Survey</h3>
<?php echo do_shortcode( '[logo-showcase id="366" title="Cities engaged"]' ); ?>

<br/>
<br/>
<p style="border-top:1px solid #000; height: 1px; width: 100%;float: left;">&nbsp;</p>

<div class="wpb_column vc_column_container vc_col-sm-12">
<div class="wpb_column vc_column_container vc_col-sm-6" style="padding: 20px;">
<h3 style="margin-bottom: 20px;"><b><?php echo  $nudm_consultation_heading ;?></b></h3>
<?php echo  strip_tags($nudm_consultation_content, "<p><strong><h4></span><h3><img><div><figure><h5><a><ul><li>");?>
</div>
<div class="wpb_column vc_column_container vc_col-sm-6" style="padding: 0px;">
<img src="<?php echo $NUDMImage['url'] ; ?>" style="border-radius: 10px;">	
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<p>&nbsp;</p>
<?php
get_footer();
