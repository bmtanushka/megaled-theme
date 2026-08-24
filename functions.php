<?php


// This Code for WordPress Dynamic Widget //
function mahbub_widget_areas() {
		
		register_sidebar( array (
			'name' => __( 'Top Right Section', 'Mahbub'),
			'id' => 'left_sidebar',
			'description' => __( 'This widget will display on Right Top Menu Bar', 'brightpage' ),
			'before_widget' => '<div class="single_sidebar">',
			'after_widget' => '</div>',
			'before_title' => '<h2>',
			'after_title' => '</h2>',
		) ); 

}
add_action( 'widgets_init', 'mahbub_widget_areas' );



/*
** Paste in functions.php
** Remove "Products" from Yoast SEO breadcrumbs in WooCommerce
*/
add_filter( 'wpseo_breadcrumb_links', function( $links ) {

    // Check if we're on a WooCommerce page
    // Checks if key 'ptarchive' is set
    // Checks if 'product' is the value of the key 'ptarchive', in position 1 in the links array 
    if ( is_woocommerce() && isset( $links[1]['ptarchive'] ) && 'product' === $links[1]['ptarchive'] ) {

        // True, remove 'Products' archive from breadcrumb links
        unset( $links[1] );
    
    }

    // Rebase array keys
    $links = array_values( $links );

    // Return modified array
    return $links;

});

// Include your functions files here
include('wooexperts.php'); 

// Add your theme support ( cf :  http://codex.wordpress.org/Function_Reference/add_theme_support )
add_theme_support( 'menus' );

// Register menus, use wp_nav_menu() to display menu to your template ( cf : http://codex.wordpress.org/Function_Reference/wp_nav_menu )
register_nav_menus( array(
	'main_menu' => __( 'Main menu', 'minimal-blank-theme' ),
    'top_level_menu1' => __('Top Level Menu',       'minimal-blank-theme'),
    'led-ligiting-menu' => __('LED Lighting Menu',       'minimal-blank-theme'),
    'led-electronics-menu' => __('LED Electronic Menu',       'minimal-blank-theme'),
    'led-display-signage-menu' => __('LED Display Signage Menu',       'minimal-blank-theme'),
    'led-ligiting-sub-menu' => __('LED Lighting Sub Menu',       'minimal-blank-theme'),
    'led-electronics-sub-menu' => __('LED Electronic Sub Menu',       'minimal-blank-theme'),
    'led-display-signage-sub-menu' => __('LED Display Signage Sub Menu',       'minimal-blank-theme'),
    'a-z-menu' => __('A - Z Menu',       'minimal-blank-theme'),
) );

