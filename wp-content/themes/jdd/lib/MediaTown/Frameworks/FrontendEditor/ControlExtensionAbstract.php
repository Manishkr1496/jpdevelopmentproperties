<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    abstract class ControlExtensionAbstract {
        
        private $id;
        private $name;
        private $launcherCaption;
        protected $control; //instance of ControlAbstract to which it is attached
        
        /**
         * ControlExtensionAbstract::__construct()
         * 
         * @param string $id
         * @param string $name
         * @return ControlExtensionAbstract
         */
        public function __construct($id, $name){
            $this->id = $id;
            $this->name = $name;
            $this->launcherCaption = "";
        }
        
        /**
         * ControlExtensionAbstract::init()
         * Called to initialize the extension. Can be overidden in child class
         * 
         * @return void
         */
        public function init(){ }
        
        /**
         * ControlExtensionAbstract::getId()
         * 
         * @return string
         */
        public function getId(){
            return $this->id;
        }
        
        /**
         * ControlExtensionAbstract::getName()
         * 
         * @return string
         */
        public function getName(){
            return $this->name;
        }
        
        public function getLauncherCaption(){
            return $this->launcherCaption;
        }
        
        public function getControl(){
            return $this->control;
        }
        
        public function setControl(\MediaTown\Frameworks\FrontendEditor\ControlAbstract $control){
            $this->control = $control;
            return $this;
        }
        
        public function setLauncherCaption($caption){
            $this->launcherCaption = $caption;
            return $this;
        }
        
        /**
         * ControlExtensionAbstract::render()
         * Render extension UI in editor
         * 
         * @return void
         */
        abstract public function render();
        
        /**
         * ControlExtensionAbstract::save()
         * Save extension data. Must be called from within control save( ) method 
         * 
         * @return void
         */
        abstract public function save();
    }