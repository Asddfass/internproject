<?php
/**
 * Enrollment Form AJAX Handler
 *
 * HOW IT WORKS:
 * 1. Front-end JS sends form data via fetch() to admin-ajax.php
 * 2. This file receives, sanitizes, and validates the data
 * 3. Creates an 'enrollment' CPT post with all fields as post_meta
 * 4. Sends a confirmation email to the student
 * 5. Sends a notification email to the admin
 * 6. Returns JSON success/error to the front-end
 *
 * @package home-culinary
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Handle enrollment form submission via AJAX
 * 
 * Hooked to both wp_ajax_ (logged-in) and wp_ajax_nopriv_ (public visitors)
 * because enrollment is a public-facing form that anyone can submit.
 */
function hc_submit_enrollment() {
    // ── Security: Verify the nonce to prevent CSRF attacks ──
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'hc_enrollment_submit' ) ) {
        wp_send_json_error( array( 'message' => 'Security check failed. Please refresh and try again.' ) );
    }

    // ── Security: Rate limiting (Risk #39 — prevent enrollment spam) ──
    // WHY: Without rate limiting, bots can flood the enrollment endpoint
    // with thousands of fake submissions, filling the database and spamming emails.
    // Uses WordPress transients to track submissions per IP address.
    $client_ip   = $_SERVER['REMOTE_ADDR'];
    $throttle_key = 'hc_enroll_' . md5( $client_ip );
    $attempts     = (int) get_transient( $throttle_key );
    if ( $attempts >= 3 ) {
        wp_send_json_error( array( 'message' => 'Too many submissions. Please try again in one hour.' ) );
    }
    // Increment the counter (expires after 1 hour)
    set_transient( $throttle_key, $attempts + 1, HOUR_IN_SECONDS );

    // ── Sanitize all form inputs ──
    // WHY sanitize_text_field: Strips tags, removes extra whitespace, encodes special chars
    $first_name       = sanitize_text_field( $_POST['first_name'] ?? '' );
    $last_name        = sanitize_text_field( $_POST['last_name'] ?? '' );
    $email            = sanitize_email( $_POST['email'] ?? '' );
    $phone            = sanitize_text_field( $_POST['phone'] ?? '' );
    $dob              = sanitize_text_field( $_POST['dob'] ?? '' );
    $sex              = sanitize_text_field( $_POST['sex'] ?? '' );
    $address          = sanitize_text_field( $_POST['address'] ?? '' );
    $guardian_name    = sanitize_text_field( $_POST['guardian_name'] ?? '' );
    $guardian_contact = sanitize_text_field( $_POST['guardian_contact'] ?? '' );
    $program_slug     = sanitize_text_field( $_POST['program'] ?? '' );
    $payment_method   = sanitize_text_field( $_POST['payment_method'] ?? '' );
    $requirements     = intval( $_POST['requirements_confirmed'] ?? 0 );

    // ── Security: Server-side program name validation (Risk #19 variant) ──
    // WHY: The client sends a 'program_name' field, but an attacker can
    // change it to anything (e.g., "Free Course" or XSS payloads).
    // Instead, we look up the actual post title from the slug server-side.
    $program_post = get_page_by_path( $program_slug, OBJECT, array( 'course', 'short_course' ) );
    $program_name = $program_post ? $program_post->post_title : sanitize_text_field( $_POST['program_name'] ?? 'Unknown Program' );

    // ── Validate required fields ──
    if ( empty( $first_name ) || empty( $last_name ) || empty( $email ) || empty( $phone ) ) {
        wp_send_json_error( array( 'message' => 'Please fill in all required fields.' ) );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please provide a valid email address.' ) );
    }

    // ── Security: Validate program exists ──
    // WHY: Prevents submissions with fake/nonexistent program slugs
    if ( empty( $program_slug ) || ! $program_post ) {
        wp_send_json_error( array( 'message' => 'Invalid program selected. Please go back and choose a valid program.' ) );
    }

    // ── Security: Duplicate enrollment protection (Risk #27) ──
    // WHY: Without this, the same person can submit the enrollment form
    // multiple times for the same program, creating duplicate records and
    // sending duplicate emails. We check by email + program slug.
    $existing = new WP_Query( array(
        'post_type'      => 'enrollment',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_query'     => array(
            'relation' => 'AND',
            array( 'key' => 'enrollment_email',   'value' => $email ),
            array( 'key' => 'enrollment_program',  'value' => $program_slug ),
        ),
    ) );
    if ( $existing->found_posts > 0 ) {
        wp_send_json_error( array( 'message' => 'You have already submitted an enrollment for this program. Our team will contact you soon.' ) );
    }
    wp_reset_postdata();

    // ── Security: Capacity enforcement (Risk #24) ──
    // WHY: Without seat limits, a program could become over-enrolled.
    // Checks the 'max_students' ACF field on the course/short_course post.
    // If max_students is set and > 0, count current enrollments and reject if full.
    $max_students = (int) get_post_meta( $program_post->ID, 'max_students', true );
    if ( $max_students > 0 ) {
        $enrolled_count = new WP_Query( array(
            'post_type'      => 'enrollment',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => array(
                array( 'key' => 'enrollment_program', 'value' => $program_slug ),
            ),
        ) );
        if ( $enrolled_count->found_posts >= $max_students ) {
            wp_send_json_error( array( 'message' => 'Sorry, this program is currently full. Please contact our admissions office for availability.' ) );
        }
        wp_reset_postdata();
    }

    // ── Security: Privacy consent validation (Risk #16 — RA 10173) ──
    // WHY: Philippine Data Privacy Act requires explicit consent before
    // collecting personal information. Reject if not consented.
    $privacy_consented = sanitize_text_field( $_POST['privacy_consented'] ?? '0' );
    if ( $privacy_consented !== '1' ) {
        wp_send_json_error( array( 'message' => 'Please consent to the data privacy terms before submitting.' ) );
    }

    // ── Create the enrollment CPT post ──
    // The post title is the applicant's full name for easy scanning in the admin list
    $post_title = $first_name . ' ' . $last_name;
    
    $post_id = wp_insert_post( array(
        'post_title'  => $post_title,
        'post_type'   => 'enrollment',
        'post_status' => 'publish',
    ) );

    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( array( 'message' => 'Something went wrong. Please try again.' ) );
    }

    // ── Generate a unique Reference Number ──
    // Format: HC-YEAR-POSTID (e.g., HC-2026-105)
    $ref_no = 'HC-' . date( 'Y' ) . '-' . $post_id;

    // ── Save all form fields as post meta ──
    // WHY post_meta: Allows easy querying, filtering, and display in admin columns
    $meta_fields = array(
        'enrollment_ref_no'           => $ref_no,
        'enrollment_first_name'       => $first_name,
        'enrollment_last_name'        => $last_name,
        'enrollment_email'            => $email,
        'enrollment_phone'            => $phone,
        'enrollment_dob'              => $dob,
        'enrollment_sex'              => $sex,
        'enrollment_address'          => $address,
        'enrollment_guardian_name'    => $guardian_name,
        'enrollment_guardian_contact' => $guardian_contact,
        'enrollment_program'          => $program_slug,
        'enrollment_program_name'     => $program_name,
        'enrollment_payment_method'   => $payment_method,
        'enrollment_requirements'     => $requirements,
        'enrollment_status'           => 'new',  // Default status for fresh submissions
    );

    foreach ( $meta_fields as $key => $value ) {
        update_post_meta( $post_id, $key, $value );
    }

    // ── Send confirmation email to the student (Initial Welcome) ──
    hc_send_student_confirmation( $email, $first_name, $program_name );

    // ── Send detailed receipt email to the student ──
    hc_send_student_receipt( $post_id );

    // ── Send notification email to the admin ──
    hc_send_admin_notification( $first_name, $last_name, $email, $phone, $program_name, $payment_method, $post_id );

    // ── Return success response to JS ──
    // NOTE: Online payment gateway (QR PH) will be integrated in a future update.
    // When implemented, a 'checkout_url' key can be added here to redirect users.
    wp_send_json_success( array( 
        'message' => 'Enrollment submitted successfully!',
    ) );
}

