<?php
/**
 * Template Name: What is NUDM Page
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

 <div class="entry-content clear" itemprop="text">
	<div class="vc_row wpb_row vc_row-fluid page-spacing">
		<div class="wpb_column vc_column_container vc_col-sm-3">
			<div class="vc_column-inner">
				<div class="wpb_wrapper">
					<div id="about-us-menu" class="vc_wp_custommenu wpb_content_element">
						<div class="widget widget_nav_menu">
							<nav class="menu-about-us-container" aria-label="Menu">
							<?php wp_nav_menu( array( 'menu' => 'Sidebar-aboutus-menu', 'theme_location' => 'primary', 'menu_class' => 'menu', 'container' => '') ); ?>
								
							</nav>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="wpb_column vc_column_container vc_col-sm-9">
			<div class="vc_column-inner">
				<div class="wpb_wrapper">
					<div class="wpb_text_column wpb_content_element ">
						<div class="wpb_wrapper">
							<h1><?php echo $title ;?></h1>
					        <?php echo $content ;?>
					      
							</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
