<?php
    use \MediaTown\Frameworks\FrontendEditor\Anonpage;
    use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
    get_header();
    the_post();
    $pageName = 'ProjectPage_'.get_the_ID();
    AnonPage::initialize($pageName, $pageName);
    $pageInstance = AnonPage::get($pageName);
?>

<div class="body">
    <?php AnonEditable::initialize("OurProjectInnerHeroSection", $pageInstance, function($editor){
        //Adding controls
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("BackgroundImage"))->setCaption("Background Image:");
        
    })->renderEditable(function($editor){ 
        $backgroundImage = $editor->getControlByName("BackgroundImage")->getFullImage();    
    ?>
    <section id="our-project-inner-hero-section">
        <div class="our-project-inner-hero-section-back setBackground" style="background-image: url(<?php echo (empty($backgroundImage) ? 'assets/images/our-projects/our-project-inner-hero-section-back.jpg' : $backgroundImage) ?>);">
            <div class="our-project-inner-hero-section-overlay">
                <div class="container">
                    <div class="our-project-inner-hero-content-wapper">
                        <div class="our-project-inner-hero-content-box">
                            <div style="max-width: 560px; margin: 0 auto;">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <?php 
                                            $projectLogoId = get_post_meta(get_the_ID(), 'project_logo', true);
                                            $image = wp_get_attachment_image_src($projectLogoId, 'full');
                                        ?>
                                        <img src="<?php echo $image[0]; ?>" class="img-responsive" style="margin: 0 auto;" />  
                                    </div>
                                    <div class="col-sm-9 text-center-xs">
                                        <div class="sectionHeading">
                                            <h1 class="fontWeightRobotoNormal color212121">
                                                <?php the_title(); ?><br />
                                                <span class="fontWeightRobotoLight">
                                                    <?php echo get_post_meta(get_the_ID(), 'project_sub_line', true) ?>
                                                </span>
                                            </h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>        
            </div>
        </div>
    </section>
    <?php }); ?>
    <!-- End of <section id="our-project-inner-hero-section"> -->
    
    <section id="project-details-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-7">
                    <div class="project-details fontWeightRobotoLight fsize16">
                        <?php the_content(); ?>
                    </div>
                    <!--
                    <div class="project-details-video-box">
                        <a href="assets/images/our-projects/our-project-inner-video-img.png" data-lightbox-video="Video">
                            <img src="assets/images/our-projects/our-project-inner-video-img.png" alt="" class="img-responsive" />
                        </a>
                    </div>
                    <div class="project-details fontWeightRobotoLight fsize16">
                        Safe, secure, connected and comfortable - JD built, owns and manages Bridgeport House, an 18-story student apartment tower near the campuses of Wilfrid Laurier University, the University of Waterloo and Conestoga College. The tower accommodates residents in shared suites with private, single resident bedrooms and individual, en suite washroom facilities.  Bridgeport House is wheel chair accessible.
                        <br /><br />
                        Located at 328 Regina Street North in Waterloo, Ontario, Bridgeport House offers free fiber optic Internet connectivity with unlimited broadband access, a furnished living room with TV, and a fully equipped kitchen with modern, energy-saving appliances, including refrigerator, extra freezer, microwave, toaster oven, stovetop and dishwasher.
                        Bridgeport House also features a modern fitness center with elliptical machines, treadmill, universal training machines and bikes.
                        <br /><br />
                        The common areas in both Bridgeport and Preston Houses include open, security-controlled laundry facilities in the main lobby, a furnished common room lounge, with TV and fireplace, an inviting common study area with WiFi Internet access, a pool table, concierge desk, vending machine, available parking and interior bicycle security and exterior bike racks.
                    </div>
                    -->
                    <div class="visible-xs"><br /><br /></div>
                </div>
                <div class="col-sm-5">
                    <div class="project-details-map-box">
                    <?php 
                        AnonEditable::initialize("OurProjectMap", $pageInstance, function($editor){
                            //Adding controls
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Map"))->setCaption("Map:");
                            
                        })->renderEditable(function($editor){ 
                            $mapImage = $editor->getControlByName("Map")->getFullImage();    
                    ?>
                        <img src="<?php echo (empty($mapImage) ? 'assets/images/our-projects/our-project-inner-map.png': $mapImage) ?>" alt="" class="img-responsive" />
                    <?php }); ?>
                    </div>
                    <br />
                    <?php 
                        AnonEditable::initialize("OurProjectGallery", $pageInstance, function($editor){
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager(
                                "GalleryImagesList",
                                array(
                                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE,
                                ), 
                                array(
                                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE => 'Gallery Image:',
                                )
                            ))->setCaption("Gallery Images List");
                        })->renderEditable(function($editor){ 
                    ?>
                    <div>
                        <?php 
                            $galleryImageList = $editor->getControlByName('GalleryImagesList')->getControls();
                            if(count($galleryImageList) > 0): 
                        ?>
                        <ul class="project-gallery-list-box">
                            <?php foreach($galleryImageList as $indx => $entry): ?>
                            <li>
                                <div class="project-gallery-item-box">
                                    <a href="<?php echo $entry->getControlByName('Image')->getFullImage() ?>" data-lightbox-gallery="Images">
                                        <img src="<?php echo $entry->getControlByName('Image')->getFullImage() ?>" alt="" class="img-responsive" style="margin: 0 auto;" />            
                                    </a>
                                </div>
                            </li>
                            <?php endforeach; ?>
                            <!--
                            <li>
                                <div class="project-gallery-item-box">
                                    <a href="assets/images/our-projects/our-project-inner-gallery-item2.jpg" data-lightbox-gallery="Images">
                                        <img src="assets/images/our-projects/our-project-inner-gallery-item2.jpg" alt="" class="img-responsive" style="margin: 0 auto;" />            
                                    </a>
                                </div>
                            </li>
                            <li>
                                <div class="project-gallery-item-box">
                                    <a href="assets/images/our-projects/our-project-inner-gallery-item3.jpg" data-lightbox-gallery="Images">
                                        <img src="assets/images/our-projects/our-project-inner-gallery-item3.jpg" alt="" class="img-responsive" style="margin: 0 auto;" />            
                                    </a>
                                </div>
                            </li>
                            <li>
                                <div class="project-gallery-item-box">
                                    <a href="assets/images/our-projects/our-project-inner-gallery-item4.jpg" data-lightbox-gallery="Images">
                                        <img src="assets/images/our-projects/our-project-inner-gallery-item4.jpg" alt="" class="img-responsive" style="margin: 0 auto;" />            
                                    </a>
                                </div>
                            </li>
                            -->
                        </ul>
                        <?php endif; ?>
                    </div>
                    <?php }); ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section id="project-details-section"> -->
    <?php 
        AnonEditable::initialize("ProjectHistoryTimeLine", $pageInstance, function($editor){
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager(
                "ProjectHistoryTimeLine",
                array(
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_HEADER,
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE,
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_CONTENT,
                    
                ), 
                array(
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_HEADER => 'Timeline Caption:',
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE => 'Image:',
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_CONTENT => 'Description:',
                    
                )
            ))->setCaption("Project History List");
        })->renderEditable(function($editor){ 
    ?>
    <section id="our-project-history-section">
        <div class="container">
            <div class="sectionHeading text-center">
                <h1 class="fontWeightRobotoLight color212121">
                    Project History
                </h1>
            </div>
            <br /><br />
            <?php 
                $projectHistoryList = $editor->getControlByName('ProjectHistoryTimeLine')->getControls();
                if(count($projectHistoryList)):
            ?>
            <div id="project-history-carousel" class="carousel slide" data-ride="carousel">
                <div style="max-width: 930px; margin: 0 auto;">
                    <div class="project-history-slider-control-wrapper">
                        <a class="slider-control left" href="javascript:void(0);" onclick="$('#project-history-slider-control-list-box').mtmSlider('prev')">
                            <i class="fa fa-chevron-left"></i>
                        </a>
                        <a class="slider-control right" href="javascript:void(0);" onclick="$('#project-history-slider-control-list-box').mtmSlider('next')">
                            <i class="fa fa-chevron-right"></i>
                        </a>
                        <div id="project-history-slider-control-scrollpane">
                            <div class="progress" style="width: 1500px;">
                                <div class="progress-bar-box"></div>
                            </div>
                            <ul id="project-history-slider-control-list-box" data-slide-width="250" style="padding-left: 0; margin-left: 0;">
                                <?php foreach($projectHistoryList as $index => $entry): ?>
                                <li data-target="#project-history-carousel" data-slide-to="<?php echo $index; ?>" class="<?php if($index == '0'):?>active<?php endif; ?>">
                                    <span class="title fontWeightRobotoNormal color1F1F1F">
                                        <?php echo $entry->getControlByName('Header')->getValue(); ?>
                                    </span>
                                    <span class="circle-box"></span>    
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="carousel-inner" role="listbox">
                    <?php foreach($projectHistoryList as $index => $entry): ?>
                    <div class="item <?php if($index == '0'):?>active<?php endif; ?>">
                        <div class="project-history-desc-box">
                            <div class="row">
                                <div class="col-sm-4">
                                    <img src="<?php echo $entry->getControlByName('Image')->getFullImage(); ?>" alt="" class="img-responsive project-history-image" /> 
                                </div>
                                <div class="col-sm-8">
                                    <div class="sectionHeading">
                                        <h1 class="fontWeightRobotoNormal color1F1F1F">
                                            <?php echo $entry->getControlByName('Header')->getValue(); ?>
                                        </h1>
                                    </div>
                                    <div class="desc fontWeightRobotoLight color1F1F1F">
                                        <?php echo $entry->getControlByName('Content')->getValue(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <!-- Controls -->
                <a class="left carousel-control" href="#project-history-carousel" role="button" data-slide="prev">
                    <i class="fa fa-angle-left"></i>
                </a>
                <a class="right carousel-control" href="#project-history-carousel" role="button" data-slide="next">
                    <i class="fa fa-angle-right"></i>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php }); ?>
    <!-- End of <section id="our-project-history-section"> -->
    
    <?php require_once 'includes/subscriber.php'; ?>
    <!-- End of <section id="subscriber-form-section"> -->
    
    <?php 
        AnonEditable::initialize("ProjectReviews", $pageInstance, function($editor){
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager(
                "ProjectReview",
                array(
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE,
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_CONTENT,
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_HEADER
                ), 
                array(
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE => 'Photo:',
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_CONTENT => 'Review Content:',
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_HEADER => 'Review By:'
                )
            ))->setCaption("Project Reviews List");
        })->renderEditable(function($editor){ 
    ?>
    <section id="reviews-section">
        <div class="container">
            <div class="sectionHeading text-center">
                <h1 class="fontWeightRobotoLight color212121">
                    The Reviews Are In!
                </h1>
            </div>
            <br /><br />
            <?php
                $entries = $editor->getControlByName("ProjectReview")->getControls();
                if(count($entries) > 0):
            ?>
            <div id="reviews-carousel" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner" role="listbox">
                    <?php foreach($entries as $index => $entry): ?>
                    <div class="item <?php if($index == '0'):?>active<?php endif; ?>">
                        <div class="reviews-item-box">
                            <div class="row">
                                <div class="col-sm-3">
                                    <img alt="" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" style="width: 100px; height: 100px; background-image: url(<?php echo $entry->getControlByName('Image')->getFullImage() ?>); border-radius: 50%; margin: 0 auto;" />
                                    <div class="visible-xs"><br /></div>
                                </div>
                                <div class="col-sm-9">
                                    <div class="desc fontWeightLatoNormal fontItalics">
                                        <?php echo $entry->getControlByName('Content')->getValue() ?>
                                    </div>
                                    <div class="review-by fontWeightLatoBold color212121">
                                        <?php echo $entry->getControlByName('Header')->getValue() ?>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div>  
                    <?php endforeach; ?>
                    <!--
                    <div class="item">
                        <div class="reviews-item-box">
                            <div class="row">
                                <div class="col-sm-3">
                                    <img src="assets/images/common/testimonial-by-img1.png" alt="" class="img-responsive img-circle review-by-image" style="margin: 0 auto;" />
                                    <div class="visible-xs"><br /></div>
                                </div>
                                <div class="col-sm-9">
                                    <div class="desc fontWeightLatoNormal fontItalics">
                                        "In quo suas pericula, pri graece comprehensam id, mei enim erant splendide te. Has id bonorum laoreet reprehendunt, et mei accumsan apeirian insolens. In ius verear suscipit pertinacia."
                                    </div>
                                    <div class="review-by fontWeightLatoBold color212121">
                                        bran mountain, ceo 
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div>    
                    -->
                    <!-- Controls -->
                    <a class="left carousel-control" href="#reviews-carousel" role="button" data-slide="prev">
                        <i class="fa fa-chevron-left"></i>     
                    </a>
                    <a class="right carousel-control" href="#reviews-carousel" role="button" data-slide="next">
                        <i class="fa fa-chevron-right"></i>
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php }); ?>
    <!-- End of <section id="reviews-section"> -->
    
    <section id="other-project-list-section">
        <div>
            <div class="other-project-slider-wrapper">
                <a class="slider-control left" href="javascript:void(0);" onclick="$('#other-project-list-box').mtmSlider('prev')">
                    <i class="fa fa-chevron-left"></i>
                </a>
                <a class="slider-control right" href="javascript:void(0);" onclick="$('#other-project-list-box').mtmSlider('next')">
                    <i class="fa fa-chevron-right"></i>
                </a>
                <div id="other-project-scrollpane">
                    <ul id="other-project-list-box" data-slide-width="449" style="padding-left: 0; margin-left: 0;">
                        <li>
                            <div class="other-project-item-box setBackground" style="background-image: url(assets/images/home/our-project-control-img1.jpg);">
                                <div class="overlay-box" style="background-color: rgba(51,51,51,0.70);">
                                    <a href="#"><img src="assets/images/home/our-project-control-logo1.png" alt="" class="img-responsive" style="margin: 0 auto;" /></a>
                                </div>       
                            </div>
                        </li>
                        <li>
                            <div class="other-project-item-box setBackground" style="background-image: url(assets/images/home/our-project-control-img2.jpg);">
                                <div class="overlay-box" style="background-color: rgba(237,237,237,0.70);">
                                    <a href="#"><img src="assets/images/home/our-project-control-logo2.png" alt="" class="img-responsive" style="margin: 0 auto;" /></a>
                                </div>   
                            </div>
                        </li>
                        <li>
                            <div class="other-project-item-box setBackground" style="background-image: url(assets/images/home/our-project-control-img3.jpg);">
                                <div class="overlay-box" style="background-color: rgba(51,51,51,0.70);">
                                    <a href="#"><img src="assets/images/home/our-project-control-logo3.png" alt="" class="img-responsive" style="margin: 0 auto;" /></a>
                                </div>   
                            </div>
                        </li>
                        <li>
                            <div class="other-project-item-box setBackground" style="background-image: url(assets/images/home/our-project-control-img4.jpg);">
                                <div class="overlay-box" style="background-color: rgba(237,237,237,0.70);">
                                    <a href="#"><img src="assets/images/home/our-project-control-logo4.png" alt="" class="img-responsive" style="margin: 0 auto;" /></a>
                                </div>   
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section id="other-project-list-section"> -->
    
