<?php  
/**
 * The Template for displaying all single products.
 *
 * Override this template by copying it to yourtheme/woocommerce/single-product.php
 *
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     1.6.4
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if(is_product()){
    if(isset($_SESSION['wcc-links']) && is_array($_SESSION['wcc-links']) && !in_array('<a href="'.esc_url(get_permalink()).'">'.get_the_title().'</a>',$_SESSION['wcc-links'])){
        $_SESSION['wcc-links'][]= '<a href="'.esc_url(get_permalink()).'">'.get_the_title().'</a>';
    }
}

get_header( 'shop' ); ?>
    <div class="content not-main woocommerce">
        <div class="container otpg">
            <div class="breadcrumbs">
               <?php
                if(function_exists('yoast_breadcrumb')){
                        yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
                } ?> 
            </div>

            
            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="row">
                        <div class="cat-items clear">
                            <div class="cat-descr">

                                <?php
                                /**
                                 * woocommerce_before_main_content hook
                                 *
                                 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
                                 * @hooked woocommerce_breadcrumb - 20
                                 */
                                do_action( 'woocommerce_before_main_content' );
                                ?>

                                <?php while ( have_posts() ) : the_post(); ?>

                                    <?php wc_get_template_part( 'content', 'single-product' ); ?>

                                <?php endwhile; // end of the loop. ?>

                                <?php
                                /**
                                 * woocommerce_after_main_content hook
                                 *
                                 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
                                 */
                                do_action( 'woocommerce_after_main_content' );
                                ?>

                            </div>

                        </div><!-- END .cat-items -->
                    </div><!-- END of right part of content > .row -->
                </div><!-- END of right part of content -->

            </div>

        </div>


    </div><!-- END of .content -->

<?php get_footer( 'shop' ); ?>