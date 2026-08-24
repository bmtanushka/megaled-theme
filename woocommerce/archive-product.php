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
a.showhide{clear: both;}
.showhide.open {
background: url(<?php echo get_stylesheet_directory_uri(); ?>/css/images/arrow-simple-up.png) no-repeat right 7px;
}
.hideme.term-description {
display: none;
}
.term-description hr {
clear: both;}
</style>

<?php
global $wp_query;
if(is_product_category() || is_product_tag()){
$term = get_term_by( 'slug', get_query_var('term'), get_query_var('taxonomy') );
$term_link = get_term_link($term);
if(isset($_SESSION['wcc-links']) && !in_array('<a href="' . esc_url($term_link) . '">' . $term->name . '</a>',$_SESSION['wcc-links'])) {
$_SESSION['wcc-links'][] = '<a href="' . esc_url($term_link) . '">' . $term->name . '</a>';
}
}
if ($wp_query->post_count==1) {
//wp_redirect(get_permalink($wp_query->posts[0]->ID));
}
else 
{

}
/**
* The Template for displaying product archives, including the main shop page which is a post type archive.
*
* Override this template by copying it to yourtheme/woocommerce/archive-product.php
*
        * @author       WooThemes
    * @package  WooCommerce/Templates
* @version     2.0.0
*/
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
get_header( 'shop' ); ?>
<div class="content not-main">
    <div class="container otpg">
