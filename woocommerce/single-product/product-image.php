<?php
/**
 * Single Product Image
 *
 * @author        WooThemes
 * @package    WooCommerce/Templates
 * @version     2.0.14
 */
if (!defined('ABSPATH')) exit; // Exit if accessed directly
global $post, $woocommerce, $product;
$medium_slider = (int)get_post_meta($product->get_id(),'_medium_slider',true);
$full_slider = (int)get_post_meta($product->get_id(),'_full_slider',true);
if($medium_slider){
    $img_size = 'thumbnail-print';
}
elseif($full_slider){
    $img_size = '1536x1536';
}
else{
    $img_size = 'thumbnail-productsingle';
}
?>
<!-- other stuff here -->
<script type="text/javascript" src="<?php //echo get_stylesheet_directory_uri(); ?>/js/jquery-1.11.1.min.js"></script> 
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.fancybox.js"></script>
<script src="<?php echo get_stylesheet_directory_uri(); ?>/gallery/plugins/jquery.fitvids.js"></script>
<!--<script src="<?php /*echo get_stylesheet_directory_uri(); */?>/gallery/jquery.bxslider.js"></script>-->
<!--<link type="text/css" rel="Stylesheet" href="<?php /*echo get_stylesheet_directory_uri(); */?>/slick/slick.css">
<link rel="stylesheet" type="text/css" href="<?php /*echo get_stylesheet_directory_uri(); */?>/slick/slick-theme.css"/>
<script src="<?php /*echo get_stylesheet_directory_uri(); */?>/slick/slick.js"></script>-->
<script src="<?php echo get_stylesheet_directory_uri(); ?>/slider/jquery.flexslider.js"></script>
<link type="text/css" rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/slider/flexslider.css" />
<style type="text/css">
    #main-slider,
    #bx-pager{
        margin-bottom:5px!important;
    }
    #bx-pager .flex-viewport > ul.slides > li > img{
        min-height: 45px;
        cursor: pointer;
    }
    #main-slider ul.slides{
        width: 100%;
        padding-left: 0;
    }
    #singl-p-img > .img-zoom > img{
        width: 17px!important;
        float: right;
        margin: 0 20px 5px 0;
        cursor: pointer;
    }
    <?php
    if($full_slider || $medium_slider){
        ?>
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
        height: auto;<?php //echo $medium_slider ? '448px' : '748px'; ?>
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
    }
    <?php
}
?>
    .flex-centered .slides {width: 100%!important; text-align: center;}
    .flex-centered .slides li {display: inline-block!important; *display: inline!important; float: none!important;}
    @media screen and (max-width:560px){
        #singl-p-img .img-zoom {
            display: none;
        }
    }
    @media screen and (max-width:1899px){
        div#singl-p-img {
            min-height: 495px;
        }
    }
    @media screen and (max-width:767px){
        div#singl-p-img {
            min-height: 490px;
        }
    }
    @media screen and (max-width:480px){
        div#singl-p-img {
            min-height: 360px;
        }
    }
