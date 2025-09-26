CKEDITOR.config.allowedContent = true;
CKEDITOR.disableAutoInline = true;
CKEDITOR.config.toolbar_Minimal = [['Bold','Italic','Underline','Strike','Superscript','Subscript']]; 
CKEDITOR.config.toolbar_Basic = [['Source'],['Bold','Italic','Underline','Strike','Superscript','Subscript'],['NumberedList','BulletedList','Outdent','Indent','Blockquote'],['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock']];
CKEDITOR.config.toolbar_Standard = [
    { name: 'tools', items: [ 'Maximize', 'Source' ]},
    { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ], items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript' ] },
    { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi' ], items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock' ] },
    '/',
    { name: 'styles', items: [ 'Styles', 'Format', 'Font', 'FontSize' ] },
    { name: 'colors', items: [ 'TextColor', 'BGColor' ] },
    { name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
    { name: 'insert', items: [ 'Image', 'Flash', 'Table', 'HorizontalRule', 'SpecialChar', 'PageBreak', 'Iframe' ] }
];
CKEDITOR.config.toolbar_Inline = [
    { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ], items: [ 'Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript' ] },
    { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi' ], items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock' ] },
    '/',
    { name: 'styles', items: [ 'Format', 'FontSize', 'Font', 'TextColor', 'BGColor' ] },
    { name: 'links', items: [ 'Link', 'Unlink', 'Anchor' ] },
    { name: 'insert', items: [ 'Image', 'Flash', 'Table', 'HorizontalRule', 'SpecialChar', 'PageBreak', 'Iframe' ] },
    { name: 'tools', items: [ 'Maximize', 'ShowBlocks' ] }
];
CKEDITOR.config.filebrowserImageUploadUrl = '<?php echo $this->appBaseURL ?>?handler=cmsengine&method=editorImageUpload';
CKEDITOR.config.filebrowserImageBrowseUrl = '<?php echo $this->appBaseURL ?>?handler=cmsengine&method=editorImageBrowse';
CKEDITOR.config.filebrowserUploadUrl = '<?php echo $this->appBaseURL ?>?handler=cmsengine&method=editorFileUpload';
CKEDITOR.config.filebrowserBrowseUrl = '<?php echo $this->appBaseURL ?>?handler=cmsengine&method=editorFileBrowse';
var CMSPageHandler = {
    currentEditableContainer: null,
    Actions: [],
    initialize: function(){
        $(document).ready(function(){
            $('[data-cms-editable=true]').each(function(i, e){
                if($(e).attr('data-has-frontend-editor')){
                    if($(e).find('.btn-cms-edit').length == 0){
                        buttonPosition = $(e).attr('data-edit-button-position');
                        hasFrontendEditor = ($(e).attr('data-has-frontend-editor') == 'true' ? true : false);
                        isHidden = ($(e).attr('data-is-hidden') == 'true' ? true : false);
                        hasInlineEditor = ($(e).attr('data-has-inline-editor') == 'true' ? true : false);
                        $(this).append(
                            '<div class="dropdown btn-cms-edit ' + buttonPosition + '">' +
                            '<button type="button" class="btn btn-sm btn-default dropdown-toggle" data-toggle="dropdown"><i class="fa fa-cog"></i></button>' +
                            '<ul class="dropdown-menu">' +
                            (hasFrontendEditor ? '<li><a href="javascript:void(0);" title="Click to open editor modal" onclick="CMSPageHandler.getFrontendEditor(this)"><i class="fa fa-edit"></i> Edit</a></li>' : '') +
                            (hasInlineEditor ? '<li><a href="javascript:void(0);" data-loading-text="Saving..." title="Click to save all instance of inline content" onclick="CMSPageHandler.saveInlineEditor(this)"><i class="fa fa-save"></i> Save</a></li>' : '') +
                            (isHidden ? '<li class="divider"></li><li><a href="javascript:void(0);" onclick="CMSPageHandler.showEditable(this)"><i class="fa fa-eye"></i> Show</a></li>' : '<li class="divider"></li><li><a href="javascript:void(0);" onclick="CMSPageHandler.hideEditable(this)"><i class="fa fa-eye-slash"></i> Hide</a></li>') +
                            '</ul></div>'
                        );
                    }
                }
                $('[data-inline-editor-name]').each(function(i, e){
                    if($(e).closest('.data-inline-editor-wrapper').length == 0){
                        $(e).wrap('<div class="data-inline-editor-wrapper" style="position: relative;"></div>');
                        $('.data-inline-editor-wrapper').on('mouseenter', function(){
                            if($(this).find('button.btn-cms-reset').length == 0){
                                $(this).append('<button type="button" class="btn btn-xs btn-default btn-cms-reset" data-loading-text="<i class=\'fa fa-cog fa-spin\'></a>" onclick="CMSPageHandler.resetInlineEditor(this)" title="Reset Editor Content to Original"><i class="fa fa-refresh"></i> Reset <span class="label label-warning">Inline Editor</span></button>');
                            } 
                        });
                    }
                });
                //resizing to minimum height
                $(e).css({
                    width: '100%',
                    'min-height': function(){
                        if($(e).height() == 0)
                            return 50;
                        else
                            return 'auto';
                    }
                }); 
                //FIX: font-awesome width in GSDK theme
                $('#cms-page-structure-bar .fa, #cms-editable-bar-wrapper .fa, .mtm-cms-editable .fa').css({width: 'auto'});
            });
        });
    },
    getFrontendEditor: function(el){
        var container = $(el).closest('[data-cms-editable=true]');
        if(container.length == 0)
            container = $(el).closest('[data-cms-editable-silent]');
        var page_id = container.attr('data-page-id');
        var editable_id = container.attr('data-editable-id');
        container.addClass('editing');
        CMSPageHandler.currentEditableContainer = container;
         var progressButton = $(container).find('.btn-cms-edit > button > i');

        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL ?>',
            type: 'get',
            dataType: 'html',
            data: {action: 'pageeditor_cms_handler', method: 'getFrontendEditor', pageId: page_id, editableId: editable_id},
            beforeSend: function(){
                $(el).button('loading');
				if(progressButton){
                    $(progressButton).css('color', 'red');
                    $(progressButton).addClass('fa-spin');
                }
            },
            complete: function(){
                $(el).button('reset');
				if(progressButton){
                    $(progressButton).css('color', 'black');
                    $(progressButton).removeClass('fa-spin');
                } 
            },
            success: function(html){
                $('body').append(
                    '<div class="cmsengine modal" id="modal-cms-editor">' +
                    '<div class="modal-dialog">' +
                    '<div class="modal-content">' +
                    '<div class="modal-header"><button type="button" class="close" data-dismiss="modal"><i class="fa fa-times"></i></button><button style="margin-right: 10px;" title="Click to maximize / un-maximize dialog" type="button" class="pull-right btn btn-default btn-xs" data-action="maximize" data-mode="normal" onclick="CMSPageHandler.maximizeDialog(this)"><i class="fa fa-tv"></i></button><h4><i class="fa fa-edit"></i> Edit</h4></div>' +
                    '<div class="modal-body">' + html + '</div>' +
                    '<div class="modal-footer"><button class="btn btn-success btn-fill" type="button" onclick="CMSPageHandler.saveEditable(this)" data-loading-text="Please wait..."><i class="fa fa-check"></i> Save Changes</button>' +
                    '<button class="btn btn-danger btn-fill" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button></div>' +
                    '</div></div></div>'
                );
                CMSPageHandler.initializeEditorEvents();
                $('#modal-cms-editor').modal('show');
                if(CMSPageHandler.Actions.length != 0)
                    CMSPageHandler.Actions = [];
                CMSPageHandler.Actions.push({method: CMSPageHandler.getFrontendEditor, param: el, locked: false});
            },
            error: function(xhr, statusText, errorThrown){
                CMSPageHandler.currentEditableContainer.removeClass('editing');
                CMSPageHandler.currentEditableContainer = null;
                bootbox.alert(errorThrown);
            } 
        });
        return false;
    },
    initializeEditorEvents: function(){
        if($('#modal-cms-editor').length == 0) return;
        $('#modal-cms-editor').on('shown.bs.modal', function(){
            CMSPageHandler.ImageHandler.initialize();
        });
        $('#modal-cms-editor').on("hidden.bs.modal", function(){
            //processing Action entry
            action = CMSPageHandler.Actions.pop();
            if(action.locked)CMSPageHandler.Actions.push(action);
            //removing editor callabck
            editorCallback = undefined;
            //reloading page if data-refresh-page-on-edit is set to 'true'
            CMSPageHandler.currentEditableContainer.removeClass('editing');
            CMSPageHandler.currentEditableContainer = null;
            //removing modal
            $('#modal-cms-editor').remove();
        });
    },
    hideEditable: function(el){
        var container = $(el).closest('[data-cms-editable=true]');
        var page_id = container.attr('data-page-id');
        var editable_id = container.attr('data-editable-id');
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL ?>',
            type: 'get',
            dataType: 'json',
            data: {action: 'pageeditor_cms_handler', method: 'hideEditable', pageId: page_id, editableId: editable_id},
            beforeSend: function(){
                $(el).button('loading');
            },
            complete: function(){
                $(el).button('reset');
            },
            success: function(d){
                if(d.error)
                    bootbox.alert("Something went wrong. Please re-try again.");
                else if(d.success)
                    location.href = location.href;
                    
            }
        });
    },
    showEditable: function(el){
        var container = $(el).closest('[data-cms-editable=true]');
        var page_id = container.attr('data-page-id');
        var editable_id = container.attr('data-editable-id');
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL ?>',
            type: 'get',
            dataType: 'json',
            data: {action: 'pageeditor_cms_handler', method: 'showEditable', pageId: page_id, editableId: editable_id},
            beforeSend: function(){
                $(el).button('loading');
            },
            complete: function(){
                $(el).button('reset');
            },
            success: function(d){
                if(d.error)
                    bootbox.alert("Something went wrong. Please re-try again.");
                else if(d.success)
                    location.href = location.href;
            }
        });
    },
    saveEditable: function(el){
        var container = CMSPageHandler.currentEditableContainer;
        var page_id = container.attr('data-page-id');
        var editable_id = container.attr('data-editable-id');
        $('#modal-cms-editor form').append(
            '<input type="hidden" name="action" value="pageeditor_cms_handler" />' +
            '<input type="hidden" name="method" value="saveEditable" />' +
            '<input type="hidden" name="pageId" value="' + page_id + '" />' +
            '<input type="hidden" name="editableId" value="' + editable_id + '" />' +
            '<input type="hidden" name="saveInline" value="no" />'
        );
        if(typeof editorCallback != 'undefined') editorCallback();
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL; ?>',
            type: 'post',
            dataType: 'json',
            data: $('#modal-cms-editor form').serialize(),
            beforeSend: function(){
                $(el).button('loading');
            },
            complete: function(){
                $(el).button('reset');
            },
            success: function(d){
                if(d.error){
                    bootbox.alert(d.errorMessage);
                }else{
                    bootbox.alert('Successfully saved.', function(){
                        var container = CMSPageHandler.currentEditableContainer;
                        if(CMSPageHandler.currentEditableContainer.attr('data-refresh-page-on-edit') == 'true'){
                            $('#modal-cms-editor').modal('hide'); 
                            location.href = location.href;
                        }else{
                            var page_id = container.attr('data-page-id');
                            var editable_id = container.attr('data-editable-id');
                            CMSPageHandler.refreshEditable(page_id, editable_id);
                            $('#modal-cms-editor').modal('hide');
                        }
                    });
                }
            } 
        });
    },
    refreshEditable: function(page_id, editable_id){
        var container = $('[data-editable-id=' + editable_id + ']').eq(0);
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL; ?>',
            type: 'get',
            dataType: 'html',
            data: {action: 'pageeditor_cms_handler', method: 'getRenderedEditable', pageId: page_id, editableId: editable_id},
            beforeSend: function(){
                container.html('<div class="text-center"><br /><span class="label label-info"><i class="fa fa-refresh"></i> Please wait refreshing...</span><br /></div>');
            },
            success: function(html){
                container.html(html);
            },
            error: function(){
                container.html('<div class="alert alert-danger">Something went wrong. Please re-try again. <button onclick="CMSPageHandler.refreshEditable(' + page_id + ',' + editable_id + ')" type="button" class="btn btn-default"><i class="fa fa-refresh"></i> Re-Try</button>')
            }
        })
    },
    saveInlineEditor: function(el){
        var container = $(el).closest('[data-cms-editable=true]').eq(0);
        var formCode = '<form id="form-inline-cms-editor" onsubmit="return false">';
        formCode += '<input type="hidden" name="action" value="pageeditor_cms_handler" />';
        formCode += '<input type="hidden" name="method" value="saveEditable" />';
        formCode += '<input type="hidden" name="pageId" value="' + container.attr('data-page-id') + '" />';
        formCode += '<input type="hidden" name="editableId" value="' + container.attr('data-editable-id') + '" />';
        formCode += '<input type="hidden" name="saveInline" value="yes" />';
        formCode += '</form>';
        $('body').append(formCode);
        container.find('div[contenteditable=true]').each(function(i, e){
            var editorId = $(e).attr('id'); 
            var editorName = ($(e).attr('data-inline-parent-control-name') ? $(e).attr('data-inline-parent-control-name') : $(e).attr('data-inline-editor-name'));
            if($(e).hasClass('cke_editable')){
                $('#form-inline-cms-editor').append('<textarea name="' + editorName + '" style="display: none;">' + CKEDITOR.instances[editorId].getData() + '</textarea>');
            }else{
                $('#form-inline-cms-editor').append('<textarea name="' + editorName + '" style="display: none;">' + $(e).html() + '</textarea>');
            }
        });
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL; ?>',
            type: 'post',
            dataType: 'json',
            data: $('#form-inline-cms-editor').serialize(),
            beforeSend: function(){
                $(el).button('loading');
            },
            complete: function(){
                $(el).button('reset');
                $('#form-inline-cms-editor').remove();
            },
            success: function(d){
                if(d.error)
                    bootbox.alert(d.errorMessage);
                else if(d.success){
                    bootbox.alert('Successfully saved.', function(){
                        if(container.attr('data-refresh-page-on-edit') == 'true'){
                            location.href = location.href;   
                        }else{
                            CMSPageHandler.refreshEditable(container.attr('data-page-id'), container.attr('data-editable-id'));
                        }
                    });
                }
            },
            error: function(){
                bootbox.alert('Something went wrong. Please re-try again.');
            }
        });
    },
    resetInlineEditor: function(e){
        if(!confirm('This action will reset editor content to it original state and this is not reversible. Are you sure to continue?')) return;
        var editableContainer = $(e).closest('[data-cms-editable=true]').eq(0);
        var inlineEditorContainer = $(e).closest('.data-inline-editor-wrapper').eq(0).find('[contenteditable=true]').eq(0);
        var pageId = $(editableContainer).attr('data-page-id');
        var editableId = $(editableContainer).attr('data-editable-id');
        var controlId =  ($(inlineEditorContainer).attr('data-inline-parent-control-id') ? $(inlineEditorContainer).attr('data-inline-parent-control-id') : $(inlineEditorContainer).attr('id'));
        var btn = $(e);
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL; ?>',
            type: 'post',
            dataType: 'json',
            data: {action: 'pageeditor_cms_handler', method: 'resetInlineEditorContent', pageId: pageId, editableId: editableId, controlId: controlId},
            beforeSend: function(){
                btn.button('loading');
            },
            complete: function(){
                btn.button('reset');
            },
            success: function(d){
                if(d.error)
                    bootbox.alert('Something went wrong. Please re-try again.');
                else if(d.success)
                    location.href = location.href;
            }
        });
    },
    ImageHandler: {
        setImage: function(data){
            if(!data.attachmentId) return;
            this.removeImage(data.controlId);
            var el = $('[data-image-uploader-id=' + data.controlId + ']').eq(0);
            if(el.find('.wrapper-image-uploader-image').length == 0)
                el.prepend('<div class="wrapper-image-uploader-image" style="position: relative; display: inline-block; max-width: 100%;"></div>');
            el.find('.wrapper-image-uploader-image').eq(0).prepend(
                '<input type="hidden" name="' + el.attr('data-image-uploader-name') + '" value="' + data.attachmentId + '" />' +
                '<img alt="" src="' + data.imageURL + '" class="img-rounded img-responsive" />'
            );
        },
        removeImage: function(id){
            var el = $('[data-image-uploader-id=' + id + ']').eq(0);
            $(el).find('img, input, .btn-remove-image').remove();
        },
        initialize: function(){
            $('.box-image-uploader.cmsengine').mouseenter(function(){
                if($(this).find('img').length == 0) return;
                if($(this).find('.btn-remove-image.cmsengine').length == 0)
                    $(this).find(".wrapper-image-uploader-image").append('<button type="button" class="btn btn-default btn-fill btn-xs btn-remove-image cmsengine" onclick="CMSPageHandler.ImageHandler.removeImage(\'' + $(this).attr('data-image-uploader-id') + '\')"><i class="fa fa-times"></i></button>')
            })
        },
        showImageSelector: function(cid){
            var dialog = '<div id="cmsengine-image-selector">' +
                '<div class="modal-dialog"><div class="modal-content">' +
                '<div class="modal-header"><button class="close" type="button" onclick="$(\'#cmsengine-image-selector\').remove()">&times;</button><h4 class="modal-title"><i class="fa fa-file-image-o"></i> Select Image</h4></div>' +
                '<div class="modal-body"></div>' +
                '<div class="modal-footer"><button type="button" class="btn btn-default btn-fill" onclick="$(\'#cmsengine-image-selector\').remove()"><i class="fa fa-times"></i> Close</div>' +
                '</div></div></div>';
            $('body').append(dialog);
            $.ajax({
                url: '<?php echo $this->ajaxHandlerURL; ?>',
                type: 'get',
                dataType: 'html',
                data: {action: 'pageeditor_cms_handler', method: 'loadImageSelector', controlId: cid},
                beforeSend: function(){
                    $('#cmsengine-image-selector .modal-body').html(
                        '<div style="padding: 10px;" class="text-center"><span class="label label-info">Please wait loading...</span></div>'
                    );
                },
                success: function(html){
                    $('#cmsengine-image-selector .modal-body').html(html);
                },
                error: function(){
                    bootbox.alert('Something went wrong. Please re-try again.', function(){
                        $('#cmsengine-image-selector').remove();
                    });
                }
            });                            
        },
        setImageFromSelector: function(el){
            this.setImage({
                attachmentId: $(el).attr('data-attachment-id'),
                imageURL: $(el).attr('data-image-url'),
                controlId: $(el).attr('data-control-id')
            });
            $('#cmsengine-image-selector').remove();
        }
    },
    FileHandler: {
        initialize: function(){
            $('.box-file-uploader.cmsengine').mouseenter(function(){
                if($(this).find('img').length == 0) return;
                if($(this).find('.btn-remove-image.cmsengine').length == 0)
                    $(this).find(".wrapper-file-uploader").append('<button type="button" class="btn btn-default btn-fill btn-xs btn-remove-file cmsengine" onclick="CMSPageHandler.FileHandler.removeFile(\'' + $(this).attr('data-image-uploader-id') + '\')"><i class="fa fa-times"></i></button>');
            })
        },
        setFile: function(data){
            if(!data.attachmentId) return;
            this.removeFile(data.controlId);
            var el = $('[data-file-uploader-id=' + data.controlId + ']').eq(0);
            if(el.find('.wrapper-file-uploader').length == 0)
                el.prepend('<div class="wrapper-file-uploader" style="position: relative; display: inline-block;"></div>');
            el.find('.wrapper-file-uploader').eq(0).prepend(
                '<input type="hidden" name="' + el.attr('data-file-uploader-name') + '" value="' + data.attachmentId + '" />' +
                data.thumbnail + ' &nbsp; ' + data.name
            );
        },
        removeFile: function(id){
            var el = $('[data-file-uploader-id=' + id + ']').eq(0);
            $(el).find('i, input, .btn-remove-image').remove();
        },
        showFileSelector: function(cid){
            var dialog = '<div id="cmsengine-file-selector">' +
                '<div class="modal-dialog"><div class="modal-content">' +
                '<div class="modal-header"><button class="close" type="button" onclick="$(\'#cmsengine-file-selector\').remove()">&times;</button><h4 class="modal-title"><i class="fa fa-file"></i> Select File</h4></div>' +
                '<div class="modal-body"></div>' +
                '<div class="modal-footer"><button type="button" class="btn btn-default btn-fill" onclick="$(\'#cmsengine-file-selector\').remove()"><i class="fa fa-times"></i> Close</div>' +
                '</div></div></div>';
            $('body').append(dialog);
            $.ajax({
                url: '<?php echo $this->ajaxHandlerURL; ?>',
                type: 'get',
                dataType: 'html',
                data: {action: 'pageeditor_cms_handler', method: 'loadFileSelector', controlId: cid},
                beforeSend: function(){
                    $('#cmsengine-file-selector .modal-body').html(
                        '<div style="padding: 10px;" class="text-center"><span class="label label-info">Please wait loading...</span></div>'
                    );
                },
                success: function(html){
                    $('#cmsengine-file-selector .modal-body').html(html);
                },
                error: function(){
                    bootbox.alert('Something went wrong. Please re-try again.', function(){
                        $('#cmsengine-image-selector').remove();
                    });
                }
            });  
        },
        setFileFromSelector: function(el){
            this.setFile({
                attachmentId: $(el).attr('data-attachment-id'),
                thumbnail: $(el).attr('data-thumbnail'),
                name: $(el).attr('data-file-name'),
                controlId: $(el).attr('data-control-id')
            });
            $('#cmsengine-file-selector').remove();
        }  
    },
    closeDialog: function(el){
        var modal = $(el).closest('.modal.cmsengine').eq(0);
        $(modal).modal('hide');
        //discarding current Action Entry since its been cancelled
        CMSPageHandler.Actions.pop()
        //firing Parent Action entry
        var action = CMSPageHandler.Actions.pop();
        action.locked = false;
        CMSPageHandler.Actions.push(action);
        action.method(action.param);  
    },
    addControl: function(p){
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL; ?>',
            type: 'post',
            dataType: 'json',
            data: {action: 'pageeditor_cms_handler', method: 'addNewChildControl', 'pageId': p.pageId, 'editableId': p.editableId, 'parentControlId': p.parentControlId, 'callbackFunc': p.callback},
            beforeSend: function(){
                $(p.element).button('loading');
            },
            complete: function(){
                $(p.element).button('reset');
            },
            success: function(data){
                //locking current modal action entry
                CMSPageHandler.Actions[CMSPageHandler.Actions.length - 1].locked = true;
                var currentModal =  $(p.element).closest('.modal.cmsengine').eq(0);
                //hiding current modal
                $(currentModal).modal('hide');
                //showing the control modal
                $('body').append(data.html);
                var modalId = '#' + data.modalId;
                //adding action entry
                p.controlId = data.controlId;
                CMSPageHandler.Actions.push({method: CMSPageHandler.editControl, param: p, locked: false});
                $(modalId).on('shown.bs.modal', function(){
                    CMSPageHandler.ImageHandler.initialize();
                });
                $(modalId).on('hidden.bs.modal', function(){
                    $(modalId).remove();
                    //removing editor callabck
                    editorCallback = undefined;   
                });
                $(modalId).modal('show');
            },
            error: function(xhr, statusText, errorThrown){
                bootbox.alert(errorThrown + "\n" + statusText);
            }                    
        });
    },
    cancelAddControl: function(p){
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL; ?>',
            type: 'post',
            dataType: 'json',
            data: {action: 'pageeditor_cms_handler', method: 'deleteControl', pageId: p.pageId, editableId: p.editableId, controlId: p.controlId},
            beforeSend: function(){
                $(p.element).button('loading');
            },
            complete: function(){
                $(p.element).button('reset');
            },
            success: function(d){
                if(d.error){
                    bootbox.alert(d.errorMessage);
                }else if(d.success){
                    $('.modal.cmsengine').modal('hide');
                    //discard current Action that belong to cancelled control
                    CMSPageHandler.Actions.pop();
                    //Getting parent Action entry
                    var action = CMSPageHandler.Actions.pop();
                    action.method(action.param);
                }
            },
            error: function(){
                bootbox.alert("Something went wrong. Please re-try again.");
            } 
        });  
    },
    deleteControl: function(p){
        var postData = null;
        var isProxy = (p.hasOwnProperty('isProxy') ? p.isProxy : false);
        if(isProxy){
            postData = {
                action: 'pageeditor_cms_handler', 
                method: 'deleteControl', 
                pageId: p.pageId, 
                editableId: p.editableId,
                parentControlId: p.parentControlId,
                proxyDataId: p.proxyDataId,
                isProxy: 1
            };
        }else{
            postData = {action: 'pageeditor_cms_handler', method: 'deleteControl', pageId: p.pageId, editableId: p.editableId, controlId: p.controlId, isProxy: 0};
        }
        bootbox.confirm('Are you sure to delete?', function(result){
            if(result){
                $.ajax({
                    url: '<?php echo $this->ajaxHandlerURL; ?>',
                    type: 'post',
                    dataType: 'json',
                    data: postData,
                    beforeSend: function(){
                        //locking the current Action entry
                        CMSPageHandler.Actions[CMSPageHandler.Actions.length - 1].locked = true;
                        $(p.element).button('loading');
                    },
                    complete: function(){
                        $(p.element).button('reset');
                    },
                    success: function(d){
                        if(d.error){
                            bootbox.alert(d.errorMessage);
                        }else if(d.success){
                            $('.modal.cmsengine').modal('hide');
                            //firing the current Action entry
                            var action = CMSPageHandler.Actions.pop();
                            action.method(action.param);
                        }
                    }                                             
                });
            }
        });
    },
    editControl: function(p){
        var postData = null;
        var isProxy = (p.hasOwnProperty('isProxy') ? p.isProxy : false);
        if(isProxy){
            postData = {
                action: 'pageeditor_cms_handler', 
                method: 'editControl', 
                pageId: p.pageId, 
                editableId: p.editableId,
                parentControlId: p.parentControlId,
                proxyDataId: p.proxyDataId,
                isProxy: 1
            };
        }else{
            postData = {action: 'pageeditor_cms_handler', method: 'editControl', pageId: p.pageId, editableId: p.editableId, 'controlId': p.controlId, isProxy: 0};
        }
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL; ?>',
            type: 'post',
            dataType: 'json',
            data: postData,
            beforeSend: function(){
                $(p.element).button('loading');
            },
            complete: function(){
                $(p.element).button('reset');
            },
            success: function(data){
                //locking current modal action entry
                CMSPageHandler.Actions[CMSPageHandler.Actions.length - 1].locked = true;
                var currentModal =  $(p.element).closest('.modal.cmsengine').eq(0);
                //hiding current modal
                $(currentModal).modal('hide');
                //showing the control modal
                $('body').append(data.html);
                var modalId = '#' + data.modalId;
                //adding action entry
                CMSPageHandler.Actions.push({method: CMSPageHandler.editControl, param: p, locked: false});
                $(modalId).on('shown.bs.modal', function(){
                    CMSPageHandler.ImageHandler.initialize();
                });
                $(modalId).on('hidden.bs.modal', function(){
                    $(modalId).remove();
                    //removing editor callabck
                    editorCallback = undefined;   
                });
                $(modalId).modal('show');
            },
            error: function(xhr, statusText, errorThrown){
                bootbox.alert(errorThrown);
            }                    
        });
    },
    saveControl: function(p){
        var form = $(p.element).closest('.modal.cmsengine').find('form').eq(0);
        if(p.isProxy){
            form.append(
                '<input type="hidden" name="action" value="pageeditor_cms_handler" />' +
                '<input type="hidden" name="method" value="saveControl" />' +
                '<input type="hidden" name="pageId" value="' + p.pageId + '" />' +
                '<input type="hidden" name="editableId" value="' + p.editableId + '" />' +
                '<input type="hidden" name="parentControlId" value="' + p.parentControlId + '" />' +
                '<input type="hidden" name="isProxy" value="1" />'
            );
            if(p.hasOwnProperty('proxyDataId')){
                form.append('<input type="hidden" name="proxyDataId" value="' + p.proxyDataId + '" />');
            }
        }else{
            form.append(
                '<input type="hidden" name="action" value="pageeditor_cms_handler" />' +
                '<input type="hidden" name="method" value="saveControl" />' +
                '<input type="hidden" name="pageId" value="' + p.pageId + '" />' +
                '<input type="hidden" name="editableId" value="' + p.editableId + '" />' +
                '<input type="hidden" name="controlId" value="' + p.controlId + '" />'
            );
        }
        if(typeof editorCallback != 'undefined') editorCallback();
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL; ?>',
            type: 'post',
            dataType: 'json',
            data:  form.serialize(),
            beforeSend: function(){
                $(p.element).button('loading');
            },
            complete: function(){
                $(p.element).button('reset');
            },
            success: function(d){
                if(d.error){
                    bootbox.alert(d.errorMessage);
                }else if(d.success){
                    $('.modal.cmsengine').modal('hide');
                    //discarding the current Action entry
                    CMSPageHandler.Actions.pop();
                    //firing parent action entry
                    var action = CMSPageHandler.Actions.pop();
                    action.method(action.param);
                }
            },
            error: function(){
                bootbox.alert('Something went wrong. Please re-try again.');
            }
        });
    },
    maximizeDialog: function(e){
        var mode = $(e).attr('data-mode');
        if(mode == 'normal'){
            $(e).closest('.modal-dialog').addClass('maximized'); 
            $(e).attr('data-mode', 'maximized');  
        }else if(mode == 'maximized'){
            $(e).closest('.modal-dialog').removeClass('maximized');
            $(e).attr('data-mode', 'normal');
        }
    },
    saveEditableArrangement: function(){
        if($('#editableArrangmentForm').length > 0)
            $('#editableArrangmentForm').remove();
        var postForm = '<form id="editableArrangmentForm" method="post" onsubmit="return false;"><input type="hidden" name="page_layout_id" value="' + pageLayoutId + '" />';
        $('.body div[data-cms-editable]').each(function(i, e){
            postForm += '<input type="hidden" name="data[' + i + '][page_id]" value="' + $(e).attr('data-page-id') + '" />' +
                        '<input type="hidden" name="data[' + i + '][editable_id]" value="' + $(e).attr('data-editable-id') + '" />'; 
        });
        postForm += '<input type="hidden" name="action" value="pageeditor_cms_handler" />' +
                    '<input type="hidden" name="method" value="saveEditableArrangement" />';
        postForm += '</form>';
        $('body').append(postForm);
        $.ajax({
            url : '<?php echo $this->ajaxHandlerURL; ?>',
            type: 'post',
            dataType: 'json',
            data: $('#editableArrangmentForm').serialize(),
            beforeSend: function(){
                $('body').css('overflow', 'hidden');
                $('body').append('<div id="cms-editable-block-screen"><div id="cms-editable-block-screen-content"><i class="fa fa-cog fa-spin"></i> Please wait, updating page layout...</div></div>');   
            },
            success: function(d){
                if(d.error){
                    $('body').css('overflow', 'visible');
                    $('#cms-editable-block-screen').remove();
                    bootbox.alert('Failed to update layout. Please re-try again.', function(){
                        location.href = location.href;
                    });
                }else if(d.success){
                    location.href = location.href;
                }
            }
        });
    },
    savePageCreatorEditableArrangement: function(){
        if($('#editableArrangementForm').length > 0)
            $('#editableArrangementForm').remove();
        var postForm = '<form id="editableArrangementForm" method="post" onsubmit="return false;"><input type="hidden" name="page_layout_id" value="' + pageLayoutId + '" />';
        $('#list-cms-page-structure li').each(function(i, e){
            postForm += '<input type="hidden" name="data[' + i + '][page_id]" value="' + $(e).attr('data-page-id') + '" />' +
                        '<input type="hidden" name="data[' + i + '][editable_id]" value="' + $(e).attr('data-editable-id') + '" />'; 
        });
        postForm += '<input type="hidden" name="action" value="pageeditor_cms_handler" />' +
                    '<input type="hidden" name="method" value="saveEditableArrangement" />';
        postForm += '</form>';
        $('body').append(postForm);   
        $.ajax({
            url : '<?php echo $this->ajaxHandlerURL; ?>',
            type: 'post',
            dataType: 'json',
            data: $('#editableArrangementForm').serialize(),
            beforeSend: function(){
                $('body').css('overflow', 'hidden');
                $('body').append('<div id="cms-editable-block-screen"><div id="cms-editable-block-screen-content"><i class="fa fa-cog fa-spin"></i> Please wait, updating page layout...</div></div>');   
            },
            success: function(d){
                if(d.error){
                    $('body').css('overflow', 'visible');
                    $('#cms-editable-block-screen').remove();
                    bootbox.alert('Failed to update layout. Please re-try again.', function(){
                        location.href = location.href;
                    });
                }else if(d.success){
                    location.href = location.href;
                }
            }
        });  
    },
    deleteEditable: function(pageId, editableId){
        bootbox.confirm('Are you sure to remove this block?', function(result){
            if(result == true){
                $.ajax({
                    url : '<?php echo $this->ajaxHandlerURL; ?>',
                    type: 'post',
                    dataType: 'json',
                    data: {action: 'pageeditor_cms_handler', method: 'deleteEditable', pageId: pageId, editableId: editableId},
                    beforeSend: function(){
                        $('body').css('overflow', 'hidden');
                        $('body').append('<div id="cms-editable-block-screen"><div id="cms-editable-block-screen-content"><i class="fa fa-cog fa-spin"></i> Please wait, updating page layout...</div></div>');   
                    },
                    success: function(d){
                        if(d.error){
                            $('body').css('overflow', 'visible');
                            $('#cms-editable-block-screen').remove();
                            bootbox.alert('Failed to remove the block. Please re-try again.');
                        }else if(d.success){
                            location.href = location.href;
                        }
                    }
                });
            } 
        });
    },
    addNewEditable: function(pageId, editableTemplateId, initialCaption){
        bootbox.prompt({
            title: "Change Block Caption:",
            value:  initialCaption,
            callback: function(result){
               if($.trim(result).length > 0){
                    var payload = {
                        action: "pageeditor_cms_handler",
                        method: "addNewEditable",
                        pageId: pageId,
                        editableTemplateId: editableTemplateId,
                        editableCaption: result 
                    };
                    $.ajax({
                        url: '<?php echo $this->ajaxHandlerURL; ?>',
                        type: 'post',
                        dataType: 'json',
                        data: payload,
                        beforeSend: function(){
                            $('body').css('overflow', 'hidden');
                            $('body').append('<div id="cms-editable-block-screen"><div id="cms-editable-block-screen-content"><i class="fa fa-cog fa-spin"></i> Please wait, updating page layout...</div></div>');
                        },
                        success: function(d){
                            if(d.error){
                                $('body').css('overflow', 'visible');
                                $('#cms-editable-block-screen').remove();
                                bootbox.alert('Failed to add the block. Please re-try again.');
                            }else{
                                location.href = location.href;
                            }
                        }
                    });
                } 
            }
        });
    },
    duplicateEditable: function(pageId, editableId, initialCaption){
        bootbox.prompt({
            title: "Change Block Caption:",
            value: initialCaption, 
            callback: function(result){
                if($.trim(result).length > 0){
                    var payload = {
                        action: "pageeditor_cms_handler",
                        method: "duplicateEditable",
                        pageId: pageId,
                        editableId: editableId,
                        editableCaption: result
                    };
                    $.ajax({
                        url: '<?php echo $this->ajaxHandlerURL; ?>',
                        type: 'post',
                        dataType: 'json',
                        data: payload,
                        beforeSend: function(){
                            $('body').css('overflow', 'hidden');
                            $('body').append('<div id="cms-editable-block-screen"><div id="cms-editable-block-screen-content"><i class="fa fa-cog fa-spin"></i> Please wait, updating page layout...</div></div>');
                        },
                        success: function(d){
                            if(d.error){
                                $('body').css('overflow', 'visible');
                                $('#cms-editable-block-screen').remove();
                                bootbox.alert('Something went wrong. Please re-try again.');
                            }else{
                                location.href = location.href;
                            }
                        }
                    })
                }
            } 
        });
    },
    updateBlockCaption: function(pageId, editableId, newCaption, element){
        $.ajax({
            url: '<?php echo $this->ajaxHandlerURL ?>',
            type: 'post',
            dataType: 'json',
            data: { action: 'pageeditor_cms_handler', method: 'updateEditableCaption', pageId: pageId, editableId: editableId, newCaption: newCaption },
            success: function(d){
                if(d.error){
                    bootbox.alert('Something went wrong. Please re-try again.');
                    $(element).html('data-original-caption', $(element).attr('data-original-caption'));
                }else{
                    $(element).attr('data-original-caption', newCaption);
                }
            }  
        });
    }
}