<!--
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <div class="level-two-menu">
                <?php
                /*
                $url = $_SERVER['REQUEST_URI'];
                $arr = explode("/", $url);

                $current_url=$arr[1];
                $current_url_1=$arr[2];
                $current_parent_item = explode('-',$current_url_1);
                $top_output = ucwords(implode(' ',$current_parent_item));
                if(($current_url == "led-lighting")){
                    echo  '<h2>'.$top_output.'</h2>'; 
                    echo do_shortcode('[widget id="nav_plus_widget-4"]');
                }elseif(($current_url == "led-electronics")){
                
                }elseif(($current_url == "led-display-signage")){
                
                }
                */
                ?>
            </div>
        </div>
    </div>
    -->
        <div class="breadcrumbs">
           <?php
            if ( function_exists('yoast_breadcrumb') ) {
              yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
            }
            ?>
        </div>
        <div class="row">
            <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12 pull-right">
                <div class="row">
                    <div class="cat-items clear">
                        <div class="cat-descr">
                            <h1><?php echo $current_term = single_term_title("", false);
                            $term_id_temp=get_queried_object()->term_id;
                            echo $simple_mode=get_field('simple_mode', 'product_cat_'.$term_id_temp);?></h1> 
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
                        $before_category_text=str_replace('alignright"','alignright" style="float:right;"',$before_category_text);
                        $before_category_text = explode("<!--more-->", $before_category_text);
                        echo '<div class="cls"></div>';
                        if($before_category_text[0]!=''){
                        echo'<div class="term-description">';	  
                        if($before_category_text[0]){
                        	$text = str_ireplace('<p>','',$before_category_text[0]);
                           	$text = str_ireplace('</p>','',$before_category_text[0]);    
                        	echo '<p>'.$before_category_text[0].'</p>';
                        }
                        if($before_category_text[1]!=''){
                        echo'<a class="showhide">Read more</a>';
                        echo'<div class="hideme term-description"><p>'.$before_category_text[1].'</p></div>';
                        }
                    echo'</div>';
                    }?>
                    <?php //do_action( 'woocommerce_archive_description' ); ?>
                    <?php

                    if ( have_posts() ) : ?>
                    <?php
                    /**
                    * woocommerce_before_shop_loop hook
                    *
                    * @hooked woocommerce_result_count - 20
                    * @hooked woocommerce_catalog_ordering - 30
                    */
                    do_action( 'woocommerce_before_shop_loop' );
                    ?>
                    <?php woocommerce_product_loop_start(); ?>
                    <?php woocommerce_product_subcategories();
                    ?>
                    <?php while ( have_posts() ) : the_post(); ?>
                    <?php wc_get_template_part( 'content', 'product' );  ?>
                    <?php endwhile; // end of the loop. ?>
                    <?php woocommerce_product_loop_end(); ?>
                    <?php
                    /**
                    * woocommerce_after_shop_loop hook
                    *
                    * @hooked woocommerce_pagination - 10
                    */
                    do_action( 'woocommerce_after_shop_loop' );
                    ?>
                    <?php elseif ( ! woocommerce_product_subcategories( array( 'before' => woocommerce_product_loop_start( false ), 'after' => woocommerce_product_loop_end( false ) ) ) ) : ?>
                    <?php wc_get_template( 'loop/no-products-found.php' ); ?>
                    <?php endif;
                    ?>
                    <?php
                    /**
                    * woocommerce_after_main_content hook
                    *
                    * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
                    */
                    do_action( 'woocommerce_after_main_content' );
                    $term_id_temp=get_queried_object()->term_id;
                    $after_category_text=get_field('after_category_text', 'product_cat_'.$term_id_temp);
                    $after_category_text=str_replace('alignright"','alignright" style="float:right;"',$after_category_text);
                    $after_category_text = explode("<!--more-->", $after_category_text);
                    //sprint($after_category_text[1]);
                    echo'<div class="term-description"><p>'.$after_category_text[0].'</p>';
                    if($after_category_text[1]!=''){
                    echo'<a class="showhide">Read more</a>';
                    echo'<div class="hideme term-description"><p>'.$after_category_text[1].'</p></div>';
                    }
                    ?>

    <div class="pro-accoro">
    <div id="accordion" class="panel-group" role="tablist" aria-multiselectable="true">

        <?php 
        
        $faqString = '';
                        
        $ac_h1   = get_field('ac_heading_1',  'product_cat_'.$term_id_temp);
        $ac_h2   = get_field('ac_heading_2',  'product_cat_'.$term_id_temp);
        $ac_h3   = get_field('ac_heading_3',  'product_cat_'.$term_id_temp);
        $ac_h4   = get_field('ac_heading_4',  'product_cat_'.$term_id_temp);
        $ac_h5   = get_field('ac_heading_5',  'product_cat_'.$term_id_temp);
        $ac_h6   = get_field('ac_heading_6',  'product_cat_'.$term_id_temp);
        $ac_h7   = get_field('ac_heading_7',  'product_cat_'.$term_id_temp);
        $ac_h8   = get_field('ac_heading_8',  'product_cat_'.$term_id_temp);
        $ac_h9   = get_field('ac_heading_9',  'product_cat_'.$term_id_temp);
        $ac_h10  = get_field('ac_heading_10',  'product_cat_'.$term_id_temp);
        $ac_des1 = get_field('ac_descriptions_1',  'product_cat_'.$term_id_temp);
        $ac_des2 = get_field('ac_descriptions_2',  'product_cat_'.$term_id_temp);
        $ac_des3 = get_field('ac_descriptions_3',  'product_cat_'.$term_id_temp);
        $ac_des4 = get_field('ac_descriptions_4',  'product_cat_'.$term_id_temp);
        $ac_des5 = get_field('ac_descriptions_5',  'product_cat_'.$term_id_temp);
        $ac_des6 = get_field('ac_descriptions_6',  'product_cat_'.$term_id_temp);
        $ac_des7 = get_field('ac_descriptions_7',  'product_cat_'.$term_id_temp);
        $ac_des8 = get_field('ac_descriptions_8',  'product_cat_'.$term_id_temp);
        $ac_des9 = get_field('ac_descriptions_9',  'product_cat_'.$term_id_temp);
        $ac_des10 = get_field('ac_descriptions_10',  'product_cat_'.$term_id_temp);


        if($ac_h1){
        $faqString .= '{"@type":"Question","name":"'.$ac_h1.'",
                        "acceptedAnswer":{"@type":"Answer","text":"'.$ac_des1.'"}}';
        ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab">
                <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseOne" aria-expanded="false"
                    aria-controls="collapseOne">
                    <h4 class="panel-title"><?php echo $ac_h1; ?></h4>
                </a>
            </div>
            <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
                   <?php echo $ac_des1 ?>
                </div>
            </div>
        </div>
        <?php
        }

        if($ac_h2){
        $faqString .= ',{"@type":"Question","name":"'.$ac_h2.'",
                        "acceptedAnswer":{"@type":"Answer","text":"'.$ac_des2.'"}}';
        ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab">
                <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseTwo" aria-expanded="false"
                    aria-controls="collapseTwo">
                    <h4 class="panel-title"><?php echo $ac_h2; ?></h4>
                </a>
            </div>
            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                <div class="panel-body">
                   <?php echo $ac_des2 ?>
                </div>
            </div>
        </div>
        <?php
        }

        if($ac_h3){
        $faqString .= ',{"@type":"Question","name":"'.$ac_h3.'",
                        "acceptedAnswer":{"@type":"Answer","text":"'.$ac_des3.'"}}';
        ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab">
                <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseThree" aria-expanded="false"
                    aria-controls="collapseThree">
                    <h4 class="panel-title"><?php echo $ac_h3; ?></h4>
                </a>
            </div>
            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                <div class="panel-body">
                   <?php echo $ac_des3 ?>
                </div>
            </div>
        </div>
        <?php
        }
        if($ac_h4){
        $faqString .= ',{"@type":"Question","name":"'.$ac_h4.'",
                        "acceptedAnswer":{"@type":"Answer","text":"'.$ac_des4.'"}}';
        ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab">
                <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseFour" aria-expanded="false"
                    aria-controls="collapseFour">
                    <h4 class="panel-title"><?php echo $ac_h4; ?></h4>
                </a>
            </div>
            <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFour">
                <div class="panel-body">
                   <?php echo $ac_des4 ?>
                </div>
            </div>
        </div>
        <?php
        }
        if($ac_h5){
        $faqString .= ',{"@type":"Question","name":"'.$ac_h5.'",
                        "acceptedAnswer":{"@type":"Answer","text":"'.$ac_des5.'"}}';
        ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab">
                <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseFive" aria-expanded="false"
                    aria-controls="collapseFive">
                    <h4 class="panel-title"><?php echo $ac_h5; ?></h4>
                </a>
            </div>
            <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingFive">
                <div class="panel-body">
                   <?php echo $ac_des5 ?>
                </div>
            </div>
        </div>
        <?php
        }
        if($ac_h6){
        $faqString .= ',{"@type":"Question","name":"'.$ac_h6.'",
                        "acceptedAnswer":{"@type":"Answer","text":"'.$ac_des6.'"}}';
        ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab">
                <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseSix" aria-expanded="false"
                    aria-controls="collapseSix">
                    <h4 class="panel-title"><?php echo $ac_h6; ?></h4>
                </a>
            </div>
            <div id="collapseSix" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSix">
                <div class="panel-body">
                   <?php echo $ac_des6 ?>
                </div>
            </div>
        </div>
        <?php
        }
        if($ac_h7){
        $faqString .= ',{"@type":"Question","name":"'.$ac_h7.'",
                        "acceptedAnswer":{"@type":"Answer","text":"'.$ac_des7.'"}}';
        ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab">
                <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseSeven" aria-expanded="false"
                    aria-controls="collapseSeven">
                    <h4 class="panel-title"><?php echo $ac_h7; ?></h4>
                </a>
            </div>
            <div id="collapseSeven" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingSeven">
                <div class="panel-body">
                   <?php echo $ac_des7 ?>
                </div>
            </div>
        </div>
        <?php
        }
        if($ac_h8){
        $faqString .= ',{"@type":"Question","name":"'.$ac_h8.'",
                        "acceptedAnswer":{"@type":"Answer","text":"'.$ac_des8.'"}}';
        ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab">
                <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseEight" aria-expanded="false"
                    aria-controls="collapseEight">
                    <h4 class="panel-title"><?php echo $ac_h8; ?></h4>
                </a>
            </div>
            <div id="collapseEight" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingEight">
                <div class="panel-body">
                   <?php echo $ac_des8 ?>
                </div>
            </div>
        </div>
        <?php
        }
        if($ac_h9){
        $faqString .= ',{"@type":"Question","name":"'.$ac_h9.'",
                        "acceptedAnswer":{"@type":"Answer","text":"'.$ac_des9.'"}}';
        ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab">
                <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseNine" aria-expanded="false"
                    aria-controls="collapseNine">
                    <h4 class="panel-title"><?php echo $ac_h9; ?></h4>
                </a>
            </div>
            <div id="collapseNine" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingNine">
                <div class="panel-body">
                   <?php echo $ac_des9 ?>
                </div>
            </div>
        </div>
        <?php
        }
        if($ac_h10){
        $faqString .= ',{"@type":"Question","name":"'.$ac_h10.'",
                        "acceptedAnswer":{"@type":"Answer","text":"'.$ac_des10.'"}}';
        ?>
        <div class="panel panel-default">
            <div class="panel-heading" role="tab">
                <a data-toggle="collapse" data-parent="#accordionEx" href="#collapseTen" aria-expanded="false"
                    aria-controls="collapseTen">
                    <h4 class="panel-title"><?php echo $ac_h10; ?></h4>
                </a>
            </div>
            <div id="collapseTen" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTen">
                <div class="panel-body">
                   <?php echo $ac_des10 ?>
                </div>
            </div>
        </div>
        <?php
        }
        ?>





                </div>
            </div>

                <?php
                $html_proj_tags = '';
                $related_projects=get_field('related_projects', 'product_cat_'.$term_id_temp);
                if(is_array($related_projects) && !empty($related_projects)){
                    foreach($related_projects as $projects){
                        $html_proj_tags.='<a href="http://www.megaled.com/project_category/led-projects#'.$projects->post_title.'">'.$projects->post_title.'</a>';
                    }
                    $html_proj_tags=str_replace('</a><a href="','</a> | <a href="',$html_proj_tags);
                }
                echo'</div>';?>
                <?php if($html_proj_tags!=''){
                    echo '<div style="clear:both;padding: 5px 20px 0 8px;"><b>RELATED PROJECTS:</b> '.$html_proj_tags.'</div>';
                }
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
            
            <?php
            //echo "All:".get_field('generate_faq_schema',  'product_cat_'.$term_id_temp);
            if(get_field('generate_faq_schema',  'product_cat_'.$term_id_temp)==1){
            ?>
            <script type="application/ld+json">
                {"@context":"https://schema.org","@type":"FAQPage","mainEntity":[
                    <?php
                    
                    echo $faqString;
                    
                    ?>
                    
                ]}
            </script>
            <?php } ?>
            <script type="text/javascript">
        //    document.getElementById('jquery-core-js').addEventListener('load', function() {
        //      alert("1");
        //    });
           // document.getElementById('jquery-core-js').addEventListener('load', function() {
                //jQuery("a.showhide").click(function(event){
                //    event.preventDefault();
                //    jQuery(this).toggleClass("open");
                //    jQuery(this).closest("div").find(".hideme").toggle();
                //});
                
          //  });
            </script>
            <?php get_footer( 'shop' );
            ?>
            