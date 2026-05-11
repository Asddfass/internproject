<?php
/**
 * The template for displaying the blog posts index (home.php)
 *
 * @package home-culinary
 */
get_header(); ?>

    <!-- HERO -->
    <section class="hero hero-page">
        <div class="hero-bg active" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/about-kitchen.jpg'); background-position: center;"></div>
        <div class="hero-content">
            <p class="section-label">News & Updates</p>
            <h1><?php single_post_title(); ?></h1>
            <p>Stay up to date with the latest stories, recipes, and news from Home Culinary & Technical School.</p>
        </div>
    </section>

    <!-- POSTS GRID -->
    <section class="section bg-white">
        <div class="container">
            <div class="card-grid">
                <?php if ( have_posts() ) : $i = 1; ?>
                    <?php while ( have_posts() ) : the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="card card-link fade-up stagger-<?php echo $i; ?>">
                            <div class="card-image">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail('medium_large'); ?>
                                <?php else : ?>
                                    <img src="https://placehold.co/1200x800/eeeeee/333333?text=<?php echo urlencode(get_the_title()); ?>" alt="<?php the_title_attribute(); ?>" />
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <span class="card-tag">
                                    <?php 
                                    $categories = get_the_category();
                                    if ( ! empty( $categories ) ) {
                                        echo esc_html( $categories[0]->name );
                                    } else {
                                        echo 'Article';
                                    }
                                    ?>
                                </span>
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
                                <span style="display:block; margin-top:16px; font-size:14px; color:#666; font-family:'Bahnschrift', sans-serif;">
                                    <?php echo get_the_date(); ?>
                                </span>
                            </div>
                        </a>
                        <?php $i++; if ($i > 6) $i = 1; ?>
                    <?php endwhile; ?>
                <?php else : ?>
                    <p style="text-align: center; width: 100%;"><?php esc_html_e( 'No posts found.', 'home-culinary' ); ?></p>
                <?php endif; ?>
            </div>
            
            <?php 
            the_posts_navigation( array(
                'prev_text' => '← Older Posts',
                'next_text' => 'Newer Posts →',
                'class'     => 'pagination-links'
            ) ); 
            ?>
        </div>
    </section>

<?php get_footer(); ?>
