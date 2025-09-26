<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\PageAbstract as CMSPage;
    use \MediaTown\Frameworks\FrontendEditor\EditableAbstract as CMSEditable;
    use \MediaTown\Frameworks\FrontendEditor\FilterAbstract as CMSFilter;
    use Exception;

    class ImageManager{
        
        private $name = "CMSImageManagerData";
        private $imageBag;
        private $baseURL;
        private $uploadDirPath;
        
        private static $instance = null;
        
        const RETURN_TYPE_URL_ONLY = "urlOnly";
        const RETUEN_TYPE_FULL_DETAILS = "fullDetails";
        
        public static function initialize($baseURL, $uploadDir){
            if(self::$instance === null){
                self::$instance = new ImageManager();
                self::$instance->baseURL = $baseURL . '/imagemanager';
                self::$instance->uploadDirPath = $uploadDir . DIRECTORY_SEPARATOR . 'imagemanager';
                try{
                    if(CMSEngine::getInstance()->hasSetting(self::$instance->name))
                        self::$instance->imageBag = CMSEngine::getInstance()->getSetting(self::$instance->name);
                    else
                        self::$instance->imageBag = array();
                }catch(Exception $e){
                    throw new \Exception("Failed to initialize Image Manager");
                }
            }
        }
        
        public static function getInstance(){
            if(self::$instance === null)
                throw new \Exception("Call method initialize( ) first.");
            else
                return self::$instance;
        }
        
        private function __construct(){
            //loading image database
            if(CMSEngine::getInstance()->hasSetting($this->name)){
                $this->imageBag = CMSEngine::getInstance()->getSetting($this->name);
            }else{
                $this->imageBag = array();
                $this->saveData();
            }
        }
        
        public function getBaseURL(){
            return $this->baseURL;
        }
        
        public function getUploadDir(){
            return $this->uploadDirPath;
        }
        
        public function saveData(){
            try{
                CMSEngine::getInstance()->saveSetting($this->name, $this->imageBag);
            }catch(Exception $e){
                throw new \Exception("Failed to save image manager data.");
            }
        }
        
        public function addImage($filePath){
            if(file_exists($filePath)){
                $entryId = uniqid('CMSIM_');
                $this->imageBag[$entryId] = $filePath;
                $this->saveData();
                return $entryId;
            }else{
                throw new \Exception("Not a valid file path");
            }
        }
        
        public function saveUploadedImage(){
            try{
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = uniqid("image_") . '.' . $ext;
                $filepath = $this->getUploadDir() . DIRECTORY_SEPARATOR . $filename;
                if(!move_uploaded_file($_FILES['image']['tmp_name'], $filepath))
                    throw new Exception();
                $entryId = $this->addImage($filepath);
                return $entryId;
            }catch(Exception $e){
                throw new Exception("Failed to save uploaded image.");
            }
        } 
        
        public function getImage($entryId){
            if(array_key_exists($entryId, $this->imageBag))
                return $this->imageBag[$entryId];
            else
                throw new \Exception("No image entry found with specified Id : ".$entryId);
        }
        
        public function removeImage($entryId, $deleteFile = true){
            try{
                $imageEntry = $this->getImage($entryId);
                unset($this->imageBag[$entryId]);
                if($deleteFile and file_exists($imageEntry)) @unlink($imageEntry);
                $this->saveData();
                return true;
            }catch(Exception $e){
                return false;
            }
        }
        
        public function getImagesList(){
            return $this->imageBag;
        }
        
        public function getThumbnail($entryId, $size = 50){
            if($entryId === null) return false;
            
            try{
                $filepath = $this->getImage($entryId);
                $filename = pathinfo($filepath, PATHINFO_BASENAME);
                //checking whether thumbnail file already exists
                //If yes then returning from here
                $thumbnailFilePath = $this->uploadDirPath . DIRECTORY_SEPARATOR . "thumbnail_".$size."_".$filename;
                if(file_exists($thumbnailFilePath))
                    return ($this->baseURL . "/thumbnail_".$size."_".$filename);
                //generating thumbnail
                $image = getimagesize($filepath);
                $imageWidth = $image[0];
                $imageHeight = $image[1];
                if($imageWidth <= $size and $imageHeight <= $size){
                    copy($this->filepath, $thumbnailFilePath);
                    return ($this->baseURL . "/thumbnail_".$size."_".$filename);
                }
                $outputImageWidth = $size;
                $outputImageHeight = $size;
                $cropImageWidth = $size;
                $cropImageHeight = $size;
                $cropX = 0;
                $cropY = 0;
                if($imageWidth > $imageHeight and $imageHeight <= $size){
                    $cropX = floor(($imageWidth - $size) / 2);
                    $cropImageHeight = $imageHeight;
                    $outputImageHeight = $imageHeight;
                }elseif($imageHeight > $imageWidth and $imageWidth <= $size){
                    $cropY = floor(($imageHeight - $size) / 2);
                    $cropImageWidth = $imageWidth;
                    $outputImageWidth = $imageWidth;
                }else{
                    if($imageWidth > $imageHeight){
                        $cropImageWidth = $imageHeight;
                        $cropImageHeight = $imageHeight;
                        $cropX = floor(($imageWidth - $cropImageWidth) / 2);
                    }elseif($imageHeight > $imageWidth){
                        $cropImageHeight = $imageWidth;
                        $cropImageWidth = $imageWidth;
                        $cropY = floor(($imageHeight - $cropImageHeight) / 2);
                    }elseif($imageWidth == $imageHeight){
                        $cropImageWidth = $imageWidth;
                        $cropImageHeight = $imageHeight;
                    }
                }
                //loading image as resource
                $oPhotoRes = null;
                switch(strtolower($image['mime'])){
                    case 'image/gif' : $oPhotoRes = imagecreatefromgif($filepath); break;
                    case 'image/pjpeg' : 
                    case 'image/jpeg' : $oPhotoRes = imagecreatefromjpeg($filepath); break;
                    case 'image/x-png' :
                    case 'image/png' : $oPhotoRes = imagecreatefrompng($filepath); break;  
                }
                if(!$oPhotoRes) throw new Exception("Load image resource error");
                //creating new image resource
                $nPhotoRes = imagecreatetruecolor($outputImageWidth, $outputImageHeight);
                if(in_array(strtolower($image['mime']), array('image/x-png', 'image/png'))){
                    imagealphablending($nPhotoRes, false);
                    imagesavealpha($nPhotoRes, true);
                }
                //creating thumbnail
                if(!imagecopyresampled($nPhotoRes, $oPhotoRes, 0, 0, $cropX, $cropY, $outputImageWidth, $outputImageHeight, $cropImageWidth, $cropImageHeight))
                    throw new Exception("Resampling Error");
                //saving the thumbnail file
                switch(strtolower($image['mime'])){
                    case 'image/gif' : imagegif($nPhotoRes, $thumbnailFilePath); break;
                    case 'image/pjpeg' : 
                    case 'image/jpeg' : imagejpeg($nPhotoRes, $thumbnailFilePath, 80); break;
                    case 'image/x-png' :
                    case 'image/png' : imagepng($nPhotoRes, $thumbnailFilePath); break;  
                }
                return ($this->baseURL . "/thumbnail_".$size."_".$filename); 
            }catch(Exception $e){
                return null;
            }
        }
        
        public function getCustom($entryId, $width = 1024, $height = 'auto', $returnType = ImageManager::RETURN_TYPE_URL_ONLY){
            if($entryId === null) return false;
            
            try{
                $filepath = $this->getImage($entryId);
                $filename = pathinfo($filepath, PATHINFO_BASENAME);
                //Checking whether file is available
                //If file exists then returning from here
                $outputFileName = 'custom_'.$width."_".$height."_".$filename;
                $customFilePath = $this->uploadDirPath . DIRECTORY_SEPARATOR . $outputFileName;
                if(!file_exists($customFilePath)){
                    //generating custom image
                    $image = getimagesize($filepath);
                    $imageWidth = $image[0];
                    $imageHeight = $image[1];
                    $outputImageWidth = $width;
                    $outputImageHeight = 0;
                    $cropImageWidth = $width;
                    $cropImageHeight = 0;
                    $cropX = 0;
                    $cropY = 0;
                    if($height == 'auto'){
                        if($imageWidth >= $width){
                            $outputImageHeight = ceil($imageHeight / $imageWidth * $outputImageWidth);
                            if($outputImageHeight > $imageHeight) $outputImageHeight = $imageHeight;
                            $cropImageWidth = $outputImageWidth;
                            $cropImageHeight = $outputImageHeight;
                            $cropX = ceil(($imageWidth - $outputImageWidth) / 2);
                        }else{
                            $outputImageWidth = $imageWidth;
                            $outputImageHeight = $imageHeight;
                            $cropImageWidth = $outputImageWidth;
                            $cropImageHeight = $outputImageHeight;
                        }
                    }else{
                        if($imageWidth >= $width and $imageHeight >= $height){
                            $outputImageWidth = $width;
                            $outputImageHeight = $height;
                            $cropImageWidth = $outputImageWidth;
                            $cropImageHeight = $outputImageHeight;
                            $cropX = ceil(($imageWidth - $outputImageWidth) / 2);
                            $cropY = ceil(($imageHeight - $outputImageHeight) / 2);
                        }elseif($imageWidth < $width and $imageHeight >= $height){
                            $outputImageWidth = $imageWidth;
                            $outputImageHeight = $height;
                            $cropImageWidth = $outputImageWidth;
                            $cropImageHeight = $outputImageHeight;
                            $cropY = ceil(($imageHeight - $outputImageHeight) / 2);
                        }elseif($imageWidth >= $width and $imageHeight < $height){
                            $outputImageWidth = $width;
                            $outputImageHeight = $imageHeight;
                            $cropImageWidth = $outputImageWidth;
                            $cropImageHeight = $outputImageHeight;
                            $cropX = ceil(($imageWidth - $outputImageWidth) / 2);
                        }elseif($imageWidth < $width and $imageHeight < $height){
                            $outputImageWidth = $imageWidth;
                            $outputImageHeight = $imageHeight;
                            $cropImageWidth = $outputImageWidth;
                            $cropImageHeight = $outputImageHeight;
                        }
                    }
                    //loading image as resource
                    $oPhotoRes = null;
                    switch(strtolower($image['mime'])){
                        case 'image/gif' : $oPhotoRes = imagecreatefromgif($filepath); break;
                        case 'image/pjpeg' : 
                        case 'image/jpeg' : $oPhotoRes = imagecreatefromjpeg($filepath); break;
                        case 'image/x-png' :
                        case 'image/png' : $oPhotoRes = imagecreatefrompng($filepath); break;  
                    }
                    if(!$oPhotoRes) throw new Exception();
                    //creating new image resource
                    $nPhotoRes = imagecreatetruecolor($outputImageWidth, $outputImageHeight);
                    if(in_array(strtolower($image['mime']), array('image/x-png', 'image/png'))){
                        imagealphablending($nPhotoRes, false);
                        imagesavealpha($nPhotoRes, true);
                    }
                    //creating thumbnail
                    if(!imagecopyresampled($nPhotoRes, $oPhotoRes, 0, 0, $cropX, $cropY, $outputImageWidth, $outputImageHeight, $cropImageWidth, $cropImageHeight))
                        throw new Exception();
                    //saving the thumbnail file
                    switch(strtolower($image['mime'])){
                        case 'image/gif' : imagegif($nPhotoRes, $customFilePath); break;
                        case 'image/pjpeg' : 
                        case 'image/jpeg' : imagejpeg($nPhotoRes, $customFilePath, 80); break;
                        case 'image/x-png' :
                        case 'image/png' : imagepng($nPhotoRes, $customFilePath); break;  
                    }
                }
                switch($returnType){
                    case self::RETURN_TYPE_URL_ONLY: return ($this->baseURL . '/' .$outputFileName);
                    case self::RETUEN_TYPE_FULL_DETAILS: {
                        $oImage = getimagesize($this->uploadDirPath . DIRECTORY_SEPARATOR . $outputFileName);
                        return (object)array(
                            'url' => $this->baseURL . '/' . $outputFileName,
                            'height' => $oImage[0],
                            'width' => $oImage[1],
                            'mime' => strtolower($oImage['mime'])
                        );
                    }
                }
            }catch(Exception $e){
                return null;
            }
        }
        
        public function getOriginal($entryId, $returnType = ImageManager::RETURN_TYPE_URL_ONLY){
            if($entryId === null) return false;
            
            try{
                $filepath = $this->getImage($entryId);
                $filename = pathinfo($filepath, PATHINFO_BASENAME);
                switch($returnType){
                    case self::RETURN_TYPE_URL_ONLY:
                        return ($this->baseURL . '/' . $filename);
                    case self::RETUEN_TYPE_FULL_DETAILS: {
                        $oImage = getimagesize($this->uploadDirPath . DIRECTORY_SEPARATOR . $filepath);
                        return (object)array(
                            'url' => $this->baseURL . '/' .$filename,
                            'height' => $oImage[0],
                            'width' => $oImage[1],
                            'mime' => strtolower($oImage['mime'])   
                        );
                    }
                }
            }catch(Exception $e){
                return null;
            }
        }
        
        public function getEditorDisplay($entryId){
            $filepath = $this->getImage($entryId);
            
            try{
                $filename = pathinfo($filepath, PATHINFO_BASENAME);
                $outputFileName = 'display_'.$filename;
                $outputFilePath = $this->uploadDirPath . DIRECTORY_SEPARATOR . $outputFileName;
                if(!file_exists($outputFilePath)){
                    $file = getimagesize($filepath);
                    $fileWidth = $file[0];
                    $fileHeight = $file[1];
                    $outputWidth = $fileWidth;
                    $outputHeight = $fileHeight;
                    if($fileHeight > 150){
                        try{
                            //resizing the file 
                            $outputHeight = 150;
                            $outputWidth = floor($fileWidth / $fileHeight * $outputHeight);
                            $oPhotoRes = null;
                            switch(strtolower($file['mime'])){
                                case 'image/gif' : $oPhotoRes = imagecreatefromgif($filepath); break;
                                case 'image/pjpeg' : 
                                case 'image/jpeg' : $oPhotoRes = imagecreatefromjpeg($filepath); break;
                                case 'image/x-png' :
                                case 'image/png' : $oPhotoRes = imagecreatefrompng($filepath); break;  
                            }
                            if(!$oPhotoRes) throw new Exception();
                            //creating new image resource
                            $nPhotoRes = imagecreatetruecolor($outputWidth, $outputHeight);
                            if(in_array(strtolower($file['mime']), array('image/x-png', 'image/png'))){
                                imagealphablending($nPhotoRes, false);
                                imagesavealpha($nPhotoRes, true);
                            }
                            if(!imagecopyresampled($nPhotoRes, $oPhotoRes, 0, 0, 0, 0, $outputWidth, $outputHeight, $fileWidth, $fileHeight))
                                throw new Exception();
                            switch(strtolower($file['mime'])){
                                case 'image/gif' : imagegif($nPhotoRes, $outputFilePath); break;
                                case 'image/pjpeg' : 
                                case 'image/jpeg' : imagejpeg($nPhotoRes, $outputFilePath, 80); break;
                                case 'image/x-png' :
                                case 'image/png' : imagepng($nPhotoRes, $outputFilePath); break;  
                            }
                        }catch(Exception $e){
                            throw new Exception("Failed to get display image.");
                        }
                    }else if($fileHeight <= 150){
                       copy($filepath, $outputFilePath);
                    }
                } 
                return ($this->baseURL . '/' . $outputFileName );
            }catch(Exception $e){
                return null;
            }
        }
    }