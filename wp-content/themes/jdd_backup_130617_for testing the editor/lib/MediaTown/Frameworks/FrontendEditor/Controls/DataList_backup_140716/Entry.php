<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls\DataList;
    
    class Entry extends \MediaTown\Frameworks\FrontendEditor\ControlAbstract{
        
        private $featuresList = null;
        
        public function __construct($featuresList){
            parent::__construct(uniqid('DataListEntryId_'), uniqid('DataListEntryName_'));
            $this->featuresList = $featuresList;
        }
        
        public function init(){
            if(is_array($this->featuresList)){
                foreach($this->featuresList as $feature){
                    if($feature == Manager::FEATURE_BACKGROUD_IMAGE){
                        $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader(Manager::FEATURE_BACKGROUD_IMAGE))
                            ->setCaption("Background Image");
                    }else if($feature == Manager::FEATURE_CONTENT){
                        $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor(Manager::FEATURE_CONTENT))
                            ->setCaption("Content");
                    }else if($feature == Manager::FEATURE_HEADER){
                        $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox(Manager::FEATURE_HEADER))
                            ->setCaption("Header");
                    }else if($feature == Manager::FEATURE_IMAGE){
                        $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader(Manager::FEATURE_IMAGE))
                            ->setCaption("Image");
                    }else if($feature == Manager::FEATURE_LINK_CAPTION){
                        $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox(Manager::FEATURE_LINK_CAPTION))
                            ->setCaption("Link Caption");
                    }else if($feature == Manager::FEATURE_LINK_TRAGET){
                        $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\DropDown(Manager::FEATURE_LINK_TRAGET))
                            ->setCaption("Link Target")
                            ->setOptions(array('_blank' => 'New Page', '_self' => 'Same Page'))
                            ->setValue('_blank');
                    }else if($feature == Manager::FEATURE_LINK_URL){
                        $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox(Manager::FEATURE_LINK_URL))
                            ->setCaption("Link URL <small>( must start with http:// | https:// )</small>");
                    }else if($feature == Manager::FEATURE_OVERLAY_COLOR){
                        $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker(Manager::FEATURE_OVERLAY_COLOR))
                            ->setCaption("Overlay Color");
                    }else if($feature == Manager::FEATURE_SUB_HEADER){
                        $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textarea(Manager::FEATURE_SUB_HEADER))
                            ->setCaption("Sub Header");
                    }
                }
            }
            //attaching filters to all controls from parent control
            $filters = $this->getParentControl()->getFilters();
            $allowedType = array(
                \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_EDITOR,
                \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_TEXT,
                \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_TEXTAREA
            );
            if(!empty($filters)){
                foreach($this->controls as $control){
                    if(!in_array($control->getType(), $allowedType)) continue;
                    foreach($filters as $filter)
                        $control->registerFilter($filter);
                }
            }
        }
        
        public function render(){
            echo '<form class="form" method="post" onsubmit="return false;">';
            foreach($this->controls as $control){
                echo 
                    '<div class="form-group">
                        <label class="control-label">'.$control->getCaption().'</label>
                        '.$control->render().'
                    </div>';
            }
            echo '</form>';
        }
        
        public function saveControl(){
            foreach($this->controls as $control){
                $control->saveControl();
            }
        }
        
    }