<?php
/**
 * Template Name: Home Page
 */
get_header(); ?>

  <!-- ==================== HERO ==================== -->
  <section class="hero" id="hero">
    <?php 
    // Dynamically loop through 5 potential hero images from ACF
    $has_images = false;
    for ($i = 1; $i <= 5; $i++) {
        $img = home_culinary_get_image_url(get_the_ID(), 'hero_image_' . $i);
        if ($img) {
            $has_images = true;
            // The first image gets the 'active' class
            $active_class = ($i === 1) ? ' active' : '';
            echo '<div class="hero-bg' . $active_class . '" style="background-image: url(\'' . esc_url($img) . '\');"></div>';
        }
    }

    // Fallback if no images are logged in ACF
    if (!$has_images) {
        echo '<div class="hero-bg active" style="background-image: url(\'https://placehold.co/1200x800/eeeeee/333333?text=No+Image\');"></div>';
    }
    ?>
    
    <div class="hero-content">
      <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'hero_label', true) ?: 'An avenue for continuing education'; ?></p>
      <h1><?php echo get_post_meta(get_the_ID(), 'hero_title', true) ?: 'Real skills for real world industries begin at Home.'; ?></h1>
      <p><?php echo get_post_meta(get_the_ID(), 'hero_subtitle', true) ?: 'TESDA-accredited programs in Culinary Arts, Pastry, Barista, and more — designed for career starters, professionals, and food lovers alike.'; ?></p>
      <a href="<?php echo esc_url( home_url( '/courses' ) ); ?>" class="btn btn-outline-white">View Courses</a>
    </div>
  </section>

  <!-- Wave divider — organic transition from hero to content -->
  <div class="wave-divider">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,40 C360,80 720,0 1080,40 C1260,60 1380,50 1440,40 L1440,80 L0,80 Z" fill="#ffffff" />
    </svg>
  </div>

  <!-- ==================== TESDA PROGRAMS ==================== -->
  <section class="section bg-white" id="programs">
    <div class="container">
      <div class="section-header fade-up">
        <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'courses_label', true) ?: 'TESDA-Accredited Programs'; ?></p>
        <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'courses_title', true) ?: 'Build Your Future in the Culinary Industry'; ?></h2>
        <p class="section-subtitle"><?php echo get_post_meta(get_the_ID(), 'courses_subtitle', true) ?: 'Comprehensive training programs that prepare you with the proficiency and technical skills needed for real-world success.'; ?></p>
      </div>
      <div class="card-grid">
        <?php
        $courses = get_posts(array(
            'post_type' => 'course',
            'posts_per_page' => 6,
            'orderby' => 'menu_order',
            'order' => 'ASC'
        ));

        $i = 1;
        foreach ($courses as $post) : setup_postdata($post); ?>
            <a href="<?php the_permalink(); ?>" class="card card-link fade-up stagger-<?php echo $i; ?>">
                <div class="card-image">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail('medium_large'); ?>
                    <?php else : ?>
                        <img src="https://placehold.co/1200x800/eeeeee/333333?text=No+Image" alt="<?php the_title_attribute(); ?>" />
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <span class="card-tag"><?php echo get_post_meta(get_the_ID(), 'certification_level', true) ?: 'NC II Certification'; ?></span>
                    <h3><?php the_title(); ?></h3>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                </div>
            </a>
        <?php $i++; endforeach; wp_reset_postdata(); ?>
      </div>
    </div>
  </section>
    </div>
  </section>

  <!-- ==================== SHORT COURSES ==================== -->
  <section class="section bg-cream" id="short-courses">
    <div class="container">
      <div class="section-header fade-up">
        <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'short_courses_label', true) ?: 'Short Courses'; ?></p>
        <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'short_courses_title', true) ?: 'Explore Your Passion'; ?></h2>
        <p class="section-subtitle"><?php echo get_post_meta(get_the_ID(), 'short_courses_subtitle', true) ?: '5-day immersive courses in diverse cuisines — perfect for food lovers and aspiring chefs looking to sharpen specific skills.'; ?></p>
      </div>
      <div class="card-grid">
        <?php
        $short_courses = get_posts(array(
            'post_type' => 'short_course',
            'posts_per_page' => 6,
            'orderby' => 'menu_order',
            'order' => 'ASC'
        ));

        $i = 1;
        foreach ($short_courses as $post) : setup_postdata($post); ?>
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
                    <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                </div>
            </a>
        <?php $i++; endforeach; wp_reset_postdata(); ?>
      </div>
      <div class="text-center fade-up" style="margin-top: 48px;">
        <a href="<?php echo esc_url( home_url( '/short-courses' ) ); ?>" class="btn btn-outline">View All Short Courses</a>
      </div>
    </div>
  </section>

  <!-- ==================== VISION / QUOTE ==================== -->
  <section class="quote-section bg-teal" id="vision">
    <div class="container fade-up">
      <blockquote class="text-white">
        <?php echo get_post_meta(get_the_ID(), 'vision_quote', true) ?: '"Practical, welcoming, career-ready. At Home Culinary, we believe real learning happens through experience — from day one, students work hands-on with expert faculty, gaining the proficiency and character needed to thrive in the culinary and hospitality industries."'; ?>
      </blockquote>
    </div>
  </section>

  <!-- ==================== TESTIMONIALS ==================== -->
  <section class="section bg-white" id="testimonials">
    <div class="container">
      <div class="section-header fade-up">
        <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'testimonials_label', true) ?: 'Student Stories'; ?></p>
        <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'testimonials_title', true) ?: 'Hear From Our Graduates'; ?></h2>
      </div>
      <div class="testimonial-grid">
        <?php
        $testimonials = get_posts(array(
            'post_type' => 'testimonial',
            'posts_per_page' => -1,
            'orderby' => 'menu_order',
            'order' => 'ASC'
        ));

        $i = 1;
        foreach ($testimonials as $post) : setup_postdata($post); ?>
            <div class="testimonial fade-up stagger-<?php echo $i; ?>">
                <?php the_content(); ?>
                <span class="testimonial-author"><?php the_title(); ?></span>
            </div>
        <?php $i++; endforeach; wp_reset_postdata(); ?>
        
        <?php if ( empty($testimonials) ) : ?>
            <div class="testimonial fade-up stagger-1">
              <p>"Home Culinary gave me the flexible schedule I needed while still providing a comprehensive curriculum. The
                hands-on experience from day one made all the difference in my career."</p>
              <span class="testimonial-author">Beverly Yambao</span>
            </div>
            <div class="testimonial fade-up stagger-2">
              <p>"The training at Home Culinary was practical and industry-focused. With the support of expert faculty and
                real kitchen experience, I was able to achieve my goals faster than I imagined."</p>
              <span class="testimonial-author">Ralen Dave Roxas</span>
            </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ==================== CTA BANNER ==================== -->
  <section class="section bg-cream text-center" id="cta">
    <div class="container fade-up">
      <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'cta_label', true) ?: 'Start Your Journey'; ?></p>
      <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'cta_title', true) ?: 'Ready to Build Real Skills?'; ?></h2>
      <p class="section-subtitle"><?php echo get_post_meta(get_the_ID(), 'cta_subtitle', true) ?: 'Enroll in our TESDA-accredited programs and take the first step toward a rewarding career in culinary arts and hospitality.'; ?></p>
      <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
        <a href="<?php echo esc_url( home_url( '/admissions' ) ); ?>" class="btn btn-outline">Learn About Admissions</a>
        <a href="<?php echo esc_url( home_url( '/enroll-now' ) ); ?>" class="btn btn-primary">Enroll Now</a>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
