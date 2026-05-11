<?php
/**
 * Home Culinary & Technical School Functions and Definitions
 *
 * @package home-culinary
 */

// Include the default content data file for theme auto-bootstrap
// WHY: This separates content data from logic, making it easier to maintain
require_once get_template_directory() . '/inc/theme-setup-data.php';

// Include admin notices for ACF plugin recommendation
// WHY: ACF Free provides the meta box editing UI for courses, pages, and settings
require_once get_template_directory() . '/inc/meta-boxes.php';

// Include enrollment AJAX handler (saves form submissions + sends emails)
require_once get_template_directory() . '/inc/enrollment-handler.php';

// Include enrollment admin UI (custom columns, meta box, status management)
require_once get_template_directory() . '/inc/enrollment-admin.php';

/**
 * Security: Admin warning if WP_DEBUG is enabled on a non-localhost site (Risk #14, #31)
 * WHY: When WP_DEBUG and WP_DEBUG_LOG are on, PHP errors can leak PII
 * (student names, emails, addresses) into debug.log files. This notice
 * reminds admins to disable debug mode before going to production.
 */
function hc_debug_mode_warning() {
    // Only show on non-localhost sites (don't nag during local development)
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $is_local = in_array( $host, array( 'localhost', '127.0.0.1' ) ) || strpos( $host, '.local' ) !== false;

    if ( WP_DEBUG && ! $is_local ) {
        echo '<div class="notice notice-error"><p>';
        echo '<strong>⚠ Security Warning:</strong> <code>WP_DEBUG</code> is enabled on a live site. ';
        echo 'This can expose student PII (names, emails, addresses) in error logs. ';
        echo 'Set <code>WP_DEBUG</code> to <code>false</code> in <code>wp-config.php</code> before going to production. ';
        echo 'See <strong>SETUP_GUIDE.md Section 9</strong> for the full production security checklist.';
        echo '</p></div>';
    }
}
add_action( 'admin_notices', 'hc_debug_mode_warning' );

