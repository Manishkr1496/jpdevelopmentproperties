<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;

    class InlineEditor extends CMSControl{
        
        const RETURN_TYPE_ONLY_VALUE = "onlyValue";
        const RETURN_TYPE_WITH_META = "withMeta";
        
        private $cssClass; 
        private $originalContent;
        
        public function __construct($name){
            usleep(10);
            parent::__construct(uniqid('CMSControlInlineEditor_'), $name, CMSControl::TYPE_CONTROL_INLINE_EDITOR);
            $this->cssClass = array();
            $this->originalContent = null;
        }
        
        public function render($toolbar = 'Inline'){
            if(CMSEngine::$isEditorEnabled){
                CMSEngine::getInstance()->registerFooterCode("<script>CKEDITOR.inline('". $this->getId()."', {toolbar: '".$toolbar."'}); </script>");
            }
        }
        
        public function setCssClass($cssClass){
            if(is_string($cssClass))
                $this->cssClass[] = $cssClass;
            elseif(is_array($cssClass))
                $this->cssClass = array_merge($this->cssClass, $cssClass);
        }

        /**
         * InlineEditor::setOriginalValue()
         *
         * @param string $value
         * @return $this
         */
        public function setOriginalValue($value){
            $this->originalContent = $value;
            $this->setValue($value);
            return $this;
        }

        /**
         * InlineEditor::resetOriginalContent()
         *
         * @return $this
         */
        public function resetOriginalContent(){
            if($this->getParentControl() !== null and in_array($this->getParentControl()->getType(), array(CMSControl::TYPE_CONTROL_EDITOR)))
                $this->getParentControl()->setValue($this->originalContent);
            $this->setValue($this->originalContent);
            return $this;
        }
        
        public function saveControl(){ 
            $request = Request::getInstance();
            $this->setValue($request->{$this->getName()});
            if($this->getParentControl() !== null and in_array($this->getParentControl()->getType(), array(CMSControl::TYPE_CONTROL_EDITOR)))
                $this->getParentControl()->setValue($request->{$this->getName()});   
            $this->saveExtensions();
        }
        
        public function getValue($returnType = InlineEditor::RETURN_TYPE_ONLY_VALUE, $forceReturnType = false){
            if(CMSEngine::$isEditorEnabled and !$forceReturnType) 
                $returnType = InlineEditor::RETURN_TYPE_WITH_META;
            $returnValue = $this->value;
            switch($returnType){
                case self::RETURN_TYPE_ONLY_VALUE:{
                    if(count($this->filters) > 0){
                        foreach($this->filters as $filter){
                            $returnValue = $filter->filter($returnValue);
                        }
                    }
                    break; 
                }
                case self::RETURN_TYPE_WITH_META: {
                    if(count($this->filters) > 0){
                        foreach($this->filters as $filter){
                            $returnValue = $filter->filter($returnValue);
                        }
                    }
                    if($this->getParentControl() !== null and in_array($this->getParentControl()->getType(), array(CMSControl::TYPE_CONTROL_TEXT, CMSControl::TYPE_CONTROL_TEXTAREA, CMSControl::TYPE_CONTROL_EDITOR)))
                        $returnValue = '<div class="'.implode(" ", $this->cssClass).'" id="'.$this->getId().'" data-inline-parent-control-id="'.$this->getParentControl()->getId().'" data-inline-parent-control-name="'.$this->getParentControl()->getName().'"  data-inline-editor-name="'.$this->getName().'" '.(CMSEngine::$isEditorEnabled ? 'contenteditable="true"' : '').'>' . $returnValue . '</div>';                        
                    else
                        $returnValue = '<div class="'.implode(" ", $this->cssClass).'" id="'.$this->getId().'" data-inline-editor-name="'.$this->getName().'" '.(CMSEngine::$isEditorEnabled ? 'contenteditable="true"' : '').'>' . $returnValue . '</div>';
                    break;
                }
            }
            $returnValue = preg_replace('#\?\?#', '', $returnValue);
            return $returnValue;
        }
        
    }