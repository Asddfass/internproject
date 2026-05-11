<?php
/**
 * Template Name: Host Your Event
 * 
 * @package home-culinary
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
            <p class="section-label">The Social Manila Studio</p>
            <h1>Host Your Event at<br>The Social Manila Studio</h1>
            <p>A versatile and modern space designed to bring your vision to life.</p>
        </div>
    </section>

    <!-- VENUE INFO + PERFECT FOR -->
    <section class="section bg-white">
        <div class="container">
            <div class="split">
                <div class="split-text fade-up">
                    <p class="section-label">The Venue</p>
                    <h2>A Space That Feels Like Home</h2>
                    <p>A warm, open venue perfect for culinary pop-ups, celebrations, intimate gatherings, workshops,
                        and team-building events.</p>
                    <p>Enjoy a flexible space that feels homey yet professional — ideal for food lovers, creatives,
                        and small groups.</p>
                    <div style="margin-top: 32px;">
                        <a href="https://www.instagram.com/homeculinaryph" class="btn btn-primary" target="_blank"
                            rel="noopener">Inquire About Booking</a>
                    </div>
                </div>
                <div class="fade-up stagger-2">
                    <div class="perfect-for-card">
                        <h3>Perfect For:</h3>
                        <ul>
                            <li>Private dinners & pop-up restaurants</li>
                            <li>Culinary demonstrations</li>
                            <li>Workshops & classes</li>
                            <li>Birthdays and celebrations</li>
                            <li>Team-building events</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STUDIO GALLERY -->
    <section class="section bg-cream">
        <div class="container">
            <div class="section-header fade-up">
                <p class="section-label">Explore the Space</p>
                <h2 class="section-title">The Studio</h2>
                <p class="section-subtitle">A modern venue within our campus that combines culinary expertise with event
                    hosting — giving your guests a truly unique experience.</p>
            </div>
            <div class="studio-gallery fade-up">
                <?php for ( $i = 1; $i <= 6; $i++ ) : 
                    $gallery_img = home_culinary_get_image_url(get_the_ID(), 'gallery_image_' . $i);
                    if (!$gallery_img) {
                        $gallery_img = 'https://placehold.co/1200x800/eeeeee/333333?text=No+Image';
                    }
                ?>
                <div class="studio-gallery-item">
                    <img src="<?php echo esc_url($gallery_img); ?>"
                        alt="Studio Gallery Image <?php echo $i; ?>" />
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- BOOKING CTA -->
    <section class="section bg-white text-center">
        <div class="container fade-up">
            <p class="section-label">Ready to Book?</p>
            <h2 class="section-title">Create Unforgettable Moments</h2>
            <p class="section-subtitle">Whether it's an intimate dinner for ten or a team-building event for fifty,
                The Social Manila Studio is the perfect canvas for your vision.</p>
            <div style="margin-top: 32px; display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                <a href="https://www.instagram.com/homeculinaryph" class="btn btn-primary" target="_blank"
                    rel="noopener">Inquire About Booking</a>
            </div>
        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>
