<?php
/**
 * Template Name: Short Courses Page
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
            <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'page_label', true) ?: 'Continuing Education'; ?></p>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
            <?php if ( empty(get_the_content()) ) : ?>
                <p>5-day immersive courses in diverse cuisines — perfect for food lovers and aspiring chefs looking to sharpen specific skills.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- SHORT COURSES -->
    <section class="section bg-white">
        <div class="container">
            <div class="section-header fade-up">
                <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'listing_label', true) ?: 'Explore Your Passion'; ?></p>
                <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'listing_title', true) ?: 'Our Short Course Offerings'; ?></h2>
                <p class="section-subtitle"><?php echo get_post_meta(get_the_ID(), 'listing_subtitle', true) ?: 'Each course runs Monday through Friday and provides hands-on training with expert instructors in our professional kitchen facilities.'; ?></p>
            </div>
            <div class="card-grid">
                <?php 
                $sc_query = new WP_Query(array(
                    'post_type' => 'short_course',
                    'posts_per_page' => -1,
                    'orderby' => 'menu_order',
                    'order' => 'ASC'
                ));
                if ( $sc_query->have_posts() ) : $i = 1; ?>
                    <?php while ( $sc_query->have_posts() ) : $sc_query->the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="card card-link fade-up stagger-<?php echo $i; ?>">
                            <div class="card-image">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail('medium_large'); ?>
                                <?php else : ?>
                                    <img src="https://placehold.co/1200x800/eeeeee/333333?text=No+Image" alt="<?php the_title_attribute(); ?>" />
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <span class="card-tag">Short Course</span>
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
                            </div>
                        </a>
                        <?php $i++; if ($i > 6) $i = 1; ?>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <p><?php esc_html_e( 'No short courses found.', 'home-culinary' ); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section bg-cream text-center">
        <div class="container fade-up">
            <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'cta_label', true) ?: 'Ready to Start?'; ?></p>
            <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'cta_title', true) ?: 'Explore Your Culinary Passion'; ?></h2>
            <p class="section-subtitle"><?php echo get_post_meta(get_the_ID(), 'cta_subtitle', true) ?: 'Our short courses are perfect for anyone looking to develop new skills in a fun, hands-on environment. No prior experience required.'; ?></p>
            <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo esc_url( home_url( '/rates' ) ); ?>" class="btn btn-outline">View All Rates</a>
                <a href="<?php echo esc_url( home_url( '/enroll-now' ) ); ?>" class="btn btn-primary">Enroll Now</a>
            </div>
        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>
