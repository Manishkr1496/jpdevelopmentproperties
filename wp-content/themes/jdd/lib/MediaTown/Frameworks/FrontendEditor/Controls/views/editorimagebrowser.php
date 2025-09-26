<!DOCTYPE html>

<html>

<head>
    <title>CMSEngine - Editor - Image Browser</title>
    <link rel="stylesheet" href="<?php get_template_directory_uri() ?>/assets/css/bootstrap.min.css" />
    <script>
        function doSelect(imageURL){
            window.opener.CKEDITOR.tools.callFunction(<?php echo $_REQUEST['CKEditorFuncNum'] ?>, imageURL);
            window.close();
        }
    </script>
    <style type="text/css">
        .list-image{
            list-style-type: none;
            margin: 0;
            padding: 0;
        }
        .list-images li{
            display: inline-block;
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    <ul class="list-images">
        <?php
            $resources = get_posts(array(
                'post_type' => 'attachment',
                'posts_per_page' => -1,
                'fields' => 'ids'
            )); 
            if(count($resources) == 0) $resources = array();
            foreach($resources as $entryId):
                $filename = basename(get_attached_file($entryId));
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                if(!in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'bmp'))) continue;
                $fullImage = wp_get_attachment_image_src($entryId, 'full');
                $originalurl = $fullImage[0];
                $thumbnail = wp_get_attachment_image_src($entryId, 'big-thumbnail');
                $url = $thumbnail[0];
        ?>
        <li><a href="javascript: void(0);" onclick="doSelect('<?php echo $originalurl ?>')"><img alt="" src="<?php echo $url ?>" style="border: none;" /></a></li>
        <?php endforeach; ?>
    </ul>
</body>

</html>