// Register sidebars
if( function_exists( 'register_sidebar' ) ) {
	register_sidebar( array(
		'name' => 'Main Sidebar',
		'id' => 'main-sidebar',
		'description' => '',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget' => '</div>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	register_sidebar( array(
		'name' => 'Category Sidebar',
		'id' => 'category-sidebar',
		'description' => '',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget' => '</div>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
}
function wpb_first_and_last_menu_class($items) {
    if ($items[1] !== null) {
        $items[1]->classes[] = 'first';
    }
    if ($items[count($items)] !== null) {
        $items[count($items)]->classes[] = 'last';
    }
    return $items;
}
add_filter('wp_nav_menu_objects', 'wpb_first_and_last_menu_class');

function sprint($var){
    echo'<div style="background:#ffffff;color:#000000"><pre>';
    print_r($var);
    echo'</pre></div>';
}
define('WOOCOMMERCE_USE_CSS', true);
add_filter('woocommerce_enqueue_styles', '__return_false');
add_theme_support('woocommerce');

function woocommerce_style_sheet()
{
    wp_register_style('woocommerce', get_stylesheet_directory_uri() . '/woocommerce/woocommerce.css');
    if (class_exists('woocommerce')) {
        wp_enqueue_style('woocommerce');
    }
}

add_action('wp_enqueue_scripts', 'woocommerce_style_sheet');

add_filter('woocommerce_product_subcategories_args', 'woocommerce_show_empty_categories');
function woocommerce_show_empty_categories($cat_args)
{
    $cat_args['hide_empty'] = 0;
    return $cat_args;
}

function wptutsplus_admin_styles() {
    wp_register_style( 'wptuts_admin_stylesheet', get_stylesheet_directory_uri() .'/style.css' );
    wp_enqueue_style( 'wptuts_admin_stylesheet' );
}
//add_action( 'admin_enqueue_scripts', 'wptutsplus_admin_styles' );
remove_action( 'woocommerce_product_tabs', 'woocommerce_product_reviews_tab', 30);
remove_action( 'woocommerce_product_tab_panels', 'woocommerce_product_reviews_panel', 30);

if (!function_exists('woocommerce_template_single_excerpt')) {
    function woocommerce_template_single_excerpt( $post ) {
        global $post;
        if ($post->post_excerpt) echo do_shortcode(wpautop(wptexturize($post->post_excerpt)));
    }
}

function my_attachments( $attachments )
{
    $args = array(

        // title of the meta box (string)
        'label'         => 'Product Image gallery',

        // all post types to utilize (string|array)
        'post_type'     => array( 'product','project' ),

        // allowed file type(s) (array) (image|video|text|audio|application)
        'filetype'      => null,  // no filetype limit

        // include a note within the meta box (string)
        'note'          => 'Attach files here!',

        // text for 'Attach' button in meta box (string)
        'button_text'   => __( 'Attach Files', 'attachments' ),

        // text for modal 'Attach' button (string)
        'modal_text'    => __( 'Attach', 'attachments' ),

        /**
         * Fields for the instance are stored in an array. Each field consists of
         * an array with three keys: name, type, label.
         *
         * name  - (string) The field name used. No special characters.
         * type  - (string) The registered field type.
         *                  Fields available: text, textarea
         * label - (string) The label displayed for the field.
         */

        'fields'        => array(
            array(
                'name'  => 'title',                          // unique field name
                'type'  => 'text',                           // registered field type
                'label' => 'Title Caption',     // label to display
            ),
            array(
                'name'  => 'alt',                          // unique field name
                'type'  => 'text',                           // registered field type
                'label' => 'Alt Tag',     // label to display
            ),
            array(
                'name'  => 'video',                      // unique field name
                'type'  => 'textarea',                           // registered field type
                'label' => 'Embed', // label to display
            ),
            array(
                'name'  => 'thumbnail_s',                      // unique field name
                'type'  => 'text',                           // registered field type
                'label' => 'Embed thumbnail ("youtube" or empty)', // label to display

            ),
        ),

    );

    $attachments->register( 'img_attachments', $args ); // unique instance name
}

add_action( 'attachments_register', 'my_attachments' );


function the_project_gallery($post_id){
    //echo'connect project '.$post_id;
   ?>


<?php


get_template_part('dom.php');
$tmp_x=-1;
$attachments_img = new Attachments( 'img_attachments' ); /* pass the instance name */
echo'<div style="display: none;">';
if( $attachments_img->exist() ) {
    while( $attachments_img->get() ){
        $tmp_x=$tmp_x+1;
        if($attachments_img->field('video')!=''){
            $videoEmbed = $attachments_img->field('video');
            $doc = new DOMDocument();
            $doc->loadHTML($videoEmbed);

            $src = $doc->getElementsByTagName('iframe')->item(0)->getAttribute('src');
            $src=str_replace('//www.youtube.com/embed/','//img.youtube.com/vi/',$src);

            echo '<div id="video-'. $post_id.$tmp_x.'">'.$attachments_img->field('video').'</div>';
        }
    }
}









echo '</div>';
?>
<ul class="bxslider_gal<?php echo $post_id;?> project_class">
    <?php

    $tmp_x=-1;

    $attachments_img = new Attachments( 'img_attachments' );
    if( $attachments_img->exist() ) {
        while( $attachments_img->get() ){
            $tmp_x=$tmp_x+1;
            if($attachments_img->field('video')==''){



                if($attachments_img->field('alt')==''){$image_alt = get_post_meta($attachments_img->id(), '_wp_attachment_image_alt', true);}else{
                    $image_alt=$attachments_img->field('alt');
                }
                if($attachments_img->field('title')==''){$image_title = get_the_title($attachments_img->id());}else{
                    $image_title=$attachments_img->field('title');
                }
                //$image_caption = $attachment->post_excerpt;
                //$image_description = $image->post_content;


                echo '<li style="text-align: center;xmax-height: 240px;overflow: hidden;"><a class="fancybox"   rel="f-gall'. $post_id.'" href="'.$attachments_img->url().'"  title="'.$image_title.'">';
                echo'<img src="'. $attachments_img->src( 'full' ).'" class="bx_slider_images_2"  alt="'.$image_alt.'" title="'.$image_title.'" style="width:100%;">';
                echo'</a></li>';
            }else{
                $videoEmbed = $attachments_img->field('video');
                $doc = new DOMDocument();
                $doc->loadHTML($videoEmbed);

                $src = $doc->getElementsByTagName('iframe')->item(0)->getAttribute('src');
                $src=str_replace('//www.youtube.com/embed/','//img.youtube.com/vi/',$src);
                if($attachments_img->field( 'thumbnail_s' )=='youtube'){
                    $src = $doc->getElementsByTagName('iframe')->item(0)->getAttribute('src');
                    $src=str_replace('//www.youtube.com/embed/','//img.youtube.com/vi/',$src);
                    $src=str_replace('?feature=player_detailpage','',$src);
                    $src=$src.'/0.jpg';
                }else{
                    $src=$attachments_img->src( 'thumbnail-project' );
                }
                echo '<li style="text-align:center;">
                    <a  class="fancybox" rel="f-gall'. $post_id.'" href="#video-'.$post_id.$tmp_x.'" style="opacity:1;">
                    <img src="/wp-content/uploads/2021/10/playBtn.png" class="play_btn_2" title="'.$attachments_img->field( 'title' ).'" style="position:absolute;">
                    </a>

					<img src="'. $src.'"  title="'.$attachments_img->field( 'title' ).'" class="bx_slider_images" style="" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs.">
				</li>';
            }
        }
    }

    ?>
</ul>
<div id="bx-pager<?php echo $post_id;?>" class="small-slider<?php echo $post_id;?> small-slider" style="display:none;">
    <?php
    $tmp_x=-1;
    $attachments_img = new Attachments( 'img_attachments' );
    if( $attachments_img->exist() ) {
        while( $attachments_img->get() ){
            $tmp_x=$tmp_x+1;
            if($attachments_img->field('video')==''){

                echo '<li><a data-slide-index="'.$tmp_x.'" href=""><img class="ib" src="'.$attachments_img->src( 'thumbnail-project' ).'" style="height:45px;display: inline-block;" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs." /></a></li>';
                echo '</a></li>';
            }else{

                $videoEmbed = $attachments_img->field('video');
                $doc = new DOMDocument();
                $doc->loadHTML($videoEmbed);

                $src = $doc->getElementsByTagName('iframe')->item(0)->getAttribute('src');
                $src=str_replace('//www.youtube.com/embed/','//img.youtube.com/vi/',$src);
                if($attachments_img->field( 'thumbnail_s' )=='youtube'){
                    $src = $doc->getElementsByTagName('iframe')->item(0)->getAttribute('src');
                    $src=str_replace('//www.youtube.com/embed/','//img.youtube.com/vi/',$src);
                    $src=str_replace('?feature=player_detailpage','',$src);
                    $src=$src.'/0.jpg';
                }else{
                    $src=$attachments_img->src( 'thumbnail-project' );
                }
                ?>
                <li><a data-slide-index="<?php echo $tmp_x;?>" href="">
                        <img src="<?php echo get_stylesheet_directory_uri().'/gallery/video_watermark_t.png';?>" style="position:absolute;" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs."></a>
                    <img class="ib" src="<?php echo $src;?>" style="display: inline-block;" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs."/></li>
            <?php }

        }}
    ?>
</div>
<script>
    jQuery(document).ready(function(){
    jQuery('.bxslider_gal<?php echo $post_id;?>').bxSlider({
        auto: false,
        controls: true,
        speed: 100,
        responsive: true,
        adaptiveHeight: true
    }); 
    });
   //$("a.fancybox, a.iframe").fancybox();

</script>
<?php
//the_post_thumbnail('thumbnail-project');

}

// determine the topmost parent of a term
function get_term_top_most_parent($term_id, $taxonomy){
    // start from the current term
    $parent  = get_term_by( 'id', $term_id, $taxonomy);
    // climb up the hierarchy until we reach a term with parent = '0'
    while ($parent->parent != '0'){
        $term_id = $parent->parent;

        $parent  = get_term_by( 'id', $term_id, $taxonomy);
    }
    return $parent;
}

// so once you have this function you can just loop over the results returned by wp_get_object_terms

function hey_top_parents($taxonomy, $results = 1) {
    // get terms for current post
    $terms = wp_get_object_terms( get_the_ID(), $taxonomy );
    // set vars
    $top_parent_terms = array();
    foreach ( $terms as $term ) {
        //get top level parent
        $top_parent = get_term_top_most_parent( $term->term_id, $taxonomy );
        //check if you have it in your array to only add it once
        if ( !in_array( $top_parent, $top_parent_terms ) ) {
            $top_parent_terms[] = $top_parent;
        }
    }
    // build output (the HTML is up to you)


    foreach ( $top_parent_terms as $term ) {

        $r = '<ul>';
        $r .= '<li><a href="'. get_term_link( $term->slug, $taxonomy ) . '">' . $term->name . '</a></li>';
    }
    $r .= '</ul>';

    // return the results
    return $r;

}
function vs_get_childrens($term_id){
$taxonomy_name = 'product_cat';
$termchildren = get_term_children( $term_id, $taxonomy_name );
$ids=array();
echo '<ul>';
foreach ( $termchildren as $child ) {
    $term = get_term_by( 'id', $child, $taxonomy_name );
    $ids[]= $term->term_id;
}
return $ids;
}

function woocommerce_category_image() {
    if ( is_product_category() ){
        global $wp_query;
        $cat = $wp_query->get_queried_object();
        $thumbnail_id = get_woocommerce_term_meta( $cat->term_id, 'thumbnail_id', true );
        $image = wp_get_attachment_url( $thumbnail_id );
        $thumb = wp_get_attachment_image_src( $thumbnail_id,'thumbnail-project' );
        $url = $thumb['0'];
        if ( $image ) {
            echo '<img src="' . $url . '" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs." />';
        }
    }
}


function remove_core_updates(){
global $wp_version;return(object) array('last_checked'=> time(),'version_checked'=> $wp_version,);
}
//add_filter('pre_site_transient_update_core','remove_core_updates');
//add_filter('pre_site_transient_update_plugins','remove_core_updates');
//add_filter('pre_site_transient_update_themes','remove_core_updates');

/**
 * Display second level term (product category) in permalinks & breadcrumbs
 */
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

function pm_get_product_term($post = null, $last_level_term = null) {
	if(!empty($post)) {
		$post = (is_numeric()) ? get_post($post) : $post;

		// Get last-level terms ancestors
		$post_terms = (array) wp_get_post_terms($post->ID, 'product_cat', array('orderby' => 'term_id'));
		$last_level_term = end($post_terms);

		// Use last-levet term in permalinks & breadcrumbs if the product is assigned to 'programmable-dmx-controllers' category
		if(has_term(array('programmable-dmx-controllers', 'stand-alone-dmx-controllers'), 'product_cat', $post)) {
			return $last_level_term;
		}
	}

	// Stop if no term set
	if(empty($last_level_term->term_id)) { return ''; }

	$ancestors = get_ancestors($last_level_term->term_id, 'product_cat', 'taxonomy');

	// How many levels we have?
	$count = count($ancestors);

	if($count >= 1) {
		$replacement_term = get_term($ancestors[0], 'product_cat');
	}

	return (!empty($replacement_term)) ? $replacement_term : '';
}

add_filter('permalink_manager_filter_term_slug', 'pm_shorten_category_base', 9, 3);
add_filter('permalink_manager_filter_default_term_slug', 'pm_shorten_category_base', 9, 3);
function pm_shorten_category_base($replacement, $term, $element) {
  if(!empty($element->ID) && $term->taxonomy == 'product_cat') {
		// Get last-level terms ancestors
		$replacement_term = pm_get_product_term($post);
		$replacement = $replacement_term->slug;
  } else {
		$replacement_term = pm_get_product_term(null, $term);
		$replacement = "{$replacement_term->slug}/{$term->slug}";
	}

  return $replacement;
}


function pm_filter_breadcrumbs($trail) {
	global $post;

	$breadcrumbs = $trail->breadcrumbs;

	if(is_product()) {
		$new_breadcrumbs[0] = $breadcrumbs[0];

		$second_level_term = pm_get_product_term($post);
		if(!empty($second_level_term->term_id)) {
			$new_breadcrumbs[1] = new bcn_breadcrumb($second_level_term->name, null, array(), get_term_link($second_level_term->term_id, $second_level_term->taxonomy), $second_level_term->term_id);
		}
	} else if(is_product_category()) {
		$new_breadcrumbs[0] = $breadcrumbs[0];

		$second_level_term = pm_get_product_term(null, get_queried_object());
		if(!empty($second_level_term->term_id)) {
			$new_breadcrumbs[1] = new bcn_breadcrumb($second_level_term->name, null, array(), get_term_link($second_level_term->term_id, $second_level_term->taxonomy), $second_level_term->term_id);
		}
	}

	// Set new breadcrumbs
	if(!empty($new_breadcrumbs)) {
		$trail->breadcrumbs = $new_breadcrumbs;
	}
}
add_action('bcn_after_fill', 'pm_filter_breadcrumbs');

//add_action('template_redirect', 'pm_redirect_posts_from_404', 1);
function pm_redirect_posts_from_404() {
	global $wp, $wpdb, $wp_query, $pm_query;

	if(is_front_page() || is_home()) {
		return;
	}

	if(is_404() || (empty($pm_query))) {
		$slug = basename($wp->request);

		$element = $wpdb->get_row($wpdb->prepare("
			SELECT * FROM {$wpdb->posts}
			WHERE post_name = %s
			AND post_status = 'publish'
			",
			$slug
		));

		if(!empty($element->ID)) {
			$url = get_permalink($element->ID);
		}

		if(!empty($url)) {
			wp_safe_redirect($url, 301);
			exit();
		}
	}
}

add_filter( 'term_link', 'devvn_product_cat_permalink',999, 3 );
function devvn_product_cat_permalink( $url, $term, $taxonomy ){
	switch ($taxonomy):
		case 'product_cat':
			$taxonomy_slug = 'product-category'; //Change product-category to your product category slug
			if(strpos($url, $taxonomy_slug) === FALSE) break;
			$url = str_replace('/' . $taxonomy_slug, '', $url);
			break;
	endswitch;
	return $url;
}
// Add our custom product cat rewrite rules
function devvn_product_category_rewrite_rules($flash = false) {
	$terms = get_terms( array(
		'taxonomy' => 'product_cat',
		'post_type' => 'product',
		'hide_empty' => false,
	));
	if($terms && !is_wp_error($terms)){
		$siteurl = esc_url(home_url('/'));
		foreach ($terms as $term){
			$term_slug = $term->slug;
			$baseterm = str_replace($siteurl,'',get_term_link($term->term_id,'product_cat'));
			add_rewrite_rule($baseterm.'?$','index.php?product_cat='.$term_slug,'top');
			add_rewrite_rule($baseterm.'page/([0-9]{1,})/?$', 'index.php?product_cat='.$term_slug.'&paged=$matches[1]','top');
			add_rewrite_rule($baseterm.'(?:feed/)?(feed|rdf|rss|rss2|atom)/?$', 'index.php?product_cat='.$term_slug.'&feed=$matches[1]','top');
		}
	}
	if ($flash == true)
		flush_rewrite_rules(false);
}
add_action('init', 'devvn_product_category_rewrite_rules');
/*Fix 404 when creat new term*/
add_action( 'create_term', 'devvn_new_product_cat_edit_success', 999, 2 );
function devvn_new_product_cat_edit_success( $term_id, $taxonomy ) {
	devvn_product_category_rewrite_rules(true);
}

//Product URL Modify
function devvn_remove_slug( $post_link, $post ) {
	if ( !in_array( get_post_type($post), array( 'product' ) ) || 'publish' != $post->post_status ) {
		return $post_link;
	}
	if('product' == $post->post_type){
		$post_link = str_replace( '/product/', '/', $post_link ); //replace "product" to your slug
	}else{
		$post_link = str_replace( '/' . $post->post_type . '/', '/', $post_link );
	}
	return $post_link;
}

add_filter( 'post_type_link', 'devvn_remove_slug',999,2);
function devvn_woo_product_rewrite_rules($flash = false) {
	global $wp_post_types, $wpdb;
	$siteLink = esc_url(home_url('/'));
	foreach ($wp_post_types as $type=>$custom_post) {
		if($type == 'product'){
			if ($custom_post->_builtin == false) {
				$querystr = "SELECT {$wpdb->posts}.post_name, {$wpdb->posts}.ID
                            FROM {$wpdb->posts} 
                            WHERE {$wpdb->posts}.post_status = 'publish'
                            AND {$wpdb->posts}.post_type = '{$type}'";
				$posts = $wpdb->get_results($querystr, OBJECT);
				foreach ($posts as $post) {
					$current_slug = get_permalink($post->ID);
					$base_product = str_replace($siteLink,'',$current_slug);
					add_rewrite_rule($base_product.'?$', "index.php?{$custom_post->query_var}={$post->post_name}", 'top');
				}
			}
		}
	}
	if ($flash == true)
		flush_rewrite_rules(false);
}
add_action('init', 'devvn_woo_product_rewrite_rules');
/*Fix 404*/
function devvn_woo_new_product_post_save($post_id){
	global $wp_post_types;
	$post_type = get_post_type($post_id);
	foreach ($wp_post_types as $type=>$custom_post) {
		if ($custom_post->_builtin == false && $type == $post_type) {
			devvn_woo_product_rewrite_rules(true);
		}
	}
}
add_action('wp_insert_post', 'devvn_woo_new_product_post_save');


/*  Get The List Of tags From All Products */

function display_all_product_tags(){
$terms = get_terms( array(
'hide_empty' => false, // only if you want to hide false
'taxonomy' => 'product_tag',
)
);
$html = '';
if($terms){
$html .= '<ul>';
	foreach($terms as $term){
	$html .= "<li>$term->name</li>";
	}
$html .= '</ul>';
}
return $html;
}

function register_my_footer_menu() {
  register_nav_menu('footer-menu',__( 'Footer Menu' ));
}
add_action( 'init', 'register_my_footer_menu' );

function accordian_shortcode( $atts, $content = null ) {
	return '<div id="accordion" class="panel-group" role="tablist" aria-multiselectable="true">' . do_shortcode($content) . '</div>';
}
add_shortcode( 'accordion', 'accordian_shortcode' );

function accordian_title_shortcode( $atts, $content = null ) {
	$a = shortcode_atts( array(
		'code' => 'One',
	), $atts );
	return '<div class="panel panel-default"><div id="heading'.$a["code"].'" class="panel-heading active" role="tab"><a role="button" href="#collapse'.$a["code"].'" data-toggle="collapse" aria-expanded="false" aria-controls="collapse'.$a["code"].'"><h4 class="panel-title">' . do_shortcode($content) . '</h4></a></div>';
}
add_shortcode( 'title', 'accordian_title_shortcode' );

function accordian_body_shortcode( $atts, $content = null ) {
	$b = shortcode_atts( array(
		'code' => 'One',
        'in' => '',
	), $atts );
	return '<div id="collapse'.$b["code"].'" class="panel-collapse collapse '.$b["in"].'" role="tabpanel" aria-labelledby="heading'.$b["code"].'"><div class="panel-body">' . do_shortcode($content) . '</div></div></div>';
}
add_shortcode( 'body', 'accordian_body_shortcode' );

remove_filter( 'the_content', 'wpautop' );
add_filter( 'the_content', 'wpautop' , 12);

function custom_fields_admin_js() {
    echo '<script type="text/javascript">
    jQuery(document).ready(function() { 
        jQuery(window).load(function() { 
            jQuery(".lowHeight textarea").css("height","100px");
        });
    });
    </script>';
}
add_action('admin_footer', 'custom_fields_admin_js');

add_action('post_submitbox_misc_actions','add_full_image_btn',999,1);
function add_full_image_btn($post){
    if(isset($post->post_type) && $post->post_type=='product'){
        $medium_slider = (int)get_post_meta($post->ID,'_medium_slider', true);
        $checked = $medium_slider ? 'checked' : '';
        echo  '<div class="misc-pub-section misc-pub-section-last">';
        echo  '<label><input type="checkbox" value="1" name="medium_slider" '.$checked.' /><strong>Medium Slider</strong></label>';
        echo  '</div>';

        $full_slider = (int)get_post_meta($post->ID,'_full_slider', true);
        $checked = $full_slider ? 'checked' : '';
        echo  '<div class="misc-pub-section misc-pub-section-last">';
        echo  '<label><input type="checkbox" value="1" name="full_slider" '.$checked.' /><strong>Full Slider</strong></label>';
        echo  '</div>';
    }
}

add_action('save_post','set_post_default_category',10,3);
function set_post_default_category($post_id,$post,$update){
    if(wp_is_post_revision($post_id)){
        return;
    }
    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE){
        return;
    }
    if('product' !== $post->post_type){
        return;
    }
    $medium_slider = isset($_POST['medium_slider']) ? $_POST['medium_slider'] : 0;
    if($medium_slider){
        update_post_meta($post_id,'_medium_slider',$medium_slider);
    }
    else
    {
        delete_post_meta($post_id,'_medium_slider');
    }

    $full_slider = isset($_POST['full_slider']) ? $_POST['full_slider'] : 0;
    if($full_slider){
        update_post_meta($post_id,'_full_slider',$full_slider);
    }
    else
    {
        delete_post_meta($post_id,'_full_slider');
    }
}

remove_action( 'wp_head', 'feed_links_extra', 3 ); // Display the links to the extra feeds such as category feeds
remove_action( 'wp_head', 'feed_links', 2 ); // Display the links to the general feeds: Post and Comment Feed




//Register Meta Box
function rm_register_meta_box() {
    add_meta_box( 'rm-meta-box-id', esc_html__( 'Quck Buttons', 'text-domain' ), 'rm_meta_box_callback', 'product', 'advanced', 'high' );
}
add_action( 'add_meta_boxes', 'rm_register_meta_box');
 
//Add field
function rm_meta_box_callback( $meta_id ) {
 
    $outline = '<button id="quickButton">Add product slider img</button><br/><br/><button id="quickButton2">Add product slider img</button>
            <script>
            jQuery("#quickButton").click(function(){
                
                jQuery("html, body").animate({
                    scrollTop: jQuery(".attachments-invoke-wrapper").offset().top - 200
                }, 800);
                setTimeout(function () {
                   jQuery("a.button.attachments-invoke").click(); 
                }, 1000);                
                return false;
            });
            jQuery("#quickButton2").click(function(){
                
                jQuery("html, body").animate({
                    scrollTop: jQuery(".attachments-invoke-wrapper").offset().top - 200
                }, 800);
                return false;
            });
            </script>';
 
    echo $outline;
}

// Remove dashicons in frontend for unauthenticated users
//add_action( 'wp_enqueue_scripts', 'bsc_dequeue_dashicons' );
//function bsc_dequeue_dashicons() {
//    if ( ! is_user_logged_in() ) {
//        wp_deregister_style( 'dashicons' );
//    }
//}

function smartwp_remove_wp_block_library_css(){
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
    wp_dequeue_style( 'wc-block-style' ); // Remove WooCommerce block CSS
} 
add_action( 'wp_enqueue_scripts', 'smartwp_remove_wp_block_library_css', 100 );


/** Disable WooCommerce  Styles and Scripts*/
add_action( 'wp_enqueue_scripts', 'dequeue_woocommerce_styles_scripts', 99 );
function dequeue_woocommerce_styles_scripts() {
    if ( function_exists( 'is_woocommerce' ) ) {
        if ( is_front_page() ) {
            wp_dequeue_style( 'woocommerce-general' );
            wp_dequeue_style( 'woocommerce-layout' );
            wp_dequeue_style( 'woocommerce-smallscreen' );
            wp_dequeue_style( 'woocommerce_frontend_styles' );
            wp_dequeue_style( 'woocommerce_fancybox_styles' );
            wp_dequeue_style( 'woocommerce_chosen_styles' );
            wp_dequeue_style( 'woocommerce_prettyPhoto_css' );
            
            wp_dequeue_script( 'wc_price_slider' );
            wp_dequeue_script( 'wc-single-product' );
            wp_dequeue_script( 'wc-add-to-cart' );
            wp_dequeue_script( 'wc-cart-fragments' );
            wp_dequeue_script( 'wc-checkout' );
            wp_dequeue_script( 'wc-add-to-cart-variation' );
            wp_dequeue_script( 'wc-single-product' );
            wp_dequeue_script( 'wc-cart' );
            wp_dequeue_script( 'wc-chosen' );
            wp_dequeue_script( 'woocommerce' );
        }
    }
}
/** Disable WooCommerce  Block Styles */
function disable_woocommerce_block_styles() {
  wp_dequeue_style( 'wc-blocks-style' );
}
//add_action( 'wp_enqueue_scripts', 'disable_woocommerce_block_styles' );


// The code for displaying WooCommerce Product Custom Fields
add_action( 'woocommerce_product_options_general_product_data', 'woocommerce_product_custom_fields' ); 

// Following code Saves  WooCommerce Product Custom Fields
add_action( 'woocommerce_process_product_meta', 'woocommerce_product_custom_fields_save' );


function woocommerce_product_custom_fields () {
    global $woocommerce, $post;
    echo '<div class=" product_custom_field ">';
        woocommerce_wp_text_input(
            array(
                'id' => '_shopify_id',
                'placeholder' => 'Shoipify Product ID',
                'label' => __('Shoipify Product ID', 'woocommerce'),
                'type' => 'number',
                'custom_attributes' => array(
                    'step' => 'any',
                    'min' => '0'
                )
            )
        );
    echo '</div>';
}

function woocommerce_product_custom_fields_save($post_id)
{
    // Shoipify Product ID
    $woocommerce_shopify_id = $_POST['_shopify_id'];
    if (!empty($woocommerce_shopify_id))
        update_post_meta($post_id, '_shopify_id', esc_attr($woocommerce_shopify_id));
    else
        update_post_meta($post_id, '_shopify_id', '');
}


function woocommerce_custom_fields_display_1()
{
    
    global $post;
    $product = wc_get_product($post->ID);
    $woocommerce_shopify_id = $product->get_meta('_shopify_id');
    if ($woocommerce_shopify_id) {
        echo "<div id='product-component-".$woocommerce_shopify_id."'></div>";
        echo '<script type="text/javascript">
            /*<![CDATA[*/
            (function () {
              var scriptURL = \'https://sdks.shopifycdn.com/buy-button/latest/buy-button-storefront.min.js\';
              if (window.ShopifyBuy) {
                if (window.ShopifyBuy.UI) {
                  ShopifyBuyInit();
                } else {
                  loadScript();
                }
              } else {
                loadScript();
              }
              function loadScript() {
                var script = document.createElement(\'script\');
                script.async = true;
                script.src = scriptURL;
                (document.getElementsByTagName(\'head\')[0] || document.getElementsByTagName(\'body\')[0]).appendChild(script);
                script.onload = ShopifyBuyInit;
              }
              function ShopifyBuyInit() {
                var client = ShopifyBuy.buildClient({
                  domain: \'megaledltd.myshopify.com\',
                  storefrontAccessToken: \'e94a19cb07263515503e2b2dc119af74\',
                });
                ShopifyBuy.UI.onReady(client).then(function (ui) {
                  ui.createComponent(\'product\', {
                    id: \''.$woocommerce_shopify_id.'\',
                    node: document.getElementById(\'product-component-'.$woocommerce_shopify_id.'\'),
                    moneyFormat: \'%C2%A3%7B%7Bamount%7D%7D\',
                    options: {
              "product": {
                "styles": {
                  "product": {
                    "@media (min-width: 601px)": {
                      "max-width": "calc(25% - 20px)",
                      "margin-left": "20px",
                      "margin-bottom": "50px"
                    }
                  },
                  "button": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold",
                    "font-size": "18px",
                    "width": "100%",
                    "padding-top": "17px",
                    "padding-bottom": "17px",
                    "top": "-10px",
                    "position": "relative",
                    ":hover": {
                      "background-color": "#1a88bf"
                    },
                    "background-color": "#1d97d4",
                    ":focus": {
                      "background-color": "#1a88bf"
                    },
                    "border-radius": "4px",
                    "padding-left": "59px",
                    "padding-right": "59px"
                  },
                  "quantityInput": {
                    "font-size": "18px",
                    "padding-top": "17px",
                    "padding-bottom": "17px"
                  }
                },
                "contents": {
                  "img": false,
                  "title": false,
                  "price": false
                },
                "text": {
                  "button": "ADD TO CART"
                },
                "googleFonts": [
                  "Oxygen"
                ]
              },
              "productSet": {
                "styles": {
                  "products": {
                    "@media (min-width: 601px)": {
                      "margin-left": "-20px"
                    }
                  }
                }
              },
              "modalProduct": {
                "contents": {
                  "img": false,
                  "imgWithCarousel": true
                },
                "styles": {
                  "product": {
                    "@media (min-width: 601px)": {
                      "max-width": "100%",
                      "margin-left": "0px",
                      "margin-bottom": "0px"
                    }
                  },
                  "button": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold",
                    "font-size": "18px",
                    "padding-top": "17px",
                    "padding-bottom": "17px",
                    ":hover": {
                      "background-color": "#1a88bf"
                    },
                    "background-color": "#1d97d4",
                    ":focus": {
                      "background-color": "#1a88bf"
                    },
                    "border-radius": "4px",
                    "padding-left": "59px",
                    "padding-right": "59px"
                  },
                  "quantityInput": {
                    "font-size": "18px",
                    "padding-top": "17px",
                    "padding-bottom": "17px"
                  }
                },
                "googleFonts": [
                  "Oxygen"
                ],
                "text": {
                  "button": "Add to cart"
                }
              },
              "option": {
                "styles": {
                  "label": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold",
                    "margin-top" : "0 !important"
                  },
                  "select": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold"
                  }
                },
                "googleFonts": [
                  "Oxygen"
                ]
              },
              "cart": {
                "styles": {
                  "button": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold",
                    "font-size": "18px",
                    "padding-top": "17px",
                    "padding-bottom": "17px",
                    ":hover": {
                      "background-color": "#1a88bf"
                    },
                    "background-color": "#1d97d4",
                    ":focus": {
                      "background-color": "#1a88bf"
                    },
                    "border-radius": "4px"
                  },
                  "title": {
                    "color": "#000000"
                  },
                  "header": {
                    "color": "#000000"
                  },
                  "lineItems": {
                    "color": "#000000"
                  },
                  "subtotalText": {
                    "color": "#000000"
                  },
                  "subtotal": {
                    "color": "#000000"
                  },
                  "notice": {
                    "color": "#000000"
                  },
                  "currency": {
                    "color": "#000000"
                  },
                  "close": {
                    "color": "#000000",
                    ":hover": {
                      "color": "#000000"
                    }
                  },
                  "empty": {
                    "color": "#000000"
                  },
                  "noteDescription": {
                    "color": "#000000"
                  },
                  "discountText": {
                    "color": "#000000"
                  },
                  "discountIcon": {
                    "fill": "#000000"
                  },
                  "discountAmount": {
                    "color": "#000000"
                  },
                  "cart": {
                    "background-color": "#e6fffc"
                  },
                  "footer": {
                    "background-color": "#e6fffc"
                  }
                },
                "text": {
                  "title": "CART:",
                  "total": "SUBTOTAL .. < EXCLUDING VAT >",
                  "notice": "< UK VAT @ 20% > billed at checkout.  MegaLED Ltd shopping cart by SHOPIFY  256bit SSL security.",
                  "button": "CHECKOUT AND  PAY >",
                  "noteDescription": "Order Instructions:"
                },
                "contents": {
                  "note": true
                },
                "googleFonts": [
                  "Oxygen"
                ]
              },
              "toggle": {
                "styles": {
                  "toggle": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold",
                    "background-color": "#1d97d4",
                    ":hover": {
                      "background-color": "#1a88bf"
                    },
                    ":focus": {
                      "background-color": "#1a88bf"
                    }
                  },
                  "count": {
                    "font-size": "18px"
                  }
                },
                "googleFonts": [
                  "Oxygen"
                ]
              },
              "lineItem": {
                "styles": {
                  "variantTitle": {
                    "color": "#000000"
                  },
                  "title": {
                    "color": "#000000"
                  },
                  "price": {
                    "color": "#000000"
                  },
                  "fullPrice": {
                    "color": "#000000"
                  },
                  "discount": {
                    "color": "#000000"
                  },
                  "discountIcon": {
                    "fill": "#000000"
                  },
                  "quantity": {
                    "color": "#000000"
                  },
                  "quantityIncrement": {
                    "color": "#000000",
                    "border-color": "#000000"
                  },
                  "quantityDecrement": {
                    "color": "#000000",
                    "border-color": "#000000"
                  },
                  "quantityInput": {
                    "color": "#000000",
                    "border-color": "#000000"
                  }
                }
              }
            },
                  });
                });
              }
            })();
            /*]]>*/
            </script>';   
    }
    
}

