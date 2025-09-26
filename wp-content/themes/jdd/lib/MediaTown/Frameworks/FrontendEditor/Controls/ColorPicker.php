<?php
    
    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;

    class ColorPicker extends CMSControl{
        
        public function __construct($name){
            usleep(10);
            parent::__construct(uniqid('CMSControlColorPicker_'), $name, CMSControl::TYPE_CONTROL_COLOR_PICKER);
        }
        
        public function render(){
            $htmlCode = '<!-- CMSControlColorPicker - id: '.$this->getId().', name: '.$this->getName().' -->' . "\n";
            $htmlCode .= '<input class="CMSEngine ColorPicker" type="text" name="'.$this->getName().'" id="'.$this->getId().'" value="'.$this->getValue().'" style="border-right-color: #'.$this->getValue().';" />' . "\n" .
                "<script>$('#".$this->getId()."').colpick({layout: 'hex', submit: 0, colorScheme: 'light', color: '".$this->getValue()."', onChange: function(hsb, hex, rgb, el, bySetColor){" .
                "$(el).css('border-color','#'+hex); if(!bySetColor) $(el).val(hex); }}).keyup(function(){ $(this).colpickSetColor(this.value); });</script>";
            return $htmlCode;
        }
        
        public function saveControl(){
            $this->setValue($this->getRequest()->{$this->getName()});
            $this->saveExtensions();
        }
        
    }