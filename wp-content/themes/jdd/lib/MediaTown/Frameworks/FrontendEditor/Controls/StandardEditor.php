<?php
    
    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;
    
    class StandardEditor extends CMSControl{
        
        private $_contentsCss;
        private $_fontNames;
        private $_fontStyles;
        
        public function __construct($name){
            usleep(10);
            parent::__construct(uniqid('CMSControlStandardEditor_'), $name, CMSControl::TYPE_CONTROL_EDITOR);
            $this->_fontNames = array(
                'Arial/Arial, Helvetica, sans-serif',
                'Comic Sans MS/Comic Sans MS, cursive',
                'Courier New/Courier New, Courier, monospace',
                'Georgia/Georgia, serif',
                'Lucida Sans Unicode/Lucida Sans Unicode, Lucida Grande, sans-serif',
                'Tahoma/Tahoma, Geneva, sans-serif',
                'Times New Roman/Times New Roman, Times, serif',
                'Trebuchet MS/Trebuchet MS, Helvetica, sans-serif',
                'Verdana/Verdana, Geneva, sans-serif'
            );
            $this->_fontStyles = null;
            $this->_contentsCss = null;
        }
        
        public function render(){
            $htmlCode = '<!-- CMSControlStandardEditor - id: '.$this->id.', name: '.$this->name.' -->' . "\n";
            $htmlCode .= '<textarea name="'.$this->name.'" id="'.$this->id.'">'.$this->value.'</textarea>';
            $htmlCode .= "<script> CKEDITOR.replace('".$this->name."', {toolbar: 'Standard'".
                ($this->_contentsCss == null ? '' : ", contentsCss:'".$this->_contentsCss."'").
                ($this->_fontNames == null ? '' : ", font_names: '".implode(";", $this->_fontNames).";'").
                ($this->_fontStyles == null ? '' : ", stylesSet: [".implode(",", $this->_fontStyles)."]").
                "}); </script>"; 
            return $htmlCode;
        }
        
        public function setEditorContentsCss($path){
            $this->_contentsCss = $path;
        }
        
        public function addFontName($fontName){
            if($this->_fontNames === null) $this->_fontNames = array();
            $this->_fontNames[] = $fontName;
        }
        
        public function addFontStyle($fontStyle){
            if($this->_fontStyles === null) $this->_fontStyles = array();
            $this->_fontStyles[] = $fontStyle;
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
        
    } 