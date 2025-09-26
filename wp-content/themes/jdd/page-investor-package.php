<?php 
    use \MediaTown\Frameworks\FrontendEditor\Anonpage;
    use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
    
    add_action('wp_head', function(){
        echo '<link rel="stylesheet" type="text/css" href="assets/css/investor-package.css" />';
    });        
    get_header();
    
    AnonPage::initialize('InvestorPackage', 'InvestorPackage');
    $pageInstance = AnonPage::get('InvestorPackage');
?>
<div class="body">
    <section id="investor-package-hero-section">
        <div class="investor-package-hero-section-back setBackground" style="background-image: url(assets/images/investor-package/investor-package-hero-section-back.jpg);">
                               
        </div>
    </section>
    <!-- End of <section id="gen-page-hero-section"> -->
    
    <section id="request-investor-package-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <?php AnonEditable::initialize("RequestContentSection", $pageInstance, function($editor){
                        //Adding controls
                        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor("Content"))->setCaption("Content:");                            
                        $editor->getControlByName("Content")->registerFilter(new \jdd\Editor\Filters\FontFilter());        
                        
                        $editor->setEditorFooterCode(\jdd\Editor\Filters\FontFilter::filterHelp());
                        })->renderEditable(function($editor){
                    ?>
                    <div class="request-more-info-box">
                        <?php echo $editor->getControlByName('Content')->getValue(); ?>
                    </div>
                    <?php }); ?>
                    <div class="sectionHeading">
                        <h2 class="fontWeightRobotoLight color212121">
                            Our Projects...
                        </h2>
                    </div>
                    <br />
                    <?php 
                        AnonEditable::initialize("ProjectImageList", $pageInstance, function($editor){
                            //Adding controls
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager(
                                "projectList",
                                array(
                                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE
                                ), 
                                array(
                                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_IMAGE => 'Project Image:'
                                )
                            ))->setCaption("Project Image List");
                        })->renderEditable(function($editor){
                    ?>
                    <ul class="our-project-list-box">
                        <?php 
                            $projectImageList = $editor->getControlByName('projectList')->getControls();
                            if(count($projectImageList) > 0):
                        ?>
                        <?php foreach($projectImageList as $index => $entry): ?>
                        <li>
                            <div class="our-project-item-box">
                                <img src="<?php echo $entry->getControlByName('Image')->getFullImage() ?>" alt="" class="img-responsive" />
                            </div>
                        </li>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                    <?php }); ?>
                </div>
                <div class="col-sm-6">
                    <div class="request-investor-form-wrapper">
                        <div style="max-width: 370px; margin: 0 auto;">
                            <div class="sectionHeading" style="padding-top: 25px;">
                                <h2 class="fontWeightRobotoSemiBold color000 fontItalics">
                                    Request Investor Package
                                </h2>
                                <h3 class="fontWeightRobotoLight color333" style="padding: 12px 0;">
                                    Sign Up to Receive Email Updates About our Latest Developments, News and Promotions!
                                </h3>
                            </div>
                            <form class="investorRequestFrm fontWeightRobotoLight" method="post"  onsubmit="return investorPackage(this)">
                                <input type="hidden" name="action" value="ajaxhandler" />
                                <input type="hidden" name="xaction" value="investorPackage" />
                                <div class="form-group">
                                    <input type="text" name="first_name" required="" placeholder="First Name *" class="form-control" />
                                </div>
                                <div class="form-group">
                                    <input type="text" name="last_name" placeholder="Last Name" class="form-control" />
                                </div>
                                <div class="form-group">
                                    <input type="text" name="email" required="" placeholder="Email *" class="form-control" />
                                </div>
                                <div class="form-group">
                                    <input type="text" name="phone_number" required="" placeholder="Phone Number *" class="form-control" />
                                </div>
                                <div class="form-group">
                                    <input type="text" name="company_name" placeholder="Company Name" class="form-control" />
                                </div>
                                <div class="form-group">
                                    <label class="control-label">
                                        Projects Interested In:
                                    </label>
                                    <?php 
                                        AnonEditable::initialize("projectListBox", $pageInstance, function($editor){
                                            //Adding controls
                                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager(
                                                "interstedProjectList",
                                                array(
                                                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_HEADER,
                                                ), 
                                                array(
                                                    \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager::FEATURE_HEADER => 'Project Name:',
                                                )
                                            ))->setCaption("Project List:");
                                        })->renderEditable(function($editor){
                                    ?>
                                    <?php 
                                        $interestedProjectList = $editor->getControlByName('interstedProjectList')->getControls();
                                        if(count($interestedProjectList) > 0):
                                    ?>
                                        <?php foreach($interestedProjectList as $index => $entry): ?>
                                        <label class="checkbox fontWeightRobotoLight" for="checkbox1" style="color: #333;">
                                            <input type="checkbox" style="color: #333;" name="project_name[]" value="<?php echo $entry->getControlByName('Header')->getValue() ?>" id="checkbox1" data-toggle="checkbox" />
                                                <?php echo $entry->getControlByName('Header')->getValue() ?>
                                        </label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <?php }); ?>
                                </div>
                                <div class="form-group">
                                    <textarea name="comments" placeholder="Comments..." class="form-control" style="height: 179px; width: 100%;"></textarea>
                                </div>
                                <div class="form-group">
                                    <button type="submit" data-loading-text="<i class='fa fa-cog fa-spin'></i> Please wait..."  class="btn fontWeightRobotoLight request-investor-form-submit-btn"><img src="assets/images/investor-package/icon-pdf.png" alt="" /> Request Info</button>
                                </div>
                                <div class="fontWeightRobotoLight color333 fsize12">
                                    * We respect your <a href="#" style="color: #333;">privacy!</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section id="request-investor-package-section"> -->
    
</div>
<!-- End of <div class="body"> -->
<?php add_action('wp_footer', function(){ ?>
<script src="bower_components/bootstrap3-dialog/dist/js/bootstrap-dialog.min.js"></script>
<script>
    function investorPackage(form){
        $.ajax({
            url: '<?php echo home_url("/wp-admin/admin-ajax.php") ?>',
            type: 'post',
            dataType: 'json',
            data: $(form).serialize(),
            beforeSend: function(){
                $(form).find('button[type=submit]').button('loading');
            },
            complete: function(){
                $(form).find('button[type=submit]').button('reset');
            },
            success: function(d){
                if(d.error){
                    BootstrapDialog.show({
                        type: BootstrapDialog.TYPE_WARNING,
                        title: '<i class="fa fa-exclamation-triangle"></i> Error',
                        message: d.errorMessage
                    });
                }else if(d.success){
                    <?php //wp_redirect(home_url('/thank-you/')); ?>
                    window.location.href = "<?php echo home_url('/thank-you/')  ?>";
                }
            } 
        });
        return false;
    }
</script>
<?php }); ?>

<?php get_footer(); ?>