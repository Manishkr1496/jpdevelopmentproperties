<?php
    use \MediaTown\Frameworks\FrontendEditor\AnonPage;
    use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
    
    AnonPage::initialize('SitePage', 'SitePage');
    $pageInstance = AnonPage::get('SitePage');
    
    AnonPage::initialize('HomePage', 'HomePage');
    $homePageInstance = AnonPage::get('HomePage');
    
?><!DOCTYPE html>

<html lang="en">
<head>
    <base href="<?php echo get_template_directory_uri() ?>/" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
	<title><?php wp_title() ?></title>
    
    <!-- Bootstrap -->
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap-theme.min.css" />
    
    <!-- Bootstrap Pro -->
    <link href="assets/css/gsdk.css" rel="stylesheet"/>
    <link rel="stylesheet" href="assets/css/common.css" />
    
    <!-- Custom CSSs -->
    <?php if(is_page('home')): ?>
    <link rel="stylesheet" type="text/css" href="assets/css/home.css" />
    <?php elseif(is_page('contact')): ?>
    <link rel="stylesheet" type="text/css" href="assets/css/contact-us.css" />
    <?php elseif(is_page('our-projects') || is_singular('project')): ?>
    <link rel="stylesheet" type="text/css" href="assets/css/our-project.css" />
    <?php elseif(is_page('careers')): ?>
    <link rel="stylesheet" type="text/css" href="assets/css/careers.css" />
    <?php elseif(is_page('about')): ?>
    <link rel="stylesheet" type="text/css" href="assets/css/about.css" />
    <?php elseif(is_page('investors')): ?>
    <link rel="stylesheet" type="text/css" href="assets/css/investors.css" />
    <?php elseif(is_page('news-and-updates') || is_singular('post') || is_taxonomy('category')): ?>
    <link rel="stylesheet" type="text/css" href="assets/css/news-updates.css" />
	<?php endif; ?>
    <link rel="stylesheet" type="text/css" href="assets/css/gen-page.css" />
    
    <!-- Font Family -->
    <link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,600,700' rel='stylesheet' type='text/css' />
    <link href='https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700' rel='stylesheet' type='text/css' />
    <link href='http://fonts.googleapis.com/css?family=Lato:400,300,700' rel='stylesheet' type='text/css' />
      
    <!-- Other CSSs -->
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" />
    <link href="assets/css/animate.css" rel="stylesheet"  />
    <link href="bower_components/nivo-lightbox/nivo-lightbox.css" rel="stylesheet" />
    <link rel="stylesheet" href="bower_components/nivo-lightbox/themes/default/default.css" />
    <link href="bower_components/bootstrap3-dialog/dist/css/bootstrap-dialog.min.css" rel="stylesheet" />
    
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    
    <?php wp_head() ?>
    
    <?php 
        AnonEditable::initialize('HeadCode', $pageInstance, function($editor){
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Code"))
                ->setCaption("Header Code <small>( all codes inserted here is rendered inside &lt;head&gt; )</small>");
            $editor->refreshPageOnEdit(true)->setEditButtonCaption("Head Code");
        })->renderSilent();
        echo $pageInstance->getEditableByName("HeadCode")->getControlByName("Code")->getValue(); 
    ?>
</head>

