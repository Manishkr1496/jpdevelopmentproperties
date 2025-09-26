<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\PageAbstract as CMSPage;
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;    

    abstract class EditableAbstract{
        
        const POSITION_TOP_LEFT = 'top-left';
        const POSITION_TOP_RIGHT = 'top-right';
        const POSITION_BOTTOM_LEFT = 'bottom-left';
        const POSITION_BOTTOM_RIGHT = 'bottom-right';
        
        protected $id;
        protected $name;
        protected $controls;
        protected $varbag;
        protected $page;
        protected $hasFrontEditor;
        protected $hasInlineEditor;
        protected $_refreshpage;
        protected $_editButtonPosition; //allowed values (top-left|top-right|bottom-left|bottom-right)
        protected $_editorFooterCode;
        protected $_editButtonCaption;
        protected $_isHidden;
        
        /**
         * EditableAbstract::__construct()
         * Caution: Do not use constructor to initialize editable. Instead use init().
         * @param mixed $name
         * @return void
         */
        public function __construct($name){
            $this->id = uniqid('CMSEditable_');
            $this->name = $name;
            $this->page = null;
            $this->controls = array();
            $this->varbag = array();
            $this->hasFrontEditor = true;
            $this->hasInlineEditor = false;
            $this->_refreshpage = false;
            $this->_editButtonPosition = self::POSITION_TOP_LEFT;
            $this->_editorFooterCode = null;
            $this->_editButtonCaption = null;
            $this->_isHidden = false;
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
         * EditableAbstract::getId()
         * 
         * @return string
         */
        public function getId() { return $this->id; }
        
        /**
         * EditableAbstract::getName()
         * 
         * @return string
         */
        public function getName() { return $this->name; }
        
        /**
         * EditableAbstract::getPage()
         * 
         * @return PageAbstract
         */
        public function getPage() { return $this->page; }
        
        /**
         * EditableAbstract::getControls()
         * 
         * @return ControlAbstract[]
         */
        public function getControls() { return $this->controls; }
        
        /**
         * EditableAbstract::hasFrontendEditor()
         * 
         * @return bool
         */
        public function hasFrontendEditor() { return $this->hasFrontEditor; }
        
        /**
         * EditableAbstract::containsInlineEditor()
         * 
         * @return bool
         */
        public function containsInlineEditor() { return $this->hasInlineEditor; }
        
        /**
         * EditableAbstract::getEditButtonCaption()
         * 
         * @return string
         */
        public function getEditButtonCaption() { return $this->_editButtonCaption; }
        
        /**
         * EditableAbstract::hasControl()
         * 
         * @param string $name
         * @return bool
         */
        public function hasControl($name){
            foreach($this->controls as $control){
                if(!$control instanceof ControlAbstract) continue;
                if($control->getName() == $name)
                    return true;
            }
            return false;
        }
        
        /**
         * EditableAbstract::setId()
         * 
         * @param string $id
         * @return EditableAbstract
         */
        public function setId($id) { $this->id = $id; return $this; }
        
        /**
         * EditableAbstract::setName()
         * 
         * @param string $name
         * @return EditableAbstract
         */
        public function setName($name) { $this->name = $name; return $this; }
        
        /**
         * EditableAbstract::refreshPageOnEdit()
         * 
         * @param bool $choice
         * @return EditableAbstract
         */
        public function refreshPageOnEdit($choice = false){ $this->_refreshpage = $choice; return $this; }
        
        /**
         * EditableAbstract::setEditButtonPosition()
         * 
         * @param string $position
         * @return EditableAbstract
         */
        public function setEditButtonPosition($position = self::POSITION_TOP_LEFT){ $this->_editButtonPosition = $position; return $this; }
        
        /**
         * EditableAbstract::setEditButtonCaption()
         * 
         * @param string $name
         * @return EditableAbstract
         */
        public function setEditButtonCaption($name){ $this->_editButtonCaption = $name; return $this; }
        
        /**
         * EditableAbstract::setPage()
         * 
         * @param PageAbstract $page
         * @throws Exception
         * @return EditableAbstract
         */
        public function setPage($page) {
            if($page instanceof CMSPage)
                $this->page = $page;
            else
                throw new Exception('$page must be instance of class inherited from CMSPage');
            return $this;
        } 
        
        /**
         * EditableAbstract::setEditorFooterCode()
         * Can be called multiple times. On each call the passed parameter is appended to editor footer code.
         * 
         * @param string $code
         * @return
         */
        public function setEditorFooterCode($code){
            $this->_editorFooterCode .= $code;
            return $this;
        }
        
         /**
          * EditableAbstract::disableFrontendEditor()
          * 
          * @return EditableAbstract
          */
         public function disableFrontendEditor(){
            $this->hasFrontEditor = false;
            return $this;
        }  
        
        /**
         * EditableAbstract::enableInlineEditor()
         * 
         * @return EditableAbstract
         */
        public function enableInlineEditor(){
            $this->hasInlineEditor = true;
            return $this;
        }
        
        /**
         * EditableAbstract::hide()
         * 
         * @return EditableAbstract
         */
        public function hide(){
            $this->_isHidden = true;
            return $this;
        }
        
        /**
         * EditableAbstract::show()
         * 
         * @return EditableAbstract
         */
        public function show(){
            $this->_isHidden = false;
            return $this;
        }
        
        /**
         * EditableAbstract::isHidden()
         * 
         * @return bool
         */
        public function isHidden(){
            return $this->_isHidden;
        }
        
        /**
         * CMSEditable::getControlById()
         * Can be used to find any control in editable controls hierarchy
         * 
         * @param String $id
         * @return ControlAbstract
         */
        public function getControlById($id){
            foreach($this->controls as $control){
                if(!$control instanceof CMSControl) continue;
                if($control->getId() == $id)
                    return $control;
                else{
                    $searchedControl = $this->searchControl($control, $id);
                    if($searchedControl != null) return $searchedControl;  
                }   
            }
            throw new Exception("No control found matching specified \$id : ".$id);
        }
        
        private function searchControl($control, $id){
            $foundControl = null;
            foreach($control->getControls() as $ctrl){
                if(!$ctrl instanceof CMSControl) continue;
                if($ctrl->getId() == $id){
                    return $ctrl;
                }else{
                    $foundControl = $this->searchControl($ctrl, $id);
                    if($foundControl !== null) return $foundControl;
                }
            }
            return $foundControl;
        }
        
        /**
         * CMSEditable::getControlByName()
         * returns a direct child control with matching name
         * 
         * @param String $name
         * @throws Exception
         * @return ControlAbstract
         */
        public function getControlByName($name){
            foreach($this->controls as $control){
                if(!$control instanceof CMSControl) continue;
                if(strcasecmp($control->getName(), $name) == 0)
                    return $control;
            }
            throw new Exception("No control found matching specified \$name : ".$name);
        }
        
        /**
         * CMSEditable::addControl()
         * Add a new control as direct child 
         * 
         * @param ControlAbstract $control
         * @throws Exception
         * @return ControlAbstract
         */
        public function addControl($control){
            if($control instanceof CMSControl){
                $control->setEditable($this);
                $this->controls[] = $control;
                $control->init();
                return $control;
            }else{
                throw new Exception('$control must be instance of "CMSControl" class');
            }
        }
        
        /**
         * EditableAbstract::removeControl()
         * 
         * @param mixed $controlId
         * @return void
         */
        public function removeControl($controlId){
            foreach($this->controls as $index => $control){
                if(!$control instanceof CMSControl){
                    unset($this->controls[$index]);
                    $this->getPage()->save();
                    continue;
                }
                if($control->getId() == $id){
                    unset($this->controls[$index]);
                    break;
                }
            }
        }
        
        /**
         * EditableAbstract::removeControlByIndex()
         * 
         * @param int $index
         * @return bool
         */
        public function removeControlByIndex($index){
            if(isset($this->controls[$index])){
                unset($this->controls[$index]);
                $this->getPage()->save();
                return true;
            }   
            return false;
        }
        
        /**
         * EditableAbstract::removeControlByName()
         * 
         * @param string $name
         * @return bool
         */
        public function removeControlByName($name){
            foreach($this->controls as $index => $control){
                if(!$control instanceof CMSControl){
                    unset($this->controls[$index]);
                    $this->getPage()->save();
                    continue;
                }
                if(strcmp($control->getName(), $name) == 0){
                    unset($this->controls[$index]);
                    $this->getPage()->save();
                    return true;
                }
            }
            return false;
        }
        
        /**
         * EditableAbstract::renderEditable()
         * 
         * @param callback $renderCallback
         * @return void
         */
        public function renderEditable($renderCallback = null){
            if(CMSEngine::$isEditorEnabled) 
                echo '<div id="'.$this->getId().'" data-cms-editable="true" data-page-id="'.$this->getPage()->getId().'" data-editable-id="'.$this->getId().'" data-is-hidden="'.($this->isHidden() ? "true" : "false").'" data-has-frontend-editor="'.($this->hasFrontEditor ? 'true' : 'false').'" data-has-inline-editor="'.($this->hasInlineEditor ? 'true' : 'false').'" data-refresh-page-on-edit="'.(($this->_refreshpage || !is_null($renderCallback)) ? 'true' : 'false').'" data-edit-button-position="'.(isset($this->_editButtonPosition) ? $this->_editButtonPosition : self::POSITION_TOP_LEFT).'">';
            if($renderCallback === null){
                if(!CMSEngine::$isEditorEnabled and !$this->isHidden())
                    echo $this->render();
                elseif(CMSEngine::$isEditorEnabled)
                    echo $this->render();
            }else{
                if(!CMSEngine::$isEditorEnabled and !$this->isHidden())
                    call_user_func($renderCallback, $this);
                elseif(CMSEngine::$isEditorEnabled)
                    call_user_func($renderCallback, $this);
            }
            if(CMSEngine::$isEditorEnabled) 
                echo '</div>';
            if(CMSEngine::$isEditorEnabled) 
                $this->initializeInlineEditor();
        }
        
        /**
         * EditableAbstract::renderSilent()
         * 
         * @return void
         */
        public function renderSilent($renderCallback = null){
            ob_start();
            if(CMSEngine::$isEditorEnabled){ 
                echo '<div id="'.$this->getId().'" data-cms-editable-silent="true" data-page-id="'.$this->getPage()->getId().'" data-editable-id="'.$this->getId().'" data-has-frontend-editor="'.($this->hasFrontEditor ? 'true' : 'false').'" data-has-inline-editor="'.($this->hasInlineEditor ? 'true' : 'false').'" data-refresh-page-on-edit="'.($this->_refreshpage ? 'true' : 'false').'">';
                echo '<button class="btn btn-sm btn-default" onclick="CMSPageHandler.getFrontendEditor(this)"><i class="glyphicon glyphicon-pencil"></i> '.$this->getEditButtonCaption().'</button>';
                echo '</div>';
            }
            if($renderCallback !== null) 
                call_user_func($renderCallback, $this);
            $rendered = ob_get_clean();
            if(CMSEngine::$isEditorEnabled)
                CMSEngine::getInstance()->registerFooterCode($rendered);
            else
                echo $rendered;
        }
        
        private function initializeInlineEditor(){
            foreach($this->getControls() as $control){
                if($control->getType() == CMSControl::TYPE_CONTROL_INLINE_EDITOR){
                    $control->render();
                }
            }
        }
        
        /**
         * EditableAbstract::getRequest()
         * 
         * @return Request
         */
        protected function getRequest(){
            return Request::getInstance();
        }
        
        /**
         * EditableAbstract::getBackendEditor()
         * 
         * @return void
         */
        public function getBackendEditor(){}
        
        /**
         * EditableAbstract::saveEditable()
         * 
         * @throws Exception
         * @return void
         */
        public function saveEditable(){
            $saveInlineEditorControls = ($_REQUEST['saveInline'] == "yes" ? true : false);
            foreach($this->controls as $control){
                if($saveInlineEditorControls){
                    if($control->getType() != \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_INLINE_EDITOR) 
                        continue;
                    $control->saveControl();
                }else{
                    if($control->getType() == \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_INLINE_EDITOR) 
                        continue;
                    $control->saveControl();
                }
            }
        }
        
        /**
         * EditableAbstract::render()
         * 
         * @return void
         */
        public function render(){}
        
        /**
         * EditableAbstract::getFrontendEditor()
         * 
         * @return void
         */
        public function getFrontendEditor(){
            echo  '<form method="post" class="form" onsubmit="return false">';
            foreach($this->controls as $control){
                if($control->getType() == \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_INLINE_EDITOR) continue;
                if($control->getType() == \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_MANAGER) 
                    echo $control->render();
                else
                    echo
                        '<div class="form-group">
                            <label class="control-label">'.$control->getCaption().'</label>
                            '.$control->render().'
                        </div>';   
            }
            echo '</form>';
            echo $this->_editorFooterCode;
        }
        
        /**
         * EditableAbstract::init()
         * Use it to initialize editable. It is only called once when new editable is created and attached to page.
         * 
         * @return void
         */
        public function init(){}
        
        public function printControlStats(){
            $controls = array();
            foreach($this->controls as $index => $control){
                if(key_exists($control->getName(), $controls))
                    $controls[$control->getName()]++;
                else
                    $controls[$control->getName()] = 1;
            }
            echo '<br /><pre>';
            foreach($controls as $index => $count){
                echo 'Control [ count: '.$count.' ] : '.$index.' ( Type: '.get_class($this->getControlByName($index)).' ) '."\n";
            }
            echo '</pre><br />';
        }
    }