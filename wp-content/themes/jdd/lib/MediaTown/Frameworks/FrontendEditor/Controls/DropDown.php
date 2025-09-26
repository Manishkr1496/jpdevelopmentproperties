<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;

    class DropDown extends CMSControl{
        
        private $cssClass;
        
        public function __construct($name){
            usleep(10);
            parent::__construct(uniqid('CMSControlDropDown_'), $name);
            $this->cssClass = array('form-control');
        }
        
        public function setCssClass($cssClass){
            if(is_string($cssClass))
                $this->cssClass[] = $cssClass;
            else if(is_array($cssClass))
                $this->cssClass = array_merge($this->cssClass, $cssClass);
        }
        
        public function render(){
            $html = '<!-- CMSControlRadio - id: '.$this->id.', name: '.$this->name.' -->';
            $html .= '<select name="'.$this->name.'" id="'.$this->id.'" class="'.implode(' ', $this->cssClass).'">';
            foreach($this->options as $value => $label){
                if($this->value == $value)
                    $html .= '<option selected="selected" value="'.$value.'">'.$label.'</option>'; 
                else
                    $html .= '<option value="'.$value.'">'.$label.'</option>';
            }
            $html .= '</select>';
            return $html;
        }
        
        public function saveControl(){ 
            $request = Request::getInstance();
            $this->setValue($request->{$this->getName()});  
            $this->saveExtensions(); 
        }
        
    }