if ( ! function_exists( 'home_culinary_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function home_culinary_setup() {
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 */
		add_theme_support( 'post-thumbnails' );

		/*
		 * Enable support for Custom Logo (Legacy/Internal)
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 550,
				'width'       => 2201,
				'flex-width'  => true,
				'flex-height' => true,
				'unlink-homepage-logo' => true,
			)
		);

		// Register Menus
		register_nav_menus(
			array(
				'menu-1' => esc_html__( 'Primary Menu', 'home-culinary' ),
				'footer-programs' => esc_html__( 'Footer Programs', 'home-culinary' ),
				'footer-school' => esc_html__( 'Footer School', 'home-culinary' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'home_culinary_setup' );

/**
 * Enqueue admin-only scripts for ACF TinyMCE fix.
 * WHY: WYSIWYG editors inside ACF tabs don't initialize properly on first load.
 * This script forces TinyMCE to re-render when tabs are switched.
 */
function home_culinary_admin_scripts( $hook ) {
    // Only load on post edit screens (where ACF meta boxes appear)
    if ( $hook !== 'post.php' && $hook !== 'post-new.php' ) return;

    wp_enqueue_script(
        'hc-admin-acf-fix',
        get_template_directory_uri() . '/js/admin-acf-fix.js',
        array( 'jquery', 'acf-input' ), // depends on jQuery and ACF
        '1.0',
        true // load in footer
    );
}
add_action( 'admin_enqueue_scripts', 'home_culinary_admin_scripts' );

/**
 * Helper function to safely retrieve image URLs from ACF fields
 */
function home_culinary_get_image_url( $post_id, $meta_key, $fallback = '' ) {
    $value = get_post_meta( $post_id, $meta_key, true );
    if ( ! $value ) {
        return $fallback;
    }
    if ( is_numeric( $value ) ) {
        $url = wp_get_attachment_url( $value );
        return $url ? $url : $fallback;
    }
    return $value;
}

/**
 * Enqueue scripts and styles.
 */
function home_culinary_scripts() {
	// Enqueue Google Fonts
	wp_enqueue_style( 'home-culinary-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap', array(), null );

	// Enqueue Main Stylesheet
	wp_enqueue_style( 'home-culinary-style', get_stylesheet_uri(), array(), '1.0.0' );
	
	// Enqueue Custom Styles
	wp_enqueue_style( 'home-culinary-custom-style', get_template_directory_uri() . '/css/styles.css', array('home-culinary-style'), '2.8' );

	// Enqueue Scripts
	wp_enqueue_script( 'home-culinary-script', get_template_directory_uri() . '/js/script.js', array(), '3.2', true );

	// Pass AJAX URL and nonce to front-end JS for enrollment form submission
	// WHY: JavaScript needs the admin-ajax.php URL and a security nonce
	// to safely POST form data to our enrollment handler
	wp_localize_script( 'home-culinary-script', 'hcEnroll', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'hc_enrollment_submit' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'home_culinary_scripts' );

/**
 * Register Custom Post Types
 */
function home_culinary_register_post_types() {
    // Register Course CPT
    register_post_type( 'course', array(
        'labels'             => array( 
            'name' => 'Courses', 
            'singular_name' => 'Course',
            'add_new' => 'Add Course',
            'add_new_item' => 'Add New Course',
            'edit_item' => 'Edit Course',
            'new_item' => 'New Course',
            'view_item' => 'View Course',
            'search_items' => 'Search Courses',
            'not_found' => 'No courses found',
            'not_found_in_trash' => 'No courses found in Trash'
        ),
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-welcome-learn-more',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'rewrite'            => array( 'slug' => 'courses' ),
    ));

    // Register Short Course CPT
    register_post_type( 'short_course', array(
        'labels'             => array( 
            'name' => 'Short Courses', 
            'singular_name' => 'Short Course',
            'add_new' => 'Add Short Course',
            'add_new_item' => 'Add New Short Course',
            'edit_item' => 'Edit Short Course',
            'new_item' => 'New Short Course',
            'view_item' => 'View Short Course',
            'search_items' => 'Search Short Courses',
            'not_found' => 'No short courses found',
            'not_found_in_trash' => 'No short courses found in Trash'
        ),
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-food',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'rewrite'            => array( 'slug' => 'short-courses' ),
    ));

    // Register Enrollment CPT (admin-only — stores form submissions)
    // WHY: Each enrollment submission becomes a CPT post so admins can
    // view, search, filter, and manage applications from the WP dashboard
    register_post_type( 'enrollment', array(
        'labels'             => array(
            'name'               => 'Enrollments',
            'singular_name'      => 'Enrollment',
            'add_new'            => 'Add Enrollment',
            'add_new_item'       => 'Add New Enrollment',
            'edit_item'          => 'View Enrollment',
            'new_item'           => 'New Enrollment',
            'view_item'          => 'View Enrollment',
            'search_items'       => 'Search Enrollments',
            'not_found'          => 'No enrollments found',
            'not_found_in_trash' => 'No enrollments found in Trash',
            'all_items'          => 'All Enrollments',
            'menu_name'          => 'Enrollments',
        ),
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-clipboard',
        'menu_position'      => 4,
        'supports'           => array( 'title' ),
        'capability_type'    => 'post',
        'capabilities'       => array(
            'create_posts' => 'do_not_allow',  // Disable "Add New" — enrollments come from the form only
        ),
        'map_meta_cap'       => true,
    ));

    // Register Testimonial CPT
    register_post_type( 'testimonial', array(
        'labels'             => array( 
            'name' => 'Testimonials', 
            'singular_name' => 'Testimonial',
            'add_new' => 'Add Testimonial',
            'add_new_item' => 'Add New Testimonial',
            'edit_item' => 'Edit Testimonial'
        ),
        'public'             => true,
        'show_ui'            => true,
        'menu_icon'          => 'dashicons-format-quote',
        'supports'           => array( 'title', 'editor' ),
    ));
}
add_action( 'init', 'home_culinary_register_post_types' );

/**
 * Customizer Settings
 */
function home_culinary_customize_register( $wp_customize ) {
    // Add "Home Culinary Settings" Panel
    $wp_customize->add_panel( 'home_culinary_settings', array(
        'title'    => __( 'Home Culinary Settings', 'home-culinary' ),
        'priority' => 30,
    ) );

    // 1. Logos & Branding Section (Unified)
    $wp_customize->add_section( 'home_culinary_branding', array(
        'title' => __( 'Logos & Branding', 'home-culinary' ),
        'panel' => 'home_culinary_settings',
        'description' => 'Manage your brand assets here. No cropping required for any uploads.',
    ) );

    // Header Logo
    $wp_customize->add_setting( 'header_logo' );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'header_logo', array(
        'label'    => __( 'Header Logo (Horizontal 2201x550)', 'home-culinary' ),
        'section'  => 'home_culinary_branding',
        'settings' => 'header_logo',
        'priority' => 1,
    ) ) );

    // Footer Logo
    $wp_customize->add_setting( 'footer_logo' );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'footer_logo', array(
        'label'    => __( 'Footer Logo (Horizontal 2201x550)', 'home-culinary' ),
        'section'  => 'home_culinary_branding',
        'settings' => 'footer_logo',
        'priority' => 2,
    ) ) );

    // Site Icon (Favicon) - Custom control to bypass cropping
    $wp_customize->add_setting( 'site_favicon' );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'site_favicon', array(
        'label'    => __( 'Site Icon / Favicon', 'home-culinary' ),
        'section'  => 'home_culinary_branding',
        'settings' => 'site_favicon',
        'priority' => 3,
        'description' => 'Will be used as the browser tab icon.',
    ) ) );

    // Remove the core Site Identity controls to avoid confusion
    $wp_customize->remove_control( 'custom_logo' );
    $wp_customize->remove_control( 'site_icon' );

    // 2. Contact Info Section
    $wp_customize->add_section( 'home_culinary_contact', array(
        'title' => __( 'Contact Info', 'home-culinary' ),
        'panel' => 'home_culinary_settings',
    ) );

    $contact_fields = array(
        'phone_number_1' => array( 'label' => 'Phone Number 1', 'default' => '(0917) 878 3880' ),
        'phone_number_2' => array( 'label' => 'Phone Number 2', 'default' => '(0917) 710 3221' ),
        'phone_landline' => array( 'label' => 'Landline Number', 'default' => '(02) 7239 2860' ),
        'email_address'  => array( 'label' => 'Email Address',  'default' => 'homeculinary@kingsgroup.com.ph' ),
        'physical_address' => array( 'label' => 'Address',      'default' => "KINGS Building, 97 Doña Soledad, Better Living, Parañaque City\n(beside Pizza Hut)", 'type' => 'textarea' ),
    );

    foreach ( $contact_fields as $id => $data ) {
        $wp_customize->add_setting( $id, array( 'default' => $data['default'] ) );
        $control = $wp_customize->get_control( $id );
        if ( $control ) {
            $control->label = $data['label'];
            $control->section = 'home_culinary_contact';
        } else {
            $wp_customize->add_control( $id, array(
                'label'    => $data['label'],
                'section'  => 'home_culinary_contact',
                'type'     => isset($data['type']) ? $data['type'] : 'text',
            ) );
        }
    }

    // Social Media Section
    $wp_customize->add_section( 'home_culinary_social', array(
        'title' => __( 'Social Media', 'home-culinary' ),
        'panel' => 'home_culinary_settings',
    ) );

    $wp_customize->add_setting( 'facebook_url', array( 'default' => 'https://www.facebook.com/HomeCulinarySchool/' ) );
    $wp_customize->add_control( 'facebook_url', array( 'label' => 'Facebook URL', 'section' => 'home_culinary_social', 'type' => 'url' ) );
    
    $wp_customize->add_setting( 'instagram_url', array( 'default' => 'https://www.instagram.com/homeculinaryph' ) );
    $wp_customize->add_control( 'instagram_url', array( 'label' => 'Instagram URL', 'section' => 'home_culinary_social', 'type' => 'url' ) );

    // Enrollment Success Section
    $wp_customize->add_section( 'home_culinary_enrollment', array(
        'title' => __( 'Enrollment Form', 'home-culinary' ),
        'panel' => 'home_culinary_settings',
    ) );

    $wp_customize->add_setting( 'enrollment_success_title', array( 'default' => 'Application Submitted!' ) );
    $wp_customize->add_control( 'enrollment_success_title', array( 'label' => 'Success Title', 'section' => 'home_culinary_enrollment' ) );

    $wp_customize->add_setting( 'enrollment_success_desc', array( 'default' => 'Our admissions team will contact you within 2–3 business days.' ) );
    $wp_customize->add_control( 'enrollment_success_desc', array( 'label' => 'Success Description', 'section' => 'home_culinary_enrollment', 'type' => 'textarea' ) );

    // 4. Email Notifications Section
    $wp_customize->add_section( 'home_culinary_emails', array(
        'title' => __( 'Email Notifications', 'home-culinary' ),
        'panel' => 'home_culinary_settings',
        'description' => 'Customize the automated emails sent to students and staff.',
    ) );

    // Student Email Settings
    $wp_customize->add_setting( 'student_email_subject', array( 
        'default' => 'Enrollment Received — ' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) 
    ) );
    $wp_customize->add_control( 'student_email_subject', array( 
        'label' => 'Student Email Subject', 
        'section' => 'home_culinary_emails' 
    ) );

    $wp_customize->add_setting( 'student_email_welcome_heading', array( 'default' => 'Welcome, {first_name}!' ) );
    $wp_customize->add_control( 'student_email_welcome_heading', array( 
        'label' => 'Student Welcome Heading', 
        'section' => 'home_culinary_emails',
        'description' => 'Use {first_name} as a placeholder.'
    ) );

    $wp_customize->add_setting( 'student_email_welcome_body', array( 
        'default' => "Thank you for choosing " . get_bloginfo('name') . "! We're excited that you're taking the first step toward your culinary journey. Our admissions team has received your application and is reviewing it."
    ) );
    $wp_customize->add_control( 'student_email_welcome_body', array( 
        'label' => 'Student Welcome Message', 
        'section' => 'home_culinary_emails', 
        'type' => 'textarea' 
    ) );

    // Admin Email Settings
    $wp_customize->add_setting( 'admin_email_subject', array( 'default' => 'New Enrollment — {full_name}' ) );
    $wp_customize->add_control( 'admin_email_subject', array( 
        'label' => 'Admin Email Subject', 
        'section' => 'home_culinary_emails',
        'description' => 'Use {full_name} as a placeholder.'
    ) );

    $wp_customize->add_setting( 'admin_email_intro', array( 
        'default' => 'A new student has just submitted an enrollment application through the website. Here is a summary of their details:' 
    ) );
    $wp_customize->add_control( 'admin_email_intro', array( 
        'label' => 'Admin Intro Message', 
        'section' => 'home_culinary_emails', 
        'type' => 'textarea' 
    ) );

    // NOTE: Online payment gateway (QR PH) will be added in a future update.
    // When ready, add a new Customizer section here for payment configuration.
}
add_action( 'customize_register', 'home_culinary_customize_register' );

