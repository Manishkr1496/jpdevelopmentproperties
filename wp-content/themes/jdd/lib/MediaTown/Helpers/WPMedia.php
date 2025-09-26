<?php

    namespace MediaTown\Helpers;
    
    use \Exception;
    use \stdClass;
    
    final class WPMedia{
        
        /**
         * WPMedia::addMedia()
         * 
         * @param string $fieldName (default: upload)
         * @param string $returnValue (default: id) (value: id|url)
         * @return mixed
         */
        public static function addMedia($fieldName = 'upload', $returnValue = 'id'){
            if($_FILES[$fieldName]['error'] != 0) 
                throw new Exception('Failed to upload the file');
            $allowedFileSize = ini_get('upload_max_filesize');
            $allowedFileSize = (int)substr($allowedFileSize, 0, (strlen($allowedFileSize) - 1));
            $allowedFileSize = ($allowedFileSize * 1024 * 1024);
            if($_FILES[$fieldName]['size'] > $allowedFileSize) throw new Exception('File size cannot exceed the limit defined');
            $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
            if(!in_array($ext, array('jpg', 'png', 'gif', 'bmp', 'jpeg')))
                throw new Exception('Only file type jpg, png, gif and jpeg are allowed.');
            //saving the file
            $upload_dir = wp_upload_dir();
            $filename = $upload_dir['path'] . '/' . uniqid('image_') . "." . $ext;
            if(!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $filename))
                throw new Exception('Failed to save the upload image.');
            //adding as attachment
            $filetype = wp_check_filetype( basename( $filename ), null );
            $attachment = array(
                'guid' => $upload_dir['url'] . '/' . basename( $filename ),
                'post_mime_type' => $filetype['type'],
                'post_title' => preg_replace( '/\.[^.]+$/', '', basename( $_FILES[$fieldName]['name'] ) ),
                'post_content' => '',
                'post_status' => 'inherit'
            );
            $attachment_id = wp_insert_attachment($attachment, $filename);
            //generating attachment metadata
            require_once( ABSPATH . 'wp-admin/includes/image.php' );
            $attach_data = wp_generate_attachment_metadata( $attachment_id, $filename );
            wp_update_attachment_metadata( $attachment_id, $attach_data );
            //return value
            $image = wp_get_attachment_image_url($attachment_id, 'full');
            if(strcasecmp($returnValue, 'id') == 0){
                return $attachment_id;
            }elseif(strcasecmp($returnValue, 'url') == 0){
                return $image;
            }elseif(strcasecmp($returnValue, 'both') == 0){
                return (object)array(
                    'id' => $attachment_id,
                    'url' => $image
                );
            }else{
                return $attachment_id;
            }
        }
               
    }