<body <?php body_class() ?>>
    
    <?php
        AnonEditable::initialize('BodyStartCode', $pageInstance, function($editor){
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Code"))
                ->setCaption("Body Code <small>( all codes inserted here is rendered just after &lt;body&gt; )</small>");
            $editor->refreshPageOnEdit(true)->setEditButtonCaption("Body Code");
        })->renderSilent();
        echo $pageInstance->getEditableByName("BodyStartCode")->getControlByName("Code")->getValue();
    ?>
    
    <?php if(is_page('home')): ?>
    <?php AnonEditable::initialize("HomeHeroSection", $homePageInstance, function($editor){
        //Adding controls
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("BackgroundImage"))->setCaption("Background Image:");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("Logo"))->setCaption('Logo:');
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Heading"))->setCaption("Heading:")
            ->setValue('A <span class="fontWeightRobotoNormal">Different</span> Way of <span class="fontWeightRobotoNormal">Living</span>');
        $editor->getControlByName("Heading")->registerFilter(new \jdd\Editor\Filters\FontFilter());        
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor("Content"))->setCaption("Content:")
            ->setValue("Focused on creating \"A Different Way of Living,\" JD Development Group is a highly regarded Canadian development and property management company. Known primarily for innovative and affordable high-rise student accommodation, JD's long-term outlook is led by a vision and focused on opportunity.");
        
        $editor->setEditorFooterCode(\jdd\Editor\Filters\FontFilter::filterHelp());
    })->renderEditable(function($editor){ 
        $backgroundImage = $editor->getControlByName("BackgroundImage")->getFullImage();    
    ?>
    <section id="home-hero-section">
        <!--
        <div class="home-hero-section-back setBackground" style="background-image: url(assets/images/home/home-hero-section-back.jpg);">
        -->
        <div class="home-hero-section-back setBackground parallax-window" data-parallax="scroll" data-image-src="<?php echo (empty($backgroundImage) ? 'assets/images/home/home-hero-section-back.jpg' : $backgroundImage) ?>">
            <div class="home-hero-section-back-overlay">
                <div class="container">
                    <div class="home-hero-section-content-box-wapper">
                        <div class="home-hero-section-content-box">
                            <div style="max-width: 774px; margin: 0 auto;">
                                <?php $logo = $editor->getControlByName('Logo')->getFullImage(); ?>
                                <img src="<?php echo (empty($logo) ? 'assets/images/home/home-hero-section-company-logo.png' : $logo); ?>" alt="" class="img-responsive" style="margin: 0 auto;" />
                                <br />
                                <div style="max-width: 168px; margin: 0 auto; height: 1px; background-color: #111;"></div>
                                <h1 class="heading fontWeightRobotoLight">
                                    <?php echo $editor->getControlByName('Heading')->getValue(); ?> 
                                </h1>
                                <div class="fontWeightRobotoLight fsize16 color000">
                                    <?php echo $editor->getControlByName('Content')->getValue(); ?> 
                                </div>
                                <br /><br />
                                <a href="javascript:void(0);" class="scroll-top-link" onclick='$("html, body").animate({ scrollTop: $("#header-container").offset().top -0}, 1000);'>
                                    <i class="fa fa-chevron-down"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php }); ?>
    <?php endif; ?>
    <!-- End of <section id="home-hero-section"> -->
    
    <header id="header-container">
        <nav class="navbar" style="background: transparent; border: 0px;"> <!-- role="navigation" -->
            <div class="container">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <button id="menu-toggle" type="button" class="navbar-toggle">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar bar1"></span>
                        <span class="icon-bar bar2"></span>
                        <span class="icon-bar bar3"></span>
                    </button>
                    <a class="navbar-brand" href="#">
                        <img src="assets/images/common/company-logo.png" alt="" class="img-responsive"  />
                    </a>
                </div>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" data-nav-image=''>
                    <ul class="nav navbar-nav navbar-right">
                        <li <?php if(is_page('home')): ?>class="active"<?php endif; ?>>
                            <a href="<?php echo home_url('/') ?>" class="fontWeightRobotoLight">Home</a>
                        </li>
                        <li <?php if(is_page('about')): ?>class="active"<?php endif; ?>>
                            <a href="<?php echo home_url('/about/') ?>" class="fontWeightRobotoLight">About</a>
                        </li>
                        <li <?php if(is_page('our-projects')): ?>class="active"<?php endif; ?>>
                            <a href="<?php echo home_url('/our-projects/') ?>" class="fontWeightRobotoLight">Our Projects</a>
                        </li>
                        <li <?php if(is_page('news-and-updates')): ?>class="active"<?php endif; ?>>
                            <a href="<?php echo home_url('/news-and-updates/') ?>" class="fontWeightRobotoLight">News &amp; Updates</a>
                        </li>
                        <li <?php if(is_page('investors')): ?>class="active"<?php endif; ?>>
                            <a href="<?php echo home_url('/investors/') ?>" class="fontWeightRobotoLight">Investors</a>
                        </li>
                        <li <?php if(is_page('careers')): ?>class="active"<?php endif; ?>>
                            <a href="<?php echo home_url('/careers/') ?>" class="fontWeightRobotoLight">Careers</a>
                        </li>
                        <li <?php if(is_page('contact')): ?>class="active"<?php endif; ?>>
                            <a href="<?php echo home_url('/contact/') ?>" class="fontWeightRobotoLight">Contact Us</a>
                        </li>
                   </ul>      
                </div><!-- /.navbar-collapse -->
            </div><!-- /.container-fluid -->
        </nav>
    </header>
    
    <?php add_action('wp_footer', function(){ ?>
    <script>
        $(document).ready(function(){
            new Waypoint.Sticky({ element: $('#header-container').get(0), offset: -50 });
        })
    </script>
    <?php }); ?>