<style>
    .term-description img {
        float: left;
        margin: 5px 10px 20px 0;
    }

    .showhide {
        padding-bottom: 10px;
        display: inline-block;
        background: url(<?php echo get_stylesheet_directory_uri(); ?>/css/images/arrow-simple-down.png) no-repeat right 7px;
        padding-right: 15px;
        cursor: pointer;

    }

    a.showhide {
        clear: both;
    }

    .showhide.open {
        background: url(<?php echo get_stylesheet_directory_uri(); ?>/css/images/arrow-simple-up.png) no-repeat right 7px;
    }

    .hideme.term-description {
        display: none;
    }

    .term-description hr {
        clear: both;
    }
    .std th{
        background: #007CC3;
        border-color: #007CC3;
        color: #fff;
        font-size: 10px;
        font-weight: bold;
    }
    .std td{
        font-size: 10px;
    }
    .quantity {
        width: 50%;
        float: left;
    }
    .qty {
        width:90%;
    }
    .button {
        float:left;
        width:50%;
        font-size: 10px;
    }
</style>
<?php

/**
 * The Template for displaying product archives, including the main shop page which is a post type archive.
 *
 * Override this template by copying it to yourtheme/woocommerce/archive-product.php
 *
 * @author        WooThemes
 * @package    WooCommerce/Templates
 * @version     2.0.0
 */

if (!defined('ABSPATH')) exit; // Exit if accessed directly

get_header('shop'); ?>


<div class="content not-main">
<div class="container">
<div class="breadcrumbs">
 <!--a href="<?php echo home_url('/');?>" style="font-weight:bold;" >Home</a> < -->
    <?php if (function_exists('bcn_display')) {
//        bcn_display();
    }
	if ( function_exists('yoast_breadcrumb') ) {
  					yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
				}?>
</div>
<div class="row">

<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12 pull-right">
<div class="row">
<div class="cat-items clear">
<div class="cat-descr">
    <h2><?php echo $current_term = single_term_title("", false);
        $term_id_temp = get_queried_object()->term_id;
        echo $simple_mode = get_field('simple_mode', 'product_cat_' . $term_id_temp);?>new_section</h2>

</div>

    <div class="term-description">
        <?php
        woocommerce_category_image();
        ?>
        <p>
            <strong>Sold in 2.5 Metres</strong>
            <p>All tape in on this page has an IP65 (splash proof rating.)
            The tape is covered in a Waterproof coating.</p>

            <strong>Features include:</strong>
        <ul>
            <li>10mm wide self-adhesive Tape</li>
            <li>30 or 60 LEDs per metre available</li>
            <li>Includes connector cables</li>
            <li>Dimmable LEDs used.</li>
            <li>1080 Lumens/m for 60LEDs/m SMD5050</li>
        </ul>
            <p>Please note: it can't be used 24/7</p>
        <p id="button_more_detail"><a href="#tb_product" class="button">More details</a></p>
        </p>
    </div>

<?php// new_section_add_to_cart();?>
<?php
/**
 * woocommerce_before_main_content hook
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 */
do_action('woocommerce_before_main_content');


if (have_posts()) : ?>

    <?php

    do_action('woocommerce_before_shop_loop');

    ?>

    <?php woocommerce_product_loop_start(); ?>

    <?php woocommerce_product_subcategories(); ?>
    <table class="std table table-bordered table-hover" id="tb_product" style="width:96%;float:left;">
        <thead>
        <tr>
            <th class="first_item">Waterproof Level</th>
            <th class="item">System Power</th>
            <th class="item">Operating Voltage</th>
            <th class="item">Reel length</th>
            <th class="item">No. of LED</th>
            <th class="item">LED Type</th>
            <th class="item">Color</th>
            <th class="item">Unit price</th>
            <th class="item">Avail.</th>
            <th class="item">Buy</th>
        </tr>
        </thead>
        <tbody>
    <?php
    function get_atr($atr){
        global $product;
        $authorvalues = get_the_terms( $product->id,$atr );

        foreach ( $authorvalues as $authorvalue ) {
            echo $authorvalue->name;
        }


}


    while (have_posts()) : the_post(); ?>

        <?php //wc_get_template_part('content', 'product'); ?>

        <tr id="product_5561">
            <td><?php the_title();?></td>
            <td><?php get_atr('pa_system-power');?></td>
            <td><?php get_atr('pa_operating-voltage');?></td>
            <td><?php get_atr('pa_circuit-board');?></td>
            <td><?php get_atr('pa_no-ledm');?></td>
            <td><?php get_atr('pa_led-type');?></td>
            <td><?php get_atr('pa_colour');?></td>
            <td>
                <?php
                remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
                remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
                remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
                add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
                do_action( 'woocommerce_single_product_summary' );?>
            </td>
            <td><img src="http://www.ledlightszone.co.uk/themes/new/img/icon/available.gif"></td>
            <td>
                <?php
                add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
                remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
                do_action( 'woocommerce_single_product_summary' );?>
            </td>
        </tr>
    <?php endwhile; // end of the loop. ?>
</tbody>
</table>
    <?php woocommerce_product_loop_end(); ?>

    <?php
    /**
     * woocommerce_after_shop_loop hook
     *
     * @hooked woocommerce_pagination - 10
     */
    do_action('woocommerce_after_shop_loop');
    ?>

<?php elseif (!woocommerce_product_subcategories(array('before' => woocommerce_product_loop_start(false), 'after' => woocommerce_product_loop_end(false)))) : ?>

    <?php wc_get_template('loop/no-products-found.php'); ?>

<?php endif;


do_action('woocommerce_after_main_content');?>
</div>
<!-- END .cat-items -->
</div>
<!-- END of right part of content > .row -->
</div>
<!-- END of right part of content -->

<div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
    <?php get_sidebar(); ?>
</div>
<!-- END of left part with sidebar -->


</div>

</div>
</div><!-- END of .content -->
<script type="text/javascript">
    jQuery(document).ready(function () {
        jQuery("a.showhide").click(function (event) {
            event.preventDefault();
            jQuery(this).toggleClass("open");
            jQuery(this).closest("div").find(".hideme").toggle();
        });
    });
</script>



<script type="application/ld+json">
    {"@context":"https://schema.org","@type":"FAQPage","mainEntity":[
        <?php
        
        
        
        ?>
        {"@type":"Question","name":"FAQ 1","acceptedAnswer":
            {"@type":"Answer","text":"ANS 1"}},
        {"@type":"Question","name":"FAQ 2","acceptedAnswer":
            {"@type":"Answer","text":"ANS 2"}}
    ]}
</script>











<?php get_footer('shop');

?>