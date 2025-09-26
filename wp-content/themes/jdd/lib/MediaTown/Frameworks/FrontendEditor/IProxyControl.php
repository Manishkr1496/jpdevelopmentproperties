<?php

    namespace MediaTown\Frameworks\FrontendEditor;
    
    interface IProxyControl{
        
        public function proxyGetControl($dataId = null);
        public function proxySave($dataId = null);
        public function proxyEdit($dataId);
        public function proxyDelete($dataId);
        
    }