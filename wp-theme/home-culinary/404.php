<?php
/**
 * 404 Error Page
 * 
 * Displays a branded "page not found" message with links back to
 * the main site sections. WordPress automatically uses this template
 * when a requested page/post doesn't exist.
 *
 * @package Home_Culinary
 */
get_header(); ?>

<!-- 404-specific inline styles (only loaded on this page) -->
<style>
    /* Full-viewport centered layout for the error page */
    .error-page {
        min-height: 60vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 120px 24px 80px;
        position: relative;
        overflow: hidden;
    }

    /* Dark background matching hero sections for uniform navbar */
    .error-page::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at center, #115340 0%, #0A3428 100%);
        z-index: 0;
    }

    .error-inner {
        position: relative;
        z-index: 1;
        max-width: 600px;
    }

    /* Big "404" number with gradient text */
    .error-code {
        font-family: var(--font-heading);
        font-size: clamp(6rem, 18vw, 12rem);
        font-weight: 700;
        line-height: 1;
        margin-bottom: 16px;
        background: linear-gradient(135deg, var(--gold) 0%, #fff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: float-bob 3s ease-in-out infinite;
    }

    .error-inner h1 {
        font-family: var(--font-heading);
        font-size: clamp(1.4rem, 3vw, 2rem);
        color: var(--white);
        margin-bottom: 16px;
        font-weight: 500;
    }

    .error-inner p {
        font-size: 1.05rem;
        color: rgba(255,255,255,0.8);
        line-height: 1.7;
        margin-bottom: 36px;
        max-width: 480px;
        margin-left: auto;
        margin-right: auto;
    }

    .error-actions {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .error-actions .btn-outline {
        border-color: var(--white);
        color: var(--white);
    }

    .error-actions .btn-outline:hover {
        background: var(--white);
        color: var(--teal);
    }

    /* Quick links section */
    .error-links {
        margin-top: 56px;
        padding-top: 32px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .error-links h3 {
        font-family: var(--font-body);
        font-size: 0.7rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--gold);
        font-weight: 600;
        margin-bottom: 20px;
    }

    .error-links-grid {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .error-links-grid a {
        display: inline-block;
        padding: 10px 20px;
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: var(--radius);
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--white);
        transition: all 0.35s var(--bounce);
    }

    .error-links-grid a:active {
        transform: scale(0.95) !important;
        transition-duration: 0.1s;
    }

    .error-links-grid a:hover {
        border-color: var(--gold);
        background: var(--gold);
        color: var(--teal);
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
    }
</style>

<!-- ERROR CONTENT -->
<div class="error-page">
    <div class="error-inner fade-up">

        <div class="error-code">404</div>
        <h1>This page isn't on the menu.</h1>
        <p>Looks like the page you're looking for has been moved, removed, or doesn't exist. Let's get you back to something delicious.</p>

        <div class="error-actions">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">Back to Home</a>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>" class="btn btn-outline">View Courses</a>
        </div>

        <!-- Quick Links — dynamically pulls real pages -->
        <div class="error-links">
            <h3>Popular Pages</h3>
            <div class="error-links-grid">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>">Courses</a>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'short_course' ) ); ?>">Short Courses</a>
                <?php
                // Link to key pages by slug (safe fallback if page doesn't exist)
                $pages_to_link = array(
                    'our-rates'   => 'Rates',
                    'admissions'  => 'Admissions',
                    'enroll-now'  => 'Enroll Now',
                );
                foreach ( $pages_to_link as $slug => $label ) {
                    $page = get_page_by_path( $slug );
                    if ( $page ) {
                        echo '<a href="' . esc_url( get_permalink( $page->ID ) ) . '">' . esc_html( $label ) . '</a>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>
