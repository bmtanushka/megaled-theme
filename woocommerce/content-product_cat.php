<?php
/**
 * The template for displaying product category thumbnails within loops.
 *
 * Override this template by copying it to yourtheme/woocommerce/content-product_cat.php
 *
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     1.6.4
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

global $woocommerce_loop;

// Store loop count we're currently on
if ( empty( $woocommerce_loop['loop'] ) )
	$woocommerce_loop['loop'] = 0;

// Store column count for displaying the grid
if ( empty( $woocommerce_loop['columns'] ) )
	$woocommerce_loop['columns'] = apply_filters( 'loop_shop_columns', 4 );

// Increase loop count
$woocommerce_loop['loop']++;
?>

<div class="cat-item">


    <?php do_action( 'woocommerce_before_subcategory', $category );

    //$term_link = get_term_link( $category );
    $term_link = wooexperts_term_link($category);
    ?>
    <a class="mega-link mega-cat-link" href="<?php echo esc_url( $term_link ); ?>">
    <?php
    /**
     * woocommerce_before_subcategory_title hook
     *
     * @hooked woocommerce_subcategory_thumbnail - 10
     */
    do_action( 'woocommerce_before_subcategory_title', $category );
    ?>
    </a>
    <div class="cat-item-info">
        <h2><?php echo $category->name;?></h2>
         <?php if ( $category->count > 1 ){
            //echo '<h3>'. apply_filters( 'woocommerce_subcategory_count_html',$category->count, $category ).'products</h3>';
         }?>
    </div>

    <div class="category_des">
        <?php // echo '<pre>'; print_r($category); echo '</pre>'; ?>
        <?php echo $category->description;?>
    </div>
    <?php do_action( 'woocommerce_after_subcategory', $category ); ?>

</div>