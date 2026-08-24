<style>

    .all-cat-crumbs{
        min-height:0!important;
    }

    .all-cats-top{
        padding: 25px 30px;
        margin: 0px!important;
    }
    .txt-cat-main{
        font-weight: 800;
        font-size: 24px;
    }
    .txt-blue{
        color:#3C3CFF;
    }
    .cat-items .cat-descr > p{
        padding: 15px 0;
        padding-bottom: 30px;
    }
    .main-cat-block.mg-20{
        margin-top:20px;
    }

    .mega-accordion-head{
        border-bottom: 1.5px solid #cccccc;
        margin-bottom:10px;
    }
    .term-description img {
        float: left;
        margin: 5px 10px 5px 0;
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
    .bx-wrapper{

        margin: 0 14px 0 7px;
    }
    .bx-controls-direction {

    }
    bx-wrapper {
        margin: 0 auto;
    }
    .bx-viewport {
        width: 102%!important;
    }

    .cat-items > .mega-accordion-head{
        border-bottom: 1px solid #cccccc;
        margin: 5px 0;
        width: 98%;
    }

    .cat-items > .mega-accordion{
        transition: max-height 0.2s ease-out;
        height: auto;
        overflow: hidden;
        display: none;
    }

    .cat-items > .mega-accordion-head > h2{
        cursor: pointer;
    }

    .cat-items > .mega-accordion-head > h2:before {
        content: '\002B';
        font-weight: bold;
        margin:0 10px;
        color: #0E7DCE;
    }

    .cat-items > .mega-accordion-head> h2.active:before {
        content: "\2212";
    }

    .mega-toggle-all > span{
        float: right;
        padding-right: 20px;
        cursor: pointer;
        font-weight: bold;
        color: #1d97d4;
        font-family: "Coda";
    }

    .mega-toggle-all > span:before{
        content: '\002B';
        padding:0 10px;
    }
    .mega-toggle-all > span.active:before{
        content: "\2212";
    }
    .term-6 .cat-descr h2 {
        color: #1d97d4 !important;
    }
    div.main-cat-head h1 {
        font-size: 25px !important;
        color: #888888 !important;
        text-transform: uppercase;
        font-weight: 500 !important;
        font-family: "Coda";
    }
    .mega-cat-desc{
        display: block;
        width: 100%;
    }

    .mega-cat-desc > .term-description{
        display: none;
    }

    .mega-cat-desc > .term-description.active{
        display: inline-block;
        width: 80%!important;
    }
    .cat-item > .cat-item-info > h2 {
        font-weight: 800!important;
        color: #015DA0;
    }
    .bx_cat_dis > .mega-accordion > p{
        position: relative;
        height: auto;
    }
</style>
<script type="text/javascript">
    jQuery(function($){
        $('body').on('click', '.mega-accordion-head > h2', function(e){
            e.preventDefault();
            $(this).toggleClass("active");
            $(document).find('.mega-accordion-head > h2').not(this).removeClass("active");

            $(document).find('.cat-items > .mega-accordion').stop().slideUp();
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