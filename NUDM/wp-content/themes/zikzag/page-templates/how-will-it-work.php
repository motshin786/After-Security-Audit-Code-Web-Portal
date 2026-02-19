<?php
/**
 * Template Name: How will it work Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header('inner'); 
$title_id=$Post->ID;
$page_id=15;
$title_data=get_page($title_id);
$title = $title_data->post_title;
$content = $title_data->post_content;
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID) );
$director_image = get_field('director_image',$Post->ID );
$director_name = get_post_meta($page_id, 'director_name', TRUE);
$director_designation = get_post_meta($page_id, 'director_designation', TRUE);
$director_message = get_post_meta($page_id, 'director_message', TRUE);
$components_of_practice_main_heading = get_post_meta($page_id, 'components_of_practice_main_heading', TRUE);
$mission_governance_main_heading = get_post_meta($page_id, 'mission_governance_main_heading', TRUE);
$mission_governance_content_section = get_post_meta($page_id, 'mission_governance_content_section', TRUE);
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
					        
					        
					        <p><img class="alignnone wp-image-1475 size-full" src="<?php echo $feat_image ;?>"></p>

<div class="vc_row wpb_row vc_inner vc_row-fluid management"><div class="wpb_column vc_column_container vc_col-sm-12"><div class="vc_column-inner"><div class="wpb_wrapper">
<div class="wpb_text_column wpb_content_element  person-info">
<div class="wpb_wrapper">
<div class="main-wrapper">
<div class="image"><img loading="lazy" class="size-full wp-image-549" src="<?php echo $director_image ['url'];?>" alt="" srcset="<?php echo $director_image ['url'];?> 600w, <?php echo $director_image ['url'];?> 300w" sizes="(max-width: 600px) 100vw, 600px" width="600" height="400"></div>
<div class="info">
<h4><?php echo $director_name ;?></h4>
<p><?php echo$director_designation ;?></p>
</div>
</div>

</div>
</div>

<div class="wpb_text_column wpb_content_element  text-small text-box-custom">
<div class="wpb_wrapper">
<p><span style="font-weight: 400;"><?php echo $director_message ;?></span></p>

</div>
</div>
<div class="vc_empty_space" style="height: 32px"><span class="vc_empty_space_inner"></span></div></div></div></div></div>

<p>&nbsp;</p>

	<div class="wpb_text_column wpb_content_element " >
	<div class="wpb_wrapper">
<h4><span style="font-weight: 400;"><?php echo $components_of_practice_main_heading ;?></span></h4>
<h4></h4>
<table>
<tbody>
<tr>
<td><b>Initiatives</b></td>
<td><b>Components</b></td>
</tr>
<?php
$components_of_practice= get_field('components_of_practice');
if ( get_field('components_of_practice', $page_id) )
while(the_repeater_field('components_of_practice', $page_id) )
{
$initiatives= get_sub_field('initiatives');
$components= get_sub_field('components');
?>

<tr>
<td><b> <?php echo $initiatives ;?></b></td>
<td>
<?php echo $components ;?>
</td>
</tr>
<?php } ?><?php wp_reset_query();?> 
</tbody>
</table>
<h4><?php echo $mission_governance_main_heading ;?></h4>
<?php echo $mission_governance_content_section ;?>
</div>
	</div>

					      
					      
							</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
