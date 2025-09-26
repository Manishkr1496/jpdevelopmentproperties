<?php

    namespace MediaTown\Helpers;
    
    final class WPAdminMessages{
        
        public static function initialize(){
            if(!session_id()) session_start();
            if(!isset($_SESSION['wpadmin-messages']))
                $_SESSION['wpadmin-messages'] = array();
            add_action('admin_notices', array('\MediaTown\Helpers\WPAdminMessages', 'display'));
        }
        
        public static function addNotice($message){
            $messages = (is_array($_SESSION['wpadmin-messages']) ? $_SESSION['wpadmin-messages'] : array());
            $messages[] = (object)array(
                'type' => 'notice',
                'message' => $message
            );
            $_SESSION['wpadmin-messages'] = $messages;
        } 
        
        public static function addError($message){
            $messages = (is_array($_SESSION['wpadmin-messages']) ? $_SESSION['wpadmin-messages'] : array());
            $messages[] = (object)array(
                'type' => 'error',
                'message' => $message
            );
            $_SESSION['wpadmin-messages'] = $messages;
        }
        
        public static function addSuccess($message){
            $messages = (is_array($_SESSION['wpadmin-messages']) ? $_SESSION['wpadmin-messages'] : array());
            $messages[] = (object)array(
                'type' => 'success',
                'message' => $message
            );
            $_SESSION['wpadmin-messages'] = $messages;
        } 
        
        public static function display(){
            $messages = (is_array($_SESSION['wpadmin-messages']) ? $_SESSION['wpadmin-messages'] : array());
            foreach($messages as $entry){
                echo '<div class="notice '.(($entry->type == 'error') ? 'error' : ($entry->type == 'notice' ? 'update-nag' : 'updated')).' is-dismissible"></p>'.htmlentities2($entry->message).
                '</p><button class="notice-dismiss" type="button"><span class="screen-reader-text">Dismiss this message.</span></button></div>';
            }
            $_SESSION['wpadmin-messages'] = array();
        }
        
    } 