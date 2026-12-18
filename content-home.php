<?php
/**
 * Displays content for front page
 *
 * @package WordPress
 * @subpackage Twenty_Seventeen
 * @since 1.0
 * @version 1.0
 */
?>

<section class="slider">
	<?php if( have_rows('slider') ): ?>
    <div id="myCarousel" class="carousel slide" data-ride="carousel">
        <!-- Indicators --> 
        <ul class="carousel-indicators">
           <?php $active = 'active'; $num = 0;
           while ( have_rows('slider') ) : the_row(); ?>
            <li data-target="#myCarousel" data-slide-to="<?php echo $num ?>" class="<?php echo $active ?>"></li>
           <?php $active = '';$num += 1; endwhile; ?>
        </ul>
            <!-- Wrapper for slides -->
            <div class="carousel-inner">
             <?php $active = 'active';
               while ( have_rows('slider') ) : the_row();?>
                <div class="carousel-item <?php echo $active ?> screen08">
           			<img src="<?php the_sub_field('slider_banner');?>" alt="banner" class="d-block w-100 img-fluid">
           			<div class="carousel-caption">
						<?php the_sub_field('slider_heading');?>
						<p><?php the_sub_field('slider_sub_heading');?></p>
					    <a href="JavaScript:Void(0);" class="arrow" ><img src="<?php the_sub_field('slider_bottom_arrow', 'option'); ?>" alt="arrow"></a>
					</div>
	            </div>
          		<?php $active = ''; endwhile; ?>       
         	</div>
    </div>
    <?php endif; ?>
</section>

<section class="welcome-sec container-fluid">
	<div class="row">
		<div class="col-md-12 col-lg-3">
			<div class="row">
				<?php
				        if( have_rows('welcome_image_column')):
				          while ( have_rows('welcome_image_column') ) : the_row();
				          ?>
						<div class="col-sm-4 col-md-4 col-lg-12 pd-hide">
							
							<a class="fancybox-thumb" rel="fancybox-thumb" href="<?php the_sub_field('welcome_image');?>" title="">
								<img src="<?php the_sub_field('welcome_image');?>" class="img-fluid">
								<div class="icon-img"><?php the_sub_field('welcome_icon_image');?></div>
							</a>
						
						</div>
				<?php
	              endwhile;
	            else :
	            endif;
	            ?>
			</div>
		</div>

		<div class="col-md-12 col-lg-6 content">
			<h3><?php the_field('welcome_heading');?></h3>
			<?php the_field('welcome_content');?>
			<a href="<?php echo get_home_url(); ?>/about"><?php the_field('welcome_link');?></a>
		</div>


		<div class="col-md-12 col-lg-3">
			<div class="row">
				<?php
				        if( have_rows('welcome_image_column_right')):
				          while ( have_rows('welcome_image_column_right') ) : the_row();
				          ?>
						<div class="col-sm-4 col-md-4 col-lg-12 pd-hide">
							
							<a class="fancybox-thumb" rel="fancybox-thumb" href="<?php the_sub_field('welcome_image');?>" title="">
								<img src="<?php the_sub_field('welcome_image');?>" class="img-fluid">
								<div class="icon-img"><?php the_sub_field('welcome_icon_image');?></div>
							</a>
						
						</div>
				<?php
	              endwhile;
	            else :
	            endif;
	            ?>
			</div>
		</div>			
	</div>
</section>

<section class="certified-sec">
	<div class="container">
		<h3><?php the_field('certified_heading');?></h3>
		<div class="row">
			<?php 
				$args = array( 'post_type' => 'service', 'posts_per_page' => 4 );
				$the_query = new WP_Query( $args ); 
				if ( $the_query->have_posts() ) : ?>
				<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>

					<div class="col-sm-6 col-md-6 col-lg-3 pd-hide">
						<div class="content">
							<div class="img-hover-zoom"><img src="<?php echo get_the_post_thumbnail_url();?>" class="img-fluid"/></div>
							<div>
								<h2><?php the_field('certified_subheading');?></h2>
								<p><?php $content = get_field('certified_content');
								echo wp_trim_words( $content, 20, '' );?></p>
								<a href="<?php the_permalink();?>"><?php the_field('certified_link');?></a>
							</div>
						</div>
					</div>
				<?php endwhile; endif; wp_reset_query() ?>
		</div>
	</div>
</section>

<section class="offer-sec">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-7 col-md-8 col-lg-8 col-xl-9 left-adjs">
				<h4><?php the_field('offer_heading');?></h4>
				<?php the_field('offer_content');?>
				<?php the_field('offer_listing');?>
			</div>
			
			<div class="col-sm-5 col-md-4 col-lg-4 col-xl-3  pd-hide">
				<div class="img-shd"><img src="<?php the_field('offer_image');?>" alt="" class="img-fluid"></div>
			</div>
		</div>
		
		<div class="row">
			<div class="col-sm-5 col-md-4 col-lg-4 col-xl-3  pd-hide">
				<div class="img-shd img-shd-btm">
					<img src="<?php the_field('inspection_services_images', 'option');?>" alt="" class="img-fluid" />
				</div>
			</div>
		
			<div class="col-sm-7 col-md-8 col-lg-8 col-xl-9 inspections-right-adjs">
				<h4><?php the_field('inspection_services_heading', 'option');?></h4>
				<ul>
				<?php
				        if( have_rows('inspection_services_listing','option')):
				          while ( have_rows('inspection_services_listing','option') ) : the_row();
				          ?>
				        
				        	<li>
				        		<a href="<?php the_sub_field('service_link');?>"><?php the_sub_field('service_content');?></a>
				        	</li>
				       
				
				<?php
	              endwhile;
	            else :
	            endif;
	            ?>
				 </ul>
			</div>
		</div>
	</div>
</section>
