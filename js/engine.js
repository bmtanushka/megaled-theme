jQuery(document).ready(function() {
	
	$('.bxslider').bxSlider({
		speed: 900,
		pager: false,
		
		auto: true,
		pause: 7000
	});

	var _navObj = $('.scrollto'),
		_navig = [];
	_navObj.each(function(){
		_navig.push($(this).attr('href'));
	});

	_navObj.on('click', function(e){
		var _target = $($(this).attr('href'));
		$(window).scrollTo(_target.offset().top - 6, 800);
		$('#header li.active').removeClass('active');
		$(this).parent().addClass('active');
		e.preventDefault();
	});

	$('.get-dr-dwn').hover(function(){
		$('.dr-dwn').slideDown();
	},function(){
		$('.dr-dwn').slideUp(0);
	});

    $('.get-dr-dwn2').hover(function(){
		$('.dr-dwn2').slideDown();
	},function(){
		$('.dr-dwn2').slideUp(0);
	});


// BEGIN of plugin product-galery-slider for product-page
	$('.img-thumbs-sl').bxSlider({
		slideWidth: 85,
		minSlides: 3,
		maxSlides: 4,
		slideMargin: 10,
		pager: false,
		moveSlides: 1,
		infiniteLoop: false 
	});
// END of plugin product-galery-slider for product-page


    // $('.img-thumbs-sl img').click(function(){
    //     var _src = $(this).attr('src');
    //     $('.img-main img').fadeOut(0);
    //     $('.img-main img').attr('src', _src);
    //     $('.img-main a').attr('href', _src);
    //     $('.img-main img').fadeIn(400);
    //     return false;
    // });

    // $(".fancybox").fancybox();

});