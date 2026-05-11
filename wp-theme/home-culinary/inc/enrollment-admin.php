<?php
/**
 * Enrollment Admin UI — Custom Columns, Meta Boxes, and Status Management
 *
 * HOW IT WORKS:
 * - Adds custom columns to the Enrollments list table (program, email, phone, status)
 * - Adds a detailed meta box on the enrollment edit screen showing all submitted data
 * - Provides a status dropdown to track enrollment progress (new → contacted → enrolled → rejected)
 * - Adds color-coded status badges for quick visual scanning
 *
 * @package home-culinary
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) exit;


/**
 * ──────────────────────────────────────────────
 * CUSTOM COLUMNS FOR THE ENROLLMENTS LIST TABLE
 * ──────────────────────────────────────────────
 * WHY: The default WP list shows only Title and Date.
 * Admins need to see program, email, phone, and status at a glance.
 */
function hc_enrollment_columns( $columns ) {
    // Build a custom column set — remove the default ones and add ours
    return array(
        'cb'                  => '<input type="checkbox" />',
        'enrollment_ref'      => 'Reference #',
        'title'               => 'Applicant Name',
        'enrollment_program'  => 'Program',
        'enrollment_email'    => 'Email',
        'enrollment_phone'    => 'Phone',
        'enrollment_status'   => 'Status',
        'date'                => 'Date Submitted',
    );
}
add_filter( 'manage_enrollment_posts_columns', 'hc_enrollment_columns' );


/**
 * Populate the custom columns with enrollment meta data
 */
function hc_enrollment_column_content( $column, $post_id ) {
    switch ( $column ) {
        case 'enrollment_ref':
            $ref = get_post_meta( $post_id, 'enrollment_ref_no', true );
            echo '<strong>' . esc_html( $ref ?: '—' ) . '</strong>';
            break;

        case 'enrollment_program':
            echo esc_html( get_post_meta( $post_id, 'enrollment_program_name', true ) ?: '—' );
            break;

        case 'enrollment_email':
            $email = get_post_meta( $post_id, 'enrollment_email', true );
            echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—';
            break;

        case 'enrollment_phone':
            echo esc_html( get_post_meta( $post_id, 'enrollment_phone', true ) ?: '—' );
            break;

        case 'enrollment_status':
            $status = get_post_meta( $post_id, 'enrollment_status', true ) ?: 'new';
            // Color-coded badge for each status
            $colors = array(
                'new'       => '#C4972A',  // Gold — needs attention
                'contacted' => '#1a7a6d',  // Teal — in progress
                'enrolled'  => '#2e7d32',  // Green — confirmed
                'rejected'  => '#93061b',  // Crimson — declined
            );
            $bg    = $colors[ $status ] ?? '#888';
            $label = ucfirst( $status );
            echo '<span style="display:inline-block; background:' . esc_attr( $bg ) . '; color:#fff; padding:3px 10px; border-radius:4px; font-size:12px; font-weight:600;">'
                 . esc_html( $label ) . '</span>';
            break;
    }
}
add_action( 'manage_enrollment_posts_custom_column', 'hc_enrollment_column_content', 10, 2 );


/**
 * Make the status and date columns sortable
 */
function hc_enrollment_sortable_columns( $columns ) {
    $columns['enrollment_status'] = 'enrollment_status';
    $columns['date']              = 'date';
    return $columns;
}
add_filter( 'manage_edit-enrollment_sortable_columns', 'hc_enrollment_sortable_columns' );


/**
 * Handle sorting by enrollment_status meta field
 */
function hc_enrollment_sort_by_meta( $query ) {
    if ( ! is_admin() || ! $query->is_main_query() ) return;
    if ( $query->get( 'post_type' ) !== 'enrollment' ) return;

    if ( $query->get( 'orderby' ) === 'enrollment_status' ) {
        $query->set( 'meta_key', 'enrollment_status' );
        $query->set( 'orderby', 'meta_value' );
    }
}
add_action( 'pre_get_posts', 'hc_enrollment_sort_by_meta' );


