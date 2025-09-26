<?php
    get_header();
?>

<div class="body">
    <section id="news-and-updates-filter-section">
        <div class="container">
            <ul class="filter-list-box">
                <li>
                    <a href="<?php echo home_url("/news-and-updates/") ?>" class="active fontWeightRobotoLight">All</a>
                </li>
                <?php
                    $cats = get_terms(array('exclude' => array(1)));
                    if(count($cats) > 0):
                        foreach($cats as $cat):
                ?>
                <li>
                    <a href="<?php echo get_term_link($cat) ?>" class="fontWeightRobotoLight"><?php echo $cat->name ?></a>
                </li>
                <?php
                        endforeach;
                    endif;
                ?>
            </ul>
        </div>
    </section>    
    <!-- End of <section id="news-and-updates-filter-section"> -->
    
    <section id="news-and-updates-list-section">
        <div class="container">
            <div class="sectionHeading text-center">
                <h1 class="color212121 fontWeightRalewayLight">
                    News &amp; Updates
                </h1>
            </div>
            <br />
            <?php
                $totalRecords = $wpdb->get_var("select count(*) from wp_posts where post_type = 'post' and post_status = 'publish'");
                $totalPages = ceil($totalRecords / 8);
                $currentPage = (isset($_REQUEST['pg']) ? $_REQUEST['pg'] : 1);
                $posts = get_posts(array(
                    'post_type' => 'post',
                    'post_status' => 'publish',
                    'posts_per_page' => 8,
                    'paged' => $currentPage
                ));
                if(count($posts) > 0):
            ?>
            <ul class="news-and-updates-list-box">
                <?php foreach($posts as $post): ?>
                <li>
                    <div class="news-and-updates-item-box">
                        <a href="<?php echo get_permalink($post->ID) ?>">
                            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="setBackground news-image-box" style="background-image: url(<?php echo wp_get_attachment_image_url(get_post_thumbnail_id($post->ID), 'full') ?>);" alt="" />
                        </a>
                        <a href="<?php echo get_permalink($post->ID) ?>" class="fontWeightRobotoLight title">
                            <?php echo $post->post_title ?>
                        </a>
                        <div class="fontWeightRobotoLight desc">
                            <?php
                                $content = strip_tags($post->post_content);
                                echo (strlen($content) > 400 ? substr($content, 0, 400).' ...' : $content);
                            ?>
                        </div>
                        <a href="<?php echo get_permalink($post->ID) ?>" class="fontWeightRobotoLight read-more-link">Read More <i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
            <div class="text-center">
                <ul class="pagination-list-box">
                    <li>
                        <a <?php if($currentPage == 1): ?>class="active"<?php endif; ?> href="<?php echo home_url("/news-and-updates/");  ?>" class="fontWeightRobotoNormal">1</a>
                    </li>
                    <?php for($pagecounter = 2; $pagecounter <= $totalPages; $pagecounter++): ?>
                    <li>
                        <a <?php if($currentPage == $pagecounter): ?>class="active"<?php endif; ?> href="<?php echo home_url("/news-and-updates/").'?pg='.$pagecounter ?>" class="fontWeightRobotoNormal"><?php echo $pagecounter ?></a>
                    </li>
                    <?php endfor; ?>
                    <!--
                    <li>
                        <a  href="#" class="fontWeightRobotoNormal" style="color: #D1B76C;"><i class="fa fa-angle-right"></i></a>
                    </li>
                    -->
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </section> 
    <!-- End of <section id="news-and-updates-list-section"> -->
    
</div>

<?php get_footer(); ?>    