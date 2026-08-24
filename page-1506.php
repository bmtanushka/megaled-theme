<!DOCTYPE html>
<html>
<head>
    <title>Edgelit and Backlit sign design - Special offer</title>
    <meta name="robots" content="noindex">
    <!-- ############## THIS PAGE IS SET TO NO INDEX! ############## -->
    <link href='http://fonts.googleapis.com/css?family=Lato:300,400,300italic' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="<?php echo get_stylesheet_directory_uri(); ?>/gabriel/style.css">
    <script type='text/javascript' src='http://www.megaled.com/wp-includes/js/jquery/jquery.js?ver=1.11.1'></script>
    <script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/gabriel/js/jquery.js"></script>
    <script type="text/javascript"
            src="<?php echo get_stylesheet_directory_uri(); ?>/gabriel/js/lightbox.min.js"></script>
    <!-- Google Code for LED Illuminated Signage Conversion Page -->
    <script type="text/javascript">
        / <![CDATA[ /

        var google_conversion_id = 1069122524;

        var google_conversion_language = "en";

        var google_conversion_format = "2";

        var google_conversion_color = "ffffff";

        var google_conversion_label = "ANwpCKr2mlkQ3Ifm_QM";

        var google_conversion_value = 1.00;

        var google_conversion_currency = "EUR";

        var google_remarketing_only = false;

        / ]]> /

    </script>
    <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
    </script>
    <noscript>
        <div style="display:inline;">
            <img height="1" width="1" style="border-style:none;" alt=""
                 src="//www.googleadservices.com/pagead/conversion/1069122524/?value=1.00&amp;currency_code=EUR&amp;label=ANwpCKr2mlkQ3Ifm_QM&amp;guid=ON&amp;script=0"/>

        </div>
    </noscript>
    <script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/gabriel/js/carousel.js"></script>
    <?php wp_head(); ?>
</head>
<body>
<?php

if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['company']) && isset($_POST['phone']) && isset($_POST['message'])){
    $name=strip_tags($_POST['name']);
    $email=strip_tags($_POST['email']);
    $company=strip_tags($_POST['company']);
    $phone=strip_tags($_POST['phone']);
    $message=strip_tags ($_POST['message']);
    if (isset($_POST['call'])){
        $call='yes';
    }else{
        $call='no';
    }


    $multiple_to_recipients = array(
        'vital-designer@ukr.net',
        'web2010@megaled.com',
        'megaled@outlook.com',
        'vitaliy.prokopiv@gmail.com'
    );

    $message = '
    <div class="body" id="displayBody"><span class="xfm_87899444"><h2>Questions Answer</h2>
        <br><strong>Name:</strong> '.$name.'
        <br><strong>Contact Number:</strong> '.$phone.'
        <br><strong>Company:</strong> '.$company.'
        <br><strong>Email:</strong> <a href="mailto:'.$email.'" target="_self">'.$email.'</a>
        <br><strong>Request callback:</strong> '.$call.'
        <br><strong>Message:</strong> '.$message.'
        <br><strong>Upload Files/Artwork:</strong> <a target="_blank"></a></span></div>

    ';


    add_filter('wp_mail_content_type', 'set_html_content_type');

wp_mail($multiple_to_recipients, 'MegaLED Landing', '<p>The <em>HTML</em> message</p>');

// Сбросим content-type, чтобы избежать возможного конфликта
remove_filter('wp_mail_content_type', 'set_html_content_type');

function set_html_content_type()
{
    return 'text/html';
}
}
?>



<div id="container"><!-- Wrapping container START -->
<div class="header"><!-- Header START -->
    <div id="top-header">
        <div class="logo">
            <a href="http://www.megaled.com/product-category/displays/led-illuminated-signage"><img
                    src="<?php echo get_stylesheet_directory_uri(); ?>/gabriel/images/logo.png"></a>
        </div>
        <div class="cont-info">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/gabriel/images/MB__phone.png">

            <p>+44(0)207 617 7311</p>
        </div>
    </div>
    <div id="main-section">
        <h2 class="sub-heading">To get <span class="emph">15%</span> off your first order...</h2>

        <h1 class="main-heading">Sign Up for a <span class="emph">FREE sign design</span> and FREE quote NOW!</h1>

        <div class="form">
            <?php
            $form= do_shortcode('[contact-form-7 id="85" title="Contact form 1"]');

            $form=strip_tags($form,'<table><tr><td><input><p><textarea><div><script><form>');
            $form=str_replace(array('<span class="wpcf7-list-item-label">yes</span>','<label>','yes&nbsp;'),'',$form);
            //$form=str_replace('<p class="callback" colspan="2">Request callback? </p>','<p class="callback" colspan="2">Request callback? </p><input type="checkbox" name="call[]" value="yes">',$form);
            $form=str_replace('<input type="submit" value="Submit request now" class="wpcf7-form-control wpcf7-submit" />','<button type="submit"  class="wpcf7-form-control wpcf7-submit">Submit request now</button>',$form);
            $form=str_replace('value="yes"',' id="checkbox" value="yes"',$form);

            echo $form;
            ?>
          
        </div>

    </div>


