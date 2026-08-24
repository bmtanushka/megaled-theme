<style>
    .term-description img {
        float: left;
        margin: 5px 10px 5px 0;
    }
    .showhide {
        padding-bottom: 10px;
        display: inline-block;
        background: url(<?php echo get_stylesheet_directory_uri(); ?>/css/images/arrow-simple-down.png) no-repeat right 7px;
        padding-right: 15px;
        cursor: pointer;

    }
    a.showhide{clear: both;}
    .showhide.open {
        background: url(<?php echo get_stylesheet_directory_uri(); ?>/css/images/arrow-simple-up.png) no-repeat right 7px;
    }
    .hideme.term-description {
        display: none;
    }
</style>
<?php
global $wp_query;
if ($wp_query->post_count==1) {

  wp_redirect(get_permalink($wp_query->posts[0]->ID));


}else{}




if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

get_header( 'shop' ); ?>


    <div class="content not-main">
        <div class="container">
            <div class="breadcrumbs">
                <?php if(function_exists('bcn_display'))
                {
                    bcn_display();
                }?>
            </div>
            <div class="row">

                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12 pull-right">
                    <div class="row">
                        <div class="cat-items clear">
                            <div class="cat-descr">
                                <h2><?php echo$current_term = single_term_title("", false);
                                    $term_id_temp=get_queried_object()->term_id;
                                   echo $simple_mode=get_field('simple_mode', 'product_cat_'.$term_id_temp);?></h2>

                            </div>
                            <?php
                            /**
                             * woocommerce_before_main_content hook
                             *
                             * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
                             * @hooked woocommerce_breadcrumb - 20
                             */
                            do_action( 'woocommerce_before_main_content' );

                            $term_id_temp=get_queried_object()->term_id;
                            $before_category_text=get_field('before_category_text', 'product_cat_'.$term_id_temp);
                            $before_category_text = explode("<!--more-->", $before_category_text);
                            if($before_category_text[0]!=''){
                            echo'<div class="term-description"><p>'.$before_category_text[0].'</p>';
                            if($before_category_text[1]!=''){
                                echo'<a class="showhide">Read more</a>';
                                echo'<div class="hideme term-description"><p>'.$before_category_text[1].'</p></div>';
                            }
                            echo'</div>';
                            }
                            $term_id = $term_id_temp;
                            $taxonomy_name = 'product_cat';
                            $args = array(
                                'posts_per_page'     => '-1',
                                'order'      => 'ASC',
                                'orderby' => 'id',
                                'hide_empty' => '0',
                                'parent'=>$term_id,
                            );

                            $product_categories = get_terms( 'product_cat', $args );
                            //sprint($product_categories);
                            foreach( $product_categories as $child ) {
                                $category_description=$child->description;

                                $term = get_term_by( 'id', $child->term_id, $taxonomy_name );?>
                                <div class="cat-item">
                                    <?php $category_thumbnail = get_woocommerce_term_meta($child->term_id, 'thumbnail_id', true);
                                    $image = wp_get_attachment_url($category_thumbnail,'shop_catalog');?>
                                    <img src="<?php echo $image;?>" alt="<?php echo $term->name;?>"title="<?php echo $term->name;?>" >
                            <div class="cat-item-info">
                                <h2><?php echo $term->name;?></h2>
                            </div>
                            <div class="cat-item-h">
                                <a href="<?php echo get_term_link( (int)$child->term_id, 'product_cat' );?>"><img src="<?php echo get_stylesheet_directory_uri(); ?>/css/images/cat-btn3.png"  alt="<?php echo $term->name;?>"title="<?php echo $term->name;?>"></a>
                            </div>
                            <div>
                                <p><?php echo $category_description; ?></p>
                            </div>
                        </div>
                            <?php }
                            //do_action( 'woocommerce_archive_description' ); ?>


                            <?php
                            /**
                             * woocommerce_after_main_content hook
                             *
                             * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
                             */
                            do_action( 'woocommerce_after_main_content' );
                            $term_id_temp=get_queried_object()->term_id;
                            $after_category_text=get_field('after_category_text', 'product_cat_'.$term_id_temp);
                            $after_category_text = explode("<!--more-->", $after_category_text);
                            //sprint($after_category_text[1]);

                            echo'<div class="term-description"><p>'.$after_category_text[0].'</p>';
                            if($after_category_text[1]!=''){
                            echo'<a class="showhide">Read more</a>';
                            echo'<div class="hideme term-description"><p>'.$after_category_text[1].'</p></div>';
                            }
                            $related_projects=get_field('related_projects', 'product_cat_'.$term_id_temp);
                            foreach($related_projects as $projects){
                               $html_proj_tags.='<a href="http://www.megaled.com/project_category/led-projects#'.$projects->post_title.'">'.$projects->post_title.'</a>';
                            }
                            $html_proj_tags=str_replace('</a><a href="','</a> | <a href="',$html_proj_tags);

                            echo'</div>';?>
                           <?php if($html_proj_tags!=''){echo '<div style="clear:both;padding: 5px 20px 0 8px;"><b>RELATED PROJECTS:</b> '.$html_proj_tags.'</div>';}
                            //sprint($related_projects);?>
                        </div><!-- END .cat-items -->
                    </div><!-- END of right part of content > .row -->
                </div><!-- END of right part of content -->

                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <?php get_sidebar();?>
                </div><!-- END of left part with sidebar -->








            </div>

        </div>
    </div><!-- END of .content -->
<script type="text/javascript">
    jQuery(document).ready(function() {
        jQuery("a.showhide").click(function(event){
            event.preventDefault();
            jQuery(this).toggleClass("open");
            jQuery(this).closest("div").find(".hideme").toggle();
        });
    });
</script>















<?php get_footer( 'shop' );

?>
