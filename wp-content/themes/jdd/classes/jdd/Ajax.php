<?php

    namespace jdd;
    
    use stdClass;
    use Exception;
    
    final class Ajax extends \MediaTown\Helpers\AjaxHandler{
        
        public static function initialize(){
            new Ajax();
        }
        
        public function __construct(){
            parent::__construct($this);
        }
        
        /** Do not edit anything above this line **/
        
        public function contactHandler(){
            $response = new stdClass;
            $response->error = false;
            $response->success = false;
            
            try{
                $firstName = filter_var(trim($_REQUEST['first_name']), FILTER_SANITIZE_STRING);
                $phoneNumber = filter_var(trim($_REQUEST['phone_number']), FILTER_SANITIZE_STRING);
                $emailAddress = trim($_REQUEST['email_address']);
                $message = filter_var(trim($_REQUEST['message']), FILTER_SANITIZE_STRING);
                $sendEmail = $_REQUEST['send_email'];
                
                if(empty($firstName) || empty($emailAddress) || empty($message))
                    throw new Exception('Fields marked * are mandatory.');
                if(!filter_var($emailAddress, FILTER_VALIDATE_EMAIL))
                    throw new Exception('Invalid email address');
                
                $message = \Swift_Message::newInstance()
                    ->setSubject("JD Development: New contact form submitted")
                    ->setTo(array('devteam@mediatownmarketing.com'))
                    ->setBody(
                        '<html><head><title>Contact</title><head><body>' .
                        '<p>A new contact form has been submitted. Please find details below:</p>' .
                        '<ul><li><strong>First Name:</strong> '.$firstName.'</li>' .
                        '<li><strong>Phone Number:</strong> '.$phoneNumber.'</li>' .
                        '<li><strong>Email Address:</strong> '.$emailAddress.'</li>' .
                        '<li><strong>Message:</strong> '.$message.'</li>' .
                        '<li><strong>Send me link?</strong> '.$sendEmail.'</li></ul>' .
                        '</body></html>',
                        'text/html',
                        'utf-8'
                    );
                \MediaTown\Helpers\Mailer::getInstance()->send($message);
                $response->success = true;
            }catch(Exception $e){
                $response->error = true;
                $response->errorMessage = $e->getMessage();
            }
            
            $this->getResponse()->sendJSON($response);
        }
        
        public function subscribeHandler(){
            $response = new stdClass;
            $response->error = false;
            $response->success = false;
            
            try{
                $firstName = filter_var(trim($_REQUEST['first_name']), FILTER_SANITIZE_STRING);
                $emailAddress = filter_var(trim($_REQUEST['email_address']), FILTER_SANITIZE_STRING);
                
                if(empty($firstName) || empty($emailAddress))
                    throw new Exception("All fields are mandatory.");
                if(!filter_var($emailAddress, FILTER_VALIDATE_EMAIL))
                    throw new Exception("Invalid email address.");
                
                $message = \Swift_Message::newInstance()
                    ->setSubject("JD-Development: New subscriber registered")
                    ->setTo(array('paul.c@mediatownmarketing.com' => 'Paul Chesher'))
                    ->setBody(
                        '<html><head><title>New subscriber</title></head><body>'.
                        '<p>A new subscriber registered. Please find the details below:</p>' .
                        '<ul><li><strong>First Name:</strong> '.$firstName.'</li>' .
                        '<li><strong>Email Address:</strong> '.$emailAddress.'</li></ul>' .
                        '</body></html>',
                        'text/html',
                        'utf-8'
                    );
                \MediaTown\Helpers\Mailer::getInstance()->send($message);
                $response->success = true;
            }catch(Exception $e){
                $response->error = true;
                $response->errorMessage = $e->getMessage();
            }
            
            $this->getResponse()->sendJSON($response);
        }
        
        public function investorPackageHandler(){
            $response = new stdClass;
            $response->error = false;
            $response->success = false;
            $projectName = array();
            try{
                $firstName = filter_var(trim($_REQUEST['first_name']), FILTER_SANITIZE_STRING);
                $lastName = filter_var(trim($_REQUEST['last_name']), FILTER_SANITIZE_STRING);
                $emailAddress = trim($_REQUEST['email']);
                $phoneNumber = filter_var(trim($_REQUEST['phone_number']), FILTER_SANITIZE_STRING);
                $companyName = filter_var(trim($_REQUEST['company_name']), FILTER_SANITIZE_STRING);
                $projectName[] = $_REQUEST['project_name'];
                $comments = filter_var(trim($_REQUEST['comments']), FILTER_SANITIZE_STRING);
                //var_dump($_REQUEST);
                
                if(empty($firstName) || empty($emailAddress) || empty($phoneNumber) || empty($comments))
                    throw new Exception('Fields marked * are mandatory.');
                if(!filter_var($emailAddress, FILTER_VALIDATE_EMAIL))
                    throw new Exception('Invalid email address');
                
                $submittedFormId = wp_insert_post(array(
                    'post_type' => 'submittedform',
                    'post_status' => 'publish',
                    'post_title' => $firstName  
                ));
                if($submittedFormId instanceof WP_Error) throw new Exception('Failed to save your details. Re-try again.');
                //Saving custom fields
                update_post_meta($submittedFormId, 'last_name', $lastName);
                update_post_meta($submittedFormId, 'email_address', $emailAddress);
                update_post_meta($submittedFormId, 'phone_number', $phoneNumber);
                update_post_meta($submittedFormId, 'company_name', $companyName);
                update_post_meta($submittedFormId, 'project_name', $projectName);
                update_post_meta($submittedFormId, 'comments', $comments);
                
                $response->success = true;
            }catch(Exception $e){
                $response->error = true;
                $response->errorMessage = $e->getMessage();
            }
            
            $this->getResponse()->sendJSON($response);
        }
        
    }