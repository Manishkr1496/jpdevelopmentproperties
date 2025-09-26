<?php
    $error = false;
    $success = false;
    $errorMessage = null;
    if(isset($_REQUEST['posted'])){
        try{
            if($_FILES['file']['error'] != 0) 
                throw new Exception('Failed to upload the file');
            $allowedFileSize = ini_get('upload_max_filesize');
            $allowedFileSize = (int)substr($allowedFileSize, 0, (strlen($allowedFileSize) - 1));
            $allowedFileSize = ($allowedFileSize * 1024 * 1024);
            if($_FILES['file']['size'] > $allowedFileSize) throw new Exception('File size cannot exceed the limit defined');
            $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
            if(!in_array($ext, array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'zip', 'rar', 'gzip', 'bz2', 'tar')))
                throw new Exception('Only file type pdf, doc, docx, xls, xlsx, txt, zip, rar, gzip, bz2, tar are allowed.');
            //saving the uploaded file
            $upload_dir = wp_upload_dir();
            $filename = $upload_dir['path'] . '/' . uniqid('file_') . "." . $ext;
            if(!move_uploaded_file($_FILES['file']['tmp_name'], $filename))
                throw new Exception('Failed to save the upload file.');
            //adding as attachment
            $filetype = wp_check_filetype( basename( $filename ), null );
            $attachment = array(
                'guid' => $upload_dir['url'] . '/' . basename( $filename ),
                'post_mime_type' => $filetype['type'],
                'post_title' => preg_replace( '/\.[^.]+$/', '', basename( $_FILES['file']['name'] ) ),
                'post_content' => '',
                'post_status' => 'inherit'
            );
            $attachment_id = wp_insert_attachment($attachment, $filename);
            //generating attachment metadata
            require_once( ABSPATH . 'wp-admin/includes/image.php' );
            $attach_data = wp_generate_attachment_metadata( $attachment_id, $filename );
            wp_update_attachment_metadata( $attachment_id, $attach_data );
            $entryId = $attachment_id;
            $fileURL = wp_get_attachment_url($entryId);
            $thumbnail = '<i class="fa fa-file"></i>';
            switch($ext){
                case 'pdf': $thumbnail = '<span style="font-size: 24px; vertical-align: middle;"><i class="fa fa-file-pdf-o"></i></span>'; break;
                case 'doc':
                case 'docx': $thumbnail = '<i class="fa fa-file-word-o"></i>'; break;
                case 'txt': $thumbnail = '<i class="fa fa-file-text-o"></i>'; break;
                case 'xls':
                case 'xlsx': $thumbnail = '<i class="fa fa-file-excel-o"></i>'; break;
                case 'zip':
                case 'gzip':
                case 'tar':
                case 'bz2':
                case 'rar': $thumbnail = '<i class="fa fa-file-archive-o"></i>'; break;
            }
            $success = true;
        }catch(Exception $e){
            $error = true;
            $errorMessage = $e->getMessage();
        }
    }

?><!DOCTYPE html>

<html lang="en">

<head>
    <title>Image Uploader</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap-theme.min.css" />
    <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" />
    <?php if($success): ?>
    <script>
        window.parent.CMSPageHandler.FileHandler.setFile({
            attachmentId: '<?php echo $entryId ?>',
            thumbnail: '<?php echo $thumbnail ?>',
            name: '<?php echo $fileName ?>',
            controlId: '<?php echo $_REQUEST['id'] ?>'
        });
    </script>
    <?php endif; ?>
</head>

<body>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="posted" value="1" />
        <?php if($error): ?><div class="text-left" style="padding: 3px 0;"><span class="label label-danger"><?php echo $errorMessage ?></span></div><?php endif; ?>
        <input type="file" name="file" id="file" class="btn btn-default btn-sm" style="display: inline;" /> <button type="submit" class="btn btn-default"><i class="fa fa-upload"></i></button>
        OR,
        <button type="button" class="btn btn-default" onclick="window.parent.CMSPageHandler.FileHandler.showFileSelector('<?php echo $_REQUEST['id'] ?>')"><i class="fa fa-file"></i></button>
    </form>
</body>

</html>