<?php

    namespace MediaTown\Frameworks\FrontendEditor\Helpers;
    
    use Exception;
    use stdClass;

    class Response{
        
        public static $instance = null;
        
        /**
         * Response::getInstance()
         * 
         * @return Response
         */
        public static function getInstance(){
            if(self::$instance === null) self::$instance = new Response();
            return self::$instance;
        }
        
        private $repo = array();
        private $layout = null;
        private $scriptOutput = null;
        private $basePath = '';
        
        public function __construct(){}
        
        /**
         * Response::setBasePath()
         * 
         * @param string $path
         * @return Response
         */
        public function setBasePath($path){
            $this->basePath = $path;
            return $this;
        }
        
        /**
         * Response::redirect()
         * 
         * @param string $url
         * @param integer $code
         * @return void
         */
        public function redirect($url, $code = 302){
            header($url, true, $code);
            exit(0);
        }
        
        /**
         * Response::sendJSON()
         * 
         * @param mixed $jsonObject
         * @return void
         */
        public function sendJSON($jsonObject = null){
            if($jsonObject == null){
                echo '{}';
            }else{
                echo json_encode($jsonObject);
            }
            exit(0);
        }
        
        /**
         * Response::getRequest()
         * 
         * @return Request
         */
        public function getRequest(){
            return Request::getInstance();
        }
        
        public function __get($name){
            if(isset($this->repo[$name])) return $this->repo[$name];
        }
        
        public function __set($name, $value){
            $this->repo[$name] = $value;
        }
        
        /**
         * Response::assign()
         * 
         * @param object|array $var
         * @throws Exception
         * @return Response
         */
        public function assign($var){
            if(is_object($var)){
                $this->repo = array_merge($this->repo, (array)$var);
            }else if(is_array($var)){
                $this->repo = array_merge($this->repo, $var);
            }else{
                throw new Exception("Only object and array can be assigned.");
            }
            return $this;
        }
        
        /**
         * Response::setLayout()
         * 
         * @param string $scriptPath
         * @return Response
         */
        public function setLayout($scriptPath){
            if(file_exists($scriptPath)) throw new Exception('Specified layout file is not found.');
            $this->layout = $scriptPath;
            return $this;
        }
        
        /**
         * Response::getContent()
         * Use in layout file to get view content
         * 
         * @return string
         */
        public function getContent(){
            return $this->scriptOutput;
        }
        
        /**
         * Response::renderScript()
         * 
         * @param string $scriptPath
         * @param bool $useLayout
         * @param bool $returnOutput
         * @param bool $exitScript
         * @return string|void
         */
        public function renderScript($scriptPath, $useLayout = false, $returnOutput = false, $exitScript = false){
            $scriptPath = (empty($this->basePath) ?  $scriptPath : $this->basePath . DIRECTORY_SEPARATOR . $scriptPath);
            if(!file_exists($scriptPath)) throw new Exception('Specified script file is not found. Path: '.$scriptPath);
            ob_start();
            include $scriptPath;
            $output = ob_get_clean();
            if($useLayout){
                if($this->layout === null) throw new Exception('No layout file is specified.');
                $this->scriptOutput = $output;
                ob_start();
                include $this->layout;
                $output = ob_get_clean();
                echo $output;
                if($exitScript) exit(0);   
            }else{
                if($returnOutput) 
                    return $output;
                else{
                    echo $output;
                    if($exitScript) exit(0);
                }
            }
        }
        
        /**
         * Response::renderScriptSnippet()
         * 
         * @param string $scriptPath
         * @return string
         */
        public function renderScriptSnippet($scriptPath){
            if(!file_exists($scriptPath)) throw new Exception('Specified script file is not found.');
            ob_start();
            include $scriptPath;
            $output = ob_get_clean();
            return $output;
        }
    }