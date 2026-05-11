<?php
/**
 * ACF Plugin Recommendation & Admin Notice
 *
 * WHY THIS FILE EXISTS:
 * The theme uses Advanced Custom Fields (ACF Free) to provide a user-friendly
 * editing interface for meta fields like tuition fees, hero text, etc.
 * Without ACF, the meta data still works (stored as post_meta) but the
 * admin editing UI won't show the nice labeled fields.
 *
 * This file adds an admin notice prompting the user to install ACF Free
 * if it's not already active.
 *
 * @package home-culinary
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Display an admin notice if ACF Free is not installed/active.
 *
 * WHY: ACF Free provides the meta box UI for editing course details,
 * hero content, and page settings. Without it, fields exist in the
 * database but aren't visible in the editor.
 *
 * The notice is dismissible but persistent until ACF is activated.
 */
function home_culinary_acf_admin_notice() {
    // If ACF is active, don't show the notice
    if ( function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    // Don't show on the plugin install page (user might already be installing it)
    $screen = get_current_screen();
    if ( $screen && $screen->id === 'plugin-install' ) {
        return;
    }

    // Build the install URL for ACF Free from WordPress.org
    // WHY: wp_nonce_url() + install-plugin action lets admins install with one click
    $install_url = wp_nonce_url(
        admin_url( 'update.php?action=install-plugin&plugin=advanced-custom-fields' ),
        'install-plugin_advanced-custom-fields'
    );

    // Check if ACF is installed but just not activated
    $plugins = get_plugins();
    $acf_installed = false;
    $acf_file = '';
    foreach ( $plugins as $file => $plugin ) {
        if ( strpos( $file, 'advanced-custom-fields' ) !== false || strpos( $file, 'acf' ) !== false ) {
            $acf_installed = true;
            $acf_file = $file;
            break;
        }
    }

    if ( $acf_installed ) {
        // ACF is installed but not activated — show activate button
        $activate_url = wp_nonce_url(
            admin_url( 'plugins.php?action=activate&plugin=' . urlencode( $acf_file ) ),
            'activate-plugin_' . $acf_file
        );
        ?>
        <div class="notice notice-warning" style="border-left-color: #1a3c34;">
            <p>
                <strong>Home Culinary Theme:</strong> The 
                <strong>Advanced Custom Fields (ACF)</strong> plugin is installed but not active.
                <a href="<?php echo esc_url( $activate_url ); ?>" class="button button-primary" style="margin-left: 10px;">Activate ACF Now</a>
            </p>
            <p style="color: #666; font-size: 12px;">
                ACF provides the editing interface for course details, hero sections, and page settings.
            </p>
        </div>
        <?php
    } else {
        // ACF is not installed at all — show install button
        ?>
        <div class="notice notice-warning" style="border-left-color: #1a3c34;">
            <p>
                <strong>Home Culinary Theme:</strong> Please install the 
                <strong>Advanced Custom Fields (ACF)</strong> plugin to enable meta box editing 
                for courses, short courses, and page settings.
                <a href="<?php echo esc_url( $install_url ); ?>" class="button button-primary" style="margin-left: 10px;">Install ACF Free (One Click)</a>
            </p>
            <p style="color: #666; font-size: 12px;">
                This installs the <strong>free version</strong> from WordPress.org. No Pro license required — all theme features work with ACF Free.
            </p>
        </div>
        <?php
    }
}
add_action( 'admin_notices', 'home_culinary_acf_admin_notice' );