</style>
<div class="images singl-p-img" id="singl-p-img" style="min-height:375px !important;">
    <div class="img-zoom"><img src="<?php echo get_stylesheet_directory_uri(); ?>/gallery/zoom-in.png" alt=""></div>
    <div style="clear:both;"></div>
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
            if (class_exists('DOMDocument')) {
                $doc = new DOMDocument();
                $doc->loadHTML($videoEmbed);
                $src = $doc->getElementsByTagName('iframe')->item(0)->getAttribute('src');
                $src=str_replace('//www.youtube.com/embed/','//img.youtube.com/vi/',$src);
                echo '<div id="video-'.$tmp_x.'">'.$attachments_img->field('video').'</div>';
            } else {
                error_log("DOMDocument not available");
            }
            
            
        }
    }
}
echo '</div>';
?>
    <div id="main-slider" class="flexslider">
    <ul class="bxslider_gal slides">
        <?php
        $tmp_x=-1;
        $attachments_img = new Attachments( 'img_attachments' );
        $count = 0;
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
                    if ( wp_is_mobile() ) {
                        echo '<li class="mega-lslide">';
                        echo'<img src="'. $attachments_img->src($img_size).'" class="pro_img" style="" alt="'.$image_alt.'" title="'.$image_title.'">';
                        echo'</li>';
                    } else {
                        echo '<li class="mega-lslide"><a rel="f-gall" class="fancybox" href="'.$attachments_img->url().'"  title="'.$image_title.'">';
                        echo'<img src="'. $attachments_img->src($img_size).'" class="pro_img" style="" alt="'.$image_alt.'" title="'.$image_title.'">';
                        echo'</a></li>';
                    } 
               //echo '<li class="mega-lslide"><a rel="f-gall" class="fancybox" href="'.$attachments_img->url().'"  title="'.$image_title.'">';
               //echo'<img src="'. $attachments_img->src($img_size).'" class="pro_img" style="" alt="'.$image_alt.'" title="'.$image_title.'">';
               //echo'</a></li>';
                }
                else{
                    $videoEmbed = $attachments_img->field('video');
                    if (class_exists('DOMDocument')) {
                        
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
                            $src=$attachments_img->src($img_size);
                        }
                        $style = '';
                        if(!$medium_slider && !$full_slider){
                            $style = 'style="position:absolute; max-width:200px;"';
                        }
                        /*echo '<li class="mega-lslide"> 
                        <a rel="f-gall" class="fancybox" href="#video-'.$tmp_x.'" style="opacity:1;">
                        <img src="'.get_stylesheet_directory_uri().'/gallery/video_watermark.png"  title="'.$attachments_img->field( 'title' ).'" '.$style.'></a>
    					<img src="'. $src.'"  title="'.$attachments_img->field( 'title' ).'" style="" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs.">
    				</li>';*/
                       echo '<li class="mega-lslide"> 
                        <a rel="f-gall" class="fancybox" href="#video-'.$tmp_x.'" style="opacity:1;">
                        <img src="/wp-content/uploads/2021/10/playBtn.png" class="play_btn" title="Acrylic Edge Lit Signs by MegaLED in acrylic." '.$style.'></a>
    				   <img src="'. $src.'"  title="'.$attachments_img->field( 'title' ).'" class="pro_img" style="" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs.">
    				  </li>';   
                    } else {
                        error_log("DOMDocument not available");
                    }
                }
                $count++;
            }
        }
?>
 </ul>
 <?php
    if($count==1){
    ?>
        <style>
            #bx-pager{
                display: none;
            }
        </style>
    <?php
    }
 ?>
    </div>
    <div id="bx-pager" class="flexslider">
        <ul class="slides">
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
                    //echo '<li><img  src="'. $attachments_img->src( 'thumbnail-productsingle' ).'" alt="'.$image_alt.'" title="'.$image_title.'" /></li>';
                    echo '<li><img  src="'. $attachments_img->src( 'thumbnail' ).'" alt="'.$image_alt.'" title="'.$image_title.'" /></li>';
                }else{
                    $videoEmbed = $attachments_img->field('video');
                    if (class_exists('DOMDocument')) {
                        $doc = new DOMDocument();
                        $doc->loadHTML($videoEmbed);
                        $src = $doc->getElementsByTagName('iframe')->item(0)->getAttribute('src');
                        $src=str_replace('//www.youtube.com/embed/','//img.youtube.com/vi/',$src);
                    
                        ?>
                        <li style="position:relative;">
                        <?php if($attachments_img->url()): ?>
                            <img style="margin-left: 0 !important;width: 60px;left: 0px;position: absolute;min-height: auto;height: auto;" src="https://megaled.com/wp-content/uploads/2021/10/playBtn.png<?php //echo $attachments_img->url();?>" />
                            <!-- <img style="width: 60px;margin: auto;" src="<?php echo $attachments_img->url(); ?>" /></li> -->
                            <img  src="<?php echo $attachments_img->src( 'thumbnail' ); ?>" alt="<?php echo $image_alt; ?>" title="<?php echo $image_title; ?>" />
                        <?php else: ?>
                            <img style="margin-left: 0 !important;width: 43px;margin: auto;" src="https://megaled.com/wp-content/uploads/2021/10/playBtn.png<?php //echo $attachments_img->url();?>" />
                        <?php endif; ?>
                        <?php }
                    }
            }}
        ?>
        </ul>
    </div>
<!--<link rel='stylesheet' href='<?php /*echo get_stylesheet_directory_uri(); */?>/prettyphoto/css/prettyPhoto.css' type='text/css' media='all' />
<script src="<?php /*echo get_stylesheet_directory_uri(); */?>/prettyphoto/js/jquery.prettyPhoto.js" type="text/javascript" charset="utf-8"></script>
-->     
<script>
    jQuery(function($){
        $('#main-slider').flexslider({
            animation: "slide",
            controlNav: false,
            animationLoop: false,
            slideshow: false,
            sync: "#bx-pager",
            directionNav: false,
            smoothHeight: true,
        });
        $('#bx-pager').flexslider({
            animation: "slide",
            controlNav: false,
            animationLoop: false,
            slideshow: false,
            itemWidth: 60,
            itemMargin: 10,
            asNavFor: '#main-slider',
            start: function(slider) {
                if (slider.pagingCount === 1) slider.addClass('flex-centered');
            }
        });
        $(document).on("click",'div.img-zoom > img',function(event){
            $(document).find('ul.bxslider_gal li.flex-active-slide a.fancybox').trigger('click');
        });
        $("a.fancybox, a.iframe").fancybox();
    });
