<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php
        /*global $wp_query;
        if ($wp_query->post_count==1) {
        if ( have_posts() ) {
        the_post();
        echo'ddd';
        }
        }*/
        ?>
        <title><?php wp_title(); ?></title>
        <link rel="shortcut icon" type="image/x-icon" href="<?php echo get_stylesheet_directory_uri(); ?>/favicon.ico">
        <link type="text/css" rel="Stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/bootstrap.css">
        <link type="text/css" rel="Stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/styles.css" defer >
        <link type="text/css" rel="Stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/style.css" defer >
        <link type="text/css" rel="Stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/custom.css" defer >
        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
        <!--[if lte IE 8]> <link type="text/css" rel="Stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/ie.css"> <![endif]-->
        <script src="//cdnjs.cloudflare.com/ajax/libs/mousetrap/1.4.6/mousetrap.min.js"></script>
        <style>
        #piece-1 {
        -webkit-transform-origin: 6.3px 38.5px;
        -ms-transform-origin: 6.3px 38.5px;
        transform-origin: 6.3px 38.5px;
        -webkit-animation: part-1 1s .5s cubic-bezier(0.59, 0.01, 0.15, 1.26) both;
        animation: part-1 1s .5s cubic-bezier(0.59, 0.01, 0.15, 1.26) both;
        }
        #piece-2 {
        -webkit-animation: part-2 1s 0s cubic-bezier(0.59, 0.01, 0.15, 1.26) both;
        animation: part-2 1s 0s cubic-bezier(0.59, 0.01, 0.15, 1.26) both;
        }
        #piece-3 {
        -webkit-transform-origin: 11.2px 41.7px;
        -ms-transform-origin: 11.2px 41.7px;
        transform-origin: 11.2px 41.7px;
        -webkit-animation: part-3 1s 1s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        animation: part-3 1s 1s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        }
        #letter-1 {
        -webkit-animation: letter .4s 2.1s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        animation: letter .4s 2.1s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        }
        #letter-2 {
        -webkit-animation: letter .4s 2.15s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        animation: letter .4s 2.15s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        }
        #letter-3 {
        -webkit-animation: letter .4s 2.2s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        animation: letter .4s 2.2s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        }
        #letter-4 {
        -webkit-animation: letter .4s 2.25s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        animation: letter .4s 2.25s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        }
        #letter-5 {
        -webkit-animation: letter .4s 2.3s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        animation: letter .4s 2.3s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        }
        #letter-6 {
        -webkit-animation: letter .4s 2.35s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        animation: letter .4s 2.35s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        }
        #letter-7 {
        -webkit-animation: letter .4s 2.4s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        animation: letter .4s 2.4s cubic-bezier(0.445, 0.05, 0.55, 0.95) both;
        }
        #sun-shine {
        -webkit-animation: sun-shine 1s 2.4s ease-in both;
        animation: sun-shine 1s 2.4s ease-in both;
        }
        @-webkit-keyframes part-1 {
        from {
        opacity: 0;
        }
        to {
        opacity: 1;
        }
        }
        @keyframes part-1 {
        from {
        opacity: 0;
        }
        to {
        opacity: 1;
        }
        }
        @-webkit-keyframes part-2 {
        from {
        opacity: 0;
        }
        to {
        opacity: 1;
        }
        }
        @keyframes part-2 {
        from {
        opacity: 0;
        }
        to {
        opacity: 1;
        }
        }
        @-webkit-keyframes part-3 {
        from {
        -webkit-transform: scale(0);
        transform: scale(0);
        opacity: 0;
        }
        to {
        -webkit-transform: scale(1);
        transform: scale(1);
        opacity: 1;
        }
        }
        @keyframes part-3 {
        from {
        -webkit-transform: scale(0);
        transform: scale(0);
        opacity: 0;
        }
        to {
        -webkit-transform: scale(1);
        transform: scale(1);
        opacity: 1;
        }
        }
        @-webkit-keyframes letter {
        from {
        -webkit-transform: scale(0) rotate(45deg);
        transform: scale(0) rotate(45deg);
        opacity: 0;
        }
        to {
        opacity: 1;
        }
        }
        @keyframes letter {
        from {
        -webkit-transform: scale(0) rotate(45deg);
        transform: scale(0) rotate(45deg);
        opacity: 0;
        }
        to {
        opacity: 1;
        }
        }
        @-webkit-keyframes sun-shine {
        from {
        -webkit-transform: translate(-120px, 0px);
        transform: translate(-120px, 0px);
        }
        to {
        -webkit-transform: translate(120px, 0px);
        transform: translate(120px, 0px);
        }
        }
        @keyframes sun-shine {
        from {
        -webkit-transform: translate(-120px, 0px);
        transform: translate(-120px, 0px);
        }
        to {
        -webkit-transform: translate(120px, 0px);
        transform: translate(120px, 0px);
        }
        }
        </style>
        <?php wp_head(); ?>
        <script type="text/javascript">
            /*<![CDATA[*/
            (function () {
              var scriptURL = 'https://sdks.shopifycdn.com/buy-button/latest/buy-button-storefront.min.js';
              if (window.ShopifyBuy) {
                if (window.ShopifyBuy.UI) {
                  ShopifyBuyInit();
                } else {
                  loadScript();
                }
              } else {
                loadScript();
              }
              function loadScript() {
                var script = document.createElement('script');
                script.async = true;
                script.src = scriptURL;
                (document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(script);
                script.onload = ShopifyBuyInit;
              }
              function ShopifyBuyInit() {
                var client = ShopifyBuy.buildClient({
                  domain: 'ledcomponents.myshopify.com',
                  storefrontAccessToken: 'eb1bfede30950374e106d7cf071098d8',
                });
                ShopifyBuy.UI.onReady(client).then(function (ui) {
                    ui.createCart({})
                  });
              }
            })();
            /*]]>*/
            </script>
    </head>
    <body <?php body_class( $class ); ?>>
        <header>
            <div class="container">
                <div class="row bdr-tp">
                    <div class="header-top">

                        <?php //<div class="comming-son"> !! Some content pending, in progress !! </div> ?>
                        
                        




<!-- <div class="phone">

Call Us:<a href="tel:+442084320995"><span>+44 (0) 208 432 0995</span></a>
</div> -->


</div>
                </div>
            </div>



<div class="container">
<div class="row nav2-rw">
<nav class="navbar2" role="navigation">
<div class="main-logo">
    <a href="<?php echo get_site_url(); ?>" class="logo">
                            <?php if(is_page(53)){ ?>
                            <svg id="megaled-animation" width="250px" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 199 50">
                                <defs>
                                <filter id="filter" x="-20%" y="-20%" width="140%" height="140%" filterUnits="objectBoundingBox" primitiveUnits="userSpaceOnUse" color-interpolation-filters="linearRGB">
                                <feGaussianBlur stdDeviation="3 15" x="0%" y="0%" width="100%" height="100%" in="SourceGraphic" edgeMode="wrap" result="blur2"></feGaussianBlur>
                                </filter>
                                <mask id="mask" x="6.17" y="-6.96" width="186.67" height="64.09" maskUnits="userSpaceOnUse">
                            <path d="M19.25,12.33c-3.86,8.19-8,16.34-12,24.41l-.9,1.78-.12-.19a.29.29,0,0,1,0-.16q0-.8,0-1.61,0-13.31,0-26.63,0-.82,0-1.6A.26.26,0,0,1,6.47,8l1.35.26,11.33,2.21.09,0,.44.3a.3.3,0,0,1,.09.37Zm36.59,26-5.42-7.84-1.47-2.13-2.55.9c-11.53,4-23.07,8-34.62,11.94a1.07,1.07,0,0,0-.43.3.3.3,0,0,0-.08.24.27.27,0,0,0,.28.25l.45,0c13-.74,35-1.43,42.55-1.66l2.11-.06a.28.28,0,0,0,.2-.45ZM16.37,33.46a.27.27,0,0,0,.3.38l1.44-.39c9.14-2.52,18.28-5.15,27.41-7.71l1-.27a.29.29,0,0,0,.14-.44l-.28-.41-7-10.14L25.69,11.8l-1.61-.32a.26.26,0,0,0-.29.18l-.51,1.55c-2.07,6.34-4.21,12.79-6.46,19ZM80,24.89H64.15a.6.6,0,0,0-.57.34,2,2,0,0,0,0,.34v11.2a.57.57,0,0,0,.29.5,1.67,1.67,0,0,0,.64.08h1.68a.58.58,0,0,0,.56-.35,1.7,1.7,0,0,0,.05-.53V28.78a.58.58,0,0,1,.34-.57,1.9,1.9,0,0,1,.53-.05h2.16a.59.59,0,0,1,.55.32.9.9,0,0,1,.07.34v7.91a.59.59,0,0,0,.35.57,1.84,1.84,0,0,0,.53.05h1.52a1.85,1.85,0,0,0,.53-.05.6.6,0,0,0,.35-.57V28.82a.88.88,0,0,1,.07-.34.59.59,0,0,1,.55-.32h2.16a1.9,1.9,0,0,1,.53.05.58.58,0,0,1,.34.57v7.69a1.73,1.73,0,0,0,.06.53.57.57,0,0,0,.56.35h1.68a1.67,1.67,0,0,0,.64-.08.57.57,0,0,0,.29-.5V25.58a1.86,1.86,0,0,0,0-.34A.6.6,0,0,0,80,24.89Zm7.05,3.24H98.44a1.87,1.87,0,0,0,.53-.06.58.58,0,0,0,.35-.57V25.75a2,2,0,0,0-.05-.53.58.58,0,0,0-.58-.35H83.91a1.75,1.75,0,0,0-.38.05.59.59,0,0,0-.35.57v11a1.5,1.5,0,0,0,.06.53.57.57,0,0,0,.56.35H98.44a1.79,1.79,0,0,0,.53-.05.58.58,0,0,0,.35-.57V34.8a1.4,1.4,0,0,0,0-.33.61.61,0,0,0-.59-.34H87.05a.67.67,0,0,1-.42-.15.9.9,0,0,1-.12-.91.59.59,0,0,1,.55-.31H98.44a1.92,1.92,0,0,0,.53-.06.58.58,0,0,0,.35-.57v-1.8a1.84,1.84,0,0,0-.05-.46.6.6,0,0,0-.58-.35H87.46c-.3,0-.62,0-.83-.17a.92.92,0,0,1-.11-.9A.6.6,0,0,1,87.06,28.13Zm18.19.24a.6.6,0,0,1,.51-.24h11.31a1.49,1.49,0,0,0,.71-.11.61.61,0,0,0,.24-.51V25.75a1.9,1.9,0,0,0-.05-.54.58.58,0,0,0-.57-.35h-14.8a1.73,1.73,0,0,0-.38.05.6.6,0,0,0-.35.57v11a1.89,1.89,0,0,0,.06.53.58.58,0,0,0,.57.35h14.72a1.82,1.82,0,0,0,.46-.05.59.59,0,0,0,.35-.57V30.46a1.49,1.49,0,0,0-.11-.7.61.61,0,0,0-.52-.25h-6.57a1.75,1.75,0,0,0-.54.06.58.58,0,0,0-.35.56v1.8a1.8,1.8,0,0,0,0,.45.6.6,0,0,0,.57.36h3.22a1.51,1.51,0,0,1,.75.11.86.86,0,0,1,.2.92.57.57,0,0,1-.54.35H106a1.32,1.32,0,0,1-.63-.1.63.63,0,0,1-.26-.55V28.91A1,1,0,0,1,105.26,28.37Zm31.42-3.13a2.27,2.27,0,0,1,.05.34v11.2a.58.58,0,0,1-.29.5,1.68,1.68,0,0,1-.64.08h-1.67a.58.58,0,0,1-.57-.35,1.66,1.66,0,0,1-.06-.53v-3.1a.59.59,0,0,0-.35-.57,2,2,0,0,0-.53-.05h-8.15a.59.59,0,0,0-.56.31,1.06,1.06,0,0,0-.06.34v3.33a.61.61,0,0,1-.35.57,1.84,1.84,0,0,1-.53.05H121.2a.59.59,0,0,1-.56-.32,1.57,1.57,0,0,1-.06-.4V25.5a.62.62,0,0,1,.27-.51,1,1,0,0,1,.47-.1h14.8A.6.6,0,0,1,136.68,25.24Zm-3.32,3.13a.68.68,0,0,0-.49-.21h-8.29a.85.85,0,0,0-.54.15.88.88,0,0,0-.12.86.57.57,0,0,0,.55.31h8.15c.28,0,.58,0,.76-.24A.91.91,0,0,0,133.36,28.37Zm21.42,5.76H143.26a1,1,0,0,1-.35-.05.55.55,0,0,1-.35-.49l0-8a2.75,2.75,0,0,0,0-.34.61.61,0,0,0-.57-.34H140a1.07,1.07,0,0,0-.42.08.59.59,0,0,0-.29.51V36.66a1.84,1.84,0,0,0,.05.34.57.57,0,0,0,.57.34h14.56a1.51,1.51,0,0,0,.7-.09.6.6,0,0,0,.27-.51V35a1.15,1.15,0,0,0-.11-.64A.63.63,0,0,0,154.78,34.13Zm7.09-6h11.3a1.48,1.48,0,0,0,.71-.11.63.63,0,0,0,.25-.51V25.75a2,2,0,0,0-.06-.54.58.58,0,0,0-.56-.35H158.7a1.68,1.68,0,0,0-.37.05.59.59,0,0,0-.36.57v11A1.87,1.87,0,0,0,158,37a.58.58,0,0,0,.57.35h14.72a1.81,1.81,0,0,0,.46-.05.6.6,0,0,0,.36-.57V35.09a1.52,1.52,0,0,0-.12-.73.65.65,0,0,0-.53-.24H162.14a1,1,0,0,1-.74-.18.93.93,0,0,1-.05-1,.63.63,0,0,1,.52-.24h11.3a1.57,1.57,0,0,0,.71-.11.65.65,0,0,0,.25-.52V30.46a1.58,1.58,0,0,0-.11-.7.61.61,0,0,0-.52-.25H162.25c-.31,0-.65,0-.86-.21a.94.94,0,0,1,0-.93A.62.62,0,0,1,161.87,28.13Zm31-6.56V36.71a.62.62,0,0,1-.34.59,1.63,1.63,0,0,1-.33,0H177.3a.59.59,0,0,1-.57-.33,2.24,2.24,0,0,1-.06-.4V25.49a.61.61,0,0,1,.25-.51,1.53,1.53,0,0,1,.71-.1H189a.6.6,0,0,0,.57-.35,1.53,1.53,0,0,0,0-.49V22.23a.71.71,0,0,1,.37-.66l.24-.09,1.84-.53a.59.59,0,0,1,.68.12A1,1,0,0,1,192.83,21.57Zm-3.24,7.36a1.2,1.2,0,0,0-.07-.49.6.6,0,0,0-.54-.31h-8.3a1.17,1.17,0,0,0-.41.07.58.58,0,0,0-.31.55v4.49a1.29,1.29,0,0,0,.1.61.56.56,0,0,0,.44.25h8.46a.79.79,0,0,0,.3-.05.58.58,0,0,0,.34-.53Z" fill="#fff" fill-rule="evenodd"></path>
                            </mask>
                            </defs>
                            <g id="logo">
                            <path id="piece-1" d="M6.34,38.51l.9-1.78c4.06-8.07,8.15-16.21,12-24.41l.52-1.11a.3.3,0,0,0-.09-.37l-.44-.3-.09,0L7.82,8.3,6.47,8a.26.26,0,0,0-.31.28q0,.78,0,1.6,0,13.31,0,26.63,0,.8,0,1.61a.29.29,0,0,0,0,.16l.12.19Z" fill="#1d97d4" fill-rule="evenodd"></path>
                        <path id="piece-3" d="M48.95,28.34h0l1.47,2.13,5.42,7.84,1,1.45a.28.28,0,0,1-.2.45l-2.11.06C47,40.51,25,41.2,12,41.94l-.45,0a.27.27,0,0,1-.28-.25.3.3,0,0,1,.08-.24,1.07,1.07,0,0,1,.43-.3c11.55-4,23.1-7.9,34.62-11.94l2.55-.9Z" fill="#1d97d4" fill-rule="evenodd"></path>
                    <path id="piece-2" d="M39.36,14.47h0l7,10.14.28.41a.29.29,0,0,1-.14.44l-1,.27c-9.13,2.56-18.27,5.19-27.41,7.71l-1.44.39a.27.27,0,0,1-.3-.38l.45-1.23c2.24-6.23,4.39-12.68,6.46-19l.51-1.55a.26.26,0,0,1,.29-.18l1.61.32,13.67,2.67Z" fill="#1d97d4" fill-rule="evenodd"></path>
                </g>
                <g id="text">
                <path id="letter-1" d="M80,24.89h0a.6.6,0,0,1,.57.34,1.86,1.86,0,0,1,0,.34v11.2a.57.57,0,0,1-.29.5,1.67,1.67,0,0,1-.64.08H78a.57.57,0,0,1-.56-.35,1.73,1.73,0,0,1-.06-.53V28.78a.58.58,0,0,0-.34-.57,1.9,1.9,0,0,0-.53-.05H74.35a.59.59,0,0,0-.55.32.88.88,0,0,0-.07.34v7.91a.6.6,0,0,1-.35.57,1.85,1.85,0,0,1-.53.05H71.32a1.85,1.85,0,0,1-.53-.05.59.59,0,0,1-.35-.57V28.82a.9.9,0,0,0-.07-.34.59.59,0,0,0-.55-.32H67.65a1.9,1.9,0,0,0-.53.05.58.58,0,0,0-.34.57v7.69a1.7,1.7,0,0,1-.05.53.58.58,0,0,1-.56.35H64.47a1.67,1.67,0,0,1-.64-.08.57.57,0,0,1-.29-.5V25.58a2,2,0,0,1,0-.34.6.6,0,0,1,.57-.34Z" fill="#1d97d4" fill-rule="evenodd" style="transform-origin: 63.5328px 37.3541px 0px;"></path>
            <path id="letter-2" d="M98.7,24.87a.58.58,0,0,1,.58.35,1.94,1.94,0,0,1,.05.53V27.5a.58.58,0,0,1-.35.57,1.87,1.87,0,0,1-.53.06H87.06a.6.6,0,0,0-.55.31.92.92,0,0,0,.11.9c.21.19.53.15.83.17H98.7a.6.6,0,0,1,.58.35,1.83,1.83,0,0,1,.05.46v1.8a.58.58,0,0,1-.35.57,1.92,1.92,0,0,1-.53.06H87.06a.59.59,0,0,0-.55.31.9.9,0,0,0,.12.91.67.67,0,0,0,.42.15H98.68a.61.61,0,0,1,.59.34,1.41,1.41,0,0,1,0,.33v1.94a.58.58,0,0,1-.35.57,1.79,1.79,0,0,1-.53.05H83.79a.57.57,0,0,1-.56-.35,1.5,1.5,0,0,1-.06-.53v-11a.59.59,0,0,1,.35-.57,1.75,1.75,0,0,1,.38-.05Z" fill="#1d97d4" fill-rule="evenodd" style="transform-origin: 83.1667px 37.3527px 0px;"></path>
        <path id="letter-3" d="M117.41,24.87h0a.58.58,0,0,1,.57.35,1.9,1.9,0,0,1,.06.54V27.5a.61.61,0,0,1-.24.51,1.49,1.49,0,0,1-.71.11H105.77a.6.6,0,0,0-.51.24,1,1,0,0,0-.11.54v4.56a.63.63,0,0,0,.26.55,1.32,1.32,0,0,0,.63.1h8.16a.57.57,0,0,0,.54-.35.86.86,0,0,0-.2-.92,1.51,1.51,0,0,0-.75-.11h-3.22a.6.6,0,0,1-.57-.36,1.8,1.8,0,0,1,0-.45v-1.8a.58.58,0,0,1,.35-.56,1.75,1.75,0,0,1,.54-.06h6.56a.61.61,0,0,1,.52.25,1.49,1.49,0,0,1,.11.7v6.27a.59.59,0,0,1-.35.57,1.82,1.82,0,0,1-.46.05H102.5a.58.58,0,0,1-.57-.35,1.89,1.89,0,0,1-.06-.52v-11a.6.6,0,0,1,.35-.57,1.74,1.74,0,0,1,.38-.05Z" fill="#1d97d4" fill-rule="evenodd" style="transform-origin: 101.869px 37.3412px 0px;"></path>
    <path id="letter-4" d="M136.68,25.24a.6.6,0,0,0-.57-.34h-14.8a1,1,0,0,0-.47.1.62.62,0,0,0-.27.51V36.62a1.57,1.57,0,0,0,.06.4.59.59,0,0,0,.56.32H123a1.84,1.84,0,0,0,.53-.05.61.61,0,0,0,.35-.57V33.41a1.06,1.06,0,0,1,.06-.34.59.59,0,0,1,.56-.31h8.15a2,2,0,0,1,.53.05.59.59,0,0,1,.35.57v3.1a1.66,1.66,0,0,0,.06.53.58.58,0,0,0,.57.35h1.67a1.68,1.68,0,0,0,.64-.08.58.58,0,0,0,.29-.5V25.58A2.27,2.27,0,0,0,136.68,25.24Zm-3.31,4c-.18.24-.48.22-.76.24h-8.15a.57.57,0,0,1-.55-.31.88.88,0,0,1,.12-.86.85.85,0,0,1,.54-.15h8.29a.68.68,0,0,1,.49.21A.91.91,0,0,1,133.38,29.26Z" fill="#1d97d4" fill-rule="evenodd" style="transform-origin: 120.57px 37.364px 0px;"></path>
<path id="letter-5" d="M141.91,24.89h0a.61.61,0,0,1,.57.34,2.75,2.75,0,0,1,0,.34l0,8a.55.55,0,0,0,.35.49,1,1,0,0,0,.35.05h11.52a.63.63,0,0,1,.54.25,1.15,1.15,0,0,1,.11.64v1.74a.6.6,0,0,1-.27.51,1.51,1.51,0,0,1-.7.09H139.9a.57.57,0,0,1-.57-.34,1.84,1.84,0,0,1-.05-.34V25.47a.59.59,0,0,1,.29-.51,1.07,1.07,0,0,1,.42-.08Z" fill="#1d97d4" fill-rule="evenodd" style="transform-origin: 139.28px 37.3488px 0px;"></path>
<path id="letter-6" d="M173.51,24.87h0a.58.58,0,0,1,.56.35,2,2,0,0,1,.06.54V27.5a.63.63,0,0,1-.25.51,1.48,1.48,0,0,1-.71.11h-11.3a.62.62,0,0,0-.52.23.94.94,0,0,0,0,.93c.21.25.55.19.86.21h11.27a.61.61,0,0,1,.52.25,1.58,1.58,0,0,1,.11.7v1.65a.65.65,0,0,1-.25.52,1.57,1.57,0,0,1-.71.11h-11.3a.63.63,0,0,0-.52.24.93.93,0,0,0,.05,1,1,1,0,0,0,.74.18h11.34a.65.65,0,0,1,.53.24,1.52,1.52,0,0,1,.12.73v1.64a.6.6,0,0,1-.36.57,1.81,1.81,0,0,1-.46.05H158.6A.58.58,0,0,1,158,37a1.87,1.87,0,0,1-.06-.53v-11a.59.59,0,0,1,.36-.57,1.68,1.68,0,0,1,.37-.05Z" fill="#1d97d4" fill-rule="evenodd" style="transform-origin: 157.939px 37.3729px 0px;"></path>
<path id="letter-7" d="M192.74,21.06a.59.59,0,0,0-.68-.12l-1.84.53-.24.09a.71.71,0,0,0-.37.66V24a1.53,1.53,0,0,1,0,.49.6.6,0,0,1-.57.35H177.65a1.53,1.53,0,0,0-.71.1.61.61,0,0,0-.25.51V36.62a2.24,2.24,0,0,0,.06.4.59.59,0,0,0,.57.33h14.86a1.63,1.63,0,0,0,.33,0,.62.62,0,0,0,.34-.59V21.57A1,1,0,0,0,192.74,21.06Zm-3.15,12.46a.58.58,0,0,1-.34.53.79.79,0,0,1-.3.05h-8.46a.56.56,0,0,1-.44-.25,1.29,1.29,0,0,1-.1-.61V28.75a.58.58,0,0,1,.31-.55,1.17,1.17,0,0,1,.41-.07H189a.6.6,0,0,1,.54.31,1.2,1.2,0,0,1,.07.49Z" fill="#1d97d4" fill-rule="evenodd" style="transform-origin: 176.69px 37.3584px 0px;"></path>
</g>
<g mask="url(#mask)">
<path filter="url(#filter)" id="sun-shine" d="M127.62,50.06l-7.07,7.07-57-57L70.6-7Z" fill="#fff" fill-rule="evenodd"></path>
</g>
</svg>
<?php }else{ ?>
<img width="250" height="62" src="<?php echo bloginfo('template_directory'); ?>/images/megaled-logo.svg" title="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs." alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs.">
<!-- <img src="<?php# echo get_site_url(); ?>/logo.png" title="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs." alt="Led specialists in edge lit signs, dmx controllers. MegaLED offer all types of led solutions for interior led lighting and exterior led lighting installations. Sign and display lighting designers and specialists in LED PCB Designs."> -->
<?php } ?>
</a>
</div>
<div class="nav-menu-main"> 
    <div id="navbar" class="navbar-collapse collapse">
        <?php
        wp_nav_menu( array( 'theme_location' => 'main_menu', 'container_class' => 'my_extra_menu_class', 'menu_class'=>'nav navbar-nav' ) );
        ?>
    </div>
</div>
<div style="display:none;" class="top-btns second-top-menu">
        <?php //dynamic_sidebar('left_sidebar'); ?>
</div>






<!--
<div class="phone">

Call Us:<a href="tel:+442084320995"><span>+44 (0) 208 432 0995</span></a>
</div>
-->
</nav>
</div>
</div>



</header>
<div id="myOverlay" class="overlay">
  <span class="closebtn" onclick="closeSearch()" title="Close Overlay">x</span>
  <div class="overlay-content">
    <form action="/">
      <input type="text" placeholder="Search.." name="s">
      <button type="submit"><i class="fa fa-search"></i></button>
    </form>
  </div>
</div>
<script>
Mousetrap.bind(['command+s', 'ctrl+s'], function(e) {
    openSearch();
    return false;
});
// Open the full screen search box 
function openSearch() {
  document.getElementById("myOverlay").style.display = "block";
}

// Close the full screen search box 
function closeSearch() {
  document.getElementById("myOverlay").style.display = "none";
}
</script>