<?php   get_header(); ?>
<!--<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery-1.11.1.min.js"></script>-->
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.min.js"></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.fancybox.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/gallery/plugins/jquery.fitvids.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/gallery/jquery.bxslider.js"></script>

<style type="text/css">
    iframe{ width:500px; height: 500px; overflow-x: hidden; overflow-y:  }
    #small-slider a:hover img, #small-slider a.active img {
    }
    #small-slider a:hover img, #small-slider a img {
        padding: 5px;
    }
    .bx-wrapper {
        position: relative;
        margin: 0 auto 19px;
        padding: 0;
    }
    .bx-wrapper img {
        max-width: 100%;
        display: inline-block;
    }
    .nb span, .nb span a {
        text-align: left;
        display: inline-block;
    }
    .bx-wrapper .bx-prev {
    left: 10px;
   background-image: url(img/fancy-img/fancybox_sprite.png);
}
.bx-wrapper .bx-next {
    right: 10px;
    z-index:99999;
    background: url(<?php echo get_stylesheet_directory_uri(); ?>/css/images/arrow-simple-down.png) no-repeat right 7px;?>) no-repeat -43px -32px;
}
    .nb{margin-top: 0;}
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
    .hideme{display: none;}
    a.prod_l {
        font-size: 11px;
    }
    .next-prev-project-main a.project-next-prev{
        padding: 5px;
        display: block;
    }
    .next-prev-project-main .rtxt{
        padding: 5px;
        font-weight: bold;
    }
    .container_HI {
      position: relative;
      width: 100%;
    }
    .image_HI {
      opacity: 1;
      display: block;
      width: 100%;
      height: auto;
      transition: .5s ease;
      backface-visibility: hidden;
    }
    .middle_HI {
      transition: .5s ease;
      opacity: 0;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      -ms-transform: translate(-50%, -50%);
      text-align: center;
    }
    .container_HI:hover .image_HI {
      opacity: 0.3;
    }
    .container_HI:hover .middle_HI {
        opacity: 1;
    }
    .text_HI {
      background-color: #929292;
      color: white;
      font-size: 13px;
      padding: 10px 5px;
    }
    .next-post-img {
        overflow: hidden;
        max-height: 150px;
            border-radius: 1em;
    }
    @media (min-width: 992px){
		.col-md-4 {
    		margin: 1%;
		}
    }
     #main-slider{
        overflow: hidden;
    }
    #content .product .images.singl-p-img{
        width: <?php echo $medium_slider ? '55%' : '100%'; ?>;
        margin: 0;
        display: block;
        padding-left: <?php echo $medium_slider ? '15px' : '0'; ?>;
        margin-left: <?php echo $medium_slider ? '30px' : '0'; ?>;
    }
    /* Don't let content clip over edge */
    #main-slider ul.slides > li {
        overflow : hidden;
    }
    #main-slider ul.slides > li{
        max-width: 100%;
        height: <?php echo $medium_slider ? '448px' : '748px'; ?>;
        display: block;
        overflow:hidden;
        position:relative;
    }
    #main-slider ul.slides > li img{
        min-height:100%!important;
        min-width:50%!important;
        width:auto!important;
        max-width:none!important;
        display:inline-block !important;
