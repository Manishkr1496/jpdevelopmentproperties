<?php 

    require_once "vendor/autoload.php";
    
    add_action('init', function(){
        global $wp_query;
        
        //initializing Editor System
        $enableEditor = false;
        if(is_user_logged_in()){
            $roles = wp_get_current_user()->roles;
            if(in_array('administrator', $roles) || in_array('editor', $roles)) $enableEditor = true;
        }
        \MediaTown\Frameworks\FrontendEditor\Engine::initialize(array(
            'enableEditor' => $enableEditor,
            'appBaseURL' => '/jd-development/',
            'databaseSettingsTable' => 'wp_editor_settings',
            'optimizeEditorJS' => false,
            'database' => array(
                'server' => 'localhost',
                'username' => 'root',
                'password' => '123456',
                'schema' => 'jddevelopment',
                'port' => 3306
            ),
            'imageManager' => array(
                'baseURL' => '/uploads',
                'uploadDir' => ABSPATH . '/wp-content/uploads'
            ),
            'fileManager' => array(
                'baseURL' => '/uploads',
                'uploadDir' => ABSPATH . '/wp-content/uploads'
            ),
            'assetsBaseURL' => 'http://localhost/jd-development/wp-content/themes/jdd/bower_components', 
            'params' => array(
                'wp_query' => $wp_query
            )
        ));    
        
        //initializing Mailer System
		\MediaTown\Helpers\Mailer::initialize(array(
			'server' => 'smtp.socketlabs.com',
			'port' => 2525,
			'username' => 'server10454',
			'password' => 'z9Z7SbTn4q6J8',
			'sender' => 'success@listpopular.com'
		));
        
        //Initializing AJAX Engine
        \jdd\Ajax::initialize();
        \MediaTown\Helpers\WPAdminMessages::initialize();
        
        add_theme_support('post-thumbnails');
        
    }, 10);
    
    // Register Custom Post Type
    function custom_post_type() {
        
        //un-registering taxonomy post_tag from post data type
        unregister_taxonomy_for_object_type('post_tag', 'post');
        
        //Post Type: Project
    	$labels = array(
    		'name'                  => _x( 'Projects', 'Post Type General Name', 'jdd' ),
    		'singular_name'         => _x( 'Project', 'Post Type Singular Name', 'jdd' ),
    		'menu_name'             => __( 'Projects', 'jdd' ),
    		'name_admin_bar'        => __( 'Project', 'jdd' ),
    		'archives'              => __( 'Item Archives', 'jdd' ),
    		'parent_item_colon'     => __( 'Parent Item:', 'jdd' ),
    		'all_items'             => __( 'All Projects', 'jdd' ),
    		'add_new_item'          => __( 'Add New Project', 'jdd' ),
    		'add_new'               => __( 'Add Project', 'jdd' ),
    		'new_item'              => __( 'New Project', 'jdd' ),
    		'edit_item'             => __( 'Edit Project', 'jdd' ),
    		'update_item'           => __( 'Update Project', 'jdd' ),
    		'view_item'             => __( 'View Project', 'jdd' ),
    		'search_items'          => __( 'Search Project', 'jdd' ),
    		'not_found'             => __( 'Not found', 'jdd' ),
    		'not_found_in_trash'    => __( 'Not found in Trash', 'jdd' ),
    		'featured_image'        => __( 'Featured Image', 'jdd' ),
    		'set_featured_image'    => __( 'Set featured image', 'jdd' ),
    		'remove_featured_image' => __( 'Remove featured image', 'jdd' ),
    		'use_featured_image'    => __( 'Use as featured image', 'jdd' ),
    		'insert_into_item'      => __( 'Insert into item', 'jdd' ),
    		'uploaded_to_this_item' => __( 'Uploaded to this item', 'jdd' ),
    		'items_list'            => __( 'Items list', 'jdd' ),
    		'items_list_navigation' => __( 'Items list navigation', 'jdd' ),
    		'filter_items_list'     => __( 'Filter items list', 'jdd' ),
    	);
    	$args = array(
    		'label'                 => __( 'Project', 'jdd' ),
    		'description'           => __( 'JD Development Projects', 'jdd' ),
    		'labels'                => $labels,
    		'supports'              => array( 'title', 'editor', 'thumbnail', ),
    		'hierarchical'          => false,
    		'public'                => true,
    		'show_ui'               => true,
    		'show_in_menu'          => true,
    		'menu_position'         => 5,
    		'show_in_admin_bar'     => true,
    		'show_in_nav_menus'     => true,
    		'can_export'            => true,
    		'has_archive'           => true,		
    		'exclude_from_search'   => false,
    		'publicly_queryable'    => true,
    		'capability_type'       => 'page',
    	);
    	register_post_type( 'project', $args );
        
        //Post Type: job
    	$labels = array(
    		'name'                  => _x( 'Jobs', 'Post Type General Name', 'jdd' ),
    		'singular_name'         => _x( 'Job', 'Post Type Singular Name', 'jdd' ),
    		'menu_name'             => __( 'Jobs', 'jdd' ),
    		'name_admin_bar'        => __( 'Job', 'jdd' ),
    		'archives'              => __( 'Item Archives', 'jdd' ),
    		'parent_item_colon'     => __( 'Parent Item:', 'jdd' ),
    		'all_items'             => __( 'All Jobs', 'jdd' ),
    		'add_new_item'          => __( 'Add New Job', 'jdd' ),
    		'add_new'               => __( 'Add Job', 'jdd' ),
    		'new_item'              => __( 'New Job', 'jdd' ),
    		'edit_item'             => __( 'Edit Job', 'jdd' ),
    		'update_item'           => __( 'Update Job', 'jdd' ),
    		'view_item'             => __( 'View Job', 'jdd' ),
    		'search_items'          => __( 'Search Job', 'jdd' ),
    		'not_found'             => __( 'Not found', 'jdd' ),
    		'not_found_in_trash'    => __( 'Not found in Trash', 'jdd' ),
    		'featured_image'        => __( 'Featured Image', 'jdd' ),
    		'set_featured_image'    => __( 'Set featured image', 'jdd' ),
    		'remove_featured_image' => __( 'Remove featured image', 'jdd' ),
    		'use_featured_image'    => __( 'Use as featured image', 'jdd' ),
    		'insert_into_item'      => __( 'Insert into item', 'jdd' ),
    		'uploaded_to_this_item' => __( 'Uploaded to this item', 'jdd' ),
    		'items_list'            => __( 'Items list', 'jdd' ),
    		'items_list_navigation' => __( 'Items list navigation', 'jdd' ),
    		'filter_items_list'     => __( 'Filter items list', 'jdd' ),
    	);
    	$args = array(
    		'label'                 => __( 'Job', 'jdd' ),
    		'description'           => __( 'JD Development Job Openings', 'jdd' ),
    		'labels'                => $labels,
    		'supports'              => array( 'title', 'editor', 'thumbnail', ),
    		'hierarchical'          => false,
    		'public'                => true,
    		'show_ui'               => true,
    		'show_in_menu'          => true,
    		'menu_position'         => 5,
    		'show_in_admin_bar'     => true,
    		'show_in_nav_menus'     => true,
    		'can_export'            => true,
    		'has_archive'           => false,		
    		'exclude_from_search'   => false,
    		'publicly_queryable'    => false,
    		'capability_type'       => 'page',
    	);
    	register_post_type( 'job', $args );
        
        //Post Type: Team
    	$labels = array(
    		'name'                  => _x( 'employee', 'Post Type General Name', 'jdd' ),
    		'singular_name'         => _x( 'Employee', 'Post Type Singular Name', 'jdd' ),
    		'menu_name'             => __( 'Management Team', 'jdd' ),
    		'name_admin_bar'        => __( 'Employee', 'jdd' ),
    		'archives'              => __( 'Item Archives', 'jdd' ),
    		'parent_item_colon'     => __( 'Parent Item:', 'jdd' ),
    		'all_items'             => __( 'All Employees', 'jdd' ),
    		'add_new_item'          => __( 'Add New Employee', 'jdd' ),
    		'add_new'               => __( 'Add Employee', 'jdd' ),
    		'new_item'              => __( 'New Employee', 'jdd' ),
    		'edit_item'             => __( 'Edit Employee', 'jdd' ),
    		'update_item'           => __( 'Update Employee', 'jdd' ),
    		'view_item'             => __( 'View Employee', 'jdd' ),
    		'search_items'          => __( 'Search Employee', 'jdd' ),
    		'not_found'             => __( 'Not found', 'jdd' ),
    		'not_found_in_trash'    => __( 'Not found in Trash', 'jdd' ),
    		'featured_image'        => __( 'Featured Image', 'jdd' ),
    		'set_featured_image'    => __( 'Set featured image', 'jdd' ),
    		'remove_featured_image' => __( 'Remove featured image', 'jdd' ),
    		'use_featured_image'    => __( 'Use as featured image', 'jdd' ),
    		'insert_into_item'      => __( 'Insert into item', 'jdd' ),
    		'uploaded_to_this_item' => __( 'Uploaded to this item', 'jdd' ),
    		'items_list'            => __( 'Items list', 'jdd' ),
    		'items_list_navigation' => __( 'Items list navigation', 'jdd' ),
    		'filter_items_list'     => __( 'Filter items list', 'jdd' ),
    	);
    	$args = array(
    		'label'                 => __( 'Job', 'jdd' ),
    		'description'           => __( 'JD Development Management Team', 'jdd' ),
    		'labels'                => $labels,
    		'supports'              => array( 'title', 'editor', 'thumbnail', ),
    		'hierarchical'          => false,
    		'public'                => true,
    		'show_ui'               => true,
    		'show_in_menu'          => true,
    		'menu_position'         => 5,
    		'show_in_admin_bar'     => true,
    		'show_in_nav_menus'     => true,
    		'can_export'            => true,
    		'has_archive'           => false,		
    		'exclude_from_search'   => false,
    		'publicly_queryable'    => true,
    		'capability_type'       => 'page',
    	);
    	register_post_type( 'employee', $args );
        
        //Post Type: SubmittedForm
    	$labels = array(
    		'name'                  => _x( 'SubmittedForms', 'Post Type General Name', 'jdd' ),
    		'singular_name'         => _x( 'SubmittedForm', 'Post Type Singular Name', 'jdd' ),
    		'menu_name'             => __( 'SubmittedForms', 'jdd' ),
    		'name_admin_bar'        => __( 'SubmittedForm', 'jdd' ),
    		'parent_item_colon'     => __( 'Parent Item:', 'jdd' ),
    		'view_item'             => __( 'View SubmittedForm', 'jdd' ),
    		'search_items'          => __( 'Search SubmittedForm', 'jdd' ),
    		'not_found'             => __( 'Not found', 'jdd' ),
    		'not_found_in_trash'    => __( 'Not found in Trash', 'jdd' ),
    		'items_list'            => __( 'Items list', 'jdd' ),
    		'filter_items_list'     => __( 'Filter items list', 'jdd' ),
    	);
    	$args = array(
    		'label'                 => __( 'SubmittedForm', 'jdd' ),
    		'description'           => __( 'JD Development SubmittedForms', 'jdd' ),
    		'labels'                => $labels,
    		'supports'              => array( 'title' ),
    		'hierarchical'          => false,
    		'public'                => true,
    		'show_ui'               => true,
    		'show_in_menu'          => true,
    		'menu_position'         => 5,
    		'show_in_admin_bar'     => true,
    		'show_in_nav_menus'     => true,
    		'can_export'            => true,
    		'has_archive'           => true,		
    		'exclude_from_search'   => false,
    		'publicly_queryable'    => true,
    		'capability_type'       => 'post',
            'capabilities' => array(
                'create_posts' => false, 
            ),
            //'map_meta_cap' => true,
    	);
    	register_post_type( 'submittedform', $args );
    }
    add_action( 'init', 'custom_post_type', 0 );
    
    add_action('admin_enqueue_scripts', function(){
         wp_enqueue_style('Font-Awesome', get_template_directory_uri() . '/bower_components/font-awesome/css/font-awesome.min.css');
         wp_enqueue_style('MTM-Admin-CSS', get_template_directory_uri() . '/assets/css/admin.css');
    }); 
    
    add_action('add_meta_boxes', function(){
        add_meta_box('metabox_job_others', 'Others Settings', function($post){
            require 'includes/metaboxes/job/metabox-job-settings.phtml';
        }, 'job', 'side');
        add_meta_box('metabox_project_switch_frontendeditor', 'Edit More Settings', function($post){
            require 'includes/metaboxes/project/metabox-project-switch-frontendeditor.phtml';
        }, 'project', 'side');
        add_meta_box('metabox_project_settings', 'Other Settings', function($post){
            require 'includes/metaboxes/project/metabox-project-settings.phtml';
        }, 'project', 'normal'); 
        add_meta_box('metabox_project_logo', 'Project Logo', function($post){
            require 'includes/metaboxes/project/metabox-project-logo.phtml';
        }, 'project', 'side');
        add_meta_box('metabox_project_slider_image_small', 'Small Slider Image', function($post){
            require 'includes/metaboxes/project/metabox-project-slider-image-small.phtml';
        }, 'project', 'side');
        add_meta_box('metabox_project_slider_image', 'Homepage Slider Image', function($post){
            require 'includes/metaboxes/project/metabox-project-slider-image.phtml';
        }, 'project', 'side');
        add_meta_box('metabox_employee_details', 'Employee Details', function($post){
            require 'includes/metaboxes/employee/metabox-employee-details.phtml';
        }, 'employee', 'normal');
        add_meta_box('metabox_post_project', 'Link to Project', function($post){
            require 'includes/metaboxes/post/metabox-post-project.phtml';
        }, 'post', 'side');
        add_meta_box('metabox_map_project_logo', 'Map Project Logo', function($post){
            require 'includes/metaboxes/project/metabox-map-project-logo.phtml';
        }, 'project', 'side');
        add_meta_box('metabox_map_blurb', 'Map Blurb', function($post){
            require 'includes/metaboxes/project/metabox-map-blurb.phtml';
        }, 'project', 'normal');
        add_meta_box('metabox_featured_image_alignment', 'Featured Image Alignment', function($post){
            require 'includes/metaboxes/post/metabox-featured-image-alignment.phtml';
        }, 'post', 'side');
    });
    
    add_action('save_post', function($postId){
        switch(get_post_type($postId)){
            case 'job': {
                if(isset($_REQUEST['nonce_save_job_settings']) and wp_verify_nonce($_REQUEST['nonce_save_job_settings'], 'save_job_settings')){
                    update_post_meta($postId, 'job_category', $_REQUEST['job_category']);
                    update_post_meta($postId, 'apply_link', $_REQUEST['apply_link']);
                    update_post_meta($postId, 'job_location', $_REQUEST['job_location']);
                }
                break;
            }
            case 'project': {
                if(isset($_REQUEST['nonce_save_project_settings']) and wp_verify_nonce($_REQUEST['nonce_save_project_settings'], 'save_project_settings')){
                    update_post_meta($postId, 'project_location_longitude', $_REQUEST['project_location_longitude']);
                    update_post_meta($postId, 'project_location_latitude', $_REQUEST['project_location_latitude']);
                    update_post_meta($postId, 'project_address', $_REQUEST['project_address']);
                    update_post_meta($postId, 'project_sub_line', $_REQUEST['project_sub_line']);
                    update_post_meta($postId, 'project_homepage_slider_content', $_REQUEST['project_homepage_slider_content']);
                }
                if(isset($_REQUEST['nonce_save_project_logo']) and wp_verify_nonce($_REQUEST['nonce_save_project_logo'], 'save_project_logo')){
                    update_post_meta($postId, 'project_logo', $_REQUEST['project_logo']);
                }
                if(isset($_REQUEST['nonce_save_slider_image']) and wp_verify_nonce($_REQUEST['nonce_save_slider_image'], 'save_slider_image')){
                    update_post_meta($postId, 'silder_image_small', $_REQUEST['silder_image_small']);
                }
                if(isset($_REQUEST['nonce_save_slider_image2']) and wp_verify_nonce($_REQUEST['nonce_save_slider_image2'], 'save_slider_image2')){
                    update_post_meta($postId, 'slider_image', $_REQUEST['slider_image']);
                }
                if(isset($_REQUEST['nonce_save_map_project_logo']) and wp_verify_nonce($_REQUEST['nonce_save_map_project_logo'], 'save_map_project_logo')){
                    update_post_meta($postId, 'map_project_logo', $_REQUEST['map_project_logo']);
                }
                if(isset($_REQUEST['nonce_save_project_map_blurb']) and wp_verify_nonce($_REQUEST['nonce_save_project_map_blurb'], 'save_project_map_blurb')){
                    update_post_meta($postId, 'project_map_blurb', $_REQUEST['project_map_blurb']);
                }
                break;
            }
            case 'employee': {
                if(isset($_REQUEST['nonce_save_employee_details']) and wp_verify_nonce($_REQUEST['nonce_save_employee_details'], 'save_employee_details')){
                    update_post_meta($postId, 'qualification', $_REQUEST['qualification']);
                    update_post_meta($postId, 'email_address', $_REQUEST['email_address']);
                    update_post_meta($postId, 'facebook_profile_link', $_REQUEST['facebook_profile_link']);
                    update_post_meta($postId, 'twitter_profile_link', $_REQUEST['twitter_profile_link']);
                    update_post_meta($postId, 'linkedin_profile_link', $_REQUEST['linkedin_profile_link']);
                    update_post_meta($postId, 'googleplus_profile_link', $_REQUEST['googleplus_profile_link']);
                }
                break;
            }
            case 'post': {
                if(isset($_REQUEST['nonce_save_post_project']) and wp_verify_nonce($_REQUEST['nonce_save_post_project'], 'save_post_project')){
                    update_post_meta($postId, 'post_project', $_REQUEST['post_project']);
                }
                if(isset($_REQUEST['nonce_save_post_featured_image_align']) and wp_verify_nonce($_REQUEST['nonce_save_post_featured_image_align'], 'save_post_featured_image_align')){
                    update_post_meta($postId, 'image_horizontal_align', $_REQUEST['image_horizontal_align']);
                    update_post_meta($postId, 'image_vertical_align', $_REQUEST['image_vertical_align']);
                }
                break;
            }
        } 
    });
    
    add_filter('manage_job_posts_columns', function($columns){
        $columns = array(
    		'cb' => '<input type="checkbox" />',
            'date' => __('Date'),
            'title' => __('Title'),
            'custom-job-category' => 'Job Category',
            'custom-job-location' => 'Job Location'
    	);
    	return $columns; 
    });
    
    add_action('manage_job_posts_custom_column', function($column, $post_id){
        switch($column){
            case 'custom-job-category': {
                echo get_post_meta($post_id, 'job_category', true);
                break;
            }
            case 'custom-job-location': {
                echo get_post_meta($post_id, 'job_location', true);
                break;
            }
        }
    }, 10, 2);
    
    add_filter('manage_submittedform_posts_columns', function($columns){
        $columns = array(
    		'title' => __('First Name'),
            'custom-email-address' => 'Email Address',
            'custom-phone-number' => 'Phone Number',
            'date' => __('Date'),
    	);
    	return $columns; 
    });
    
    
    add_action('manage_submittedform_posts_custom_column', function($column, $post_id){
        switch($column){
            case 'custom-email-address': {
                echo get_post_meta($post_id, 'email_address', true);
                break;
            }
            case 'custom-phone-number': {
                echo get_post_meta($post_id, 'phone_number', true);
                break;
            }
        }
    }, 10, 2);
    
    
    
    