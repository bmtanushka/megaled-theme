<?php
/**
 * The Template for displaying products in a product category. Simply includes the archive template.
 *
 * Override this template by copying it to yourtheme/woocommerce/taxonomy-product_cat.php
 *
 * @author        WooThemes
 * @package    WooCommerce/Templates
 * @version     1.6.4
 */

if (!defined('ABSPATH')) exit; // Exit if accessed directly

$term_id_temp = get_queried_object()->term_id;
$curent_category = get_term_by('id', $term_id_temp, 'product_cat');
//echo "<pre>";
//print_r($curent_category);
//echo "</pre>";
//sprint($parent);
if ($curent_category->term_id ==201) {
    wc_get_template('archive-product-new_section.php');
}elseif ($curent_category->parent != 0) {
	//echo 'Dark';
	wc_get_template('archive-product.php'); 
} elseif ($curent_category->term_id ==6) {
    //echo 'light';
    wc_get_template('archive-product-root.php');
} else {
   //echo 'root';
    wc_get_template('archive-product-root.php');
}