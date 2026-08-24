<?php
/*
* Template Name: All Categories
*
*/
get_header();
while ( have_posts() ) : the_post();
?>
<div class="content not-main">
	<div class="container otpgx">
		<div class="row">
        <?php
        if(function_exists('yoast_breadcrumb') ) {
            yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
            echo '<div class="breadcrumbs all-cat-crumbs"></div>';
        }
        ?>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 all-cats-top">
                <div class="row">
                    <div class="cat-items clear">
                        <div class="cat-descr zalup">
                            <?php the_content();?>
                        </div>
                    </div><!-- END .cat-items -->
                </div><!-- END of right part of content > .row -->
            </div>
        </div>
	</div>
</div>
<?php
endwhile;
?>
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
    @media screen and (max-width: 480px){
        .page-id-4938 .all-cats-top {
            padding: 25px 20px;
        }
    }
</style>
<script type="text/javascript">
    jQuery(function($){
        $('body').on('click', '.mega-accordion-head > h2', function(e){
            e.preventDefault();
            $(this).toggleClass("active");
            $(document).find('.mega-accordion-head > h2');

            $(document).find('.cat-items > .mega-accordion').stop();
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