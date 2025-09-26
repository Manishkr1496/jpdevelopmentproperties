<?php 
    if(!is_user_logged_in()){
        wp_redirect(home_url('/'));
    }
    
    the_post();
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <base href="<?php echo get_template_directory_uri() ?>/" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
	<title><?php wp_title() ?></title>
    
    <!-- Bootstrap -->
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap-theme.min.css" />
    
    <!-- Bootstrap Pro -->
    <link href="assets/css/gsdk.css" rel="stylesheet"/>
    <link rel="stylesheet" href="assets/css/common.css" />
    
    <!-- Custom CSSs -->
    <link rel="stylesheet" type="text/css" href="assets/css/gen-page.css" />
    <link rel="stylesheet" type="text/css" href="assets/css/investor-package.css" />
    
    <!-- Font Family -->
    <link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,600,700' rel='stylesheet' type='text/css' />
    <link href='https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700' rel='stylesheet' type='text/css' />
    <link href='http://fonts.googleapis.com/css?family=Lato:400,300,700' rel='stylesheet' type='text/css' />
      
    <!-- Other CSSs -->
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="bower_components/nivo-lightbox/themes/default/default.css" />
    <?php wp_head() ?>
</head>

<body <?php body_class() ?>>

<div class="body">
    <!-- End of <section id="gen-page-hero-section"> -->
    <style scoped="">
        .user_list_box{
            margin: 0;
            padding: 0;
        }
        .user_list_box li{
            display: inline-block;
            width: 48.5%;
            vertical-align: top;
            margin-bottom: 12px;
            padding-left: 15px;
        }
        .user_list_box li.label-box{
            text-align: right;
        }
        @media(max-width: 767px){
            .user_list_box li{
                width: 100%;
                padding-left: 0;
            }
            .user_list_box li.label-box{
                text-align: left;
            }
        }
    </style>
    <section id="request-investor-package-section">
        <div class="container">
            <br /><br />
            <ul class="user_list_box">
                <li class="label-box">
                    <div class="sectionHeading">
                        <h4 class="fontWeightRobotoSemiBold color333">
                            First Name:
                        </h4>
                    </div>
                </li>
                <li class="text-box fsize16 fontWeightRobotoLight">
                    <?php the_title(); ?>
                </li>
            </ul>
            <ul class="user_list_box">
                <li class="label-box">
                    <div class="sectionHeading">
                        <h4 class="fontWeightRobotoSemiBold color333">
                            Last Name:
                        </h4>
                    </div>
                </li>
                <li class="text-box fsize16 fontWeightRobotoLight">
                    <?php echo get_post_meta(get_the_ID(), 'last_name', true); ?>
                </li>
            </ul>
            <ul class="user_list_box">
                <li class="label-box">
                    <div class="sectionHeading">
                        <h4 class="fontWeightRobotoSemiBold color333">
                            Email Address:
                        </h4>
                    </div>
                </li>
                <li class="text-box fsize16 fontWeightRobotoLight">
                    <?php  echo get_post_meta(get_the_ID(), 'email_address', true); ?>
                </li>
            </ul>
            <ul class="user_list_box">
                <li class="label-box">
                    <div class="sectionHeading">
                        <h4 class="fontWeightRobotoSemiBold color333">
                            Phone Number:
                        </h4>
                    </div>
                </li>
                <li class="text-box fsize16 fontWeightRobotoLight">
                    <?php echo  get_post_meta(get_the_ID(), 'phone_number', true); ?>
                </li>
            </ul>
            <ul class="user_list_box">
                <li class="label-box">
                    <div class="sectionHeading">
                        <h4 class="fontWeightRobotoSemiBold color333">
                            Company Name:
                        </h4>
                    </div>
                </li>
                <li class="text-box fsize16 fontWeightRobotoLight">
                    <?php echo  get_post_meta(get_the_ID(), 'company_name', true); ?>
                </li>
            </ul>
            <ul class="user_list_box">
                <li class="label-box">
                    <div class="sectionHeading">
                        <h4 class="fontWeightRobotoSemiBold color333">
                            Projects Name:
                        </h4>
                    </div>
                </li>
                <li class="text-box fsize16 fontWeightRobotoLight">
                    <?php 
                        $projects = get_post_meta(get_the_ID(), 'project_name', true);
                        if(count($projects) > 0): 
                        //var_dump($projects);
                    ?>
                    <?php foreach($projects as $project): ?>
                        <?php foreach($project as $item): ?>
                        <?php echo $item.'<br/>'; ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </li>
            </ul>
            <ul class="user_list_box">
                <li class="label-box">
                    <div class="sectionHeading">
                        <h4 class="fontWeightRobotoSemiBold color333">
                            Comments:
                        </h4>
                    </div>
                </li>
                <li class="text-box fsize16 fontWeightRobotoLight">
                    <?php echo get_post_meta(get_the_ID(), 'comments', true); ?>
                </li>
            </ul>
        </div>
    </section>
    <!-- End of <section id="request-investor-package-section"> -->
    
</div>
<!-- End of <div class="body"> -->
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/jquery-ui/jquery-ui.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js" type="text/javascript"></script>


<?php wp_footer() ?>
</body>
</html>
