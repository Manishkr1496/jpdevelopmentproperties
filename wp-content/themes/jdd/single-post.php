<?php
    get_header();
    the_post();
?>

<div class="body">
    <section id="news-and-updates-inner-hero-section">
        <div class="news-and-updates-section-back setBackground" style="background-image: url(<?php echo wp_get_attachment_image_url(get_post_thumbnail_id(), 'full') ?>);"></div>
    </section>
    <!-- End of <section id="news-and-updates-inner-hero-section"> -->
    
    <section id="news-and-updates-details-section">
        <div class="container">
            <div class="news-and-updates-details-box" style="max-width: 768px; margin: 0 auto;">
                <div class="sectionHeading">
                    <h1 class="fontWeightRobotoNormal">
                        <?php the_title() ?>
                    </h1>
                </div>
                <div class="post-meta fontWeightOpenSansNormal color212121">
                    <?php the_date('F d, Y') ?>
                </div>
                <div class="fontWeightOpenSansLight fsize16 desc">
                    <?php the_content() ?>
                </div>
                <a href="<?php if(isset($_REQUEST['backurl'])){ echo urldecode($_REQUEST['backurl']); }else{ echo home_url("/news-and-updates/"); } ?>" class="fontWeightRobotoLight fsize16 back-to-news-and-updates-link"><i class="fa fa-long-arrow-left"></i> Back To News &amp; Updates</a>
            </div>
        </div>
    </section>
    <!-- End of <section id="news-and-updates-details-section"> -->
    
</div>

<?php get_footer(); ?>