<?php
/**
 * The Template for displaying all single posts
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
get_header('inner'); 
$title_id=$Post->ID;
$title_data=get_page($title_id);
$title = $title_data->post_title;
?>
<style>
.blog-post_text p {text-align: justify;}
</style>
<div class="wpb_column vc_column_container vc_col-sm-12">
<div class="vc_column-inner">
<div class="wpb_wrapper">
<div class="wpb_text_column wpb_content_element ">
<div class="wpb_wrapper">
<div class="content" style="margin-left: 50px; margin-right: 50px; margin-top: 50px;">
<!--<h3 class="dbl__title-wrapper"><span class="dbl__title" style="margin-top: 50px; color: #154360; font-size: 30px; margin-left: 25px;">Blog</span></h3>-->
<div class="vc_empty_space" style="height: 20px"><span class="vc_empty_space_inner"></span></div>
<div class="row sidebar_right">
    <div id="main-content" class="wgl_col-9">
    
    
<div data-elementor-type="wp-page" data-elementor-id="27" class="elementor elementor-27">
<section class="elementor-section elementor-top-section elementor-element elementor-element-c337597 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="c337597"
data-element_type="section">
<div class="elementor-container elementor-column-gap-default">
<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-0f5fb7a" data-id="0f5fb7a" data-element_type="column">
<div class="elementor-widget-wrap elementor-element-populated">
<div
class="elementor-element elementor-element-c94b300 elementor-widget elementor-widget-wgl-blog"
data-id="c94b300"
data-element_type="widget"
data-settings='{"blog_columns":"12"}'
data-widget_type="wgl-blog.default"
>
<div class="elementor-widget-container">
<section class="wgl_cpt_section">
<div class="blog-posts">
<div class="container-grid row blog_columns-1 grid blog-style-standard">
<?php   if (have_posts() ) while ( have_posts() ) : the_post() ;
			$category = get_the_category( $post->ID );
			$catname = $category[0]->cat_name;
		    $catid = get_cat_ID( $catname );
 
$content = apply_filters('the_content', $post->post_content);
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID) );
?>                                           
                                            
                                            
                                            
<div class="wgl_col-12 item">
<div class="blog-post format-standard-image">
<div class="blog-post_wrapper">
<?php if($feat_image=="") { ?>  <div class="blog-post_media">
<div class="blog-post_media_part">
<a href="<?php echo the_permalink();?>" class="blog-post_feature-link">
<img src="<?php echo site_url();?>/wp-content/uploads/2024/07/office-581127_1280-1.jpg" alt="<?php echo  the_title();?>" />
</a>
</div>
</div><?php } else { ?>
<div class="blog-post_media">
<div class="blog-post_media_part">
<img src="<?php echo $feat_image ;?>" alt="<?php echo  the_title();?>" />
</div>
</div>
<?php } ?>
<span class="post_date"><span><?php echo get_the_date("j");?></span> <?php echo get_the_date("F");?></span>
<span class="post_meta-categories">
<span><a href="<?php echo get_category_link(525) ;?>">Blogs</a></span>
</span>
<div class="blog-post_content">
<h3 class="blog-post_title"><?php echo  the_title();?></h3>
<div class="blog-post_text">
<?php echo $content;?>
</div>
<div class="blog-post_meta-wrap">
<a href="<?php echo get_category_link($catid) ;?>" class="button-read-more"><span class="read-more-arrow"></span>Go Back</a>
<div class="meta-info-wrap">
<div class="meta-wrapper">
<div class="sl-wrapper wgl-likes">


</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

<?php endwhile; ?><?php wp_reset_postdata() ?>

                                                
                                                
                                               
</div>
</div>
</section>
</div>
</div>
</div>
</div>
</div>
</section>
</div>
</div>

    
<div class="sidebar-container wgl_col-3">
<aside class="sidebar">


         
            <div id="search-2" class="widget zikzag_widget widget_search">
                <form role="search" method="get" action="https://wgl-dsites.net/zikzag/" class="search-form">
                    <input required="" type="text" id="search-form-6691000a1f4af" class="search-field" placeholder="Search …" value="" name="s" />
                    <input class="search-button" type="submit" value="Search" />
                    <i class="search__icon flaticon-search-3"></i>
                </form>
            </div>
            <div id="categories-2" class="widget zikzag_widget widget_categories">
                <div class="widget-title"><span class="widget-title_wrapper">Categories</span></div>
               <ul><?php $categories = get_categories( $args ); 
    $args = array(
    'type' => 'post',
    'exclude' => '20,1',
    'orderby' => 'name');	
    $posts = get_posts();
    $count = count($posts);				  
     $categories=get_categories($args);
  foreach($categories as $category) { 
  
?> 
        	<li class="cat-item cat-item-24"><?php echo '<a href="' . get_category_link( $category->term_id ) . '" title="' . sprintf( __( "View all posts in %s" ), $category->name ) . '" ' . '>' . $category->name.'</a> ';?><span class="post_count">(<?php echo $category->count ;?>)</span></li>
           <?php  } ?>
        </ul>
           
            </div>
            <div id="wgl-posts-2" class="widget zikzag_widget widget_wgl_posts">
                <div class="widget-title"><span class="widget-title_wrapper">Recent Posts</span></div>
                <ul class="recent-posts-widget recent-widget-1437051042">
                
<?php 
query_posts(array('posts_per_page' =>5,'paged'=>$paged,'post_status' => 'publish', 'cat'=>525,'post_type' => 'post', ));
if (have_posts()) :
while (have_posts()) : the_post(); 
$content = apply_filters('the_content', $post->post_content);
$feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID) );  ?>
                
                
                
                    <li class="clearfix with_image">
                        <div class="recent-posts-content">
                            <div class="recent-posts-image_wrapper">
                               <?php if($feat_image=="") { ?>
                                <a href="<?php echo the_permalink();?>">
                                <img src="<?php echo site_url();?>/wp-content/uploads/2024/07/office-581127_1280-1.jpg" alt="<?php echo the_title();?>" />
                                </a>
                            <?php } else { ?>
                             <a href="<?php echo the_permalink();?>">
                                <img src="<?php echo $feat_image;?>" alt="<?php echo the_title();?>" />
                                </a>
                            <?php } ?>  
                            </div>
                            <div class="recent-posts-content_wrapper">
                                <div class="post_title">
                                    <a href="<?php echo the_permalink();?>" title="<?php echo the_title();?>"><?php echo the_title();?></a>
                                </div>
                                <!-- post-title -->
                                <div class="meta-wrapper">
                                    <span><?php echo get_the_date("F j, Y");?></span>
                                </div>
                                <!-- /entry-widget-date -->
                            </div>
                        </div>
                    </li>
                  <?php endwhile; ?><?php wp_reset_postdata() ?><?php endif; ?>
                </ul>
            </div>
            
            <div id="categories-2" class="widget zikzag_widget widget_categories">
                <div class="widget-title"><span class="widget-title_wrapper">Archive</span></div>

   
    <ul>
        <?php wp_get_archives(array(
            'type'            => 'monthly',
            'limit'           => '',
            'format'          => 'html',
            'before'          => '',
            'after'           => '',
            'show_post_count' => true,
            'echo'            => 1,
        )); ?>
    </ul>

           
            </div>
            
            
            <div id="tag_cloud-2" class="widget zikzag_widget widget_tag_cloud">
                <div class="widget-title"><span class="widget-title_wrapper">Tags</span></div>
                <div class="tagcloud">
                <?php if (have_posts()) : while (have_posts()) : the_post();
                  $post_tags = get_the_tags();
                  if ($post_tags) { 
                  foreach($post_tags as $tag) {?>
                    <a href="<?php echo get_tag_link($tag->term_id) ;?>" class="tag-cloud-link tag-link-32 tag-link-position-1" style="font-size: 20.352941176471pt;" aria-label="Analysis (9 items)"><?php echo $tag->name ;?></a>
                  <?php } } else {
        echo '<p>No tags for this post.</p>';
    }

endwhile; endif;
?>
                </div>
            </div>
          
        
</aside>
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