function woocommerce_custom_fields_display()
{
    global $post;
    $product = wc_get_product($post->ID);
    $woocommerce_shopify_id = $product->get_meta('_shopify_id');
    
    if ($woocommerce_shopify_id) {
        echo '<script type="text/javascript">
            /*<![CDATA[*/
            (function () {
              var scriptURL = \'https://sdks.shopifycdn.com/buy-button/latest/buy-button-storefront.min.js\';
              if (window.ShopifyBuy) {
                if (window.ShopifyBuy.UI) {
                  ShopifyBuyInit();
                } else {
                  loadScript();
                }
              } else {
                loadScript();
              }
              function loadScript() {
                var script = document.createElement(\'script\');
                script.async = true;
                script.src = scriptURL;
                (document.getElementsByTagName(\'head\')[0] || document.getElementsByTagName(\'body\')[0]).appendChild(script);
                script.onload = ShopifyBuyInit;
              }
              function ShopifyBuyInit() {
                var client = ShopifyBuy.buildClient({
                  domain: \'megaledltd.myshopify.com\',
                  storefrontAccessToken: \'e94a19cb07263515503e2b2dc119af74\',
                });
                ShopifyBuy.UI.onReady(client).then(function (ui) {
                  ui.createComponent(\'product\', {
                    id: \''.$woocommerce_shopify_id.'\',
                    node: document.getElementById(\'product-component-'.$woocommerce_shopify_id.'\'),
                    moneyFormat: \'%C2%A3%7B%7Bamount%7D%7D\',
                    options: {
              "product": {
                "styles": {
                  "product": {
                    "@media (min-width: 601px)": {
                      "max-width": "calc(25% - 20px)",
                      "margin-left": "20px",
                      "margin-bottom": "50px"
                    }
                  },
                  "button": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold",
                    "font-size": "18px",
                    "padding-top": "17px",
                    "padding-bottom": "17px",
                    ":hover": {
                      "background-color": "#1a88bf"
                    },
                    "background-color": "#1d97d4",
                    ":focus": {
                      "background-color": "#1a88bf"
                    },
                    "border-radius": "4px",
                    "padding-left": "59px",
                    "padding-right": "59px"
                  },
                  "quantityInput": {
                    "font-size": "18px",
                    "padding-top": "17px",
                    "padding-bottom": "17px"
                  }
                },
                "contents": {
                  "img": false,
                  "title": false,
                  "price": false
                },
                "text": {
                  "button": "BUY NOW"
                },
                "googleFonts": [
                  "Oxygen"
                ]
              },
              "productSet": {
                "styles": {
                  "products": {
                    "@media (min-width: 601px)": {
                      "margin-left": "-20px"
                    }
                  }
                }
              },
              "modalProduct": {
                "contents": {
                  "img": false,
                  "imgWithCarousel": true
                },
                "styles": {
                  "product": {
                    "@media (min-width: 601px)": {
                      "max-width": "100%",
                      "margin-left": "0px",
                      "margin-bottom": "0px"
                    }
                  },
                  "button": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold",
                    "font-size": "18px",
                    "padding-top": "17px",
                    "padding-bottom": "17px",
                    ":hover": {
                      "background-color": "#1a88bf"
                    },
                    "background-color": "#1d97d4",
                    ":focus": {
                      "background-color": "#1a88bf"
                    },
                    "border-radius": "4px",
                    "padding-left": "59px",
                    "padding-right": "59px"
                  },
                  "quantityInput": {
                    "font-size": "18px",
                    "padding-top": "17px",
                    "padding-bottom": "17px"
                  }
                },
                "googleFonts": [
                  "Oxygen"
                ],
                "text": {
                  "button": "Add to cart"
                }
              },
              "option": {
                "styles": {
                  "label": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold",
                    "margin-top" : "0 !important"
                  },
                  "select": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold"
                  }
                },
                "googleFonts": [
                  "Oxygen"
                ]
              },
              "cart": {
                "styles": {
                  "button": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold",
                    "font-size": "18px",
                    "padding-top": "17px",
                    "padding-bottom": "17px",
                    ":hover": {
                      "background-color": "#1a88bf"
                    },
                    "background-color": "#1d97d4",
                    ":focus": {
                      "background-color": "#1a88bf"
                    },
                    "border-radius": "4px"
                  },
                  "title": {
                    "color": "#000000"
                  },
                  "header": {
                    "color": "#000000"
                  },
                  "lineItems": {
                    "color": "#000000"
                  },
                  "subtotalText": {
                    "color": "#000000"
                  },
                  "subtotal": {
                    "color": "#000000"
                  },
                  "notice": {
                    "color": "#000000"
                  },
                  "currency": {
                    "color": "#000000"
                  },
                  "close": {
                    "color": "#000000",
                    ":hover": {
                      "color": "#000000"
                    }
                  },
                  "empty": {
                    "color": "#000000"
                  },
                  "noteDescription": {
                    "color": "#000000"
                  },
                  "discountText": {
                    "color": "#000000"
                  },
                  "discountIcon": {
                    "fill": "#000000"
                  },
                  "discountAmount": {
                    "color": "#000000"
                  },
                  "cart": {
                    "background-color": "#e6fffc"
                  },
                  "footer": {
                    "background-color": "#e6fffc"
                  }
                },
                "text": {
                  "title": "CART:",
                  "total": "SUBTOTAL .. < EXCLUDING VAT >",
                  "notice": "< UK VAT @ 20% > billed at checkout.  MegaLED Ltd shopping cart by SHOPIFY  256bit SSL security.",
                  "button": "CHECKOUT AND  PAY >",
                  "noteDescription": "Order Instructions:"
                },
                "contents": {
                  "note": true
                },
                "googleFonts": [
                  "Oxygen"
                ]
              },
              "toggle": {
                "styles": {
                  "toggle": {
                    "font-family": "Oxygen, sans-serif",
                    "font-weight": "bold",
                    "background-color": "#1d97d4",
                    ":hover": {
                      "background-color": "#1a88bf"
                    },
                    ":focus": {
                      "background-color": "#1a88bf"
                    }
                  },
                  "count": {
                    "font-size": "18px"
                  }
                },
                "googleFonts": [
                  "Oxygen"
                ]
              },
              "lineItem": {
                "styles": {
                  "variantTitle": {
                    "color": "#000000"
                  },
                  "title": {
                    "color": "#000000"
                  },
                  "price": {
                    "color": "#000000"
                  },
                  "fullPrice": {
                    "color": "#000000"
                  },
                  "discount": {
                    "color": "#000000"
                  },
                  "discountIcon": {
                    "fill": "#000000"
                  },
                  "quantity": {
                    "color": "#000000"
                  },
                  "quantityIncrement": {
                    "color": "#000000",
                    "border-color": "#000000"
                  },
                  "quantityDecrement": {
                    "color": "#000000",
                    "border-color": "#000000"
                  },
                  "quantityInput": {
                    "color": "#000000",
                    "border-color": "#000000"
                  }
                }
              }
            },
                  });
                });
              }
            })();
            /*]]>*/
            </script>';
        
  }
}
 
