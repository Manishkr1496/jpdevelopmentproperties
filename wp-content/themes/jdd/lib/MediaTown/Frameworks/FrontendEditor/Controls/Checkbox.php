<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;

    class Checkbox extends CMSControl{
        
        private $layout;
        
        /**
         * CMSControlCheckbox::__construct()
         * 
         * @param mixed $id
         * @param mixed $name
         * @param mixed $layout
         * @return
         */
        public function __construct($name, $layout = CMSControl::LAYOUT_VERTICAL){
            usleep(10);
            parent::__construct(uniqid('CMSControlCheckbox_'), $name, CMSControl::TYPE_CONTROL_CHECKBOX);
            $this->layout = $layout;
        }
        
        /**
         * CMSControlCheckbox::render()
         * 
         * @return string html code for control
         */
        public function render(){
            $html = '<!-- CMSControlCheckbox - id: '.$this->id.', name: '.$this->name.' -->';
            foreach($this->options as $value => $label){
                if((is_array($this->value) && in_array($value, $this->value)) || $this->value == $value)
                    $html .= '<label '.(($this->layout == CMSControl::LAYOUT_HORIZONTAL) ? 'style="display: inline-block; margin-right: 15px;"' : '' ).' ><input checked="checked" type="checkbox" name="'.$this->name.'[]" value="'.$value.'" /> '.$label.'</label>';
                else
                    $html .= '<label '.(($this->layout == CMSControl::LAYOUT_HORIZONTAL) ? 'style="display: inline-block; margin-right: 15px;"' : '' ).' ><input type="checkbox" name="'.$this->name.'[]" value="'.$value.'" /> '.$label.'</label>';
            }
            return $html;
        }
        
        public function saveControl(){ 
            $request = Request::getInstance();
            $this->setValue($request->{$this->getName()});   
            $this->saveExtensions();
        }
        
    }