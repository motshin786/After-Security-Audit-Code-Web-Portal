<?php
/**
 * Template Name: Ecosystem Page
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
<h1><?php echo $title ;?></h1>
<?php echo  strip_tags($content, "<p><strong><h4></span>");?>
<br/>
<br/>
<h3 class="govt" style="font-weight: 400;">Goverment</h3>
<?php echo do_shortcode( '[logo-showcase id="226" title="Government Logo"]' ); ?>
<br/>
<h3 class="govt" style="font-weight: 400;">Industry</h3>
<?php echo do_shortcode( '[logo-showcase id="253" title="Industry Logo"]' ); ?>
<br/>
<h3 class="govt" style="font-weight: 400;">Academia</h3>
<?php echo do_shortcode( '[logo-showcase id="267" title="Academia Logo"]' ); ?>
<br/>
<h3 class="govt" style="font-weight: 400;">Civil Society</h3>
<?php echo do_shortcode( '[logo-showcase id="281" title="Civil Society Logo"]' ); ?>
<br/>
<h3 class="govt" style="font-weight: 400;">Global Networks</h3>
<?php echo do_shortcode( '[logo-showcase id="305" title="Global Networks Logo"]' ); ?>
</div>
</div>
</div>
</div>
</div>
</div>
<?php
get_footer();
