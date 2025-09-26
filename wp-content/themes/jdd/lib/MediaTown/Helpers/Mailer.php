<?php

    namespace MediaTown\Helpers;
	
	use Exception;
	
	class Mailer{
		
		private $server;
		private $username;
		private $password;
		private $port;
		private $useSSL = false;
		private $encryption;
		private $sender;
		
		private static $instance;
		
		/**
		 * Mailer::initialize()
		 * 
		 * @param array $settings
		 * @return void
		 */
		public static function initialize($settings = array()){
			if(self::$instance === null){
				self::$instance = new Mailer($settings);
			}
		}
		
		/**
		 * Mailer::getInstance()
		 * 
		 * @return Mailer
		 */
		public static function getInstance(){
			return self::$instance;
		}
		
		private function __construct($settings = array()){
			$this->server = (isset($settings['server']) ? $settings['server'] : null);
			$this->username = (isset($settings['username']) ? $settings['username'] : null);
			$this->password = (isset($settings['password']) ? $settings['password'] : null);
			$this->port = (isset($settings['port']) ? $settings['port'] : null);
			$this->useSSL = (isset($settings['ssl']) ? $settings['ssl'] : false);
			$this->encryption = (isset($settings['encryption']) ? $settings['encryption'] : 'ssl');
			$this->sender = (isset($settings['sender']) ? $settings['sender'] : 'success@listpopular.com');
		}
		
		/**
		 * Mailer::send()
		 * 
		 * @param Swift_Message $message
         * @throws Exception
		 * @return true
		 */
		public function send(\Swift_Message $message){
			if(!($message instanceof \Swift_Message))
				throw new Exception("\$message must be instance of Swift_Message class");
			try{
				$message->setFrom($this->sender);
				$transport = \Swift_SmtpTransport::newInstance($this->server, (int)$this->port)
					->setUsername($this->username)
					->setPassword($this->password);
				if($this->useSSL) 
					$transport->setEncryption($this->encryption);
				$mailer = \Swift_Mailer::newInstance($transport);
				if($mailer->send($message)) 
					return true;
				else 
					throw new Exception();
				
			}catch(Exception $e){
				throw new Exception("Failed to send mail. ".$e->getMessage());
			}
		}
		
	}