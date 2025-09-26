<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\PageAbstract as CMSPage;
    use \MediaTown\Frameworks\FrontendEditor\EditableAbstract as CMSEditable;
    use Exception;
    
    class PageLayout {

    	private $_id;
        private $_editables = array();
        
        public function __construct($id){
            $this->_id = $id;
        }

	    public function __sleep(){
		    foreach($this->_editables as $entry){
			    unset($entry->renderedContent);
		    }
		    return array_keys(get_object_vars($this));
	    }

	    public function getId(){
            return $this->_id;
        }
        
        public function getEditables(){
            return $this->_editables;
        }
        
        /**
         * PageLayout::addEditable()
         * 
         * @param string $pageId
         * @param string $editableId
         * @return void
         */
        public function addEditable($pageId, $editableId){
            if(!$this->hasEditable($pageId, $editableId)){
                $this->_editables[] = (object)array(
                    'pageId' => $pageId,
                    'editableId' => $editableId
                );
            }
        }
        
        /**
         * PageLayout::removeEditable()
         * 
         * @param string $pageId
         * @param string $editableId
         * @return void
         */
        public function removeEditable($pageId, $editableId){
            foreach($this->_editables as $index => $entry){
                if($entry->pageId == $pageId and $entry->editableId == $editableId){
                    unset($this->_editables[$index]);
                    break;
                }
            }
        }
        
        /**
         * PageLayout::hasEditable()
         * 
         * @param string $pageId
         * @param string $editableId
         * @return bool
         */
        public function hasEditable($pageId, $editableId){
            foreach($this->_editables as $entry){
                if($entry->pageId == $pageId and $entry->editableId == $editableId)
                    return true;
            }
            return false;
        }
        
        public function getEditablePosition($pageId, $editableId){
            foreach($this->_editables as $index => $entry){
                if($entry->pageId == $pageId && $entry->editableId == $editableId)
                    return $index;
            }
        }

	    /**
	     * PageLayout::addRenderedContent()
	     *
	     * @param $pid
	     * @param $eid
	     * @param string $renderedContent
	     *
	     * @return void
	     * @internal param string $pageId
	     * @internal param string $editableId
	     */
        public function addRenderedContent($pid, $eid, $renderedContent){
            foreach($this->_editables as $entry){
                if($entry->pageId == $pid and $entry->editableId == $eid){
                    $entry->renderedContent = $renderedContent;
                    break;
                }
            }
        }
        
        /**
         * PageLayout::layout()
         * 
         * @return void
         */
        public function layout(){
            $layoutContent = '';
            foreach($this->_editables as $entry){
                if(isset($entry->renderedContent) === false) continue;
                $layoutContent .= $entry->renderedContent;
            }
            echo $layoutContent;
            CMSEngine::getInstance()->registerFooterCode("
                <script>
                    $(document).ready(function(){
                        //enabling section sorting
                        if($.fn.sortable && $('div.body').length != 0){
                            $('div.body').sortable({
                                update: CMSPageHandler.saveEditableArrangement,
                                handle: '.editable-header'
                            });
                        }
                    });
                    var pageLayoutId = '" . $this->_id . "';
                </script>
            ");
            //saving layout 
            $this->save();
        }

	    /**
	     * PageLayout::rearrangeEditables()
	     *
	     * @param array $newArrangment
	     *
	     * @return PageLayout
	     * @throws Exception
	     */
        public function rearrangeEditables($newArrangment){
            if(!is_array($newArrangment))
                throw new Exception('\$newArrangment must be valid array.');
            $this->_editables = $newArrangment;
            return $this;
        }

	    /**
	     * @return bool
	     * @throws Exception
	     */
	    public function save(){
            try{
                CMSEngine::getInstance()->saveSetting("CMSPageLayout_".$this->_id, $this);
                return true;
            }catch(Exception $e){
                throw new Exception("Failed to save the page layout.");
            }
        }

    }