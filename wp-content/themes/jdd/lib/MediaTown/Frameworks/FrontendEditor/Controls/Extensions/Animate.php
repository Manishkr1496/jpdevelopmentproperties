<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls\Extensions;
    
    final class Animate extends \MediaTown\Frameworks\FrontendEditor\ControlExtensionAbstract {
        
        private $_animationClass;
        private $_animationDelay; // in millisecond
        private $_animateRepeat;
        
        public function __construct($name){
            parent::__construct(uniqid('AnimateExtension_'), $name);
        }
        
        public function init(){
            $this->_animationClass = "";
            $this->_animationDelay = 0;
            $this->_animateRepeat = 1;
            $this->setLauncherCaption("Animate");
        }
        
        public function render(){
            echo 
               '<hr /><div class="form-group">
                    <label class="control-label">Animation Type: <small>( <a href="http://daneden.github.io/animate.css/" target="_blank">Test Animation</a> )</small></label>
                    <select class="form-control" name="animate['.$this->getId().'][type]">
                        <option value="">--- No Animation ---</option>
                        <optgroup label="Attention Seekers">
                          <option value="bounce" '.($this->_animationClass == 'bounce' ? 'selected=""' : '').'>bounce</option>
                          <option value="flash" '.($this->_animationClass == 'flash' ? 'selected=""' : '').'>flash</option>
                          <option value="pulse" '.($this->_animationClass == 'pulse' ? 'selected=""' : '').'>pulse</option>
                          <option value="rubberBand" '.($this->_animationClass == 'rubberBand' ? 'selected=""' : '').'>rubberBand</option>
                          <option value="shake" '.($this->_animationClass == 'shake' ? 'selected=""' : '').'>shake</option>
                          <option value="swing" '.($this->_animationClass == 'swing' ? 'selected=""' : '').'>swing</option>
                          <option value="tada" '.($this->_animationClass == 'tada' ? 'selected=""' : '').'>tada</option>
                          <option value="wobble" '.($this->_animationClass == 'wobble' ? 'selected=""' : '').'>wobble</option>
                          <option value="jello" '.($this->_animationClass == 'jello' ? 'selected=""' : '').'>jello</option>
                        </optgroup>
                        <optgroup label="Bouncing Entrances">
                          <option value="bounceIn" '.($this->_animationClass == 'bounceIn' ? 'selected=""' : '').'>bounceIn</option>
                          <option value="bounceInDown" '.($this->_animationClass == 'bounceInDown' ? 'selected=""' : '').'>bounceInDown</option>
                          <option value="bounceInLeft" '.($this->_animationClass == 'bounceInLeft' ? 'selected=""' : '').'>bounceInLeft</option>
                          <option value="bounceInRight" '.($this->_animationClass == 'bounceInRight' ? 'selected=""' : '').'>bounceInRight</option>
                          <option value="bounceInUp" '.($this->_animationClass == 'bounceInUp' ? 'selected=""' : '').'>bounceInUp</option>
                        </optgroup>
                        <optgroup label="Bouncing Exits">
                          <option value="bounceOut" '.($this->_animationClass == 'bounceOut' ? 'selected=""' : '').'>bounceOut</option>
                          <option value="bounceOutDown" '.($this->_animationClass == 'bounceOutDown' ? 'selected=""' : '').'>bounceOutDown</option>
                          <option value="bounceOutLeft" '.($this->_animationClass == 'bounceOutLeft' ? 'selected=""' : '').'>bounceOutLeft</option>
                          <option value="bounceOutRight" '.($this->_animationClass == 'bounceOutRight' ? 'selected=""' : '').'>bounceOutRight</option>
                          <option value="bounceOutUp" '.($this->_animationClass == 'bounceOutUp' ? 'selected=""' : '').'>bounceOutUp</option>
                        </optgroup>
                        <optgroup label="Fading Entrances">
                          <option value="fadeIn" '.($this->_animationClass == 'fadeIn' ? 'selected=""' : '').'>fadeIn</option>
                          <option value="fadeInDown" '.($this->_animationClass == 'fadeInDown' ? 'selected=""' : '').'>fadeInDown</option>
                          <option value="fadeInDownBig" '.($this->_animationClass == 'fadeInDownBig' ? 'selected=""' : '').'>fadeInDownBig</option>
                          <option value="fadeInLeft" '.($this->_animationClass == 'fadeInLeft' ? 'selected=""' : '').'>fadeInLeft</option>
                          <option value="fadeInLeftBig" '.($this->_animationClass == 'fadeInLeftBig' ? 'selected=""' : '').'>fadeInLeftBig</option>
                          <option value="fadeInRight" '.($this->_animationClass == 'fadeInRight' ? 'selected=""' : '').'>fadeInRight</option>
                          <option value="fadeInRightBig" '.($this->_animationClass == 'fadeInRightBig' ? 'selected=""' : '').'>fadeInRightBig</option>
                          <option value="fadeInUp" '.($this->_animationClass == 'fadeInUp' ? 'selected=""' : '').'>fadeInUp</option>
                          <option value="fadeInUpBig" '.($this->_animationClass == 'fadeInUpBig' ? 'selected=""' : '').'>fadeInUpBig</option>
                        </optgroup>
                        <optgroup label="Fading Exits">
                          <option value="fadeOut" '.($this->_animationClass == 'fadeOut' ? 'selected=""' : '').'>fadeOut</option>
                          <option value="fadeOutDown" '.($this->_animationClass == 'fadeOutDown' ? 'selected=""' : '').'>fadeOutDown</option>
                          <option value="fadeOutDownBig" '.($this->_animationClass == 'fadeOutDownBig' ? 'selected=""' : '').'>fadeOutDownBig</option>
                          <option value="fadeOutLeft" '.($this->_animationClass == 'fadeOutLeft' ? 'selected=""' : '').'>fadeOutLeft</option>
                          <option value="fadeOutLeftBig" '.($this->_animationClass == 'fadeOutLeftBig' ? 'selected=""' : '').'>fadeOutLeftBig</option>
                          <option value="fadeOutRight" '.($this->_animationClass == 'fadeOutRight' ? 'selected=""' : '').'>fadeOutRight</option>
                          <option value="fadeOutRightBig" '.($this->_animationClass == 'fadeOutRightBig' ? 'selected=""' : '').'>fadeOutRightBig</option>
                          <option value="fadeOutUp" '.($this->_animationClass == 'fadeOutUp' ? 'selected=""' : '').'>fadeOutUp</option>
                          <option value="fadeOutUpBig" '.($this->_animationClass == 'fadeOutUpBig' ? 'selected=""' : '').'>fadeOutUpBig</option>
                        </optgroup>
                        <optgroup label="Flippers">
                          <option value="flip" '.($this->_animationClass == 'flip' ? 'selected=""' : '').'>flip</option>
                          <option value="flipInX" '.($this->_animationClass == 'flipInX' ? 'selected=""' : '').'>flipInX</option>
                          <option value="flipInY" '.($this->_animationClass == 'flipInY' ? 'selected=""' : '').'>flipInY</option>
                          <option value="flipOutX" '.($this->_animationClass == 'flipOutX' ? 'selected=""' : '').'>flipOutX</option>
                          <option value="flipOutY" '.($this->_animationClass == 'flipOutY' ? 'selected=""' : '').'>flipOutY</option>
                        </optgroup>
                        <optgroup label="Lightspeed">
                          <option value="lightSpeedIn" '.($this->_animationClass == 'lightSpeedIn' ? 'selected=""' : '').'>lightSpeedIn</option>
                          <option value="lightSpeedOut" '.($this->_animationClass == 'lightSpeedOut' ? 'selected=""' : '').'>lightSpeedOut</option>
                        </optgroup>
                        <optgroup label="Rotating Entrances">
                          <option value="rotateIn" '.($this->_animationClass == 'rotateIn' ? 'selected=""' : '').'>rotateIn</option>
                          <option value="rotateInDownLeft" '.($this->_animationClass == 'rotateInDownLeft' ? 'selected=""' : '').'>rotateInDownLeft</option>
                          <option value="rotateInDownRight" '.($this->_animationClass == 'rotateInDownRight' ? 'selected=""' : '').'>rotateInDownRight</option>
                          <option value="rotateInUpLeft" '.($this->_animationClass == 'rotateInUpLeft' ? 'selected=""' : '').'>rotateInUpLeft</option>
                          <option value="rotateInUpRight" '.($this->_animationClass == 'rotateInUpRight' ? 'selected=""' : '').'>rotateInUpRight</option>
                        </optgroup>
                        <optgroup label="Rotating Exits">
                          <option value="rotateOut" '.($this->_animationClass == 'rotateOut' ? 'selected=""' : '').'>rotateOut</option>
                          <option value="rotateOutDownLeft" '.($this->_animationClass == 'rotateOutDownLeft' ? 'selected=""' : '').'>rotateOutDownLeft</option>
                          <option value="rotateOutDownRight" '.($this->_animationClass == 'rotateOutDownRight' ? 'selected=""' : '').'>rotateOutDownRight</option>
                          <option value="rotateOutUpLeft" '.($this->_animationClass == 'rotateOutUpLeft' ? 'selected=""' : '').'>rotateOutUpLeft</option>
                          <option value="rotateOutUpRight" '.($this->_animationClass == 'rotateOutUpRight' ? 'selected=""' : '').'>rotateOutUpRight</option>
                        </optgroup>
                        <optgroup label="Sliding Entrances">
                          <option value="slideInUp" '.($this->_animationClass == 'slideInUp' ? 'selected=""' : '').'>slideInUp</option>
                          <option value="slideInDown" '.($this->_animationClass == 'slideInDown' ? 'selected=""' : '').'>slideInDown</option>
                          <option value="slideInLeft" '.($this->_animationClass == 'slideInLeft' ? 'selected=""' : '').'>slideInLeft</option>
                          <option value="slideInRight" '.($this->_animationClass == 'slideInRight' ? 'selected=""' : '').'>slideInRight</option>
                        </optgroup>
                        <optgroup label="Sliding Exits">
                          <option value="slideOutUp" '.($this->_animationClass == 'slideOutUp' ? 'selected=""' : '').'>slideOutUp</option>
                          <option value="slideOutDown" '.($this->_animationClass == 'slideOutDown' ? 'selected=""' : '').'>slideOutDown</option>
                          <option value="slideOutLeft" '.($this->_animationClass == 'slideOutLeft' ? 'selected=""' : '').'>slideOutLeft</option>
                          <option value="slideOutRight" '.($this->_animationClass == 'slideOutRight' ? 'selected=""' : '').'>slideOutRight</option>
                        </optgroup>
                        <optgroup label="Zoom Entrances">
                          <option value="zoomIn" '.($this->_animationClass == 'zoomIn' ? 'selected=""' : '').'>zoomIn</option>
                          <option value="zoomInDown" '.($this->_animationClass == 'zoomInDown' ? 'selected=""' : '').'>zoomInDown</option>
                          <option value="zoomInLeft" '.($this->_animationClass == 'zoomInLeft' ? 'selected=""' : '').'>zoomInLeft</option>
                          <option value="zoomInRight" '.($this->_animationClass == 'zoomInRight' ? 'selected=""' : '').'>zoomInRight</option>
                          <option value="zoomInUp" '.($this->_animationClass == 'zoomInUp' ? 'selected=""' : '').'>zoomInUp</option>
                        </optgroup>
                        <optgroup label="Zoom Exits">
                          <option value="zoomOut" '.($this->_animationClass == 'zoomOut' ? 'selected=""' : '').'>zoomOut</option>
                          <option value="zoomOutDown" '.($this->_animationClass == 'zoomOutDown' ? 'selected=""' : '').'>zoomOutDown</option>
                          <option value="zoomOutLeft" '.($this->_animationClass == 'zoomOutLeft' ? 'selected=""' : '').'>zoomOutLeft</option>
                          <option value="zoomOutRight" '.($this->_animationClass == 'zoomOutRight' ? 'selected=""' : '').'>zoomOutRight</option>
                          <option value="zoomOutUp" '.($this->_animationClass == 'zoomOutUp' ? 'selected=""' : '').'>zoomOutUp</option>
                        </optgroup>
                        <optgroup label="Specials">
                          <option value="hinge" '.($this->_animationClass == 'hinge' ? 'selected=""' : '').'>hinge</option>
                          <option value="rollIn" '.($this->_animationClass == 'rollIn' ? 'selected=""' : '').'>rollIn</option>
                          <option value="rollOut" '.($this->_animationClass == 'rollOut' ? 'selected=""' : '').'>rollOut</option>
                        </optgroup>
                    </select>
                </div>
                <div class="form-group">
                    <label class="control-label">Animation Delay:</label>
                    <select class="form-control" name="animate['.$this->getId().'][delay]">
                        <option value="0ms" '.($this->_animationDelay == '0ms' ? 'selected=""' : '').'>0s</option>
                        <option value="50ms" '.($this->_animationDelay == '50ms' ? 'selected=""' : '').'>0.05 sec</option>
                        <option value="100ms" '.($this->_animationDelay == '100ms' ? 'selected=""' : '').'>0.10 sec</option>
                        <option value="150ms" '.($this->_animationDelay == '150ms' ? 'selected=""' : '').'>0.15 sec</option>
                        <option value="200ms" '.($this->_animationDelay == '200ms' ? 'selected=""' : '').'>0.20 sec</option>
                        <option value="250ms" '.($this->_animationDelay == '250ms' ? 'selected=""' : '').'>0.25 sec</option>
                        <option value="300ms" '.($this->_animationDelay == '300ms' ? 'selected=""' : '').'>0.30 sec</option>
                        <option value="350ms" '.($this->_animationDelay == '350ms' ? 'selected=""' : '').'>0.35 sec</option>
                        <option value="400ms" '.($this->_animationDelay == '400ms' ? 'selected=""' : '').'>0.40 sec</option>
                        <option value="450ms" '.($this->_animationDelay == '450ms' ? 'selected=""' : '').'>0.45 sec</option>
                        <option value="500ms" '.($this->_animationDelay == '500ms' ? 'selected=""' : '').'>0.50 sec</option>
                        <option value="550ms" '.($this->_animationDelay == '550ms' ? 'selected=""' : '').'>0.55 sec</option>
                        <option value="600ms" '.($this->_animationDelay == '600ms' ? 'selected=""' : '').'>0.60 sec</option>
                        <option value="650ms" '.($this->_animationDelay == '650ms' ? 'selected=""' : '').'>0.65 sec</option>
                        <option value="700ms" '.($this->_animationDelay == '700ms' ? 'selected=""' : '').'>0.70 sec</option>
                        <option value="750ms" '.($this->_animationDelay == '750ms' ? 'selected=""' : '').'>0.75 sec</option>
                        <option value="800ms" '.($this->_animationDelay == '800ms' ? 'selected=""' : '').'>0.80 sec</option>
                        <option value="850ms" '.($this->_animationDelay == '850ms' ? 'selected=""' : '').'>0.85 sec</option>
                        <option value="900ms" '.($this->_animationDelay == '900ms' ? 'selected=""' : '').'>0.90 sec</option>
                        <option value="950ms" '.($this->_animationDelay == '950ms' ? 'selected=""' : '').'>0.95 sec</option>
                        <option value="1000ms" '.($this->_animationDelay == '1000ms' ? 'selected=""' : '').'>1.00 sec</option>
                        <option value="1250ms" '.($this->_animationDelay == '1250ms' ? 'selected=""' : '').'>1.25 sec</option>
                        <option value="1500ms" '.($this->_animationDelay == '1500ms' ? 'selected=""' : '').'>1.50 sec</option>
                        <option value="1750ms" '.($this->_animationDelay == '1750ms' ? 'selected=""' : '').'>1.75 sec</option>
                        <option value="2000ms" '.($this->_animationDelay == '2000ms' ? 'selected=""' : '').'>2.00 sec</option>
                        <option value="2500ms" '.($this->_animationDelay == '2500ms' ? 'selected=""' : '').'>2.50 sec</option>
                        <option value="3000ms" '.($this->_animationDelay == '3000ms' ? 'selected=""' : '').'>3.00 sec</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="control-label">Repeat Animation:</label>
                    <select class="form-control" name="animate['.$this->getId().'][repeat]">
                        <option value="1" '.($this->_animateRepeat == '1' ? 'selected=""' : '').'>No repeat</option>
                        <option value="2" '.($this->_animateRepeat == '2' ? 'selected=""' : '').'>Twice</option>
                        <option value="3" '.($this->_animateRepeat == '3' ? 'selected=""' : '').'>Thrice</option>
                        <option value="infinite" '.($this->_animateRepeat == 'infinite' ? 'selected=""' : '').'>Indefinitely</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="button" class="btn btn-default btn-sm btn-fill" data-toggle="collapse" data-target="#collapse-'.$this->getId().'"><i class="fa fa-close"></i> Close</button>
                </div>';
        }
        
        /**
         * Animate::getAnimateData()
         * Returns the animation attributes to be directly used in any html element opening tag
         * 
         * @return
         */
        public function getData(){
            if(!empty($this->_animationClass)){
                return ' data-animation="'.$this->_animationClass.'" data-animation-delay="'.$this->_animationDelay.'" data-animation-repeat="'.$this->_animateRepeat.'"';
            }
        }
        
        public function save(){
            $extensionId = $this->getId();
            if(isset($_REQUEST['animate'][$extensionId]['type'])){
                $this->_animationClass = $_REQUEST['animate'][$extensionId]['type'];
            }
            if(isset($_REQUEST['animate'][$extensionId]['delay'])){
                $this->_animationDelay = $_REQUEST['animate'][$extensionId]['delay'];
            }
            if(isset($_REQUEST['animate'][$extensionId]['repeat'])){
                $this->_animateRepeat = $_REQUEST['animate'][$extensionId]['repeat'];
            }
        }
        
    }