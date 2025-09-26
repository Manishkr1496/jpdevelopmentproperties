<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
	use MediaTown\Frameworks\FrontendEditor\EditableAbstract;														 
    use \MediaTown\Frameworks\FrontendEditor\Engine as CMSEngine;
    use \MediaTown\Frameworks\FrontendEditor\EditableAbstract as CMSEditable;
    use Exception;
    
    abstract class PageAbstract{
        
        protected $id;
        protected $name;
        protected $editables;
        protected $varbag;
        protected static $instance;
        
        public function __construct($id, $name){
            $this->id = $id;
            $this->name = $name;
            $this->editables = array();
            $this->varbag = array();
            $this->assets = array();
        }

	    /**
	     * PageAbstract::getInstance()
	     * @return PageAbstract
	     * @throws Exception
	     */
        public static function getInstance(){
            if(self::$instance == null)
                throw new Exception("Page instance not initialized");
            else
                return self::$instance;
        }
        
        /**
         * PageAbstract::setInstance()
         * 
         * @param PageAbstract $instance
         * @return void
         */
        public static function setInstance($instance){
            self::$instance = $instance;
        }
        
        public function __set($name, $value){
            $this->varbag[$name] = $value;
        }
        
        public function __get($name){
            if(array_key_exists($name, $this->varbag))
                return $this->varbag[$name];
            else
                return null;
        }

        public function __isset( $name ) {
	        return array_key_exists($name, $this->varbag);
        }

        public function __unset( $name ) {
	        if(array_key_exists($name, $this->varbag))
	        	unset($this->varbag[$name]);
        }

        /**
         * PageAbstract::getId()
         * 
         * @return string
         */
        public function getId(){ return $this->id; }
        
        /**
         * PageAbstract::getName()
         * 
         * @return string
         */
        public function getName() { return $this->name; }
        
        /**
         * PageAbstract::setId()
         * 
         * @param string $id
         * @return PageAbstract
         */
        public function setId($id) { $this->id = $id; return $this; }
        
        /**
         * PageAbstract::setName()
         * 
         * @param string $name
         * @return PageAbstract
         */
        public function setName($name) { $this->name = $name; return $this; } 
        
        /**
         * PageAbstract::getEditables()
         * 
         * @return EditableAbstract[]
         */
        public function getEditables() { return $this->editables; }
        
        /**
         * PageAbstract::getEditableById()
         * 
         * @param string $id
         * @throws Exception
         * @return EditableAbstract
         */
        public function getEditableById($id){
            foreach($this->editables as $editable){
                if($editable->getId() == $id)
                    return $editable;
            }
            throw new Exception("No editable found matching specified \$id");
        }
        
        /**
         * PageAbstract::getEditableByName()
         * 
         * @param string $name
         * @throws Exception
         * @return EditableAbstract
         */
        public function getEditableByName($name){
            foreach($this->editables as $editable){
                if(strcasecmp($editable->getName(), $name) == 0)
                    return $editable;
            }
            throw new Exception("No editable found matching specified \$name");
        }
        
        /**
         * PageAbstract::hasEditable()
         * 
         * @param string $name
         * @return bool
         */
        public function hasEditable($name){
            foreach($this->editables as $editable){
                if(strcasecmp($editable->getName(), $name) == 0)
                    return true;
            }
            return false;
        }
        
        public function hasEditableById($editableId){
            foreach($this->editables as $editable){
                if(strcasecmp($editable->getId(), $editableId) == 0)
                    return true;
            }
            return false;
        }  
        
        /**
         * PageAbstract::addEditable()
         * 
         * @param EditableAbstract $editable
         * @param Bool $create_duplicate
         * @throws Exception
         * @return EditableAbstract
         */
        public function addEditable(EditableAbstract $editable, $create_duplicate = false){
			try{
				//checking whether editable already exists
				//if exists then return from here
				return $this->getEditableById($editable->getId());
			}catch(Exception $e){
				$editable->setPage($this);
				$this->editables[] = $editable;
				if(!$create_duplicate) $editable->init();
				return $editable;   
			}
        }
        
        /**
         * PageAbstract::removeEditable()
         * 
         * @param mixed $name
         * @param bool $removeDuplicateOnly
         * @return void
         */
        public function removeEditable($name, $removeDuplicateOnly = false){
            if($removeDuplicateOnly){
                $counter = 0;
                foreach($this->editables as $index => $editable){
                    if($editable->getName() == $name){
                        if($counter == 0){
                            $counter++;
                            continue;
                        }
                        unset($this->editables[$index]);
                        $counter++;
                    }
                }   
            }else{
                foreach($this->editables as $index => $editable){
                    if($editable->getName() == $name){
                        unset($this->editables[$index]);
                    }
                }
            }
        }
        
        /**
         * PageAbstract::removeEditableById()
         * 
         * @param string $id
         * @return void
         */
        public function removeEditableById($id){
            foreach($this->editables as $index => $editable){
                if($editable->getId() == $id){
                    unset($this->editables[$index]);
                }
            }
        }
        
        /**
         * PageAbstract::save()
         * 
         * @throws Exception
         * @return bool
         */
        public function save(){
            try{
                CMSEngine::getInstance()->saveSetting("CMSPage_".$this->getId(), $this);
                return true;
            }catch(Exception $e){
                throw new Exception("Failed to save the page data.");
            }         
        }
        
        /**
         * PageAbstract::printEditablesStats()
         * 
         * @return void
         */
        public function printEditablesStats(){
            $editables = array();
            foreach($this->editables as $index => $editable){
                if(key_exists($editable->getName(), $editables))
                    $editables[$editable->getName()]++;
                else
                    $editables[$editable->getName()] = 1;
            }
            echo '<br /><pre>';
            foreach($editables as $index => $count){
                echo 'Editable [ count: '.$count.' ] : '.$index.' ( '.get_class($this->getEditableByName($index)).' )'."\n";
            }
            echo '</pre><br />';
        }
        
    }