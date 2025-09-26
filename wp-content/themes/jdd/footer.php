<?php
    use \MediaTown\Frameworks\FrontendEditor\AnonPage;
    use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
    
    AnonPage::initialize('SitePage', 'SitePage');
    $pageInstance = AnonPage::get('SitePage');
    
     AnonEditable::initialize('BodyEndCode', $pageInstance, function($editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Code"))
            ->setCaption("Footer Code <small>( all codes inserted here is rendered just after &lt;/body&gt; )</small>");
        $editor->refreshPageOnEdit(true)->setEditButtonCaption("Footer Code");
    })->renderSilent();
    
    AnonEditable::initialize('FooterSocialLinks', $pageInstance, function($editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("facebook"))->setCaption('<i class="fa fa-facebook-square"></i> Facebook Link');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("twitter"))->setCaption('<i class="fa fa-twitter-square"></i> Twitter Link');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("dribbble"))->setCaption('<i class="fa fa-dribbble"></i> Dribbble Link');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("googleplus"))->setCaption('<i class="fa fa-google-plus-square"></i> Google Plus Link');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox("linkedin"))->setCaption('<i class="fa fa-linkedin-square"></i> LinkedIn Link');
        $editor->setEditorFooterCode('<i class="fa fa-info"></i> Empty social link will be hidden from site.');
        $editor->refreshPageOnEdit(true)->setEditButtonCaption("Footer Social Icons");
    })->renderSilent();
    
?>
    <footer id="footer-container">
        <div class="container">
            <div class="row">
                <div class="col-sm-4">
                    <a href="<?php echo home_url('/') ?>">
                        <img src="assets/images/common/footer-company-logo.png" alt="" />
                    </a>
                    <ul class="footer-social-container">
                        <?php
                            $socialLinks = $pageInstance->getEditableByName("FooterSocialLinks");
                            $facebook = $socialLinks->getControlByName("facebook")->getValue();
                            $twitter = $socialLinks->getControlByName("twitter")->getValue();
                            $dribbble = $socialLinks->getControlByName("dribbble")->getValue();
                            $googleplus = $socialLinks->getControlByName("googleplus")->getValue();
                            $linkedin = $socialLinks->getControlByName("linkedin")->getValue();
                            
                            if(!empty($facebook)): 
                        ?>
                        <li>
                            <a href="<?php echo $facebook ?>" target="_blank">
                                <i class="fa fa-facebook"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if(!empty($twitter)): ?>
                        <li>
                            <a href="<?php echo $twitter ?>" target="_blank">
                                <i class="fa fa-twitter"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if(!empty($dribbble)): ?>
                        <li>
                            <a href="<?php echo $dribbble ?>" target="_blank">
                                <i class="fa fa-dribbble"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if(!empty($googleplus)): ?>
                        <li>
                            <a href="<?php echo $googleplus ?>" target="_blank">
                                <i class="fa fa-google-plus"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if(!empty($linkedin)): ?>
                        <li>
                            <a href="<?php echo $linkedin ?>" target="_blank">
                                <i class="fa fa-linkedin"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    <br />
                    <div class="fontWeightRobotoLight fsize12 color888">
                        Marketing &amp; Design by <a href="#" style="color: #888;">MediaTown</a>
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="footer-right-box">
                        <ul class="footer-menu-box fontWeightRobotoNormal">
                            <li>
                                <a href="<?php echo home_url('/') ?>">
                                    Home
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/about/') ?>">
                                    About
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/our-projects/') ?>">
                                    Our Projects
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/news-and-updates/') ?>">
                                    News &amp; Updates
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/investors/') ?>">
                                    Investors
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/careers/') ?>">
                                    Careers
                                </a>
                            </li>
                        </ul>
                        <div class="fontWeightRobotoLight colorfff fsize12">
                            <a href="#" style="color: #fff;">JD Development</a> Group. All Rights Reserved.
                        </div>
                    </div>
                </div>  
            </div>
        </div>
    </footer>
    <!-- End of <footer id="footer-container"> -->
    
    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <script src="bower_components/jquery-ui/jquery-ui.min.js"></script>
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="bower_components/parallax.js/parallax.min.js"></script>
    <script src="bower_components/nivo-lightbox/nivo-lightbox.min.js"></script>    
    <script src="assets/js/jquery.mobile.custom.min.js"></script>
    <script src="assets/js/jquery.mobile.custom.js"></script>
    <script src="assets/js/mtmslider.js"></script>
    <script src="bower_components/waypoints/lib/jquery.waypoints.min.js"></script>
    <script src="bower_components/waypoints/lib/shortcuts/sticky.min.js"></script>
    
    <script src="assets/js/gsdk-checkbox.js"></script>
    
    <!-- GSDK Pro functions -->
    <script src="assets/js/get-shit-done.js"></script>
    
    <script type="text/javascript">
        $().ready(function(){
            $(window).on('scroll', gsdk.checkScrollForTransparentNavbar);
        });       
    </script>
    
    <?php wp_footer() ?>
    
    <?php echo $pageInstance->getEditableByName("BodyEndCode")->getControlByName("Code")->getValue(); ?>
</body>

</html>