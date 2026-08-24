<?php   get_header(); ?>
<?php if( have_posts() ): the_post(); ?>
    <div class="content not-main">
        <div class="container">
            <div class="breadcrumbs">
                <?php if(function_exists('bcn_display'))
                {
                    bcn_display();
                }?>
            </div>
            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="row">
                        <div class="cat-items clear contact-page">
                            <div class="cat-descr">

                                <?php
                                query_posts('post_type=video&posts_per_page=-1&orderby=menu_order&order=ASC');
                                if (have_posts()) {
                                    while (have_posts()) { the_post();?>
                                        <div class="row v-i">
                                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 ">
                                                <div class="video-item-descr">
                                                    <h1><?php the_title(); ?></h1>
                                                    <? the_content(); ?>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 ">
                                                <div class="video-item">
                                                    <?php the_field('embed');?>
                                                </div>
                                            </div>
                                        </div>
                                    <?
                                    }
                                    wp_reset_query();
                                }?>





                            </div>

                        </div><!-- END .cat-items -->
                    </div><!-- END of right part of content > .row -->
                </div><!-- END of right part of content -->

              </div>

        </div>
    </div><!-- END of .content -->
<?php endif; ?>
<?php get_footer(); ?>
