<?php
/**
 * The template for displaying all single posts (single.php)
 *
 * @package home-culinary
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

    <!-- HERO -->
    <section class="hero hero-page" style="min-height: 40vh; padding-top: 150px;">
        <?php if ( has_post_thumbnail() ) : ?>
            <div class="hero-bg active" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>');"></div>
        <?php else : ?>
            <div class="hero-bg active" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/about-kitchen.jpg');"></div>
        <?php endif; ?>
        
        <div class="hero-content">
            <p class="section-label">
                <?php 
                $categories = get_the_category();
                if ( ! empty( $categories ) ) {
                    echo esc_html( $categories[0]->name );
                } else {
                    echo 'Article';
                }
                ?>
            </p>
            <h1><?php the_title(); ?></h1>
            <p style="font-family:'Bahnschrift', sans-serif; font-size: 16px; margin-top: 10px;">By <?php the_author(); ?> on <?php echo get_the_date(); ?></p>
        </div>
    </section>

    <!-- CONTENT -->
    <section class="section bg-white" style="padding-top: 60px; padding-bottom: 80px;">
        <div class="container fade-up" style="max-width: 800px; margin: 0 auto;">
            <div class="post-content split-text" style="font-size: 1.1rem; line-height: 1.8;">
                <?php the_content(); ?>
            </div>
            
            <div style="margin-top: 60px; text-align: center; border-top: 1px solid #eee; padding-top: 40px;">
                <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="btn btn-outline">← Back to Blog</a>
            </div>
        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>
