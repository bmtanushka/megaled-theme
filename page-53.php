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

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="row">
                        <div class="cat-items clear contact-page">
                            <div class="cat-descr">
                                <!-- <h2 style="text-align: center;">Contact Us / Company Details:</h2> -->


                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">
                                   <div class="left-side">
                                        <h1 style="text-align: center;">ENQUIRY FORM</h2>

                                    <?php
                                    $temp=do_shortcode('[gravityform id="3" title="false" description="false"]');
                                    //$temp=str_replace('Your Name','Name',$temp);
                                    //$temp=str_replace('Your URL','Contact Number',$temp);
                                    //$temp=str_replace('Post Title','Company',$temp);
                                    //$temp=str_replace('Post Tags','Email',$temp);
                                    //$temp=str_replace('Post Content','Requirement',$temp);
                                    //$temp=str_replace('Submit Post','Send enquiry',$temp);
	/*
                                    $temp=str_replace('<div id="usp-submit">','
                                    <fieldset class="usp-content">
                                    <label for="user-submitted-content">Address</label>
                                    <textarea name="user-submitted-content_adr" rows="5" data-required="true" placeholder="Address" class="usp-textarea"></textarea>
                                    </fieldset>
                                    <div id="usp-submit">',$temp); */
                                    echo $temp;
                                    ?>
                                    <div class="declaration">
                                        <p>MegaLED Ltd do not share data with any 3rd parties.</p>
<p>All data entered on this form is encrypted via SSL, SSL by <a href="https://letsencrypt.org/" target="_blank();">Let's Encrypt</a>.</p>
                                    </div>

                                   </div>

                                </div>


                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 " style="padding-left: 19px;">
                                    <div class="right-sidex">
                                        <div class="con-px">
                                        <?php the_content();?>
										<p style="text-align: left;"><a class="btn btn-primary" style="margin-top: 20px;" href="https://www.google.com/maps/dir/?api=1&amp;destination=MegaLED+Ltd%2C+Unit+05%2C+236-242+Alma+Road%2C+Enfield%2C+EN3+7BB">GET DIRECTIONS</a></p>
										<a href="https://www.google.com/maps/dir/?api=1&amp;destination=MegaLED+Ltd%2C+Unit+05%2C+236-242+Alma+Road%2C+Enfield%2C+EN3+7BB" target="_new"><img  style="margin-top:20px;width: 100%;" class="alignnone size-large wp-image-6629" src="https://megaled.com/wp-content/uploads/2026/08/Image-15-08-2026-at-13.25-1024x730.jpeg" alt="" width="1024" height="730" /></a>
                                    </div>
                                    </div>
                                </div>
                               




                            </div>

                        </div><!-- END .cat-items -->
                    </div><!-- END of right part of content > .row -->
                </div><!-- END of right part of content -->

              </div>

        </div>
    </div><!-- END of .content -->
<?php endif; ?>
<?php get_footer(); ?>