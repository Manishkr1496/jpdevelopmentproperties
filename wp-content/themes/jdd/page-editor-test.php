<?php
    use MediaTown\Frameworks\FrontendEditor\Engine;
    use \MediaTown\Frameworks\FrontendEditor\Anonpage;
    use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
    get_header();
    
    AnonPage::initialize('EditorPageTest', 'EditorPageTest');
    $pageInstance = AnonPage::get('EditorPageTest');
?>
<div class="body">
    <?php 
        AnonEditable::initialize("ContactMapSection", $pageInstance, function($editor){
            //Adding controls
            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader("MapImage"))->setCaption("Map Image:");
        })->renderEditable(function($editor){ 
        $mapImage = $editor->getControlByName("MapImage")->getFullImage();    
    ?>
    <section id="contact-us-hero-section">
        <div class="contact-us-hero-section-back setBackground" style="background-image: url(<?php echo (empty($mapImage) ? 'assets/images/contact-us/contact-us-hero-section-back.jpg' : $mapImage); ?>);">
                        
        </div>
    </section>
    <?php }); ?>
    <!-- End of <section id="contact-us-hero-section"> -->
    
    <section id="contact-us-form-section">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <?php
                        AnonEditable::initialize("ContactDetails", $pageInstance, function($editor){
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor("Heading"))
                                ->setOriginalValue('JD Development Group');
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor("Address"))->setCaption("Address:")
                                ->setValue('
                                    3601 Highway 7 E, Suite 610 <br />
                                    Markham, Ontario <br />
                                    L3R 0M3 Canada
                                ');
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Phone"))->setCaption("Phone:")
                                ->setValue('905-479-9898');
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Fax"))->setCaption("Fax:")
                                ->setValue('905-479-9890');
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea("Email"))->setCaption("Email:")
                                ->setValue('Email');
                            $editor->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Link("MyCheckbox"))->setCaption("Our Link:");
                            $editor->enableInlineEditor()->refreshPageOnEdit(true);
                        })->renderEditable(function($editor){
                    ?>
                    <div>
                        <div class="heading">
                            <h2 class="fontWeightRobotoLight color212121">
                                <?php var_dump($editor->getControlByName('MyCheckbox')->getValue()); ?>
                                <?php echo $editor->getControlByName('Heading')->getValue(); ?>  
                            </h2>
                        </div>
                        <br />
                        <address class="fontWeightRobotoLight color333 fsize16">
                            <?php echo $editor->getControlByName('Address')->getValue(); ?>
                        </address>
                        <address class="fontWeightRobotoLight color333 fsize16">
                            <span><i class="fa fa-phone"></i> <?php echo $editor->getControlByName('Phone')->getValue(); ?></span> <br />
                            <span><i class="fa fa-fax"></i> <?php echo $editor->getControlByName('Fax')->getValue(); ?></span><br />
                            <span class="colorB28601 fontWeightRobotoNormal"><i class="fa fa-envelope"></i> <?php echo $editor->getControlByName('Email')->getValue(); ?></span>
                        </address>
                    </div>
                    <?php }); ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section id="contact-us-form-section"> -->
    
</div>
<?php get_footer() ?>