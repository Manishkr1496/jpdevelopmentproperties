<?php
    use \MediaTown\Frameworks\FrontendEditor\Anonpage;
    use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
    get_header();
    
    AnonPage::initialize('CareerPage', 'CareerPage');
    $pageInstance = AnonPage::get('CareerPage');
?>

<div class="body">
    <?php AnonEditable::initialize("CareerHeroSection", $pageInstance, function($editor){
        //Adding controls
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("BackgroundImage"))->setCaption("Background Image:");
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Heading"))->setCaption("Heading:")
            ->setValue('Careers at JD Development');
        $editor->getControlByName("Heading")->registerFilter(new \jdd\Editor\Filters\FontFilter());        
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor("Content"))->setCaption("Content:")
            ->setValue('Focused on creating "A Different Way of Living," JD Development Group is a highly regarded Canadian development and property management company. Known primarily for innovative and affordable high-rise student accommodation, JD\'s long-term outlook is led by a vision and focused on opportunity.');
        
        $editor->setEditorFooterCode(\jdd\Editor\Filters\FontFilter::filterHelp());
    })->renderEditable(function($editor){ 
        $backgroundImage = $editor->getControlByName("BackgroundImage")->getFullImage();    
    ?>
    <section id="carrers-hero-section">
        <div class="carrers-hero-section-back setBackground" style="background-image: url(<?php echo (empty($backgroundImage) ? 'assets/images/careers/carrers-hero-section-back.jpg': $backgroundImage) ?>);">
            <div class="careers-hero-section-back-overlay">
                <div class="container">
                    <div class="careers-hero-section-content-box-wrapper">
                        <div class="careers-hero-section-content-box">
                            <div style="max-width: 774px; margin: 0 auto;">
                                <div class="sectionHeading text-center">
                                    <h1 class="fontWeightRobotoLight color212121">
                                        <?php echo $editor->getControlByName('Heading')->getValue(); ?>
                                    </h1>
                                </div>
                                <br />
                                <div class="fsize16 color000 fontWeightRobotoLight desc text-center">
                                    <?php echo $editor->getControlByName('Content')->getValue(); ?>                                
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php }); ?>
    <!-- End of <section id="carrers-hero-section"> -->
    
    <section id="corporate-and-sales-office-section">
        <div class="container">
            <div class="pull-right">
                <ul class="social-list-box">
                    <li>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(home_url("/careers/")) ?>" target="_blank">
                            <i class="fa fa-facebook"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://twitter.com/home?status=<?php echo urlencode('Careers at JD Development  - '.home_url("/careers/")) ?>" target="_blank">
                            <i class="fa fa-twitter"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://plus.google.com/share?url=<?php echo urlencode(home_url("/careers/")) ?>" target="_blank">
                            <i class="fa fa-google-plus"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(home_url("/careers/")) ?>&title=<?php echo urlencode("Careers at JD Development") ?>&summary=<?php echo urlencode('Focused on creating "A Different Way of Living," JD Development Group is a highly regarded Canadian development and property management company. Known primarily for innovative and affordable high-rise student accommodation, JD\'s long-term outlook is led by a vision and focused on opportunity.') ?>" target="_blank">
                            <i class="fa fa-linkedin"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <?php
                $jobCategories = array('Corporate Office', 'Sales Office');
                $counter = 1;
                foreach($jobCategories as $cat):
            ?>
            <div class="sectionHeading">
                <h1 class="fontWeightRobotoLight color212121">
                    <?php echo $cat; ?>
                </h1>
            </div>
            <br />
                <?php
                    $jobs = get_posts(array(
                        'post_type' => 'job',
                        'post_status' => 'publish',
                        'posts_per_page' => -1,
                        'meta_query' => array(array('key' => 'job_category', 'value' => $cat))
                    ));
                    foreach($jobs as $job):
                ?>
            <div class="job-item-box">
                <div class="desc-box job-desc-<?php echo $counter ?>">
                    <div class="row">
                        <div class="col-xs-10">
                            <div class="sectionHeading">
                                <h2 class="fontWeightRobotoLight color212121">
                                    <?php echo $job->post_title ?>
                                </h2>
                            </div>
                            <div class="fsize16 color333 fontWeightRobotoLight">
                                <?php echo get_post_meta($job->ID, 'job_location', true); ?>
                            </div>
                        </div>
                        <div class="col-xs-2 text-right">
                            <div onclick="closeJobDetails('<?php echo $counter ?>');" class="remove-desc-btn"><i class="fa fa-remove"></i></div>
                        </div>
                    </div>
                    <br /><br />
                    <?php echo apply_filters('the_content', $job->post_content); ?>
                    <br /><br /><br />
                    <a href="<?php echo get_post_meta($job->ID, 'apply_link', true) ?>" class="btn sumbit-your-resume-btn fontWeightRobotoLight">Submit Your Resume</a>
                </div>
                <div class="header-box job-header-<?php echo $counter ?>">
                    <div class="row">
                        <div class="col-sm-6 col-md-7">
                            <div class="sectionHeading">
                                <h2 class="fontWeightRobotoLight color212121">
                                    Business and Coporate Development Manager
                                </h2>
                            </div>
                            <div class="fsize16 color333 fontWeightRobotoLight">
                                Toronto, ON Canada
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-5 text-right">
                            <a href="javascript:void(0);" onclick="viewJobDetails('<?php echo $counter ?>');" class="btn view-job-btn fontWeightRobotoLight">View Job</a>
                        </div>
                    </div>
                </div>
            </div>
                <?php $counter++; endforeach; ?>
            <br /><br />  
            <?php endforeach; ?>
            
        </div>
    </section>
    <!-- End of <section id="corporate-and-sales-office-section"> -->
    
</div>

<?php add_action('wp_footer', function(){ ?>
<script>
    $(document).ready(function(){
        $('.job-item-box .desc-box').css('display','none'); 
    });
    function viewJobDetails(jobItem){
        $('.job-header-'+jobItem).slideUp();
        $('.job-desc-'+jobItem).slideDown();
    }
    function closeJobDetails(jobItem){
        $('.job-desc-'+jobItem).slideUp();
        $('.job-header-'+jobItem).slideDown();
    }
</script>
<?php }); ?>

<?php get_footer(); ?>