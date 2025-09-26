<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;

    class Radio extends CMSControl{
        
        private $layout;
        
        public function __construct($name, $layout = CMSControl::LAYOUT_VERTICAL){
            usleep(10);
            parent::__construct(uniqid('CMSControlRadio_'), $name, CMSControl::TYPE_CONTROL_RADIO);
            $this->layout = $layout;
        }
        
        public function render(){
            $html = '<!-- CMSControlRadio - id: '.$this->id.', name: '.$this->name.' -->';
            foreach($this->options as $value => $label){
                if($this->value == $value)
                    $html .= '<label '.(($this->layout == CMSControl::LAYOUT_HORIZONTAL) ? 'style="display: inline-block; margin-right: 15px; font-weight: 400;"' : 'style="margin: 0 15px; font-weight: 400;"' ).' ><input checked="checked" type="radio" name="'.$this->name.'" value="'.$value.'" /> '.$label.'</label>';
                else
                    $html .= '<label '.(($this->layout == CMSControl::LAYOUT_HORIZONTAL) ? 'style="display: inline-block; margin-right: 15px; font-weight: 400;"' : 'style="margin: 0 15px; font-weight: 400;"' ).' ><input type="radio" name="'.$this->name.'" value="'.$value.'" /> '.$label.'</label>';
            }
            return $html;
        }
        
        public function saveControl(){ 
            $request = Request::getInstance();
            $this->setValue($request->{$this->getName()});  
            $this->saveExtensions(); 
        }
        
    }