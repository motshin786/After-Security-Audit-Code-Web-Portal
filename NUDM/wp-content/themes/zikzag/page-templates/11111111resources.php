<?php
/**
 * Template Name: Resources-old Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); 
$title_id=$Post->ID;
$title_data=get_page($title_id);
$title = $title_data->post_title;
//$content = $title_data->post_content;
//$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID) );
$resources_page_id = 23;
$resources_standard= get_post_meta($resources_page_id, 'standard_heading', TRUE);
$resources_nuis= get_post_meta($resources_page_id, 'national_urban_innovation_stack_heading', TRUE);
$resources_nulp= get_post_meta($resources_page_id, 'national_urban_learning_platform_heading', TRUE);
$resources_iude= get_post_meta($resources_page_id, 'india_urban_data_exchange_heading', TRUE);
$resources_nugp= get_post_meta($resources_page_id, 'national_urban_governance_platform', TRUE);
?>
<style>
/*.zoom {
  padding: 30px;
  width: 300px;
  height: auto;
  margin: 0 auto;
} */
/*.zoom {
    width: 100%;
    border: 1px solid #ddd;
    border: 1px solid #ddd;
    box-shadow: 10px 10px 5px #888;
    border-radius: 10px;
    margin: 20px;
}*/
/*.zoom:hover {
  transform: scale(1.5); /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */
}	

</style>
<section class="elementor-section elementor-inner-section elementor-element elementor-element-f791ea2 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="f791ea2" data-element_type="section">
<div class="elementor-container" style="display: block;">

<div class="divmain">
<h1 class="heading-title">Standards</h1>
<?php  
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$args = array( 'post_type' => 'standards', 'posts_per_page' =>-1,'paged'=>$paged,'post_status' => 'publish' );
$loop = new WP_Query( $args );
while ( $loop->have_posts() ) : $loop->the_post(); 
$content = apply_filters('the_content', $post->post_content);
$title = apply_filters('the_title', $post->post_title);
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID));
$upload_pdf = get_field('upload_pdf', $post->ID);
$external_link = get_field('external_link', $post->ID);
$video_embed_section = get_field('video_embed_section', $post->ID);
$video_embed_link = get_field('video_embed_link', $post->ID);
?>
<div class="divmainleft">
<figure class="wpb_wrapper vc_figure">
<?php if($upload_pdf) { ?>
<a href="<?php echo $upload_pdf['url'];?>" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } elseif ($external_link) { ?>
<a href="<?php echo $external_link['url'];?>" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } else { ?>
<a href="<?php echo site_url() ?>/resources" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } ?>
<?php if ($feat_image) { ?>
<img style="width: 400px; height: 350px !important;" src="<?php echo $feat_image ; ?>" class="vc_single_image-img attachment-full" alt="" loading="lazy" srcset="<?php echo $feat_image ; ?> 400w, <?php echo $feat_image ; ?> 231w" sizes="(max-width: 400px) 100vw, 400px" />
<?php } elseif ($video_embed_section) { ?>
<?php echo $video_embed_section ;?>

<?php } else { ?>
<img style="width: 450px; height: 350px !important;" src="http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg" class="vc_single_image-img attachment-full" alt="" loading="lazy" srcset="http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg 400w, http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg 231w" sizes="(max-width: 400px) 100vw, 700px" />
<?php } ?>
</a>
</figure>
<h3><?php echo $title ;?></h3>
</div>
<?php endwhile; ?><?php wp_reset_query(); ?>	
</div>

<div class="divmain">
<h1 class="heading-title">National Urban Innovation Stack</h1>
<?php  
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$args = array( 'post_type' => 'nuis', 'posts_per_page' =>-1,'paged'=>$paged,'post_status' => 'publish' );
$loop = new WP_Query( $args );
while ( $loop->have_posts() ) : $loop->the_post(); 
$content = apply_filters('the_content', $post->post_content);
$title = apply_filters('the_title', $post->post_title);
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID));
$upload_pdf = get_field('upload_pdf', $post->ID);
$external_link = get_field('external_link', $post->ID);
$video_embed_section = get_field('video_embed_section', $post->ID);
$video_embed_link = get_field('video_embed_link', $post->ID);
?>
<div class="divmainleft">
<figure class="wpb_wrapper vc_figure">
<?php if($upload_pdf) { ?>
<a href="<?php echo $upload_pdf['url'];?>" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } elseif ($external_link) { ?>
<a href="<?php echo $external_link['url'];?>" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } else { ?>
<a href="<?php echo site_url() ?>/resources" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } ?>
<?php if ($feat_image) { ?>
<img style="width: 450px; height: 350px !important;" src="<?php echo $feat_image ; ?>" class="vc_single_image-img attachment-full" alt="" loading="lazy" srcset="<?php echo $feat_image ; ?> 400w, <?php echo $feat_image ; ?> 231w" sizes="(max-width: 400px) 100vw, 400px" />
<?php } elseif ($video_embed_section) { ?>
<?php echo $video_embed_section ;?>

<?php } else { ?>
<img style="width: 400px; height: 350px !important;" src="http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg" class="vc_single_image-img attachment-full" alt="" loading="lazy" srcset="http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg 400w, http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg 231w" sizes="(max-width: 400px) 100vw, 700px" />
<?php } ?>
</a>
</figure>
<h3><?php echo $title ;?></h3>
</div>
<?php endwhile; ?><?php wp_reset_query(); ?>	
</div>

