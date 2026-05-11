<?php
/**
 * Template Name: Enroll Page
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>

    <!-- HERO -->
    <section class="hero hero-page">
        <?php 
        $has_images = false;
        $img1 = home_culinary_get_image_url(get_the_ID(), 'hero_image_1') ?: get_the_post_thumbnail_url(get_the_ID(), 'full');
        if ($img1) {
            $has_images = true;
            echo '<div class="hero-bg active" style="background-image: url(\'' . esc_url($img1) . '\');"></div>';
        }
        for ($i = 2; $i <= 5; $i++) {
            $img = home_culinary_get_image_url(get_the_ID(), 'hero_image_' . $i);
            if ($img) {
                $active_class = (!$has_images) ? ' active' : '';
                echo '<div class="hero-bg' . $active_class . '" style="background-image: url(\'' . esc_url($img) . '\');"></div>';
                $has_images = true;
            }
        }
        if (!$has_images) {
            echo '<div class="hero-bg active" style="background-image: url(\'https://placehold.co/1200x800/eeeeee/333333?text=No+Image\');"></div>';
        }
        ?>
        
        <div class="hero-content">
            <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'page_label', true) ?: 'Get Started'; ?></p>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
            <?php if ( empty(get_the_content()) ) : ?>
                <p><?php echo get_post_meta(get_the_ID(), 'hero_subtitle', true) ?: 'Complete the admission form below to begin your journey in the culinary and hospitality industry.'; ?></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- ADMISSION FORM -->
    <section class="section bg-white">
        <div class="container">
            <div class="admission-form-wrapper">
                <div class="fade-up">
                    <!-- Progress Bar -->
                    <div class="progress-bar" id="progress-bar" style="--progress: 0%;">
                        <div class="progress-step active" data-step="1"><div class="step-num">1</div><span>Personal Info</span></div>
                        <div class="progress-step" data-step="2"><div class="step-num">2</div><span>Program</span></div>
                        <div class="progress-step" data-step="3"><div class="step-num">3</div><span>Requirements</span></div>
                        <div class="progress-step" data-step="4"><div class="step-num">4</div><span>Payment</span></div>
                        <div class="progress-step" data-step="5"><div class="step-num">5</div><span>Review</span></div>
                    </div>

                    <form id="admission-form" novalidate>
                        <?php wp_nonce_field( 'hc_enrollment_submit', 'hc_enrollment_nonce' ); ?>
                        <!-- ========== STEP 1: Personal Info ========== -->
                        <div class="form-step active" id="step-1">
                            <h2 class="form-step-title"><?php echo get_post_meta(get_the_ID(), 'step_1_title', true) ?: 'Personal Information'; ?></h2>
                            <p class="form-step-subtitle"><?php echo get_post_meta(get_the_ID(), 'step_1_subtitle', true) ?: 'Tell us about yourself so we can process your application.'; ?></p>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first-name">First Name <span class="required">*</span></label>
                                    <input type="text" id="first-name" name="first-name" required />
                                    <p class="error-msg">Please enter your first name</p>
                                </div>
                                <div class="form-group">
                                    <label for="last-name">Last Name <span class="required">*</span></label>
                                    <input type="text" id="last-name" name="last-name" required />
                                    <p class="error-msg">Please enter your last name</p>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email">Email Address <span class="required">*</span></label>
                                    <input type="email" id="email" name="email" required placeholder="name@example.com" />
                                    <p class="error-msg">Please enter a valid email address</p>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone Number <span class="required">*</span></label>
                                    <input type="tel" id="phone" name="phone" required placeholder="09XX XXX XXXX" maxlength="13" />
                                    <p class="error-msg">Please enter your phone number</p>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="dob">Date of Birth <span class="required">*</span></label>
                                    <input type="date" id="dob" name="dob" required />
                                    <p class="error-msg">Please enter your date of birth</p>
                                </div>
                                <div class="form-group">
                                    <label for="sex">Sex <span class="required">*</span></label>
                                    <select id="sex" name="sex" required>
                                        <option value="">Select</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                    <p class="error-msg">Please select your sex</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address">Complete Address <span class="required">*</span></label>
                                <input type="text" id="address" name="address" required />
                                <p class="error-msg">Please enter your address</p>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="guardian-name">Guardian Name <span
                                            style="color:#bbb;font-size:0.6rem;letter-spacing:0;">(if
                                            minor)</span></label>
                                    <input type="text" id="guardian-name" name="guardian-name" />
                                </div>
                                <div class="form-group">
                                    <label for="guardian-contact">Guardian Contact <span
                                            style="color:#bbb;font-size:0.6rem;letter-spacing:0;">(if
                                            minor)</span></label>
                                    <input type="tel" id="guardian-contact" name="guardian-contact" />
                                </div>
                            </div>

                            <div class="form-navigation">
                                <div></div>
                                <button type="button" class="btn btn-primary" onclick="nextStep()">Next: Select Program
                                    →</button>
                            </div>
                        </div>

                        <!-- ========== STEP 2: Program Selection ========== -->
                        <div class="form-step" id="step-2">
                            <h2 class="form-step-title"><?php echo get_post_meta(get_the_ID(), 'step_2_title', true) ?: 'Select Your Program'; ?></h2>
                            <p class="form-step-subtitle"><?php echo get_post_meta(get_the_ID(), 'step_2_subtitle', true) ?: 'Choose the program you\'d like to enroll in. Tuition and schedule details are shown for each.'; ?></p>

                            <p class="program-category-label">TESDA-Accredited Programs</p>
                            <div class="program-options" id="regular-programs">
                                <?php
                                $courses = get_posts(array(
                                    'post_type'      => 'course',
                                    'posts_per_page' => -1,
                                    'orderby'        => 'menu_order',
                                    'order'          => 'ASC'
                                ));
                                foreach ($courses as $p) : 
                                    $tuition = get_post_meta($p->ID, 'tuition_fee', true);
                                    $tuition_num = preg_replace('/[^0-9]/','',$tuition);
                                    $schedule = get_post_meta($p->ID, 'schedule', true);
                                    $duration = get_post_meta($p->ID, 'duration', true);
                                    $cert_level = get_post_meta($p->ID, 'certification_level', true);
                                ?>
                                    <label class="program-option" data-tuition="<?php echo esc_attr($tuition_num); ?>" data-schedule="<?php echo esc_attr($schedule); ?>" data-duration="<?php echo esc_attr($duration); ?>">
                                        <input type="radio" name="program" value="<?php echo esc_attr($p->post_name); ?>" />
                                        <div class="program-name"><?php echo esc_html($p->post_title); ?></div>
                                        <div class="program-badge"><?php echo esc_html($cert_level); ?></div>
                                        <div class="program-meta">
                                            <span><strong><?php echo esc_html($tuition); ?></strong></span>
                                            <span><?php echo esc_html($duration); ?></span>
                                        </div>
                                    </label>
                                <?php endforeach; wp_reset_postdata(); ?>
                            </div>

                            <p class="program-category-label">Short Courses (5-Day Programs)</p>
                            <div class="program-options" id="short-course-programs">
                                <?php
                                $short_courses = get_posts(array(
                                    'post_type'      => 'short_course',
                                    'posts_per_page' => -1,
                                    'orderby'        => 'menu_order',
                                    'order'          => 'ASC'
                                ));
                                foreach ($short_courses as $p) : 
                                    $tuition = get_post_meta($p->ID, 'tuition_fee', true);
                                    $tuition_num = preg_replace('/[^0-9]/','',$tuition);
                                    $schedule = get_post_meta($p->ID, 'schedule', true);
                                    $duration = get_post_meta($p->ID, 'duration', true);
                                    $course_type = get_post_meta($p->ID, 'course_type', true);
                                ?>
                                    <label class="program-option" data-tuition="<?php echo esc_attr($tuition_num); ?>" data-schedule="<?php echo esc_attr($schedule); ?>" data-duration="<?php echo esc_attr($duration); ?>">
                                        <input type="radio" name="program" value="<?php echo esc_attr($p->post_name); ?>" />
                                        <div class="program-name"><?php echo esc_html($p->post_title); ?></div>
                                        <div class="program-badge"><?php echo esc_html($course_type); ?></div>
                                        <div class="program-meta">
                                            <span><strong><?php echo esc_html($tuition); ?></strong></span>
                                            <span><?php echo esc_html($duration); ?></span>
                                        </div>
                                    </label>
                                <?php endforeach; wp_reset_postdata(); ?>
                            </div>

                            <!-- Inline error: shown by JS when no program is selected -->
                            <div class="inline-error" id="program-error">Please select a program to continue.</div>

                            <div class="form-navigation">
                                <button type="button" class="btn-back" onclick="prevStep()">← Back</button>
                                <button type="button" class="btn btn-primary" onclick="nextStep()">Next: Requirements
                                    →</button>
                            </div>
                        </div>

                        <!-- ========== STEP 3: Requirements Checklist ========== -->
                        <div class="form-step" id="step-3">
                            <h2 class="form-step-title"><?php echo get_post_meta(get_the_ID(), 'step_3_title', true) ?: 'Requirements Checklist'; ?></h2>
                            <p class="form-step-subtitle"><?php echo get_post_meta(get_the_ID(), 'step_3_subtitle', true) ?: 'Please confirm that you have prepared the following documents. Bring all original copies on your enrollment day.'; ?></p>

                            <p class="checklist-counter"><strong id="check-count">0</strong> of 7 requirements confirmed
                            </p>

                            <ul class="checklist" id="requirements-checklist">
                                <li class="checklist-item" onclick="toggleCheck(this)">
                                    <input type="checkbox" name="req-1" />
                                    <div class="check-box">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                        </svg>
                                    </div>
                                    <span class="check-label">Completed Application Form</span>
                                </li>
                                <li class="checklist-item" onclick="toggleCheck(this)">
                                    <input type="checkbox" name="req-2" />
                                    <div class="check-box">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                        </svg>
                                    </div>
                                    <span class="check-label">2x2 Photo (4 copies)</span>
                                </li>
                                <li class="checklist-item" onclick="toggleCheck(this)">
                                    <input type="checkbox" name="req-3" />
                                    <div class="check-box">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                        </svg>
                                    </div>
                                    <span class="check-label">1x1 Photo (4 copies)</span>
                                </li>
                                <li class="checklist-item" onclick="toggleCheck(this)">
                                    <input type="checkbox" name="req-4" />
                                    <div class="check-box">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                        </svg>
                                    </div>
                                    <span class="check-label">Passport-size Photo (4 copies)</span>
                                </li>
                                <li class="checklist-item" onclick="toggleCheck(this)">
                                    <input type="checkbox" name="req-5" />
                                    <div class="check-box">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                        </svg>
                                    </div>
                                    <span class="check-label">Photocopy of Diploma or Transcript of Records (TOR)</span>
                                </li>
                                <li class="checklist-item" onclick="toggleCheck(this)">
                                    <input type="checkbox" name="req-6" />
                                    <div class="check-box">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                        </svg>
                                    </div>
                                    <span class="check-label">PSA Birth Certificate</span>
                                </li>
                                <li class="checklist-item" onclick="toggleCheck(this)">
                                    <input type="checkbox" name="req-7" />
                                    <div class="check-box">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                        </svg>
                                    </div>
                                    <span class="check-label">Long Brown Envelope</span>
                                </li>
                            </ul>

                            <div class="checklist-note">
                                <strong>Note:</strong> Please bring all original documents on your enrollment day.
                                Incomplete requirements may delay your admission processing.
                            </div>

                            <div class="form-navigation">
                                <button type="button" class="btn-back" onclick="prevStep()">← Back</button>
                                <button type="button" class="btn btn-primary" onclick="nextStep()">Next: Payment Info
                                    →</button>
                            </div>
                        </div>

                        <!-- ========== STEP 4: Payment Information ========== -->
                        <div class="form-step" id="step-4">
                            <h2 class="form-step-title"><?php echo get_post_meta(get_the_ID(), 'step_4_title', true) ?: 'Payment Information'; ?></h2>
                            <p class="form-step-subtitle"><?php echo get_post_meta(get_the_ID(), 'step_4_subtitle', true) ?: 'Review the tuition breakdown for your selected program and choose your preferred payment method.'; ?></p>

                            <!-- Tuition Breakdown (populated by JS) -->
                            <div class="tuition-breakdown" id="tuition-breakdown">
                                <h4>Tuition for <span id="selected-program-name">—</span></h4>
                                <div class="tuition-total" id="tuition-total">₱0</div>
                                <div class="tuition-split">
                                    <div class="tuition-split-item">
                                        <div class="split-label">Due upon enrollment (60%)</div>
                                        <div class="split-amount" id="tuition-60">₱0</div>
                                    </div>
                                    <div class="tuition-split-item">
                                        <div class="split-label">Remaining balance (40%)</div>
                                        <div class="split-amount" id="tuition-40">₱0</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Methods -->
                            <p class="program-category-label" style="margin-top:0;">Select Payment Method</p>
                            <div class="payment-methods" id="payment-methods">
                                <div class="payment-method disabled" data-method="card">
                                    <div class="coming-soon-badge">Coming Soon</div>
                                    <div class="method-icon"
                                        style="display:flex;gap:8px;justify-content:center;align-items:center;font-size:1rem;">
                                        <!-- Visa logo -->
                                        <svg width="40" height="26" viewBox="0 0 750 471" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M278.198 334.228l33.36-195.76h53.358l-33.384 195.76H278.198zm246.11-191.098c-10.57-3.966-27.135-8.222-47.822-8.222-52.725 0-89.863 26.55-90.18 64.604-.318 28.128 26.508 43.822 46.754 53.186 20.77 9.596 27.752 15.714 27.668 24.276-.138 13.105-16.586 19.096-31.922 19.096-21.355 0-32.701-2.966-50.225-10.273l-6.878-3.111-7.488 43.822c12.463 5.467 35.508 10.2 59.438 10.44 56.09 0 92.502-26.246 92.965-66.882.232-22.27-14.016-39.215-44.802-53.188-18.65-9.056-30.072-15.1-29.951-24.27 0-8.137 9.668-16.838 30.558-16.838 17.442-.282 30.072 3.534 39.937 7.5l4.781 2.259 7.232-42.404-.065.005zm131.03-4.662h-41.232c-12.773 0-22.332 3.486-27.94 16.234l-79.246 179.402h56.032s9.159-24.12 11.232-29.418c6.123 0 60.555.084 68.336.084 1.596 6.854 6.49 29.334 6.49 29.334h49.518l-43.19-195.636zm-65.678 126.41c4.414-11.278 21.26-54.724 21.26-54.724-.32.528 4.38-11.32 7.074-18.66l3.605 16.87s10.217 46.728 12.353 56.514h-44.292zm-363.936-126.41l-52.24 133.496-5.565-27.13c-9.726-31.274-40.025-65.155-73.898-82.118l47.766 171.204 56.456-.066 83.942-195.386h-56.461z"
                                                fill="#1A1F71" />
                                            <path
                                                d="M146.918 138.468H62.78l-.682 4.073c66.938 16.204 111.232 55.363 129.618 102.416l-18.71-89.96c-3.229-12.396-12.597-16.096-26.088-16.529z"
                                                fill="#F9A533" />
                                        </svg>
                                        <!-- Mastercard logo -->
                                        <svg width="36" height="26" viewBox="0 0 131.39 86.9"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="43.45" cy="43.45" r="43.45" fill="#EB001B" />
                                            <circle cx="87.94" cy="43.45" r="43.45" fill="#F79E1B" />
                                            <path
                                                d="M65.7 10.3a43.3 43.3 0 0 0-16.2 33.2 43.3 43.3 0 0 0 16.2 33.2 43.3 43.3 0 0 0 16.2-33.2A43.3 43.3 0 0 0 65.7 10.3z"
                                                fill="#FF5F00" />
                                        </svg>
                                    </div>
                                    <div class="method-name">Credit / Debit Card</div>
                                    <div class="method-desc">Visa, Mastercard</div>
                                </div>
                                <div class="payment-method disabled" data-method="gcash">
                                    <div class="coming-soon-badge">Coming Soon</div>
                                    <div class="method-icon"
                                        style="display:flex;gap:6px;justify-content:center;align-items:center;font-size:1rem;">
                                        <!-- GCash logo -->
                                        <svg width="36" height="36" viewBox="0 0 48 48"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect width="48" height="48" rx="10" fill="#007DFE" /><text x="24" y="32"
                                                text-anchor="middle" font-family="Arial,sans-serif" font-weight="bold"
                                                font-size="18" fill="#fff">G</text>
                                        </svg>
                                        <!-- Maya logo -->
                                        <svg width="36" height="36" viewBox="0 0 48 48"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect width="48" height="48" rx="10" fill="#00C853" /><text x="24" y="32"
                                                text-anchor="middle" font-family="Arial,sans-serif" font-weight="bold"
                                                font-size="18" fill="#fff">M</text>
                                        </svg>
                                    </div>
                                    <div class="method-name">GCash / Maya</div>
                                    <div class="method-desc">E-wallet payment</div>
                                </div>
                                <div class="payment-method" onclick="selectPayment('otc')" data-method="otc">
                                    <div class="method-icon"
                                        style="display:flex;justify-content:center;align-items:center;font-size:1rem;">
                                        <svg width="36" height="36" viewBox="0 0 24 24" fill="#0a3428"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z" />
                                        </svg>
                                    </div>
                                    <div class="method-name">Over the Counter</div>
                                    <div class="method-desc">Pay at campus</div>
                                </div>
                            </div>

                            <!-- Inline error: shown by JS when no payment method is selected -->
                            <div class="inline-error" id="payment-error">Please select a payment method.</div>

                            <!-- NOTE: Card and e-wallet payment form fields removed for security.
                                 Raw card data (number, CVV, expiry) must NEVER touch our server.
                                 When QR PH is implemented, a redirect-based flow will be used instead. -->

                            <!-- Over the Counter Form -->
                            <div class="payment-details" id="payment-otc">
                                <h4>Over the Counter — Schedule Visit</h4>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="otc-date">Preferred Visit Date <span
                                                class="required">*</span></label>
                                        <!-- Custom date picker: weekends are greyed out, past dates blocked -->
                                        <div class="custom-datepicker" id="otc-datepicker">
                                            <input type="text" id="otc-date-display" readonly placeholder="Select a weekday" autocomplete="off" />
                                            <input type="hidden" id="otc-date" name="otc-date" />
                                            <div class="dp-dropdown" id="otc-dp-dropdown">
                                                <div class="dp-header">
                                                    <button type="button" class="dp-nav-btn dp-prev" aria-label="Previous month">‹</button>
                                                    <span class="dp-month-year"></span>
                                                    <button type="button" class="dp-nav-btn dp-next" aria-label="Next month">›</button>
                                                </div>
                                                <div class="dp-weekdays">
                                                    <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span>
                                                    <span class="dp-weekend-label">Sat</span><span class="dp-weekend-label">Sun</span>
                                                </div>
                                                <div class="dp-days" id="otc-dp-days"></div>
                                            </div>
                                        </div>
                                        <p class="error-msg">Please select a weekday</p>
                                    </div>
                                    <div class="form-group">
                                        <label for="otc-time">Preferred Time <span class="required">*</span></label>
                                        <select id="otc-time">
                                            <option value="">Select time</option>
                                            <option value="8am-10am">8:00 AM – 10:00 AM</option>
                                            <option value="10am-12pm">10:00 AM – 12:00 PM</option>
                                            <option value="1pm-3pm">1:00 PM – 3:00 PM</option>
                                            <option value="3pm-5pm">3:00 PM – 5:00 PM</option>
                                        </select>
                                        <p class="error-msg">Please select a time</p>
                                    </div>
                                </div>
                                <div class="checklist-note" style="margin-top:0;">
                                    <strong>Location:</strong> KINGS Building, 97 Doña Soledad, Better Living, Parañaque
                                    City (beside Pizza Hut)<br>
                                    <strong>Accepted:</strong> Cash, Check, Credit/Debit Card
                                </div>
                            </div>

                            <div class="reservation-notice">
                                <strong>Reservation Fee:</strong> For private sector applicants, a reservation fee is
                                required to secure your slot. This fee is non-refundable but will be deducted from your
                                total tuition upon enrollment.
                            </div>

                            <label class="terms-check" style="margin-top: 24px;">
                                <input type="checkbox" id="terms-agree" />
                                <span>I understand the tuition fee structure and agree that the 60% initial payment is
                                    due upon enrollment. I also acknowledge the reservation fee policy for private
                                    sector applicants.</span>
                            </label>

                            <!-- Inline error: shown by JS when terms checkbox is unchecked -->
                            <div class="inline-error" id="terms-error">Please agree to the tuition and payment terms to continue.</div>

                            <!-- Data Privacy Consent (Risk #16 — RA 10173 compliance) -->
                            <label class="terms-check" style="margin-top: 12px;">
                                <input type="checkbox" id="privacy-agree" />
                                <span>I consent to the collection and processing of my personal information by
                                    Home Culinary & Technical School for enrollment purposes, in accordance with
                                    the <strong>Data Privacy Act of 2012 (RA 10173)</strong>. My data will only be used
                                    for admission processing and school communications.</span>
                            </label>

                            <!-- Inline error: shown by JS when privacy checkbox is unchecked -->
                            <div class="inline-error" id="privacy-error">Please consent to the data privacy terms to continue.</div>

                            <div class="form-navigation">
                                <button type="button" class="btn-back" onclick="prevStep()">← Back</button>
                                <button type="button" class="btn btn-primary" onclick="nextStep()">Next: Review
                                    →</button>
                            </div>
                        </div>

                        <!-- ========== STEP 5: Review & Submit ========== -->
                        <div class="form-step" id="step-5">
                            <h2 class="form-step-title"><?php echo get_post_meta(get_the_ID(), 'step_5_title', true) ?: 'Review Your Application'; ?></h2>
                            <p class="form-step-subtitle"><?php echo get_post_meta(get_the_ID(), 'step_5_subtitle', true) ?: 'Please review all information before submitting. Click "Edit" on any section to make changes.'; ?></p>

                            <!-- Personal Info Review -->
                            <div class="review-section">
                                <div class="review-header">
                                    <h4>Personal Information</h4>
                                    <button type="button" onclick="goToStep(1)">Edit</button>
                                </div>
                                <div class="review-body" id="review-personal">
                                    <!-- Populated by JS -->
                                </div>
                            </div>

                            <!-- Program Review -->
                            <div class="review-section">
                                <div class="review-header">
                                    <h4>Selected Program</h4>
                                    <button type="button" onclick="goToStep(2)">Edit</button>
                                </div>
                                <div class="review-body" id="review-program">
                                    <!-- Populated by JS -->
                                </div>
                            </div>

                            <!-- Requirements Review -->
                            <div class="review-section">
                                <div class="review-header">
                                    <h4>Requirements Status</h4>
                                    <button type="button" onclick="goToStep(3)">Edit</button>
                                </div>
                                <div class="review-body" id="review-requirements">
                                    <!-- Populated by JS -->
                                </div>
                            </div>

                            <!-- Payment Review -->
                            <div class="review-section">
                                <div class="review-header">
                                    <h4>Payment Details</h4>
                                    <button type="button" onclick="goToStep(4)">Edit</button>
                                </div>
                                <div class="review-body" id="review-payment">
                                    <!-- Populated by JS -->
                                </div>
                            </div>

                            <!-- Inline error: shown by JS if AJAX submission fails -->
                            <div class="inline-error" id="submit-error">Something went wrong. Please try again.</div>

                            <div class="form-navigation">
                                <button type="button" class="btn-back" onclick="prevStep()">← Back</button>
                                <button type="submit" class="btn btn-primary">Submit Application</button>
                            </div>
                        </div>

                    </form>
                </div>

                <!-- Sidebar with Customizer Data -->
                <aside class="admission-sidebar fade-up">
                    <div style="background: #EAE9E4; padding: 36px; border-radius: 4px; margin-bottom: 24px;">
                        <p class="section-label">Contact Information</p>
                        <div class="contact-info-list">
                            <?php 
                            $p1 = get_theme_mod('phone_number_1', '(0917) 878 3880');
                            $p2 = get_theme_mod('phone_number_2', '(0917) 710 3221');
                            $pl = get_theme_mod('phone_landline', '(02) 7239 2860');
                            ?>
                            <div class="contact-item">
                                <p><strong>Hotlines:</strong><br><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/','',$p1)); ?>"><?php echo esc_html($p1); ?></a><br><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/','',$p2)); ?>"><?php echo esc_html($p2); ?></a><br><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/','',$pl)); ?>"><?php echo esc_html($pl); ?></a></p>
                            </div>
                            <div class="contact-item">
                                <?php $email = get_theme_mod('email_address', 'homeculinary@kingsgroup.com.ph'); ?>
                                <p><strong>Email:</strong><br><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p>
                            </div>
                            <div class="contact-item" style="margin-bottom: 0;">
                                <p><strong>Address:</strong><br><?php echo nl2br(esc_html(get_theme_mod('physical_address', "KINGS Building, 97 Doña Soledad, Better Living, Parañaque City\n(beside Pizza Hut)"))); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div style="width: 100%; height: 220px; background: #ddd; border-radius: 4px; overflow: hidden;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3862.5!2d121.0!3d14.45!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTTCsDI3JzAwLjAiTiAxMjHCsDAwJzAwLjAiRQ!5e0!3m2!1sen!2sph!4v1600000000000"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" title="Home Culinary Location"></iframe>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Success Modal -->
    <div class="success-modal-overlay" id="success-modal">
        <div class="success-modal">
            <div class="success-icon">✓</div>
            <h3><?php echo esc_html(get_theme_mod('enrollment_success_title', 'Application Submitted!')); ?></h3>
            <p><?php echo esc_html(get_theme_mod('enrollment_success_desc', 'Our admissions team will contact you within 2–3 business days.')); ?></p>
            <a href="<?php echo esc_url(home_url()); ?>" class="btn btn-primary">Back to Home</a>
        </div>
    </div>

<?php endwhile; ?>
<?php get_footer(); ?>