// Register AJAX hooks for both logged-in and public users
add_action( 'wp_ajax_hc_submit_enrollment', 'hc_submit_enrollment' );
add_action( 'wp_ajax_nopriv_hc_submit_enrollment', 'hc_submit_enrollment' );


/**
 * Replace placeholders in email strings (e.g., {first_name}, {full_name})
 */
function hc_replace_placeholders( $string, $placeholders ) {
    foreach ( $placeholders as $key => $value ) {
        $string = str_replace( '{' . $key . '}', $value, $string );
    }
    return $string;
}


/**
 * Send a confirmation email to the student
 *
 * WHY: Students need immediate feedback that their application was received.
 * Uses wp_mail() with HTML content type for a professional, branded look.
 */
function hc_send_student_confirmation( $student_email, $first_name, $program_name ) {
    // Decode HTML entities for site name
    $site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
    
    // Get custom settings from Customizer with defaults
    $subject_raw = get_theme_mod( 'student_email_subject', 'Enrollment Received — ' . $site_name );
    $heading_raw = get_theme_mod( 'student_email_welcome_heading', 'Welcome, {first_name}!' );
    $body_raw    = get_theme_mod( 'student_email_welcome_body', "Thank you for choosing $site_name! We're excited that you're taking the first step toward your culinary journey. Our admissions team has received your application and is reviewing it." );

    // Replace placeholders
    $placeholders = array( 'first_name' => $first_name, 'site_name' => $site_name, 'program' => $program_name );
    $subject = hc_replace_placeholders( $subject_raw, $placeholders );
    $heading = hc_replace_placeholders( $heading_raw, $placeholders );
    $message = nl2br( hc_replace_placeholders( $body_raw, $placeholders ) );

    // Get school contact details from Customizer (with defaults)
    $phone_1   = get_theme_mod( 'phone_number_1', '(0917) 878 3880' );
    $phone_2   = get_theme_mod( 'phone_number_2', '(0917) 710 3221' );
    $sch_email = get_theme_mod( 'email_address', 'homeculinary@kingsgroup.com.ph' );
    $address   = get_theme_mod( 'school_address', 'KINGS Building, 97 Doña Soledad, Better Living, Parañaque City' );

    // Get social media URLs from Customizer
    $facebook_url  = get_theme_mod( 'facebook_url', 'https://www.facebook.com/HomeCulinarySchool/' );
    $instagram_url = get_theme_mod( 'instagram_url', 'https://www.instagram.com/homeculinaryph' );

    // Link to the brand's actual public website
    $site_url = 'https://homeculinaryschool.com';
    $logo_url = $site_url . '/wp-content/themes/home-culinary/assets/logo/Horizontal%20-%20White%20and%20Colored.png';
    $icon_url = $site_url . '/wp-content/themes/home-culinary/assets/logo/Icon%20-%20Colored.png';

    // Build a polished, branded HTML email
    $body = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body style="margin:0; padding:0; background:#f4f4f2; -webkit-font-smoothing:antialiased;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f2; padding:40px 16px;">
    <tr><td align="center">

    <!-- Outer container with shadow -->
    <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:16px; overflow:hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.10);">

        <!-- HEADER: Brand logo on teal background -->
        <tr>
            <td style="background:#0a3428; padding:36px 24px 28px; text-align:center;">
                <a href="' . esc_url( $site_url ) . '" target="_blank" style="text-decoration:none;">
                    <img src="' . esc_url( $logo_url ) . '" alt="' . esc_attr( $site_name ) . '" width="280" style="display:block; margin:0 auto; width:280px; max-width:80%; height:auto; color:#C4972A; font-family:Georgia,serif; font-size:22px; font-weight:700;">
                </a>
            </td>
        </tr>

        <!-- SUCCESS BANNER with checkmark -->
        <tr>
            <td style="background:linear-gradient(135deg, #C4972A 0%, #d4a73a 100%); background-color:#C4972A; padding:16px 24px; text-align:center;">
                <p style="color:#ffffff; font-family:Arial,Helvetica,sans-serif; font-size:14px; font-weight:700; margin:0; letter-spacing:1px;">
                    APPLICATION RECEIVED SUCCESSFULLY
                </p>
            </td>
        </tr>

        <!-- WELCOME MESSAGE -->
        <tr>
            <td style="padding:40px 36px 24px;">
                <h2 style="color:#0a3428; font-family:Georgia,\'Times New Roman\',serif; font-size:24px; margin:0 0 18px; font-weight:700;">
                    ' . esc_html( $heading ) . '
                </h2>
                <p style="color:#555; font-family:Arial,Helvetica,sans-serif; font-size:15px; line-height:1.8; margin:0;">
                    ' . wp_kses_post( $message ) . '
                </p>
            </td>
        </tr>' .

        // PROGRAM CARD (only shown if a program was selected)
        ( $program_name ? '
        <tr>
            <td style="padding:0 36px 28px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="background:#faf8f4; border-radius:12px; border-left:5px solid #C4972A; overflow:hidden;">
                    <tr>
                        <td style="padding:24px 28px;">
                            <p style="color:#999; font-family:Arial,Helvetica,sans-serif; font-size:10px; text-transform:uppercase; letter-spacing:2px; margin:0 0 8px; font-weight:600;">Selected Program</p>
                            <p style="color:#0a3428; font-family:Georgia,\'Times New Roman\',serif; font-size:20px; font-weight:700; margin:0; line-height:1.4;">' . esc_html( $program_name ) . '</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>' : '' ) . '

        <!-- WHAT HAPPENS NEXT — Numbered step circles -->
        <tr>
            <td style="padding:0 36px 32px;">
                <h3 style="color:#0a3428; font-family:Arial,Helvetica,sans-serif; font-size:13px; margin:0 0 20px; text-transform:uppercase; letter-spacing:2px; font-weight:700;">What Happens Next</h3>

                <!-- Step 1 -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:16px;">
                    <tr>
                        <td width="44" valign="top" style="padding-top:2px;">
                            <table cellpadding="0" cellspacing="0"><tr>
                                <td style="background:#C4972A; width:36px; height:36px; border-radius:50%; text-align:center; vertical-align:middle; color:#fff; font-family:Georgia,serif; font-size:16px; font-weight:700; line-height:36px;">1</td>
                            </tr></table>
                        </td>
                        <td style="padding:4px 0 0 12px; font-family:Arial,Helvetica,sans-serif; font-size:14px; color:#555; line-height:1.7;">
                            <strong style="color:#333;">Application Review</strong><br>
                            Our admissions team will carefully review your submitted information.
                        </td>
                    </tr>
                </table>

                <!-- Step 2 -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:16px;">
                    <tr>
                        <td width="44" valign="top" style="padding-top:2px;">
                            <table cellpadding="0" cellspacing="0"><tr>
                                <td style="background:#C4972A; width:36px; height:36px; border-radius:50%; text-align:center; vertical-align:middle; color:#fff; font-family:Georgia,serif; font-size:16px; font-weight:700; line-height:36px;">2</td>
                            </tr></table>
                        </td>
                        <td style="padding:4px 0 0 12px; font-family:Arial,Helvetica,sans-serif; font-size:14px; color:#555; line-height:1.7;">
                            <strong style="color:#333;">We\'ll Reach Out</strong><br>
                            Expect a call or email within <strong style="color:#0a3428;">2–3 business days</strong>.
                        </td>
                    </tr>
                </table>

                <!-- Step 3 -->
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td width="44" valign="top" style="padding-top:2px;">
                            <table cellpadding="0" cellspacing="0"><tr>
                                <td style="background:#C4972A; width:36px; height:36px; border-radius:50%; text-align:center; vertical-align:middle; color:#fff; font-family:Georgia,serif; font-size:16px; font-weight:700; line-height:36px;">3</td>
                            </tr></table>
                        </td>
                        <td style="padding:4px 0 0 12px; font-family:Arial,Helvetica,sans-serif; font-size:14px; color:#555; line-height:1.7;">
                            <strong style="color:#333;">Complete Your Enrollment</strong><br>
                            Prepare your documents and visit the campus to finalize registration.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- DECORATIVE DIVIDER -->
        <tr>
            <td style="padding:0 36px;">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="border-top:2px solid #f0ece5;"></td>
                        <td width="60" style="text-align:center; padding:0 12px;">
                            <span style="color:#C4972A; font-size:16px;">&#9830;</span>
                        </td>
                        <td style="border-top:2px solid #f0ece5;"></td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- CONTACT INFO -->
        <tr>
            <td style="padding:28px 36px;">
                <h3 style="color:#0a3428; font-family:Arial,Helvetica,sans-serif; font-size:13px; margin:0 0 18px; text-transform:uppercase; letter-spacing:2px; font-weight:700;">Get In Touch</h3>
                <table width="100%" cellpadding="0" cellspacing="0" style="font-family:Arial,Helvetica,sans-serif; font-size:13px; color:#666;">
                    <tr>
                        <td style="padding:6px 0; vertical-align:middle;">
                            <strong style="color:#0a3428;">Phone:&nbsp;&nbsp;</strong>' . esc_html( $phone_1 ) . '&nbsp;&nbsp;|&nbsp;&nbsp;' . esc_html( $phone_2 ) . '
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0; vertical-align:middle;">
                            <strong style="color:#0a3428;">Email:&nbsp;&nbsp;</strong><a href="mailto:' . esc_attr( $sch_email ) . '" style="color:#1a7a6d; text-decoration:none;">' . esc_html( $sch_email ) . '</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0; vertical-align:middle;">
                            <strong style="color:#0a3428;">Address:&nbsp;&nbsp;</strong>' . esc_html( $address ) . '
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- FOOTER: Branding, social links, legal -->
        <tr>
            <td style="background:#0a3428; padding:32px 36px; text-align:center;">
                <a href="' . esc_url( $site_url ) . '" target="_blank" style="text-decoration:none;">
                    <img src="' . esc_url( $icon_url ) . '" alt="" width="40" height="40" style="display:block; margin:0 auto 12px; width:40px; height:auto;">
                </a>
                <p style="color:#C4972A; font-family:Georgia,serif; font-size:16px; margin:0 0 4px; font-weight:700;">
                    <a href="' . esc_url( $site_url ) . '" target="_blank" style="color:#C4972A; text-decoration:none;">' . esc_html( $site_name ) . '</a>
                </p>
                <p style="color:#a8bfb6; font-family:Arial,Helvetica,sans-serif; font-size:12px; margin:0 0 20px; font-style:italic;">
                    An avenue for continuing education.
                </p>

                <!-- Social media links -->
                <table cellpadding="0" cellspacing="0" style="margin:0 auto;">
                    <tr>' .
                        ( $facebook_url ? '
                        <td style="padding:0 8px;">
                            <a href="' . esc_url( $facebook_url ) . '" target="_blank" style="color:#a8bfb6; font-family:Arial,Helvetica,sans-serif; font-size:12px; text-decoration:none;">Facebook</a>
                        </td>' : '' ) .
                        ( $facebook_url && $instagram_url ? '
                        <td style="color:#6b8a80; padding:0 4px; font-size:12px;">&middot;</td>' : '' ) .
                        ( $instagram_url ? '
                        <td style="padding:0 8px;">
                            <a href="' . esc_url( $instagram_url ) . '" target="_blank" style="color:#a8bfb6; font-family:Arial,Helvetica,sans-serif; font-size:12px; text-decoration:none;">Instagram</a>
                        </td>' : '' ) . '
                    </tr>
                </table>

                <p style="color:#6b8a80; font-family:Arial,Helvetica,sans-serif; font-size:11px; margin:20px 0 0; line-height:1.6;">
                    This is an automated confirmation. Please do not reply directly to this email.<br>
                    &copy; ' . date( 'Y' ) . ' ' . esc_html( $site_name ) . '. All rights reserved.
                </p>
            </td>
        </tr>

    </table>

    </td></tr>
    </table>
    </body>
    </html>';

    // Set email headers for HTML content
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $site_name . ' <' . get_option( 'admin_email' ) . '>',
    );

    wp_mail( $student_email, $subject, $body, $headers );
}


/**
 * Send a notification email to the admin when a new enrollment is submitted
 *
 * WHY: Admin needs to know immediately when someone enrolls so they can follow up.
 */
function hc_send_admin_notification( $first_name, $last_name, $email, $phone, $program_name, $payment_method, $post_id ) {
    $admin_email = get_option( 'admin_email' );
    $site_name   = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
    
    // Get custom settings from Customizer with defaults
    $subject_raw = get_theme_mod( 'admin_email_subject', 'New Enrollment — {full_name}' );
    $intro_raw   = get_theme_mod( 'admin_email_intro', 'A new student has just submitted an enrollment application through the website. Here is a summary of their details:' );

    // Replace placeholders
    $placeholders = array( 
        'full_name'  => $first_name . ' ' . $last_name,
        'first_name' => $first_name,
        'last_name'  => $last_name,
        'site_name'  => $site_name,
        'program'    => $program_name
    );
    $subject = hc_replace_placeholders( $subject_raw, $placeholders );
    $intro   = nl2br( hc_replace_placeholders( $intro_raw, $placeholders ) );

    // Link to the enrollment post in the WP admin
    $admin_url = admin_url( 'post.php?post=' . $post_id . '&action=edit' );

    // Link to the brand\'s actual public website
    $site_url = 'https://homeculinaryschool.com';
    $logo_url = $site_url . '/wp-content/themes/home-culinary/assets/logo/Horizontal%20-%20White%20and%20Colored.png';
    $icon_url = $site_url . '/wp-content/themes/home-culinary/assets/logo/Icon%20-%20Colored.png';

    $body = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body style="margin:0; padding:0; background:#f4f4f2; -webkit-font-smoothing:antialiased;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f2; padding:40px 16px;">
    <tr><td align="center">

    <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:16px; overflow:hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.10);">

        <!-- HEADER: Brand logo on teal background -->
        <tr>
            <td style="background:#0a3428; padding:32px 24px; text-align:center;">
                <img src="' . esc_url( $logo_url ) . '" alt="' . esc_attr( $site_name ) . '" width="240" style="display:block; margin:0 auto; width:240px; max-width:80%; height:auto; color:#C4972A; font-family:Georgia,serif; font-size:20px; font-weight:700;">
            </td>
        </tr>

        <!-- STATUS BANNER -->
        <tr>
            <td style="background:#C4972A; padding:14px 24px; text-align:center;">
                <p style="color:#ffffff; font-family:Arial,sans-serif; font-size:13px; font-weight:700; margin:0; letter-spacing:1px; text-transform:uppercase;">
                    New Enrollment Received
                </p>
            </td>
        </tr>

        <!-- INTRO -->
        <tr>
            <td style="padding:40px 36px 20px;">
                <h2 style="color:#0a3428; font-family:Georgia,serif; font-size:22px; margin:0 0 12px; font-weight:700;">
                    Hello Admin,
                </h2>
                <p style="color:#555; font-family:Arial,sans-serif; font-size:15px; line-height:1.6; margin:0;">
                    ' . wp_kses_post( $intro ) . '
                </p>
            </td>
        </tr>

        <!-- APPLICANT DATA TABLE -->
        <tr>
            <td style="padding:0 36px 32px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="background:#faf8f4; border-radius:12px; border:1px solid #f0ece5; overflow:hidden;">
                    <tr>
                        <td style="padding:24px;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="font-family:Arial,sans-serif; font-size:14px;">
                                <tr>
                                    <td style="padding:8px 0; color:#888; width:120px; border-bottom:1px solid #eee;">Full Name</td>
                                    <td style="padding:8px 0; font-weight:700; color:#0a3428; border-bottom:1px solid #eee;">' . esc_html( $first_name . ' ' . $last_name ) . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#888; border-bottom:1px solid #eee;">Program</td>
                                    <td style="padding:8px 0; font-weight:700; color:#b57e0f; border-bottom:1px solid #eee;">' . esc_html( $program_name ) . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#888; border-bottom:1px solid #eee;">Email</td>
                                    <td style="padding:8px 0; border-bottom:1px solid #eee;"><a href="mailto:' . esc_attr( $email ) . '" style="color:#1a7a6d; text-decoration:none;">' . esc_html( $email ) . '</a></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#888; border-bottom:1px solid #eee;">Phone</td>
                                    <td style="padding:8px 0; border-bottom:1px solid #eee;">' . esc_html( $phone ) . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#888;">Payment</td>
                                    <td style="padding:8px 0;">' . esc_html( ucwords( str_replace( '-', ' ', $payment_method ) ) ) . '</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- CTA BUTTON: Primary Brand Crimson -->
        <tr>
            <td style="padding:0 36px 40px; text-align:center;">
                <a href="' . esc_url( $admin_url ) . '" 
                   style="display:inline-block; background:#93061b; color:#ffffff; padding:16px 36px; text-decoration:none; border-radius:8px; font-weight:700; font-family:Arial,sans-serif; font-size:14px; letter-spacing:0.5px; box-shadow: 0 4px 12px rgba(147,6,27,0.2);">
                    View Full Application &rarr;
                </a>
            </td>
        </tr>

        <!-- FOOTER -->
        <tr>
            <td style="background:#0a3428; padding:32px 36px; text-align:center;">
                <img src="' . esc_url( $icon_url ) . '" alt="" width="32" height="32" style="display:block; margin:0 auto 12px; width:32px; height:auto;">
                <p style="color:#C4972A; font-family:Georgia,serif; font-size:15px; margin:0 0 4px; font-weight:700;">
                    ' . esc_html( $site_name ) . '
                </p>
                <p style="color:#a8bfb6; font-family:Arial,sans-serif; font-size:11px; margin:0;">
                    Automated Notification &bull; Enrollment System
                </p>
            </td>
        </tr>

    </table>

    </td></tr>
    </table>
    </body>
    </html>';

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $site_name . ' <' . $admin_email . '>',
    );

    wp_mail( $admin_email, $subject, $body, $headers );
}


