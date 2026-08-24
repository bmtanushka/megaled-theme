<?php   get_header(); ?>
    <div class="content not-main">
        <div class="container">
            <div class="breadcrumbs">
                <?php if (function_exists('bcn_display')) {
                    bcn_display();
                }?>
            </div>
            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="margin:10px;">
                    <div class="row">
                        <div class="cat-items clear">
                            <div class="cat-descr zalup">
                                <h2 style="text-align: center;"><?php the_title(); ?></h2>
                                <?php the_content();
                                $args = array(
                                    'orderby' => 'name',
                                    'order' => 'ASC',
                                    'hide_empty' => true,
                                    'exclude' => array(),
                                    'exclude_tree' => array(),
                                    'include' => array(),
                                    'number' => '',
                                    'fields' => 'all',
                                    'slug' => '',
                                    'parent' => '',
                                    'hierarchical' => true,
                                    'child_of' => 0,
                                    'get' => '',
                                    'name__like' => '',
                                    'pad_counts' => false,
                                    'offset' => '',
                                    'search' => '',
                                    'cache_domain' => 'core'
                                );

                                $myterms = get_terms('product_cat', $args);
                                echo '<h2>Categories and products:</h2>';
                                echo '<ul class ="sitemap">';
                                foreach ($myterms as $term) {
                                    if (get_field('replace_link', 'product_cat_' . $term->term_id)) {
                                        $link_t = get_field('replace_link', 'product_cat_' . $term->term_id);
                                        $link_t = get_permalink($link_t->ID);
                                        $link_t_temp = 'one-product';
                                    } else {
                                        $link_t = get_term_link((int)$term->term_id, 'product_cat');
                                        $link_t_temp = '';
                                    }
                                    if ($term->parent > 0) {
                                        $li_class='child';
                                    } else {
                                        $li_class='father';
                                    }
                                    echo '<li class="'.$li_class.'"><a href="' . $link_t . '">' . $term->name . '</a>';

                                    if ($term->parent > 0&& $term->count>1) {
                                        $li_class='child';

                                    $args_child_products = array(
                                        'tax_query' => array(
                                            array(
                                                'taxonomy' => 'product_cat',
                                                'field' => 'id',
                                                'terms' => $term->term_id,
                                            )
                                        ),
                                        'post_type'=>'product',
                                        'orderby'=>'menu_order',
                                        'order'=>'ASC',
                                    );
                                    query_posts($args_child_products);
                                    if (have_posts()) {
                                        echo '<ul class="products">';
                                        while (have_posts()): the_post();
                                            echo '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
                                        endwhile;
                                        echo '</ul>';

                                    }
                                    }

                                    echo'</li>';
                                }
                                //sprint($term);
                                echo '</ul>';
                                $args_pages = array(
                                    'post_type'=>'page',
                                    'orderby'=>'menu_order',
                                    'order'=>'ASC',
                                    'post__not_in'=>array(5,6,7),
                                );
                                query_posts($args_pages);
                                echo '<h2>Pages:</h2>';
                                echo '<ul class ="sitemap">';
                                if (have_posts()) {
                                    while (have_posts()): the_post();
                                        echo '<li><a href="' . get_permalink() . '">'.get_the_title() . '</a></li>';
                                    endwhile;
                                    echo '</ul>';
                                }
                                wp_reset_query();
                                ?>

                            </div>

                        </div>
                        <!-- END .cat-items -->
                    </div>
                    <!-- END of right part of content > .row -->
                </div>
                <!-- END of right part of content -->

            </div>

        </div>
    </div><!-- END of .content -->

<?php get_footer(); ?>
