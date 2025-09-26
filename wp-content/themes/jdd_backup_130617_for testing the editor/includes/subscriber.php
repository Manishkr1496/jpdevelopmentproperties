<?php
    use \MediaTown\Frameworks\FrontendEditor\Anonpage;
    use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
    
    AnonPage::initialize('SubscriberSection', 'SubscriberSection');
    $subscriberInstance = AnonPage::get('SubscriberSection');
?>
<?php 
    AnonEditable::initialize("SubscriberBox", $subscriberInstance, function($editor){
        //Adding controls
        $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("BackgroundImage"))->setCaption("Background Image:");
        
    })->renderEditable(function($editor){ 
        $backgroundImage = $editor->getControlByName("BackgroundImage")->getFullImage();    
?>
<section id="subscriber-form-section" class="text-center-xs">
    <div class="subscriber-section-back setBackground" style="background-image: url(<?php echo (empty($backgroundImage) ? 'assets/images/common/subscriber-section-back.jpg' : $backgroundImage) ?>);">
        <div class="subscribe-section-overlay">
            <div class="container">
                <div class="subscriber-form-wrapper">
                    <div class="sectionHeading text-center" style="max-width: 486px; margin: 0 auto;">
                        <h1 class="fontWeightRobotoNormal colorfff">
                            Stay Up-To-Date!
                        </h1>
                        <h2 class="fontWeightRobotoLight colorfff">
                            Receive news and updates about our latest developments, news and promotions!
                        </h2>
                    </div>
                    <br />
                    <form class="subscriberFrm" method="post">
                        <div class="row">
                            <div class="col-md-1"></div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <input type="text" name="first_name" required="" class="form-control" placeholder="Frist Name" />
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <input type="text" name="email_address" required="" class="form-control" placeholder="Email" />
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <button type="submit" class="btn subscriber-form-submit-btn fontWeightRobotoLight">Submit</button>
                                    <div class="fontWeightRobotoLight colorfff fsize12">* We respect your <a href="#" style="color: #fff;">privacy</a>!</div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>         
        </div>
    </div>
</section>
<?php }); ?>
<!-- End of <section id="subscriber-form-section"> -->