<link href="<?php echo $this->assetsBaseURL ?>/font-awesome/css/font-awesome.min.css" rel="stylesheet" />
<link href="<?php echo $this->assetsBaseURL ?>/animate.css/animate.min.css" rel="stylesheet" />
<link rel="stylesheet" href="<?php echo $this->assetsBaseURL ?>/bootstrap-datepicker/dist/css/bootstrap-datepicker3.min.css" />
<link rel="stylesheet" href="<?php echo $this->assetsBaseURL ?>/colpick/css/colpick.css" />
<style type="text/css">
    #modal-cms-editor .modal-dialog { width: 750px; }
    #cmsengine-image-selector .modal-dialog, #cmsengine-file-selector .modal-dialog { width: 750px; }
    *[data-cms-editable]{ outline: dotted 1px #ccc; position: relative; }
    *[data-cms-editable]:hover{ outline: solid 1px red; }
    .btn-cms-edit.top-left{ position: absolute; top: 5px; left: 5px; z-index: 1010; }
    .btn-cms-edit.top-right{ position: absolute; top: 5px; right: 5px; z-index: 1010; }
    .btn-cms-edit.bottom-left{ position: absolute; bottom: 5px; left: 5px; z-index: 1010; }
    .btn-cms-edit.bottom-right{ position: absolute; bottom: 5px; right: 5px; z-index: 1010; }
    .btn-cms-save{ position: absolute; bottom: 5px; right: 5px; z-index: 1010; }
.btn-cms-reset{ position: absolute; top: -25px; left: 0px; z-index: 1010; visibility: hidden; transition: linear all 200ms; }
    .btn-cms-reset > span {font-size: 11px !important;}
    .btn-cms-reset:hover{ transform: scale(1.1); }
    .data-inline-editor-wrapper{ border: dotted 1px #7E5DAA}
    .data-inline-editor-wrapper:hover .btn-cms-reset{ visibility: visible; }
    .editing{ outline: solid 1px greenyellow; }
    .box-image-uploader img{ margin-bottom: 15px; position: relative; }
    .box-file-uploader{ margin-bottom: 15px; position: relative; }
    .wrapper-file-uploader{ padding: 15px 5px; }
    .btn-remove-image.cmsengine, .btn-remove-file.cmsengine{ position: absolute; top: 3px; left: 5px; visibility: hidden;}
    .box-image-uploader:hover .btn-remove-image.cmsengine{ visibility: visible; }
    .box-file-uploader:hover .btn-remove-file.cmsengine{ visibility: visible; }
    .cmsengine-image-selector-image{ margin-bottom: 15px;}
    .cmsengine-image-selector-image:hover{ cursor: pointer; box-shadow: 0 0 2px #000;}
    #cmsengine-image-selector, #cmsengine-file-selector { position: fixed; width: 100%; margin: auto; height: 100%; z-index: 1500; top: 0; left: -6px; background-color: rgba(0, 0, 0, 0.8); overflow: auto;}
    #cmsengine-image-selector .modal-body, #cmsengine-file-selector .modal-body{ max-height: 550px; overflow: auto;}
    .CMSEngine.ColorPicker{ margin:0; margin-left: 15px; padding:0; box-shadow: 0 0 2px #666; border:solid 1px #eee; width:150px; height:25px; border-right:35px solid #fff; line-height:20px;}
    .colpick{ z-index: 2000; }
    #cms-editable-block-screen{ position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.8); color: #fff; z-index: 5000; font-size: 24px; }
    #cms-editable-block-screen-content{ text-align: center; padding: 50px 15px 15px 15px; }
    #modal-cms-editor .modal-dialog.maximized{ position: fixed; top: 0; left: 0; width: 100%; overflow: auto; height: 95%; }
    div[data-is-hidden=true] div.mtm-cms-editable-wrapper{ position: relative; background: #fff; }
    div[data-is-hidden=true] div.mtm-cms-editable-wrapper:after { content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.3); z-index: 1000; }
    *[data-animation]{ opacity: 0; }
    *[data-animation].animated{ opacity: 1; }
</style>