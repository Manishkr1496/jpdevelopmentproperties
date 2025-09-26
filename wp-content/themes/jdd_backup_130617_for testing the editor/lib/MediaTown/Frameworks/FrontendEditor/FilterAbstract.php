<?php 
    
    namespace MediaTown\Frameworks\FrontendEditor;
    use Exception;
    
    abstract class FilterAbstract{
        
        public abstract function filter($input);
        public static function filterHelp(){
            echo "Filter Help not available";   
        }
        
    }