add_action('woocommerce_product_meta_end', 'woocommerce_custom_fields_display_1');

//add_action('woocommerce_after_main_content', 'woocommerce_custom_fields_display');

function defer_parsing_of_js( $url ) {
    if ( is_user_logged_in() ) return $url; //don't break WP Admin
    if ( FALSE === strpos( $url, '.js' ) ) return $url;
    if ( strpos( $url, 'jquery.js' ) ) return $url;
    return str_replace( ' src', ' defer src', $url );
}
add_filter( 'script_loader_tag', 'defer_parsing_of_js', 10 );

function ca_deregister_woocommerce_block_styles() {
 	wp_deregister_style( 'wc-blocks-style' );
	wp_dequeue_style( 'wc-blocks-style' );
}
add_action( 'enqueue_block_assets', 'ca_deregister_woocommerce_block_styles' );

/* register shortcodes */
function readx_register_shortcodes() {
   add_shortcode('readx', 'readx_main');
   add_shortcode('read', 'readx_main');
}

/* do magic */
function readx_main($atts, $content = null) {
	extract(shortcode_atts(array(
		'more' => 'READ MORE',
		'less' => 'READ LESS'
	), $atts));

	mt_srand((double)microtime() * 1000000);
	$rnum = mt_rand();
   
	$new_string = '<span><a onclick="read_toggle(' . $rnum . ', \'' . esc_html(get_option('rm_text')) . '\', \'' . esc_html(get_option('rl_text')) . '\'); return false;" class="read-link" id="readlink' . $rnum . '" style="" href="#">' . esc_html(get_option('rm_text')) . '</a></span>' . "\n";
	$new_string .= '<div class="read_div" id="read' . $rnum . '" style="display: none;">' . do_shortcode($content) . '</div>';

	return $new_string;
}
add_action('wp_head', 'readx_javascript');
add_action('init', 'readx_register_shortcodes');

