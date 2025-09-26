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
        
        
        /**
         * ControlAbstract::__construct()
         * Caution: Do not use constructor to initialize control. Instead use init().
         * 
         * @param mixed $id
         * @param mixed $name
         * @param mixed $type
         * @return void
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
        public function setValue($value) { $this->value = stripslashes($value); return $this; }
        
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
        public function setEditable($editable){
            if($editable instanceof CMSEditable)
                $this->editable = $editable;
            else
                throw new Exception('$editable must be instance of Class inherited from CMSEditable');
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
        public function setParentControl($control){
            if($control instanceof ControlAbstract)
                $this->parentControl = $control;
            else
                throw new Exception('Invalid $control, must be an instance of CMSControl');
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
        public function addControl($control){
            if($control instanceof ControlAbstract){
                $control->setEditable($this->editable);
                $this->controls[] = $control;
                $control->init();
                return $control;
            }else{
                throw new Exception('Invalid $control, must be an instance of CMSControl');
            }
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
                if(isset($this->controls[$index])){
                    unset($this->controls[$index]);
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
         * ControlAbstract::registerFilter()
         * 
         * @param FilterAbstract $filterInstance
         * @throws Exception
         * @return ControlAbstract
         */
        public function registerFilter($filterInstance){
            if($filterInstance instanceof CMSFilter)
                $this->filters[] = $filterInstance;
            else
                throw new Exception('$filterInstance must be instance of class extended from CMSFilter');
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
         * ControlAbstract::saveControl()
         * 
         * @return void
         */
        public abstract function saveControl();
    }