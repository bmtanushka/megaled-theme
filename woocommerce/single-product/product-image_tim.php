<?php
/**
 * Single Product Image
 *
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     2.0.14
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

global $post, $woocommerce, $product;

?>
<div class="images">
	
	<div class="img-main">
		<a rel="f-thumbs" href="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-1.jpg" class="fancybox">
			<img src="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-1.jpg" alt="">
		</a>
	</div>

	<div class="video-hidden" style="display:none;">
		<div id="video-1">
			<iframe width="854" height="510" src="//www.youtube.com/embed/SKZuY_GtZMU?list=PLFCC7E0904C4F9175" frameborder="0" allowfullscreen></iframe>
		</div>
	</div>
	<div class="img-thumbs">
		<ul class="img-thumbs-sl">
			<li>
				<a rel="f-thumbs" class="fancybox" href="<?php echo get_stylesheet_directory_uri(); ?>/data/video-img.png">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/data/video-img.png" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs.">
				</a>
			</li>
			<li>
				<a rel="f-thumbs" class="fancybox" href="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-1.jpg">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-1.jpg" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs.">
				</a>
			</li>
			<li>
				<a rel="f-thumbs" class="fancybox" href="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-2.jpg">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-2.jpg" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs.">
				</a>
			</li>
			<li>
				<a rel="f-thumbs" class="fancybox" href="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-3.jpg">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-3.jpg" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs.">
				</a>
			</li>
			<li>
				<a rel="f-thumbs" class="fancybox" href="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-4.jpg">
					<img src="<?php echo get_stylesheet_directory_uri(); ?>/data/pr-4.jpg" alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs.">
				</a>
			</li>
		</ul>
	</div>

<script>
	jQuery(document).ready(function() {
		$('.img-thumbs-sl a').click(function(){
	        var _src = $(this).find('img').attr('src');
	        var _videoImg = /video-img/;
	        var _videoId = '#video-1';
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
		});

	    $('.img-main a').click(function(){
	    	$(".fancybox").fancybox();

	        $('.img-thumbs a').each(function(){
	        	var _src = $(this).find('img').attr('src');
	        	var _videoImg = /video-img/;
	        	var _videoId = '#video-1';
	        	if (_src.search(_videoImg) >= 0) {
	        		$(this).attr('href', _videoId);
	        	}
			});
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