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
        private $featuresExtensionsList = array();
        private $featureCaption = array();
        
        /**
         * Manager::__construct()
         * You can pass array of features list as second parameter, and
         * custom manager view script as third parameter, and
         * array of filters as fourth parameter
         * 
         * @param string $name
         * @param array $featuresList 
         * @param array $featuresExtensionsList
         * @param string $managerViewScript
         * @return void
         */
        public function __construct($name, $featuresList = null, $featuresExtensionsList = null, $managerViewScript = null){
            parent::__construct(uniqid('DATALIST_'), $name, \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_MANAGER);
            if($featuresList !== null)
                $this->featuresList = $featuresList;
            if($featuresExtensionsList !== null)
                $this->featuresExtensionsList = $featuresExtensionsList;
            $this->managerViewScript = $managerViewScript;
        }
        
        /**
         * Manager::setFeatureCaption()
         * 
         * @param string $feature
         * @param string $caption
         * @return Manager
         */
        public function setFeatureCaption($feature, $caption){
            $this->featureCaption[$feature] = $caption;
            return $this;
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
            $control = new Entry($this->featuresList, $this->featuresExtensionsList, $this->featureCaption);
            $control->setParentControl($this);
            $this->addControl($control);
            return $control;
        }
        
    }