/**
 * ──────────────────────────────────────────────
 * STATUS FILTER DROPDOWN IN LIST TABLE
 * ──────────────────────────────────────────────
 * WHY: Lets admin quickly filter enrollments by status
 * (e.g. "show me only New applications")
 */
function hc_enrollment_status_filter() {
    global $typenow;
    if ( $typenow !== 'enrollment' ) return;

    // Sanitize the GET parameter to prevent XSS via URL manipulation\n    $current = sanitize_text_field( $_GET['enrollment_status_filter'] ?? '' );
    $statuses = array( 'new', 'contacted', 'enrolled', 'rejected' );

    echo '<select name="enrollment_status_filter">';
    echo '<option value="">All Statuses</option>';
    foreach ( $statuses as $s ) {
        $selected = selected( $current, $s, false );
        echo '<option value="' . esc_attr( $s ) . '" ' . $selected . '>' . esc_html( ucfirst( $s ) ) . '</option>';
    }
    echo '</select>';
}
add_action( 'restrict_manage_posts', 'hc_enrollment_status_filter' );


/**
 * Apply the status filter to the query
 */
function hc_enrollment_filter_query( $query ) {
    if ( ! is_admin() || ! $query->is_main_query() ) return;
    if ( $query->get( 'post_type' ) !== 'enrollment' ) return;

    $status_filter = $_GET['enrollment_status_filter'] ?? '';
    if ( ! empty( $status_filter ) ) {
        $query->set( 'meta_key', 'enrollment_status' );
        $query->set( 'meta_value', sanitize_text_field( $status_filter ) );
    }
}
add_action( 'pre_get_posts', 'hc_enrollment_filter_query' );


/**
 * ──────────────────────────────────────────────
 * META BOX — Full Enrollment Details + Status Management
 * ──────────────────────────────────────────────
 * WHY: When admin clicks on an enrollment, they need to see ALL the
 * submitted data in a clean, organized layout — not just the post title.
 */
function hc_enrollment_meta_boxes() {
    // Main enrollment details — read-only display of all submitted data
    add_meta_box(
        'enrollment_details',
        'Enrollment Details',
        'hc_enrollment_details_html',
        'enrollment',
        'normal',
        'high'
    );

    // Status management — dropdown to update enrollment status
    add_meta_box(
        'enrollment_status_box',
        'Enrollment Status',
        'hc_enrollment_status_html',
        'enrollment',
        'side',
        'high'
    );
}
add_action( 'add_meta_boxes', 'hc_enrollment_meta_boxes' );


/**
 * Render the Enrollment Details meta box (read-only)
 * Shows all the student's submitted data in a clean table layout
 */
