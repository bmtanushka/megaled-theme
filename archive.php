<?php  
get_header();
?>
    <script type="text/javascript">
        jQuery(function($){
            $('#blog_container').masonry({
                itemSelector: '.blog_box'
            });
            $(window).resize(function () {
                $('#blog_container').masonry('reloadItems');
            });

            $(window).bind("load",function() {
                $('#blog_container').masonry('reloadItems');
            });

        });


    </script>
    <div id="top_container" class="content not-main">
        <div class="container">
            <div class="breadcrumbs">
                <?php if(function_exists('bcn_display'))
                {
                    bcn_display();
                }?>
            </div>
            <div id="blog_container" class="row">

                <?php  while(have_posts()): the_post(); ?>
                    <div class="col-xs-6 col-sm-4 blog_box">
                        <div class="p-img"><?php the_post_thumbnail('blog-thumb',array('class'=>'img-responsive')); ?></div>
                        <div class="top-sec">
                            <div class="cat-list"><?php
                                $cats = get_the_category();
                                if(!empty($cats)){
                                    $tot = count($cats);
                                    $loop = 0;
                                    foreach($cats as $category) {
                                        if ($category->cat_name != 'Uncategorized') {
                                            echo '<a href="' . get_category_link( $category->term_id ) . '" title="' . sprintf( __( "View all posts in %s" ), $category->name ) . '" ' . '>' . $category->name.'</a> ';
                                            $loop++;
                                            if($tot!=$loop || $loop < $tot){
                                                echo '/ ';
                                            }

                                        }
                                    }
                                }
                                ?></div>
                            <div class="post-date"><?php echo get_the_date('F j,Y'); ?></div>
                        </div>
                        <h3><a href="<?php the_permalink(); ?>"> <?php the_title(); ?></a></h3>
                        <div class="p-cont"><?php the_excerpt(); ?></div>
                    </div>
                <?php endwhile; ?>
                <div class="clear"></div>
                <?php twentytwelve_content_nav( 'nav-below' ); ?>
            </div>
        </div>
    </div>
<?php get_footer(); ?>
