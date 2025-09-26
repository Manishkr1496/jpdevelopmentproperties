<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls\Extensions;
    
    final class BackgroundParallax extends \MediaTown\Frameworks\FrontendEditor\ControlExtensionAbstract{
        
        private $_speed;
        private $_zIndex;
        private $_enableParallax;
        private $_positionX;
        private $_positionY;
        
        public function __construct($name){
            parent::__construct(uniqid('BackgroundParallax_'), $name);
        }
        
        public function init(){
            if(!in_array($this->control->getType(), array(\MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_IMAGE, \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_CUSTOM)))
                throw new Exception('Background Parallax can be enabled for only control of type IMAGE and CUSTOM');
            $this->_speed = 0.2;
            $this->_zIndex = -100;
            $this->_enableParallax = false;
            $this->_positionX = 'center';
            $this->_positionY = 'center';
            $this->setLauncherCaption("Background Parallax");
        }
        
        /**
         * BackgroundParallax::getParallaxData()
         * It will use the image from the control ( to which it is register ), if its ImageUploader
         * else you need to pass image url
         * 
         * @param string $image
         * @return
         */
        public function getData($image = null){
            $imageSrc = $image;
            if($imageSrc == null){
                if($this->control instanceof \MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader)
                    $imageSrc = $this->control->getFullImage();
            }
            if($this->_enableParallax)
                return ' data-parallax="scroll" data-image-src="'.$imageSrc.'" data-speed="'.$this->_speed.'" data-z-index="'.$this->_zIndex.'" data-position-x="'.$this->_positionX.'" data-position-y="'.$this->_positionY.'"';
            return null;
        }
        
        public function isEnabled(){
            return $this->_enableParallax;
        }
        
        public function render(){
            echo 
               '<hr />
                <div class="form-group">
                    <label class="radio-inline">
                        <input type="radio" name="parallax['.$this->getId().'][enable]" value="1" '.($this->_enableParallax ? 'checked="checked"' : '').' /> Yes, enable parallax   
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="parallax['.$this->getId().'][enable]" value="0" '.($this->_enableParallax ? '' : 'checked="checked"').' /> No, disable this
                    </label>
                </div>
                <div class="form-group">
                    <label class="control-label">Alignment:</label>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="input-group">
                                <span class="input-group-addon">Horizontal</span>
                                <select class="form-control" name="parallax['.$this->getId().'][positionx]">
                                    <option value="center" '.($this->_positionX == 'center' ? 'selected=""' : '').'>Center</option>
                                    <option value="top" '.($this->_positionX == 'top' ? 'selected=""' : '').'>Top</option>
                                    <option value="bottom" '.($this->_positionX == 'bottom' ? 'selected=""' : '').'>Bottom</option>
                                    <option value="left" '.($this->_positionX == 'left' ? 'selected=""' : '').'>Left</option>
                                    <option value="right" '.($this->_positionX == 'right' ? 'selected=""' : '').'>Right</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <span class="input-group-addon">Vertical</span>
                                <select class="form-control" name="parallax['.$this->getId().'][positiony]">
                                    <option value="center" '.($this->_positionY == 'center' ? 'selected=""' : '').'>Center</option>
                                    <option value="top" '.($this->_positionY == 'top' ? 'selected=""' : '').'>Top</option>
                                    <option value="bottom" '.($this->_positionY == 'bottom' ? 'selected=""' : '').'>Bottom</option>
                                    <option value="left" '.($this->_positionY == 'left' ? 'selected=""' : '').'>Left</option>
                                    <option value="right" '.($this->_positionY == 'right' ? 'selected=""' : '').'>Right</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label">Parallax Speed:</label>
                    <select class="form-control" name="parallax['.$this->getId().'][speed]">
                        <option value="0.1" '.($this->_speed == 0.1 ? 'selected=""' : '').'>10% of scroll speed</option>
                        <option value="0.2" '.($this->_speed == 0.2 ? 'selected=""' : '').'>20% of scroll speed</option>
                        <option value="0.3" '.($this->_speed == 0.3 ? 'selected=""' : '').'>30% of scroll speed</option>
                        <option value="0.4" '.($this->_speed == 0.4 ? 'selected=""' : '').'>40% of scroll speed</option>
                        <option value="0.5" '.($this->_speed == 0.5 ? 'selected=""' : '').'>50% of scroll speed</option>
                        <option value="0.6" '.($this->_speed == 0.6 ? 'selected=""' : '').'>60% of scroll speed</option>
                        <option value="0.7" '.($this->_speed == 0.7 ? 'selected=""' : '').'>70% of scroll speed</option>
                        <option value="0.8" '.($this->_speed == 0.8 ? 'selected=""' : '').'>80% of scroll speed</option>
                        <option value="0.9" '.($this->_speed == 0.9 ? 'selected=""' : '').'>90% of scroll speed</option>
                        <option value="1.0" '.($this->_speed == 1.0 ? 'selected=""' : '').'>100% of scroll speed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="control-label">Parallax Z-Index: <small>( do not edit this if you don\'t understand )</small></label>
                    <input type="text" class="form-control" name="parallax['.$this->getId().'][zindex]" value="'.$this->_zIndex.'" />
                </div>
                <div class="form-group">
                    <button type="button" class="btn btn-sm btn-default btn-fill" data-toggle="collapse" data-target="#collapse-'.$this->getId().'"><i class="fa fa-close"></i> Close</button>
                </div>
               ';
        }
        
        public function save(){
            $extensionId = $this->getId();
            if(isset($_REQUEST['parallax'][$extensionId]['enable']))
                $this->_enableParallax = (bool)$_REQUEST['parallax'][$extensionId]['enable'];
            if(isset($_REQUEST['parallax'][$extensionId]['positionx']))
                $this->_positionX = $_REQUEST['parallax'][$extensionId]['positionx'];
            if(isset($_REQUEST['parallax'][$extensionId]['positiony']))
                $this->_positionY = $_REQUEST['parallax'][$extensionId]['positiony'];
            if(isset($_REQUEST['parallax'][$extensionId]['speed']))
                $this->_speed = $_REQUEST['parallax'][$extensionId]['speed'];
            if(isset($_REQUEST['parallax'][$extensionId]['zindex']) and is_numeric($_REQUEST['parallax'][$extensionId]['zindex']))
                $this->_zIndex = $_REQUEST['parallax'][$extensionId]['zindex'];
        }
        
    }