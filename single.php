<?php get_header(); ?>

	<div id="top_container" class="content not-main">
	<div class="container">
	<div class="breadcrumbs">
		<?php if(function_exists('bcn_display'))
		{
			bcn_display();
		}
        ?>
	</div>

	<div id="blog_container" class="row">

	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 blog-full">
	<?php if( have_posts() ): the_post(); ?>

		<div class="full-image">
		<?php // the_post_thumbnail('full', array('class' => 'img-responsive')); ?>
		<?php the_post_thumbnail(array(0, 0), array('class' => 'img-responsive')); ?>

		</div>
		<h2 class="blog-title-s"> <?php the_title(); ?></h2>

		<div class="blog-content-s"> <?php the_content(); ?></div>

	<?php endif; ?>
	</div>

	</div>
	</div>
	</div>

<?php get_footer(); ?>