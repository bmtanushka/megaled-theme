<?php  

add_filter('excerpt_more', 'megaled_excerpt_more');
function megaled_excerpt_more($more) {
    global $post;
    return '<a class="moretag" href="'. get_permalink($post->ID) . '">&nbsp;&nbsp; Read More...</a>';
}


add_action( 'after_setup_theme', 'image_theme_setup' );
function image_theme_setup() {
    add_image_size('blog-thumb',326,220,true);
}

add_action('init', 'wcc_recent_links');
function wcc_recent_links()
{

    session_start();
    //session_start( [        'read_and_close' => true,    ] );

    if (isset($_SESSION['wcc-links']) && count($_SESSION['wcc-links']) > 5) {
        for ($i = 0; $i <= count($_SESSION['wcc-links']); $i++) {
            unset($_SESSION['wcc-links'][$i]);
        }
    }
}

add_action('wp', 'wcc_link_store');
function wcc_link_store(){

    if (is_page() && !is_404() && !is_cart() && !is_checkout() && isset($_SESSION['wcc-links']) && is_array($_SESSION['wcc-links'])) {
        if (!in_array('<a href="' . esc_url(get_permalink()) . '">' . get_the_title() . '</a>', $_SESSION['wcc-links'])) {
            $_SESSION['wcc-links'][] = '<a href="' . esc_url(get_permalink()) . '">' . get_the_title() . '</a>';
        }
    }

}

add_filter('posts_groupby', 'my_posts_groupby');
function my_posts_groupby($groupby){
    global $wpdb;
    $groupby = "{$wpdb->posts}.ID";
    return $groupby;
}


function wooexperts_clear_image($html){
    $html = preg_replace('/(width|height)="\d*"\s/', "", $html);
    return $html;
}


