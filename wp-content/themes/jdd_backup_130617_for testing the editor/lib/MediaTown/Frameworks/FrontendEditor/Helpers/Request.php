<?php
    
    namespace MediaTown\Frameworks\FrontendEditor\Helpers;

    class Request{
        
        public static $instance = null;
        
        /**
         * Request::getInstance()
         * 
         * @return Request
         */
        public static function getInstance(){
            if(self::$instance === null) self::$instance = new Request();
            return self::$instance;
        }
        
        private $repo = array();
        private $_doNotReturn = false;
        
        public function __construct(){}
        
        /**
         * Request::has()
         * 
         * @param string $name
         * @return bool
         */
        public function has($name){
            return (isset($_REQUEST[$name]) || isset($this->repo[$name]));
        }
        
        public function __get($varname){
            if($this->_doNotReturn) return null;
            if(isset($this->repo[$varname])) return $this->repo[$varname];
            if(isset($_REQUEST[$varname])) return $_REQUEST[$varname];
            return null;
        }
        
        public function __set($name, $value){
            $this->repo[$name] = $value;
        }
        
        public function __isset($name){
            return $this->has($name);
        }
        
        public function __unset($name){
            if(isset($this->repo[$name])){ 
                unset($this->repo[$name]);
                return;
            }
            if(isset($_REQUEST[$name])){
                unset($_REQUEST[$name]);
                return;
            }
        }
        
        /**
         * Request::isEmpty()
         * 
         * @param string $varname
         * @param bool $trimText
         * @return bool
         */
        public function isEmpty($varname, $trimText = true){
            if($this->has($varname)){
                $data = $this->$varname;
                if($trimText) $data = trim($data);
                return empty($data);
            }else{
                return true;
            }
        }
        
        /**
         * Request::isGET()
         * 
         * @return bool
         */
        public function isGET(){
            return ((strcasecmp(strtolower($_SERVER['REQUEST_METHOD']), 'get') == 0) ? true : false);
        }
        
        /**
         * Request::isPOST()
         * 
         * @return bool
         */
        public function isPOST(){
            return ((strcasecmp(strtolower($_SERVER['REQUEST_METHOD']), 'post') == 0) ? true : false);
        }
        
        public function doNotReurn(){
            $this->_doNotReturn = true;
        }
        
        /**
         * Request::get()
         * 
         * @param string $varname
         * @return mixed
         */
        public function get($varname){
            if($this->_doNotReturn) return null;
            if(isset($this->repo[$varname])) return $this->repo[$varname];
            if(isset($_REQUEST[$varname])) return $_REQUEST[$varname];
            return null;
        }
    }