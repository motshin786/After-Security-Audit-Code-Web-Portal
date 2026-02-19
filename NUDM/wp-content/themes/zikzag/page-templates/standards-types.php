<?php
/**
* Template Name: Standards Types Page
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
<style>
	#myInput {
		width: 100%;
		background-color: #ddd;
		color: #000;
		font-size: 20px;
		float: left;
		margin: 20px 0 20px 0;
	}
	.main{width: 100%;float: left; margin: 0;padding:0;display: table; position: relative; height: auto}
	.items_grids{
	width: 33%;
	float: left;
	margin: 0;
	padding: 0;
	display: table;
	position: relative;
	height: 300px;
	border-radius: 10px;
	}	
	
	
	.grid-container {
		display: grid;
		grid-template-columns: auto auto auto;
		background-color: yellow;
		padding: 10px;
	}
	.grid-item {
		background-color: blue;
		border: 1px solid red;
		padding: 20px;
		font-size: 30px;
		text-align: center;
	}
</style>


<section class="elementor-section elementor-inner-section elementor-element elementor-element-f791ea2 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="f791ea2" data-element_type="section">
<div class="elementor-container" style="display: block;">
	<h2 style="color: #2C84CA;"><?php the_title();?> </h2>

<div class="wpb_column vc_column_container vc_col-sm-12">
<input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search for States names.." title="Type in a States name">

<?php
$args = array(
'post_type' => 'standard',
'posts_per_page' =>-1,'post_status' => 'publish',
);
$standards = query_posts( $args );
if (have_posts()) :
foreach ($standards as $key => $poststandards) :
	$titles = get_field ('title', $poststandards->ID,);
$visit_link = get_field('external_link', $poststandards->ID);
?>		
<blockquote><?php echo $titles ; ?>.
<cite><a href="<?php echo $visit_link ;?>" target="_blank">Read More  &nbsp;<i aria-hidden="true" class="flaticon flaticon-next"></i></a></cite></blockquote>  
<?php endforeach; wp_reset_query(); ?><?php endif; ?>			
</div>
</div>
</section>
<?php
get_footer();