<?php
    
    $success = false;
    $error = false;
    $errorMessage = '';
    if($request->has('posted')){
        try{
            if($_FILES['image']['error'] != 0)
                throw new Exception("Failed to upload image.");
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if(!in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'bmp')))
                throw new Exception('Only files with extension jpg, jpeg, png, gif, and bmp are allowed.');
            //saving image
            $upload_dir = wp_upload_dir();
            $filename = $upload_dir['path'] . '/' . uniqid('image_') . "." . $ext;
            if(!move_uploaded_file($_FILES['image']['tmp_name'], $filename))
                throw new Exception('Failed to save the upload image.');
            //adding as attachment
            $filetype = wp_check_filetype( basename( $filename ), null );
            $attachment = array(
                'guid' => $upload_dir['url'] . '/' . basename( $filename ),
                'post_mime_type' => $filetype['type'],
                'post_title' => preg_replace( '/\.[^.]+$/', '', basename( $_FILES['image']['name'] ) ),
                'post_content' => '',
                'post_status' => 'inherit'
            );
            $attachment_id = wp_insert_attachment($attachment, $filename);
            //generating attachment metadata
            require_once( ABSPATH . 'wp-admin/includes/image.php' );
            $attach_data = wp_generate_attachment_metadata( $attachment_id, $filename );
            wp_update_attachment_metadata( $attachment_id, $attach_data );
            $entryId = $attachment_id;
            //generating image url
            $thumbnail = wp_get_attachment_image_src($entryId, 'cms-display-image');
            $thumbnail = $thumbnail[0];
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
        window.parent.CMSPageHandler.ImageHandler.setImage({
            attachmentId: '<?php echo $entryId ?>',
            imageURL: '<?php echo $thumbnail ?>',
            controlId: '<?php echo $request->id ?>'
        });
    </script>
    <?php endif; ?>
</head>

<body>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="posted" value="1" />
        <?php if($error): ?><div class="text-left" style="padding: 3px 0;"><span class="label label-danger"><?php echo $errorMessage ?></span></div><?php endif; ?>
        <input type="file" name="image" id="image" class="btn btn-default btn-sm" style="display: inline;" /> <button type="submit" class="btn btn-default"><i class="fa fa-upload"></i></button>
        OR,
        <button type="button" class="btn btn-default" onclick="window.parent.CMSPageHandler.ImageHandler.showImageSelector('<?php echo $_REQUEST['id'] ?>')"><i class="fa fa-file-image-o"></i></button>
    </form>
</body>

</html>