</div>
<?php add_action('wp_footer', function(){ ?>
    <script src="assets/js/project-history-slider.js"></script>
    <script>
        $(document).ready(function(){
            $('#other-project-list-box').mtmSlider('init');
        });
        
        $(document).ready(function() {  
            $("#other-project-list-box").swiperight(function(){  
                $("#other-project-list-box").mtmSlider('prev');  
            });  
            $("#other-project-list-box").swipeleft(function(){  
                $("#other-project-list-box").mtmSlider('next');  
            });  
        });
        
        $(document).ready(function() {  
            $("#reviews-carousel").swiperight(function(){  
                $("#reviews-carousel").carousel('prev');  
            });  
            $("#reviews-carousel").swipeleft(function(){  
                $("#reviews-carousel").carousel('next');  
            });  
        });
        
         $('#project-history-carousel').carousel({
            pause: true,
            interval: false
        });
        
        $(document).ready(function(){
            //Gallery JS
            $('a[data-lightbox-gallery=Images]').nivoLightbox({
                effect: 'fadeScale'
            });
            //Video JS
            /*$('a[data-lightbox-video=Video]').nivoLightbox({
                effect: 'fadeScale'
            });
            */
        });
        $('#other-project-list-box').mtmSlider('init');
        
        $(document).ready(function(){
            $('#project-history-slider-control-list-box').mtmSlider('init');
        });
        
        //Getting total number of slide control 
        $(document).ready(function(){
            max = null;
            $('#project-history-slider-control-list-box li').each(function() {
                var slideIndex = $(this).attr('data-slide-to');
                if ((max === null) || (slideIndex > max)){ 
                    max = slideIndex; 
                }
            });
            eachSlideControlPercent = parseFloat(100 / (parseInt(max) + 1));
            $('.project-history-slider-control-wrapper .progress .progress-bar-box').css('width',eachSlideControlPercent+'%');
        });
        
        $('#project-history-slider-control-list-box li').click(function(){
            var dataSlideTo = $(this).attr('data-slide-to');
            var currentControlSlideNo = parseInt(dataSlideTo) + 1;
            var currentSlideProgressPercent = eachSlideControlPercent * currentControlSlideNo;
            $('.project-history-slider-control-wrapper .progress .progress-bar-box').css('width',currentSlideProgressPercent+'%');
            $('#project-history-slider-control-list-box li').each(function() {
                $('#project-history-slider-control-list-box li').removeClass('active');
            });
            $(this).addClass('active');
        });
        
    </script>
<?php }); ?>
<?php get_footer(); ?>