<?php
/**
 * Template Name: External Domain Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header('inner'); 

// Get the page ID, title, and content of the current page
$title_id = get_the_ID();
$title_data = get_page($title_id);
$title = $title_data->post_title;
$content = $title_data->post_content;


 $query = new WP_Query( [
    'post_type'      => 'extranal_domain',
    'nopaging'       => true,
    'posts_per_page' => -1, 
    'post_status' => 'publish'
] );


?>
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
            <div class="vc_empty_space" style="height: 20px"><span class="vc_empty_space_inner"></span></div>
            <div class="wpb_text_column wpb_content_element ">
                <div class="wpb_wrapper">
                    <div class="content">
                        <div class="elementor-widget-container">
                            <h1><?php echo $title; ?></h1>
                        </div>
                                
                                
                                
                                
<div class="team-area">
    <div class="container">
        <div class="row">
         <?php if ( $query->have_posts() ) : ?>
                            <div class="container">
                                <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                                    <?php
                                        // Fetch custom fields
                                       
                                        $link = get_field('external_link', get_the_ID());
                                        $link_url = $link['url'];
                                      
                                        $link_target = $link['target'] ? $link['target'] : '_blank';
                                        $author_name = get_post_meta( get_the_ID(), 'author_name', true );
                                        $designation = get_post_meta( get_the_ID(), 'designation', true );
                            $author_image = get_field('author_image', get_the_ID()); // Using ACF for image
                                    ?>
        
            <a class="button" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?><div class="col-md-4 col-sm-6 col-xs-12">
                <div class="single-team">
                 <div class="img-text toptile">
                        <h4><?php the_title(); ?></h4>
                      
                    </div>
                    <div class="img-area">
                        <img src="<?php echo esc_url($author_image['url']); ?>" class="img-responsive" alt="<?php the_title(); ?>">
                        <div class="social">
                            
                        </div>
                    </div>
                    <div class="img-text">
                        <h4><?php echo  $author_name ; ?></h4>
                        <h5><?php echo $designation ; ?></h5>
                    </div>
                </div>
            </div>
            </a>

           <?php endwhile; ?>
         <?php endif;?>
            
        
        </div>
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
?>
