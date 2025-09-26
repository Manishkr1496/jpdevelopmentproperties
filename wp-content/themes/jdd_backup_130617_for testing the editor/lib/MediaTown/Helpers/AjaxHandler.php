<?php

	namespace MediaTown\Helpers;
	
	use Exception;
	use \MediaTown\Frameworks\FrontendEditor\Helpers\Request;
	use \MediaTown\Frameworks\FrontendEditor\Helpers\Response;
	
	abstract class AjaxHandler{
		
		protected $instance;
		
		public function __construct($instance){
			$this->instance = $instance;
			$this->registerWPHook();
		}
		
		/**
		 * AjaxHandler::getRequest()
		 * 
		 * @return Request
		 */
		protected function getRequest(){
			return Request::getInstance();
		}
		
		/**
		 * AjaxHandler::getResponse()
		 * 
		 * @return Response
		 */
		protected function getResponse(){
			return Response::getInstance();
		}
		
		protected function registerWPHook(){
			add_action('wp_ajax_ajaxhandler', array($this, 'handleRequest'));
			add_action('wp_ajax_nopriv_ajaxhandler', array($this, 'handleRequest'));	
		}
		
		public function handleRequest(){
			if(!$this->getRequest()->has('xaction'))
				throw new Exception("Invalid ajax call");
			$this->instance->{$this->getRequest()->xaction.'Handler'}();
            die();
		}
		
	} 