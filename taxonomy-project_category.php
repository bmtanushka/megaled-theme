<?php   get_header(); ?>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery-1.11.1.min.js"></script> 
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.fancybox.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/gallery/plugins/jquery.fitvids.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/gallery/jquery.bxslider.js"></script>
<style type="text/css">
.showhide {
padding-bottom: 10px;
display: inline-block;
background: url(<?php echo get_stylesheet_directory_uri(); ?>/css/images/arrow-simple-down.png) no-repeat right 7px;
padding-right: 15px;
cursor: pointer;
}
.showhide.open {
background: url(<?php echo get_stylesheet_directory_uri(); ?>/css/images/arrow-simple-up.png) no-repeat right 7px;
}
</style>
<div class="content not-main">
    <div class="container pro-cat-con">
    
        <div class="breadcrumbs">
            <p id="breadcrumbs">
                <?php
                echo '<span><a href="'.home_url('/').'">Home</a> &gt;';
    
                $slug = get_query_var('term');
                $term = get_term_by('slug',$slug,'project_category');
    
                if(isset($term->slug) && $term->slug=='projects'){
                    //echo ' <span><a href="'.get_term_link('projects','project_category').'">Projects</a></span></span>';
                    echo ' <span class="breadcrumb_last">Projects</span></span>';
                }
                else
                {
                    echo ' <span><a href="'.get_term_link('projects','project_category').'">Projects</a> &gt;';
                    //echo ' <span><a href="'.get_term_link($term->slug,'project_category').'">'.$term->name.'</a></span></span>';
                    echo ' <span class="breadcrumb_last">'.$term->name.'</span></span>';
                }
    
                if(function_exists('yoast_breadcrumb')){
                    //yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
                }
                elseif (function_exists('bcn_display')) {
                    //bcn_display();
                }
                ?>
            </p>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 row v-i">

                <div class="cat-descr zalup" style="min-height: 0;">
                    <h1 style="text-align: center; margin-bottom:0px; padding-bottom:10px;"><?php echo $term->name; ?></h1>
                </div>
                <?php
               
                $url = $_SERVER['REQUEST_URI'];
                $arr = explode("/", $url);
                $current_url=$arr[1];
                
                if(($current_url == "projects")||($current_url == "lighting-installations")||($current_url == "illuminated-signs")||($current_url == "light-control")){ ?>
                <div class="godf-des">
                    <div class="ftrs">
                         <?php echo category_description( get_category_by_slug('category-slug')->term_id ); ?>
                    </div>
                </div>
                <?php
                }
                ?>
                
            </div>
            
            
            
        </div>
        <!-- END of right part of content > .row -->
        <?php
        $args = array(
        'post_type'=>'project',
        'post_status'=>array('pending','publish'),
        'orderby'=>'menu_order',
        'order'=>'ASC'
        );
        if(isset($term->term_id)){
        $args['tax_query'] = array(
        'relation' => 'AND',
        array(
        'taxonomy' => 'project_category',
        'field' => 'term_id',
        'include_children' => false,
        'terms' => array($term->term_id),
        'operator' => 'IN'
        )
        );
        }
        $the_query = new WP_Query($args);
        if($the_query->have_posts() ): while($the_query->have_posts() ): $the_query->the_post(); ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 row v-i" style="margin:10px;" id="<?php the_title(); ?>">
                <div class="row clearfix led_project">
                    <div class="col-md-7 column led_left">
                        <div class="row clearfix">
                            <div class="col-md-6 col-lg-6 col-sm-12 column slid">
                                <?php
                                $post_featured_image = wp_get_attachment_url( get_post_thumbnail_id($post->ID));
                                $thumbnail_id = get_post_thumbnail_id($post->ID);
                                #the_project_gallery($post->ID);
                                $imgAlt = get_post_meta($thumbnail_id,'_wp_attachment_image_alt', true);
                                
                                #echo $imgAlt;

                                #$result = get_post_meta(get_post_thumbnail_id($post->ID));
                                #print_r($result);
                                ?>
                                <div class="pro-img">
                                    <a href="<?php echo get_permalink(); ?>">
                                        <img src="<?= $post_featured_image; ?>" title="<?php echo get_the_title($thumbnail_id); ?>" alt="<?php echo $imgAlt; ?>">
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 column">
                                <div class="pro-txt">
                                    <!-- <div class="nb"><span style="text-align: left;display: inline-block;"><b>Project:&nbsp;</b><?php the_title(); ?></span></div> -->
                                    
                                    <div class="nb"><span class="title">Client:&nbsp;</span><span> <?php the_field('client')?></span></div>
                                    <?php $coordinate= get_field('location_cord'); //sprint($coordinate);?>
                                    <div class="nb"><span class="title">Location:&nbsp;</span><span> <?php the_field('location')?></span></div>
                                    
                                    <!-- <div class="nb"><span class="title">Date:&nbsp;</span><span>  <?php the_field('date')?></span></div> -->
                                    <?php
                                    /*
                                    $terms = get_the_terms($post->ID,'project_category');
                                    if(is_array($terms) && !empty($terms)){
                                    echo '<div class="nb"><span class="title">Category:&nbsp;</span>';
                                    foreach($terms as $tt){
                                    if(in_array($tt->slug,array('projects'))){
                                    continue;
                                    }
                                    echo '<span class="title color_title">';
                                        echo '<a class="ptermlink" href="'.get_term_link($tt,'project_category').'">'. $tt->slug.'</a>';
                                    echo '</span>';
                                    }
                                echo '</div>';
                                }
                                */
                                ?>
                                <!-- <div class="nb"><span class="title">Product types:&nbsp;</span></div> -->
                                
                                <!--  <div class="nb"><span>
                                    <?php
                                    /*
                                    $posts_p = get_field('product_links');
                                    if( $posts_p ){
                                    $n_pp=0;
                                    foreach( $posts_p as $p ){?>
                                    <a class="prod_l" href="<?php echo get_permalink( $p->ID ); ?>"><?php echo get_the_title( $p->ID ); ?>, </a>                                                <?php
                                    $n_pp=$n_pp+1;
                                    } }
                                    */
                                    ?>
                                </span></div>
                                -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 column led_right">
                    <h2>
                    <?php if(get_post_status() == "publish") { ?>    
                        <a style="color: #0e7dce !important;" href="<?php echo get_permalink(); ?>"><?php the_field('title_right'); ?></a>
                    <?php } else { echo '<span style="color: #0e7dce !important;">'; the_field('title_right'); echo '</span>'; } ?>
                    </h2>
                    <?php 
                    if(isset($term->slug) && $term->slug=='projects'){
                        the_field('godfather_seo_description'); 
                    } else {
                        the_field('parent_seo') ;
                    }
                    ?>
                    <?#php the_field('godfather_seo_description'); ?>
                    <?#php the_field('short_description'); ?>
                    
                    <?php /* if(get_field('short_description2')){
                    echo '<a href="'.get_permalink().'" class="showhide-hide">Read more</a>';
                    echo '<div class="hideme">'.get_field('short_description2').'</div>';?>
                    <?php } */ ?>
                    <div>&nbsp;</div>
                    <a href="<?php echo the_permalink(); ?>" class="btn btn-info btn-default">READ MORE</a>
                </div>
            </div>
        </div>
        <!-- END of right part of content -->
    </div>
    <?php endwhile; endif; ?>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 prj">
            <div class="godf-des">
                <div class="ftrs">
                    <?php
                    $value = get_field("project_footer",$term->taxonomy . '_' . $term->term_id);
                    if($value!=''){
                        echo $value;
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div><!-- END of .content -->
<script type="text/javascript">
$(document).ready(function() {
$("a.showhide").click(function(event){
event.preventDefault();
$(this).toggleClass("open");
$(this).closest("div").find(".hideme").toggle();
});
});
</script>
<?php get_footer(); ?>