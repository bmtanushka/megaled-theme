<footer>

    <?php 

    $curent_categories = get_ancestors(get_queried_object()->term_id, 'product_cat');

    foreach ($curent_categories as $temp) {

        $all_curent_categorries[]=$temp;

        $curent_category_father = $temp;


    }
    $all_curent_categorries[]=get_queried_object()->term_id;

    //sprint($all_curent_categorries);

    $args = array(

        'orderby' => 'name',

        'order' => 'ASC',

        'hide_empty' => false,

        'exclude' => array(),

        'exclude_tree' => array(),

        'include' => array(),

        'number' => '',

        'fields' => 'all',

        'slug' => '',

        'parent' => '',

        'hierarchical' => true,

        'get' => '',

        'name__like' => '',

        'pad_counts' => false,

        'offset' => '',

        'search' => '',

        'cache_domain' => 'core'

    );

    $foot_cats = array();



    //sprint($foot_cats);

    ?>

    <div class="container">

        <div class="row f-links-wr">

            

        <div class="ftr-wrapper">
            <!-- BEGIN new columns -->
            
            <div class="col-md-3 col-sm-6 col-xs-12">
            	<?php
            		echo do_shortcode('[ca-sidebar id="4149"]'); 
            	?>
                <!-- <h3><a href="<?php echo get_permalink(4); ?>">Mega LED Specialists</a></h3> -->

            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <?php
            		echo do_shortcode('[ca-sidebar id="4150"]'); 
            	?>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <?php
            		echo do_shortcode('[ca-sidebar id="4151"]'); 
            	?>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <?php
            		echo do_shortcode('[ca-sidebar id="4152"]'); 
            	?>
            </div>
            
        </div>
           <!-- <div class="col-md-12 col-sm-12 col-xs-12 footerNav">
                <?php //wp_nav_menu( array( 'theme_location' => 'footer-menu', 'container_class' => 'my_footer_menu_class' ) ); ?>

            </div>

        </div>

    </div> --> 

    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12">
				<?php //echo do_shortcode('[widget id="custom_html-5"]'); ?>
					<div id="custom_html-5" class="widget_text widget widget_custom_html widget-shortcode area-ca-sidebar-4148 ">
						<div class="textwidget custom-html-widget"><div class="row">
						<div class="col-sm-12 col-md-6 col-lg-6">
							<div class="copy">
								© Copyright 2026. <a href="//www.megaled.com/">MegaLED Ltd. </a>
							</div>
						</div>
						<div class="col-sm-12 col-md-6 col-lg-6">
							<div class="communication">
								<a href="https://www.youtube.com/user/megaledlighting/" target="_blank();" rel="noopener">YouTube</a>
								-
								<a href="https://uk.linkedin.com/company/megaled-ltd" target="_blank();" rel="noopener">Linkedin</a>
								-
								<a href="/all-categories/">All categories</a>
							</div>
						</div>
						</div></div>
				</div>
            </div>
        </div>
    </div> 

</footer><!-- END of .footer -->
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery-1.11.1.min.js"></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.easing.js" defer ></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.fancybox.js" defer ></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.scroll.js" defer ></script>
<?php if(!is_product()){ ?>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/jquery.bxslider.min.js"></script>
<script type="text/javascript" src="<?php echo get_stylesheet_directory_uri(); ?>/js/engine.js" defer ></script>
<?php } ?>


<script type="text/javascript">
    // Sticky Header
    jQuery(window).scroll(function(){

        var header = jQuery('header');
        var admin_bar = jQuery('#wpadminbar');      
        var scroll = jQuery(window).scrollTop();

      if (scroll >= 10) {
        header.addClass('sticky');
        jQuery(admin_bar).fadeOut();
      }
      else {
        header.removeClass('sticky');
        jQuery(admin_bar).fadeIn();
      } 
    });

    jQuery(document).ready(function() {

        setTimeout(function(){ 
            jQuery('.mobile_nav .mobile-menu #mega-menu-wrap-max_mega_menu_1 .mega-menu-item-has-children').addClass('mega-toggle-on');
            jQuery('.mobile_nav .mobile-menu #mega-menu-wrap-max_mega_menu_1 .mega-menu-item-has-children .mega-menu-link').attr('aria-expanded', 'true');
        }, 500);

    });
    
 