</style>
<div class="content not-main">
    <div class="container">
        <div class="breadcrumbs">
            <p id="breadcrumbs">
                <?php
                global $post;
                $post_term = new stdClass();
                global $wp;
                list($firstWord) = explode('/',$wp->request);
                if(term_exists($firstWord,'project_category')){
                    $post_term =  get_term_by('slug',$firstWord,'project_category');
                }
                if (function_exists('bcn_display')) {
                     //bcn_display();
                    //global $breadcrumb_navxt;
                    //echo '<pre>'; print_r($breadcrumb_navxt); echo '</pre>';
                }?>
                <span><a href="<?php echo home_url('/'); ?>">Home</a> &gt;
                <span><a href="<?php echo get_term_link('projects','project_category'); ?>">Projects</a> &gt;
                <?php
                if(isset($post_term->name)){
                    echo '<span><a href="'.get_term_link($post_term).'">'.$post_term->name.'</a></span> &gt; ';
                }
                ?>
                <span class="breadcrumb_last"><?php echo $post->post_title; ?></span></span></span>
            </p>
        </div>
        <div class="row">
            <div class="cat-descr zalup" style="min-height: 0;">
                <?php
                $cur_postId = get_the_ID();
                if(isset($post_term->name)){
                    //echo '<h2 style="text-align: center;">'.$post_term->name.'</h2>';
                }
                else
                {
                    echo '<h2 style="text-align: center;">Project</h2>';
                }
                ?>
            </div>
        </div>
        <!-- END of right part of content > .row -->
        <?php
        if( have_posts() ): while( have_posts() ): the_post(); ?>
        <div class="row">
            <div class="nopadding col-lg-12 col-md-12 col-sm-12 col-xs-12 row v-i" style="margin:0px;padding: 0;">
                <div class="row clearfix led_project">
                    <div class="nopadding col-md-12 column">
                        <div class="row clearfix">
                            <div class="nopadding col-md-12 column slid">
                                <?php the_project_gallery($post->ID); ?>
                            </div>
                            <div class="nopadding col-md-12 column wvisible-xs wvisible-sm">
                                <h1 class="singleProjectTitle">
                              	<?php the_title(); ?>
                            	</h1>
                                <div class="xvisible-xs xvisible-sm column">
                                    	<?php the_field('godfather_seo_description'); ?>
                                        <p></p> 
                                </div>
                            </div>
                            <div class="nopadding col-md-12 column">
                                <div class="xvisible-xs xvisible-sm">
                                    <div id="accordion" class="panel-group" role="tablist" aria-multiselectable="true">
                                        <div class="panel panel-default">
                                            <div id="headingOne" class="panel-heading active" role="tab">
                                                <a role="button" href="#collapseOne" data-toggle="collapse" aria-expanded="false" aria-controls="collapseOne"><h4 class="panel-title"><b>+ Project:&nbsp;</b><?php the_title(); ?></h4></a>
                                            </div>
                                            <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                                                <div class="panel-body">
                                                    <div class="nb"><span class="title">Client:&nbsp;</span><span> <?php the_field('client')?></span></div>
                                                    <?php $coordinate= get_field('location_cord'); //sprint($coordinate);?>
                                                    <div class="nb"><span class="title">Location:&nbsp;</span><span> <?php the_field('location')?></span></div>
                                                    <?php if(get_field('date')) : ?>
                                                        <div class="nb"><span class="title">Date:&nbsp;</span><span>  <?php the_field('date')?></span></div>
                                                    <?php endif; ?>
                                                    <!--<div class="nb"><span class="title">Category:&nbsp;</span><span class="title color_title"> <?php /*the_field('project_type')*/?></span></div>-->
                                                    <?php
                                                    $terms = get_the_terms($post->ID,'project_category');
                                                    if(is_array($terms) && !empty($terms)){
                                                        echo '<div class="nb"><span class="title">Project Category:&nbsp;</span><br/>';
                                                        foreach($terms as $tt){
                                                            if(in_array($tt->slug,array('projects'))){
                                                                continue;
                                                            }
                                                            echo '<span class="titlex color_titlex">';
                                                            echo '<a class="ptermlink" href="'.get_term_link($tt,'project_category').'">'. $tt->name.'</a>';
                                                            echo '</span>';
                                                            $cat_slug = $tt->slug;
                                                            $cat_name = $tt->name;
                                                        }
                                                        echo '</div>';
                                                    }
                                                    ?>
                                                    <?php if(get_field('product_categories')) : ?>
                                                       <div class="nb">
                                                              <span class="title">Product Types: </span>
                                                        <?php       
                                                 			$field = get_field('product_categories');
                                                 			foreach ($field as $value)
                                                 			{
                                                 				$term = get_term( $value, "product_cat" ); ?>
                                                    			<br/><a href="<?php echo get_term_link($value); ?>" rel="follow"><?php echo $term->name; ?></a>
                                                    			<?php
                                                 			}
                                                        ?>
                                                              </div>         
                                                         <?php endif; ?>
                                                    <div class="nb"><span class="title">Products Specified:&nbsp;</span></div>
                                                    <div class="nb">
                                                        <span>
                                                            <?php
                                                            $posts_p = get_field('product_links');
                                                            if( $posts_p ){
                                                                $n_pp=0;
                                                                foreach( $posts_p as $p ){?>
                                                                    <a class="prod_l" href="<?php echo get_permalink( $p->ID ); ?>" rel="nofollow"><?php echo get_the_title( $p->ID ); ?>, </a>                                                <?php
                                                                    $n_pp=$n_pp+1;
                                                                } } ?>
                                                        </span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel panel-default hidden-xs">
                                            <div id="headingTwo" class="panel-heading active" role="tab">
                                            <a role="button" href="#collapseTwo" data-toggle="collapse" aria-expanded="false" aria-controls="collapseTwo"><h4 class="panel-title"><b>+ <?php echo str_replace("</strong>","",str_replace("<strong>","",str_replace("</p>","",str_replace("<p>","",explode('</strong>', get_field('short_description'))[0])))); ?></b></h4></a>
                                            </div>
                                            <div id="collapseTwo" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingTwo">
                                                <div class="panel-body">
                                                    <?php the_field('short_description'); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel panel-default visible-xs">
                                            <div id="headingTwoMobile" class="panel-heading active" role="tab">
                                            <a role="button" href="#collapseTwoMobile" data-toggle="collapse" aria-expanded="false" aria-controls="collapseTwoMobile"><h4 class="panel-title"><b>+ <?php echo str_replace("</strong>","",str_replace("<strong>","",str_replace("</p>","",str_replace("<p>","",explode('</strong>', get_field('short_description'))[0])))); ?></b></h4></a>
                                            </div>
                                            <div id="collapseTwoMobile" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwoMobile">
                                                <div class="panel-body">
                                                    <?php the_field('short_description'); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if(get_field('short_description2')){ ?>
                                        <div class="panel panel-default">
                                            <div id="headingThree" class="panel-heading active" role="tab">
                                                <a role="button" href="#collapseThree" data-toggle="collapse" aria-expanded="false" aria-controls="collapseThree"><h4 class="panel-title"><b>+ <?php echo str_replace("</strong>","",str_replace("<strong>","",str_replace("</p>","",str_replace("<p>","",explode('</strong>', get_field('short_description2'))[0])))); ?></b></h4></a>
                                            </div>
                                            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                                <div class="panel-body">
                                                    <?php the_field('short_description2')?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="nopadding row pr_last">
                        <div class="col-md-4 column">
                        <?php 
                           //$taxonomy = get_taxonomy( 'project_category' );
                            $myposts = get_posts( array(
                                'post_type' => 'project',
                                'numberposts'      => 10,
                                //'post__not_in' => array($post->ID),
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'project_category',
                                        'field' => 'slug',
                                        'terms' => $cat_slug
                                    )
                                )
                            ) );
                            if ( $myposts ) {
                            	?>
                                <strong><a href="<?php echo site_url()."/".$cat_slug; ?>"><?php echo $cat_name; ?> Projects. </a></strong><br/>
                                <strong>Table of Contents: </strong>
                                <ol style="margin-top:5px;">
                                <?php
                                    foreach ( $myposts as $post ) : 
                                        setup_postdata( $post ); ?>
                                        <?php if(get_the_ID()!=$cur_postId){ ?>
                                        	<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                                        <?php } else { ?>
                                        	<li><u><?php the_title(); ?></u></li>
                                        <?php } ?>
                                    <?php
                                    endforeach;
                                    wp_reset_postdata();
                                } ?>
                                </ol><br/>
                        </div>
                        <?php
                            if(isset($post_term->name)){
                                $args = array(
                                    'post_type' => 'project',
                                    'post_status'=>'publish',
                                    'post__not_in' => array($post->ID),
                                    'order' => 'ASC',
                                    'orderby' => 'ID',
                                    'fields' => 'ids',
                                    'tax_query' => array(
                                        'relation' => 'AND',
                                        array(
                                            'taxonomy' => 'project_category',
                                            'field' => 'term_id',
                                            'include_children' => false,
                                            'terms' => array($post_term->term_id),
                                            'operator' => 'IN'
                                        )
                                    )
                                );
                                $query = new WP_Query($args);
                                if(isset($query->posts) && is_array($query->posts)){
                                    $prev_projects = 0;
                                    $next_projects = 0;
                                    foreach($query->posts as $pro_id){
                                        if($pro_id > $post->ID  && !$next_projects){
                                            $next_projects = $pro_id;
                                        }
                                        elseif($pro_id < $post->ID && !$prev_projects){
                                            $prev_projects = $pro_id;
                                        }
                                    }
                                    if($prev_projects){
                                        echo '<div class="col-md-4 col-sm-12 col-xs-12 column hidden-sm hidden-xs">';
                                        echo '<div class="container_HI">';
                                        $imgurl = get_the_post_thumbnail_url($prev_projects, "post-thumbnail");
                                        $previous_thumbnail_id = get_post_thumbnail_id($prev_projects);
                                        if($imgurl!=''){
                                            echo '<a href="' . get_permalink($prev_projects) . '">';
                                            echo '<div class="next-post-img"><img class="image_HI" src="'.$imgurl.'" alt="'.get_post_meta($previous_thumbnail_id, '_wp_attachment_image_alt', true).'"/></div>';
                                            echo '<div class="middle_HI">';
                                                echo '<div class="text_HI">'.get_the_title($prev_projects).'</div>';
                                            echo '</div>';
                                            echo '</a>';
                                            echo '<a class="project-next-prev" href="' . get_permalink($prev_projects) . '">&laquo; &laquo; Previous project</a>';
                                        }
                                        echo '</div>';
                                        echo '</div>';
                                    }
                                    //echo '<div class="col-md-6 col-sm-12 col-xs-12 column">';
                                    if($next_projects){
                                        echo '<div class="col-md-4 col-sm-12 col-xs-12 column hidden-sm hidden-xs">';
                                        echo '<div class="container_HI">';
                                        $imgurl = get_the_post_thumbnail_url($next_projects, "post-thumbnail");
                                        $next_thumbnail_id = get_post_thumbnail_id($next_projects);
                                        if($imgurl!=''){
                                            echo '<a href="' . get_permalink($next_projects) . '">';
                                            echo '<div class="next-post-img"><img class="image_HI" src="'.$imgurl.'" alt="'.get_post_meta($next_thumbnail_id, '_wp_attachment_image_alt', true).'"/></div>';
                                            echo '<div class="middle_HI">';
                                                echo '<div class="text_HI">'.get_the_title($next_projects).'</div>';
                                            echo '</div>';
                                            echo '</a>';
                                            echo '<a class="project-next-prev" href="' . get_permalink($next_projects) . '">Next project &raquo; &raquo;</a>';
                                        }
                                        echo '</div>';
                                        echo '</div>';
                                    } 
                                }
                                wp_reset_query();
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="row"></div>
            </div>
        </div>
        <?php if(get_field('related_category')) : ?>
                        <?php $term = get_term( get_field('related_category'), "product_cat" ); ?>
                        <strong>Related Product Category: </strong>
                        <a href="<?php echo get_term_link(get_field('related_category')); ?>" rel="nofollow"><?php echo $term->name; ?></a>
         <?php endif; ?>
        <!-- END of right part of content -->
    </div>
        <?php endwhile; endif; ?>
    </div>
</div><!-- END of .content -->

<script type="text/javascript">
    jQuery(document).ready(function() {
        
        jQuery("a.fancybox, a.iframe").fancybox();
        jQuery("a.showhide").click(function(event){
            event.preventDefault();
            jQuery(this).toggleClass("open");
            jQuery(this).closest("div").find(".hideme").toggle();
        });
        /*$(document).on("click",'div.img-zoom > img',function(event){
            $(document).find('ul.bxslider_gal li.flex-active-slide a.fancybox').trigger('click');
        });*/
        
    });
</script>
<?php get_footer(); ?>