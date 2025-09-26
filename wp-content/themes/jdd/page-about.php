<?php
    use \MediaTown\Frameworks\FrontendEditor\Anonpage;
    use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
    get_header();
    
    AnonPage::initialize('AboutusNew', 'AboutusNew');
    $pageInstance = AnonPage::get('AboutusNew');
?>

<div class="body">
    <?php AnonEditable::initialize("AboutHeroSection", $pageInstance, function($editor){
        //Adding controls
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("BackgroundImage"))->setCaption("Background Image:");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Heading"))->setCaption("Heading:")
            ->setValue('JD Development Group');
        $editor->getControlByName("Heading")->registerFilter(new \jdd\Editor\Filters\FontFilter());        
        
        $editor->setEditorFooterCode(\jdd\Editor\Filters\FontFilter::filterHelp());
    })->renderEditable(function($editor){ 
        $backgroundImage = $editor->getControlByName("BackgroundImage")->getFullImage();
    ?>
    <section id="about-hero-section">
        <div class="about-hero-section-back setBackground" style="background-image: url(<?php echo (empty($backgroundImage) ? 'assets/images/about/about-hero-section-back.jpg' : $backgroundImage) ?>);">
            <div class="about-hero-section-overlay">
                <div class="container">
                    <div class="about-hero-section-content-box-wrapper">
                        <div class="about-hero-section-content-box">
                            <div style="max-width: 774px; margin: 0 auto;">
                                <div class="sectionHeading text-center">
                                    <h1 class="fontWeightRobotoLight color212121">
                                        <?php echo $editor->getControlByName('Heading')->getValue(); ?>
                                    </h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>            
            </div>
        </div>
    </section>
    <?php }) ?>
    <!-- End of <section id="about-hero-section"> -->
    
    <?php AnonEditable::initialize("ToSliderSection", $pageInstance, function($editor){
            //Adding controls
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager(
                "TopSlideList",
                array(
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE,
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_HEADER,
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_CONTENT
                ), 
                array(
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE => 'Icon:',
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_HEADER => 'Title:',
                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_CONTENT => 'Content:'
                )
            ))->setCaption("Top Slide List");
        })->renderEditable(function($editor){
    ?>
    <section id="our-features-section">
        <div class="container">
            <?php 
                $topSlideList = $editor->getControlByName('TopSlideList')->getControls();
                if(count($topSlideList) > 0):
            ?>
            <div class="our-features-slider-wrapper">
                <a class="slider-control left" href="javascript:void(0);" onclick="$('#our-features-list-box').mtmSlider('prev')">
                    <img src="assets/images/about/slider-left-nav-img.png" alt="" />
                </a>
                <a class="slider-control right" href="javascript:void(0);" onclick="$('#our-features-list-box').mtmSlider('next')">
                    <img src="assets/images/about/slider-right-nav-img.png" alt="" />
                </a>
                <div id="our-features-scrollpane">
                    <ul id="our-features-list-box" data-slide-width="360" style="padding-left: 0; margin-left: 0;">
                        <?php foreach($topSlideList as $index => $entry): ?>
                        <li>
                            <div class="our-features-item-box">
                                <div class="media">
                                    <div class="media-left pull-left">
                                        <img src="<?php echo $entry->getControlByName('Image')->getFullImage() ?>" alt="" class="img-responsive" />
                                    </div>
                                    <div class="media-body">
                                        <div class="fsize16 fontWeightRobotoSemiBold color333">
                                            <?php echo $entry->getControlByName('Header')->getValue() ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="color666 fontWeightOpenSansNormal desc">
                                    <?php echo $entry->getControlByName('Content')->getValue() ?>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <!--
                    <ul id="our-features-list-box" data-slide-width="360" style="padding-left: 0; margin-left: 0;">
                        <li>
                            <div class="our-features-item-box">
                                <div class="media">
                                    <div class="media-left pull-left">
                                        <img src="assets/images/about/icon-students-residence.png" alt="" class="img-responsive" />
                                    </div>
                                    <div class="media-body">
                                        <div class="fsize16 fontWeightRobotoSemiBold color333">
                                            Student Residences
                                        </div>
                                    </div>
                                </div>
                                <div class="color666 fontWeightOpenSansNormal desc">
                                    Class aptent taciti sociosqu litora torquent conubia nos per inceptos himenaeo Lorem Ipsum is simply dummy text.
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="our-features-item-box">
                                <div class="media">
                                    <div class="media-left pull-left">
                                        <img src="assets/images/about/icon-residential-development.png" alt="" class="img-responsive" />
                                    </div>
                                    <div class="media-body">
                                        <div class="fsize16 fontWeightRobotoSemiBold color333">
                                            Residential Development
                                        </div>
                                    </div>
                                </div>
                                <div class="color666 fontWeightOpenSansNormal desc">
                                    Class aptent taciti sociosqu litora torquent conubia nos per inceptos himenaeo Lorem Ipsum is simply dummy text.
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="our-features-item-box">
                                <div class="media">
                                    <div class="media-left pull-left">
                                        <img src="assets/images/about/icon-construction-management.png" alt="" class="img-responsive" />
                                    </div>
                                    <div class="media-body">
                                        <div class="fsize16 fontWeightRobotoSemiBold color333">
                                            Construction Mangement
                                        </div>
                                    </div>
                                </div>
                                <div class="color666 fontWeightOpenSansNormal desc">
                                    Class aptent taciti sociosqu litora torquent conubia nos per inceptos himenaeo Lorem Ipsum is simply dummy text.
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="our-features-item-box">
                                <div class="media">
                                    <div class="media-left pull-left">
                                        <img src="assets/images/about/icon-students-residence.png" alt="" class="img-responsive" />
                                    </div>
                                    <div class="media-body">
                                        <div class="fsize16 fontWeightRobotoSemiBold color333">
                                            Student Residences
                                        </div>
                                    </div>
                                </div>
                                <div class="color666 fontWeightOpenSansNormal desc">
                                    Class aptent taciti sociosqu litora torquent conubia nos per inceptos himenaeo Lorem Ipsum is simply dummy text.
                                </div>
                            </div>
                        </li>
                    </ul>
                    -->
                </div>    
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php }) ?>
    <!-- End of <section id="our-features-section"> -->
    
    <?php AnonEditable::initialize("ImageSlider", $pageInstance, function($editor){
        //Adding controls
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager(
            "ImageSlideList",
            array(
                \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE,
            ), 
            array(
                \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE => 'Slide Image:',
            )
        ))->setCaption("Image Slide List");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor("Content"))->setCaption("Conent:")
            ->setValue("
                <div class='sectionHeading'>
                    <h1 class='fontWeightRalewayLight color212121'>
                        Get To Know Us!
                    </h1>
                </div>
                <br />
                <div class='fontWeightRalewayLight color000 fsize16'>
                    JD's vision for its residential developments is based on high-quality design, construction, and a management that recognizes and leverages niche market needs across the Canadian urban landscape. Our mission is to generate opportunity for investors, purchasers, and tenants ?through our innovations, while creating 'A Different Way of Living'.
                </div>
                <br />
                <div class='sectionHeading'>
                    <h2 class='fontWeightRalewayLight color333'>
                        Our Culture is to Act in Consideration.
                    </h2>
                </div>
                <br />
                <div class='fontWeightRalewayLight color000 fsize16'>
                    We are committed to creating long-term value by our strong track record in only offering our partners opportunities that meet stringent criteria. Our projects are developed with a sigular goal, to provide the greatest return potential to our clients while ensuring all of our developments provide high-quality investments. 
                    <br /><br />
                    We're different because we are considerate of the needs of others. Our capability is built on vision and experience. And our strength is built on our ability to work efficiently and diligently with our partners to deliver affordable quality products.
                </div>
            ");
        $editor->getControlByName("Content")->registerFilter(new \jdd\Editor\Filters\FontFilter());        
        
        $editor->setEditorFooterCode(\jdd\Editor\Filters\FontFilter::filterHelp());
        })->renderEditable(function($editor){
    ?>
    <section id="get-to-know-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <?php 
                        $ImageSlideList = $editor->getControlByName('ImageSlideList')->getControls();
                        if(count($ImageSlideList) > 0):
                    ?>
                    <div id="image-slider-carousel" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            <?php foreach($ImageSlideList as $index => $entry): ?>
                            <div class="item <?php if($index == 0): ?>active<?php endif; ?>">
                                <a href="<?php echo $entry->getControlByName('Image')->getFullImage() ?>" data-lightbox-gallery="Images">
                                    <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" class="img-responsive setBackground" style="background-image: url(<?php echo $entry->getControlByName('Image')->getFullImage() ?>);" />
                                </a>    
                            </div>
                            <?php endforeach; ?>
                            <!--
                            <div class="item">
                                <a href="assets/images/about/get-to-know-us-img.jpg" data-lightbox-gallery="Images">
                                    <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" class="img-responsive setBackground" style="background-image: url(assets/images/about/get-to-know-us-img.jpg);" />
                                </a>
                            </div>
                            <div class="item">
                                <a href="assets/images/about/get-to-know-us-img.jpg" data-lightbox-gallery="Images">
                                    <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" class="img-responsive setBackground" style="background-image: url(assets/images/about/get-to-know-us-img.jpg);" />
                                </a>
                            </div>
                            -->
                        </div>
                        <ol class="carousel-indicators">
                            <?php foreach($ImageSlideList as $index => $entry): ?>
                            <li data-target="#image-slider-carousel" data-slide-to="<?php echo $index; ?>" class="<?php if($index == 0): ?>active<?php endif; ?>"></li>
                            <?php endforeach; ?>
                            <!--
                            <li data-target="#image-slider-carousel" data-slide-to="1"></li>
                            <li data-target="#image-slider-carousel" data-slide-to="2"></li>
                            -->
                        </ol>
                    </div>
                    <?php endif; ?>
                    <div class="visible-xs"><br /></div>
                </div>
                <div class="col-md-6">
                    <?php echo $editor->getControlByName('Content')->getValue(); ?>
                </div>
            </div>
        </div>
    </section>
    <?php }) ?>
    <!-- End of <section id="get-to-know-section"> -->
    
    <?php AnonEditable::initialize("DifferentApproachSection", $pageInstance, function($editor){
        //Adding controls
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Heading"))->setCaption("Heading:")
            ->setValue("A Different Approach");
        $editor->getControlByName("Heading")->registerFilter(new \jdd\Editor\Filters\FontFilter());
        
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor("Content"))->setCaption("Conent:")
            ->setValue('JD Development Group makes things different through every aspect of development - from the acquisition of land, architectural design and construction, to project financing, marketing, leasing and property management. Our expertise has allowed us to streamline the delivery of the building process. Our strengths rest in advanced design and construction, while our "hands-on" approach and attention to detail allows for a high level of quality in construction and unparalleled products. Our company focuses on residential housing, mixed-use retail and commercial development to strategically convert vacant lands and integrate innovative visions to complete success for our businesses, purchasers, and families in the communities we build.');
        $editor->getControlByName("Content")->registerFilter(new \jdd\Editor\Filters\FontFilter()); 
        
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager(
            "OurBrandList",
            array(
                \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE,
                \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_LINK_URL
            ), 
            array(
                \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE => 'Logo:',
                \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_LINK_URL => 'Logo Link URL <small>( must start with http:// | https:// )</small>:'
            )
        ))->setCaption("Our Brand List:");
        
        $editor->setEditorFooterCode(\jdd\Editor\Filters\FontFilter::filterHelp());
        })->renderEditable(function($editor){
    ?>
    <section id="difference-approach-section">
        <div class="container">
            <div class="sectionHeading text-center">
                <h1 class="fontWeightRalewayLight colorfff">
                    <?php echo $editor->getControlByName('Heading')->getValue(); ?>
                </h1>
            </div>
            <br />
            <div style="max-width: 890px; margin: 0 auto;" class="fontWeightOpenSansNormal colorccc fsize16 text-center desc">
                  <?php echo $editor->getControlByName('Content')->getValue(); ?>
            </div>
            <br /><br />
            <?php 
                $brandList = $editor->getControlByName('OurBrandList')->getControls();
                if(count($brandList) > 0):
            ?>
            <ul class="our-brand-list-container">
                <?php foreach($brandList as $index => $entry): ?>
                <li>
                    <?php $linkUrl = $entry->getControlByName('LinkURL')->getValue(); ?>
                    <?php if($linkUrl): ?>
                    <div class="our-brand-item-box">
                        <a href="<?php echo $linkUrl; ?>">
                            <img src="<?php echo $entry->getControlByName('Image')->getFullImage() ?>" alt="" class="img-responsive" style="margin: 0 auto;" />
                        </a>
                    </div>
                    <?php else: ?>
                    <div class="our-brand-item-box">
                        <img src="<?php echo $entry->getControlByName('Image')->getFullImage() ?>" alt="" class="img-responsive" style="margin: 0 auto;" />
                    </div>
                    <?php endif; ?> 
                </li>
                <?php endforeach; ?>
                <!--
                <li>
                    <div class="our-brand-item-box">
                        <img src="assets/images/about/our-brand-item2.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                    </div>
                </li>
                <li>
                    <div class="our-brand-item-box">
                        <img src="assets/images/about/our-brand-item3.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                    </div>
                </li>
                <li>
                    <div class="our-brand-item-box">
                        <img src="assets/images/about/our-brand-item4.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                    </div>
                </li>
                <li>
                    <div class="our-brand-item-box">
                        <img src="assets/images/about/our-brand-item5.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                    </div>
                </li>
                <li>
                    <div class="our-brand-item-box">
                        <img src="assets/images/about/our-brand-item6.png" alt="" class="img-responsive" style="margin: 0 auto;" />
                    </div>
                </li>
                -->
            </ul>
            <?php endif; ?>
        </div>
    </section>
    <?php }); ?>
    <!-- End of <section id="difference-approach-section"> -->
    
    <section id="history-successes-section">
        <div class="container">
            <div class="col-sm-6">  
                <?php AnonEditable::initialize("CommunitySupport", $pageInstance, function($editor){
                    //Adding controls
                    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Image"))->setCaption("Image:");
                    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Heading"))->setCaption("Heading:")
                        ->setValue('Community Support');
                    $editor->getControlByName("Heading")->registerFilter(new \jdd\Editor\Filters\FontFilter());
                    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor("Content"))->setCaption("Content:")
                        ->setValue('
                            JD Development Group is pleased to support worthy causes within the communities in which we operate 
                        ');
                    $editor->getControlByName("Content")->registerFilter(new \jdd\Editor\Filters\FontFilter());
                    
                    $editor->setEditorFooterCode(\jdd\Editor\Filters\FontFilter::filterHelp());
                })->renderEditable(function($editor){ 
                    $image = $editor->getControlByName("Image")->getFullImage();    
                ?>
                <div>
                    <div class="sectionHeading">
                        <h2 class="fontWeightOpenSansNormal color313131">
                            <?php echo $editor->getControlByName('Heading')->getValue(); ?>
                        </h2>
                    </div>
                    <br />
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="image-box">
                                <img src="<?php echo (empty($image) ? 'assets/images/about/history-successes-item2.jpg': $image) ?>" alt="" class="img-responsive" />
                            </div>
                            <div class="visible-xs"><br /></div>
                        </div>
                        <div class="col-sm-9">
                            <div class="desc-box fontWeightOpenSansLight color333 fsize16">
                                <?php echo $editor->getControlByName('Content')->getValue(); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }); ?>
                <div class="visible-xs"><br /><br /></div>
            </div>
            <div class="col-sm-6">
                <?php AnonEditable::initialize("HistorySuccesses", $pageInstance, function($editor){
                    //Adding controls
                    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Image"))->setCaption("Image:");
                    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Heading"))->setCaption("Heading:")
                        ->setValue('A History of Successes');
                    $editor->getControlByName("Heading")->registerFilter(new \jdd\Editor\Filters\FontFilter());
                    $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor("Content"))->setCaption("Content:")
                        ->setValue('
                            Since the <strong>founding of JD Development Group in 2010</strong>, we have had the opportunity to make a difference in the demand for and lack of supply of student accommodation across the country. Our plan was to do it right and to create a lasting investment. 
                        ');
                    $editor->getControlByName("Content")->registerFilter(new \jdd\Editor\Filters\FontFilter());
                    
                    $editor->setEditorFooterCode(\jdd\Editor\Filters\FontFilter::filterHelp());
                })->renderEditable(function($editor){ 
                    $image = $editor->getControlByName("Image")->getFullImage();    
                ?>
                <div>
                    <div class="sectionHeading">
                        <h2 class="fontWeightOpenSansNormal color313131">
                            <?php echo $editor->getControlByName('Heading')->getValue(); ?>
                        </h2>
                    </div>
                    <br />
                    <div class="desc-box fontWeightOpenSansLight color333 fsize16">
                        <?php echo $editor->getControlByName('Content')->getValue(); ?>
                    </div>
                    <br />
                    <div class="image-box">
                        <img src="<?php echo (empty($image) ? 'assets/images/about/our-history-img.jpg' : $image) ?>" alt="" class="img-responsive" />
                    </div>
                    <div class="visible-xs"><br /><br /></div>
                </div>
                <?php }); ?>
            </div>
        </div>
    </section>
    <!-- End of <section id="history-successes-section"> -->
    
</div>

<?php add_action('wp_footer', function(){ ?>
<script>
    $(document).ready(function(){
        $('#our-features-list-box').mtmSlider('init');
    });
    $(document).ready(function() {  
        $("#our-features-list-box").swiperight(function() {  
           $("#our-features-list-box").mtmSlider('prev');  
        });  
        $("#our-features-list-box").swipeleft(function() {  
             $("#our-features-list-box").mtmSlider('next');  
        });  
    });
    
    $(document).ready(function(){
        $('a[data-lightbox-gallery=Images]').nivoLightbox({
            effect: 'fadeScale'
        });
    });
    
    $(document).ready(function() {  
        $("#image-slider-carousel").swiperight(function() {  
           $("#image-slider-carousel").carousel('prev');  
        });  
        $("#image-slider-carousel").swipeleft(function() {  
             $("#image-slider-carousel").carousel('next');  
        });  
    });
    
</script>
<?php }); ?>

<?php get_footer(); ?>