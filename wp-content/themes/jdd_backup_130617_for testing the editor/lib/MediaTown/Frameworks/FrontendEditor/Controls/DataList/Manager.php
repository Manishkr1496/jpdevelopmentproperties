<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls\DataList;
    
    class Manager extends \MediaTown\Frameworks\FrontendEditor\ControlAbstract{
        
        const FEATURE_HEADER = "Header";
        const FEATURE_SUB_HEADER = "SubHeader";
        const FEATURE_IMAGE = "Image";
        const FEATURE_BACKGROUD_IMAGE = "BackgroundImage";
        const FEATURE_EXCERPT = "Excerpt";
        const FEATURE_CONTENT = "Content";
        const FEATURE_LINK_CAPTION = "LinkCaption";
        const FEATURE_LINK_URL = "LinkURL";
        const FEATURE_LINK_TRAGET = "LinkTarget";
        const FEATURE_OVERLAY_COLOR = "OverlayColor";
        
        private $managerViewScript = null;
        private $featuresList = array(
            self::FEATURE_HEADER, 
            self::FEATURE_IMAGE, 
            self::FEATURE_LINK_URL
        );
        private $controlsCaption = array(
            Manager::FEATURE_HEADER => "Header",
            Manager::FEATURE_SUB_HEADER => "Sub Header",
            Manager::FEATURE_IMAGE => "Image",
            Manager::FEATURE_BACKGROUD_IMAGE => "Background Image",
            Manager::FEATURE_EXCERPT => "Excerpt",
            Manager::FEATURE_CONTENT => "Content",
            Manager::FEATURE_LINK_CAPTION => "Link Caption",
            Manager::FEATURE_LINK_URL => "Link URL <small>( must start with http:// | https:// )</small>",
            Manager::FEATURE_LINK_TRAGET => "Link Target",
            Manager::FEATURE_OVERLAY_COLOR => "Overlay Color"
        );
        
        /**
         * Manager::__construct()
         * You can pass array of features list as second parameter, and
         * custom manager view script as third parameter, and
         * array of filters as fourth parameter
         * 
         * @param string $name
         * @param array $featuresList 
         * @param string $managerViewScript
         * @param array $filters
         * @return void
         */
        public function __construct($name, $featuresList = null, $customCaption = null, $managerViewScript = null){
            parent::__construct(uniqid('DATALIST_'), $name, \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_MANAGER);
            if($featuresList !== null)
                $this->featuresList = $featuresList;
            $this->managerViewScript = $managerViewScript;
            if(is_array($customCaption)){
                foreach($customCaption as $key => $value){
                    if(key_exists($key, $this->controlsCaption)){
                        $this->controlsCaption[$key] = $value;
                    }
                }
            }
        }
        
        public function render(){
            if($this->managerViewScript === null){
                require 'views/manager.phtml';
            }else{
                echo $this->managerViewScript;
            }
        } 
        
        public function saveControl(){
            if(isset($_REQUEST['corder'])){
                $orderedControls = array();
                foreach($_REQUEST['corder'] as $controlId){
                    foreach($this->controls as $control){
                        if(!$control instanceof \MediaTown\Frameworks\FrontendEditor\ControlAbstract) continue;
                        if($control->getId() == $controlId){
                            $orderedControls[] = $control;
                            break;
                        }
                    }
                }
                $this->controls = $orderedControls;
            }
        }
        
        public function addNewData(){
            $control = new Entry($this->featuresList, $this->controlsCaption);
            $control->setParentControl($this);
            $this->addControl($control);
            return $control;
        }
        
    }