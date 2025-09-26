<?php
    get_header();
    $categoryId = $wp_query->get_queried_object_id();
?>

<div class="body">
    <section id="news-and-updates-filter-section">
        <div class="container">
            <ul class="filter-list-box">
                <li>
                    <a href="<?php echo home_url("/news-and-updates/") ?>" class="fontWeightRobotoLight">All</a>
                </li>
                <?php
                    $cats = get_terms(array('exclude' => array(1)));
                    if(count($cats) > 0):
                        foreach($cats as $cat):
                ?>
                <li>
                    <a href="<?php echo get_term_link($cat) ?>" class="<?php if($categoryId == $cat->term_id): ?>active <?php endif; ?>fontWeightRobotoLight"><?php echo $cat->name ?></a>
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
                    <?php echo get_term($categoryId)->name ?>
                </h1>
            </div>
            <br />
            <?php
                $paged = (isset($_REQUEST['page']) ? $_REQUEST['page'] : 1);
                query_posts(array(
                    'posts_per_page' => 8,
                    'paged' => $paged,
                    'cat' => $categoryId
                ));
                $totalPosts = $wp_query->found_posts;
                $totalPages = ceil($totalPosts / 8);
                $backURL = get_term_link(get_term($categoryId)).($paged != 1 ? '?page='.$paged : '');
                if(have_posts()):
            ?>
            <ul class="news-and-updates-list-box">
                <?php while(have_posts()): the_post(); ?>
                <li>
                    <div class="news-and-updates-item-box">
                        <a href="<?php echo get_permalink().'?backurl='.urlencode($backURL) ?>">
                            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" class="setBackground news-image-box" style="background-image: url(<?php echo wp_get_attachment_image_url(get_post_thumbnail_id(), 'full') ?>);" alt="" />
                        </a>
                        <a href="<?php echo get_permalink().'?backurl='.urlencode($backURL) ?>" class="fontWeightRobotoLight title">
                            <?php the_title() ?>
                        </a>
                        <div class="fontWeightRobotoLight desc">
                            <?php
                                $content = strip_tags(get_the_content());
                                echo (strlen($content) > 400 ? substr($content, 0, 400).' ...' : $content);
                            ?>
                        </div>
                        <a href="<?php echo get_permalink().'?backurl='.urlencode($backURL) ?>" class="fontWeightRobotoLight read-more-link">Read More <i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </li>
                <?php endwhile; ?>
            </ul>
            <div class="text-center">
                <ul class="pagination-list-box">
                    <li>
                        <a <?php if($paged == 1): ?>class="active"<?php endif; ?> href="<?php echo get_term_link(get_term($categoryId)) ?>" class="fontWeightRobotoNormal">1</a>
                    </li>
                    <?php for($pagecounter = 2; $pagecounter <= $totalPages; $pagecounter++): ?>
                    <li>
                        <a <?php if($paged == $pagecounter): ?>class="active"<?php endif; ?> href="<?php echo get_term_link(get_term($categoryId)).'?page='.$pagecounter ?>" class="fontWeightRobotoNormal">2</a>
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