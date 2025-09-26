<?php

    namespace MediaTown\Frameworks\FrontendEditor\Editables;
    
    final class PagePreview extends \MediaTown\Frameworks\FrontendEditor\EditableAbstract{
        
        private static $instance = null;
        
        public function __construct(\MediaTown\Frameworks\FrontendEditor\PageAbstract $page){
            parent::__construct("PagePreview");
        }
        
        public static function getInstance(\MediaTown\Frameworks\FrontendEditor\PageAbstract $page){
            if($page->hasEditable("PagePreview")){
                self::$instance = $page->getEditableByName("PagePreview");
            }else{
                self::$instance = new PagePreview($page);
                $page->addEditable(self::$instance);
                $page->save();
            }
            return self::$instance;
        }
        
        public function renderSilent($renderCallback = null){
            if(\MediaTown\Frameworks\FrontendEditor\Engine::getInstance()->isEditorEnabled())
                require 'views/PagePreview.phtml';
        }
        
    }