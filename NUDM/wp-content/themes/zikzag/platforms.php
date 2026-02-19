<?php
/**
 * Template Name: Plaftform Page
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
	.main-title{
		color: #2d2d2d;
		text-align: center;
		text-transform: capitalize;
		padding: 0.5em 0;
	}

	.containers-inner{
		padding: 1em 0;
		float: left;
		width: 50%;
	}
	@media screen and (max-width: 640px){
		.containers-inner{
			display: block;
			width: 100%;
		}
	}

	@media screen and (min-width: 900px){
		.containers-inner{
			width: 49.33333%;
			padding: 2%;
		}
	}

	.containers-inner .title{
		color: #1a1a1a;
		text-align: center;
		margin-bottom: 10px;
	}

	.contents {
		position: relative;
		width: 100%;
		max-width: 100%;
		margin: auto;
		overflow: hidden;
	}

	.contents .contents-overlay {
		border-radius: 10px;
		background: rgba(0,0,0,0.7);
		position: absolute;
		height: 99%;
		width: 100%;
		left: 0;
		top: 0;
		bottom: 0;
		right: 0;
		opacity: 0;
		-webkit-transition: all 0.4s ease-in-out 0s;
		-moz-transition: all 0.4s ease-in-out 0s;
		transition: all 0.4s ease-in-out 0s;
	}

	.contents:hover .contents-overlay{
		opacity: 1;
	}

	.contents-image{
		width: 100%;
		border-radius: 10px;
	}

	.contents-details {

		position: absolute;
		text-align: center;
		padding-left: 1.5em;
		padding-right: 1.5em;
		width: 100%;
		top: 50%;
		left: 50%;
		opacity: 0;
		-webkit-transform: translate(-50%, -50%);
		-moz-transform: translate(-50%, -50%);
		transform: translate(-50%, -50%);
		-webkit-transition: all 0.3s ease-in-out 0s;
		-moz-transition: all 0.3s ease-in-out 0s;
		transition: all 0.3s ease-in-out 0s;
	}

	.contents:hover .contents-details{
		top: 50%;
		left: 50%;
		opacity: 1;
	}

	.contents-details h3{
		color: #fff;
		font-weight: 500;
		letter-spacing: 0.15em;
		margin-bottom: 0.5em;
		text-transform: uppercase;
		text-decoration: none;
	}

	.contents-details p{
		color: #fff;
		font-size: 1.0em;
		text-transform: capitalize;
		text-decoration: none;
		margin: 0;
		padding: 0;
	}

	.fadeIn-bottom{
		top: 80%;
	}

	a.visits {
		background-color: #fff;
		padding: 13px;
		font-size: 20px;
		text-transform: capitalize;
		text-decoration: none;
		border-radius: 5px;
		margin: 20px 0 10px 0;
		width: 100px;
		max-width: 100px;
	}

	.title{
		margin: 20px 0 20px 0;
	}
</style>

<section class="elementor-section elementor-inner-section elementor-element elementor-element-f791ea2 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="f791ea2" data-element_type="section">
	<div class="elementor-container" style="display: block;">
	
	<?php if (get_locale() == 'hi_IN') { ?>
	<h2 style="color: #2C84CA;">प्लेटफार्म</h2>
	<?php  } else { ?>
	<h2 style="color: #2C84CA;">Platforms</h2>
	<?php }  ?>
		

		<div class="wpb_column vc_column_container vc_col-sm-12">
			<div class="vc_column-inner">
				<div class="wpb_wrapper">
					<div class="vc_empty_space" style="height: 80px"><span class="vc_empty_space_inner"></span></div>
					<div class="wpb_text_column wpb_content_element ">
						<div class="wpb_wrapper">
							<div class="content">

								<?php
								$args = array(
								'post_type' => 'platforms',
								'posts_per_page' =>-1,'post_status' => 'publish',
								);
								$sliders = query_posts( $args );
								if (have_posts()) :
									foreach ($sliders as $key => $post) :
										//$content = apply_filters('the_content', $post->post_content);
										///$title = apply_filters('the_title', $post->post_title);
										///echo $feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID));
										$visit_link = get_field('visit_link', $post->ID);
								?>
								<div class="containers-inner">
									<div class="contents">
										<a href="<?php echo $visit_link['url']; ?>" target="_blank">
											<div class="contents-overlay"></div>
											<img class="contents-image" src="<?php echo  get_the_post_thumbnail_url(get_the_ID(), "full") ; ?>" alt="<?php echo $title ; ?>">
											<?php/// the_post_thumbnail('full'); ?>
											<div class="contents-details fadeIn-bottom">
												<h3 class="contents-title"><?php the_title() ; ?></h3>
												<p class="contents-text"><?php  the_content() ; ?> </p>
												<div class="visit"><br/>
													<a href="<?php echo $visit_link['url']; ?>"  target="_blank" class="visits">Visit</a></div>
											</div>
										</a>
									</div>
									<h5 class="title">
										<a href="<?php echo $visit_link['url']; ?>"  target="_blank"><?php the_title() ; ?></a></h5>
								</div>
								<?php
							endforeach; ?><?php wp_reset_query(); ?><?php
							endif; ?>


								<!--<h2>Coming Soon </h2>-->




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