<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use \MediaTown\Frameworks\FrontendEditor\FileManager;
    use Exception;

    class FileUploader extends CMSControl{
        
        const RETURN_ONLY_URL = "only_url";
        const RETURN_FULL_DETAILS = "full_details";
        
        public $isProxyControl = false; 
        
        public function __construct($name){
            usleep(10);
            parent::__construct(uniqid('CMSControlFileUploader_'), $name, CMSControl::TYPE_CONTROL_FILE);
        }
        
        public function render(){
            $htmlcode = '<!-- CMSControlFileUploader - id: '.$this->id.', name: '.$this->name.' -->'."\n";
            $htmlcode .= '<div class="box-file-uploader cmsengine" data-file-uploader-id="'.$this->getId().'" data-file-uploader-name="'.$this->getName().'">';
            if($this->entryId){
                $htmlcode .=
                    '<input type="hidden" name="'.$this->getName().'" id="'.$this->getId().'" value="'.$this->entryId.'" />' .
                    '<div class="wrapper-file-uploader" style="position: relative; display: inline-block; padding: 15px 5px;">'.$this->getFileThumbnail().' &nbsp; '.FileManager::getInstance()->getFile($this->entryId)->name.'</p></div>' .
                    '<iframe src="'.CMSEngine::getInstance()->appBaseURL.'?handler=cmsengine&method=fileuploader&status=change&pageId='.$this->getEditable()->getPage()->getId().'&editableId='.$this->getEditable()->getId().'&id='.$this->getId().($this->isProxyControl ? '&isProxyControl=1' : '&isProxyControl=0').'" style="width: 100%; height: 75px; border: none;"></iframe>' ;
            }else{
                $htmlcode .= '<iframe src="'.CMSEngine::getInstance()->appBaseURL.'?handler=cmsengine&method=fileuploader&status=new&pageId='.$this->getEditable()->getPage()->getId().'&editableId='.$this->getEditable()->getId().'&id='.$this->getId().($this->isProxyControl ? '&isProxyControl=1' : '&isProxyControl=0').'" style="width: 100%; height: 75px; border: none;"></iframe>' ;
            }
            $htmlcode .= '</div>';
            return $htmlcode;
        }
        
        public function saveControl(){
            $request = Request::getInstance();
            if($request->has($this->getName()))
                $this->entryId = $request->{$this->getName()};
            $this->saveExtensions();
        }
        
        public function setEntryId($entryId){
            $this->entryId = $entryId;
        }
        
        public function getURL(){
            if($this->entryId)
                return wp_get_attachment_url($this->entryId);
        }
        
        public function getFileThumbnail(){
            if($this->entryId){
                $filename = basename( get_attached_file( $this->entryId ) );
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                $thumbnail = '<i class="fa fa-file"></i>';
                switch($ext){
                    case 'pdf': $thumbnail = '<span style="font-size: 24px; vertical-align: middle;"><i class="fa fa-file-pdf-o"></i></span>'; break;
                    case 'doc':
                    case 'docx': $thumbnail = '<i class="fa fa-file-word-o"></i>'; break;
                    case 'txt': $thumbnail = '<i class="fa fa-file-text-o"></i>'; break;
                    case 'xls':
                    case 'xlsx': $thumbnail = '<i class="fa fa-file-excel-o"></i>'; break;
                    case 'zip':
                    case 'gzip':
                    case 'tar':
                    case 'bz2':
                    case 'rar': $thumbnail = '<i class="fa fa-file-archive-o"></i>'; break;
					case 'jpg':		   
                    case 'jpeg':
                    case 'png':
                    case 'gif': $thumbnail = '<i class="fa fa-file-image-o"></i>'; break;
                }
                return $thumbnail;
            }else{
                return null;
            }
        }
    }