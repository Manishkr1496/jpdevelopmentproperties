<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\PageAbstract as CMSPage;
    use \MediaTown\Frameworks\FrontendEditor\EditableAbstract as CMSEditable;
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;    
    
    final class AnonEditable extends CMSEditable{
        
        /**
         * AnonEditable::initialize()
         * 
         * @param string $name
         * @param PageAbstract $page
         * @param callback $initCallback
         * @return AnonEditable
         */
        public static function initialize($name, $page, $initCallback){
            $instance = null;
            //trying loading instance
            if($page->hasEditable($name)){
                $instance = $page->getEditableByName($name);
            }else{
                $instance = new AnonEditable($name);
                $page->addEditable($instance);
                call_user_func($initCallback, $instance);
                $page->save();
            }
            return $instance;
        }
        
    }