<div class="sdbr-wrap">
    
    <?php
    $url = $_SERVER['REQUEST_URI'];
    $arr = explode("/", $url);
    $current_url=$arr[1];
    $next_url = $arr[2];
    $current_parent_item = explode('-',$next_url);
    $top_output = ucwords(implode(' ',$current_parent_item));
    if(is_product_category()){
    echo '<div class="left-sidebar">';
        dynamic_sidebar( 'category-sidebar' );
        
       /* echo '<div class="part_1">';
            if(($current_url == "led-lightings") && ($next_url == "")){
            wp_nav_menu( array( 'theme_location' => 'led-ligiting-menu', 'container_class' => '', 'menu_class'=>'' ) );
            }elseif(($current_url == "led-electronics") && ($next_url == "")){
            wp_nav_menu( array( 'theme_location' => 'led-electronics-menu', 'container_class' => '', 'menu_class'=>'' ) );
            }elseif(($current_url == "led-display-signage") && ($next_url == "")){
            wp_nav_menu( array( 'theme_location' => 'led-display-signage-menu', 'container_class' => '', 'menu_class'=>'' ) );
            }
        echo '</div>';
        echo '<div class="part_2">';
            if(($current_url == "led-lightings") && ($next_url != "")){
            echo  '<h2>'.$top_output.'</h2>';
            echo do_shortcode('[widget id="nav_plus_widget-4"]');
            }elseif(($current_url == "led-display-signage") && ($next_url != "")){
            echo  '<h2>'.$top_output.'</h2>';
            echo do_shortcode('[widget id="nav_plus_widget-6"]');
            }elseif(($current_url == "led-electronics") && ($next_url != "")){
            echo  '<h2>'.$top_output.'</h2>';
            echo do_shortcode('[widget id="nav_plus_widget-5"]');
            }
        echo '</div>';
    echo '</div>'; */
    }
    else
    {
    echo '<section id="secondary" class="widget-area" role="complementary">';
        dynamic_sidebar( 'main-sidebar' );
    echo '</section>';
    }
    ?>
</div>