//silent editable's bar
var silentEditableManager = {
    initialize: function(){
        if($('[data-cms-editable-silent]').length == 0) return;
        //creating fixed bar to hold all silent editables' button
        $('body').append('<div id="silentEditablesBar"></div>');
        $('#silentEditablesBar').css({
            position: 'fixed',
            bottom: 0,
            left: 0,
            width: '100%',
            boxShadow: '0 -4px 2px #000',
            padding: 5,
            background: '#fff',
            zIndex: 1015
        });
        $('[data-cms-editable-silent]').each(function(i, e){
            $(e).css({
                display: 'inline-block',
                paddingRight: 5
            }); 
            $('#silentEditablesBar').append(e);
        });
        $('body').css({paddingBottom: $('#silentEditablesBar').outerHeight()});
    }
}

//Initializing Editor System
$(document).ready(function(){
    CMSPageHandler.initialize();
    silentEditableManager.initialize();
    $('div[data-is-hidden=true] div.mtm-cms-editable-wrapper').append('<div class="cms-editable-info-box"><div class="container text-center"><span class="label label-default" style="font-size: 18px; box-shadow: 0 0 3px #000;">This section is hidden</span></div></div>');
    $('.cms-editable-info-box').css({
        position: 'absolute',
        top: 0,
        left: 0,
        padding: 75,
        width: '100%',
        height: '100%',
        zIndex: 1010
    });
    //processing all bootstrap buttons to make GSDK theme compatible
    $('#cms-page-structure-bar .btn, cms-editable-bar-wrapper .btn').each(function(i, e){
        if(!$(e).hasClass('btn-fill')) $(e).addClass('btn-fill'); 
    });
    $('#cms-page-structure-bar .fa, #cms-editable-bar-wrapper .fa, .mtm-cms-editable .fa').css({width: 'auto'});
});