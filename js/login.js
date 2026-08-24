jQuery(function($){

   $('.mega-login').click(function(){
       $.fancybox(
           $(".cart-login").html(),
           {
               openEffect	: 'elastic',
               closeEffect	: 'elastic',
               maxWidth	: 1080,
               fitToView	: false,
               width		: '40%',
               height		: 'auto',
               autoSize	: false,
               scrolling   : 'no',
               padding : 0
           }
       );
   });

    $(document).on("click",".mega-block li a",function()
    {
        tab = $(this).attr("href");
        $(".mega-block .tab-content div").each(function(){
            $(this).removeClass("active");
        });
        $(".mega-block .tab-content .tab-pane").css("display","none");
        $(".mega-block .tab-content "+tab).addClass("active");
        $(".mega-block .tab-content "+tab).addClass("in");
        $(".mega-block .tab-content "+tab).css("display","block");
        $.fancybox.update();

    });

});