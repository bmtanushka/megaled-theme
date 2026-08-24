<?php   get_header(); ?>
<style>
    ul.sitemap li.father{
        list-style: none;
        margin: 20px 0 0 0;
        font-weight: bold;
    }
    ul.sitemap li.father a{
        font-size: 20px;
    }
    ul.sitemap li.child{
        margin-left: 20px;
    }
    ul.products {
        margin-left: 20px;
    }
    ul.sitemap li{
        padding-top: 5px;
        text-decoration: underline;
    }
</style>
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
                                    'parent' => 0,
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
                                    sprint(vs_get_childrens($term->term_id));
                                }
                                //sprint($term);
                                echo '</ul>';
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
