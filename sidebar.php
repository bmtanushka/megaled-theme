<div class="sdbr-wrap">
    
    <?php
    $url = $_SERVER['REQUEST_URI'];
    $arr = explode("/", $url);
    $current_url=$arr[1];
    $next_url = $arr[2];
    $current_parent_item = explode('-',$next_url);
    $top_output = ucwords(implode(' ',$current_parent_item));
    if(is_product_category()){

        $pt = get_queried_object();
        $ptop = get_term_top_most_parent($pt->term_id,'product_cat');
        //echo '<pre>'; print_r($ptop); echo '</pre>';
        //die;

    echo '<div class="left-sidebar">';
        dynamic_sidebar( 'category-sidebar' );

        echo '<div class="part_1">';
            if(isset($ptop->term_id) && $ptop->term_id==6 && $pt->parent==0){
            wp_nav_menu( array( 'theme_location' => 'led-ligiting-menu', 'container_class' => '', 'menu_class'=>'' ) );
            }elseif(isset($ptop->term_id) && $ptop->term_id==7 && $pt->parent==0){
            wp_nav_menu( array( 'theme_location' => 'led-electronics-menu', 'container_class' => '', 'menu_class'=>'' ) );
            }elseif(isset($ptop->term_id) && $ptop->term_id==33 && $pt->parent==0){
            wp_nav_menu( array( 'theme_location' => 'led-display-signage-menu', 'container_class' => '', 'menu_class'=>'' ) );
            }
        echo '</div>';

        echo '<div class="part_2">';
            if(isset($ptop->term_id) && $ptop->term_id==6){
            echo  '<h2><a href="'.site_url().'/'.$arr[1].'/'.$arr[2].'">'.$top_output.'</a></h2>';
            echo do_shortcode('[widget id="nav_plus_widget-4"]');
            }elseif(isset($ptop->term_id) && $ptop->term_id==33){
            echo  '<h2><a href="'.site_url().'/'.$arr[1].'/'.$arr[2].'">'.$top_output.'</a></h2>';
            echo do_shortcode('[widget id="nav_plus_widget-6"]');
            }elseif(isset($ptop->term_id) && $ptop->term_id==7){
            echo  '<h2><a href="'.site_url().'/'.$arr[1].'/'.$arr[2].'">'.$top_output.'</a></h2>';
            echo do_shortcode('[widget id="nav_plus_widget-5"]');
            }
        echo '</div>';
    echo '</div>'; 
    }
    else
    {
    echo '<section id="secondary" class="widget-area" role="complementary">';
        dynamic_sidebar( 'main-sidebar' );
    echo '</section>';
    }
    ?>
</div>