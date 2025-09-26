<?php

    namespace MediaTown\Helpers;
    
    use Exception;
    use stdClass;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Response as Reqponse;
    
    class FormProcessor{
        
        public static $instance;
        public $hasError;
        public $hasSuccess;
        public $errorMessage;   
        public $successMessage;             
		
		public function __construct($instance){
			self::$instance = $instance;
            $this->hasError = false;
            $this->hasSuccess = false;
            $this->processForm();
		}
        
        /**
         * FormProcessor::getInstance()
         * 
         * @return FormProcessor
         */
        public static function getInstance(){
            return self::$instance;
        }
		
		/**
		 * FormProcessor::getRequest()
		 * 
		 * @return Request
		 */
		public function getRequest(){
			return Request::getInstance();
		}
		
		/**
		 * FormProcessor::getResponse()
		 * 
		 * @return Response
		 */
		protected function getResponse(){
			return Response::getInstance();
		}
        
		private function processForm(){
			if($this->getRequest()->has('action') and $this->getRequest()->action == 'processform'){
                try{
                    if($this->getRequest()->has('xaction')){
                        self::$instance->{$this->getRequest()->xaction.'Processor'}();
                    }
                }catch(Exception $e){
                    $this->hasError = true;
                    $this->errorMessage = $e->getMessage();
                }
			}
		}
        
    }