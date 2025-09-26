<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    use \MediaTown\Frameworks\FrontendEditor\PageAbstract as CMSPage;
    use \MediaTown\Frameworks\FrontendEditor\EditableAbstract as CMSEditable;
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\FilterAbstract as CMSFilter;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;
    
    class Engine{
        
        public static $instance;
        public static $isEditorEnabled;
        public static $cachedPages = array();
        
        public $appBaseURL = null;
        public $ajaxHandlerURL = null;
        public $dbaseConn = null;
        public $settingsTable = "cms_engine_settings";
        public $optimizeEditorJS = false;
        
        private $additionalFooterCode = array();
        
        /**
         * Engine::initialize()
         * 
         * @param array $settings
         * @return void
         */
        public static function initialize($settings = null){
             //starting php session if not
            if(!session_id()) session_start();
            //editor initialization
            self::$isEditorEnabled = (isset($settings["enableEditor"]) ? $settings["enableEditor"] : false);
            if(self::$instance == null) self::$instance = new Engine();
            if(isset($settings['appBaseURL'])){
                self::$instance->appBaseURL = $settings['appBaseURL'];
                self::$instance->ajaxHandlerURL = home_url('/wp-admin/admin-ajax.php');
            }
            if(isset($settings['optimizeEditorJS'])){
                self::$instance->optimizeEditorJS = $settings['optimizeEditorJS'];
            }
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
         * 
         * @return Engine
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
                add_action('wp_head', array($this, 'getEditorHeaderCode'), 200);
                add_action('wp_ajax_pageeditor_cms_handler', array($this, 'ajaxHandler'));
                add_action('wp_ajax_nopriv_pageeditor_cms_handler', array($this, 'ajaxHandler'));
                add_action('wp_footer', array($this, 'getEditorFooterCode'), 90);
                //adding image size
                add_image_size('cms-display-image', 9999, 150);
                add_image_size('big-thumbnail', 150, 150, true);
            }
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
                throw new \Exception("Failed to load setting");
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
         * @return void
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
                        if(!$control instanceof \MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor)
                            throw new Exception('No InlineEditor control found with specified control Id');
                        $control->resetOriginalContent();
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
                                            ($control->getType() == \MediaTown\Frameworks\FrontendEditor\ControlAbstract::TYPE_CONTROL_PROXY ? '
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
            endif;
        }
        
        public function getEditorFooterCode(){
            if(self::$isEditorEnabled):
                echo 
                    '<script src="bower_components/ckeditor/ckeditor.js"></script>
                     <script src="bower_components/colpick/js/colpick.js"></script>
                     <script src="bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
                     <script src="bower_components/bootbox.js/bootbox.js"></script>
                     <script>';
                ob_start();
                require 'includes/editor.js.php';
                $editorJSCode = ob_get_clean();
                //optimizing js code
                if(!file_exists(dirname(__FILE__).'/includes/editor.min.js') && function_exists('exec') && $this->optimizeEditorJS){
                    //dumping js code to file
                    $editorJSPath = dirname(__FILE__).'/includes/editor.js';
                    file_put_contents(dirname(__FILE__).'/includes/editor.js', $editorJSCode);
                    //changing current working directory
                    $currentWorkingDirectory = getcwd();
                    chdir(dirname(__FILE__));
                    shell_exec("java -jar ./tools/yuicompressor-2.4.8.jar -o ./includes/editor.min.js ./includes/editor.js");
                    //restoring current working directory
                    chdir($currentWorkingDirectory);
                }elseif(file_exists(dirname(__FILE__).'/includes/editor.min.js') && $this->optimizeEditorJS){
                    echo file_get_contents(dirname(__FILE__).'/includes/editor.min.js');
                }else{
                    echo $editorJSCode; 
                }
                echo '</script>';
                echo implode("\n", $this->additionalFooterCode);
            endif;
        }
        
    }