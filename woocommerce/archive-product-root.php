<!DOCTYPE html>
<script type="text/javascript" src="<?php //echo get_stylesheet_directory_uri(); ?>/js/jquery-1.11.1.min.js"></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.fancybox.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/gallery/plugins/jquery.fitvids.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/gallery/jquery.bxslider.js"></script>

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
    .bx-wrapper{

        margin: 0 14px 0 7px;
    }
    .bx-controls-direction {

    }
    bx-wrapper {
        margin: 0 auto;
    }
    .bx-viewport {
        width: 102%!important;
    }

    .cat-items > .mega-accordion-head{
        border-bottom: 1px solid #cccccc;
        margin: 5px 0;
        width: 98%;
    }

    .cat-items > .mega-accordion{
        transition: max-height 0.2s ease-out;
        height: auto;
        overflow: hidden;
        display: none;
    }

    .cat-items > .mega-accordion-head > h2{
        cursor: pointer;
    }

    .cat-items > .mega-accordion-head > h2:before {
        content: '\002B';
        font-weight: bold;
        margin:0 10px;
        color: #0E7DCE;
    }

    .cat-items > .mega-accordion-head> h2.active:before {
        content: "\2212";
    }

    .mega-toggle-all > span{
        float: right;
        padding-right: 20px;
        cursor: pointer;
        font-weight: bold;
        color: #1d97d4;
        font-family: "Coda";
                        
    }

    .mega-toggle-all > span:before{
        content: '\002B';
        padding:0 10px;
    }
    .mega-toggle-all > span.active:before{
        content: "\2212";
    }
	.term-6 .cat-descr h2 {
    	color: #1d97d4 !important;
	}
    div.main-cat-head h1 {
        font-size: 25px !important;
        color: #888888 !important;
        text-transform: uppercase;
        font-weight: 500 !important;
        font-family: "Coda";
	}
    .mega-cat-desc{
        display: block;
        width: 100%;
    }

    .mega-cat-desc > .term-description{
        display: none;
    }

    .mega-cat-desc > .term-description.active{
        display: inline-block;
        width: 80%!important;
    }
</style>
<?php
global $wp_query;
if($wp_query->post_count==1){
  //wp_redirect(get_permalink($wp_query->posts[0]->ID));
}




if(!defined('ABSPATH')){
    exit;
}

