<?php

    /**
     * Template Name: Thank You Page
     **/
    get_header();
    the_post();
?>
<div class="body">
    <!--
    <section id="gen-page-hero-section">
        <div class="gen-page-hero-section-back setBackground" style="background-image: url(assets/images/common/gen-page-hero-section-back.jpg);">
                        
        </div>
    </section>
    -->
    <!-- End of <section id="gen-page-hero-section"> -->
    
    <section id="page-content-section">
        <div class="container" style="padding-top: 25px;">
            <?php the_content() ?>
            <br /><br />
        </div>
    </section>
    <!-- End of <section id="page-content-section"> -->
    
</div>

<?php get_footer() ?>