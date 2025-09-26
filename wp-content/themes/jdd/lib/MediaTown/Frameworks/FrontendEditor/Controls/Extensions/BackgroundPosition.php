<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls\Extensions;
    
    final class BackgroundPosition extends \MediaTown\Frameworks\FrontendEditor\ControlExtensionAbstract{
        
        private $_position;
        
        public function __construct($name){
            parent::__construct(uniqid('BackgroundPosition_'), $name);
        }
        
        public function init(){
            if(!in_array($this->control->getType(), array(\MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_IMAGE, \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_CUSTOM)))
                throw new Exception('Background Parallax can be enabled for only control of type IMAGE and CUSTOM');
            $this->_position = "center";
            $this->setLauncherCaption("Background Position");
        }
        
        public function getData(){
            return ' background-position: '.$this->_position.';';
        }
        
        public function render(){
            echo 
               '<hr />
                <p><i class="fa fa-info-circle"></i> This is not effective, if "Background Parallax" extension is enabled</p>
                <div class="form-group">
                    <label class="control-label">Background Image Position:</label>
                    <select name="bgposition['.$this->getId().'][position]" class="form-control">
                        <option value="center" '.( $this->_position == 'center' ? 'selected=""' : '' ).'>Center Aligned Vertically and Hortizontally</option>
                        <option value="left" '.( $this->_position == 'left' ? 'selected=""' : '' ).'>Left Aligned</option>
                        <option value="right" '.( $this->_position == 'right' ? 'selected=""' : '' ).'>Right Aligned</option>
                        <option value="top" '.( $this->_position == 'top' ? 'selected=""' : '' ).'>Top Aligned</option>
                        <option value="bottom" '.( $this->_position == 'bottom' ? 'selected=""' : '' ).'>Bottom Aligned</option>
                        <option value="top left" '.( $this->_position == 'top left' ? 'selected=""' : '' ).'>Top-Left Aligned</option>
                        <option value="bottom left" '.( $this->_position == 'bottom left' ? 'selected=""' : '' ).'>Bottom-Left Aligned</option>
                        <option value="top right" '.( $this->_position == 'top right' ? 'selected=""' : '' ).'>Top-Right Aligned</option>
                        <option value="bottom right" '.( $this->_position == 'bottom right' ? 'selected=""' : '' ).'>Bottom-Right Aligned</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="button" class="btn btn-default btn-sm" data-toggle="collapse" data-target="#collapse-'.$this->getId().'"><i class="fa fa-close"></i> Close</button>
                </div>
               ';
        }
        
        public function save(){
            $extensionId = $this->getId();
            if(isset($_REQUEST['bgposition'][$extensionId]['position']))
                $this->_position = $_REQUEST['bgposition'][$extensionId]['position'];
        }
    }