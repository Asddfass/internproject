<?php
/**
 * ACF Field Groups for All Page Templates
 * Separated from functions.php for maintainability.
 * @package home-culinary
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function home_culinary_register_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

    // ========== COURSE CPT ==========
    acf_add_local_field_group(array(
        'key' => 'group_course_details', 'title' => 'Course Settings',
        'fields' => array(
            array('key'=>'field_course_tab_hero','label'=>'Hero Section','type'=>'tab'),
            array('key'=>'field_course_hero_image_1','label'=>'Hero Image 1','name'=>'hero_image_1','type'=>'image','return_format'=>'url'),
            array('key'=>'field_course_hero_image_2','label'=>'Hero Image 2','name'=>'hero_image_2','type'=>'image','return_format'=>'url'),
            array('key'=>'field_course_hero_image_3','label'=>'Hero Image 3','name'=>'hero_image_3','type'=>'image','return_format'=>'url'),
            array('key'=>'field_course_page_label','label'=>'Page Label','name'=>'page_label','type'=>'text'),
            array('key'=>'field_course_tab_details','label'=>'Course Details','type'=>'tab'),
            array('key'=>'field_certification_level','label'=>'Certification','name'=>'certification_level','type'=>'text','default_value'=>'NC II Certification'),
            array('key'=>'field_tuition_fee','label'=>'Tuition Fee','name'=>'tuition_fee','type'=>'text'),
            array('key'=>'field_schedule','label'=>'Schedule','name'=>'schedule','type'=>'text','default_value'=>'Monday to Saturday'),
            array('key'=>'field_duration','label'=>'Duration','name'=>'duration','type'=>'text'),
        ),
        'location' => array(array(array('param'=>'post_type','operator'=>'==','value'=>'course'))),
    ));

    // ========== SHORT COURSE CPT ==========
    acf_add_local_field_group(array(
        'key' => 'group_short_course_details', 'title' => 'Short Course Settings',
        'fields' => array(
            array('key'=>'field_sc_tab_hero','label'=>'Hero Section','type'=>'tab'),
            array('key'=>'field_sc_hero_image_1','label'=>'Hero Image 1','name'=>'hero_image_1','type'=>'image','return_format'=>'url'),
            array('key'=>'field_sc_hero_image_2','label'=>'Hero Image 2','name'=>'hero_image_2','type'=>'image','return_format'=>'url'),
            array('key'=>'field_sc_hero_image_3','label'=>'Hero Image 3','name'=>'hero_image_3','type'=>'image','return_format'=>'url'),
            array('key'=>'field_sc_page_label','label'=>'Page Label','name'=>'page_label','type'=>'text'),
            array('key'=>'field_sc_tab_details','label'=>'Short Course Details','type'=>'tab'),
            array('key'=>'field_sc_course_type','label'=>'Course Type','name'=>'course_type','type'=>'text','default_value'=>'Short Course'),
            array('key'=>'field_sc_tuition_fee','label'=>'Tuition Fee','name'=>'tuition_fee','type'=>'text'),
            array('key'=>'field_sc_schedule','label'=>'Schedule','name'=>'schedule','type'=>'text','default_value'=>'Monday to Friday'),
            array('key'=>'field_sc_duration','label'=>'Duration','name'=>'duration','type'=>'text','default_value'=>'5 days'),
        ),
        'location' => array(array(array('param'=>'post_type','operator'=>'==','value'=>'short_course'))),
    ));

    // ========== HOMEPAGE ==========
    acf_add_local_field_group(array(
        'key' => 'group_front_page', 'title' => 'Homepage Settings',
        'fields' => array(
            array('key'=>'field_fp_tab_hero','label'=>'Hero','type'=>'tab'),
            array('key'=>'field_fp_hero_image_1','label'=>'Image 1','name'=>'hero_image_1','type'=>'image','return_format'=>'url'),
            array('key'=>'field_fp_hero_image_2','label'=>'Image 2','name'=>'hero_image_2','type'=>'image','return_format'=>'url'),
            array('key'=>'field_fp_hero_image_3','label'=>'Image 3','name'=>'hero_image_3','type'=>'image','return_format'=>'url'),
            array('key'=>'field_fp_hero_image_4','label'=>'Image 4','name'=>'hero_image_4','type'=>'image','return_format'=>'url'),
            array('key'=>'field_fp_hero_image_5','label'=>'Image 5','name'=>'hero_image_5','type'=>'image','return_format'=>'url'),
            array('key'=>'field_fp_hero_label','label'=>'Label','name'=>'hero_label','type'=>'text'),
            array('key'=>'field_fp_hero_title','label'=>'Title','name'=>'hero_title','type'=>'text'),
            array('key'=>'field_fp_hero_subtitle','label'=>'Subtitle','name'=>'hero_subtitle','type'=>'textarea'),
            array('key'=>'field_fp_tab_courses','label'=>'Courses Section','type'=>'tab'),
            array('key'=>'field_fp_courses_label','label'=>'Label','name'=>'courses_label','type'=>'text'),
            array('key'=>'field_fp_courses_title','label'=>'Title','name'=>'courses_title','type'=>'text'),
            array('key'=>'field_fp_courses_subtitle','label'=>'Subtitle','name'=>'courses_subtitle','type'=>'textarea'),
            array('key'=>'field_fp_tab_sc','label'=>'Short Courses Section','type'=>'tab'),
            array('key'=>'field_fp_sc_label','label'=>'Label','name'=>'short_courses_label','type'=>'text'),
            array('key'=>'field_fp_sc_title','label'=>'Title','name'=>'short_courses_title','type'=>'text'),
            array('key'=>'field_fp_sc_subtitle','label'=>'Subtitle','name'=>'short_courses_subtitle','type'=>'textarea'),
            array('key'=>'field_fp_tab_vision','label'=>'Vision','type'=>'tab'),
            array('key'=>'field_fp_vision_quote','label'=>'Vision Quote','name'=>'vision_quote','type'=>'textarea'),
            array('key'=>'field_fp_tab_testimonials','label'=>'Testimonials Section','type'=>'tab'),
            array('key'=>'field_fp_test_label','label'=>'Label','name'=>'testimonials_label','type'=>'text'),
            array('key'=>'field_fp_test_title','label'=>'Title','name'=>'testimonials_title','type'=>'text'),
            array('key'=>'field_fp_tab_cta','label'=>'CTA Section','type'=>'tab'),
            array('key'=>'field_fp_cta_label','label'=>'Label','name'=>'cta_label','type'=>'text'),
            array('key'=>'field_fp_cta_title','label'=>'Title','name'=>'cta_title','type'=>'text'),
            array('key'=>'field_fp_cta_subtitle','label'=>'Subtitle','name'=>'cta_subtitle','type'=>'textarea'),
        ),
        'location' => array(array(array('param'=>'page_type','operator'=>'==','value'=>'front_page'))),
    ));

    // ========== ABOUT PAGE ==========
    acf_add_local_field_group(array(
        'key' => 'group_about_page', 'title' => 'About Page Settings',
        'fields' => array(
            // --- Hero ---
            array('key'=>'field_about_tab_hero','label'=>'Hero','type'=>'tab'),
            array('key'=>'field_about_hero_image_1','label'=>'Image 1','name'=>'hero_image_1','type'=>'image','return_format'=>'url'),
            array('key'=>'field_about_hero_image_2','label'=>'Image 2','name'=>'hero_image_2','type'=>'image','return_format'=>'url'),
            array('key'=>'field_about_hero_image_3','label'=>'Image 3','name'=>'hero_image_3','type'=>'image','return_format'=>'url'),
            array('key'=>'field_about_page_label','label'=>'Page Label','name'=>'page_label','type'=>'text'),
            array('key'=>'field_about_hero_title','label'=>'Title','name'=>'hero_title','type'=>'text'),
            // --- Who We Are ---
            array('key'=>'field_about_tab_who','label'=>'Who We Are','type'=>'tab'),
            array('key'=>'field_about_who_image','label'=>'Image','name'=>'who_we_are_image','type'=>'image','return_format'=>'url'),
            array('key'=>'field_about_who_label','label'=>'Label','name'=>'who_label','type'=>'text'),
            array('key'=>'field_about_who_title','label'=>'Title','name'=>'who_title','type'=>'text'),
            array('key'=>'field_about_who_content','label'=>'Content','name'=>'who_content','type'=>'wysiwyg'),
            // --- How We Prepare ---
            array('key'=>'field_about_tab_prepare','label'=>'How We Prepare','type'=>'tab'),
            array('key'=>'field_about_prepare_label','label'=>'Label','name'=>'prepare_label','type'=>'text'),
            array('key'=>'field_about_prepare_title','label'=>'Title','name'=>'prepare_title','type'=>'text'),
            array('key'=>'field_about_prepare_content','label'=>'Content','name'=>'prepare_content','type'=>'wysiwyg'),
            array('key'=>'field_about_prepare_image','label'=>'Image','name'=>'prepare_image','type'=>'image','return_format'=>'url'),
            // --- Where We're Headed ---
            array('key'=>'field_about_tab_headed','label'=>'Where We\'re Headed','type'=>'tab'),
            array('key'=>'field_about_headed_label','label'=>'Label','name'=>'headed_label','type'=>'text'),
            array('key'=>'field_about_headed_title','label'=>'Title','name'=>'headed_title','type'=>'text'),
            array('key'=>'field_about_headed_content','label'=>'Content','name'=>'headed_content','type'=>'wysiwyg'),
            array('key'=>'field_about_headed_image','label'=>'Image','name'=>'headed_image','type'=>'image','return_format'=>'url'),
            // --- How We Teach ---
            array('key'=>'field_about_tab_teach','label'=>'How We Teach','type'=>'tab'),
            array('key'=>'field_about_teach_label','label'=>'Label','name'=>'teach_label','type'=>'text'),
            array('key'=>'field_about_teach_title','label'=>'Title','name'=>'teach_title','type'=>'text'),
            array('key'=>'field_about_teach_content','label'=>'Content','name'=>'teach_content','type'=>'wysiwyg','delay'=>1),
            array('key'=>'field_about_teach_image','label'=>'Image','name'=>'teach_image','type'=>'image','return_format'=>'url'),
            // --- Who We Serve ---
            array('key'=>'field_about_tab_serve','label'=>'Who We Serve','type'=>'tab'),
            array('key'=>'field_about_serve_label','label'=>'Label','name'=>'serve_label','type'=>'text'),
            array('key'=>'field_about_serve_title','label'=>'Title','name'=>'serve_title','type'=>'text'),
            array('key'=>'field_about_serve_subtitle','label'=>'Subtitle','name'=>'serve_subtitle','type'=>'textarea'),
            array('key'=>'field_about_serve_c1_title','label'=>'Card 1 Title','name'=>'serve_card_1_title','type'=>'text','default_value'=>'Career Starters'),
            array('key'=>'field_about_serve_c1_desc','label'=>'Card 1 Description','name'=>'serve_card_1_desc','type'=>'textarea','default_value'=>'Fresh graduates and career changers looking to enter the culinary and hospitality industry.'),
            array('key'=>'field_about_serve_c2_title','label'=>'Card 2 Title','name'=>'serve_card_2_title','type'=>'text','default_value'=>'Professionals'),
            array('key'=>'field_about_serve_c2_desc','label'=>'Card 2 Description','name'=>'serve_card_2_desc','type'=>'textarea','default_value'=>'Working professionals seeking growth, certification, and new competencies in their field.'),
            array('key'=>'field_about_serve_c3_title','label'=>'Card 3 Title','name'=>'serve_card_3_title','type'=>'text','default_value'=>'Food Lovers'),
            array('key'=>'field_about_serve_c3_desc','label'=>'Card 3 Description','name'=>'serve_card_3_desc','type'=>'textarea','default_value'=>'Passionate individuals who want to sharpen their culinary skills for personal enrichment.'),
            array('key'=>'field_about_serve_c4_title','label'=>'Card 4 Title','name'=>'serve_card_4_title','type'=>'text','default_value'=>'Young Learners'),
            array('key'=>'field_about_serve_c4_desc','label'=>'Card 4 Description','name'=>'serve_card_4_desc','type'=>'textarea','default_value'=>'Young aspiring chefs eager to begin their culinary journey with a solid, hands-on foundation.'),
            array('key'=>'field_about_serve_c5_title','label'=>'Card 5 Title','name'=>'serve_card_5_title','type'=>'text'),
            array('key'=>'field_about_serve_c5_desc','label'=>'Card 5 Description','name'=>'serve_card_5_desc','type'=>'textarea'),
            array('key'=>'field_about_serve_c6_title','label'=>'Card 6 Title','name'=>'serve_card_6_title','type'=>'text'),
            array('key'=>'field_about_serve_c6_desc','label'=>'Card 6 Description','name'=>'serve_card_6_desc','type'=>'textarea'),
            // --- Rates CTA ---
            array('key'=>'field_about_tab_rates','label'=>'Rates Section','type'=>'tab'),
            array('key'=>'field_about_rates_label','label'=>'Label','name'=>'rates_label','type'=>'text'),
            array('key'=>'field_about_rates_title','label'=>'Title','name'=>'rates_title','type'=>'text'),
            array('key'=>'field_about_rates_subtitle','label'=>'Subtitle','name'=>'rates_subtitle','type'=>'textarea'),
            // --- CTA ---
            array('key'=>'field_about_tab_cta','label'=>'CTA','type'=>'tab'),
            array('key'=>'field_about_cta_quote','label'=>'Quote','name'=>'cta_quote','type'=>'textarea'),
        ),
        'location' => array(array(array('param'=>'page_template','operator'=>'==','value'=>'template-about.php'))),
    ));

    // ========== ADMISSIONS PAGE ==========
    acf_add_local_field_group(array(
        'key' => 'group_admissions_page', 'title' => 'Admissions Settings',
        'fields' => array(
            array('key'=>'field_adm_tab_hero','label'=>'Hero','type'=>'tab'),
            array('key'=>'field_adm_hero_image_1','label'=>'Image 1','name'=>'hero_image_1','type'=>'image','return_format'=>'url'),
            array('key'=>'field_adm_hero_image_2','label'=>'Image 2','name'=>'hero_image_2','type'=>'image','return_format'=>'url'),
            array('key'=>'field_adm_hero_image_3','label'=>'Image 3','name'=>'hero_image_3','type'=>'image','return_format'=>'url'),
            array('key'=>'field_adm_page_label','label'=>'Page Label','name'=>'page_label','type'=>'text','default_value'=>'Join Us'),
            array('key'=>'field_adm_hero_subtitle','label'=>'Subtitle','name'=>'hero_subtitle','type'=>'textarea','default_value'=>'Your journey to a rewarding career starts here. Learn about our enrollment process, requirements, and policies.'),
            array('key'=>'field_adm_tab_process','label'=>'Admissions Process','type'=>'tab'),
            array('key'=>'field_adm_step1_title','label'=>'Step 1 Title','name'=>'step_1_title','type'=>'text','default_value'=>'Evaluation'),
            array('key'=>'field_adm_step1_desc','label'=>'Step 1 Description','name'=>'step_1_desc','type'=>'textarea','default_value'=>"Submit your application for review. Admissions are on a rolling basis — there's no fixed deadline, so you can apply anytime."),
            array('key'=>'field_adm_step2_title','label'=>'Step 2 Title','name'=>'step_2_title','type'=>'text','default_value'=>'Interview'),
            array('key'=>'field_adm_step2_desc','label'=>'Step 2 Description','name'=>'step_2_desc','type'=>'textarea','default_value'=>'Meet with our admissions team for an interview that assesses your interest, motivation, and leadership potential in the culinary field.'),
            array('key'=>'field_adm_step3_title','label'=>'Step 3 Title','name'=>'step_3_title','type'=>'text','default_value'=>'Decision'),
            array('key'=>'field_adm_step3_desc','label'=>'Step 3 Description','name'=>'step_3_desc','type'=>'textarea','default_value'=>"You'll receive one of three outcomes: Accepted, Waitlisted, or Not Admitted. Accepted students can proceed directly to enrollment."),
            array('key'=>'field_adm_tab_policy','label'=>'Policies','type'=>'tab'),
            array('key'=>'field_adm_policy_label','label'=>'Policy Label','name'=>'policy_label','type'=>'text','default_value'=>'Enrollment Policies'),
            array('key'=>'field_adm_policy_title','label'=>'Policy Title','name'=>'policy_title','type'=>'text','default_value'=>'Tuition & Fees'),
            array('key'=>'field_adm_policy_content','label'=>'Policy Content','name'=>'policy_content','type'=>'wysiwyg','tabs'=>'all','toolbar'=>'full','media_upload'=>1,'delay'=>1,'default_value'=>'<p>A 60% tuition fee collection is required upon enrollment. The remaining 40% is payable within the term according to the agreed payment schedule.</p><p>For private sector applicants, a reservation fee is required to secure your slot. This fee is non-refundable but will be deducted from your total tuition upon enrollment.</p>'),
            array('key'=>'field_adm_policy_image','label'=>'Policy Image','name'=>'policy_image','type'=>'image','return_format'=>'url'),
            array('key'=>'field_adm_tab_cta','label'=>'CTA','type'=>'tab'),
            array('key'=>'field_adm_cta_quote','label'=>'Quote','name'=>'cta_quote','type'=>'textarea'),
        ),
        'location' => array(array(array('param'=>'page_template','operator'=>'==','value'=>'template-admissions.php'))),
    ));

    // ========== COURSES PAGE ==========
    acf_add_local_field_group(array(
        'key' => 'group_courses_page', 'title' => 'Courses Page Settings',
        'fields' => array(
            array('key'=>'field_cp_tab_hero','label'=>'Hero','type'=>'tab'),
            array('key'=>'field_cp_hero_image_1','label'=>'Image 1','name'=>'hero_image_1','type'=>'image','return_format'=>'url'),
            array('key'=>'field_cp_hero_image_2','label'=>'Image 2','name'=>'hero_image_2','type'=>'image','return_format'=>'url'),
            array('key'=>'field_cp_hero_image_3','label'=>'Image 3','name'=>'hero_image_3','type'=>'image','return_format'=>'url'),
            array('key'=>'field_cp_page_label','label'=>'Page Label','name'=>'page_label','type'=>'text'),
            array('key'=>'field_cp_tab_listing','label'=>'Listing Section','type'=>'tab'),
            array('key'=>'field_cp_listing_label','label'=>'Label','name'=>'listing_label','type'=>'text'),
            array('key'=>'field_cp_listing_title','label'=>'Title','name'=>'listing_title','type'=>'text'),
            array('key'=>'field_cp_listing_subtitle','label'=>'Subtitle','name'=>'listing_subtitle','type'=>'textarea'),
            array('key'=>'field_cp_tab_cta','label'=>'CTA Section','type'=>'tab'),
            array('key'=>'field_cp_cta_label','label'=>'Label','name'=>'cta_label','type'=>'text'),
            array('key'=>'field_cp_cta_title','label'=>'Title','name'=>'cta_title','type'=>'text'),
            array('key'=>'field_cp_cta_subtitle','label'=>'Subtitle','name'=>'cta_subtitle','type'=>'textarea'),
        ),
        'location' => array(array(array('param'=>'page_template','operator'=>'==','value'=>'template-courses.php'))),
    ));

    // ========== SHORT COURSES PAGE ==========
    acf_add_local_field_group(array(
        'key' => 'group_short_courses_page', 'title' => 'Short Courses Page Settings',
        'fields' => array(
            array('key'=>'field_scp_tab_hero','label'=>'Hero','type'=>'tab'),
            array('key'=>'field_scp_hero_image_1','label'=>'Image 1','name'=>'hero_image_1','type'=>'image','return_format'=>'url'),
            array('key'=>'field_scp_hero_image_2','label'=>'Image 2','name'=>'hero_image_2','type'=>'image','return_format'=>'url'),
            array('key'=>'field_scp_hero_image_3','label'=>'Image 3','name'=>'hero_image_3','type'=>'image','return_format'=>'url'),
            array('key'=>'field_scp_page_label','label'=>'Page Label','name'=>'page_label','type'=>'text'),
            array('key'=>'field_scp_tab_listing','label'=>'Listing Section','type'=>'tab'),
            array('key'=>'field_scp_listing_label','label'=>'Label','name'=>'listing_label','type'=>'text'),
            array('key'=>'field_scp_listing_title','label'=>'Title','name'=>'listing_title','type'=>'text'),
            array('key'=>'field_scp_listing_subtitle','label'=>'Subtitle','name'=>'listing_subtitle','type'=>'textarea'),
            array('key'=>'field_scp_tab_cta','label'=>'CTA Section','type'=>'tab'),
            array('key'=>'field_scp_cta_label','label'=>'Label','name'=>'cta_label','type'=>'text'),
            array('key'=>'field_scp_cta_title','label'=>'Title','name'=>'cta_title','type'=>'text'),
            array('key'=>'field_scp_cta_subtitle','label'=>'Subtitle','name'=>'cta_subtitle','type'=>'textarea'),
        ),
        'location' => array(array(array('param'=>'page_template','operator'=>'==','value'=>'template-short-courses.php'))),
    ));

    // ========== RATES PAGE ==========
    acf_add_local_field_group(array(
        'key' => 'group_rates_page', 'title' => 'Rates Page Settings',
        'fields' => array(
            array('key'=>'field_rp_tab_hero','label'=>'Hero','type'=>'tab'),
            array('key'=>'field_rp_hero_image_1','label'=>'Image 1','name'=>'hero_image_1','type'=>'image','return_format'=>'url'),
            array('key'=>'field_rp_hero_image_2','label'=>'Image 2','name'=>'hero_image_2','type'=>'image','return_format'=>'url'),
            array('key'=>'field_rp_hero_image_3','label'=>'Image 3','name'=>'hero_image_3','type'=>'image','return_format'=>'url'),
            array('key'=>'field_rp_page_label','label'=>'Page Label','name'=>'page_label','type'=>'text'),
            array('key'=>'field_rp_hero_title','label'=>'Title','name'=>'hero_title','type'=>'text'),
            array('key'=>'field_rp_hero_subtitle','label'=>'Subtitle','name'=>'hero_subtitle','type'=>'textarea'),
            array('key'=>'field_rp_tab_sections','label'=>'Section Labels','type'=>'tab'),
            array('key'=>'field_rp_programs_label','label'=>'Programs Label','name'=>'programs_label','type'=>'text'),
            array('key'=>'field_rp_programs_title','label'=>'Programs Title','name'=>'programs_title','type'=>'text'),
            array('key'=>'field_rp_sc_label','label'=>'Short Courses Label','name'=>'sc_label','type'=>'text'),
            array('key'=>'field_rp_sc_title','label'=>'Short Courses Title','name'=>'sc_title','type'=>'text'),
            array('key'=>'field_rp_tab_cta','label'=>'CTA Section','type'=>'tab'),
            array('key'=>'field_rp_cta_label','label'=>'Label','name'=>'cta_label','type'=>'text'),
            array('key'=>'field_rp_cta_title','label'=>'Title','name'=>'cta_title','type'=>'text'),
            array('key'=>'field_rp_cta_subtitle','label'=>'Subtitle','name'=>'cta_subtitle','type'=>'textarea'),
        ),
        'location' => array(array(array('param'=>'page_template','operator'=>'==','value'=>'template-rates.php'))),
    ));
    // ========== ENROLL PAGE ==========
    acf_add_local_field_group(array(
        'key' => 'group_enroll_page', 'title' => 'Enroll Page Settings',
        'fields' => array(
            array('key'=>'field_enp_tab_hero','label'=>'Hero','type'=>'tab'),
            array('key'=>'field_enp_hero_image_1','label'=>'Image 1','name'=>'hero_image_1','type'=>'image','return_format'=>'url'),
            array('key'=>'field_enp_hero_image_2','label'=>'Image 2','name'=>'hero_image_2','type'=>'image','return_format'=>'url'),
            array('key'=>'field_enp_hero_image_3','label'=>'Image 3','name'=>'hero_image_3','type'=>'image','return_format'=>'url'),
            array('key'=>'field_enp_page_label','label'=>'Page Label','name'=>'page_label','type'=>'text','default_value'=>'Get Started'),
            array('key'=>'field_enp_hero_subtitle','label'=>'Subtitle','name'=>'hero_subtitle','type'=>'textarea','default_value'=>'Complete the admission form below to begin your journey in the culinary and hospitality industry.'),
            array('key'=>'field_enp_tab_steps','label'=>'Form Headings','type'=>'tab'),
            array('key'=>'field_enp_step1_title','label'=>'Step 1 Title','name'=>'step_1_title','type'=>'text','default_value'=>'Personal Information'),
            array('key'=>'field_enp_step1_subtitle','label'=>'Step 1 Subtitle','name'=>'step_1_subtitle','type'=>'textarea','default_value'=>'Tell us about yourself so we can process your application.'),
            array('key'=>'field_enp_step2_title','label'=>'Step 2 Title','name'=>'step_2_title','type'=>'text','default_value'=>'Select Your Program'),
            array('key'=>'field_enp_step2_subtitle','label'=>'Step 2 Subtitle','name'=>'step_2_subtitle','type'=>'textarea','default_value'=>'Choose the program you\'d like to enroll in. Tuition and schedule details are shown for each.'),
            array('key'=>'field_enp_step3_title','label'=>'Step 3 Title','name'=>'step_3_title','type'=>'text','default_value'=>'Requirements Checklist'),
            array('key'=>'field_enp_step3_subtitle','label'=>'Step 3 Subtitle','name'=>'step_3_subtitle','type'=>'textarea','default_value'=>'Please confirm that you have prepared the following documents. Bring all original copies on your enrollment day.'),
            array('key'=>'field_enp_step4_title','label'=>'Step 4 Title','name'=>'step_4_title','type'=>'text','default_value'=>'Payment Information'),
            array('key'=>'field_enp_step4_subtitle','label'=>'Step 4 Subtitle','name'=>'step_4_subtitle','type'=>'textarea','default_value'=>'Review the tuition breakdown for your selected program and choose your preferred payment method.'),
            array('key'=>'field_enp_step5_title','label'=>'Step 5 Title','name'=>'step_5_title','type'=>'text','default_value'=>'Review Your Application'),
            array('key'=>'field_enp_step5_subtitle','label'=>'Step 5 Subtitle','name'=>'step_5_subtitle','type'=>'textarea','default_value'=>'Please review all information before submitting. Click "Edit" on any section to make changes.'),
        ),
        'location' => array(array(array('param'=>'page_template','operator'=>'==','value'=>'template-enroll.php'))),
    ));
}
add_action( 'acf/init', 'home_culinary_register_acf_fields' );
