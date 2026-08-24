<?php   get_header(); ?>

    <div class="content not-main">
        <div class="container">
            <div class="breadcrumbs">
                <?php if (function_exists('bcn_display')) {
                    bcn_display();
                }?>
            </div>
            <div class="row">

                <div class="cat-descr zalup" style="min-height: 0;">
                    <h2 style="text-align: center;">LED PROJECTS</h2>

                </div>


            </div>
            <!-- END of right part of content > .row -->
            <?php if( have_posts() ): while( have_posts() ): the_post(); ?>
            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 row v-i" style="margin:10px;">


                    <div class="row clearfix led_project">
                        <div class="col-md-6 column led_left">
                            <div class="row clearfix">
                                <div class="col-md-6 column">
                                    <?the_post_thumbnail('thumbnail-project'); ?>
                                </div>
                                <div class="col-md-6 column">
                                    <div class="nb"><span ><b>Project Name:</b> <?php the_title(); ?></span></div>
                                    <div class="nb"><span class="title">Client:</span><span> <?php the_field('client')?></span></div>
                                    <div class="nb"><span class="title">Location:</span><span> <?php the_field('location')?></span></div>
                                    <div class="nb"><span class="title">Date:</span><span>  <?php the_field('date')?></span></div>
                                    <div>&nbsp;</div>
                                    <div class="nb"><span class="title">Project Type:</span></div>
                                    <div class="nb"><span class="title color_title"> <?php the_field('project_type')?></span></div>
                                    <div class="nb"><span class="title">Tehnology & Products:</span></div>
                                    <div class="nb"><span>
                                            <?php
                                            $sep='';
                                            $suburbs = get_terms('project_tag','hide-empty=0&orderby=id');
                                            shuffle($suburbs);
                                            foreach ( $suburbs as $suburb ) {
                                                if( ++$count > 10 ) break;
                                                echo $sep . '<a href="'.get_term_link($suburb).'">'.$suburb->name.'</a>';
                                                $sep = ', ';  // Put your separator here.
                                            }
                                            ?>
                                        </span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 column led_right">
                            <h3>
                                <?php the_field('title_right')?>
                            </h3>
                            <div>&nbsp;</div>
                            <?php the_field('short_description')?>
                            <div>&nbsp;</div>
                            <a href="<?php the_permalink();?>" class="btn btn-success btn-default">>READ MORE</a>
                        </div>
                    </div>


                </div>
                <!-- END of right part of content -->

            </div>
            <?php endwhile; endif; ?>
        </div>
    </div><!-- END of .content -->

<?php get_footer(); ?>


