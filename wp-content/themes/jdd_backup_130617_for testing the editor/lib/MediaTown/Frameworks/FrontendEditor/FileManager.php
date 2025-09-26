<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\PageAbstract as CMSPage;
    use \MediaTown\Frameworks\FrontendEditor\EditableAbstract as CMSEditable;
    use \MediaTown\Frameworks\FrontendEditor\FilterAbstract as CMSFilter;
    use Exception;
    
    class FileManager{
        
        private $name = "CMSFileManagerData";
        private $fileBag;
        private $baseURL;
        private $uploadDirPath;
        
        private static $instance = null;
        
        public static function initialize($baseURL, $uploadDir){
            if(self::$instance === null){
                self::$instance = new FileManager();
                self::$instance->baseURL = $baseURL . '/filemanager';
                self::$instance->uploadDirPath = $uploadDir . DIRECTORY_SEPARATOR . 'filemanager';
                try{
                    if(CMSEngine::getInstance()->hasSetting(self::$instance->name))
                        self::$instance->fileBag = CMSEngine::getInstance()->getSetting(self::$instance->name);
                    else
                        self::$instance->fileBag = array();
                }catch(Exception $e){
                    throw new \Exception("Failed to initialize File Manager");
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
                $this->fileBag = CMSEngine::getInstance()->getSetting($this->name);
            }else{
                $this->fileBag = array();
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
                CMSEngine::getInstance()->saveSetting($this->name, $this->fileBag);
            }catch(Exception $e){
                throw new \Exception("Failed to save file manager data.");
            }
        }
        
        public function addFile($filePath, $fileName){
            if(file_exists($filePath)){
                $entryId = uniqid('CMSFM_');
                $this->fileBag[$entryId] = (object)array('path' => $filePath, 'name' => $fileName);
                $this->saveData();
                return $entryId;
            }else{
                throw new \Exception("Not a valid file path");
            }
        }
        
        public function saveUploadedFile(){
            try{
                $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                $filename = uniqid("file_") . '.' . $ext;
                $filepath = $this->getUploadDir() . DIRECTORY_SEPARATOR . $filename;
                if(!move_uploaded_file($_FILES['file']['tmp_name'], $filepath))
                    throw new Exception();
                $this->entryId = $this->addFile($filepath, $_FILES['file']['name']);
                return $this->entryId;
            }catch(Exception $e){
                throw new Exception("Failed to save uploaded file.");
            }
        }
        
        public function getFile($entryId){
            if(array_key_exists($entryId, $this->fileBag))
                return $this->fileBag[$entryId];
            else
                throw new \Exception("No file entry found with specified Id : ".$entryId);
        }
        
        public function getFilesList(){
            return $this->fileBag;
        }
        
        public function getFileURL($entryId){
            try{
                $filePath = $this->getFile($entryId)->path;
                $fileName = pathinfo($filePath, PATHINFO_BASENAME);
                return $this->baseURL . '/' . $fileName;
            }catch(Exception $e){
                return null;
            }
        }
        
        public function getFileThumbnail($entryId){
            try{
                $file = $this->getFile($entryId);
                $ext = strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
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
                }
                return $thumbnail;
            }catch(Exception $e){
                return null;
            }
        }
        
    }