<?php
/**
 * Template Name: Why Nudm Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header('inner'); 
$title_id=$Post->ID;
$page_id = 10;
$title_data=get_page($title_id);
$title = $title_data->post_title;
$content = $title_data->post_content;
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID) );
$urban_challenge_image = get_field('urban_challenge_image',$Post->ID );
$urbanzation_image = get_field('urbanzation_image',$Post->ID );
$urbanzation_content = get_post_meta($page_id, 'urbanzation_content', TRUE);
$inherent_problem_image = get_field('inherent_problem_image',$Post->ID );
$digital_infrastrure = get_field('digital_infrastrure',$Post->ID );
$impact_at_speed_image = get_field('impact_at_speed_image',$Post->ID );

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
					        <p><img class="alignnone wp-image-1475 size-full" src="<?php echo $urban_challenge_image['url'] ;?>"></p>
					      
					        <p><img class="alignnone wp-image-1475 size-full" src="<?php echo $urbanzation_image['url'] ;?>"></p>
					   
					     
			<p style="text-align: justify;"><span style="font-weight: 400;"><?php echo $urbanzation_content ;?></span></p
					      
					        <p><img class="alignnone wp-image-1475 size-full" src="<?php echo $inherent_problem_image['url'] ;?>"></p>
					        <p><img class="alignnone wp-image-1475 size-full" src="<?php echo $digital_infrastrure['url'] ;?>"></p>
					   
					        <p><img class="alignnone wp-image-1475 size-full" src="<?php echo $impact_at_speed_image['url'] ;?>"></p>
							</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
