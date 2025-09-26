<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\PageAbstract as CMSPage;
    use \MediaTown\Frameworks\FrontendEditor\EditableAbstract as CMSEditable;
    use \MediaTown\Frameworks\FrontendEditor\ControlAbstract as CMSControl;
    use \MediaTown\Frameworks\FrontendEditor\Helpers\Request as Request;
    use Exception;    
    
    final class AnonPage extends \MediaTown\Frameworks\FrontendEditor\PageAbstract{
        
        /**
         * AnonPage::__construct()
         * 
         * @param string $id
         * @param string $name
         * @return void
         */
        public function __construct($id, $name){
            parent::__construct($id, $name);
        }
        
        /**
         * AnonPage::initialize()
         * 
         * @param string $id
         * @param string $name
         * @return void
         */
        public static function initialize($id, $name){
            if(!CMSEngine::getInstance()->hasPage($id)){
                $page = new AnonPage($id, $name);
                CMSEngine::getInstance()->registerPage($page);
            }
        }
        
        /**
         * AnonPage::get()
         * 
         * @param string $id
         * @return PageAbstract
         */
        public static function get($id){
            return CMSEngine::getInstance()->getPage($id);
        } 
        
    }