<?php
/**
 * Template Name: Rates Page
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

    <!-- HERO -->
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
            <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'page_label', true) ?: 'Updated for 2024'; ?></p>
            <h1><?php echo get_post_meta(get_the_ID(), 'hero_title', true) ?: 'Rates & Tuition Fees'; ?></h1>
            <p><?php echo get_post_meta(get_the_ID(), 'hero_subtitle', true) ?: 'Transparent pricing for all our programs — invest in your future with confidence.'; ?></p>
        </div>
    </section>

    <!-- REGULAR PROGRAMS -->
    <section class="section bg-white">
        <div class="container">
            <div class="section-header fade-up">
                <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'programs_label', true) ?: 'TESDA-Accredited'; ?></p>
                <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'programs_title', true) ?: 'Regular Programs'; ?></h2>
            </div>
            <div class="rates-table fade-up">
                <?php
                $courses = get_posts(array(
                    'post_type' => 'course',
                    'posts_per_page' => -1,
                    'orderby' => 'menu_order',
                    'order' => 'ASC'
                ));

                foreach ($courses as $post) : setup_postdata($post); ?>
                    <div class="rate-card">
                        <div class="rate-card-image">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail('medium_large'); ?>
                            <?php else : ?>
                                <img src="https://placehold.co/1200x800/eeeeee/333333?text=No+Image" alt="<?php the_title_attribute(); ?>" />
                            <?php endif; ?>
                        </div>
                        <div class="rate-card-content">
                            <div class="rate-card-header">
                                <h3><?php the_title(); ?></h3>
                                <span class="rate-badge"><?php echo get_post_meta(get_the_ID(), 'certification_level', true) ?: 'Certificate Program'; ?></span>
                            </div>
                            <div class="rate-card-price">
                                <span class="price-label">Tuition Fee</span>
                                <span class="price-amount"><?php echo get_post_meta(get_the_ID(), 'tuition_fee', true) ?: '₱0'; ?></span>
                            </div>
                            <div class="rate-card-details">
                                <div class="rate-detail"><span>Schedule</span><span><?php echo get_post_meta(get_the_ID(), 'schedule', true) ?: 'Contact us'; ?></span></div>
                                <div class="rate-detail"><span>Duration</span><span><?php echo get_post_meta(get_the_ID(), 'duration', true) ?: 'Contact us'; ?></span></div>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="btn btn-outline"
                                style="width:100%;text-align:center;">View Program</a>
                        </div>
                    </div>
                <?php endforeach; wp_reset_postdata(); ?>
            </div>
        </div>
    </section>

    <!-- SHORT COURSES -->
    <section class="section bg-cream">
        <div class="container">
            <div class="section-header fade-up">
                <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'sc_label', true) ?: 'Continuing Education'; ?></p>
                <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'sc_title', true) ?: 'Short Courses'; ?></h2>
            </div>
            <div class="rates-table fade-up">
                <?php
                $short_courses = get_posts(array(
                    'post_type' => 'short_course',
                    'posts_per_page' => -1,
                    'orderby' => 'menu_order',
                    'order' => 'ASC'
                ));

                foreach ($short_courses as $post) : setup_postdata($post); ?>
                    <div class="rate-card">
                        <div class="rate-card-image">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail('medium_large'); ?>
                            <?php else : ?>
                                <img src="https://placehold.co/1200x800/eeeeee/333333?text=No+Image" alt="<?php the_title_attribute(); ?>" />
                            <?php endif; ?>
                        </div>
                        <div class="rate-card-content">
                            <div class="rate-card-header">
                                <h3><?php the_title(); ?></h3>
                            </div>
                            <div class="rate-card-price">
                                <span class="price-label">Tuition Fee</span>
                                <span class="price-amount"><?php echo get_post_meta(get_the_ID(), 'tuition_fee', true) ?: '₱0'; ?></span>
                            </div>
                            <div class="rate-card-details">
                                <div class="rate-detail"><span>Schedule</span><span><?php echo get_post_meta(get_the_ID(), 'schedule', true) ?: 'Monday to Friday'; ?></span></div>
                                <div class="rate-detail"><span>Duration</span><span><?php echo get_post_meta(get_the_ID(), 'duration', true) ?: '5 days'; ?></span></div>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="btn btn-outline"
                                style="width:100%;text-align:center;">View Program</a>
                        </div>
                    </div>
                <?php endforeach; wp_reset_postdata(); ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section bg-white text-center" style="padding: 80px 0;">
        <div class="container fade-up">
            <p class="section-label" style="color: #b57e0f;"><?php echo get_post_meta(get_the_ID(), 'cta_label', true) ?: 'Ready to Enroll?'; ?></p>
            <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'cta_title', true) ?: 'Take the First Step'; ?></h2>
            <p class="section-subtitle"><?php echo get_post_meta(get_the_ID(), 'cta_subtitle', true) ?: 'Contact our admissions team to learn more about payment plans, scholarships, and available schedules.'; ?></p>
            <a href="<?php echo esc_url( home_url( '/enroll-now' ) ); ?>" class="btn btn-primary">Enroll Now</a>
        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>
