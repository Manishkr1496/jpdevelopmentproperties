<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls\DataList;
    
    use MediaTown\Frameworks\FrontendEditor\ControlAbstract;
    use MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker;
    use MediaTown\Frameworks\FrontendEditor\Controls\DropDown;
    use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
    use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
    use MediaTown\Frameworks\FrontendEditor\Controls\Textarea;
    use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;

    class Entry extends ControlAbstract{
        
        private $featuresList = null;
        private $featuresExtensionsList = null;
        private $featureCaption = null;
        
        public function __construct($featuresList, $featuresExtensionsList, $featureCaption = array()){
            parent::__construct(uniqid('DataListEntryId_'), uniqid('DataListEntryName_'));
            $this->featuresList = $featuresList;
            $this->featuresExtensionsList = $featuresExtensionsList;
            $this->featureCaption = $featureCaption;
        }
        
        public function init(){
            if(is_array($this->featuresList)){
                foreach($this->featuresList as $feature){
                    if($feature == Manager::FEATURE_BACKGROUD_IMAGE){
                        $this->addControl(new ImageUploader(Manager::FEATURE_BACKGROUD_IMAGE))
                            ->setCaption((key_exists(Manager::FEATURE_BACKGROUD_IMAGE, $this->featureCaption) ? $this->featureCaption[Manager::FEATURE_BACKGROUD_IMAGE] : 'Background Image' ));
                    }else if($feature == Manager::FEATURE_CONTENT){
                        $this->addControl(new StandardEditor(Manager::FEATURE_CONTENT))
                            ->setCaption((key_exists(Manager::FEATURE_CONTENT, $this->featureCaption) ? $this->featureCaption[Manager::FEATURE_CONTENT] : 'Content' ));
                    }else if($feature == Manager::FEATURE_HEADER){
                        $this->addControl(new Textbox(Manager::FEATURE_HEADER))
                            ->setCaption((key_exists(Manager::FEATURE_HEADER, $this->featureCaption) ? $this->featureCaption[Manager::FEATURE_HEADER] : 'Header' ));
                    }else if($feature == Manager::FEATURE_IMAGE){
                        $this->addControl(new ImageUploader(Manager::FEATURE_IMAGE))
                            ->setCaption((key_exists(Manager::FEATURE_IMAGE, $this->featureCaption) ? $this->featureCaption[Manager::FEATURE_IMAGE] : 'Image' ));
                    }else if($feature == Manager::FEATURE_LINK_CAPTION){
                        $this->addControl(new Textbox(Manager::FEATURE_LINK_CAPTION))
                            ->setCaption((key_exists(Manager::FEATURE_LINK_CAPTION, $this->featureCaption) ? $this->featureCaption[Manager::FEATURE_LINK_CAPTION] : 'Link Caption' ));
                    }else if($feature == Manager::FEATURE_LINK_TRAGET){
                        $this->addControl(new DropDown(Manager::FEATURE_LINK_TRAGET))
                            ->setCaption((key_exists(Manager::FEATURE_LINK_TRAGET, $this->featureCaption) ? $this->featureCaption[Manager::FEATURE_LINK_TRAGET] : 'Link Target' ))
                            ->setOptions(array('_blank' => 'New Page', '_self' => 'Same Page'))
                            ->setValue('_blank');
                    }else if($feature == Manager::FEATURE_LINK_URL){
                        $this->addControl(new Textbox(Manager::FEATURE_LINK_URL))
                            ->setCaption((key_exists(Manager::FEATURE_LINK_URL, $this->featureCaption) ? $this->featureCaption[Manager::FEATURE_LINK_URL] : "Link URL <small>( must start with http:// | https:// )</small>" ));
                    }else if($feature == Manager::FEATURE_OVERLAY_COLOR){
                        $this->addControl(new ColorPicker(Manager::FEATURE_OVERLAY_COLOR))
                            ->setCaption((key_exists(Manager::FEATURE_OVERLAY_COLOR, $this->featureCaption) ? $this->featureCaption[Manager::FEATURE_OVERLAY_COLOR] : 'Overlay Color' ));
                    }else if($feature == Manager::FEATURE_SUB_HEADER){
                        $this->addControl(new Textarea(Manager::FEATURE_SUB_HEADER))
                            ->setCaption((key_exists(Manager::FEATURE_SUB_HEADER, $this->featureCaption) ? $this->featureCaption[Manager::FEATURE_SUB_HEADER] : 'Sub Header' ));
                    }else if($feature == Manager::FEATURE_EXCERPT){
                        $this->addControl(new StandardEditor(Manager::FEATURE_EXCERPT))
                            ->setCaption((key_exists(Manager::FEATURE_EXCERPT, $this->featureCaption) ? $this->featureCaption[Manager::FEATURE_EXCERPT] : 'Excerpt' ));
                    }
                }
            }
            //attaching filters to all controls from parent control
            $filters = $this->getParentControl()->getFilters();
            $allowedType = array(
                ControlAbstract::TYPE_CONTROL_EDITOR,
                ControlAbstract::TYPE_CONTROL_TEXT,
                ControlAbstract::TYPE_CONTROL_TEXTAREA
            );
            if(!empty($filters)){
                foreach($this->controls as $control){
                    if(!in_array($control->getType(), $allowedType)) continue;
                    foreach($filters as $filter)
                        $control->registerFilter($filter);
                }
            }
            //Attaching fields extension
            foreach($this->featuresList as $feature){
                if(key_exists($feature, $this->featuresExtensionsList)){
                    foreach($this->featuresExtensionsList[$feature] as $extension){
                        if(class_exists($extension)){
                            if(strcasecmp($extension, '\MediaTown\Frameworks\FrontendEditor\Controls\Extensions\Animate') == 0)
                                $this->getControlByName($feature)->registerExtension(new $extension("Animate"));
                            elseif(strcasecmp($extension, '\MediaTown\Frameworks\FrontendEditor\Controls\Extensions\BackgroundPosition') == 0)
                                $this->getControlByName($feature)->registerExtension(new $extension("BPosition"));
                            elseif(strcasecmp($extension, '\MediaTown\Frameworks\FrontendEditor\Controls\Extensions\BackgroundParallax') == 0)
                                $this->getControlByName($feature)->registerExtension(new $extension("Parallax"));
                        }
                    }
                }
            }
        }
        
        public function render(){
            echo '<form class="form" method="post" onsubmit="return false;">';
            foreach($this->controls as $control){
                echo 
                    '<div class="form-group">
                        <label class="control-label">'.$control->getCaption().'</label>
                        '.$control->render().$control->renderExtensions().'
                    </div>';
            }
            echo '</form>';
            echo 
                '<script>
                    $(".editor-extension-collapse").on("show.bs.collapse", function(){
                        var currentCollapseId = $(this).attr("id");
                        $(".editor-extension-collapse").each(function(i, e){
                            if($(e).attr("id") != currentCollapseId)
                                $(e).collapse("hide"); 
                        });
                    });
                </script>';
        }
        
        public function saveControl(){
            foreach($this->controls as $control){
                $control->saveControl();
            }
            $this->saveExtensions();
        }
        
    }