<?php   get_header(); ?>
  

<style>
.video_iframe{
    padding-left: 0px !important;
}
.video_iframe iframe{
    width: 100%;
}
</style>
<style>
.carousel-inner>.item>img {
    width: 100%;
}
.carousel-captionx {
    position: relative;
    left: auto;
    right: auto;
}
.carousel-control {
    background: none !important;
}
	div#n2-ss-7 .n2-ss-slider-3 {
    padding: 30px 20px 30px 20px;
}
	div#n2-ss-8 .n2-ss-slider-3 {
    padding: 30px 20px 30px 20px;
}
</style>
    
    <?php
//echo do_shortcode('[smartslider3 slider="2"]');
?>
<!--
<div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
  
  <ol class="carousel-indicators">
    <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
    <li data-target="#carousel-example-generic" data-slide-to="1"></li>
  </ol>

  <div class="carousel-inner" role="listbox">
    <div class="item active">
      <img src="https://megaled.com/wp-content/uploads/2019/03/led-specialists_2-1.jpg" alt="...">
      <div class="homepage-subbanner carousel-caption">
        <h1><?php the_field('banner_title',4) ?></h1>
        <h4><?php the_field('banner_descriptions',4) ?></h4>
        <div class="subbanner_more"><a href="https://www.megaled.com/contact_megaled_london">ENQUIRE NOW</a></div>
      </div>
    </div>
    <div class="item">
      <img src="https://megaled.com/wp-content/uploads/2019/03/led-specialists_2-1.jpg" alt="...">
      <div class="homepage-subbanner carousel-caption">
        <h1><?php the_field('banner_title',4) ?></h1>
        <h4><?php the_field('banner_descriptions',4) ?></h4>
        <div class="subbanner_more"><a href="https://www.megaled.com/contact_megaled_london">ENQUIRE NOW</a></div>
      </div>
    </div>
  </div>

  <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
    <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
    <span class="glyphicon glyphicon-chevron-right" aria-hidden="true">></span>
    <span class="sr-only">Next</span>
  </a>
</div>
-->

<div class="content-slider m" style="margin-bottom:70px !important;">
        <div class="containerx">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12" style="padding:0;">
                <?php
                    $banner_image = get_field( "banner_image", 4 );
                    if($banner_image!=''){
                ?>
                    <div class="banner">
                        <div class="banner_pic hidden-xs">
                            <img src="<?php the_field('banner_image',4) ?>" alt="LED Solutions specialists MegaLED create unique lighting solutions for interiors">
                        </div>
						<div class="banner_pic visible-xs">
                            <img fetchpriority="high" src="<?php the_field('mobile_banner_image',4) ?>" alt="LED Solutions specialists MegaLED create unique lighting solutions for interiors">
                        </div>
                    </div>
                <?php } ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="homepage-subbanner">
                        <h1><?php the_field('banner_title',4) ?></h1>
                        <h4><?php the_field('banner_descriptions',4) ?></h4>
                        <div class="subbanner_more"><a href="https://www.megaled.com/contact_megaled_london">ENQUIRE NOW</a></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="homepage-subbanner">
                        <div><?php the_field('visual_editor_1') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
//echo do_shortcode('[smartslider3 slider="1"]');
							
?>
    
<?php
//echo do_shortcode('[smartslider3 slider="5"]');
?>
<!-- 
<div  style="background:black;padding:20px 0;">
	
<div class="container">
			<div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <h2 style="color: white !important;font-size: 2rem !important;">Latest Product Offers</h2><br/>
					<p style="color: white !important;font-size: 1rem !important;">
						We have many new products coming onboard. Below is some more highlights.
					</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12 welcome-banner-block">
                    <?php
						//echo do_shortcode('[smartslider3 slider="7"]');
					?>
                </div>
				<div class="col-md-6 col-sm-6 col-xs-12 welcome-banner-block">
                    <?php
						//echo do_shortcode('[smartslider3 slider="8"]');
					?>
                </div>
            </div>
</div>		
-->

<?php if(have_posts()):
    the_post();
?>
<!--
<div class="content hmpg" style="padding-top:5px;min-height:100px;max-height:100px;">
	<div class="container">
		<div class="row">
			<div class="col-md-12 kiosk">
				<?php //the_content(); ?>
			</div>
		</div>
	</div>
