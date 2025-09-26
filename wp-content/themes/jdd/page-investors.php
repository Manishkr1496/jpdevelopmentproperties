<?php
    use \MediaTown\Frameworks\FrontendEditor\Anonpage;
    use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
    get_header();
    
    AnonPage::initialize('InvestorPage', 'InvestorPage');
    $pageInstance = AnonPage::get('InvestorPage');
?>

<div class="body">
    <?php 
    AnonEditable::initialize("InvestorTopSlider", $pageInstance, function($editor){
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager(
            "SliderImageList",
            array(
                \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE
            ), 
            array(
                \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE => 'Image:'
            )
        ))->setCaption("Slider Images List");
    })->renderEditable(function($editor){ ?>
    <section id="investor-slider-section">
        <?php 
            $sliderImageList = $editor->getControlByName('SliderImageList')->getControls();
            if(count($sliderImageList) > 0): 
        ?>
        <div id="investor-carousel" class="carousel slide" data-ride="carousel">
            <!-- Indicators -->
            <ol class="carousel-indicators">
                <?php foreach($sliderImageList as $index => $entry): ?>
                <li data-target="#investor-carousel" data-slide-to="<?php echo $index; ?>" <?php if($index == '0'):?>class="active"<?php endif; ?>></li>
                <?php endforeach; ?>
            </ol>
            
            <div class="carousel-inner" role="listbox">
                <?php foreach($sliderImageList as $index => $entry): ?>
                <div class="item <?php if($index == '0'): ?>active<?php endif; ?>">
                    <div class="investor-slide-item-box setBackground" style="background-image: url(<?php echo $entry->getControlByName('Image')->getFullImage() ?>);">
                                                
                    </div>
                </div>
                <?php endforeach; ?>
                <!--
                <div class="item">
                    <div class="investor-slide-item-box setBackground" style="background-image: url(assets/images/investors/investor-slider-item.jpg);">
                                                
                    </div>
                </div>
                <div class="item">
                    <div class="investor-slide-item-box setBackground" style="background-image: url(assets/images/investors/investor-slider-item.jpg);">
                                                
                    </div>
                </div>
                -->
            </div>
        </div>
        <?php endif; ?>
    </section> 
    <?php }); ?>
    <!-- End of <section id="investor-slider-section"> -->
    
    <section id="investor-relation-section">
        <div class="container">
            <?php
                AnonEditable::initialize("InvestorRelation", $pageInstance, function($editor){
                    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Heading"))
                        ->setOriginalValue(
                            'Investor Relations' 
                        );
                        
                    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Content"))
                        ->setOriginalValue(
                            'JD actively seeks partnership with investors and developers in the pursuit of our long-term vision. Our goal is to work with people who share our approach and support our vision. We have a track record for working well with our partners, and for providing them with the results aimed for at the outset of the projects they take on with us.
                            <br /><br />
                            We offer the strength of our vision, experience and capabilities. We make good use of the technical and financial strength that our partners bring us. It\'s how we ensure all our relationships work to our mutual benefit.' 
                        );
                                     
                    $editor->enableInlineEditor()->refreshPageOnEdit(true);
                })->renderEditable(function($editor){
            ?>
            <div>
                <div class="sectionHeading text-center">
                    <h1 class="fontWeightRobotoLight color212121">
                        <?php echo $editor->getControlByName('Heading')->getValue(); ?>
                    </h1>
                </div>
                <br /><br />
                <div style="max-width: 970px; margin: 0 auto;" class="fontWeightRobotoLight color333 fsize16 text-center">
                    <?php echo $editor->getControlByName('Content')->getValue(); ?>
                </div>
            </div>
            <?php }); ?>
            <br /><br />
            <div style="max-width: 970px; margin: 0 auto;">
                <?php 
                    AnonEditable::initialize("InvestorTabs", $pageInstance, function($editor){
                        //Adding controls
                        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("TabCaptionFirst"))->setCaption("Tab Caption First:")
                            ->setValue('FAQ');
                        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("TabCaptionSecond"))->setCaption("Tab Caption Second:")
                            ->setValue('Investor Contacts');
                        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("TabCaptionThird"))->setCaption("Tab Caption Third:")
                            ->setValue(' Stay Connected');
                        
                    })->renderEditable(function($editor){
                ?>
                <div>
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active">
                            <a href="#faq" aria-controls="faq" role="tab" data-toggle="tab" class="fontWeightRobotoLight">
                                 <span class="tab-item-box">
                                    <img src="assets/images/investors/icon-faq.png" alt="" style="margin: 0 auto;" class="img-responsive" />
                                    <?php echo $editor->getControlByName('TabCaptionFirst')->getValue(); ?>
                                </span>
                            </a>
                        </li>
                        <li role="presentation">
                            <a href="#contacts" aria-controls="contacts" role="tab" data-toggle="tab" class="fontWeightRobotoLight">
                                <span class="tab-item-box">
                                    <img src="assets/images/investors/icon-investor-contact.png" alt="" style="margin: 0 auto;" class="img-responsive" />
                                    <?php echo $editor->getControlByName('TabCaptionSecond')->getValue(); ?>
                                </span>
                            </a>
                        </li>
                        <li role="presentation">
                            <a href="#stay-connected" aria-controls="messages" role="tab" data-toggle="tab" class="fontWeightRobotoLight">
                                <span class="tab-item-box">
                                    <img src="assets/images/investors/icon-share.png" alt="" style="margin: 0 auto;" class="img-responsive" />
                                    <?php echo $editor->getControlByName('TabCaptionThird')->getValue(); ?>
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
                <?php }); ?>
                <br /><br />
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active" id="faq">
                        <ul class="faq-list-box">
                            <li>
                                <div class="question-box fsize16 colorB28601 fontWeightRobotoNormal">
                                    I forgot my password. How do I reset it?
                                </div>
                                <div class="answer-box fontWeightRobotoLight fsize16">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris tempus ac orci sit amet blandit. Nam felis justo, sagittis id cursus nec,
                                </div>
                            </li>
                            <li>
                                <div class="question-box fsize16 colorB28601 fontWeightRobotoNormal">
                                    I forgot my password. How do I reset it?
                                </div>
                                <div class="answer-box fontWeightRobotoLight fsize16">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris tempus ac orci sit amet blandit. Nam felis justo, sagittis id cursus nec,
                                </div>
                            </li>
                            <li>
                                <div class="question-box fsize16 colorB28601 fontWeightRobotoNormal">
                                    I forgot my password. How do I reset it?
                                </div>
                                <div class="answer-box fontWeightRobotoLight fsize16">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris tempus ac orci sit amet blandit. Nam felis justo, sagittis id cursus nec,
                                </div>
                            </li>
                            <li>
                                <div class="question-box fsize16 colorB28601 fontWeightRobotoNormal">
                                    I forgot my password. How do I reset it?
                                </div>
                                <div class="answer-box fontWeightRobotoLight fsize16">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris tempus ac orci sit amet blandit. Nam felis justo, sagittis id cursus nec,
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="contacts">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="sectionHeading">
                                    <h3 class="fontWeightRobotoLight color333">
                                        If you would like to
                                    </h3>
                                    <h2 class="fontWeightRobotoNormal color333"> 
                                        invest in JD Developments Inc.
                                    </h2>
                                </div>
                                <br />
                                <address class="fsize16 color333 fontWeightRobotoLight">
                                    Contact Person's Name here at <br />
                                    +1 (905) 959 - 5173  <br />
                                    dmarios@jddevelopments.com <br />
                                </address>
                            </div>
                            <div class="col-sm-6">
                                <div class="email-us-link-box">
                                    <a href="#" class="btn email-us-link-btn fontWeightRobotoLight">Email Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="stay-connected">
                        <ul class="stay-connected-list-box">
                            <li>
                                <a href="#">
                                    <i class="fa fa-facebook"></i>
                                </a>
                            </li><li>
                                <a href="#">
                                    <i class="fa fa-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-linkedin"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <br /><br />
                <div style="max-width: 368px; margin: 0 auto;">
                    <?php 
                        AnonEditable::initialize("InvestorKit", $pageInstance, function($editor){
                            //Adding controls
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("ButtonCaption"))->setCaption("Button Caption:")
                                ->setValue('Download Our Investor Kit');
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("ButtonLinkUrl"))->setCaption('Button Link: <span class="label label-default"><small>Must start with http:// | https://</small></span>');
                            
                        })->renderEditable(function($editor){
                    ?>
                    <a href="<?php echo $editor->getControlByName('ButtonLinkUrl')->getValue(); ?>" class="btn download-our-investor-kit-btn fontWeightRobotoLight">
                        <img src="assets/images/investors/icon-pdf.png" alt="" /> 
                        <?php echo $editor->getControlByName('ButtonCaption')->getValue(); ?>
                    </a>
                    <?php }); ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section id="investor-relation-section"> -->
    
    <?php 
        AnonEditable::initialize("OurProjects", $pageInstance, function($editor){
            
        })->renderEditable(function($editor){
    ?>
    <section id="our-current-project">
        <div class="container">
            <div class="sectionHeading text-center">
                <h1 class="fontWeightRobotoLight color212121">
                    Our Current Projects
                </h1>
            </div>
            <br /><br />
            <ul class="our-project-list-box">
                <li>
                    <div class="our-project-item-box setBackground" style="background-image: url(assets/images/investors/our-project-item1.jpg);">
                        <a href="#" class="overlay-box" style="background-color: rgba(51,51,51,0.70);">
                            <img src="assets/images/investors/our-project-item-logo1.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                        </a>
                    </div>
                </li>
                <li>
                    <div class="our-project-item-box setBackground" style="background-image: url(assets/images/investors/our-project-item2.jpg);">
                        <a href="#" class="overlay-box" style="background-color: rgba(255,255,255,0.70);">
                            <img src="assets/images/investors/our-project-item-logo2.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                        </a>
                    </div>
                </li>
                <li>
                    <div class="our-project-item-box setBackground" style="background-image: url(assets/images/investors/our-project-item3.jpg);">
                        <a href="#" class="overlay-box" style="background-color: rgba(51,51,51,0.70);">
                            <img src="assets/images/investors/our-project-item-logo1.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                        </a>
                    </div>
                </li>
                <li>
                    <div class="our-project-item-box setBackground" style="background-image: url(assets/images/investors/our-project-item4.jpg);">
                        <a href="#" class="overlay-box" style="background-color: rgba(255,255,255,0.70);">
                            <img src="assets/images/investors/our-project-item-logo2.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                        </a>
                    </div>
                </li>
                <li>
                    <div class="our-project-item-box setBackground" style="background-image: url(assets/images/investors/our-project-item5.jpg);">
                        <a href="#" class="overlay-box" style="background-color: rgba(51,51,51,0.70);">
                            <img src="assets/images/investors/our-project-item-logo3.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                        </a>
                    </div>
                </li>
                <li>
                    <div class="our-project-item-box setBackground" style="background-image: url(assets/images/investors/our-project-item6.jpg);">
                        <a href="#" class="overlay-box" style="background-color: rgba(255,255,255,0.70);">
                            <img src="assets/images/investors/our-project-item-logo4.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </section>
    <?php }); ?>
    <!-- End of <section id="our-current-project"> -->
    
    <?php 
        AnonPage::initialize('HomePage', 'HomePage');
        $homePageInstance = AnonPage::get('HomePage');
        $homePageInstance ->getEditableByName("HomeTestimonial")->renderEditable(function($editor){
        $entries = $editor->getControlByName("TestimonialList")->getControls();
        if(count($entries) > 0):
    ?>
    <section id="testimonail-section">
        <div class="container">
            <div class="sectionHeading text-center">
                <h1 class="fontWeightRobotoLight color212121">
                    Testimonials
                </h1>
            </div>
            <br /><br />
            <div class="testimonial-slider-wrapper">
                <a class="slider-control left" href="javascript:void(0);" onclick="$('#testimonial-list-box').mtmSlider('prev')">
                    <i class="fa fa-chevron-left"></i>
                </a>
                <a class="slider-control right" href="javascript:void(0);" onclick="$('#testimonial-list-box').mtmSlider('next')">
                    <i class="fa fa-chevron-right"></i>
                </a>
                <div id="testimonial-slider-scrollpane">
                    <ul id="testimonial-list-box" data-slide-width="400" style="padding-left: 0; margin-left: 0;">
                        <?php foreach($entries as $index => $entry): ?>
                        <li>
                            <div class="testimonial-item-box">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img alt="" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive" style="width: 100px; height: 100px; background-image: url(<?php echo $entry->getControlByName('Image')->getFullImage() ?>); border-radius: 50%; margin: 0 auto;" />
                                        <div class="visible-xs"><br /></div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="desc fontWeightOpenSansNormal fontItalics fsize13 color717171">
                                            <?php echo $entry->getControlByName('Content')->getValue() ?>
                                        </div>
                                        <div class="testimonial-by fsize16 color212121 fontWeightLatoBold">
                                            <?php echo $entry->getControlByName('Header')->getValue() ?>  
                                        </div>
                                    </div>
                                </div>       
                            </div>
                        </li>
                        <?php endforeach; ?>
                        <!--
                        <li>
                            <div class="testimonial-item-box">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img alt="" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive" style="width: 100px; height: 100px; background-image: url(assets/images/common/testimonial-by-img2.png); border-radius: 50%; margin: 0 auto;" />
                                        <div class="visible-xs"><br /></div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="desc fontWeightOpenSansNormal fontItalics fsize13 color717171">
                                            "In quo suas pericula, pri graece comprehensam id, mei enim erant splendide te. Has id bonorum laoreet reprehendunt, et mei accumsan apeirian insolens. In ius verear suscipit pertinacia."
                                        </div>
                                        <div class="testimonial-by fsize16 color212121 fontWeightLatoBold">
                                            aria stormfield, ceo  
                                        </div>
                                    </div>
                                </div>  
                            </div>
                        </li>
                        <li>
                            <div class="testimonial-item-box">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img alt="" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="img-responsive" style="width: 100px; height: 100px; background-image: url(assets/images/common/testimonial-by-img3.png); border-radius: 50%; margin: 0 auto;" />
                                        <div class="visible-xs"><br /></div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="desc fontWeightOpenSansNormal fontItalics fsize13 color717171">
                                            "In quo suas pericula, pri graece comprehensam id, mei enim erant splendide te. Has id bonorum laoreet reprehendunt, et mei accumsan apeirian insolens. In ius verear suscipit pertinacia."
                                        </div>
                                        <div class="testimonial-by fsize16 color212121 fontWeightLatoBold">
                                            bran mountain, ceo 
                                        </div>
                                    </div>
                                </div>   
                            </div>
                        </li>
                        -->
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php }); ?>
    <!-- End of <section id="testimonail-section"> -->
    
</div>

<?php add_action('wp_footer', function(){ ?>
<script>
    $(document).ready(function() {  
        $("#investor-carousel").swiperight(function(){  
            $("#investor-carousel").carousel('prev');  
        });  
        $("#investor-carousel").swipeleft(function(){  
                $("#investor-carousel").carousel('next');  
        });  
    });
    
    $(document).ready(function(){
        $('#testimonial-list-box').mtmSlider('init');
        
        $("#testimonial-list-box").swiperight(function(){  
            $("#testimonial-list-box").mtmSlider('prev');  
        });  
        $("#testimonial-list-box").swipeleft(function(){  
                $("#testimonial-list-box").mtmSlider('next');  
        });  
    }); 
</script>
<?php }); ?>

<?php get_footer(); ?>