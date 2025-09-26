<!DOCTYPE html>

<head>
    <title>CMSEngine - Editor - File Browser</title>
    <link rel="stylesheet" href="<?php get_template_directory_uri() ?>/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" />
    <style type="text/css">
        .list-files{
            list-style-type: none;
            margin: 0;
            padding: 0;
        }
        .list-files li{
            display: inline-block;
            margin: 10px;
            padding: 5px;
            border: dotted 1px #eee;
            width: 18%;
        }
        .list-files li .fa{
            font-size: 54px;
        }
        .list-files li a{
            font-size: 11px;
        }
    </style>
</head>

<body>
    <ul class="list-files">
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
                if(in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'bmp'))) continue;
        ?>
        <li class="text-center">
            <a href="javascript: void(0);" onclick="window.opener.CKEDITOR.tools.callFunction(<?php echo $_REQUEST['CKEditorFuncNum'] ?>, '<?php echo wp_get_attachment_url($entryId) ?>'); window.close();" style="text-decoration: none;">
                <?php
                    switch($ext){
                        case 'pdf': echo '<i class="fa fa-file-pdf-o"></i>'; break;
                        case 'doc':
                        case 'docx': echo '<i class="fa fa-file-word-o"></i>'; break;
                        case 'txt': echo '<i class="fa fa-file-text-o"></i>'; break;
                        case 'xls':
                        case 'xlsx': echo '<i class="fa fa-file-excel-o"></i>'; break;
                        case 'zip':
                        case 'gzip':
                        case 'tar':
                        case 'bz2':
                        case 'rar': echo '<i class="fa fa-file-archive-o"></i>'; break;
                    }
                ?>
                <br />
                <?php echo get_post_field('post_title', $entryId) ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</body>

</html>