add_action('wp_footer','tooltip_js',999);
function tooltip_js(){
    ?>
    <script>
        jQuery(document).ready(function($){
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
    <?php
}


if(!function_exists('twentytwelve_content_nav')):
    function twentytwelve_content_nav( $html_id ) {
        global $wp_query;

        $html_id = esc_attr( $html_id );

        if ( $wp_query->max_num_pages > 1 ) : ?>
            <nav id="<?php echo $html_id; ?>" class="navigation" role="navigation">
                <h3 class="assistive-text"><?php _e( 'Post navigation', 'twentytwelve' ); ?></h3>
                <div class="nav-previous"><?php next_posts_link( __( '<span class="meta-nav">&larr;</span> Older posts', 'twentytwelve' ) ); ?></div>
                <div class="nav-next"><?php previous_posts_link( __( 'Newer posts <span class="meta-nav">&rarr;</span>', 'twentytwelve' ) ); ?></div>
            </nav><!-- #<?php echo $html_id; ?> .navigation -->
        <?php endif;
    }
endif;

add_filter('term_link','wooexperts_project_cat_permalink',999,3);
function wooexperts_project_cat_permalink( $url, $term, $taxonomy ){
    switch ($taxonomy):
        case 'project_category':
            $taxonomy_slug = 'project_category'; //Change product-category to your product category slug
            if(strpos($url, $taxonomy_slug) === FALSE) break;
            $url = str_replace('/' . $taxonomy_slug, '', $url);
            break;
    endswitch;
    return $url;
}

add_action('init','wooexperts_project_category_rewrite_rules');
function wooexperts_project_category_rewrite_rules($flash = false){
    $terms = get_terms( array(
        'taxonomy' => 'project_category',
        'post_type' => 'project',
        'hide_empty' => false,
    ));
    if($terms && !is_wp_error($terms)){
        $siteurl = esc_url(home_url('/'));
        foreach ($terms as $term){
            $term_slug = $term->slug;
            $baseterm = str_replace($siteurl,'',get_term_link($term->term_id,'project_category'));
            add_rewrite_rule($baseterm.'?$','index.php?project_category='.$term_slug,'top');
            add_rewrite_rule($baseterm.'page/([0-9]{1,})/?$', 'index.php?project_category='.$term_slug.'&paged=$matches[1]','top');
            add_rewrite_rule($baseterm.'(?:feed/)?(feed|rdf|rss|rss2|atom)/?$', 'index.php?project_category='.$term_slug.'&feed=$matches[1]','top');
        }
    }
    if($flash == true){
        flush_rewrite_rules(false);
    }
}

/*Fix 404 when creat new term*/
add_action('create_term','wooexperts_new_project_category_edit_success',999,2);
function wooexperts_new_project_category_edit_success($term_id,$taxonomy){
    wooexperts_project_category_rewrite_rules(true);
}

add_filter('post_type_link','project_permalinks',10,2);
function project_permalinks($post_link,$post){
    if(!in_array(get_post_type($post->ID),array('project')) || 'publish' != $post->post_status){
        return $post_link;
    }
    if('project' == $post->post_type){
        $post_terms = array();
        $terms = get_the_terms($post->ID,'project_category');
        if(is_array($terms) && !empty($terms)){
            foreach($terms as $term){
                if(in_array($term->slug,array('projects'))){
                    continue;
                }
                $post_terms[] = $term->slug; 
            }
        }
        if(is_array($post_terms) && !empty($post_terms)){
            $post_terms = array_reverse($post_terms);
            $post_link = str_replace( '/project/', '/'.implode('/',$post_terms).'/',$post_link);
        }
        else
        {
            $post_link = str_replace( '/project/', '/', $post_link );
        }
    }
    return $post_link;
}

add_action('wp_insert_post','new_project_post_save');
function new_project_post_save($post_id){
    global $wp_post_types;
    $post_type = get_post_type($post_id);
    foreach ($wp_post_types as $type=>$custom_post) {
        if ($custom_post->_builtin == false && $type == $post_type) {
            new_project_rewrite_rules(true);
        }
    }
}

add_action('init','new_project_rewrite_rules');
function new_project_rewrite_rules($flash = false) {
    global $wp_post_types, $wpdb;
    $siteLink = esc_url(home_url('/'));
    foreach ($wp_post_types as $type=>$custom_post) {
        if($type == 'project'){
            if ($custom_post->_builtin == false) {
                $querystr = "SELECT p.post_name,p.ID,p.post_type,p.post_status
                            FROM ".$wpdb->posts." as p
                            WHERE p.post_status = 'publish'
                            AND p.post_type = '".$type."'";
                $posts = $wpdb->get_results($querystr, OBJECT);
                foreach($posts as $post){
                    $current_slug = get_permalink($post->ID);
                    $updated_slug = project_permalinks($current_slug,$post);
                    $base_product = str_replace($siteLink,'',$updated_slug);
                    add_rewrite_rule($base_product.'?$', "index.php?{$custom_post->query_var}={$post->post_name}", 'top');
                }
            }
        }
    }
    if($flash == true){
        flush_rewrite_rules(false);
    }
}

//add_action('created_term','wooexperts_flush_permalinks',999,3);
//add_action('edited_term','wooexperts_flush_permalinks',999,3);
add_action('clean_term_cache','wooexperts_flush_permalinks',999,3);
function wooexperts_flush_permalinks($term_id, $tt_id, $taxonomy){
    //flush_rewrite_rules();
    global $wp_rewrite; 
    $permalink_structure = '/%postname%/';
    $permalink_structure = sanitize_option( 'permalink_structure', $permalink_structure );
    $wp_rewrite->set_permalink_structure( $permalink_structure );
}

function wooexperts_get_term_link($product_id){
    $pt = new stdClass();
    $terms = get_the_terms($product_id,'product_cat');
    if(is_array($terms) && !empty($terms)){
        foreach($terms as $term){
            if($term->count===1 && $term->parent>0){
                $pt = $term;
                break;
            }
        }
    }
    return $pt;
}

function wooexperts_get_bred($product_id){
    $pt = wooexperts_get_term_link($product_id);
    if(isset($pt->term_id) && $pt->term_id){
        $breadcrumb = array();
        $parent_cat = get_term_by('id',$pt->parent,'product_cat');
        if(isset($parent_cat->parent) && $parent_cat->parent>0){
            $breadcrumb[$parent_cat->name] = get_term_link($pt,'product_cat');
            $parent_cat_1 = isset($parent_cat->parent) && $parent_cat->parent>0 ? get_term_by('id',$parent_cat->parent,'product_cat') : new stdClass();
            if(isset($parent_cat_1->term_id) && $parent_cat_1->term_id){
                $breadcrumb[$parent_cat_1->name] = get_term_link($parent_cat_1,'product_cat');
            }
            if(isset($parent_cat_1->parent) && $parent_cat_1->parent>0){
                $parent_cat_2 = get_term_by('id',$parent_cat_1->parent,'product_cat');
                $breadcrumb[$parent_cat_2->name] = get_term_link($parent_cat_2,'product_cat');
            }
        }
        $breadcrumb = array_reverse($breadcrumb);
        return $breadcrumb;
    }
}

function wooexperts_breadcrumb($product_id){
    $bred = wooexperts_get_bred($product_id);
    if(is_array($bred) && !empty($bred)){
        $closing_span = 0;
        echo '<p id="breadcrumbs">';
        echo '<span>';
        echo '<span><a href="'.home_url('/').'">Home</a> » ';
        foreach($bred as $b_title=>$b_link){
            echo '<span><a href="'.$b_link.'">'.$b_title.'</a> » ';
            $closing_span++;
        }
        echo '<span class="breadcrumb_last">'.get_the_title($product_id).'</span> ';
        for($i=0;$i<$closing_span;$i++){
            echo '</span>';
        }
        echo '</span>';
        echo '</span>';
        echo '</p>';
    }
    elseif(function_exists('yoast_breadcrumb')){
        yoast_breadcrumb('<p id="breadcrumbs">','</p>');
    }
    elseif(function_exists('bcn_display')){
        bcn_display();
    }
}

add_action('template_redirect','wooexperts_cat_redirect');
function wooexperts_cat_redirect(){
    if(is_product_category()){
        $term_id = get_queried_object()->term_id;
        if(count(get_term_children($term_id,'product_cat'))===0){
            $term = get_term_by('id',$term_id,'product_cat');
            if(isset($term->count) && $term->count===1){
                global $wp_query;
                if(isset($wp_query->posts[0]->ID)){
                    wp_redirect(get_permalink($wp_query->posts[0]->ID));
                    exit;
                }
            }
        }
    }
}

function wooexperts_term_link($cat){
    if(isset($cat->count) && $cat->count===1){
        $args = array('status'=>'publish','limit'=>-1,'orderby'=>'menu_order','order'=>'ASC','category'=>$cat->slug);
        $products = wc_get_products($args);
        $link = $products[0]->get_permalink();
    }
    else
    {
        $link = get_term_link($cat);
    }
    return $link; 
}

add_filter('wpseo_breadcrumb_links','wooexperts_permalinks',999,1);
function wooexperts_permalinks($links){
    if(is_woocommerce() && isset($links[1]['ptarchive']) && 'product' === $links[1]['ptarchive']){
        unset($links[1]);
    }
    elseif(is_woocommerce() && isset($links[1]['text']) && strtolower($links[1]['text'])=='all products'){
        //$links[1]['url'] = site_url('/all-categories/');
        //$links[1]['text'] = 'All Categories';
        unset($links[1]);
    }
    $links = array_values($links);
    return $links;
}

add_shortcode('wc_all_cats','wc_all_cats_func');
function wc_all_cats_func($atts){
    $atts = shortcode_atts( array(
        'ids' => '',
    ),$atts,'wc_all_cats');
    $ids = explode(',',$atts['ids']);
    $i=0;
    ob_start();
    $locations = get_nav_menu_locations();
    if(is_array($ids) && !empty($ids)){
        foreach($ids as $id){

            if($i==0){
                echo '<div class="mega-toggle-all"><span>SEE ALL</span></div>';
            }
            $main_class = $i>0 ? "mg-20" : '';
            $main_tt = get_term($id,'product_cat');
            echo '<div class="main-cat-block '.$main_class.'">';
            echo '<div class="main-cat-title main-cat-head"><h1>'.$main_tt->name.'</h1></div>';
            echo '<div class="main-cat-subblock">';

            if($id==6){
                $menu_loc = 'led-ligiting-menu';
            }
            elseif($id==33){
                $menu_loc = 'led-display-signage-menu';
            }
            elseif($id==7){
                $menu_loc = 'led-electronics-menu';
            }
            else
            {
                $menu_loc = 'top_level_menu1';
            }
            $menu = isset($locations[$menu_loc]) ? get_term($locations[$menu_loc],'nav_menu') : new stdClass();
            $menu_items = isset($menu->term_id) ? wp_get_nav_menu_items($menu->term_id) : array();

            if(is_array($menu_items) && !empty($menu_items)){
                foreach($menu_items as $menu_item){
                    if(isset($menu_item->object) && $menu_item->object == 'product_cat'){
                        if(isset($menu_item->object_id) && $menu_item->object_id){

                            $product_category = get_term_by('id',$menu_item->object_id,'product_cat');
                            if(isset($product_category->parent) && $product_category->parent){
                                $child = get_term_by('id',$product_category->term_id,'product_cat');
                                $category_description = $child->description;
                                ?>
                                <div class="cat-items clear">
                                    <div class="cat-descr mega-accordion-head"><h2 style="clear: both;"><?php echo $child->name;?></h2></div>
                                    <div class="mega-accordion">
                                        <div class="term-description sldr"><?php echo $category_description; ?></div>
                                        <?php
                                        $args2 = array(
                                            'posts_per_page'=>-1,
                                            'order'      => 'ASC',
                                            'orderby' => 'menu_order',
                                            'hide_empty' => true,
                                            'parent'=> $child->term_id,
                                        );
                                        $product_categories_child = get_terms( 'product_cat', $args2 );

                                        if(is_array($product_categories_child) && !empty($product_categories_child)){
                                            echo '<div class="signplace"><div class="bx_cat_dis">';
                                            foreach( $product_categories_child as $child2 ) {
                                                $category_description=$child2->description;
                                                $term = get_term_by( 'id', $child2->term_id, 'product_cat' );
                                                $term_link = get_term_link( $term );
                                                ?>
                                                <div class="cat-item mega-accordion">
                                                    <?php  $category_thumbnail = get_term_meta($child2->term_id, 'thumbnail_id', true);
                                                    $image = wp_get_attachment_image_src((int)$category_thumbnail,'shop_catalog');
                                                    $image_alt = get_post_meta($category_thumbnail, '_wp_attachment_image_alt', TRUE); ?>
                                                    <a href="<?php echo get_term_link($term); ?>"><img src="<?php echo $image[0];?>" alt="<?php echo $image_alt; ?>" title="<?php echo $term->name;?>" ></a>
                                                    <div class="cat-item-info">
                                                        <h2><a href="<?php echo get_term_link($term); ?>"><?php echo $term->name;?></a></h2>
                                                    </div>
                                                    <div class="category_des">
                                                        <?php echo strip_tags(substr(($category_description), 0, 73))."..."; ?>
                                                    </div>

                                                </div>
                                            <?php }
                                            echo '</div></div>';
                                        }
                                        elseif(count(get_term_children($child->term_id,'product_cat'))===0){
                                            $args = array('status'=>'publish','limit'=>-1,'orderby'=>'menu_order','order'=>'ASC','category'=>$child->slug);
                                            $products = wc_get_products($args);
                                            if(is_array($products) && !empty($products)){
                                                echo '<div class="signplace"><div class="bx_cat_dis">';
                                                foreach($products as $product){
                                                    $product_id = $product->get_id();
                                                    //$product = wc_get_product($product_id);
                                                    $category_description = $product->get_description();
                                                    ?>
                                                    <div class="cat-item mega-accordion">
                                                        <?php  $category_thumbnail = $product->get_image_id();
                                                        $image = wp_get_attachment_image_src((int)$category_thumbnail,'shop_catalog'); ?>
                                                        <a href="<?php echo get_permalink($product_id); ?>"><img src="<?php echo $image[0];?>" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs." title="<?php echo $product->get_name();?>" ></a>
                                                        <div class="cat-item-info">
                                                            <h2><a href="<?php echo get_permalink($product_id); ?>"><?php echo $product->get_name();?></a></h2>
                                                        </div>
                                                        <div class="category_des">
                                                            <?php echo strip_tags(substr(($category_description), 0, 73))."..."; ?>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                echo '</div></div>';
                                            }
                                        }
                                        elseif(!isset($child->count) && $child->count){
                                            $args = array('status'=>'publish','limit'=>-1,'orderby'=>'menu_order','order'=>'ASC','category'=>$child->slug);
                                            $products = wc_get_products($args);
                                            if(is_array($products) && !empty($products)){
                                                echo '<div class="signplace"><div class="bx_cat_dis">';
                                                foreach($products as $product){
                                                    $product_id = $product->get_id();
                                                    //$product = wc_get_product($product_id);
                                                    $category_description = $product->get_description();
                                                    ?>
                                                    <div class="cat-item mega-accordion">
                                                        <?php  $category_thumbnail = $product->get_image_id();
                                                        $image = wp_get_attachment_image_src((int)$category_thumbnail,'shop_catalog'); ?>
                                                        <a href="<?php echo get_permalink($product_id); ?>"><img src="<?php echo $image[0];?>" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs." title="<?php echo $product->get_name();?>" ></a>
                                                        <div class="cat-item-info">
                                                            <h2><a href="<?php echo get_permalink($product_id); ?>"><?php echo $product->get_name();?></a></h2>
                                                        </div>
                                                        <div class="category_des">
                                                            <?php echo strip_tags(substr(($category_description), 0, 73))."..."; ?>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                echo '</div></div>';
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        $i++;
                    }
                }
            }

            echo '</div>';
            echo '</div>';
        }
    }
    return ob_get_clean();
}

function woo_get_related_term($post,$taxonomy='product_cat'){
    $terms        = get_the_terms($post,$taxonomy);
    $primary_term = new stdClass();
    if($terms){
        if(class_exists('WPSEO_Primary_Term')){
            $wpseo_primary_term = new WPSEO_Primary_Term($taxonomy,$post);
            $wpseo_primary_term = $wpseo_primary_term->get_primary_term();
            $term               = get_term($wpseo_primary_term);
            if(is_wp_error($term)){
                $primary_term = $terms[0];
            } else {
                $primary_term = $term;
            }
        }
    }
    return $primary_term;
}

function get_term_top_most_parent22($term,$taxonomy){
    $parent  = get_term($term,$taxonomy);
    while($parent->parent != '0'){
        $term_id = $parent->parent;
        $parent  = get_term($term_id,$taxonomy);
    }
    return $parent->term_id;
}

function woo_get_related_term_old($product_id){
    $related_term = 0;
    $categories = get_the_terms($product_id,'product_cat');
    if(is_array($categories) && !is_wp_error($categories)){
        foreach($categories as $category) {
            $children = get_terms(array('taxonomy'=>'product_cat','parent'=>$category->term_id));
            if(isset($category->parent) && count($children) == 0){
                $related_term =  $category->parent;
                break;
            }
        }
    }
    return $related_term;
}

function woo_get_related_term_id($product_id){
    $related_term = new stdClass();
    $categories = get_the_terms($product_id,'product_cat');
    if(is_array($categories) && !is_wp_error($categories)){
        foreach($categories as $category) {
            $children = get_terms(array('taxonomy'=>'product_cat','parent'=>$category->term_id));
            if(isset($category->term_id) && count($children) == 0){
                $related_term =  $category;
                break;
            }
        }
    }
    return $related_term;
}

//add_action('wp_enqueue_scripts','wooexperts_front_scripts',999);
function wooexperts_front_scripts(){
    wp_enqueue_style('wooexp-front',get_stylesheet_directory_uri().'/css/wooexp-front.css',array(),null,'all');
}