/**
 * Register Page-Specific ACF Field Groups (Free version OK)
 * WHY separate file: Keeps functions.php manageable as field groups grow
 */
require_once get_template_directory() . '/inc/acf-field-groups.php';

/**
 * --- ADMIN UI ENHANCEMENTS ---
 */

function home_culinary_add_custom_columns( $columns ) {
    $new_columns = array();
    foreach($columns as $key => $value) {
        if($key === 'title') {
            $new_columns['title'] = $value;
            $new_columns['featured_image'] = 'Image';
            $new_columns['tuition'] = 'Tuition';
        } else {
            $new_columns[$key] = $value;
        }
    }
    return $new_columns;
}
add_filter( 'manage_course_posts_columns', 'home_culinary_add_custom_columns' );
add_filter( 'manage_short_course_posts_columns', 'home_culinary_add_custom_columns' );

function home_culinary_populate_custom_columns( $column, $post_id ) {
    if ( $column === 'featured_image' ) {
        echo has_post_thumbnail( $post_id ) ? get_the_post_thumbnail( $post_id, array( 40, 40 ) ) : '—';
    } elseif ( $column === 'tuition' ) {
        // WHY get_post_meta instead of get_field: get_field() requires ACF plugin.
        // We store tuition_fee as regular post meta, so get_post_meta works without ACF.
        echo esc_html( get_post_meta( $post_id, 'tuition_fee', true ) ?: '—' );
    }
}
add_action( 'manage_course_posts_custom_column', 'home_culinary_populate_custom_columns', 10, 2 );
add_action( 'manage_short_course_posts_custom_column', 'home_culinary_populate_custom_columns', 10, 2 );