<div class="divmain">
<h1 class="heading-title">National Urban Learning Platform</h1>
<?php  
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$args = array( 'post_type' => 'nulp', 'posts_per_page' =>-1,'paged'=>$paged,'post_status' => 'publish' );
$loop = new WP_Query( $args );
while ( $loop->have_posts() ) : $loop->the_post(); 
$content = apply_filters('the_content', $post->post_content);
$title = apply_filters('the_title', $post->post_title);
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID));
$upload_pdf = get_field('upload_pdf', $post->ID);
$external_link = get_field('external_link', $post->ID);
$video_embed_section = get_field('video_embed_section', $post->ID);
$video_embed_link = get_field('video_embed_link', $post->ID);
?>
<div class="divmainleft">
<figure class="wpb_wrapper vc_figure">
<?php if($upload_pdf) { ?>
<a href="<?php echo $upload_pdf['url'];?>" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } elseif ($external_link) { ?>
<a href="<?php echo $external_link['url'];?>" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } else { ?>
<a href="<?php echo site_url() ?>/resources" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } ?>
<?php if ($feat_image) { ?>
<img style="width: 450px; height: 350px !important;" src="<?php echo $feat_image ; ?>" class="vc_single_image-img attachment-full" alt="" loading="lazy" srcset="<?php echo $feat_image ; ?> 400w, <?php echo $feat_image ; ?> 231w" sizes="(max-width: 400px) 100vw, 400px" />
<?php } elseif ($video_embed_section) { ?>
<?php echo $video_embed_section ;?>

<?php } else { ?>
<img style="width: 400px; height: 350px !important;" src="http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg" class="vc_single_image-img attachment-full" alt="" loading="lazy" srcset="http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg 400w, http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg 231w" sizes="(max-width: 400px) 100vw, 700px" />
<?php } ?>
</a>
</figure>
<h3><?php echo $title ;?></h3>
</div>
<?php endwhile; ?><?php wp_reset_query(); ?>	
</div>

<div class="divmain">
<h1 class="heading-title">India Urban Data Exchange</h1>
<?php  
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$args = array( 'post_type' => 'nde', 'posts_per_page' =>-1,'paged'=>$paged,'post_status' => 'publish' );
$loop = new WP_Query( $args );
while ( $loop->have_posts() ) : $loop->the_post(); 
$content = apply_filters('the_content', $post->post_content);
$title = apply_filters('the_title', $post->post_title);
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID));
$upload_pdf = get_field('upload_pdf', $post->ID);
$external_link = get_field('external_link', $post->ID);
$video_embed_section = get_field('video_embed_section', $post->ID);
$video_embed_link = get_field('video_embed_link', $post->ID);
?>
<div class="divmainleft">
<figure class="wpb_wrapper vc_figure">
<?php if($upload_pdf) { ?>
<a href="<?php echo $upload_pdf['url'];?>" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } elseif ($external_link) { ?>
<a href="<?php echo $external_link['url'];?>" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } else { ?>
<a href="<?php echo site_url() ?>/resources" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } ?>
<?php if ($feat_image) { ?>
<img style="width: 400px; height: 350px !important;" src="<?php echo $feat_image ; ?>" class="vc_single_image-img attachment-full" alt="" loading="lazy" srcset="<?php echo $feat_image ; ?> 400w, <?php echo $feat_image ; ?> 231w" sizes="(max-width: 400px) 100vw, 400px" />
<?php } elseif ($video_embed_section) { ?>
<?php echo $video_embed_section ;?>

<?php } else { ?>
<img style="width: 450px; height: 350px !important;" src="http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg" class="vc_single_image-img attachment-full" alt="" loading="lazy" srcset="http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg 400w, http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg 231w" sizes="(max-width: 400px) 100vw, 700px" />
<?php } ?>
</a>
</figure>
<h3><?php echo $title ;?></h3>
</div>
<?php endwhile; ?><?php wp_reset_query(); ?>	
</div>

<div class="divmain">
<h1 class="heading-title">National Urban Governance Platform</h1>
<?php  
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$args = array( 'post_type' => 'nugp', 'posts_per_page' =>-1,'paged'=>$paged,'post_status' => 'publish' );
$loop = new WP_Query( $args );
while ( $loop->have_posts() ) : $loop->the_post(); 
$content = apply_filters('the_content', $post->post_content);
$title = apply_filters('the_title', $post->post_title);
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID));
$upload_pdf = get_field('upload_pdf', $post->ID);
$external_link = get_field('external_link', $post->ID);
$video_embed_section = get_field('video_embed_section', $post->ID);
$video_embed_link = get_field('video_embed_link', $post->ID);
?>
<div class="divmainleft" style="height: 500px;">
<figure class="wpb_wrapper vc_figure">
<?php if($upload_pdf) { ?>
<a href="<?php echo $upload_pdf['url'];?>" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } elseif ($external_link) { ?>
<a href="<?php echo $external_link['url'];?>" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } else { ?>
<a href="<?php echo site_url() ?>/resources" target="_blank" class="vc_single_image-wrapper   vc_box_border_grey">
<?php } ?>
<?php if ($feat_image) { ?>
<img style="width: 400px; height: 350px !important;" src="<?php echo $feat_image ; ?>" class="vc_single_image-img attachment-full" alt="" loading="lazy" srcset="<?php echo $feat_image ; ?> 400w, <?php echo $feat_image ; ?> 231w" sizes="(max-width: 400px) 100vw, 400px" />
<?php } elseif ($video_embed_section) { ?>
<?php echo $video_embed_section ;?>

<?php } else { ?>
<img style="width: 400px; height:500px !important;" src="http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg" class="vc_single_image-img attachment-full" alt="" loading="lazy" srcset="http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg 400w, http://localhost/nudm/wp-content/uploads/2023/07/no-image.jpg 231w" sizes="(max-width: 400px) 100vw, 700px" />
<?php } ?>
</a>
</figure>
<h3><?php echo $title ;?></h3>
</div>
<?php endwhile; ?><?php wp_reset_query(); ?>	
</div>

</div>
</section>
<?php
get_footer();
