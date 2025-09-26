<?php
    
    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;
    
    /**
     * CMSControlTextbox
     * 
     * @package GreatBuleResort - SalesSite
     * @author Baroon Bikas
     * @copyright 2015
     * @version $Id$
     * @access public
     */
    class Textbox extends CMSControl{
        
        private $cssClass;
        private $originalContent;
        
        /**
         * CMSControlTextbox::__construct()
         *
         * @param string $name
         * @return
         */
        public function __construct($name){
            usleep(10);
            parent::__construct(uniqid('CMSControlTextbox_'), $name, CMSControl::TYPE_CONTROL_TEXT);
            $this->cssClass = array('form-control');
        }
        
        
        /**
         * CMSControlTextbox::setCssClass()
         * Description: set css class for the control 
         * 
         * @param string|array $cssClass
         * @return
         */
        public function setCssClass($cssClass){
            if(is_string($cssClass))
                $this->cssClass[] = $cssClass;
            elseif(is_array($cssClass))
                $this->cssClass = array_merge($this->cssClass, $cssClass);
        }
        
        /**
         * CMSControlTextbox::render()
         * 
         * @return string html code representing the control
         */
        public function render(){
            $html = '<!-- CMSControlTextbox - id: '.$this->id.', name: '.$this->name.' -->' . "\n";
            $html .= '<input type="text" name="'.$this->name.'" class="'.implode(' ', $this->cssClass).'" value="'.htmlentities($this->value).'" />' . "\n";
            return $html;
        }
        
        public function saveControl(){ 
            $request = Request::getInstance();
            $this->setValue($request->{$this->getName()});   
            $this->saveExtensions();
        }
        
        /**
         * Textbox::setOriginalValue()
         * 
         * @param string $value
         * @return TextBox
         */
        public function setOriginalValue($value){
            $this->originalContent = $value;
            $this->value = $value;
            return $this;
        }
        
        /**
         * Textbox::resetOriginalContent()
         * 
         * @return TextBox
         */
        public function resetOriginalContent(){
            $this->value = $this->originalContent;
            return $this;   
        }
    }