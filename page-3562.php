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
                        <div class="cat-descr zalup">
                            <h2 style="text-align: center;"><?php the_title();?></h2>
                            <div class="all_tags">
                                <ul>
                                    <?php
                                    $terms = get_terms( array(
                                        'hide_empty' => false,
                                        'taxonomy' => 'product_tag',
                                        )
                                    );
                                    #print_r($terms);
                                    foreach($terms as $term){
                                    ?>
                                        <li><a href="<?php echo get_tag_link($term->term_id); ?>"><?php echo $term->name; ?></a></li>
                                    <?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><!-- END of .content -->
<?php endif; ?>
<?php get_footer(); ?>