</script>
<?php 
if(!is_front_page()):
?>
<script type="text/javascript">
/*<![CDATA[*/
(function () {
  var scriptURL = '#';//https://sdks.shopifycdn.com/buy-button/latest/buy-button-storefront.min.js';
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
    //script.async = true;
    script.src = scriptURL;
    (document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(script);
    script.onload = ShopifyBuyInit;
  }
  function ShopifyBuyInit() {
    var client = ShopifyBuy.buildClient({
      domain: 'megaledltd.myshopify.com',
      storefrontAccessToken: 'e94a19cb07263515503e2b2dc119af74',
    });
    ShopifyBuy.UI.onReady(client).then(function (ui) {
      ui.createComponent('product', {
        id: '',
        node: document.getElementById('product-component-1639073675718'),
        moneyFormat: '%C2%A3%7B%7Bamount%7D%7D',
        options: {
  "product": {
    "styles": {
      "product": {
        "@media (min-width: 601px)": {
          "max-width": "calc(25% - 20px)",
          "margin-left": "20px",
          "margin-bottom": "50px"
        }
      },
      "button": {
        "font-family": "Oxygen, sans-serif",
        "font-weight": "bold",
        "font-size": "18px",
        "padding-top": "17px",
        "padding-bottom": "17px",
        ":hover": {
          "background-color": "#1a88bf"
        },
        "background-color": "#1d97d4",
        ":focus": {
          "background-color": "#1a88bf"
        },
        "border-radius": "4px",
        "padding-left": "100px",
        "padding-right": "100px"
      },
      "quantityInput": {
        "font-size": "18px",
        "padding-top": "17px",
        "padding-bottom": "17px"
      }
    },
    "contents": {
      "img": false,
      "title": false,
      "price": false
    },
    "googleFonts": [
      "Oxygen"
    ]
  },
  "productSet": {
    "styles": {
      "products": {
        "@media (min-width: 601px)": {
          "margin-left": "-20px"
        }
      }
    }
  },
  "modalProduct": {
    "contents": {
      "img": false,
      "imgWithCarousel": true,
      "button": false,
      "buttonWithQuantity": true
    },
    "styles": {
      "product": {
        "@media (min-width: 601px)": {
          "max-width": "100%",
          "margin-left": "0px",
          "margin-bottom": "0px"
        }
      },
      "button": {
        "font-family": "Oxygen, sans-serif",
        "font-weight": "bold",
        "font-size": "18px",
        "padding-top": "17px",
        "padding-bottom": "17px",
        ":hover": {
          "background-color": "#1a88bf"
        },
        "background-color": "#1d97d4",
        ":focus": {
          "background-color": "#1a88bf"
        },
        "border-radius": "4px",
        "padding-left": "100px",
        "padding-right": "100px"
      },
      "quantityInput": {
        "font-size": "18px",
        "padding-top": "17px",
        "padding-bottom": "17px"
      }
    },
    "googleFonts": [
      "Oxygen"
    ],
    "text": {
      "button": "Add to cart"
    }
  },
  "option": {
    "styles": {
      "label": {
        "font-family": "Oxygen, sans-serif",
        "font-weight": "bold"
      },
      "select": {
        "font-family": "Oxygen, sans-serif",
        "font-weight": "bold"
      }
    },
    "googleFonts": [
      "Oxygen"
    ]
  },
  "cart": {
    "styles": {
      "button": {
        "font-family": "Oxygen, sans-serif",
        "font-weight": "bold",
        "font-size": "18px",
        "padding-top": "17px",
        "padding-bottom": "17px",
        ":hover": {
          "background-color": "#1a88bf"
        },
        "background-color": "#1d97d4",
        ":focus": {
          "background-color": "#1a88bf"
        },
        "border-radius": "4px"
      },
      "title": {
        "color": "#000000"
      },
      "header": {
        "color": "#000000"
      },
      "lineItems": {
        "color": "#000000"
      },
      "subtotalText": {
        "color": "#000000"
      },
      "subtotal": {
        "color": "#000000"
      },
      "notice": {
        "color": "#000000"
      },
      "currency": {
        "color": "#000000"
      },
      "close": {
        "color": "#000000",
        ":hover": {
          "color": "#000000"
        }
      },
      "empty": {
        "color": "#000000"
      },
      "noteDescription": {
        "color": "#000000"
      },
      "discountText": {
        "color": "#000000"
      },
      "discountIcon": {
        "fill": "#000000"
      },
      "discountAmount": {
        "color": "#000000"
      },
      "cart": {
        "background-color": "#e6fffc"
      },
      "footer": {
        "background-color": "#e6fffc"
      }
    },
    "text": {
      "title": "CART:",
      "total": "SUBTOTAL .. < EXCLUDING VAT >",
      "notice": "< UK VAT @ 20% > billed at checkout.  MegaLED Ltd shopping cart by SHOPIFY  256bit SSL security.",
      "button": "CHECKOUT AND  PAY >",
      "noteDescription": "Order Instructions:"
    },
    "contents": {
      "note": true
    },
    "googleFonts": [
      "Oxygen"
    ]
  },
  "toggle": {
    "styles": {
      "toggle": {
        "font-family": "Oxygen, sans-serif",
        "font-weight": "bold",
        "background-color": "#1d97d4",
        ":hover": {
          "background-color": "#1a88bf"
        },
        ":focus": {
          "background-color": "#1a88bf"
        }
      },
      "count": {
        "font-size": "18px"
      }
    },
    "googleFonts": [
      "Oxygen"
    ]
  },
  "lineItem": {
    "styles": {
      "variantTitle": {
        "color": "#000000"
      },
      "title": {
        "color": "#000000"
      },
      "price": {
        "color": "#000000"
      },
      "fullPrice": {
        "color": "#000000"
      },
      "discount": {
        "color": "#000000"
      },
      "discountIcon": {
        "fill": "#000000"
      },
      "quantity": {
        "color": "#000000"
      },
      "quantityIncrement": {
        "color": "#000000",
        "border-color": "#000000"
      },
      "quantityDecrement": {
        "color": "#000000",
        "border-color": "#000000"
      },
      "quantityInput": {
        "color": "#000000",
        "border-color": "#000000"
      }
    }
  }
},
      });
    });
  }
})();
/*]]>*/
</script>
<?php 
endif;
if(is_page(53)) { ?>
<script>
    $(document).ready(function() {
        $( ".maparea" ).append( '<iframe style="margin-bottom:10px;border: 0;" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d9902.359951601395!2d-0.0348888!3d51.6490335!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x89cb5d8e31289d06!2sMegaLED+Ltd!5e0!3m2!1sen!2sin!4v1549289013143" width="auto" height="300" frameborder="0" allowfullscreen="allowfullscreen"></iframe><div class="map-link"><a href="https://www.google.com/search?q=megaled+ltd&amp;rlz=1C1PRFC_enGB558GB558&amp;oq=megaled+ltd&amp;aqs=chrome..69i57j69i60l2.5105j0j4&amp;sourceid=chrome&amp;ie=UTF-8#" target="_blank();">DIRECTIONS</a></div>' );
    });
</script>
<?php } ?>

<script>
jQuery(document).ready(function() {
        jQuery("a.showhide").click(function(event){
            event.preventDefault();
            jQuery(this).toggleClass("open");
            jQuery(this).closest("div").find(".hideme").toggle();
        });
        jQuery('p').each(function(index, item) {
            if(jQuery.trim(jQuery(item).text()) === "") {
                jQuery(item).remove();
            }
        });
    });
</script>
<?php wp_footer(); ?>
    	<!-- Google Tag Manager 
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-WKJWBZ6');</script> -->
<!-- Global site tag (gtag.js) - Google Analytics 
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-133176655-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-133176655-1');
</script>
-->
<!-- End Google Tag Manager -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Monda:wght@400;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Oxygen:wght@400;700&display=swap');
</style> 
</body>

</html>