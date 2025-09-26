<?php

    namespace MediaTown\Frameworks\FrontendEditor\Controls;
    
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use \MediaTown\Frameworks\FrontendEditor\ImageManager as CMSImageManager;
    use Exception;

    class ImageUploader extends CMSControl{
        
        const RETURN_ONLY_URL = "only_url";
        const RETURN_FULL_DETAILS = "full_details";
        
        public $isProxyControl = false; 
        
        public function __construct($name){
            usleep(10);
            parent::__construct(uniqid('CMSControlImageUploader_'), $name, CMSControl::TYPE_CONTROL_IMAGE);
        }
        
        public function render(){
            $htmlcode = '<!-- CMSControlImageUploader - id: '.$this->id.', name: '.$this->name.' -->'."\n";
            $htmlcode .= '<div class="box-image-uploader cmsengine" data-image-uploader-id="'.$this->getId().'" data-image-uploader-name="'.$this->getName().'">';
            if($this->entryId){
                $htmlcode .=
                    '<input type="hidden" name="'.$this->getName().'" id="'.$this->getId().'" value="'.$this->entryId.'" />' .
                    '<div class="wrapper-image-uploader-image" style="position: relative; display: inline-block; max-width: 100%;"><img alt="" src="'.$this->getEditorDisplay().'" class="img-rounded img-responsive" /></div>' .
                    '<iframe src="'.CMSEngine::getInstance()->appBaseURL.'?handler=cmsengine&method=imageuploader&status=change&pageId='.$this->getEditable()->getPage()->getId().'&editableId='.$this->getEditable()->getId().'&id='.$this->getId().($this->isProxyControl ? '&isProxyControl=1' : '&isProxyControl=0').'" style="width: 100%; height: 40px; border: none;"></iframe>' ;
            }else{
                $htmlcode .= '<iframe src="'.CMSEngine::getInstance()->appBaseURL.'?handler=cmsengine&method=imageuploader&status=new&pageId='.$this->getEditable()->getPage()->getId().'&editableId='.$this->getEditable()->getId().'&id='.$this->getId().($this->isProxyControl ? '&isProxyControl=1' : '&isProxyControl=0').'" style="width: 100%; height: 40px; border: none;"></iframe>' ;
            }
            $htmlcode .= '</div>';
            return $htmlcode;
        }
        
        public function saveControl(){
            $request = Request::getInstance();
            if($request->has($this->getName()))
                $this->entryId = $request->{$this->getName()};
            else
                $this->entryId = null;
            $this->saveExtensions();
        }
        
        public function setEntryId($entryId){
            $this->entryId = $entryId;
        }
        
        public function getFullImage($returnType = ImageUploader::RETURN_ONLY_URL){
            if($this->entryId){
                $image = wp_get_attachment_image_src($this->entryId, 'full');
                return $image[0];
            }else{
                return null;
            }   
        }
        
        public function getThumbnail($size = 150){
            if($this->entryId){
                $thumbnail = wp_get_attachment_image_src($this->entryId);
                return $thumbnail[0];
            }else{
                return null;
            }
        }
        
        public function getEditorDisplay(){
            if($this->entryId){
                $image = wp_get_attachment_image_src($this->entryId, 'cms-display-image');
                return $image[0];
            }else{
                return null;
            }
        }
    }