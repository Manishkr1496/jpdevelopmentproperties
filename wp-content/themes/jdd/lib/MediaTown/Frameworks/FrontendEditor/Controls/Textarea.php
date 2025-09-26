<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;

    class Textarea extends CMSControl{
        
        private $cssClass;
        
        /**
         * CMSControlTextarea::__construct()
         * 
         * @param mixed $id
         * @param mixed $name
         * @return
         */
        public function __construct($name){
            usleep(10);
            parent::__construct(uniqid('CMSControlTextarea_'), $name, CMSControl::TYPE_CONTROL_TEXTAREA);
            $this->cssClass = array('form-control');
        }
        
        /**
         * CMSControlTextarea::setCssClass()
         * 
         * @param string|array $cssClass
         * @return
         */
        public function setCssClass($cssClass){
            if(is_string($cssClass))
                $this->cssClass[] = $cssClass;
            else if(is_array($cssClass))
                $this->cssClass = array_merge($this->cssClass, $cssClass);
        }
        
        /**
         * CMSControlTextarea::render()
         * 
         * @return string html code represeting the control
         */
        public function render(){
            $html = '<!-- CMSControlTextarea - id: '.$this->id.', name: '.$this->name.' -->';
            $html .= '<textarea id="'.$this->id.'" name="'.$this->name.'" class="'.implode(' ', $this->cssClass).'">'.$this->value.'</textarea>';
            return $html;
        }
        
        public function saveControl(){ 
            $request = Request::getInstance();
            $this->setValue($request->{$this->getName()});   
            $this->saveExtensions();
        }
        
        public function getValue(){
            if(count($this->filters) > 0){
                foreach($this->filters as $filter){
                    $this->value = $filter->filter($this->value);
                }
            }
            return $this->value;
        }
        
        /**
         * Textarea::setOriginalValue()
         * 
         * @param string $value
         * @return TextArea
         */
        public function setOriginalValue($value){
            $this->originalContent = $value;
            $this->value = $value;
            return $this;
        }
        
        /**
         * Textarea::resetOriginalContent()
         * 
         * @return TextArea
         */
        public function resetOriginalContent(){
            $this->value = $this->originalContent;
            return $this;   
        }
        
    }