</script>
<?php /*?>
<div class="images">
    <div class="img-main">
        <a rel="f-thumbs" href="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-1.jpg" class="fancybox">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-1.jpg" alt="">
        </a>
    </div>
    <div class="video-hidden" style="display:none;">
    <?php
    for ($x = 1; $x <= 8; $x++) {
        if (get_field('video' . $x)) {
            echo '
		<div id="video-' . $x . '">
			' . get_field('video' . $x) . '
		</div>
            ';
        }
    }
    ?>
    </div>
    <div class="img-thumbs">
        <ul class="img-thumbs-sl">
            <?php
            for ($x = 1; $x <= 8; $x++) {
                if (get_field('video' . $x)) {
                    echo '
            <li>
				<a rel="f-thumbs" class="fancybox" href="' . get_stylesheet_directory_uri() . '/data/video-img.png">
					<img src="' . get_stylesheet_directory_uri() . '/data/video-img' . $x . '.png" alt="">
				</a>
			</li>
            ';
                }
            }
            ?>
            <li>
                <a rel="f-thumbs" class="fancybox" href="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-1.jpg">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-1.jpg" alt="">
                </a>
            </li>
            <li>
                <a rel="f-thumbs" class="fancybox" href="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-2.jpg">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-2.jpg" alt="">
                </a>
            </li>
            <li>
                <a rel="f-thumbs" class="fancybox" href="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-3.jpg">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-3.jpg" alt="">
                </a>
            </li>
            <li>
                <a rel="f-thumbs" class="fancybox" href="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-4.jpg">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-4.jpg" alt="">
                </a>
            </li>
        </ul>
    </div>
    <script>
        jQuery(document).ready(function () {
            $('.img-thumbs-sl a').click(function () {
                <?php
       for ($x=1; $x<=8; $x++){
           if(get_field('video'.$x)){?>
                var _src = $(this).find('img').attr('src');
                var _videoImg = <?php echo '/video-img'.$x.'/;';?>
                var _videoId = '#video-<?php echo $x;?>';
                $('.img-main img').fadeOut(0);
                $('.img-main img').attr('src', _src);
                $('.img-main a').attr('href', _src);
                $('.img-thumbs-sl a').attr('rel', 'f-thumbs');
                $('.img-main img').fadeIn(400);
                if (_src.search(_videoImg) >= 0) {
                    $('.img-main a').attr('href', _videoId);
                    $(this).attr('rel', 'nono');
                };
                return false;
                <?php  }
                 }
                 ?>
            });
            $('.img-main a').click(function () {
                <?php
       for ($x=1; $x<=8; $x++){
           if(get_field('video'.$x)){?>
                $(".fancybox").fancybox();
                $('.img-thumbs a').each(function () {
                    var _src = $(this).find('img').attr('src');
                    var _videoImg =<?php echo '/video-img'.$x.'/;';?>
                    var _videoId = '#video-<?php echo $x;?>';
                    if (_src.search(_videoImg) >= 0) {
                        $(this).attr('href', _videoId);
                    }
                });
                <?php  }
                }
                ?>
            });
        });
    </script>
    <?php
    /*	if ( has_post_thumbnail() ) {
            $image_title = esc_attr( get_the_title( get_post_thumbnail_id() ) );
            $image_link  = wp_get_attachment_url( get_post_thumbnail_id() );
            $image       = get_the_post_thumbnail( $post->ID, apply_filters( 'single_product_large_thumbnail_size', 'shop_single' ), array(
                'title' => $image_title
                ) );
            $attachment_count = count( $product->get_gallery_attachment_ids() );
            if ( $attachment_count > 0 ) {
                $gallery = '[product-gallery]';
            } else {
                $gallery = '';
            }
            echo apply_filters( 'woocommerce_single_product_image_html', sprintf( '<a href="%s" itemprop="image" class="woocommerce-main-image zoom" title="%s" data-rel="prettyPhoto' . $gallery . '">%s</a>', $image_link, $image_title, $image ), $post->ID );
        } else {
            echo apply_filters( 'woocommerce_single_product_image_html', sprintf( '<img src="%s" alt="%s" />', wc_placeholder_img_src(), __( 'Placeholder', 'woocommerce' ) ), $post->ID );
        }
    ?>
    <?php do_action( 'woocommerce_product_thumbnails' ); */
    ?>
</div>