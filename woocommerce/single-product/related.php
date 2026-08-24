<?php
/**
 * Related Products
 *
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     1.6.4
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
global $product, $woocommerce_loop;
if ( empty( $product ) || ! $product->exists() ) {
	return;
}

$related_term = woo_get_related_term($product->get_id());
if(!isset($related_term->term_id)){
    return false;
}

$product_ids = array(0);

if(isset($related_term->slug) && $related_term->slug){
    //$p_term = get_term($related_term->parent,'product_cat');
    $args = array('status'=>'publish','limit'=>10,'return'=>'ids','category'=>array($related_term->slug),'exclude'=>array($product->get_id()));
    $product_ids = wc_get_products($args);
}

$args = array(
    'post_type'            => 'product',
    'ignore_sticky_posts'  => 1,
    'no_found_rows'        => 1,
    'posts_per_page'       => 10,
    'orderby'              => 'rand',
    'post__in'             => $product_ids,
);


$products = new WP_Query( $args );
$woocommerce_loop['columns'] = isset($columns) ? $columns : 4;

if ( $products->have_posts() ) : ?>

	<div class="related products">

		<!-- <h2><?php //_e( 'Related Products', 'woocommerce' ); ?></h2> -->

		<?php woocommerce_product_loop_start(); ?>

			<?php while ( $products->have_posts() ) : $products->the_post(); ?>

				<?php wc_get_template_part( 'content', 'product' ); ?>

			<?php endwhile; // end of the loop. ?>

		<?php woocommerce_product_loop_end(); ?>

	</div>

<?php endif;

wp_reset_postdata();
