<?php
/**
 * Single Product tabs
 *
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Filter tabs and allow third parties to add their own
 *
 * Each tab is an array containing title, callback and priority.
 * @see woocommerce_default_product_tabs()
 */
$tabs = apply_filters( 'woocommerce_product_tabs', array() );
$tabs=array();?>



<div class="row">
    <div class="col-md-12">

        <div id="accordion" class="panel-group" role="tablist" aria-multiselectable="true">

            <?php 
            $data1 = get_field('tab_title1', get_the_ID());
            $data2 = get_field('tab_title2', get_the_ID());
            $data3 = get_field('tab_title3', get_the_ID());
            $data4 = get_field('tab_title4', get_the_ID());
            $data5 = get_field('tab_title5', get_the_ID());
            
            if($data1){?>
            <div class="panel panel-default">
                <div id="headingOne" class="panel-heading active" role="tab">
                    <a role="button" href="#collapseOne" data-toggle="collapse" aria-expanded="false" aria-controls="collapseOne" class="collapsed"><p></p>
                    <h2 class="panel-title"><?php the_field('tab_title1', get_the_ID()); ?></h2>
                    </a><p><a role="button" href="#collapseOne" data-toggle="collapse" aria-expanded="true" aria-controls="collapseOne"></a>
                </p></div>
                <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne" aria-expanded="false" style="height: 0px;">
                    <div class="panel-body">
                        <?php the_field('tab_content1', get_the_ID()); ?>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
            <?php
            if($data2){?>
            <div class="panel panel-default">
                <div id="headingOne" class="panel-heading active" role="tab">
                    <a role="button" href="#collapseTwo" data-toggle="collapse" aria-expanded="false" aria-controls="collapseTwo" class="collapsed"><p></p>
                    <h4 class="panel-title"><?php the_field('tab_title2', get_the_ID()); ?></h4>
                    </a><p><a role="button" href="#collapseTwo" data-toggle="collapse" aria-expanded="true" aria-controls="collapseTwo"></a>
                </p></div>
                <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne" aria-expanded="false" style="height: 0px;">
                    <div class="panel-body">
                        <?php the_field('tab_content2', get_the_ID()); ?>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
            <?php
            if($data3){?>
            <div class="panel panel-default">
                <div id="headingOne" class="panel-heading active" role="tab">
                    <a role="button" href="#collapseThree" data-toggle="collapse" aria-expanded="false" aria-controls="collapseThree" class="collapsed"><p></p>
                    <h4 class="panel-title"><?php the_field('tab_title3', get_the_ID()); ?></h4>
                    </a><p><a role="button" href="#collapseThree" data-toggle="collapse" aria-expanded="true" aria-controls="collapseThree"></a>
                </p></div>
                <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne" aria-expanded="false" style="height: 0px;">
                    <div class="panel-body">
                        <?php the_field('tab_content3', get_the_ID()); ?>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
            <?php
            if($data4){?>
            <div class="panel panel-default">
                <div id="headingOne" class="panel-heading active" role="tab">
                    <a role="button" href="#collapseFour" data-toggle="collapse" aria-expanded="false" aria-controls="collapseFour" class="collapsed"><p></p>
                    <h4 class="panel-title"><?php the_field('tab_title4', get_the_ID()); ?></h4>
                    </a><p><a role="button" href="#collapseFour" data-toggle="collapse" aria-expanded="true" aria-controls="collapseFour"></a>
                </p></div>
                <div id="collapseFour" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne" aria-expanded="false" style="height: 0px;">
                    <div class="panel-body">
                        <?php the_field('tab_content4', get_the_ID()); ?>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
            <?php
            if($data5){?>
            <div class="panel panel-default">
                <div id="headingOne" class="panel-heading active" role="tab">
                    <a role="button" href="#collapseFive" data-toggle="collapse" aria-expanded="false" aria-controls="collapseFive" class="collapsed"><p></p>
                    <h4 class="panel-title"><?php the_field('tab_title5', get_the_ID()); ?></h4>
                    </a><p><a role="button" href="#collapseFive" data-toggle="collapse" aria-expanded="true" aria-controls="collapseFive"></a>
                </p></div>
                <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne" aria-expanded="false" style="height: 0px;">
                    <div class="panel-body">
                        <?php the_field('tab_content5', get_the_ID()); ?>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>



        </div>

        <script>
        $('.panel-collapse').on('show.bs.collapse', function () {
        $(this).siblings('.panel-heading').addClass('active');
        });
        $('.panel-collapse').on('hide.bs.collapse', function () {
        $(this).siblings('.panel-heading').removeClass('active');
        });
        </script>

    </div>
</div>

<div class="product_meta">
    <?php
    global $product;
    $related_term = woo_get_related_term($product->get_id());
    if(isset($related_term->term_id) && $related_term->term_id){
        echo '<span class="posted_in"><b>Category: </b> <a href="'.get_term_link($related_term).'" rel="tag">'.$related_term->name.'</a></span>';
    }  
    ?>
</div>