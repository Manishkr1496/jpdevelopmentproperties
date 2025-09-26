<?php
    $error = false;
    $success = false;
    $errorMessage = null;
    try{
        if($_FILES['upload']['error'] != 0) 
            throw new Exception('Failed to upload the file');
        $allowedFileSize = ini_get('upload_max_filesize');
        $allowedFileSize = (int)substr($allowedFileSize, 0, (strlen($allowedFileSize) - 1));
        $allowedFileSize = ($allowedFileSize * 1024 * 1024);
        if($_FILES['upload']['size'] > $allowedFileSize) throw new Exception('File size cannot exceed the limit defined');
        $ext = strtolower(pathinfo($_FILES['upload']['name'], PATHINFO_EXTENSION));
        if(!in_array($ext, array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'zip', 'rar', 'gzip', 'bz2', 'tar')))
            throw new Exception('Only file type pdf, doc, docx, xls, xlsx, txt, zip, rar, gzip, bz2, tar are allowed.');
        //saving the file
        $upload_dir = wp_upload_dir();
        $filename = $upload_dir['path'] . '/' . uniqid('file_') . "." . $ext;
        if(!move_uploaded_file($_FILES['upload']['tmp_name'], $filename))
            throw new Exception('Failed to save the upload file.');
        //adding as attachment
        $filetype = wp_check_filetype( basename( $filename ), null );
        $attachment = array(
            'guid' => $upload_dir['url'] . '/' . basename( $filename ),
            'post_mime_type' => $filetype['type'],
            'post_title' => preg_replace( '/\.[^.]+$/', '', basename( $_FILES['upload']['name'] ) ),
            'post_content' => '',
            'post_status' => 'inherit'
        );
        $attachment_id = wp_insert_attachment($attachment, $filename);
        //generating attachment metadata
        require_once( ABSPATH . 'wp-admin/includes/image.php' );
        $attach_data = wp_generate_attachment_metadata( $attachment_id, $filename );
        wp_update_attachment_metadata( $attachment_id, $attach_data );
        $fileURL = wp_get_attachment_url($attachment_id);
        $success = true;
    }catch(Exception $e){
        $error = true;
        $errorMessage = $e->getMessage();
    }
?><!DOCTYPE html>

<html>

<head>
    <title>CMSEngine - Editor - File Upload</title>
</head>

<body>
    <?php if($success): ?>
    <script type="text/javascript">
        window.parent.CKEDITOR.tools.callFunction(<?php echo $_REQUEST['CKEditorFuncNum'] ?>, "<?php echo $fileURL ?>");
    </script>
    <?php elseif($error): ?>
    <script type="text/javascript">
        window.parent.CKEDITOR.tools.callFunction(<?php echo $_REQUEST['CKEditorFuncNum'] ?>, "", "<?php echo $errorMessage ?>");
    </script>
    <?php endif; ?>
</body>

</html>