function home_culinary_dashboard_widget() {
    wp_add_dashboard_widget( 'home_culinary_guide', 'Home Culinary Quick Links', 'home_culinary_dashboard_content' );
}
add_action( 'wp_dashboard_setup', 'home_culinary_dashboard_widget' );

function home_culinary_dashboard_content() {
    ?>
    <ul style="list-style: disc; padding-left: 20px;">
        <li><a href="<?php echo admin_url('edit.php?post_type=course'); ?>">Manage Courses</a></li>
        <li><a href="<?php echo admin_url('edit.php?post_type=short_course'); ?>">Manage Short Courses</a></li>
        <li><a href="<?php echo admin_url('customize.php?autofocus[panel]=home_culinary_settings'); ?>"><strong>Update Footer & Contact Info</strong></a></li>
    </ul>
    <?php
}

function home_culinary_login_logo() {
    ?>
    <style type="text/css">
        #login h1 a { background-image: url(<?php echo get_template_directory_uri(); ?>/assets/logo/Icon%20-%20Colored.png); background-size: contain; width: 100px; height: 100px; }
    </style>
    <?php
}
add_action( 'login_enqueue_scripts', 'home_culinary_login_logo' );

/**
 * Remove width/height attributes from custom logo to prevent proportion issues
 */
function home_culinary_remove_logo_dimensions( $html ) {
    $html = preg_replace( '/(width|height)=\"\d*\"\s*/', '', $html );
    return $html;
}
add_filter( 'get_custom_logo', 'home_culinary_remove_logo_dimensions' );