function readx_javascript() {
	?><script>
	function expand(param) {
		param.style.display = (param.style.display == "none") ? "block" : "none";
	}
	function read_toggle(id, more, less) {
		el = document.getElementById("readlink" + id);
		el.innerHTML = (el.innerHTML == more) ? less : more;
		expand(document.getElementById("read" + id));
	}
	</script><?php
}

add_action('admin_init', function () {
    // Redirect any user trying to access comments page
    global $pagenow;
     
    if ($pagenow === 'edit-comments.php') {
        wp_safe_redirect(admin_url());
        exit;
    }
 
    // Remove comments metabox from dashboard
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
 
    // Disable support for comments and trackbacks in post types
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});
 
// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);
 
// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);
 
// Remove comments page in menu
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});
 
// Remove comments links from admin bar
add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});

remove_action(    'woocommerce_single_product_summary',    'woocommerce_template_single_add_to_cart',    30 );

/**
 * Dequeue unused WooCommerce scripts on product category and archive pages.
 */
function dequeue_woo_scripts_on_archives() {
    // Check if WooCommerce is active and if we are on a product category or archive page
    if ( function_exists( 'is_woocommerce' ) && ( is_product_category() || is_shop() || is_product_taxonomy() ) ) {
        
        // Dequeue in the required order
        wp_dequeue_script( 'wc-add-to-cart' );
        wp_dequeue_script( 'woocommerce' );
        wp_dequeue_script( 'wc-jquery-blockui' );
        wp_dequeue_script( 'wc-js-cookie' );
        
        // Deregister styles/scripts if you also want to prevent them from printing inline
        wp_deregister_script( 'wc-add-to-cart' );
        wp_deregister_script( 'woocommerce' );
        wp_deregister_script( 'wc-jquery-blockui' );
        wp_deregister_script( 'wc-js-cookie' );
    }
}
add_action( 'wp_enqueue_scripts', 'dequeue_woo_scripts_on_archives', 99 );

