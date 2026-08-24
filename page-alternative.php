<?php /* Template Name: Alternative Template */ ?>
<?php   get_header(); ?>
<?php if( have_posts() ): the_post(); ?>
    <div id="top_container" class="content not-main">
        <div class="container">
            <div class="breadcrumbs">
                <?php if(function_exists('bcn_display'))
                {
                    bcn_display();
                }?>
            </div>
            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="margin:10px;">
                    <div class="row">
                        <div class="cat-items clear">
                            <div class="cat-descr zalup page-alternative">
                                <h1><?php the_title();?></h1>
                                <?php the_content();?>
                            </div>

                        </div><!-- END .cat-items -->
                    </div><!-- END of right part of content > .row -->
                </div><!-- END of right part of content -->

              </div>

        </div>
    </div><!-- END of .content -->
<?php endif; ?>
<?php get_footer(); ?>
