<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    use Exception;
    
    final class PageCreator{
        
        private static $instance;
        private $_id;
        public $page = null;
        private $_layout = null;
        private $_editables = array();
        private $_categories = [];
        
        public function __sleep(){
            unset($this->page);
            unset($this->_layout);
            unset($this->mode);
            return array_keys(get_object_vars($this));
        }

        public function __clone() {
	        $this->_id = uniqid("CMSPageCreator_");
	        $this->page->pageCreatorId = $this->_id;
        }

	    public function __construct( PageAbstract $page){
	        $this->page = $page;
            $this->page->pageCreatorId = uniqid("CMSPageCreator_");
            usleep(50);
            $this->page->layoutName = uniqid();
            $this->page->save();

            $this->_layout = Engine::getInstance()->registerPageLayout(new PageLayout($this->page->layoutName));
        }

	    /**
	     * @return string
	     */
	    public function getId() {
		    return $this->_id;
	    }

	    /**
	     * @param string $id
	     */
	    public function setId( $id ) {
		    $this->_id = $id;
	    }

        /**
         * PageCreator::getInstance()
         *
							
         * @param PageAbstract $page
         * @param null $initCallback
         * @return PageCreator
         * @throws Exception
         * @internal param String $id
         */
		public static function getInstance( PageAbstract $page, $initCallback = null){
            if(self::$instance === null){
                //checking whether PageCreator is already registered for passed $page
                if($page->pageCreatorId){
                    //loading back the PageCreator $instance for this page
                    try{
                        self::$instance = Engine::getInstance()->getSetting($page->pageCreatorId);
                        self::$instance->page = $page;
                        self::$instance->_layout = Engine::getInstance()->registerPageLayout(new PageLayout(self::$instance->page->layoutName));
	                    if($initCallback !== null)
		                    call_user_func($initCallback, self::$instance, false);
                    }catch(Exception $e){
                        throw new Exception("Failed to load PageCreator instance.".$e->getMessage());
                    }
                }else{
                    self::$instance = new PageCreator($page);
                    if($initCallback !== null)
                        call_user_func($initCallback, self::$instance, true);
                }
            }
            if(! self::$instance->_layout instanceof PageLayout )
                throw new Exception('Failed to initial page layout');
            return self::$instance;
        }

	    /**
	     * @return PageLayout|mixed|null
	     */
	    public function getLayout() {
		    return $this->_layout;
	    }

	    /**
	     * @param PageLayout|mixed|null $layout
	     */
	    public function setLayout( $layout ) {
		    $this->_layout = $layout;
	    }

	    private function init( PageAbstract $page){
            
        }

        public function addCategories($categories = []){
        	foreach($categories as $entry){
        		$isAlreadyAdded = false;
        		foreach($this->_categories as $cat){
        			if(strcmp($cat['id'], $entry['id']) == 0){
        				$isAlreadyAdded = true;
        				break;
			        }
		        }
		        if(!$isAlreadyAdded){
        			$this->_categories[] = $entry;
		        }
	        }
        }
        
        /**
         * PageCreator::layout()
         * 
         * @return void
         */
        public function layout(){
            $this->loadEditablesBar();
            $this->loadPageStructureBar();
            foreach($this->page->getEditables() as $editable) $editable->render();
            $this->_layout->layout();
            $this->save();
        }
        
        public function save(){
            try{
                Engine::getInstance()->saveSetting($this->page->pageCreatorId, $this);
            }catch(Exception $e){
                //do nothing
            }
        }

	    /**
	     * PageCreator::registerEditable()
	     *
	     * @param string|object $editable
	     * @param $caption
	     * @param null $description
	     * @param null $image
	     * @param null $category
	     *
	     * @return PageCreator
	     * @throws Exception
	     */
        public function registerEditable($editable, $caption, $description = null, $image = null, $category = null){
            usleep(100);

            //first checking if the editable block is already registered or not
	        //if match is found, then no need to re-add
	        foreach($this->_editables as $entry){
	        	if(strcasecmp($entry->className, $editable) == 0){
	        		$entry->caption = $caption;
	        		$entry->description = $description;
	        		$entry->image = $image;
	        		$entry->category = $category;
	        		return $this;
		        }
			}
            $editablePCId = uniqid();
            if(class_exists($editable)){
                $dummyInstance = new $editable("Test", "Test");
                if(! $dummyInstance instanceof EditableAbstract )
                    throw new Exception('Editable class must be inherited from EditableAbstract class');
            }else{
                throw new Exception('Editable class not found');
            }
            $this->_editables[$editablePCId] = (object)array(
                'type' => 'classname',
                'caption' => $caption,
                'description' => $description,
                'image' => $image,
                'className' => $editable,
	            'category' => $category
            );   
            return $this;
        }

        public function getEditableList(){
        	return $this->_editables;
        }

	    /**
	     * @param array $editables
	     */
	    public function initializeEditables($editables = []){
            foreach($editables as $signature => $caption){
                foreach($this->_editables as $key => $pcEditable){
                    if(strcasecmp($pcEditable->className, $signature) == 0){
                        $this->addEditable($this->page, $key, $caption);
                        break;
                    }
                }
            }
								
        }

        /**
         * PageCreator::addEditable()
         * 
         * @param string $editableTemplateId
         * @return PageCreator
         */
        public function addEditable($pageId, $editableTemplateId, $caption){
            if(key_exists($editableTemplateId, $this->_editables)){
                $editableTemplate = $this->_editables[$editableTemplateId];
                $className = $editableTemplate->className;
                $editable = new $className(uniqid(), $caption);
                $this->page->addEditable($editable);
                $this->page->save();
                $this->_layout->addEditable($this->page->getId(), $editable->getId());
                $this->_layout->save();
            }
            return $this;
        }
        
        /**
         * PageCreator::deleteEditable()
         * 
         * @param string $editableId
         * @return void
         */
        public function deleteEditable($editableId){
            $this->page->removeEditableById($editableId);
            $this->page->save();
        }
        
        private function loadEditablesBar(){
            ob_start();
            require 'views/page-editable-bar.phtml';
            $renderedContent = ob_get_clean();
            Engine::getInstance()->registerFooterCode($renderedContent);            
        }
        
        private function loadPageStructureBar(){
            ob_start();
            require 'views/page-structure-bar.phtml';
            $renderedContent = ob_get_clean();
            Engine::getInstance()->registerFooterCode($renderedContent);
        }
    }