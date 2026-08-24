<?php  

/**
 * The template for displaying product content within loops.
 *
 * Override this template by copying it to yourtheme/woocommerce/content-product.php
 *
 * @author        WooThemes
 * @package    WooCommerce/Templates
 * @version     1.6.4
 */


if (!defined('ABSPATH')) exit; // Exit if accessed directly


global $product, $woocommerce_loop;

global $wooclass;


// Store loop count we're currently on

if (empty($woocommerce_loop['loop']))

    $woocommerce_loop['loop'] = 0;


// Store column count for displaying the grid

if (empty($woocommerce_loop['columns']))

    $woocommerce_loop['columns'] = apply_filters('loop_shop_columns', 4);


// Ensure visibility

if (!$product || !$product->is_visible())

    return;


// Increase loop count

$woocommerce_loop['loop']++;


// Extra post classes

$classes = array();

$wooclass = '';


if (0 == ($woocommerce_loop['loop'] - 1) % $woocommerce_loop['columns'] || 1 == $woocommerce_loop['columns']) {

    $wooclass = 'first';

    $classes[] = 'first';

}


if (0 == $woocommerce_loop['loop'] % $woocommerce_loop['columns']) {

    $classes[] = 'last';

    $wooclass = 'last';

}


do_action('woocommerce_section_before_item');


if ($woocommerce_loop['loop'] == 1) {

    $wooclass = 'first';

}


?>


<div class="cat-item  woo-<?php echo $wooclass; ?>" data-loop="<?php echo $woocommerce_loop['loop']; ?>">

    <?php do_action('woocommerce_before_shop_loop_item'); ?>

    <?php

    /**
     * woocommerce_before_shop_loop_item_title hook
     *
     * @hooked woocommerce_show_product_loop_sale_flash - 10
     * @hooked woocommerce_template_loop_product_thumbnail - 10
     */

    do_action('woocommerce_before_shop_loop_item_title');

    ?>

    <div class="cat-item-info">

        <h2><?php the_title(); //echo wc_get_product()->get_id(); ?></h2>

    </div>

    <div class="cat-item-h">

        <a href="<?php the_permalink(); ?>">
			 <img src="<?php echo get_stylesheet_directory_uri(); ?>/css/images/cat-btn.png" alt=""></a> 
        
    </div>

    <div>
        <a href="<?php the_permalink(); ?>" style="display: block;overflow: hidden;height: 70px; color: black;"><?php woocommerce_template_single_excerpt($post->ID); ?></a>
        
        <?php
        
        $woocommerce_shopify_id = wc_get_product()->get_meta('_shopify_id');
        if ($woocommerce_shopify_id) {
            
            echo '<a href="'.get_permalink().'" style="border-radius: 4px; color: black;width: 206px;background: white;display: block;margin: auto;text-align: center;padding: 7px;height: auto;border: 1px solid #1a88bf;color: #1a88bf;font-weight: bold;">SEE PRODUCT</a>';
            echo "<div id='product-component-".$woocommerce_shopify_id."'></div>";
            ?>
            <script type="text/javascript">
        /*<![CDATA[*/
        (function () {
            
          //var scriptURL = 'https://sdks.shopifycdn.com/buy-button/latest/buy-button-storefront.min.js';
          var scriptURL = '';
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
            //(document.getElementsByTagName('body')[0] || document.getElementsByTagName('body')[0]).appendChild(script);
            //script.onload = ShopifyBuyInit;
            //ShopifyBuyInit();
          }
          function ShopifyBuyInit() {
            var client = ShopifyBuy.buildClient({
              domain: 'megaledltd.myshopify.com',
              storefrontAccessToken: 'e94a19cb07263515503e2b2dc119af74',
            });
            ShopifyBuy.UI.onReady(client).then(function (ui) {
              ui.createComponent('product', {
                id: '<?php echo $woocommerce_shopify_id; ?>',
                node: document.getElementById('product-component-<?php echo $woocommerce_shopify_id; ?>'),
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
                "font-size": "14px",
                "padding-top": "11px",
                "padding-bottom": "11px",
                "top": "-10px",
                "position": "relative",
                ":hover": {
                  "background-color": "#1a88bf"
                },
                "background-color": "#1d97d4",
                ":focus": {
                  "background-color": "#1a88bf"
                },
                "border-radius": "4px",
                "padding-left": "59px",
                "padding-right": "59px"
              },
              "quantityInput": {
                "font-size": "18px",
                "padding-top": "17px",
                "padding-bottom": "17px"
              }
            },
            "buttonDestination": "modal",
            "contents": {
              "img": false,
              "title": false,
              "price": false,
              "options": false
            },
            "text": {
              "button": "ORDER NOW"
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
              "imgWithCarousel": true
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
                "padding-left": "59px",
                "padding-right": "59px"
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
        <style>
            .cat-item .shopify-buy-frame--product {
                display: block !important;
                margin: auto;
            }
            .shopify-buy-frame iframe {
                margin: auto;
            }
            .cat-item {
                height: 400px;
            }
        </style>
        <?php
            
         
        }
        ?>
    
    </div>
    
    

</div>