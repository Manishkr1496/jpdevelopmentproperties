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
        protected $caption;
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
        protected $_usePageLayout;
		protected $_globalPage;
        
        public function __clone(){
            $this->id = uniqid("cloned_")."_".$this->id;
            $this->name = uniqid("cloned_")."_".$this->name;
        }
        
        public function __wakeup() {
			$this->removeObsoleteControl();
        }
		
        /**
	     * EditableAbstract::__construct()
	     * Caution: Do not use constructor to initialize editable. Instead use init().
	     *
	     * @param mixed $name					   
	     */
        public function __construct($name){
            $this->id = uniqid('CMSEditable_');
            $this->name = $name;
            $this->caption = null;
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
            $this->_usePageLayout = false;
			$this->_globalPage = null;						  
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
         * EditableAbstract::getCaption()
         * 
         * @return
         */
        public function getCaption() { return $this->caption; }
        
        /**
         * EditableAbstract::getPage()
         * 
         * @return PageAbstract
         */
        public function getPage() { return $this->page; }

	    /**
	     * @return PageAbstract
	     */
	    public function getGlobalPage() { return GlobalPage::initialize($this->_globalPage); }
		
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
         * EditableAbstract::setCaption()
         * 
         * @param string $caption
         * @return EditableAbstract
         */
        public function setCaption($caption) { $this->caption = $caption; return $this; }
        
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
        public function setPage(PageAbstract $page) { $this->page = $page; return $this; }
		
        /**
	     * @param $page
	     *
	     * @return $this
	     */
	    public function setGlobalPage($page){
	        $this->_globalPage = $page;
            GlobalPage::initialize($page)->addEditableByType($this);
	        return $this;
        }
		
        /**
	     * EditableAbstract::setPageLayout()
	     * @return EditableAbstract
	     * @throws Exception
	     * @internal param $layout
	     */
        public function registerToPageLayout() {
            if(CMSEngine::getInstance()->currentPageLayout === null)
                return false;
            $this->_usePageLayout = true;
            CMSEngine::getInstance()->currentPageLayout->addEditable($this->getPage()->getId(), $this->getId());
            return $this;
        } 
        
        /**
         * EditableAbstract::setEditorFooterCode()
         * Can be called multiple times. On each call the passed parameter is appended to editor footer code.
         * 
         * @param string $code
         * @return EditableAbstract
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
	     * @throws Exception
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
        
        private function searchControl(ControlAbstract $control, $id){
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
                if(!$control instanceof ControlAbstract) continue;
                if(strcasecmp($control->getName(), $name) == 0)
                    return $control;
            }
            return $this->getControlFromFactory($name);
        }
        
        /**
         * CMSEditable::addControl()
         * Add a new control as direct child 
         * 
         * @param ControlAbstract $control
         * @throws Exception
         * @return ControlAbstract
         */
        public function addControl(ControlAbstract $control){
            $control->setEditable($this);
			$this->controls[] = $control;
			$control->init();
			return $control;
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
                if($control->getId() == $controlId){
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
         * EditableAbstract::removePageLayout()
         * 
         * @return void
         */
        public function removePageLayout(){
            if(CMSEngine::getInstance()->currentPageLayout !== null)
                CMSEngine::getInstance()->currentPageLayout->removeEditable($this->getPage()->getId(), $this->getId());
            $this->_usePageLayout = false;
        }
        
        /**
         * EditableAbstract::renderEditable()
         * 
         * @param callback $renderCallback
         * @return void
         */
        public function renderEditable($renderCallback = null){
            
            //When page layout is attached then content is not directly echoed
            //It is rendered and buffered into page layout object
            if($this->_usePageLayout and CMSEngine::getInstance()->currentPageLayout !== null)
                ob_start();
                
            if(CMSEngine::$isEditorEnabled){ 
                echo '<div id="'.$this->getId().'" class="mtm-cms-editable" '.(($this->_usePageLayout and CMSEngine::getInstance()->currentPageLayout != null) ? 'data-position-index="'.CMSEngine::getInstance()->currentPageLayout->getEditablePosition($this->getPage()->getId(), $this->getId()).'"' : '').' data-cms-editable="true" data-page-id="'.$this->getPage()->getId().'" data-editable-id="'.$this->getId().'" data-is-hidden="'.($this->isHidden() ? "true" : "false").'" data-has-frontend-editor="'.($this->hasFrontEditor ? 'true' : 'false').'" data-has-inline-editor="'.($this->hasInlineEditor ? 'true' : 'false').'" data-refresh-page-on-edit="'.(($this->_refreshpage || !is_null($renderCallback)) ? 'true' : 'false').'" data-edit-button-position="'.(isset($this->_editButtonPosition) ? $this->_editButtonPosition : self::POSITION_TOP_LEFT).'">';
                if($this->_usePageLayout and CMSEngine::getInstance()->currentPageLayout !== null)
                    echo '<div class="editable-header ui-widget-header ui-corner-all" style="cursor: move; padding: 5px; border: solid 1px #999; background: #eee; border-radius: 5px; color: #000; height: 40px; line-height: 30px; font-size: 14px; padding-left: 40px;"><strong>Editable:</strong> '.($this->caption !== null ? $this->caption : $this->getName()).'<span class="pull-right hidden-xs"><small>( This bar is not rendered in live mode )</small></span> </div>';
                echo '<div class="mtm-cms-editable-wrapper">';
            }
            if($renderCallback === null){
                if(!CMSEngine::$isEditorEnabled and !$this->isHidden())
                    echo $this->render();
                elseif(CMSEngine::$isEditorEnabled)
                    echo $this->render();
            }else{
                if(!CMSEngine::$isEditorEnabled and !$this->isHidden())
                    echo call_user_func($renderCallback, $this);
                elseif(CMSEngine::$isEditorEnabled)
                    echo call_user_func($renderCallback, $this);
            }
            if(CMSEngine::$isEditorEnabled){ 
                echo '</div></div>';
            }
            
            //capturing rendered content and adding it to page layout
            //if page layout is set                                
            if($this->_usePageLayout and CMSEngine::getInstance()->currentPageLayout !== null){
                $renderedContent = ob_get_clean();
                CMSEngine::getInstance()->currentPageLayout->addRenderedContent($this->getPage()->getId(), $this->getId(), $renderedContent);
            }
            
            //Attaching any inline editor js code to footer
            if(CMSEngine::getInstance()->isEditorEnabled()) 
                $this->initializeInlineEditor();
        }
        
        /**
	     * EditableAbstract::renderSilent()
	     *
	     * @param null $renderCallback
	     * @return void
	     */
        public function renderSilent($renderCallback = null){
            ob_start();
            if(CMSEngine::$isEditorEnabled){ 
                echo '<div id="'.$this->getId().'" class="mtm-silent-cms-editable" data-cms-editable-silent="true" data-page-id="'.$this->getPage()->getId().'" data-editable-id="'.$this->getId().'" data-has-frontend-editor="'.($this->hasFrontEditor ? 'true' : 'false').'" data-has-inline-editor="'.($this->hasInlineEditor ? 'true' : 'false').'" data-refresh-page-on-edit="'.($this->_refreshpage ? 'true' : 'false').'">';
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
                switch($control->getType()){
                    case CMSControl::TYPE_CONTROL_INLINE_EDITOR: {
                        $control->render();
                        break;
                    }
                    case CMSControl::TYPE_CONTROL_EDITOR: {
                        if(isset($control->getValueWithInlineEditorCalled) and $control->getValueWithInlineEditorCalled){
                            if( $control instanceof \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor)
                                $control->getAttachedInlineControl()->render('Inline');
                            else if( $control instanceof \MediaTown\Frameworks\FrontendEditor\Controls\BasicEditor)
                                $control->getAttachedInlineControl()->render('Basic');
                        }
                        break;
                    }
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
                    switch($control->getType()){
                        case CMSControl::TYPE_CONTROL_EDITOR:
                        case CMSControl::TYPE_CONTROL_TEXT:
                        case CMSControl::TYPE_CONTROL_TEXTAREA:
                        case CMSControl::TYPE_CONTROL_INLINE_EDITOR: {
							if(array_key_exists($control->getName(), $_REQUEST)) {
		                        $control->saveControl();
	                        }
                        }
                        default: continue;
                    }
                }else{
                    if($control->getType() == ControlAbstract::TYPE_CONTROL_INLINE_EDITOR) 
                        continue;
                    $control->saveControl();
                }
            }
			if($this->_globalPage !== null)
                GlobalPage::initialize($this->_globalPage)->saveEditableByType($this);							   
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
			$uxEditable = ($this->_globalPage ? GlobalPage::initialize($this->_globalPage)->getEditableByType($this) : $this);																												
            echo  '<form method="post" class="form" onsubmit="return false">';
            foreach($uxEditable->controls as $control){
                if($control->getType() == \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_INLINE_EDITOR) continue;
                if($control->getType() == \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_MANAGER) 
                    echo $control->render();
                else
                    echo
                        '<div class="form-group">
                            <label class="control-label">'.$control->getCaption().'</label>
                            '.$control->render().$control->renderExtensions().'
                        </div>';   
            }
            echo '</form>';
            echo 
                '<script>
                    $(".editor-extension-collapse").on("show.bs.collapse", function(){
                        var currentCollapseId = $(this).attr("id");
                        $(".editor-extension-collapse").each(function(i, e){
                            if($(e).attr("id") != currentCollapseId)
                                $(e).collapse("hide"); 
                        });
                    });
                </script>';
            echo $this->_editorFooterCode;
        }
        
        /**
         * EditableAbstract::init()
         * Use it to initialize editable. It is only called once when new editable is created and attached to page.
         * 
         * @return void
         */
        public function init(){}
		
		/**
	     * @param $controlName
	     * @return ControlAbstract
	     */
	    protected function getControlFromFactory( $controlName ){}

	    protected function removeObsoleteControl(){}
        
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