</div>
<!-- Header END -->


<div id="main-content"><!-- Main content START -->


    <h1 class="secondary-heading drk-blue">Check out some of our illuminated sign designs:</h1>


    <div id="carousel-section">


        <div class="button-left"><a href="#"></a></div>
        <!-- Next button left -->


        <div class="carousel-outer-wrap"> <!-- Carousel START -->


            <div class="carousel-inner-wrap">
                <?php

                $posts = get_field('products');
               //
                if( $posts ): ?>
                        <?php foreach( $posts as $post): // variable must be called $post (IMPORTANT) ?>
                            <?php setup_postdata($post);
                        $image_id=get_post_thumbnail_id($post->ID);
                        $image_attributes = wp_get_attachment_image_src( $image_id,'thumbnail-landing-product' );
                        $image_attributes2 = wp_get_attachment_image_src( $image_id,'full' );
                        $filename_only = basename( get_attached_file($image_id ) );
                        $filename_only=str_replace(array('.png','.jpg'),'',$filename_only);
                        $filename_only=str_replace('-',' ',$filename_only);
                        $excerpt = get_the_excerpt();
                        $excerpt=str_replace(array('<p>','&nbsp;','</p>'),'',$excerpt);
                        ?>

                            <div class="prod-wrap">

                                <p class="prod-title"><?php the_title(); ?></p>

                                <a data-lightbox="product" data-title="<?php the_title(); ?>" href="<?php echo $image_attributes2[0];?>">
                                    <img src="<?php echo $image_attributes[0];?>"></a><br>
                                <a href="<?php the_permalink(); ?>" class="read-more"><p><?php echo $excerpt;?></p></a>

                            </div>
                    <?php endforeach; ?>
                    <?php wp_reset_postdata(); // IMPORTANT - reset the $post object so the rest of the page works correctly ?>
                <?php endif; ?>






            </div>


        </div>


        <div class="button-right"><a href="#"></a></div>
        <!-- Next button right -->


    </div>
    <!-- Carousel END -->


    <script>

        $(document).ready(function () {

            $('.button-right').on('click', function () {

                $('.carousel-inner-wrap').animate({'margin-left': '-960px'}, 800);

            });

            $('.button-left').on('click', function () {

                $('.carousel-inner-wrap').animate({'margin-left': '0px'}, 800);

            });

        });

    </script>


    <div class="cta-section" style="clear:both;">

        <h2 class="txt-shadow">All MegaLED sign designs are...</h2>

    </div>


    <div class="cols-3"> <!-- Column layout START -->


        <div class="one-third one-third-first">

            <h3>Custom built</h3>

            <img src="<?php echo get_stylesheet_directory_uri(); ?>/gabriel/images/wrench75.png">

        </div>


        <div class="one-third">

            <h3>Stylish & Slim</h3>

            <img src="<?php echo get_stylesheet_directory_uri(); ?>/gabriel/images/mountain35.png">

        </div>


        <div class="one-third">

            <h3>Low Power & Eco friendly</h3>

            <img src="<?php echo get_stylesheet_directory_uri(); ?>/gabriel/images/earth208.png">

        </div>

        <p style="clear:both;"></p> <!-- Don not remove - clears float -->

        <div class="desc-text">

            <p>MegaLED offer a complete range of custom decorated LED illuminated edge lit signs. We design and make
                them in both glass and acrylic. Our edge lit signage products are elegant, bright, slimline and supplied
                complete. All are quality controlled with LED driving gear, cabling and fixings. MegaLED&#39;s <a
                    href="http://www.megaled.com/products/edge-lit-signs-edge-lit-signage/edge-lit-signs-edge-lit-signage">edge
                    lit signs</a> are sold &#39;plug in and play&#39; and ready to install.

            <p>

            <p class="new-par">Please do not miss out on the chance to get 15% off your 1st order, this is a
                time-limited, one-per customer special offer from MegaLED.</p>

        </div>

    </div>
    <!-- Column layout END -->


</div>
<!-- Main content END -->


<footer>

    <h3 class="txt-shadow">Want to see more?</h3>

    <p class="txt-shadow">Navigate ALL our LED Displays, Edge Lit Signs and Backlit Sign Lighting products here.</p>

    <a href="http://www.megaled.com/product-category/displays/led-illuminated-signage">&lt; Proceed to website &gt;</a>

</footer>


</div>
<!-- Wrapping container END-->

<!-- Carousel Javascript-->
<?php wp_footer(); ?>
</body>

</html>
