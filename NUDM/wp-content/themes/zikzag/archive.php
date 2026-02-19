<?php
/**
 * The template for displaying Archive pages
 *
 * Used to display archive-type pages if nothing more specific matches a query.
 * For example, puts together date-based pages if no date.php file exists.
 *
 * If you'd like to further customize these archive views, you may create a
 * new template file for each specific one. For example, Twenty Fourteen
 * already has tag.php for Tag archives, category.php for Category archives,
 * and author.php for Author archives.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header('inner'); 
$title_id=$Post->ID;
$title_data=get_page($title_id);
$title = $title_data->post_title;

$category = get_category(get_query_var('cat'));
$cat_id = $category->cat_ID;
function Truncate_grace($string,$length) {
if (strlen($string) > $length) {
$string = substr($string,0,($length -3));
$string = substr($string,0,strrpos($string,' ')).'...';
}
return $string;
}
?>
<style>
.blog-post_text p {text-align: justify;}
</style>
<style>
h1{font-size: 29px;color: #154360;line-height: 30px;    font-weight: 700; margin-left: 60px;}
.col-md-12.col-sm-12.col-xs-12 {width: 100%;float: left; display: flex; padding: 0px 80px 0px 80px;}

.col-md-4.col-sm-6.col-xs-12 { width: 40%;float: left; display: flex;margin-bottom: 3%;}
.team-area{
    padding-top: 5%;
}

.img-text.toptile {
    margin: 0;
    padding: 0;
}
.img-text.toptile h4 {
    font-size: 20px;
    text-align: center;
    padding: 5px;
    line-height: 25px;
}

.row {
    display: flex;
    flex-wrap: wrap;
    margin: 0px 80px 0px 80px;
}

.col-md-4 {
  width: 40%;
  /* Three columns on larger screens */
}
.single-team{
  box-shadow:0px 7px 7px 2px rgba(0,0,0,0.1);
    background-color: white;
    margin-bottom: 10px;
  margin-left:10px;
 
}
.single-team:hover .social{
    cursor: pointer;
    opacity: 1;
    transform: rotateY(0deg) scale(1, 1);
}
.img-area{
    overflow: hidden;
    position: relative;
}
.img-area img{
    width: 100%;
}
.img-area:hover img{
    transform: scale(1.2)
}
.img-area img{
    transition: all 0.4s ease 0s;
}
@media (max-width: 768px){
    .img-area img{
        display: inline-block;
    }
}
.img-area .social{
    background-color: rgba(0,0,0,0.7);
    position: absolute;
    text-align: center;
    height: 100%;
    width: 100%;
    left: 0;
    top: 0;
    opacity: 0;
    transition: .5s;
    transform: rotateY(180deg) scale(0.5, 0.5);
}
.img-area .social ul{
    text-align: center;
    position: relative;
    top: 175px;
}
.img-area .social ul li a{
    border: 1px solid #fff;
    color: #fff;
    display: block;
    font-size: 20px;
    height: 40px;
    width: 40px;
    line-height: 40px;
    text-align: center;
}
.img-area .social ul li a:hover{
    background-color: #fff;
    color: #000;
    border: 1px solid transparent;
}
.img-text{
    padding:0px;
    color: black;
    text-align: center;
}
.img-text h4{
    margin:0px;
    font-size: 20px;
    letter-spacing: 5px;
}
.img-text h5{
    font-size: 17px;
    color: #545154

}
@media (max-width: 768px) {
    .col-md-4 {
        width: 50%; /* Two columns on medium screens */
    }
}

@media (max-width: 480px) {
    .col-md-4 {
        width: 100%; /* One column on small screens */
    }
}
  </style>
<div class="wpb_column vc_column_container vc_col-sm-12">
<div class="vc_column-inner">
<div class="wpb_wrapper">
<div class="wpb_text_column wpb_content_element ">
<div class="wpb_wrapper">
<div class="content" style="margin-left: 50px; margin-right: 50px;">
<h3 class="dbl__title-wrapper"><span class="dbl__title" style="color: #154360; font-size: 30px; margin-left: 25px;">Blogs</span></h3>
<div class="vc_empty_space" style="height: 20px"><span class="vc_empty_space_inner"></span></div>





<style>
/* General grid layout */
.blog-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    margin: 0 -15px;
    padding: 30px;
}

.blog-item {
    width: calc(33.33% - 30px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
}

.blog-item h2 {
    font-size: 20px;
    color: #333;
    margin-bottom: 15px;
    line-height: 20px;
}

.blog-item img.blog-image {
    width: 100%;
    border-radius: 10px;
    margin-bottom: 10px;
    height: auto;
}

.blog-meta {
    display: flex;
    align-items: center;
    margin-top: 10px;
}

.blog-meta img.author-image {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 15px;
}

.blog-meta .author-name {
    font-size: 16px;
    font-weight: bold;
    color: #555;
}

.blog-meta .post-date {
    font-size: 14px;
    color: #999;
    margin-left: auto;
}

/* Responsive design */
@media (max-width: 768px) {
    .blog-item {
        width: calc(50% - 30px);
    }
}

@media (max-width: 480px) {
    .blog-item {
        width: 100%;
    }
}
</style>

<div class="blog-grid">
    <!-- First Blog Post -->
<?php
global $wp_query;
$category = get_the_category($post->ID);
$catname = $category[0]->cat_name;
$catid = get_cat_ID($catname);
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

query_posts(array(
    'posts_per_page' => 10,
    'paged' => $paged,
    'post_status' => 'publish',
    'cat' => $catid,
    'post_type' => 'post',
));

if (have_posts()) :
    while (have_posts()) : the_post();
        $content = apply_filters('the_content', $post->post_content);
        $feat_image = wp_get_attachment_url(get_post_thumbnail_id($post->ID));

        // Get ACF fields
        $acf_image = get_field('author_image',$post->ID); // ACF image field
        $acf_text = get_post_meta($post->ID,'author_name', TRUE);   // ACF text field
        $acf_file = get_field('acf_file_field');   // ACF file field
?>   
    <a href="<?php echo the_permalink();?>"><div class="blog-item">
        <h2><?php the_title(); ?></h2>
        
        <!-- Display Post Featured Image or ACF Image Field -->
        <a href="<?php echo the_permalink();?>" class="blog-post_feature-link">

<?php if($feat_image=="") { ?>
<img src="<?php echo site_url();?>/wp-content/uploads/2024/07/office-581127_1280-1.jpg" alt="<?php echo  the_title();?>"  class="blog-image"/>
 <?php } else {?>       
<img src="<?php echo $feat_image ;?>" alt="<?php echo  the_title();?>"  class="blog-image"/>
<?php } ?>
</a>
       
        
        <div class="blog-meta">
            <img src="<?php echo $acf_image['url'];?>" class="author-image">
            <div class="author-name"><?php echo esc_html($acf_text); ?></div>
            <div class="post-date"><?php echo get_the_date('d-m-Y'); ?></div>
        </div>

        <!-- Display Custom ACF File Field if Exists -->
        <?php if ($acf_file): ?>
            <div class="acf-file-link">
                <a href="<?php echo esc_url($acf_file['url']); ?>" target="_blank"><?php echo esc_html($acf_file['filename']); ?></a>
            </div>
        <?php endif; ?>
    </div>
</a>
<?php
    endwhile;
    wp_reset_postdata();
endif;
?>




</div>
</div>
</div>
</div>
</div>
</div>
</div>
<?php
get_footer();
 ?>