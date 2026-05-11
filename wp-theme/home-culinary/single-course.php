<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

    <section class="hero hero-page">
        <?php 
        $has_images = false;
        // Priority: ACF hero_image_1 -> Featured Image
        $img1 = home_culinary_get_image_url(get_the_ID(), 'hero_image_1') ?: get_the_post_thumbnail_url(get_the_ID(), 'full');
        if ($img1) {
            $has_images = true;
            echo '<div class="hero-bg active" style="background-image: url(\'' . esc_url($img1) . '\');"></div>';
        }
        // Loop through slots 2 to 5
        for ($i = 2; $i <= 5; $i++) {
            $img = home_culinary_get_image_url(get_the_ID(), 'hero_image_' . $i);
            if ($img) {
                $active_class = (!$has_images) ? ' active' : '';
                echo '<div class="hero-bg' . $active_class . '" style="background-image: url(\'' . esc_url($img) . '\');"></div>';
                $has_images = true;
            }
        }
        // Fallback
        if (!$has_images) {
            echo '<div class="hero-bg active" style="background-image: url(\'https://placehold.co/1200x800/eeeeee/333333?text=No+Image\');"></div>';
        }
        ?>
        <div class="hero-content">
            <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'certification_level', true) ?: 'Certificate Program'; ?></p>
            <h1><?php the_title(); ?></h1>
        </div>
    </section>

    <section class="course-detail bg-white">
        <div class="container">
            <div class="course-detail-grid">
                <div class="course-detail-body fade-up">
                    <?php the_content(); ?>

                    <div style="margin-top: 48px;">
                        <a href="<?php echo esc_url( home_url( '/courses' ) ); ?>" class="btn btn-outline">← Back to All Courses</a>
                    </div>
                </div>

                <div class="course-sidebar fade-up stagger-2">
                    <span class="price-label">Tuition Fee (PHP)</span>
                    <span class="price-amount"><?php echo get_post_meta(get_the_ID(), 'tuition_fee', true) ?: '₱0'; ?></span>
                    
                    <div class="sidebar-detail">
                        <span>Schedule</span>
                        <span><?php echo get_post_meta(get_the_ID(), 'schedule', true) ?: 'Contact us for details'; ?></span>
                    </div>
                    
                    <div class="sidebar-detail">
                        <span>Duration</span>
                        <span><?php echo get_post_meta(get_the_ID(), 'duration', true) ?: 'Contact us for details'; ?></span>
                    </div>
                    
                    <div class="sidebar-detail">
                        <span>Certification</span>
                        <span><?php echo get_post_meta(get_the_ID(), 'certification_level', true) ?: 'Certificate'; ?></span>
                    </div>

                    <a href="<?php echo esc_url( home_url( '/enroll-now' ) ); ?>" class="btn btn-primary" style="margin-top: 16px;">Enroll Now</a>
                    <a href="<?php echo esc_url( home_url( '/rates' ) ); ?>" class="btn btn-outline" style="margin-top: 12px;">View All Rates</a>
                </div>
            </div>
        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>
