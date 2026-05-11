<?php
/**
 * Template Name: Admissions Page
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
            <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'page_label', true) ?: 'Join Us'; ?></p>
            <h1><?php the_title(); ?></h1>
            <p><?php echo get_post_meta(get_the_ID(), 'hero_subtitle', true) ?: 'Your journey to a rewarding career starts here. Learn about our enrollment process, requirements, and policies.'; ?></p>
        </div>
    </section>

    <!-- ADMISSIONS PROCESS -->
    <section class="section bg-white">
        <div class="container">
            <div class="section-header fade-up">
                <p class="section-label">How It Works</p>
                <h2 class="section-title">Admissions Process</h2>
                <p class="section-subtitle">Our simple three-step process ensures every student finds the right program
                    for their goals.</p>
            </div>
            <div class="steps">
                <div class="step fade-up stagger-1">
                    <div class="step-number">1</div>
                    <h3><?php echo get_post_meta(get_the_ID(), 'step_1_title', true) ?: 'Evaluation'; ?></h3>
                    <p><?php echo get_post_meta(get_the_ID(), 'step_1_desc', true) ?: "Submit your application for review. Admissions are on a rolling basis — there's no fixed deadline, so you can apply anytime."; ?></p>
                </div>
                <div class="step fade-up stagger-2">
                    <div class="step-number">2</div>
                    <h3><?php echo get_post_meta(get_the_ID(), 'step_2_title', true) ?: 'Interview'; ?></h3>
                    <p><?php echo get_post_meta(get_the_ID(), 'step_2_desc', true) ?: 'Meet with our admissions team for an interview that assesses your interest, motivation, and leadership potential in the culinary field.'; ?></p>
                </div>
                <div class="step fade-up stagger-3">
                    <div class="step-number">3</div>
                    <h3><?php echo get_post_meta(get_the_ID(), 'step_3_title', true) ?: 'Decision'; ?></h3>
                    <p><?php echo get_post_meta(get_the_ID(), 'step_3_desc', true) ?: "You'll receive one of three outcomes: Accepted, Waitlisted, or Not Admitted. Accepted students can proceed directly to enrollment."; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- REQUIREMENTS -->
    <section class="section bg-cream">
        <div class="container">
            <div class="section-header fade-up">
                <p class="section-label">What You'll Need</p>
                <h2 class="section-title">Requirements</h2>
                <p class="section-subtitle">Please prepare the following documents for your application.</p>
            </div>
            <div class="fade-up">
                <?php 
                if ( ! empty( get_the_content() ) ) {
                    the_content();
                } else {
                ?>
                    <ul class="requirements-list">
                        <li>Completed Application Form</li>
                        <li>2x2 Photo (4 copies)</li>
                        <li>1x1 Photo (4 copies)</li>
                        <li>Passport-size Photo (4 copies)</li>
                        <li>Photocopy of Diploma or Transcript of Records (TOR)</li>
                        <li>PSA Birth Certificate</li>
                        <li>Long Brown Envelope</li>
                    </ul>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- POLICIES -->
    <section class="section bg-white">
        <div class="container">
            <div class="split">
                <div class="split-text fade-up">
                    <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'policy_label', true) ?: 'Enrollment Policies'; ?></p>
                    <h2><?php echo get_post_meta(get_the_ID(), 'policy_title', true) ?: 'Tuition &amp; Fees'; ?></h2>
                    <?php echo apply_filters('the_content', get_post_meta(get_the_ID(), 'policy_content', true)); ?>
                    <?php if ( empty(get_post_meta(get_the_ID(), 'policy_content', true)) ) : ?>
                        <p>A 60% tuition fee collection is required upon enrollment. The remaining 40% is payable within the term according to the agreed payment schedule.</p>
                        <p>For private sector applicants, a reservation fee is required to secure your slot. This fee is non-refundable but will be deducted from your total tuition upon enrollment.</p>
                    <?php endif; ?>
                    <p style="margin-top: 24px;">
                        <a href="<?php echo esc_url( home_url( '/rates' ) ); ?>" class="btn btn-primary">View Rates &amp; Tuition</a>
                    </p>
                </div>
                <div class="split-image fade-up stagger-2">
                    <?php 
                    $policy_img = home_culinary_get_image_url(get_the_ID(), 'policy_image') ?: 'https://placehold.co/1200x800/eeeeee/333333?text=No+Image';
                    ?>
                    <img src="<?php echo esc_url($policy_img); ?>" alt="Students learning" class="hero-img-md" />
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="quote-section bg-cream">
        <div class="container fade-up">
            <blockquote class="text-teal" style="color: #0a3428;">
                <?php echo get_post_meta(get_the_ID(), 'cta_quote', true) ?: '"Every great chef started with a single step. Take yours today."'; ?>
            </blockquote>
            <div style="margin-top: 40px;">
                <a href="<?php echo esc_url( home_url( '/enroll-now' ) ); ?>" class="btn btn-outline">Apply Now</a>
            </div>
        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>