/**
 * Send a detailed receipt email to the student
 *
 * WHY: Provides a formal record of enrollment with a unique reference number.
 */
function hc_send_student_receipt( $post_id ) {
    $site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
    $site_url  = 'https://homeculinaryschool.com';
    $logo_url  = $site_url . '/wp-content/themes/home-culinary/assets/logo/Horizontal%20-%20White%20and%20Colored.png';
    $icon_url  = $site_url . '/wp-content/themes/home-culinary/assets/logo/Icon%20-%20Colored.png';

    // Get all enrollment data
    $first_name     = get_post_meta( $post_id, 'enrollment_first_name', true );
    $last_name      = get_post_meta( $post_id, 'enrollment_last_name', true );
    $student_email  = get_post_meta( $post_id, 'enrollment_email', true );
    $phone          = get_post_meta( $post_id, 'enrollment_phone', true );
    $program_name   = get_post_meta( $post_id, 'enrollment_program_name', true );
    $payment_method = get_post_meta( $post_id, 'enrollment_payment_method', true );
    $ref_no         = get_post_meta( $post_id, 'enrollment_ref_no', true );
    $dob            = get_post_meta( $post_id, 'enrollment_dob', true );
    $address        = get_post_meta( $post_id, 'enrollment_address', true );

    $subject = 'Enrollment Receipt — ' . $ref_no;

    $body = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body style="margin:0; padding:0; background:#f4f4f2; -webkit-font-smoothing:antialiased; font-family:Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f2; padding:40px 16px;">
    <tr><td align="center">

    <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:16px; overflow:hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.10);">

        <!-- HEADER -->
        <tr>
            <td style="background:#0a3428; padding:32px 24px; text-align:center;">
                <img src="' . esc_url( $logo_url ) . '" alt="' . esc_attr( $site_name ) . '" width="240" style="display:block; margin:0 auto; width:240px; max-width:80%; height:auto;">
            </td>
        </tr>

        <!-- RECEIPT TITLE -->
        <tr>
            <td style="padding:40px 36px 10px;">
                <h1 style="color:#0a3428; font-family:Georgia,serif; font-size:28px; margin:0; font-weight:700; text-align:center;">Official Receipt</h1>
                <p style="color:#C4972A; font-size:16px; font-weight:700; text-align:center; margin:10px 0 0; letter-spacing:1px;">REFERENCE #: ' . esc_html( $ref_no ) . '</p>
            </td>
        </tr>

        <!-- INTRO -->
        <tr>
            <td style="padding:20px 36px;">
                <p style="color:#555; font-size:15px; line-height:1.6; margin:0; text-align:center;">
                    Dear <strong>' . esc_html( $first_name ) . '</strong>, please keep this receipt for your records. You may be asked to present your reference number during the final step of your enrollment.
                </p>
            </td>
        </tr>

        <!-- DETAILS BOX -->
        <tr>
            <td style="padding:0 36px 40px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="background:#faf8f4; border-radius:12px; border:1px solid #f0ece5; overflow:hidden;">
                    <tr>
                        <td style="padding:30px;">
                            <h3 style="color:#0a3428; font-size:13px; margin:0 0 20px; text-transform:uppercase; letter-spacing:2px; border-bottom:2px solid #C4972A; padding-bottom:8px; display:inline-block;">Enrollment Summary</h3>
                            
                            <table width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                                <tr>
                                    <td style="padding:10px 0; color:#888; width:140px; border-bottom:1px solid #eee;">Student Name</td>
                                    <td style="padding:10px 0; font-weight:700; color:#0a3428; border-bottom:1px solid #eee;">' . esc_html( $first_name . ' ' . $last_name ) . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0; color:#888; border-bottom:1px solid #eee;">Program Applied</td>
                                    <td style="padding:10px 0; font-weight:700; color:#b57e0f; border-bottom:1px solid #eee;">' . esc_html( $program_name ) . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0; color:#888; border-bottom:1px solid #eee;">Date of Birth</td>
                                    <td style="padding:10px 0; border-bottom:1px solid #eee;">' . esc_html( $dob ) . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0; color:#888; border-bottom:1px solid #eee;">Contact Number</td>
                                    <td style="padding:10px 0; border-bottom:1px solid #eee;">' . esc_html( $phone ) . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0; color:#888; border-bottom:1px solid #eee;">Payment Method</td>
                                    <td style="padding:10px 0; border-bottom:1px solid #eee; text-transform:capitalize;">' . esc_html( str_replace('-', ' ', $payment_method) ) . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0; color:#888;">Submission Date</td>
                                    <td style="padding:10px 0;">' . date('F j, Y') . '</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- INSTRUCTIONS -->
        <tr>
            <td style="padding:0 36px 40px;">
                <div style="background:#0a3428; border-radius:12px; padding:24px; color:#ffffff;">
                    <h4 style="margin:0 0 10px; color:#C4972A; text-transform:uppercase; font-size:12px; letter-spacing:1px;">Important Reminder</h4>
                    <p style="margin:0; font-size:14px; line-height:1.6; color:#a8bfb6;">
                        Please bring the original copies of your submitted documents when you visit the campus. Your reference number <strong>' . esc_html( $ref_no ) . '</strong> will expedite your registration process.
                    </p>
                </div>
            </td>
        </tr>

        <!-- FOOTER -->
        <tr>
            <td style="background:#0a3428; padding:32px 36px; text-align:center; border-top:1px solid rgba(255,255,255,0.1);">
                <img src="' . esc_url( $icon_url ) . '" alt="" width="32" height="32" style="display:block; margin:0 auto 12px; width:32px; height:auto;">
                <p style="color:#C4972A; font-family:Georgia,serif; font-size:15px; margin:0 0 4px; font-weight:700;">
                    ' . esc_html( $site_name ) . '
                </p>
                <p style="color:#6b8a80; font-size:11px; margin:10px 0 0;">
                    This is an official enrollment receipt generated by the ' . esc_html( $site_name ) . ' portal.
                </p>
            </td>
        </tr>

    </table>

    </td></tr>
    </table>
    </body>
    </html>';

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $site_name . ' <' . get_option( 'admin_email' ) . '>',
    );

    wp_mail( $student_email, $subject, $body, $headers );
}

