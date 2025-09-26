<?php
    
    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;
    
    class BasicEditor extends CMSControl{
        
        public function __construct($name){
            usleep(10);
            parent::__construct(uniqid('CMSControlBasicEditor_'), $name, CMSControl::TYPE_CONTROL_EDITOR);
        }
        
        public function render(){
            $htmlCode = '<!-- CMSControlBasicEditor - id: '.$this->id.', name: '.$this->name.' -->' . "\n";
            $htmlCode .= '<textarea name="'.$this->name.'" id="'.$this->id.'">'.$this->value.'</textarea>';
            $htmlCode .= "<script> CKEDITOR.replace('".$this->name."', {toolbar: 'Basic', allowedContent: true}); </script>"; 
            return $htmlCode;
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
         * BasicEditor::setOriginalValue()
         * 
         * @param mixed $value
         * @return
         */
        public function setOriginalValue($value){
            $this->value = $value;
            if($this->getAttachedInlineControl() !== null)
                $this->attachedInlineControl->setOriginalValue($value);
            return $this;
        }
    } 