</div>
-->
 <!--   <div class="content hmpg" style="padding-top:5px;">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 welcome-banner-block">
                    <h2><?php //the_field('welcome_text');?></h2>
                </div>
            </div>
            <div class="row">
                <?php
                for($x = 1; $x <= 6; $x++) {
                    $image=get_field('block'.$x.'_image');
                    $image_attributes = wp_get_attachment_image_src( $image['id'] );
                    $filename_only = basename( get_attached_file($image['id'] ) );
                    $filename_only=str_replace(array('.png','.jpg'),'',$filename_only);
                    $filename_only=str_replace('-',' ',$filename_only);
                    ?>
                    <div class="col-md-4 col-sm-6 col-xs-12 about-item">
                        <h2><a href="<?php the_field('block'.$x.'_link');?>"><?php the_field('block'.$x.'_title');?></a></h2>
                        <div>
                            <a href="<?php the_field('block'.$x.'_link');?>"><img src="<?php echo $image_attributes[0];?>" alt="<?php echo $filename_only;?>" title="<?php echo $filename_only;?>"></a>
                            
                            <a href="<?php the_field('block'.$x.'_link');?>" class="view-more-link"><?php the_field('block'.$x.'_button_text');?></a>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="row">
                <?php
                for($x = 14; $x <= 6; $x++) {
                    $image=get_field('block'.$x.'_image');
                    $image_attributes = wp_get_attachment_image_src( $image['id'] );
                    $filename_only = basename( get_attached_file($image['id'] ) );
                    $filename_only=str_replace(array('.png','.jpg'),'',$filename_only);
                    $filename_only=str_replace('-',' ',$filename_only);
                    ?>
                    <div class="col-md-4 col-sm-12 about-item">
                        <h2><a href="<?php the_field('block'.$x.'_link');?>"><?php the_field('block'.$x.'_title');?></a></h2>
                        <div>
                            <a href="<?php the_field('block'.$x.'_link');?>"><img src="<?php echo $image_attributes[0];?>" alt="<?php echo $filename_only;?>" title="<?php echo $filename_only;?>"></a>
                            <p><?php the_field('block'.$x.'_description');?></p>
                            <a href="<?php the_field('block'.$x.'_link');?>" class="view-more-link"><?php the_field('block'.$x.'_button_text');?></a>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="row">
                <?php
                for ($x = 7; $x <= 6; $x++) {
                    $image=get_field('block'.$x.'_image');
                    $image_attributes = wp_get_attachment_image_src( $image['id'] );
                    $filename_only = basename( get_attached_file($image['id'] ) );
                    $filename_only=str_replace(array('.png','.jpg'),'',$filename_only);
                    $filename_only=str_replace('-',' ',$filename_only);
                    ?>
                    <div class="col-md-4 col-sm-12 about-item">
                        <h2><a href="<?php the_field('block'.$x.'_link');?>"><?php the_field('block'.$x.'_title');?></a></h2>
                        <div>
                           <a href="<?php the_field('block'.$x.'_link');?>"><img src="<?php echo $image_attributes[0];?>"  alt="<?php echo $filename_only;?>" title="<?php echo $filename_only;?>"></a>
                            <p><?php the_field('block'.$x.'_description');?></p>
                            <a href="<?php the_field('block'.$x.'_link');?>" class="view-more-link"><?php the_field('block'.$x.'_button_text');?></a>
                        </div>
                    </div>
               <?php } ?>

            </div>
            <div class="row">
                <?php
                for ($x = 10; $x <= 9; $x++) {
                    $image=get_field('block'.$x.'_image');
                    $image_attributes = wp_get_attachment_image_src( $image['id'] );
                    $filename_only = basename( get_attached_file($image['id'] ) );
                    $filename_only=str_replace(array('.png','.jpg'),'',$filename_only);
                    $filename_only=str_replace('-',' ',$filename_only);
                    ?>
                    <div class="col-md-4 col-sm-12 about-item">
                        <h2><a href="<?php the_field('block'.$x.'_link');?>"><a href="<?php the_field('block'.$x.'_link');?>"><?php the_field('block'.$x.'_title');?></a></h2>
                        <div>
                            <a href="<?php the_field('block'.$x.'_link');?>"><img src="<?php echo $image_attributes[0];?>"  alt="<?php echo $filename_only;?>" title="<?php echo $filename_only;?>"></a>
                            <p><?php the_field('block'.$x.'_description');?></p>
                            <a href="<?php the_field('block'.$x.'_link');?>" class="view-more-link"><?php the_field('block'.$x.'_button_text');?></a>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <?php
            $home_youtube_video = get_field( "home_youtube_video", get_the_ID() );
            if($home_youtube_video!=''){
                echo '<div class="row">';
                echo '<div class="col-lg-12 video_iframe" >';
                //echo '<div class="embed-container">';
                echo $home_youtube_video;
                echo ' </div>';
                echo ' </div>';
            } 
            ?>
            <?php
            //echo '<div class="row"><div class="col-md-12 kiosk">';
            //echo do_shortcode('[wc_all_cats ids="6,7,33"]');
            //echo do_shortcode('[wc_all_cats ids="7,33"]');
            //echo '</div></div>';
            ?>
            <div class="row">
                <div class="col-md-12 kiosk">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    </div><!-- END of .content -->
<?php endif; ?>
<style>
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
    </style>
<script type="text/javascript">
        jQuery(function($){
            $('body').find(".mega-toggle-all").addClass("clearfix");
            
            $('body').on('click', '.mega-accordion-head > h2', function(e){
                e.preventDefault();
                $(this).toggleClass("active");
                $(document).find('.mega-accordion-head > h2');

                $(document).find('.cat-items > .mega-accordion').stop;
                $(this).closest('.mega-accordion-head').next('.mega-accordion').stop().slideToggle();

            });

            $('body').on('click', '.mega-toggle-all > span', function(e){

                if($(this).hasClass('active')){
                    $(this).text('SEE ALL');
                    $(this).removeClass('active');

                    $('.mega-accordion-head').find('h2').removeClass('active');
                    $('.mega-accordion-head').next('.mega-accordion').slideUp();
                    $('.term-description').removeClass('active');
                }
                else
                {
                    $(this).text('CLOSE ALL');
                    $(this).addClass('active');
                    $('.mega-accordion-head').find('h2').addClass('active');
                    $('.mega-accordion-head').next('.mega-accordion').slideDown();
                    $('.term-description').addClass('active');
                }

            });
        });
    </script>
<?php get_footer(); ?>