function hc_enrollment_details_html( $post ) {
    // Helper function to get meta safely
    $m = function( $key ) use ( $post ) {
        return esc_html( get_post_meta( $post->ID, $key, true ) ?: '—' );
    };

    ?>
    <style>
        /* Scoped styles for the enrollment detail meta box */
        .hc-enrollment-table { width: 100%; border-collapse: collapse; }
        .hc-enrollment-table th { text-align: left; color: #666; font-weight: 500; padding: 10px 12px; width: 180px; border-bottom: 1px solid #f0f0f0; font-size: 13px; }
        .hc-enrollment-table td { padding: 10px 12px; border-bottom: 1px solid #f0f0f0; font-size: 13px; }
        .hc-section-title { font-size: 14px; font-weight: 600; color: #0a3428; margin: 20px 0 10px; padding-bottom: 6px; border-bottom: 2px solid #0a3428; }
        .hc-section-title:first-child { margin-top: 0; }
    </style>

    <div class="hc-section-title">Personal Information</div>
    <table class="hc-enrollment-table">
        <tr><th>First Name</th><td><?php echo $m( 'enrollment_first_name' ); ?></td></tr>
        <tr><th>Last Name</th><td><?php echo $m( 'enrollment_last_name' ); ?></td></tr>
        <tr><th>Email</th><td><a href="mailto:<?php echo esc_attr( get_post_meta( $post->ID, 'enrollment_email', true ) ); ?>"><?php echo $m( 'enrollment_email' ); ?></a></td></tr>
        <tr><th>Phone</th><td><?php echo $m( 'enrollment_phone' ); ?></td></tr>
        <tr><th>Date of Birth</th><td><?php echo $m( 'enrollment_dob' ); ?></td></tr>
        <tr><th>Sex</th><td><?php echo ucfirst( $m( 'enrollment_sex' ) ); ?></td></tr>
        <tr><th>Address</th><td><?php echo $m( 'enrollment_address' ); ?></td></tr>
        <tr><th>Guardian Name</th><td><?php echo $m( 'enrollment_guardian_name' ); ?></td></tr>
        <tr><th>Guardian Contact</th><td><?php echo $m( 'enrollment_guardian_contact' ); ?></td></tr>
    </table>

    <div class="hc-section-title">Program &amp; Payment</div>
    <table class="hc-enrollment-table">
        <tr><th>Selected Program</th><td><strong><?php echo $m( 'enrollment_program_name' ); ?></strong></td></tr>
        <tr><th>Program Slug</th><td><code><?php echo $m( 'enrollment_program' ); ?></code></td></tr>
        <tr><th>Payment Method</th><td><?php echo ucwords( str_replace( '-', ' ', $m( 'enrollment_payment_method' ) ) ); ?></td></tr>
        <tr><th>Requirements Confirmed</th><td><?php echo $m( 'enrollment_requirements' ); ?> of 7</td></tr>
    </table>

    <div class="hc-section-title">Submission Info</div>
    <table class="hc-enrollment-table">
        <tr><th>Reference Number</th><td><strong><?php echo $m( 'enrollment_ref_no' ); ?></strong></td></tr>
        <tr><th>Submitted On</th><td><?php echo get_the_date( 'F j, Y \a\t g:i A', $post ); ?></td></tr>
        <tr><th>Application ID</th><td>#<?php echo $post->ID; ?></td></tr>
    </table>
    <?php
}


/**
 * Render the Status meta box with a dropdown
 * WHY: Admins need to update the status as they process the application
 */
function hc_enrollment_status_html( $post ) {
    $current_status = get_post_meta( $post->ID, 'enrollment_status', true ) ?: 'new';
    
    // Nonce for saving the status
    wp_nonce_field( 'hc_save_enrollment_status', 'hc_enrollment_status_nonce' );

    $statuses = array(
        'new'       => '🟡 New',
        'contacted' => '🔵 Contacted',
        'enrolled'  => '🟢 Enrolled',
        'rejected'  => '🔴 Rejected',
    );
    ?>
    <div style="padding: 8px 0;">
        <label for="enrollment_status" style="display:block; margin-bottom:8px; font-weight:500;">
            Current Status
        </label>
        <select name="enrollment_status" id="enrollment_status" style="width:100%; padding:6px;">
            <?php foreach ( $statuses as $value => $label ) : ?>
                <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current_status, $value ); ?>>
                    <?php echo esc_html( $label ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p style="color:#888; font-size:12px; margin-top:8px;">
            Update the status as you process this application.
        </p>
    </div>
    <?php
}


/**
 * Save the enrollment status when the post is updated
 */
function hc_save_enrollment_status( $post_id ) {
    // Verify nonce
    if ( ! isset( $_POST['hc_enrollment_status_nonce'] ) || 
         ! wp_verify_nonce( $_POST['hc_enrollment_status_nonce'], 'hc_save_enrollment_status' ) ) {
        return;
    }

    // Don't save on autosave
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    // Check permissions
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    // Save the status
    if ( isset( $_POST['enrollment_status'] ) ) {
        $allowed = array( 'new', 'contacted', 'enrolled', 'rejected' );
        $status  = sanitize_text_field( $_POST['enrollment_status'] );
        if ( in_array( $status, $allowed ) ) {
            update_post_meta( $post_id, 'enrollment_status', $status );
        }
    }
}
add_action( 'save_post_enrollment', 'hc_save_enrollment_status' );


/**
 * ──────────────────────────────────────────────
 * ADMIN DASHBOARD WIDGET — Enrollment Summary
 * ──────────────────────────────────────────────
 * WHY: Gives admins a quick snapshot of pending enrollments
 * right on the WordPress dashboard.
 */
function hc_enrollment_dashboard_widget() {
    wp_add_dashboard_widget(
        'hc_enrollment_summary',
        '📋 Enrollment Summary',
        'hc_enrollment_dashboard_html'
    );
}
add_action( 'wp_dashboard_setup', 'hc_enrollment_dashboard_widget' );

function hc_enrollment_dashboard_html() {
    // Count enrollments by status
    $statuses = array(
        'new'       => array( 'label' => 'New',       'color' => '#C4972A' ),
        'contacted' => array( 'label' => 'Contacted', 'color' => '#1a7a6d' ),
        'enrolled'  => array( 'label' => 'Enrolled',  'color' => '#2e7d32' ),
        'rejected'  => array( 'label' => 'Rejected',  'color' => '#93061b' ),
    );

    echo '<div style="display:grid; grid-template-columns: 1fr 1fr; gap:8px; margin-bottom:12px;">';
    foreach ( $statuses as $key => $info ) {
        $count = new WP_Query( array(
            'post_type'  => 'enrollment',
            'meta_key'   => 'enrollment_status',
            'meta_value' => $key,
            'posts_per_page' => -1,
            'fields'     => 'ids',
        ) );
        $num = $count->found_posts;
        wp_reset_postdata();

        $url = admin_url( 'edit.php?post_type=enrollment&enrollment_status_filter=' . $key );
        echo '<a href="' . esc_url( $url ) . '" style="text-decoration:none; display:block; background:' . esc_attr( $info['color'] ) . '15; border-left:3px solid ' . esc_attr( $info['color'] ) . '; padding:10px 12px; border-radius:0 4px 4px 0;">';
        echo '<span style="font-size:22px; font-weight:700; color:' . esc_attr( $info['color'] ) . ';">' . intval( $num ) . '</span>';
        echo '<span style="display:block; font-size:12px; color:#666;">' . esc_html( $info['label'] ) . '</span>';
        echo '</a>';
    }
    echo '</div>';

    echo '<a href="' . esc_url( admin_url( 'edit.php?post_type=enrollment' ) ) . '" class="button button-primary" style="width:100%; text-align:center;">View All Enrollments</a>';
}


/**
 * Remove the default editor from enrollment edit screen
 * WHY: Enrollments are form submissions — there's nothing to "edit" in the content area.
 * The meta box displays all the data instead.
 */
function hc_enrollment_remove_editor() {
    remove_post_type_support( 'enrollment', 'editor' );
}
add_action( 'init', 'hc_enrollment_remove_editor' );


/**
 * Customize the row actions in the enrollments list (remove Quick Edit, add View)
 */
function hc_enrollment_row_actions( $actions, $post ) {
    if ( $post->post_type === 'enrollment' ) {
        // Remove Quick Edit since we use a custom meta box for status
        unset( $actions['inline hide-if-no-js'] );
    }
    return $actions;
}
add_filter( 'post_row_actions', 'hc_enrollment_row_actions', 10, 2 );


/**
 * Enable searching by Reference Number in the admin list
 * WHY: Admins need to quickly find an enrollment when a student provides their HC-XXXX-ID
 */
function hc_enrollment_search_meta( $query ) {
    if ( ! is_admin() || ! $query->is_main_query() || $query->get( 'post_type' ) !== 'enrollment' ) {
        return;
    }

    $search_term = $query->get( 's' );
    if ( empty( $search_term ) ) {
        return;
    }

    // If search term looks like a reference number (starts with HC-)
    if ( stripos( $search_term, 'HC-' ) === 0 ) {
        $meta_query = array(
            array(
                'key'     => 'enrollment_ref_no',
                'value'   => $search_term,
                'compare' => '=',
            ),
        );
        $query->set( 'meta_query', $meta_query );
        
        // CRITICAL: Clear the standard search parameter so WordPress doesn't 
        // also try to find the term in post_title/post_content (which would fail)
        $query->set( 's', '' );
    }
}
add_action( 'pre_get_posts', 'hc_enrollment_search_meta' );
