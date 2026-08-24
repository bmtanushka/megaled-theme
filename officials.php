<?php
/*
* Template Name: Official Page
*
*/
get_header();
while ( have_posts() ) : the_post();
?>

<section class="Official">
	<div class="container">
		<div class="row">
        <?php
if ( function_exists('yoast_breadcrumb') ) {
  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
}
?>
			<div class="col-sm-12">
				<div class="breadcrumbs">
                <?php if(function_exists('bcn_display'))
                {
                    bcn_display();
                }?>
            </div>
			</div>
		</div>
		<div class="row top-part">
			<div class="col-sm-12 col-md-6 col-lg-6">
				<div class="left-area">
					<h1><?php the_field('header', get_the_ID()); ?>
					</h1>
					<?php the_content(); ?>
				</div>
			</div>
			<div class="col-sm-12 col-md-6 col-lg-6">
				<div class="right-area">
					<img src="<?php the_field('image', get_the_ID()); ?>">
					<!--<div class="captoon">Euromobil, Milan</div>-->
				</div>
			</div>
		</div>
		<!-- <hr> -->

		<div class="row bottom-part">
			<div class="col-sm-12 col-md-6 col-lg-6">
				<div class="left-bottom-area">
					<h3><?php the_field('bottom_heading', get_the_ID()); ?></h3>
				</div>
			</div>
			<div class="col-sm-12 col-md-6 col-lg-6">
				<div class="right-bottom-area">
					<?php the_field('right_side_descriptions', get_the_ID()); ?>
				</div>
			</div>
		</div>

	</div>
</section>




<?php
endwhile;
get_footer(); ?>