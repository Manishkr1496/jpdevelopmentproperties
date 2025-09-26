<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    use DeepCopy\DeepCopy;
    use \MediaTown\Frameworks\FrontendEditor\EditableAbstract as CMSEditable;
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
																																 
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;
    
    class Engine{
        
        const MODE_PAGE_CREATOR = "mode-page-creator";
        const MODE_EDIOTR = "mode-editor";
        
        public static $instance;
        public static $isEditorEnabled;
        public static $cachedPages = array();
        
        public $mode = null;
        public $appBaseURL = null;
        public $ajaxHandlerURL = null;
        public $dbaseConn = null;
        public $settingsTable = "cms_engine_settings";
        public $optimizeEditorJS = false;
        public $currentPageLayout = null;
        
        private $additionalFooterCode = array();
        private $assetsBaseURL = "bower_components";
		
        /**
         * Engine::initialize()
         *
         * @param array $settings
         * @return void
         * @throws Exception
         */
        public static function initialize($settings = null){
             //starting php session if not
            if(!session_id()) session_start();
            //editor initialization
            self::$isEditorEnabled = (isset($settings["enableEditor"]) ? $settings["enableEditor"] : false);
            if(self::$instance == null) self::$instance = new Engine();
            //Setting app base url for making various editor calls
            if(isset($settings['appBaseURL'])){
                self::$instance->appBaseURL = $settings['appBaseURL'];
                self::$instance->ajaxHandlerURL = home_url('/wp-admin/admin-ajax.php');
            }
            //Setting the editor mode
            if(isset($settings['mode'])){
                self::$instance->mode = $settings['mode'];
            }else{
                self::$instance->mode = self::MODE_EDIOTR;
            }
            //Initializing Optimize Editor JS
            if(isset($settings['optimizeEditorJS'])){
                self::$instance->optimizeEditorJS = $settings['optimizeEditorJS'];
            }
            //Initializing database
            if(isset($settings['database'])){
                self::$instance->dbaseConn = new \PDO(
                    "mysql:dbname=".$settings['database']['schema'].";host=".$settings['database']['server'].";port=".$settings['database']['port'],
                    $settings['database']['username'],
                    $settings['database']['password']
                );
                self::$instance->settingsTable = $settings['databaseSettingsTable'];
            }else{
                throw new \Exception('Database details must be passed.');   
            }
            //Initializing Assets Base Url
            if(isset($settings['assetsBaseURL'])){
                self::$instance->assetsBaseURL = $settings['assetsBaseURL'];
            }
            //Adding any extra parameters to Engine Instance
            if(isset($settings['params'])){
                foreach($settings['params'] as $name => $value){
                    self::$instance->{$name} = $value;
                }
            }
            if(self::$isEditorEnabled){
                self::$instance->imageUploadHandler();
                self::$instance->fileUploadHandler();
                self::$instance->editorImageHandler();
            }
        }

	    /**
	     * Engine::getInstance()
	     * @return Engine
	     * @throws Exception
	     */
        public static function getInstance(){
            if(self::$instance == null)
                throw new \Exception("Please call static initialize() before calling getInstance()");
            else
                return self::$instance;
        }
        
        public function __construct(){
            if(self::$isEditorEnabled){
                //registering wordpress hooks
                add_action('wp_ajax_pageeditor_cms_handler', array($this, 'ajaxHandler'));
                add_action('wp_ajax_nopriv_pageeditor_cms_handler', array($this, 'ajaxHandler'));
                //adding image size
                add_image_size('cms-display-image', 9999, 150);
                add_image_size('big-thumbnail', 150, 150, true);
            }
            add_action('wp_head', array($this, 'getEditorHeaderCode'), 200);
            add_action('wp_footer', array($this, 'getEditorFooterCode'), 90);
        }
        
        /**
         * Engine::isEditorEnabled()
         * 
         * @return bool
         */
        public function isEditorEnabled(){
            return (bool)self::$isEditorEnabled;
        }
        
        /**
         * Engine::hasSetting()
         * 
         * @param string $name
         * @throws Exception
         * @return bool
         */
        public function hasSetting($name){
            try{
                $stmt = $this->dbaseConn->prepare("select count(id) from ".$this->settingsTable." where `name` = :name");
                $stmt->execute(array(':name' => $name));
                return ((bool)$stmt->fetchColumn());
            }catch(\Exception $e){
                throw new \Exception("Request failed");
            }
        }
        
        /**
         * Engine::getSetting()
         * 
         * @param string $name
         * @throws Exception
         * @return mixed
         */
        public function getSetting($name){
            $name .= '_'.strval(get_current_blog_id());
            try{
                if(key_exists($name, self::$cachedPages)) return self::$cachedPages[$name];
                if(!$this->hasSetting($name)) throw new \Exception("No setting found with specified name");
                //fetching the content
                $stmt = $this->dbaseConn->prepare("select content from ".$this->settingsTable." where `name` = :name");
                $stmt->execute(array(':name' => $name));
                $content = $stmt->fetchColumn();
                $content = unserialize($content);
                self::$cachedPages[$name] = $content;
                return $content;
            }catch(\Exception $e){
                throw new \Exception("Failed to load setting.". $e->getMessage().", Setting Name: ".$name);
            }
        }

	    /**
	     * @param $name
	     *
	     * @return bool
	     * @throws Exception
	     */
	    public function deleteSetting($name){
		    try{
			    if($this->hasSetting($name)){
				    $stmt = $this->dbaseConn->prepare("delete from ".$this->settingsTable." where `name` = :name");
				    $stmt->execute(array(':name' => $name));
			    }
			    return true;
		    }catch(\Exception $e){
			    throw new \Exception("Failed to delete setting");
		    }
	    }
        
        /**
         * Engine::saveSetting()
         * 
         * @param mixed $name
         * @param mixed $value
         * @throws Exception
         * @return bool
         */
        public function saveSetting($name, $value){
            $name .= '_'.strval(get_current_blog_id());
            try{
                //finding whether give setting exists or not
                if($this->hasSetting($name)){
                    //update the setting
                    $stmt = $this->dbaseConn->prepare("update ".$this->settingsTable." set content = :content where `name` = :name");
                    $stmt->execute(array(':content' => serialize($value), ':name' => $name));
                }else{
                    //save the setting
                    $stmt = $this->dbaseConn->prepare("insert into ".$this->settingsTable."(`name`, content) values (:name, :content)");
                    $stmt->execute(array(':content' => serialize($value), ':name' => $name));
                }
                self::$cachedPages[$name] = $value;
                return true;
            }catch(\Exception $e){
                throw new \Exception("Failed to save setting");
            }
        }
        
        /**
         * Engine::registerPage()
         * 
         * @param PageAbstract $page
         * @return PageAbstract
         */
        public function registerPage(\MediaTown\Frameworks\FrontendEditor\PageAbstract $page){
            try{
                //checks whether page has been saved earlier or not, if not then making new entry for the page
                return $this->getPage($page->getId());
            }catch(\Exception $e){
                //error only when failed to load page
                //saving the page
                $page->save();
            }
            return $page;
        }

	    /**
	     * Engine::registerPages()
	     *
	     * @param PageAbstract[] $pages
	     *
	     * @return void
	     * @throws Exception
	     */
        public function registerPages($pages){
            if(!is_array($pages))
                throw new \Exception('$pages parameter should be an array containing instance of class inherited from PageAbstract');
            foreach($pages as $page){
                try{
                    $this->getPage($page->getId());
                }catch(\Exception $e){
                    //error only when failed to load page
                    //saving the page
                    $page->save();
                }
            }
        }
        
        /**
         * Engine::hasPage()
         * 
         * @param string $pageId
         * @return bool
         */
        public function hasPage($pageId){
            try{
                $this->getSetting("CMSPage_".$pageId);
                return true;
            }catch(Exception $e){
                //error only when no setting exists
                return false;
            }
        }
        
        /**
         * Engine::getPage()
         * 
         * @param string $pageId
         * @throws Exception
         * @return PageAbstract
         */
        public function getPage($pageId){
            try{
                //loading the page
                return $this->getSetting("CMSPage_".$pageId);
            }catch(\Exception $e){
                throw new \Exception("Failed to load the page.");
            }     
        }

	    /**
	     * @param $pageId
	     *
	     * @return PageAbstract
	     */
		public function clonePage($pageId){
	        $pageInstance = $this->getPage($pageId);
	        $copier = new DeepCopy();
	        $clonedPageInstance = $copier->copy($pageInstance);
	        $clonedPageInstance->setId(uniqid($pageId));
	        //checking if page creator is attached, if yes then cloning it too
	        if(isset($clonedPageInstance->pageCreatorId)){
		        $pageCreator = PageCreator::getInstance($clonedPageInstance);
		        $clonedPageCreator = clone $pageCreator;
		        $layout = $clonedPageCreator->getLayout();
		        usleep(500);
		        $clonedLayout = new PageLayout(uniqid());
		        $clonedPageInstance->layoutName = $clonedLayout->getId();
		        foreach($layout->getEditables() as $editable){
			        foreach($clonedPageInstance->getEditables() as $entry){
				        if(strstr($entry->getId(), $editable->editableId) !== false){
					        $clonedLayout->addEditable($clonedPageInstance->getId(), $entry->getId());
					        break;
				        }
			        }
		        }
		        //saving layout and page creator
		        $clonedLayout->save();
		        $clonedPageCreator->save();
	        }
	        $clonedPageInstance->save();
	        return $clonedPageInstance;
        }

        public function deletePage($pageId){
            $pageInstance = $this->getPage($pageId);
            if(isset($pageInstance->pageCreatorId)){
            	//deleting page creator setting
				$this->deleteSetting($pageInstance->pageCreatorId);
				//deleting page layout setting
				$this->deleteSetting("CMSPageLayout_".$pageInstance->layoutName);
            }
            //deleting the page setting
            $this->deleteSetting("CMSPage_".$pageId);
        }
        
        public function registerPageLayout( PageLayout $pageLayout){
            try{
                return $this->getPageLayout($pageLayout->getId());
            }catch(Exception $e){
                $this->currentPageLayout = $pageLayout;
                $pageLayout->save();
                return $pageLayout;
            }
        }
        
        public function getPageLayout($layoutId){
            try{
                $this->currentPageLayout = $this->getSetting("CMSPageLayout_".$layoutId);
                return $this->currentPageLayout;
            }catch(Exception $e){
                throw new \Exception('Failed to load page layout with specified $layoutId');
            }
        }
        
        private function imageUploadHandler(){
            $request = Request::getInstance();
            if($request->has('handler') and $request->handler == "cmsengine" and $request->method == "imageuploader"){
                require_once dirname(__FILE__) . '/Controls/views/imageuploader.php';
                die();
            }
        }
        
        private function fileUploadHandler(){
            $request = Request::getInstance();
            if($request->has('handler') and $request->handler == "cmsengine" and $request->method == "fileuploader"){
                require_once dirname(__FILE__) . '/Controls/views/fileuploader.php';
                die();
            }
        }
        
        private function editorImageHandler(){
            $request = Request::getInstance();
            if($request->has('handler') and $request->handler="cmsengine"){
                switch($request->method){
                    case 'editorImageUpload': require_once dirname(__FILE__) . '/Controls/views/editorimageuploader.php'; die();
                    case 'editorImageBrowse': require_once dirname(__FILE__) . '/Controls/views/editorimagebrowser.php'; die();
                    case 'editorFileUpload': require_once dirname(__FILE__) . '/Controls/views/editorfileupload.php'; die();
                    case 'editorFileBrowse': require_once dirname(__FILE__) . '/Controls/views/editorfilebrowser.php'; die();
                }
            }
        }
        
        public function ajaxHandler(){
            switch($_REQUEST['method']){
                case 'getFrontendEditor': {
                    try{
                        if(!isset($_REQUEST['pageId']) or !isset($_REQUEST['editableId']))
                            throw new \Exception("Invalid parameters for method call: getFrontendEditor");
                        $pageId = $_REQUEST['pageId'];
                        $editableId = $_REQUEST['editableId'];
                        $page = $this->getPage($pageId);
                        $page->getEditableById($editableId)->getFrontendEditor();
                        echo $this->addEditorCallback($page->getEditableById($editableId)); 
                    }catch(\Exception $e){
                        header($_SERVER['SERVER_PROTOCOL'].' 500 '.$e->getMessage(), true, 500);
                    }
                    break;
                }
                case 'getRenderedEditable': {
                    try{
                        if(!isset($_REQUEST['pageId']) or !isset($_REQUEST['editableId']))
                            throw new \Exception("Invalid parameters for method call: getRenderedEditable");
                        $pageId = $_REQUEST['pageId'];
                        $editableId = $_REQUEST['editableId'];
                        $page = $this->getPage($pageId);
                        $page->getEditableById($editableId)->render();                        
                    }catch(\Exception $e){
                        header($_SERVER['SERVER_PROTOCOL'].' 500 '.$e->getMessage(), true, 500);
                    }
                    break;
                }
                case 'hideEditable': {
                    $response = new \stdclass;
                    $response->error = false;
                    $response->success = false;
                    try{
                        if(!isset($_REQUEST['pageId']) or !isset($_REQUEST['editableId']))
                            throw new \Exception("Invalid parameters for method call: hideEditable");
                        $pageId = $_REQUEST['pageId'];
                        $editableId = $_REQUEST['editableId'];
                        $page = $this->getPage($pageId);
                        $page->getEditableById($editableId)->hide();
                        $page->save();
                        $response->success = true;
                    }catch(\Exception $e){
                        $response->error = true;
                        $response->errorMessage = $e->getMessage();
                    }
                    echo json_encode($response);
                    break;
                }
                case 'showEditable': {
                    $response = new \stdclass;
                    $response->error = false;
                    $response->success = false;
                    try{
                        if(!isset($_REQUEST['pageId']) or !isset($_REQUEST['editableId']))
                            throw new \Exception("Invalid parameters for method call: showEditable");
                        $pageId = $_REQUEST['pageId'];
                        $editableId = $_REQUEST['editableId'];
                        $page = $this->getPage($pageId);
                        $page->getEditableById($editableId)->show();
                        $page->save();
                        $response->success = true;
                    }catch(\Exception $e){
                        $response->error = true;
                        $response->errorMessage = $e->getMessage();
                    }
                    echo json_encode($response);
                    break;
                }
                case 'addNewEditable': {
                    $response = new \stdClass;
                    $response->error = false;
                    $response->success = false;
                    
                    try{
                        $page = $this->getPage($_REQUEST['pageId']);
                        $pageLayout = $this->getPageLayout($page->layoutName);
                        $pageCreator = \MediaTown\Frameworks\FrontendEditor\PageCreator::getInstance($page);
                        $pageCreator->addEditable($_REQUEST['pageId'], $_REQUEST['editableTemplateId'], $_REQUEST['editableCaption']);
                        $response->success = true;
                    }catch(Exception $e){
                        $response->error = true;
                        $response->errorMessage = $e->getMessage();
                    }
                    
                    echo json_encode($response);
                    break;
                }
                case 'duplicateEditable': {
                    $response = new \stdclass;
                    $response->error = false;
                    $response->success = false;
                    
                    try{
                        $page = $this->getPage($_REQUEST['pageId']);
                        $pageLayout = $this->getPageLayout($page->layoutName);
                        $editable = $page->getEditableById($_REQUEST['editableId']);
                        $deepCopy = new \DeepCopy\DeepCopy();
                        $duplicateEditable = $deepCopy->copy($editable);
                        $duplicateEditable->setCaption($_REQUEST['editableCaption']);
                        $page->addEditable($duplicateEditable, true);
                        //updating Inline Editor Control Id
                        foreach($duplicateEditable->getControls() as $control){
                            if($control instanceof \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor){
                                $control->setId('cloned_'.$control->getId());
                            }
                        }
                        $page->save();
                        $pageLayout->addEditable($page->getId(), $duplicateEditable->getId());
                        $pageLayout->save();
                        $response->success = true;
                    }catch(Exception $e){
                        $response->error = true;
                        $response->errorMessage = $e->getMessage();       
                    }
                    
                    echo json_encode($response);
                    break;
                }
                case 'saveEditable': {
                    $response = new \stdclass;
                    $response->error = false;
                    $response->success = false;
                    try{
                        if(!isset($_REQUEST['pageId']) or !isset($_REQUEST['editableId']))
                            throw new \Exception("Invalid parameters for method call: saveEditable");
                        $pageId = $_REQUEST['pageId'];
                        $editableId = $_REQUEST['editableId'];
                        $page = $this->getPage($pageId);
                        $page->getEditableById($editableId)->saveEditable();
                        $page->save();
                        $response->success = true;
                    }catch(\Exception $e){
                        $response->error = true;
                        $response->errorMessage = $e->getMessage();
                    }
                    echo json_encode($response);
                    break;
                }
                case 'deleteEditable': {
                    $response = new \stdClass;
                    $response->error = false;
                    $response->success = false;
                    
                    try{
                        $page = $this->getPage($_REQUEST['pageId']);
                        $page->removeEditableById($_REQUEST['editableId']);
                        $page->save();
                        $pageLayout = $this->getPageLayout($page->layoutName);
                        $pageLayout->removeEditable($_REQUEST['pageId'], $_REQUEST['editableId']);
                        $pageLayout->save();
                        $response->success = true;
                    }catch(Exception $e){
                        $response->error = true;
                        $response->error = $e->getMessage();
                    }
                    
                    echo json_encode($response);
                    break;
                }
                case 'updateEditableCaption': {
                    $response = new \stdClass;
                    $response->error = false;
                    $response->success = false;
                    
                    try{
                        $page = $this->getPage($_REQUEST['pageId']);
                        $page->getEditableById($_REQUEST['editableId'])->setCaption($_REQUEST['newCaption']);
                        $page->save();
                        $response->success = true;
                    }catch(Exception $e){
                        $response->error = true;
                    }
                    
                    echo json_encode($response);
                    break;
                }
                case 'saveEditableArrangement': {
                    $response = new \stdClass;
                    $response->error = false;
                    $response->success = false;
                    
                    try{
                        $pageLayout = $this->getPageLayout($_REQUEST['page_layout_id']);
                        $data = $_REQUEST['data'];
                        $newArrangment = array();
                        if(!is_array($data))
                            throw new Exception();
                        foreach($data as $entry)
                            $newArrangment[] = (object)array('pageId' => $entry['page_id'], 'editableId' => $entry['editable_id']);
                        $pageLayout->rearrangeEditables($newArrangment)->save();
                        $response->success = true;
                    }catch(\Exception $e){
                        $response->error = true;
                    }
                    echo json_encode($response);
                    break;
                }
                case 'resetInlineEditorContent': {
                    $response = new \stdclass;
                    $response->error = false;
                    $response->success = false;
                    
                    try{
                        if(!isset($_REQUEST['pageId']) or !isset($_REQUEST['editableId']))
                            throw new \Exception("Invalid parameters for method call: resetInlineEditorContent");
                        $pageId = $_REQUEST['pageId'];
                        $editableId = $_REQUEST['editableId'];
                        $controlId = $_REQUEST['controlId'];
                        $page = $this->getPage($pageId);
                        $control = $page->getEditableById($editableId)->getControlById($controlId);
                        if($control instanceof \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor)
                            $control->resetOriginalContent();
                        elseif($control instanceof \MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor ||
                               $control instanceof \MediaTown\Frameworks\FrontendEditor\Controls\BasicEditor)
                            $control->getAttachedInlineControl()->resetOriginalContent();
                        elseif($control instanceof \MediaTown\Frameworks\FrontendEditor\Controls\Textbox ||
                               $control instanceof \MediaTown\Frameworks\FrontendEditor\Controls\Textarea)
                            $control->resetOriginalContent();
                        else
                            throw new Exception('No InlineEditor control found with specified control Id');
                        $page->save();
                        $response->success = true;
                    }catch(Exception $e){
                        $response->error = true;
                        $response->errorMessage = $e->getMessage();
                    }
                    
                    echo json_encode($response);
                    break;
                }
                case 'loadImageSelector': {
                    $resources = get_posts(array(
                        'post_type' => 'attachment',
                        'posts_per_page' => -1,
                        'fields' => 'ids'
                    ));
                    $html = '<div class="row">';
                    if(count($resources) > 0){
                        $index = 0;
                        foreach($resources as $entryId){
                            $filename = basename( get_attached_file( $entryId ) );
                            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                            $displayIcon = '<i class="fa fa-file></i>';
                            if(!in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'bmp'))) continue;
                            if($index % 6 == 0 and $index != 0) $html .= '</div><div class="row">';
                            $thumbnail = wp_get_attachment_image_src($entryId);
                            $editorDisplay = wp_get_attachment_image_src($entryId, 'cms-display-image');
                            $html .= '<div class="col-sm-2"><img alt="" src="'.$thumbnail[0].'" class="img-rounded img-responsive cmsengine-image-selector-image" onclick="CMSPageHandler.ImageHandler.setImageFromSelector(this)" data-attachment-id="'.$entryId.'" data-image-url="'.$editorDisplay[0].'" data-control-id="'.$_REQUEST['controlId'].'" /></div>';
                            $index++;
                            if($index == 500) break; 
                        }
                    }
                    $html .= '</div>';
                    echo $html;
                    break;
                }
                case 'loadFileSelector': {
                    $resources = get_posts(array(
                        'post_type' => 'attachment',
                        'posts_per_page' => -1,
                        'fields' => 'ids'
                    ));
                    $html = '<div class="row">';
                    if(count($resources) > 0){
                        $index = 0;
                        foreach($resources as $entryId){
                            $filename = basename( get_attached_file( $entryId ) );
                            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                            $displayIcon = '<i class="fa fa-file></i>';
                            if(in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'bmp'))) continue;
                            if($index % 6 == 0 and $index != 0) $html .= '</div><div class="row">';
                            $fileURL = wp_get_attachment_url($entryId);
                            $fileThumbnail = '<i class="fa fa-file"></i>';
                            switch($ext){
                                case 'pdf': $fileThumbnail = '<span style="font-size: 24px; vertical-align: middle;"><i class="fa fa-file-pdf-o"></i></span>'; break;
                                case 'doc':
                                case 'docx': $fileThumbnail = '<i class="fa fa-file-word-o"></i>'; break;
                                case 'txt': $fileThumbnail = '<i class="fa fa-file-text-o"></i>'; break;
                                case 'xls':
                                case 'xlsx': $fileThumbnail = '<i class="fa fa-file-excel-o"></i>'; break;
                                case 'zip':
                                case 'gzip':
                                case 'tar':
                                case 'bz2':
                                case 'rar': $fileThumbnail = '<i class="fa fa-file-archive-o"></i>'; break;
                            }
                            $html .= '<div class="col-sm-3"><div style="cursor: pointer; text-align: center;" onclick="CMSPageHandler.FileHandler.setFileFromSelector(this)" data-attachment-id="'.$entryId.'" data-file-name="'.get_post_field('post_title', $entryId).'" data-thumbnail="'.htmlentities($fileThumbnail).'" data-control-id="'.$_REQUEST['controlId'].'">'.$fileThumbnail.'<p><small>'.get_post_field('post_title', $entryId).'</small></p></div></div>';
                            $index++;
                            if($index == 250) break;
                        }
                    }
                    $html .= '</div>';
                    echo $html;
                    break;
                }
                case 'addNewChildControl': {
                    try{
                        $page = $this->getPage($_REQUEST['pageId']);
                        $editable = $page->getEditableById($_REQUEST['editableId']);
                        $parentControl = $editable->getControlById($_REQUEST['parentControlId']);
                        $control = $parentControl->{$_REQUEST['callbackFunc']}();
                        if($control->getType() != \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_PROXY) $page->save();
                        //generating control for editing
                        $modalId = 'modal_edit_control_'.$control->getId();
                        ob_start();
                        $control->render();
                        $controlCode = ob_get_clean();
                        $formCode = 
                            '<div class="cmsengine modal" id="'.$modalId.'">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button title="Click to maximize / un-maximize dialog" type="button" class="pull-right btn btn-default btn-xs" data-action="maximize" data-mode="normal" onclick="CMSPageHandler.maximizeDialog(this)"><i class="fa fa-tv"></i></button>
                                            <h4 class="modal-title"><i class="fa fa-edit"></i> Edit</h4>
                                        </div>
                                        <div class="modal-body">'.$controlCode.'</div>
                                        <div class="modal-footer">'.
                                            ( $control->getType() == \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_PROXY ? '
                                            <button class="btn btn-sm btn-fill btn-success" type="button" data-loading-text="Please wait..." onclick="CMSPageHandler.saveControl({element: this, pageId: \''.$page->getId().'\', editableId: \''.$editable->getId().'\', parentControlId: \''.$control->getParentControl()->getId().'\', isProxy: true})"><i class="fa fa-check"></i> Save</button>
                                            <button class="btn btn-sm btn-fill btn-danger" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>'
                                            : '
                                            <button class="btn btn-sm btn-fill btn-success" type="button" data-loading-text="Please wait..." onclick="CMSPageHandler.saveControl({element: this, pageId: \''.$page->getId().'\', editableId: \''.$editable->getId().'\', controlId: \''.$control->getId().'\', isProxy: false})"><i class="fa fa-check"></i> Save</button>
                                            <button class="btn btn-sm btn-fill btn-danger" type="button" data-loading-text="Please wait..." onclick="CMSPageHandler.cancelAddControl({element: this, pageId: \''.$page->getId().'\', editableId: \''.$editable->getId().'\', controlId: \''.$control->getId().'\'})"><i class="fa fa-times"></i> Cancel</button>').
                                        '</div>
                                    </div>
                                </div>
                            </div>';
                        $formCode .= $this->addEditorCallback($control);
                        $response = new \stdclass;
                        $response->modalId = $modalId;
                        $response->html = $formCode;
                        echo json_encode($response);                                        
                    }catch(\Exception $e){
                        header($_SERVER['SERVER_PROTOCOL'].' 500 '.$e->getMessage(), true, 500);
                        echo $e->getTraceAsString();
                    }
                    break;
                }
                case 'deleteControl': {
                    $response = new \stdclass;
                    $response->error = false;
                    $response->success = false;
                    
                    try{
                        $page = $this->getPage($_REQUEST['pageId']);
                        $editable = $page->getEditableById($_REQUEST['editableId']);
                        if(isset($_REQUEST['isProxy']) and (bool)$_REQUEST['isProxy']){
                            $parentControl = $editable->getControlById($_REQUEST['parentControlId']);
                            $proxyDataId = (isset($_REQUEST['proxyDataId']) ? $_REQUEST['proxyDataId'] : null);
                            if($proxyDataId === null) throw new Exception('Failed to delete. Rquired information is missing.');
                            $parentControl->proxyDelete($proxyDataId);    
                        }else{
                            $control = $editable->getControlById($_REQUEST['controlId']);
                            $control->getParentControl()->removeControl($control);
                            $page->save();
                        }
                        $response->success = true;
                    }catch(\Exception $e){
                        $response->error = true;
                        $response->errorMessage = $e->getMessage();    
                    }
                    
                    echo json_encode($response);
                    break;
                }
                case 'saveControl': {
                    $response = new \stdclass;
                    $response->error = false;
                    $response->success = false;
                    
                    try{
                        $page = $this->getPage($_REQUEST['pageId']);
                        $editable = $page->getEditableById($_REQUEST['editableId']);
                        if(isset($_REQUEST['isProxy']) and (bool)$_REQUEST['isProxy']){
                            $parentControl = $editable->getControlById($_REQUEST['parentControlId']);
                            $proxyDataId = (isset($_REQUEST['proxyDataId']) ? $_REQUEST['proxyDataId'] : null);
                            $parentControl->proxySave($proxyDataId);   
                        }else{
                            $control = $editable->getControlById($_REQUEST['controlId']);
                            $control->saveControl();
                            $page->save();
                        }
                        $response->success = true;
                    }catch(\Exception $e){
                        $response->error = true;
                        $response->errorMessage = $e->getMessage();
                    }
                    
                    echo json_encode($response);
                    break;
                }
                case 'editControl': {
                    try{
                        $page = $this->getPage($_REQUEST['pageId']);
                        $editable = $page->getEditableById($_REQUEST['editableId']);
                        if(isset($_REQUEST['isProxy']) and (bool)$_REQUEST['isProxy']){
                            $parentControl = $editable->getControlById($_REQUEST['parentControlId']);
                            $control = $parentControl->proxyEdit($_REQUEST['proxyDataId']);   
                        }else{
                            $control = $editable->getControlById($_REQUEST['controlId']);
                        }
                        //generating control for editing
                        $modalId = 'modal_edit_control_'.$control->getId();
                        ob_start();
                        $control->render();
                        $controlCode = ob_get_clean();
                        $formCode = 
                            '<div class="cmsengine modal" id="'.$modalId.'">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button title="Click to maximize / un-maximize dialog" type="button" class="pull-right btn btn-default btn-xs" data-action="maximize" data-mode="normal" onclick="CMSPageHandler.maximizeDialog(this)"><i class="fa fa-tv"></i></button>
                                            <h4 class="modal-title"><i class="fa fa-edit"></i> Edit</h4>
                                        </div>
                                        <div class="modal-body">'.$controlCode.'</div>
                                        <div class="modal-footer">'.
                                            ($control->getType() == ControlAbstract::TYPE_CONTROL_PROXY ? '
                                            <button class="btn btn-sm btn-fill btn-success" type="button" data-loading-text="Please wait..." onclick="CMSPageHandler.saveControl({element: this, pageId: \''.$page->getId().'\', editableId: \''.$editable->getId().'\', parentControlId: \''.$parentControl->getId().'\', isProxy: true, proxyDataId: \''.$_REQUEST['proxyDataId'].'\'})"><i class="fa fa-check"></i> Save</button>
                                            <button class="btn btn-sm btn-fill btn-danger" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>'
                                            : '
                                            <button class="btn btn-sm btn-fill btn-success" type="button" data-loading-text="Please wait..." onclick="CMSPageHandler.saveControl({element: this, pageId: \''.$page->getId().'\', editableId: \''.$editable->getId().'\', controlId: \''.$control->getId().'\', isProxy: false})"><i class="fa fa-check"></i> Save</button>
                                            <button class="btn btn-sm btn-fill btn-danger" type="button" onclick="CMSPageHandler.closeDialog(this)"><i class="fa fa-times"></i> Cancel</button>').
                                        '</div>
                                    </div>
                                </div>
                            </div>';
                        $formCode .= $this->addEditorCallback($control);
                        $response = new \stdclass;
                        $response->modalId = $modalId;
                        $response->html = $formCode;
                        echo json_encode($response);                                        
                    }catch(\Exception $e){
                        header($_SERVER['SERVER_PROTOCOL'].' 500 '.$e->getMessage(), true, 500);
                    }
                    break;
                }
                default: {
                    header($_SERVER['SERVER_PROTOCOL'].' 500 Unsupported method passed', true, 500);
                }
            }
            die();
        }
        
        private function addEditorCallback($control){
            $hasEditor = false;
            if($control instanceof CMSEditable || $control instanceof CMSControl){
            	$editorCallbackCode = '';
            	foreach($control->getControls() as $xcontrol){
            	    if(!$xcontrol instanceof CMSControl) continue;
            		if($xcontrol->getType() == CMSControl::TYPE_CONTROL_EDITOR)
            			$editorCallbackCode .= "$('#".$xcontrol->getId()."').val(CKEDITOR.instances['".$xcontrol->getId()."'].getData()); ";
            		if($xcontrol->getType() == CMSControl::TYPE_CONTROL_CUSTOM){
            			foreach($xcontrol->getControls() as $ycontrol){
       			            if(!$ycontrol instanceof CMSControl) continue;
            				if($ycontrol->getType() == CMSControl::TYPE_CONTROL_EDITOR)
            					$editorCallbackCode .= "$('#".$ycontrol->getId()."').val(CKEDITOR.instances['".$ycontrol->getId()."'].getData()); ";
            			}
            		}
            	}
            	$editorCallbackCode = '<script>function editorCallback(){ '.$editorCallbackCode.' }</script>';
            	return $editorCallbackCode; 
            }else{
            	throw new \Exception('Editor callback is only available for $control of type CMSEditable or CMSControl');
            }
        }
        
        /**
         * Engine::registerFooterCode()
         * 
         * @param string $code
         * @return void
         */
        public function registerFooterCode($code){
            $this->additionalFooterCode[] = $code;
        }
        
        public function getEditorHeaderCode(){
            if(self::$isEditorEnabled):
                require 'includes/editor.css.php';
            else:
                require 'includes/editor.live.css.php';
            endif;
        }
        
        public function getEditorFooterCode(){
            if(self::$isEditorEnabled):
                echo 
                    '<script src="'.$this->assetsBaseURL.'/ckeditor/ckeditor.js"></script>
                     <script src="'.$this->assetsBaseURL.'/colpick/js/colpick.js"></script>
                     <script src="'.$this->assetsBaseURL.'/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
                     <script src="'.$this->assetsBaseURL.'/bootbox.js/bootbox.js"></script>
																													  
                     <script src="'.$this->assetsBaseURL.'/jquery.nicescroll/jquery.nicescroll.min.js"></script>
                     <script>';
                ob_start();
                require 'includes/editor.js.php';
                $editorJSCode = ob_get_clean();
                //optimizing js code
                if(!file_exists(dirname(__FILE__).'/includes/editor.min.js') && function_exists('exec') && $this->optimizeEditorJS){
                    //dumping js code to file
                    file_put_contents(dirname(__FILE__).'/includes/editor.js', $editorJSCode);
                    //changing current working directory
                    $currentWorkingDirectory = getcwd();
                    chdir(dirname(__FILE__));
                    shell_exec("java -jar ./tools/yuicompressor-2.4.8.jar -o ./includes/editor.min.js ./includes/editor.js");
                    //restoring current working directory
                    chdir($currentWorkingDirectory);
                    echo $editorJSCode;
                }elseif(file_exists(dirname(__FILE__).'/includes/editor.min.js') && $this->optimizeEditorJS){
                    echo file_get_contents(dirname(__FILE__).'/includes/editor.min.js');
                }else{
                    echo $editorJSCode; 
                }
                echo '</script>';
                echo implode("\n", $this->additionalFooterCode);
            endif;
            
            //including live js codes
            echo '<script src="'.$this->assetsBaseURL.'/waypoints/lib/jquery.waypoints.min.js"></script>
				  <script src="'.$this->assetsBaseURL.'/waypoints/lib/shortcuts/sticky.min.js"></script>	
                  <script src="'.$this->assetsBaseURL.'/parallax.js/parallax.min.js"></script>';
            ob_start();
            require 'includes/editor.live.js.php';
            $editorLiveJSCode = ob_get_clean();
            echo '<script>';
            //optimizing hs code
            if(!file_exists(dirname(__FILE__).'/includes/editor.live.min.js') && function_exists('exec') && $this->optimizeEditorJS){
                //dumping js code to file
                file_put_contents(dirname(__FILE__).'/includes/editor.live.js', $editorLiveJSCode);
                //changing current working directory
                $currentWorkingDirectory = getcwd();
                chdir(dirname(__FILE__));
                shell_exec("java -jar ./tools/yuicompressor-2.4.8.jar -o ./includes/editor.live.min.js ./includes/editor.live.js");
                //restoring current working directory
                chdir($currentWorkingDirectory);
                echo $editorLiveJSCode;
            }elseif(file_exists(dirname(__FILE__).'/includes/editor.live.min.js') && $this->optimizeEditorJS){
                echo file_get_contents(dirname(__FILE__).'/includes/editor.live.min.js');
            }else{
                echo $editorLiveJSCode; 
            }
            echo '</script>';
        }
        
    }