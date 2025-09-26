<?php
    use \MediaTown\Frameworks\FrontendEditor\Anonpage;
    use \MediaTown\Frameworks\FrontendEditor\AnonEditable;
    get_header();
    
    AnonPage::initialize('ContactPage', 'ContactPage');
    $pageInstance = AnonPage::get('ContactPage');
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
                <div class="col-sm-4">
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
                            $editor->enableInlineEditor()->refreshPageOnEdit(true);
                        })->renderEditable(function($editor){
                    ?>
                    <div>
                        <div class="heading">
                            <h2 class="fontWeightRobotoLight color212121">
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
                <div class="col-sm-8">
                    <div class="heading">
                        <h2 class="fontWeightRobotoLight color212121">
                            Contact Us!
                        </h2>
                    </div>
                    <br />
                    <form class="contactUsFrm" method="post" onsubmit="return doContact(this)">
                        <input type="hidden" name="action" value="ajaxhandler" />
                        <input type="hidden" name="xaction" value="contact" />
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label fontWeightRobotoLight fsize16 color333">
                                        First Name * 
                                    </label>
                                    <input type="text" name="first_name" required="" class="form-control" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label fontWeightRobotoLight fsize16 color333">
                                        Phone Number 
                                    </label>
                                    <input type="text" name="phone_number" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label fontWeightRobotoLight fsize16 color333">
                                Email Address * 
                            </label>
                            <input type="text" name="email_address" required="" class="form-control" />
                        </div>
                        <div class="form-group">
                            <label class="control-label fontWeightRobotoLight fsize16 color333">
                                Message * 
                            </label>
                            <textarea name="message" required="" style="width: 100%; height: 300px;"  class="form-control"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-xs-7" style="padding-right: 0;">
                                <div class="form-group">
                                    <label class="checkbox" for="checkbox1" style="color: #333;">
                                        <input type="hidden" name="send_email" value="No" />
                                        <input type="checkbox" id="checkbox1" data-toggle="checkbox" name="send_email" value="Yes" />  Send me email updates
                                    </label>   
                                </div>
                            </div>
                            <div class="col-xs-5" style="padding-left: 0;">
                                <div class="form-group">
                                    <div class="fontWeightRobotoNormal required-field color333 text-right" style="padding-top: 10px;">
                                        * Required Field
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group text-center-xs">
                            <button type="submit" data-loading-text="<i class='fa fa-cog fa-spin'></i> Please wait..." class="btn contact-form-submit-btn fontWeightOpenSansBold">Submit</button>
                        </div>
                        <div class="form-group text-center-xs">
                            <div class="fontWeightOpenSansLight fsize12 colorB28601 fontItalics">
                                We don't spam, sell, or otherwise misuse your personal infomation.
                            </div>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- End of <section id="contact-us-form-section"> -->
    
</div>

<?php add_action('wp_footer', function(){ ?>
<script src="bower_components/bootstrap3-dialog/dist/js/bootstrap-dialog.min.js"></script>
<script>
    function doContact(form){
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
                    BootstrapDialog.show({
                        type: BootstrapDialog.TYPE_SUCCESS,
                        title: '<i class="fa fa-check"></i> Success',
                        message: 'Form submitted successfully.',
                        onhidden: function(){
                            $(form).find('input[type=text], textarea').val('');
                        } 
                    });
                }
            } 
        });
        return false;
    }
</script>
<?php }); ?>

<?php get_footer() ?>