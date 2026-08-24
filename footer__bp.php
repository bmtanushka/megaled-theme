<footer>

    <?php 

    $curent_categories = get_ancestors(get_queried_object()->term_id, 'product_cat');

    foreach ($curent_categories as $temp) {

        $all_curent_categorries[]=$temp;

        $curent_category_father = $temp;


    }
    $all_curent_categorries[]=get_queried_object()->term_id;

    //sprint($all_curent_categorries);

    $args = array(

        'orderby' => 'name',

        'order' => 'ASC',

        'hide_empty' => false,

        'exclude' => array(),

        'exclude_tree' => array(),

        'include' => array(),

        'number' => '',

        'fields' => 'all',

        'slug' => '',

        'parent' => '',

        'hierarchical' => true,

        'get' => '',

        'name__like' => '',

        'pad_counts' => false,

        'offset' => '',

        'search' => '',

        'cache_domain' => 'core'

    );

    $foot_cats = array();



    //sprint($foot_cats);

    ?>

    <div class="container">

        <div class="row f-links-wr">

            

        <div class="ftr-wrapper">
            <!-- BEGIN new columns -->
            
            <div class="col-md-3 col-sm-6 col-xs-12">
            	<?php
            		echo do_shortcode('[ca-sidebar id="4149"]'); 
            	?>
                <!-- <h3><a href="<?php echo get_permalink(4); ?>">Mega LED Specialists</a></h3> -->

            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <?php
            		echo do_shortcode('[ca-sidebar id="4150"]'); 
            	?>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <?php
            		echo do_shortcode('[ca-sidebar id="4151"]'); 
            	?>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <?php
            		echo do_shortcode('[ca-sidebar id="4152"]'); 
            	?>
            </div>
            
        </div>
           <!-- <div class="col-md-12 col-sm-12 col-xs-12 footerNav">
                <?php //wp_nav_menu( array( 'theme_location' => 'footer-menu', 'container_class' => 'my_footer_menu_class' ) ); ?>

            </div>

        </div>

    </div> --> 

    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12">
				<?php echo do_shortcode('[widget id="custom_html-5"]'); ?>
            </div>
        </div>
    </div> 

</footer><!-- END of .footer -->
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery-1.11.1.min.js"></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.easing.js" defer ></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.fancybox.js" defer ></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.scroll.js" defer ></script>
<?php if(!is_product()){ ?>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.bxslider.min.js"></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/engine.js" defer ></script>
<?php } ?>
<script>
    $(document).ready(function() {
    $( ".maparea" ).append( "<iframe style='margin-bottom:10px;border: 0;' src='https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d9902.359951601395!2d-0.0348888!3d51.6490335!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x89cb5d8e31289d06!2sMegaLED+Ltd!5e0!3m2!1sen!2sin!4v1549289013143' width='auto' height='300' frameborder='0' allowfullscreen='allowfullscreen'></iframe><div class='map-link'><a href='https://www.google.com/search?q=megaled+ltd&amp;rlz=1C1PRFC_enGB558GB558&amp;oq=megaled+ltd&amp;aqs=chrome..69i57j69i60l2.5105j0j4&amp;sourceid=chrome&amp;ie=UTF-8#' target='_blank();'>DIRECTIONS</a></div>" );
    });
</script>
<?php wp_footer(); ?>

</body>

</html>