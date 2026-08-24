<?php   get_header(); ?>
<?php if( have_posts() ): the_post(); ?>
    <div class="content not-main">
        <div class="container">
            <div class="breadcrumbs">
                <?php if(function_exists('bcn_display'))
                {
                    bcn_display();
                }?>
            </div>
            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="margin:10px;">
                    <div class="row">
                        <div class="cat-items clear">
                            <div class="cat-descr zalup">
                                <h1 style="text-align: center;"><?php the_title();?></h2>
                                <div class="get-dr-dwn2">
                                    <a href="javascript:void(0);" class="btn btn-1" style="border-radius: 0;" id="cur_glos">
    <?php if(isset($_GET['cur_glos'])){
        $cur_glos=strip_tags($_GET['cur_glos']);
        if($cur_glos=='p'){echo'Phillips Glossary';}
        elseif($cur_glos=='m'){echo'MegaLED Glossary';}
        else{echo'All terms';}
    }else{echo'All terms';}?></a></p>
                                    <div class="dr-dwn2" style="display: none;">
                                        <div>
                                            <a href="<?php echo get_permalink().'?cur_glos='?>">All terms</a>
                                            <a href="<?php echo get_permalink().'?cur_glos=p#lumiledslogo'?>">Phillips Glossary</a>
                                            <a href="<?php echo get_permalink().'?cur_glos=m#megaledlogo'?>">MegaLED Glossary</a>
                                        </div>
                                        </p>
                                    </div>
                                </div>
                                <?php the_content();?>
                            </div>

                        </div><!-- END .cat-items -->
                    </div><!-- END of right part of content > .row -->
                </div><!-- END of right part of content -->

              </div>

        </div>
    </div><!-- END of .content -->
<?php endif; ?>
<?php get_footer(); ?>