/**
 * ========================================================================
 * THEME AUTO-BOOTSTRAP — Runs on theme activation
 * ========================================================================
 *
 * WHY THIS EXISTS:
 * When someone installs this theme on a fresh WordPress (e.g., new system,
 * different computer), there are no pages, courses, menus, or front page.
 * The site looks broken. This function auto-creates ALL default content
 * so the theme works perfectly from the moment it's activated.
 *
 * HOW IT WORKS:
 * 1. Checks an option flag to prevent re-running on reactivation
 * 2. Creates all pages with their correct page templates
 * 3. Creates all Course and Short Course CPT posts with ACF meta
 * 4. Creates testimonials
 * 5. Sets up navigation menus and assigns them to theme locations
 * 6. Sets the static front page
 * 7. Configures pretty permalinks
 * 8. Flushes rewrite rules so CPT URLs work immediately
 *
 * SAFETY: The option 'home_culinary_setup_complete' prevents duplicates.
 * If you need to re-run, delete that option from wp_options.
 */
function home_culinary_auto_bootstrap() {
    // Guard: Only run once. If already set up, bail out.
    // WHY: Prevents duplicate pages/posts if theme is deactivated then reactivated.
    if ( get_option( 'home_culinary_setup_complete' ) ) {
        // Still flush rewrite rules on every activation to ensure CPT slugs work
        flush_rewrite_rules();
        return;
    }

    // Get all default content from the data file
    $data = home_culinary_get_setup_data();

    // ── STEP 1: Create Pages ─────────────────────────────────────────────
    // Each page is created with a specific page template assigned.
    // We store created page IDs in an array for use by menus later.
    $page_ids = array(); // slug => post_id mapping

    foreach ( $data['pages'] as $page ) {
        // Check if a page with this slug already exists (safety check)
        $existing = get_page_by_path( $page['slug'] );
        if ( $existing ) {
            $page_ids[ $page['slug'] ] = $existing->ID;
            continue; // Don't create duplicates
        }

        $page_id = wp_insert_post( array(
            'post_title'   => $page['title'],
            'post_name'    => $page['slug'],
            'post_content' => $page['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ) );

        if ( ! is_wp_error( $page_id ) ) {
            $page_ids[ $page['slug'] ] = $page_id;

            // Assign the page template if specified
            // WHY: This is how WordPress knows which PHP template file to use
            if ( ! empty( $page['template'] ) ) {
                update_post_meta( $page_id, '_wp_page_template', $page['template'] );
            }

            // Populate page-level meta fields with default values
            // WHY: Without this, ACF fields appear empty in the editor even though
            // the templates have ?: fallbacks. Pre-populating makes them visible
            // and editable immediately in the ACF meta boxes.
            if ( ! empty( $page['meta'] ) ) {
                foreach ( $page['meta'] as $key => $value ) {
                    update_post_meta( $page_id, $key, $value );
                }
            }

            // Set as front page if flagged
            if ( ! empty( $page['is_front'] ) ) {
                update_option( 'show_on_front', 'page' );
                update_option( 'page_on_front', $page_id );
            }
        }
    }

    // ── STEP 2: Create Courses ───────────────────────────────────────────
    // Each course is a Custom Post Type ('course') with ACF meta fields
    // for tuition, schedule, duration, and certification level.
    foreach ( $data['courses'] as $course ) {
        $existing = get_page_by_path( $course['slug'], OBJECT, 'course' );
        if ( $existing ) continue;

        $post_id = wp_insert_post( array(
            'post_title'   => $course['title'],
            'post_name'    => $course['slug'],
            'post_content' => $course['content'],
            'post_excerpt' => $course['excerpt'],
            'post_status'  => 'publish',
            'post_type'    => 'course',
            'menu_order'   => $course['menu_order'],
        ) );

        if ( ! is_wp_error( $post_id ) && ! empty( $course['meta'] ) ) {
            // Set each ACF custom field via update_post_meta
            // WHY: This populates the sidebar (tuition fee, schedule, etc.)
            foreach ( $course['meta'] as $key => $value ) {
                update_post_meta( $post_id, $key, $value );
            }
        }
    }

    // ── STEP 3: Create Short Courses ─────────────────────────────────────
    foreach ( $data['short_courses'] as $sc ) {
        $existing = get_page_by_path( $sc['slug'], OBJECT, 'short_course' );
        if ( $existing ) continue;

        $post_id = wp_insert_post( array(
            'post_title'   => $sc['title'],
            'post_name'    => $sc['slug'],
            'post_content' => $sc['content'],
            'post_excerpt' => $sc['excerpt'],
            'post_status'  => 'publish',
            'post_type'    => 'short_course',
            'menu_order'   => $sc['menu_order'],
        ) );

        if ( ! is_wp_error( $post_id ) && ! empty( $sc['meta'] ) ) {
            foreach ( $sc['meta'] as $key => $value ) {
                update_post_meta( $post_id, $key, $value );
            }
        }
    }

    // ── STEP 4: Create Testimonials ──────────────────────────────────────
    foreach ( $data['testimonials'] as $testimonial ) {
        $post_id = wp_insert_post( array(
            'post_title'   => $testimonial['title'],
            'post_content' => $testimonial['content'],
            'post_status'  => 'publish',
            'post_type'    => 'testimonial',
            'menu_order'   => $testimonial['menu_order'],
        ) );
    }

    // ── STEP 5: Create Navigation Menus ──────────────────────────────────
    // WHY: Without menus, wp_nav_menu() shows nothing (fallback_cb is false).
    // We create all 3 menus and populate them with links to the pages we just created.
    $menu_locations = array(); // Will hold location => menu_id mapping

    foreach ( $data['menus'] as $menu_key => $menu_data ) {
        // Create the menu (or get existing)
        $menu_exists = wp_get_nav_menu_object( $menu_data['name'] );
        if ( $menu_exists ) {
            $menu_id = $menu_exists->term_id;
            // Menu already has items — skip adding to prevent duplicates
            $menu_locations[ $menu_data['location'] ] = $menu_id;
            continue;
        } else {
            $menu_id = wp_create_nav_menu( $menu_data['name'] );
        }

        if ( is_wp_error( $menu_id ) ) continue;

        // Track for location assignment
        $menu_locations[ $menu_data['location'] ] = $menu_id;

        // Add menu items
        $position = 0;
        foreach ( $menu_data['items'] as $item ) {
            $position++;

            if ( $item['type'] === 'page' && isset( $page_ids[ $item['slug'] ] ) ) {
                // Add a page-type menu item
                // WHY: Using 'page' type means WP auto-updates the URL if slug changes
                wp_update_nav_menu_item( $menu_id, 0, array(
                    'menu-item-title'     => $item['title'],
                    'menu-item-object'    => 'page',
                    'menu-item-object-id' => $page_ids[ $item['slug'] ],
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                    'menu-item-position'  => $position,
                ) );
            }
        }
    }

    // Assign menus to their registered theme locations
    // WHY: register_nav_menus() defines the slots, but they're empty until assigned
    if ( ! empty( $menu_locations ) ) {
        set_theme_mod( 'nav_menu_locations', $menu_locations );
    }

    // ── STEP 6: Set Permalink Structure ──────────────────────────────────
    // WHY: WordPress defaults to ?p=123 which breaks our course URLs.
    // /%postname%/ gives us clean URLs like /courses/cookery-nc-ii/
    global $wp_rewrite;
    $wp_rewrite->set_permalink_structure( '/%postname%/' );
    $wp_rewrite->flush_rules();

    // ── STEP 7: Set the flag so this doesn't run again ───────────────────
    update_option( 'home_culinary_setup_complete', true );

    // ── STEP 8: Set Site Title and Description ───────────────────────────
    update_option( 'blogname', 'Home Culinary & Technical School' );
    update_option( 'blogdescription', 'An avenue for continuing education. TESDA-accredited programs preparing students for success in the culinary and hospitality industries.' );
}
// Hook into theme activation — runs immediately when user clicks "Activate"
add_action( 'after_switch_theme', 'home_culinary_auto_bootstrap' );

/**
 * Fallback Navigation Menu
 *
 * WHY: If no menu is assigned to the 'menu-1' location yet (edge case),
 * this function renders a hardcoded set of navigation links instead of
 * showing nothing. This matches the static site's navigation exactly.
 *
 * @param array $args The wp_nav_menu arguments passed by the caller
 */
function home_culinary_fallback_menu( $args ) {
    // Only provide fallback for the primary menu location
    if ( isset( $args['theme_location'] ) && $args['theme_location'] !== 'menu-1' ) {
        return;
    }
    ?>
    <nav class="main-nav" id="main-nav">
        <ul>
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
            <li><a href="<?php echo esc_url( home_url( '/courses' ) ); ?>">Courses</a></li>
            <li><a href="<?php echo esc_url( home_url( '/short-courses' ) ); ?>">Short Courses</a></li>
            <li><a href="<?php echo esc_url( home_url( '/admissions' ) ); ?>">Admissions</a></li>
            <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About</a></li>
        </ul>
    </nav>
    <?php
}
