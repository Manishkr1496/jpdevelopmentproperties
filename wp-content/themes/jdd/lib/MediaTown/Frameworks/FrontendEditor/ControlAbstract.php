<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\EditableAbstract as CMSEditable;
    use \MediaTown\Frameworks\FrontendEditor\FilterAbstract as CMSFilter;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;

    abstract class ControlAbstract{
        
        const TYPE_CONTROL_CHECKBOX = 'checkbox';
        const TYPE_CONTROL_RADIO = 'radio';
        const TYPE_CONTROL_TEXT = 'text';
        const TYPE_CONTROL_TEXTAREA = 'textarea';
        const TYPE_CONTROL_EDITOR = 'editor';
        const TYPE_CONTROL_INLINE_EDITOR = 'inline_editor';
        const TYPE_CONTROL_IMAGE = 'image';
        const TYPE_CONTROL_CUSTOM = 'custom';
        const TYPE_CONTROL_COLOR_PICKER = 'color_picker';
        const TYPE_CONTROL_PROXY = 'proxy_control';
        const TYPE_CONTROL_FILE = 'file';
        const TYPE_CONTROL_MANAGER = 'manager';
        
        const LAYOUT_VERTICAL = 'vertical';
        const LAYOUT_HORIZONTAL = 'horizontal';
        
        protected $id;
        protected $name;
        protected $caption;
        protected $type;
        protected $value;
        protected $options;
        protected $varbag;
        protected $editable;
        protected $parentControl;
        protected $controls;
        protected $filters;
        protected $extensions;
        protected $attachedInlineControl;


        /**
         * ControlAbstract::__construct()
         * Caution: Do not use constructor to initialize control. Instead use init().
         *
         * @param mixed $id
         * @param mixed $name
         * @param mixed $type
         * @throws Exception
         */
        public function __construct($id, $name, $type = ControlAbstract::TYPE_CONTROL_CUSTOM){
            $this->id = $id;
            $this->name = $name;
            if(!$this->checkControlType($type)) throw new Exception('Invalid control type.');
            $this->type = $type;
            $this->editable = null;
            $this->value = null;
            $this->options = array();
            $this->controls = array();
            $this->parentControl = null;
            $this->varbag = array();
            $this->filters = array();
            $this->extensions = array();
            if(in_array($this->type, array(self::TYPE_CONTROL_EDITOR))){
                $this->attachedInlineControl = new Controls\InlineEditor(uniqid("InternalInlineEditor"));
                $this->attachedInlineControl->setParentControl($this);
            }
        }
        
        public function __clone(){
            $this->id = uniqid("cloned_")."_".$this->id;
        }
        
        /**
         * ControlAbstract::checkControlType()
         * 
         * @param string $type
         * @return bool
         */
        private function checkControlType($type){
            if(in_array($type, array(
                self::TYPE_CONTROL_CHECKBOX,
                self::TYPE_CONTROL_CUSTOM,
                self::TYPE_CONTROL_EDITOR,
                self::TYPE_CONTROL_IMAGE,
                self::TYPE_CONTROL_RADIO,
                self::TYPE_CONTROL_TEXT,
                self::TYPE_CONTROL_TEXTAREA,
                self::TYPE_CONTROL_INLINE_EDITOR,
                self::TYPE_CONTROL_COLOR_PICKER,
                self::TYPE_CONTROL_PROXY,
                self::TYPE_CONTROL_FILE,
                self::TYPE_CONTROL_MANAGER,
            )))
                return true;
            else
                return false;
        }
        
        public function __set($name, $value){
            $this->varbag[$name] = $value;
        }
        
        public function __get($name){
            if(array_key_exists($name, $this->varbag))
                return $this->varbag[$name];
            else
                return null;
        }
        
        /**
         * ControlAbstract::has()
         * 
         * @param string $name
         * @return bool
         */
        public function has($name){
            if(array_key_exists($name, $this->varbag))
                return true;
            else
                return false;
        }
        
        /**
         * ControlAbstract::getId()
         * 
         * @return string
         */
        public function getId() { return $this->id; }
        
        /**
         * ControlAbstract::getName()
         * 
         * @return string
         */
        public function getName() { return $this->name; }
        
        /**
         * ControlAbstract::getCaption()
         * 
         * @return
         */
        public function getCaption() { return $this->caption; }
        
        /**
         * ControlAbstract::getType()
         * 
         * @return string
         */
        public function getType() { return $this->type; }
        
        /**
         * ControlAbstract::getValue()
         * 
         * @return string
         */
        public function getValue() { return $this->value; }

	    /**
	     * ControlAbstract::getValueWithInlineEditor()
	     * @return string
	     * @throws Exception
	     */
        public function getValueWithInlineEditor(){
            switch($this->type){
                case self::TYPE_CONTROL_TEXT:
                case self::TYPE_CONTROL_TEXTAREA: {
                    if(CMSEngine::$isEditorEnabled){
                        return '<div id="'.$this->getId().'"  data-inline-editor-name="'.$this->getName().'" contenteditable="true" onclick="event.preventDefault();">' . $this->getValue() . '</div>';
                    }else{
                        return $this->getValue();
                    }
                    break;
                }
                case self::TYPE_CONTROL_EDITOR: {
                    $this->getValueWithInlineEditorCalled = true;
                    return $this->attachedInlineControl->getValue();        
                    break;
                }
                default: {
                    throw new Exception("This control do not support inline editor mode.");    
                }
            }
        }
        
        /**
         * ControlAbstract::getOptions()
         * 
         * @return array
         */
        public function getOptions() { return $this->options; }
        
        /**
         * ControlAbstract::getEditable()
         * 
         * @return EditableAbstract
         */
        public function getEditable() { return $this->editable; }
        
        /**
         * ControlAbstract::getControls()
         * 
         * @return ControlAbstract[]
         */
        public function getControls() { return $this->controls; } 
        
        /**
         * ControlAbstract::getParentControl()
         * 
         * @return ControlAbstract
         */
        public function getParentControl() { return $this->parentControl; }
        
        /**
         * ControlAbstract::getFilters()
         * 
         * @return array FilterAbstract
         */
        public function getFilters(){ return $this->filters; }
        
        /**
         * CMSControl::getControlById()
         * return the matching child control
         * 
         * @param string $id
         * @throws Exception
         * @return ControlAbstract
         */
        public function getControlById($id) {
            foreach($this->controls as $control){
                if(!$control instanceof ControlAbstract) continue;
                if($control->getId() == $id)
                    return $control;
            }
            throw new Exception('No matching control found with $id: '.$id);
        }
        
        /**
         * CMSControl::getControlByName()
         * return the matching child control
         * 
         * @param string $name
         * @throws Exception
         * @return ControlAbstract
         */
        public function getControlByName($name){
            foreach($this->controls as $control){
                if(!$control instanceof ControlAbstract) continue;
                if($control->getName() == $name)
                    return $control;
            }
            throw new Exception('No matching control found with $name: '.$name);
        }

	    /**
	     * ControlAbstract::getExtension()
	     *
	     * @param string $name
	     *
	     * @return ControlExtensionAbstract
	     * @throws Exception
	     */
        public function getExtension($name){
            foreach($this->extensions as $extension){
                if(! $extension instanceof ControlExtensionAbstract ) continue;
                if($extension->getName() == $name)
                    return $extension;
            }
            throw new Exception('No matching extension found with $name: '.$name);
        }
        
        public function getAttachedInlineControl(){
            if($this->attachedInlineControl !== null and $this->attachedInlineControl instanceof Controls\InlineEditor )
                return $this->attachedInlineControl;
            throw new Exception("No attached inline editor available to this control.");
        }
        
        /**
         * ControlAbstract::hasControl()
         * 
         * @param string $name
         * @return bool
         */
        public function hasControl($name){
            foreach($this->controls as $control){
                if(!$control instanceof ControlAbstract) continue;
                if($control->getName() == $name){
                    return true;
                }
            }
            return false;
        }
        
        /**
         * ControlAbstract::setId()
         * 
         * @param string $id
         * @return ControlAbstract
         */
        public function setId($id) { $this->id = $id; return $this; }
        
        /**
         * ControlAbstract::setName()
         * 
         * @param string $name
         * @return ControlAbstract
         */
        public function setName($name) { $this->name = $name; return $this; }
        
        /**
         * ControlAbstract::setCaption()
         * 
         * @param string $caption
         * @return ControlAbstract
         */
        public function setCaption($caption) { $this->caption = $caption; return $this; } 
        
        /**
         * ControlAbstract::setType()
         * 
         * @param string $type
         * @throws Exception
         * @return ControlAbstract
         */
        public function setType($type) { 
            if($this->checkControlType($type))
                $this->type = $type;
            else
                throw new Exception('Invalid control type');
            return $this;
        }
        
        /**
         * ControlAbstract::setValue()
         * 
         * @param string $value
         * @return ControlAbstract
         */
        public function setValue($value) {
            $this->value = stripslashes($value);
            if(in_array($this->type, array(self::TYPE_CONTROL_EDITOR))){
                $previousValue = trim($this->attachedInlineControl->getValue( Controls\InlineEditor::RETURN_TYPE_ONLY_VALUE, true));
                if(empty($previousValue))
                    $this->attachedInlineControl->setOriginalValue($this->value);
                else
                    $this->attachedInlineControl->setValue($this->value);
            }
            return $this; 
        }
        
        /**
         * ControlAbstract::setOptions()
         * 
         * @param array $options
         * @throws Exception
         * @return ControlAbstract
         */
        public function setOptions(array $options) {
            if(is_array($options))
                $this->options = $options;
            else
                throw new Exception('$options must be passed as an array');
            return $this;
        }
        
        /**
         * ControlAbstract::setEditable()
         * Set Editable for the control. Applicable for non direct child too.
         * 
         * @param EditableAbstract $editable
         * @throws Exception
         * @return ControlAbstract
         */
        public function setEditable( EditableAbstract $editable){
            $this->editable = $editable;
            return $this;
        }
        
        /**
         * ControlAbstract::setParentControl()
         * Only for those controls that are not direct child of editable
         * 
         * @param ControlAbstract $control
         * @throws Exception
         * @return ControlAbstract
         */
        public function setParentControl( ControlAbstract $control){
            $this->parentControl = $control;
            return $this;
        }
        
        /**
         * ControlAbstract::addControl()
         * Add new control as direct child 
         * 
         * @param ControlAbstract $control
         * @throws Exception
         * @return ControlAbstract
         */
        public function addControl( ControlAbstract $control){
            $control->setEditable($this->editable);
            $this->controls[] = $control;
            $control->init();
            return $control;
        }
        
        /**
         * ControlAbstract::removeControl()
         * Removes a matching direct child control
         * When specifying number, it is taken as index of the control
         * 
         * @param ControlAbstract|String|Int $control
         * @throws Exception
         * @return bool 
         */
        public function removeControl($control){
            if(is_string($control)){
                foreach($this->controls as $index => $ctrl){
                    if(!$ctrl instanceof ControlAbstract){
                        unset($this->controls[$index]);
                        continue;
                    }
                    if($ctrl->getId() == $control){
                        unset($this->controls[$index]);
                        return true;
                    }
                }
            }else if(is_numeric($control)){
                if(isset($this->controls[$control])){
                    unset($this->controls[$control]);
                    return true;
                }
            }else if($control instanceof ControlAbstract){
                foreach($this->controls as $index => $ctrl){
                    if(!$ctrl instanceof ControlAbstract){
                        unset($this->controls[$index]);
                        continue;
                    }
                    if($ctrl === $control){
                        unset($this->controls[$index]);
                        return true;   
                    }
                }
                
            }
            throw new Exception('Specified control not found to remove');
        }

	    /**
	     * ControlAbstract::removeExtension()
	     *
	     * @param string $name
	     * @return bool
	     * @throws Exception
	     */
        public function removeExtension($name){
            foreach($this->extensions as $index => $extension){
                if($extension->getName() == $name){
                    unset($this->extensions[$index]);
                    return true;   
                }
            }
            throw new Exception('Specified extension not found to remove');
        }
        
        /**
         * ControlAbstract::registerExtension()
         * Register an extension to control. Extension init( ) method is invoked here.
         * 
         * @param mixed $extension
         * @return
         */
        public function registerExtension( ControlExtensionAbstract $extension){
            $extension->setControl($this);
            $extension->init();
            $this->extensions[] = $extension;
            return $this;
        }
        
        /**
         * ControlAbstract::registerFilter()
         * 
         * @param FilterAbstract $filterInstance
         * @throws Exception
         * @return ControlAbstract
         */
        public function registerFilter(\MediaTown\Frameworks\FrontendEditor\FilterAbstract $filterInstance){
            $this->filters[] = $filterInstance;
            return $this;
        }
        
        /**
         * ControlAbstract::getRequest()
         * 
         * @return Request
         */
        protected function getRequest(){
            return Request::getInstance();
        }
        
        /**
         * ControlAbstract::getAddNewControlJS()
         * 
         * @param string $callback
         * @return string
         */
        public function getAddNewControlJS($callback){
            return "CMSPageHandler.addControl({element: this, pageId: '".$this->getEditable()->getpage()->getId()."', editableId: '".$this->getEditable()->getId()."', parentControlId: '".$this->getId()."', callback: '".$callback."'})";
        }
        
        /**
         * ControlAbstract::getEditControlJS()
         * 
         * @return string
         */
        public function getEditControlJS(){
            return "CMSPageHandler.editControl({element: this, pageId: '".$this->getEditable()->getPage()->getId()."', editableId: '".$this->getEditable()->getId()."', controlId: '".$this->getId()."'})";
        }
        
        /**
         * ControlAbstract::getDeleteControlJS()
         * 
         * @return string
         */
        public function getDeleteControlJS(){
            return "CMSPageHandler.deleteControl({element: this, pageId: '".$this->getEditable()->getPage()->getId()."', editableId: '".$this->getEditable()->getId()."', controlId: '".$this->getId()."'})";
        }
        
        /**
         * ControlAbstract::init()
         * Use it to initialize control. It is only called once when control is created and attached to its parent (editable/control). 
         * 
         * @return void
         */
        public function init(){}
        
        /**
         * ControlAbstract::render()
         * 
         * @return void
         */
        public abstract function render();
        
        /**
         * ControlAbstract::renderExtensions()
         * Return rendered extension
         * 
         * @return string
         */
        public function renderExtensions(){
            if(count($this->extensions) == 0) return;
            $renderedContent = '<div class="well well-sm" style="margin-top: 5px;"><div class="dropdown"><button type="button" class="btn btn-xs btn-primary btn-fill" data-toggle="dropdown"><i class="fa fa-hashtag"></i> Extensions <span class="caret"></span></button><ul class="dropdown-menu">';
            foreach($this->extensions as $extension)
                $renderedContent .= '<li><a href="#collapse-'.$extension->getId().'" data-toggle="collapse">'.$extension->getLauncherCaption().'</a></li>';
            $renderedContent .= '</ul></div>';
            foreach($this->extensions as $extension){
                ob_start();
                echo '<div id="collapse-'.$extension->getId().'" class="editor-extension-collapse collapse">';
                $extension->render();
                echo '</div>';
                $renderedContent .= ob_get_clean();
            }
            $renderedContent .= '</div>';
            return $renderedContent;
        }
        
        /**
         * ControlAbstract::saveControl()
         * 
         * @return void
         */
        public abstract function saveControl();
        
        /**
         * ControlAbstract::saveExtensions()
         * Call all extensions save( ) method
         * 
         * @return
         */
        public function saveExtensions(){
            if(count($this->extensions) == 0) return;
            foreach($this->extensions as $extension)
                $extension->save();
        }
    }