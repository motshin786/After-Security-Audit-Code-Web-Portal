<?php
/**
 * Template Name: Gallery Page
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

 get_header('inner');
 $title_id= 560;
 $title_data=get_page($title_id);
 $title = $title_data->post_title;
 $content = $title_data->post_content;
 $feat_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID) );
 ?>
 
 
 	    
    <link rel="stylesheet" href="<?php echo bloginfo('template_url');?>/gallery/css/main.css" />
<section class="elementor-section elementor-top-section elementor-element elementor-element-44404eb elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="44404eb" data-element_type="section">
	<div class="elementor-container elementor-column-gap-default">
	<div class="elementor-row" >
		<div>
			<?php
			if (get_locale() == 'hi') { ?>
			<h2 class="elementor-heading-title">गैलरी</h2><br/>
	
		
		<?php } else {  ?>
			
<h2 class="elementor-heading-title">Gallery</h2><br/>	
		
		

    <div id="modal" class="modal">
      <div class="modal__container">
        <div id="close" class="close">&times;</div>
        <div class="arrow left_arrow" id="left_arrow">&lsaquo;</div>
        <div class="arrow right_arrow" id="right_arrow">&rsaquo;</div>
        <div id="modal__image-container" class="modal__image-container">
 
          <figure class="modal__image">
            <img src="<?php echo bloginfo('template_url');?>/gallery/photos/01.jpg" alt="Hay Bales" />
             <span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span>
          </figure>
          <figure class="modal__image">
            <img src="<?php echo bloginfo('template_url');?>/gallery/photos/02.jpg" alt="Lake" />
            <span class="title">irfan khan</span>
          </figure>
          <figure class="modal__image">
            <img src="<?php echo bloginfo('template_url');?>/gallery/photos/03.jpg" alt="Canyon" />
            <figcaption class="modal__caption">
              I hiked to the top of the mountain and got this picture of the
              canyon and trees below.
            </figcaption>
          </figure>
          <figure class="modal__image">
            <img src="<?php echo bloginfo('template_url');?>/gallery/photos/04.jpg" alt="Iceberg" />
            <figcaption class="modal__caption">
              It was amazing to see an iceberg up close, it was so cold but
              didn’t snow today.
            </figcaption>
          </figure>
          
          
          <figure class="modal__image">
            <img src="<?php echo bloginfo('template_url');?>/gallery/photos/05.jpg" alt="Desert" />
            <figcaption class="modal__caption">
              The red cliffs were beautiful. It was really hot in the desert but
              we did a lot of walking through the canyons.
            </figcaption>
          </figure>
          <figure class="modal__image">
            <img
              src="<?php echo bloginfo('template_url');?>/gallery/photos/06.jpg"
              alt="Winter image of red leaves on trees"
            />
            <figcaption class="modal__caption">
              Fall is coming, I love when the leaves on the trees start to
              change color.
            </figcaption>
          </figure>
          <figure class="modal__image">
            <img src="<?php echo bloginfo('template_url');?>/gallery/photos/07.jpg" alt="Plantation" />
            <figcaption class="modal__caption">
              I drove past this plantation yesterday, everything is so green!
            </figcaption>
          </figure>
          <figure class="modal__image">
            <img src="<?php echo bloginfo('template_url');?>/gallery/photos/08.jpg" alt="Sand Dunes" />
            <figcaption class="modal__caption">
              My summer vacation to the Oregon Coast. I love the sandy dunes!
            </figcaption>
          </figure>
          <figure class="modal__image">
            <img src="<?php echo bloginfo('template_url');?>/gallery/photos/09.jpg" alt="Conutryside lane" />
            <figcaption class="modal__caption">
              We enjoyed a quiet stroll down this countryside lane.
            </figcaption>
          </figure>
          <figure class="modal__image">
            <img src="<?php echo bloginfo('template_url');?>/gallery/photos/10.jpg" alt="Sunset" />
            <figcaption class="modal__caption">
              Sunset at the coast! The sky turned a lovely shade of orange.
            </figcaption>
          </figure>
          <figure class="modal__image">
            <img src="<?php echo bloginfo('template_url');?>/gallery/photos/11.jpg" alt="Cave" />
            <figcaption class="modal__caption">
              I did a tour of a cave today and the view of the landscape below
              was breathtaking.
            </figcaption>
          </figure>
        </div>
      </div>
    </div>
    
    <div id="container" class="container clearfix">
     
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/01.jpg"
          data-title="Motshin Khan."
          ><img src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/01.jpg" alt="Hay Bales"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/02.jpg"
          data-title="Lake - The lake was so calm today. We had a great view of the snow on the mountains from here."
          ><img src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/02.jpg" alt="Lake"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/03.jpg"
          data-title="Canyon - I hiked to the top of the mountain and got this picture of the canyon and trees below."
          ><img src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/03.jpg" alt="Canyon"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/04.jpg"
          data-title="Iceberg - It was amazing to see an iceberg up close, it was so cold but didn’t snow today."
          ><img src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/04.jpg" alt="Iceberg"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/05.jpg"
          data-title="Desert - The red cliffs were beautiful. It was really hot in the desert but we did a lot of walking through the canyons."
          ><img src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/05.jpg" alt="Desert"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/06.jpg"
          data-title="Fall - Fall is coming, I love when the leaves on the trees start to change color."
          ><img
            src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/06.jpg"
            alt="Winter image of red leaves on trees"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/07.jpg"
          data-title="Plantation - I drove past this plantation yesterday, everything is so green!"
          ><img src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/07.jpg" alt="Plantation"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/08.jpg"
          data-title="Dunes - My summer vacation to the Oregon Coast. I love the sandy dunes!"
          ><img src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/08.jpg" alt="Sand Dunes"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/09.jpg"
          data-title="Countryside Lane - We enjoyed a quiet stroll down this countryside lane."
          ><img src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/09.jpg" alt="Conutryside lane"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/10.jpg"
          data-title="Sunset - Sunset at the coast! The sky turned a lovely shade of orange."
          ><img src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/10.jpg" alt="Sunset"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
      <div class="photo">
        <a
          href="<?php echo bloginfo('template_url');?>/gallery/photos/11.jpg"
          data-title="Cave - I did a tour of a cave today and the view of the landscape below was breathtaking."
          ><img src="<?php echo bloginfo('template_url');?>/gallery/photos/thumbnails/11.jpg" alt="Cave"
        /><span class="title">Lake - The lake was so calm today. We had a great view of the snow on the mountains from here</span></a>
      </div>
    </div>
  
  

		
		
		
	
		
		<?php } ?>
		
		
		</div>
	</div>
	</div>
</section>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
 <script src="<?php echo bloginfo('template_url');?>/gallery/js/index.js"></script>
 <?php
 get_footer();