get_header( 'shop' ); ?>


    <div class="content not-main">
        <div class="container otpg">

            <div class="breadcrumbs">
               <?php
                if(function_exists('yoast_breadcrumb')){
                     yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
                }
                $term_id_temp = get_queried_object()->term_id;
                $parent_cat = get_term_by('id',$term_id_temp,'product_cat');
				?>
            </div>
            <div class="row">
                <?php
                $parent = ( isset( $term->parent ) ) ? get_term_by( 'id', $term->parent, 'types' ) : false;
                //if($parent)   
                    echo '<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12 pull-right">';
                //else    
                //    echo '<div class="col">';
                ?>
                    <div class="row">
                        <div class="cat-items clear">

                            <!-- <div class="cat-descr">
                                <h2><?php echo $current_term = single_term_title("", false);
                                    echo get_field('simple_mode', 'product_cat_'.$term_id_temp);?></h2>

                            </div> -->


                            <?php
                            /**
                             * woocommerce_before_main_content hook
                             *
                             * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
                             * @hooked woocommerce_breadcrumb - 20
                             */
                            do_action( 'woocommerce_before_main_content' );
                            ?>
                            <div class="cat-items clear">
                                <div class="main-cat-head">
                                	<br/>
                                    <h1><?php echo $parent_cat->name; ?></h1>
                                    <div class="mega-cat-desc">
                                    <div class="mega-toggle-all mobile_toggle_all active"><span class="active">CLOSE ALL</span></div>

                                        <div class="term-description active"><?php
                                            $before_category_text = explode("<!--more-->",$parent_cat->description);
                                            echo '<div class="cls"></div>';
                                            if(isset($before_category_text[0]) && $before_category_text[0]!=''){
                                                echo'<div class="term-description-inner">';
                                                if($before_category_text[0]){
                                                    $text = str_ireplace('<p>','',$before_category_text[0]);
                                                    $text = str_ireplace('</p>','',$before_category_text[0]);
                                                    echo '<p>'.$before_category_text[0].'</p>';
                                                }
                                                if(isset($before_category_text[1]) && $before_category_text[1]!=''){
                                                    echo'<a class="showhide-in">Read more</a>';
                                                    echo'<div class="hideme"><p>'.$before_category_text[1].'</p></div>';
                                                }
                                                echo'</div>';
                                            }
                                            ?></div>
                                        <div class="mega-toggle-all desktop_toggle_all"><span class="active">CLOSE ALL</span></div>
                                    </div>
                                </div>
                            </div>
                            <?php

                            $term_id = $term_id_temp;
                            $taxonomy_name = 'product_cat';
                            $args = array(
                                'posts_per_page'     => '-1',
                                'order'      => 'ASC',
                                'orderby' => 'menu_order',
                                'hide_empty' => '1',
                                'parent'=>$term_id,
                            );

                            $product_categories = get_terms( 'product_cat', $args );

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
                            echo '<div class="cls"></div>';
                            echo'<div class="term-descriptionx">'; /*<p>'.$after_category_text[0].'</p>*/
                            if($after_category_text[1]!=''){
                            echo'<a class="showhide">Read more</a>';
                            echo'<div class="hideme term-description"><p>'.$after_category_text[1].'</p></div>';
                            }
                            $related_projects=get_field('related_projects', 'product_cat_'.$term_id_temp);
                            if(is_array($related_projects) && !empty($related_projects)){
                                foreach($related_projects as $projects){
                                    $html_proj_tags.='<a href="http://www.megaled.com/project_category/led-projects#'.$projects->post_title.'">'.$projects->post_title.'</a>';
                                }
                                $html_proj_tags=str_replace('</a><a href="','</a> | <a href="',$html_proj_tags);
                            }
                            echo'</div>';

                            if(isset($parent_cat->term_id) && $parent_cat->term_id==6){
                                $menu_loc = 'led-ligiting-menu';
                            }
                            elseif(isset($parent_cat->term_id) && $parent_cat->term_id==33){
                                $menu_loc = 'led-display-signage-menu';
                            }
                            elseif(isset($parent_cat->term_id) && $parent_cat->term_id==7){
                                $menu_loc = 'led-electronics-menu';
                            }
                            elseif(isset($parent_cat->term_id) && $parent_cat->term_id==1546){
                                $menu_loc = 'a-z-menu';
                            }
                            else
                            {
                                $menu_loc = 'top_level_menu1';
                            }
							
                            $locations = get_nav_menu_locations();
                            $menu = isset($locations[$menu_loc]) ? get_term($locations[$menu_loc],'nav_menu') : new stdClass();
                            $menu_items = isset($menu->term_id) ? wp_get_nav_menu_items($menu->term_id) : array();
                            if(is_array($menu_items) && !empty($menu_items)){
                                foreach($menu_items as $menu_item){
                                    if(isset($menu_item->object) && $menu_item->object == 'product_cat'){
                                        if(isset($menu_item->object_id) && $menu_item->object_id){

                                            $product_category = get_term_by('id',$menu_item->object_id,'product_cat');
                                            if(isset($product_category->parent) && $product_category->parent==$term_id_temp){
                                                
                                                global $wpdb;
                                                $child = get_term_by('id',$product_category->term_id,'product_cat');
                                                $category_description = $child->description;
                                                ?>
                                                <div class="cat-items clear">
                                                    <div class="cat-descr mega-accordion-head"><h2 style="clear: both;" class="active"><?php echo $child->name;?></h2></div>
                                                    <div class="mega-accordion" style="display: block;">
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

                                                                    <?php  $category_thumbnail = get_woocommerce_term_meta($child2->term_id, 'thumbnail_id', true);
                                                                    $image = wp_get_attachment_image_src((int)$category_thumbnail,'shop_catalog');?>
                                                                    <a href="<?php echo get_term_link($term); ?>"><img src="<?php echo $image[0];?>" alt="<?php echo get_post_meta($category_thumbnail, '_wp_attachment_image_alt', TRUE); ?>" title="<?php echo $term->name;?>" ></a>
                                                                    <div class="cat-item-info">
                                                                        <h2><a href="<?php echo get_term_link($term); ?>"><?php echo $term->name;?></a></h2>
                                                                    </div>
                                                                    <div class="category_des">
                                                                        <?php echo strip_tags(substr(($category_description), 0, 85))."..."; ?>
                                                                    </div>

                                                                </div>
                                                            <?php }
                                                            echo '</div></div>';
                                                        }
                                                        elseif(count(get_term_children($child->term_id,'product_cat'))===0){

                                                            global $wpdb;
                                                            $args = array(  
                                                                        'status'=>'publish',
                                                                        'limit'=>-1,
                                                                        'orderby'=>'menu_order',
                                                                        'order'=>'ASC',
                                                                        'category'=>$child->slug
                                                            );
                                                            $products = wc_get_products($args);
                                                            $cat_id = $child->term_id; 
                                                                
                                                             $query = "SELECT p.ID,s.menu_order
                                                                    FROM {$wpdb->posts} p
                                                                    LEFT JOIN {$wpdb->prefix}pro_sort s ON p.ID = s.pro_id
                                                                    LEFT JOIN {$wpdb->term_relationships} ON (p.ID = {$wpdb->term_relationships}.object_id) 
                                                                    WHERE {$wpdb->term_relationships}.term_taxonomy_id = $cat_id 
                                                                    AND p.post_type = 'product' AND (p.post_status != 'trash' AND p.post_status != 'auto-draft' AND p.post_status != 'draft') 
                                     							    GROUP BY p.ID 	ORDER BY s.menu_order ASC"; 
                                    
                                    					$products = $wpdb->get_results($query,ARRAY_A);
                                                        

                                                        $reorder_ids = array();
                                    					if(is_array($products) && !empty($products)){
                                    						//ob_start();
                                    						echo '<div class="signplace"><div class="bx_cat_dis">';
                                    						foreach($products as $product){
                                    							//if(isset($product['menu_order']) && $product['menu_order']!=''){
                                    							 if(isset($product['ID'])){
                                    							 $product_id = $product['ID'];
                                                                 $product = wc_get_product($product_id);
                                    								$category_description = $product->get_description();
                                    								//$this->wooexp_product_row($product_id);
                                                                    ?>
                                                                    
                                                                    <div class="cat-item mega-accordion">
                                                                        <?php  $category_thumbnail = $product->get_image_id();
                                                                        $image = wp_get_attachment_image_src((int)$category_thumbnail,'shop_catalog'); ?>
                                                                        <a href="<?php echo get_permalink($product_id); ?>"><img src="<?php echo $image[0];?>" alt="<?php echo get_post_meta($category_thumbnail, '_wp_attachment_image_alt', TRUE); ?>" title="<?php echo $product->get_name();?>" ></a>
                                                                        <div class="cat-item-info">
                                                                            <h2><a href="<?php echo get_permalink($product_id); ?>"><?php echo $product->get_name();?></a></h2>
                                                                        </div>
                                                                        <div class="category_des">
                                                                            <?php echo strip_tags(substr(($category_description), 0, 85))."..."; ?>
                                                                        </div>
                                                                    </div>
                                                                    <?php
                                                                    
                                    
                                    							}
                                    							else
                                    							{
                                    								$reorder_ids[] = $product['ID'];
                                    							}
                                    						}
                                    
                                    						echo '</div></div>';
                                    					//	$html = ob_get_clean();
                                    						
                                    					}
                                                            
                                                            /*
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
                                                                            <?php echo strip_tags(substr(($category_description), 0, 150)); ?>
                                                                        </div>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                echo '</div></div>';
                                                            } */
                                                        }
                                                        elseif(!isset($child->count) && $child->count){
                                                            global $wpdb;
                                                            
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
                                                                        <a href="<?php echo get_permalink($product_id); ?>"><img src="<?php echo $image[0];?>" alt="<?php echo get_post_meta($category_thumbnail, '_wp_attachment_image_alt', TRUE); ?>" title="<?php echo $product->get_name();?>" ></a>
                                                                        <div class="cat-item-info">
                                                                            <h2><a href="<?php echo get_permalink($product_id); ?>"><?php echo $product->get_name();?></a></h2>
                                                                        </div>
                                                                        <div class="category_des">
                                                                            <?php echo strip_tags(substr(($category_description), 0, 85))."..."; ?>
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
                                    }
                                }
                            }
                            ?>
                           <?php if($html_proj_tags!=''){
                                echo '<div style="clear:both;padding: 5px 20px 0 8px;"><b><a href="/projects/">RELATED PROJECTS</a></b></div>';
                            /*echo '<div style="clear:both;padding: 5px 20px 0 8px;"><b>RELATED PROJECTS:</b> '.$html_proj_tags.'</div>';*/
                        }
                            //sprint($related_projects);?>
                        </div><!-- END .cat-items -->
                    </div><!-- END of right part of content > .row -->
                </div><!-- END of right part of content -->
                <?php //if($parent){ ?>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                        <?php if($parent) get_sidebar(); ?>
                    </div><!-- END of left part with sidebar -->
                <?php //} ?>
            </div>

        </div>
    </div><!-- END of .content -->
<script type="text/javascript">
/*
    function reinit_slider(){
        jQuery('.bx_cat').bxSlider({
            controls: true,
            slideWidth: 180,
            minSlides: 1,
            maxSlides: 4,
            moveSlides: 1,
            slideMargin: 5,
            pager:false,
            preventDefaultSwipeX: true,
            preventDefaultSwipeY: false,
        });
    }
*/
        jQuery(document).ready(function() {
            jQuery("a.showhide").click(function(event){
            event.preventDefault();
            jQuery(this).toggleClass("open");
            jQuery(this).closest("div").find(".hideme").toggle();
        });
     
    });
 
 
    
    jQuery(document).ready(function(){
        if(jQuery(window).width() > 767){
            $('.mega-accordion-head').next('.mega-accordion').slideDown();
            $('.mega-accordion-head').find('h2').addClass('active');
        }
        if(jQuery(window).width() > 9767){
        //if(jQuery(window).width() > 0){

        $('.mega-toggle-all > span').text('CLOSE ALL');
        $('.mega-toggle-all > span').addClass('active');
        $('.mega-accordion-head').find('h2').addClass('active');
        $('.mega-accordion-head').next('.mega-accordion').slideDown();
        $('.term-description').addClass('active');
        
        reinit_slider();
        }
       /* var slider = jQuery('.bx_cat').bxSlider({
            controls: true,
            slideWidth: 180,
            minSlides: 1,
            maxSlides: 4,
            moveSlides: 1,
            slideMargin: 5,
            pager:false,
            preventDefaultSwipeX: true,
            preventDefaultSwipeY: false,
        });
    */
        $('body').on('click', '.mega-accordion-head > h2', function(e){
            e.preventDefault();
            $(this).toggleClass("active");
            $(document).find('.mega-accordion-head > h2');

            $(document).find('.cat-items > .mega-accordion').stop();
            $(this).closest('.mega-accordion-head').next('.mega-accordion').stop().slideToggle();
            reinit_slider();
        });

        $('body').on('click', '.mega-toggle-all > span', function(e){

            if($(this).hasClass('active')){
                $(this).text('SEE ALL');
                $(this).removeClass('active');

                $('.mega-accordion-head').find('h2').removeClass('active');
                $('.mega-accordion-head').next('.mega-accordion').slideUp();
                $('.term-description').removeClass('active');
                reinit_slider(); 
            }
            else
            {
                $(this).text('CLOSE ALL');
                $(this).addClass('active');
                $('.mega-accordion-head').find('h2').addClass('active');
                $('.mega-accordion-head').next('.mega-accordion').slideDown();
                $('.term-description').addClass('active');
                reinit_slider();
            }
        
        });

        jQuery('#container').on('click','a.showhide-in',function(event){
            event.preventDefault();
            jQuery(this).toggleClass("open");
            jQuery(this).closest("div.term-description-inner").find(".hideme").toggle();
        });

    });
</script>
<?php get_footer( 'shop' );
?>