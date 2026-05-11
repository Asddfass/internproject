<?php
/**
 * Theme Setup Data — Default Content for Auto-Bootstrap
 *
 * WHY THIS FILE EXISTS:
 * When the theme is activated on a fresh WordPress install, there are no pages,
 * courses, menus, or settings. This file contains ALL default content extracted
 * from the static HTML redesign so the theme can self-initialize with a single
 * "Activate" click — no manual content creation needed.
 *
 * HOW IT WORKS:
 * functions.php includes this file and calls home_culinary_get_setup_data()
 * inside the 'after_switch_theme' hook to populate WordPress with this content.
 *
 * @package home-culinary
 */

// Prevent direct access — this file should only be included by functions.php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Returns an associative array of all default content for the theme.
 * This is the single source of truth for initial site content.
 *
 * @return array All default pages, courses, short courses, testimonials, and menu definitions
 */
function home_culinary_get_setup_data() {
    return array(

        // =====================================================================
        // PAGES — Each page uses a specific Custom Page Template
        // The 'template' value maps to the PHP template file in the theme root.
        // =====================================================================
        'pages' => array(
            array(
                'title'    => 'Home',
                'slug'     => 'home',
                'template' => '', // Uses front-page.php automatically
                'content'  => '',
                'is_front' => true, // Flag to set as static front page
                // Meta fields populated so they appear in ACF editor (not just template fallbacks)
                'meta'     => array(
                    'hero_label'             => 'An avenue for continuing education',
                    'hero_title'             => 'Real skills for real world industries begin at Home.',
                    'hero_subtitle'          => 'TESDA-accredited programs in Culinary Arts, Pastry, Barista, and more — designed for career starters, professionals, and food lovers alike.',
                    'courses_label'          => 'TESDA-Accredited Programs',
                    'courses_title'          => 'Build Your Future in the Culinary Industry',
                    'courses_subtitle'       => 'Comprehensive training programs that prepare you with the proficiency and technical skills needed for real-world success.',
                    'short_courses_label'    => 'Short Courses',
                    'short_courses_title'    => 'Explore Your Passion',
                    'short_courses_subtitle' => '5-day immersive courses in diverse cuisines — perfect for food lovers and aspiring chefs looking to sharpen specific skills.',
                    'vision_quote'           => '"Practical, welcoming, career-ready. At Home Culinary, we believe real learning happens through experience — from day one, students work hands-on with expert faculty, gaining the proficiency and character needed to thrive in the culinary and hospitality industries."',
                    'testimonials_label'     => 'Student Stories',
                    'testimonials_title'     => 'Hear From Our Graduates',
                    'cta_label'              => 'Start Your Journey',
                    'cta_title'              => 'Ready to Build Real Skills?',
                    'cta_subtitle'           => 'Enroll in our TESDA-accredited programs and take the first step toward a rewarding career in culinary arts and hospitality.',
                ),
            ),
            array(
                'title'    => 'About',
                'slug'     => 'about',
                'template' => 'template-about.php',
                'content'  => '',
                'meta'     => array(
                    'page_label'      => 'About Us',
                    'hero_title'      => 'Real Skills, Real Opportunities',
                    'who_label'       => 'Who We Are',
                    'who_title'       => 'More Than a School — A Training Ground for Life',
                    'who_content'     => "At Home Culinary and Technical School (HC), we help aspiring chefs, hospitality professionals, and career shifters gain the skills, confidence, and certifications they need to thrive.\n\nWe offer TESDA National Certificate (NC II) programs, workshops, and short courses that blend management theory with practical experience — all in a warm, supportive environment.\n\n<strong>We welcome learners at every stage:</strong>\n<ul>\n<li>Career starters seeking an industry-ready edge</li>\n<li>Professionals aiming for career growth or change</li>\n<li>Food lovers &amp; entrepreneurs turning passion into expertise</li>\n<li>Young learners exploring hospitality and culinary arts</li>\n</ul>",
                    'prepare_label'   => 'How We Prepare You',
                    'prepare_title'   => 'Expert Teaching, Hands-On Practice, Real-World Experience',
                    'prepare_content' => "We combine expert teaching, hands-on practice, and real-world experience to help you thrive in the culinary and hospitality industries.\n<ul>\n<li><strong>Expert Faculty</strong> — Learn from seasoned industry professionals</li>\n<li><strong>Hands-On Training</strong> — Real-world kitchen and service experience from day one</li>\n<li><strong>Internship Opportunities</strong> — Partnered placements with hotels &amp; establishments</li>\n<li><strong>In-Demand Skills</strong> — Competencies sought after by employers worldwide</li>\n</ul>",
                    'headed_label'    => 'Where We\'re Headed',
                    'headed_title'    => 'Real Skills, Real Character, Real Opportunities',
                    'headed_content'  => "Our mission is simple: real skills, real character, and real opportunities for every student.\n\nWe are committed to being the leading TESDA-accredited training center for culinary and hospitality education — producing graduates who don't just know the theory, but can perform with confidence, integrity, and professionalism in any real-world setting.",
                    'teach_label'     => 'How We Teach',
                    'teach_title'     => 'The Best Way to Learn Is by Doing',
                    'teach_content'   => "We believe the best way to learn is by doing — through practice, projects, and real-world training.\n<ul>\n<li>Patterned after global education and industry standards</li>\n<li>Modeled on corporate management training in technical &amp; vocational sciences</li>\n<li>Strengthens technical skills through hands-on, real-world projects</li>\n<li>Builds leadership, independence, and professional maturity</li>\n</ul>",
                    'serve_label'     => 'Who We Serve',
                    'serve_title'     => 'A Place for Everyone Who Loves Food',
                    'serve_subtitle'  => 'Whether you\'re starting a new career, advancing your skills, or simply pursuing a passion — there\'s a place for you at Home Culinary.',
                    'serve_card_1_title' => 'Career Starters',
                    'serve_card_1_desc'  => 'Fresh graduates and career changers looking to enter the culinary and hospitality industry.',
                    'serve_card_2_title' => 'Professionals',
                    'serve_card_2_desc'  => 'Working professionals seeking growth, certification, and new competencies in their field.',
                    'serve_card_3_title' => 'Food Lovers',
                    'serve_card_3_desc'  => 'Passionate individuals who want to sharpen their culinary skills for personal enrichment.',
                    'serve_card_4_title' => 'Young Learners',
                    'serve_card_4_desc'  => 'Young aspiring chefs eager to begin their culinary journey with a solid, hands-on foundation.',
                    'rates_label'     => 'Tuition & Fees',
                    'rates_title'     => 'Our Rates',
                    'rates_subtitle'  => 'We believe in transparent and accessible education. View our complete tuition breakdown for all TESDA-accredited programs and short courses.',
                    'cta_quote'       => '"We don\'t just teach recipes — we build careers. Join a community where passion meets purpose."',
                ),
            ),
            array(
                'title'    => 'Courses',
                'slug'     => 'courses',
                'template' => 'template-courses.php',
                'content'  => 'Comprehensive training programs designed to equip you with real-world skills and industry-recognized certifications.',
                'meta'     => array(
                    'page_label'       => 'TESDA-Accredited',
                    'listing_label'    => 'Hospitality & Restaurant Services',
                    'listing_title'    => 'Full Programs',
                    'listing_subtitle' => 'Our TESDA-accredited NC II programs provide intensive, hands-on training that prepares you for immediate employment in the culinary and hospitality sectors.',
                    'cta_label'        => 'Ready to Start?',
                    'cta_title'        => 'Take the Next Step',
                    'cta_subtitle'     => 'Our admissions team is ready to guide you through the enrollment process. Learn about requirements, schedules, and tuition fees.',
                ),
            ),
            array(
                'title'    => 'Short Courses',
                'slug'     => 'short-courses',
                'template' => 'template-short-courses.php',
                'content'  => '5-day immersive courses in diverse cuisines — perfect for food lovers and aspiring chefs looking to sharpen specific skills.',
                'meta'     => array(
                    'page_label'       => 'Continuing Education',
                    'listing_label'    => 'Explore Your Passion',
                    'listing_title'    => 'Our Short Course Offerings',
                    'listing_subtitle' => 'Each course runs Monday through Friday and provides hands-on training with expert instructors in our professional kitchen facilities.',
                    'cta_label'        => 'Ready to Start?',
                    'cta_title'        => 'Explore Your Culinary Passion',
                    'cta_subtitle'     => 'Our short courses are perfect for anyone looking to develop new skills in a fun, hands-on environment. No prior experience required.',
                ),
            ),
            array(
                'title'    => 'Admissions',
                'slug'     => 'admissions',
                'template' => 'template-admissions.php',
                'content'  => '',
                'meta'     => array(
                    'page_label'     => 'Join Us',
                    'hero_subtitle'  => 'Your journey to a rewarding career starts here. Learn about our enrollment process, requirements, and policies.',
                    'step_1_title'   => 'Evaluation',
                    'step_1_desc'    => 'Submit your application for review. Admissions are on a rolling basis — there\'s no fixed deadline, so you can apply anytime.',
                    'step_2_title'   => 'Interview',
                    'step_2_desc'    => 'Meet with our admissions team for an interview that assesses your interest, motivation, and leadership potential in the culinary field.',
                    'step_3_title'   => 'Decision',
                    'step_3_desc'    => 'You\'ll receive one of three outcomes: Accepted, Waitlisted, or Not Admitted. Accepted students can proceed directly to enrollment.',
                    'cta_quote'      => '"Every great chef started with a single step. Take yours today."',
                ),
            ),
            array(
                'title'    => 'Rates',
                'slug'     => 'rates',
                'template' => 'template-rates.php',
                'content'  => '',
                'meta'     => array(
                    'page_label'      => 'Updated for 2024',
                    'hero_title'      => 'Rates & Tuition Fees',
                    'hero_subtitle'   => 'Transparent pricing for all our programs — invest in your future with confidence.',
                    'programs_label'  => 'TESDA-Accredited',
                    'programs_title'  => 'Regular Programs',
                    'sc_label'        => 'Continuing Education',
                    'sc_title'        => 'Short Courses',
                    'cta_label'       => 'Ready to Enroll?',
                    'cta_title'       => 'Take the First Step',
                    'cta_subtitle'    => 'Contact our admissions team to learn more about payment plans, scholarships, and available schedules.',
                ),
            ),
            array(
                'title'    => 'Enroll Now',
                'slug'     => 'enroll-now',
                'template' => 'template-enroll.php',
                'content'  => '',
                'meta'     => array(
                    'page_label'        => 'Get Started',
                    'hero_subtitle'     => 'Complete the admission form below to begin your journey in the culinary and hospitality industry.',
                    'step_1_title'      => 'Personal Information',
                    'step_1_subtitle'   => 'Tell us about yourself so we can process your application.',
                    'step_2_title'      => 'Select Your Program',
                    'step_2_subtitle'   => 'Choose the program you\'d like to enroll in. Tuition and schedule details are shown for each.',
                    'step_3_title'      => 'Requirements Checklist',
                    'step_3_subtitle'   => 'Please confirm that you have prepared the following documents. Bring all original copies on your enrollment day.',
                    'step_4_title'      => 'Payment Information',
                    'step_4_subtitle'   => 'Review the tuition breakdown for your selected program and choose your preferred payment method.',
                    'step_5_title'      => 'Review Your Application',
                    'step_5_subtitle'   => 'Please review all information before submitting. Click "Edit" on any section to make changes.',
                ),
            ),
            array(
                'title'    => 'Host Your Event',
                'slug'     => 'host-your-event',
                'template' => 'template-host-your-event.php',
                'content'  => '',
            ),
        ),

        // =====================================================================
        // COURSES (Custom Post Type: 'course')
        // All content extracted from static HTML files in /courses/ folder.
        // 'meta' values populate ACF custom fields for the sidebar display.
        // 'menu_order' controls the display order on archive/listing pages.
        // =====================================================================
        'courses' => array(
            array(
                'title'      => 'Cookery NC II',
                'slug'       => 'cookery-nc-ii',
                'menu_order' => 1,
                'excerpt'    => 'Master professional cooking techniques, kitchen operations, and food safety standards.',
                'content'    => '<h2>About This Program</h2>
<p>The Cookery NC II Qualification consists of competencies that a person must achieve to clean kitchen areas, prepare hot, cold meals and desserts for guests in various food and beverage service facilities.</p>

<h2>Career Opportunities</h2>
<ul>
<li>Line Cook / Commis Chef</li>
<li>Kitchen Helper / Assistant</li>
<li>Food Preparation Specialist</li>
<li>Catering Cook</li>
<li>Restaurant Cook</li>
</ul>

<h2>What You\'ll Learn</h2>
<ul>
<li>Professional cooking techniques for hot and cold meals</li>
<li>Kitchen operations and food preparation methods</li>
<li>Food safety, sanitation, and hygiene standards</li>
<li>Dessert preparation and presentation</li>
<li>Equipment handling and kitchen management basics</li>
</ul>',
                'meta' => array(
                    'page_label'          => 'NC II Certification',
                    'certification_level' => 'NC II Certification',
                    'tuition_fee'         => '₱56,800',
                    'schedule'            => '3x a week',
                    'duration'            => '3 months (24 days)',
                ),
            ),
            array(
                'title'      => 'Bread & Pastry Production NC II',
                'slug'       => 'bread-and-pastry-nc-ii',
                'menu_order' => 2,
                'excerpt'    => 'Learn artisan baking, pastry arts, and bread production techniques.',
                'content'    => '<h2>About This Program</h2>
<p>The Bread and Pastry Production NC II is composed of essential building blocks of learning critical to a promising pâtissier or baker. The students will learn how to be confident in preparing and baking luscious and decadent desserts as well as different types of breads and pastries.</p>
<p>More than just baking, our Bread and Pastry Production NC II inculcates the values and disciplines that are critical in becoming successful in the service industry.</p>

<h2>Course Fee Inclusions</h2>
<ul>
<li>All ingredients and baking materials</li>
<li>Use of professional equipment and tools</li>
<li>Recipe booklet and learning materials</li>
<li>TESDA NC II assessment fee</li>
<li>Certificate of completion</li>
</ul>

<h2>What You\'ll Learn</h2>
<ul>
<li>Artisan bread and classical pastry techniques</li>
<li>Dough preparation, fermentation, and proofing</li>
<li>Professional baking methods and oven management</li>
<li>Pastry decoration and dessert presentation</li>
<li>Food safety and bakery sanitation standards</li>
</ul>',
                'meta' => array(
                    'page_label'          => 'NC II Certification',
                    'certification_level' => 'NC II Certification',
                    'tuition_fee'         => '₱46,800',
                    'schedule'            => '3x a week',
                    'duration'            => '1 month (18 days)',
                ),
            ),
            array(
                'title'      => 'Barista NC II',
                'slug'       => 'barista-nc-ii',
                'menu_order' => 3,
                'excerpt'    => 'Specialize in coffee preparation, latte art, and café operations.',
                'content'    => '<h2>About This Program</h2>
<p>The qualification consists of competencies that a person must achieve in the delivery of good quality coffee in commercially-operated cafes or specialty coffee shops. This qualification is specific to a person who specializes in making coffee beverages.</p>

<h2>Course Fee Inclusions</h2>
<ul>
<li>All coffee beans and beverage materials</li>
<li>Use of professional espresso machines and equipment</li>
<li>Recipe booklet and learning materials</li>
<li>TESDA NC II assessment fee</li>
<li>Certificate of completion</li>
</ul>

<h2>What You\'ll Learn</h2>
<ul>
<li>Espresso extraction and coffee preparation methods</li>
<li>Latte art techniques and milk steaming</li>
<li>Coffee bean varieties, origins, and roasting profiles</li>
<li>Café operations management and customer service</li>
<li>Equipment maintenance and quality standards</li>
</ul>',
                'meta' => array(
                    'page_label'          => 'NC II Certification',
                    'certification_level' => 'NC II Certification',
                    'tuition_fee'         => '₱18,000',
                    'schedule'            => '3x a week',
                    'duration'            => '10 days',
                ),
            ),
            array(
                'title'      => 'Housekeeping NC II',
                'slug'       => 'housekeeping-nc-ii',
                'menu_order' => 4,
                'excerpt'    => 'Professional housekeeping, room maintenance, and hospitality standards.',
                'content'    => '<h2>About This Program</h2>
<p>The Housekeeping Services program is composed of five learning blocks that focus on sanitation, proper usage of housekeeping equipment, tools and chemicals that help prepare the students to become successful housekeeping professionals.</p>

<h2>What You\'ll Learn</h2>
<ul>
<li>Professional housekeeping procedures and standards</li>
<li>Room setup techniques and bed-making excellence</li>
<li>Cleaning procedures and chemical handling</li>
<li>Guest service protocols and communication</li>
<li>Laundry and linen management</li>
<li>Equipment operation and maintenance</li>
</ul>

<h2>Career Opportunities</h2>
<ul>
<li>Hotel Housekeeper / Room Attendant</li>
<li>Housekeeping Supervisor</li>
<li>Resort Maintenance Staff</li>
<li>Institutional Cleaning Professional</li>
</ul>',
                'meta' => array(
                    'page_label'          => 'NC II Certification',
                    'certification_level' => 'NC II Certification',
                    'tuition_fee'         => '₱31,500',
                    'schedule'            => '3x a week',
                    'duration'            => '24 days / 5 hrs per session',
                ),
            ),
            array(
                'title'      => 'Food & Beverage Services NC II',
                'slug'       => 'food-and-beverage-nc-ii',
                'menu_order' => 5,
                'excerpt'    => 'Professional dining service, beverage preparation, and guest relations.',
                'content'    => '<h2>About This Program</h2>
<p>The Food &amp; Beverage Services NC II program trains students in professional dining service, including table setup, service procedures, beverage preparation, and the art of delivering exceptional hospitality experiences.</p>
<p>Graduates are equipped to work in hotels, restaurants, resorts, and catering establishments, providing world-class service to guests.</p>

<h2>Course Fee Inclusions</h2>
<ul>
<li>All training materials and supplies</li>
<li>Use of professional service equipment and tableware</li>
<li>Beverage preparation ingredients</li>
<li>TESDA NC II assessment fee</li>
<li>Certificate of completion</li>
</ul>

<h2>What You\'ll Learn</h2>
<ul>
<li>Professional table setup and dining service procedures</li>
<li>Beverage preparation and bar operations</li>
<li>Guest relations and customer service excellence</li>
<li>Food and beverage pairing knowledge</li>
<li>Banquet and event service management</li>
</ul>',
                'meta' => array(
                    'page_label'          => 'NC II Certification',
                    'certification_level' => 'NC II Certification',
                    'tuition_fee'         => '₱31,500',
                    'schedule'            => '3x a week',
                    'duration'            => '24 days / 5 hrs per session',
                ),
            ),
            array(
                'title'      => 'Culinary Arts',
                'slug'       => 'culinary-arts',
                'menu_order' => 6,
                'excerpt'    => 'The essential building blocks of learning critical to a promising chef.',
                'content'    => '<h2>About This Program</h2>
<p>The Culinary Arts Program is composed of essential building blocks of learning critical to a promising chef. More than just cooking, our culinary arts program inculcates in our students the values and discipline that are critical in becoming successful in this field.</p>
<p>The students will learn how to be confident in preparing dishes that would be the foundation of their never-ending quest for gustatory satisfaction.</p>

<h2>Program Duration</h2>
<ul>
<li>200 hours internal OJT</li>
<li>600 hours external OJT</li>
</ul>

<h2>What You\'ll Learn</h2>
<ul>
<li>Advanced cooking techniques and methods</li>
<li>Professional food presentation and plating</li>
<li>Menu planning and kitchen management</li>
<li>Food safety and sanitation standards</li>
<li>Values and discipline in the culinary profession</li>
</ul>',
                'meta' => array(
                    'page_label'          => 'Certificate Program',
                    'certification_level' => 'Certificate Program',
                    'tuition_fee'         => '₱141,500',
                    'schedule'            => '3x a week',
                    'duration'            => '6 months',
                ),
            ),
        ),

        // =====================================================================
        // SHORT COURSES (Custom Post Type: 'short_course')
        // All content extracted from static HTML files in /short-courses/ folder.
        // =====================================================================
        'short_courses' => array(
            array(
                'title'      => 'Baking',
                'slug'       => 'baking',
                'menu_order' => 1,
                'excerpt'    => 'Learn professional baking techniques, bread-making, and pastry arts.',
                'content'    => '<h2>About This Course</h2>
<p>Our Baking short course is a 5-day intensive program designed to introduce you to the fundamentals of professional baking. From artisan breads to classic pastries, you\'ll gain hands-on experience with essential techniques used in professional bakeries.</p>
<p>Whether you\'re a beginner or looking to sharpen your skills, this course provides a solid foundation in the art and science of baking.</p>

<h2>What You\'ll Learn</h2>
<ul>
<li>Bread-making fundamentals — dough mixing, kneading, fermentation, and baking</li>
<li>Classic pastry techniques — pies, tarts, and puff pastry</li>
<li>Cookie and cake baking essentials</li>
<li>Proper use of professional baking equipment and tools</li>
<li>Food safety and bakery sanitation standards</li>
</ul>

<h2>Who Is This For?</h2>
<ul>
<li>Home bakers looking to go professional</li>
<li>Food enthusiasts wanting to expand their baking skills</li>
<li>Aspiring pastry chefs and bakery entrepreneurs</li>
</ul>',
                'meta' => array(
                    'page_label'   => 'Short Course',
                    'course_type'  => 'Short Course',
                    'tuition_fee'  => '₱28,500',
                    'schedule'     => 'Monday to Friday',
                    'duration'     => '5 days',
                ),
            ),
            array(
                'title'      => 'Asian Cuisine',
                'slug'       => 'asian-cuisine',
                'menu_order' => 2,
                'excerpt'    => 'Explore the diverse flavors of Asian cooking in this 5-day intensive.',
                'content'    => '<h2>About This Course</h2>
<p>Immerse yourself in the rich and diverse flavors of Asian cooking. This 5-day intensive course covers the essential techniques, ingredients, and traditions behind some of the most beloved cuisines in the world — from Southeast Asian street food to refined East Asian dishes.</p>

<h2>What You\'ll Learn</h2>
<ul>
<li>Stir-frying, steaming, and wok techniques</li>
<li>Southeast Asian staples — curries, noodle dishes, and rice preparations</li>
<li>Chinese, Thai, and Filipino cooking fundamentals</li>
<li>Spice blending and paste preparation</li>
<li>Asian desserts and sweet treats</li>
<li>Plating and presentation for Asian cuisine</li>
</ul>

<h2>Who Is This For?</h2>
<ul>
<li>Food lovers wanting to master Asian flavors at home</li>
<li>Aspiring chefs looking to diversify their culinary repertoire</li>
<li>Restaurant professionals wanting to explore Asian cuisine</li>
</ul>',
                'meta' => array(
                    'page_label'   => 'Short Course',
                    'course_type'  => 'Short Course',
                    'tuition_fee'  => '₱28,550',
                    'schedule'     => 'Monday to Friday',
                    'duration'     => '5 days',
                ),
            ),
            array(
                'title'      => 'Italian Cuisine',
                'slug'       => 'italian-cuisine',
                'menu_order' => 3,
                'excerpt'    => 'Master authentic Italian cooking techniques in this 5-day course.',
                'content'    => '<h2>About This Course</h2>
<p>Discover the heart of Italian cooking in this 5-day intensive course. From fresh pasta and risotto to classic sauces and regional specialties, you\'ll learn authentic techniques passed down through generations of Italian culinary tradition.</p>

<h2>What You\'ll Learn</h2>
<ul>
<li>Fresh pasta making — from fettuccine to ravioli</li>
<li>Classic Italian sauces — pomodoro, carbonara, bolognese, and pesto</li>
<li>Risotto techniques and rice preparation</li>
<li>Italian appetizers and antipasti</li>
<li>Traditional Italian desserts — tiramisu, panna cotta, and more</li>
<li>Italian cooking philosophy — simplicity, quality ingredients, and technique</li>
</ul>

<h2>Who Is This For?</h2>
<ul>
<li>Italian food enthusiasts and home cooks</li>
<li>Chefs looking to perfect their Italian repertoire</li>
<li>Anyone wanting to bring authentic Italian flavors to their kitchen</li>
</ul>',
                'meta' => array(
                    'page_label'   => 'Short Course',
                    'course_type'  => 'Short Course',
                    'tuition_fee'  => '₱39,500',
                    'schedule'     => 'Monday to Friday',
                    'duration'     => '5 days',
                ),
            ),
            array(
                'title'      => 'Japanese Cuisine',
                'slug'       => 'japanese-cuisine',
                'menu_order' => 4,
                'excerpt'    => 'Learn sushi, ramen, tempura, and authentic Japanese cooking techniques.',
                'content'    => '<h2>About This Course</h2>
<p>Experience the precision and artistry of Japanese cooking in this 5-day intensive course. From the delicate art of sushi-making to the rich, comforting flavors of ramen, you\'ll learn the techniques and principles that define one of the world\'s most revered cuisines.</p>

<h2>What You\'ll Learn</h2>
<ul>
<li>Sushi and sashimi preparation — rice seasoning, fish selection, and rolling techniques</li>
<li>Ramen — broth-making, noodle preparation, and toppings</li>
<li>Tempura — batter preparation and deep-frying technique</li>
<li>Japanese knife skills and ingredient preparation</li>
<li>Miso soup, donburi, and bento essentials</li>
<li>Japanese plating and presentation aesthetics</li>
</ul>

<h2>Who Is This For?</h2>
<ul>
<li>Japanese food enthusiasts and sushi lovers</li>
<li>Chefs wanting to add Japanese dishes to their menu</li>
<li>Anyone fascinated by the art and discipline of Japanese cooking</li>
</ul>',
                'meta' => array(
                    'page_label'   => 'Short Course',
                    'course_type'  => 'Short Course',
                    'tuition_fee'  => '₱36,750',
                    'schedule'     => 'Monday to Friday',
                    'duration'     => '5 days',
                ),
            ),
            array(
                'title'      => 'International Cuisine',
                'slug'       => 'international-cuisine',
                'menu_order' => 5,
                'excerpt'    => 'Explore global culinary traditions and flavors from around the world.',
                'content'    => '<h2>About This Course</h2>
<p>Take a culinary world tour in this 5-day intensive course. From European classics to American comfort food to Middle Eastern specialties, you\'ll explore the techniques, flavors, and traditions that define global cuisine.</p>

<h2>What You\'ll Learn</h2>
<ul>
<li>French cooking techniques — sauces, braising, and sautéing</li>
<li>Mediterranean cuisine — Greek, Spanish, and Turkish flavors</li>
<li>American comfort food and modern fusion</li>
<li>Middle Eastern staples — hummus, falafel, and shawarma</li>
<li>Latin American cuisine — ceviches, tacos, and salsas</li>
<li>Cross-cultural plating and presentation</li>
</ul>

<h2>Who Is This For?</h2>
<ul>
<li>Aspiring chefs wanting a broad culinary foundation</li>
<li>Food lovers who enjoy exploring international flavors</li>
<li>Professional cooks looking to diversify their skill set</li>
</ul>',
                'meta' => array(
                    'page_label'   => 'Short Course',
                    'course_type'  => 'Short Course',
                    'tuition_fee'  => '₱36,400',
                    'schedule'     => 'Monday to Friday',
                    'duration'     => '5 days',
                ),
            ),
            array(
                'title'      => 'Special Class',
                'slug'       => 'special-class',
                'menu_order' => 6,
                'excerpt'    => 'Advanced and specialty culinary workshops for serious enthusiasts.',
                'content'    => '<h2>About This Course</h2>
<p>Our Special Class is a premium, 5-day advanced workshop designed for those who want a focused, personalized culinary experience. This class covers specialized topics and advanced techniques that go beyond our standard short course offerings.</p>
<p>With smaller class sizes and more instructor attention, the Special Class provides an intensive, tailored learning experience for serious culinary enthusiasts and professionals.</p>

<h2>What You\'ll Learn</h2>
<ul>
<li>Advanced cooking techniques and specialty methods</li>
<li>Specialized cuisine topics based on current class offering</li>
<li>Fine dining preparation and presentation</li>
<li>Menu development and recipe creation</li>
<li>Professional kitchen workflow and time management</li>
</ul>

<h2>Who Is This For?</h2>
<ul>
<li>Experienced cooks ready for advanced-level training</li>
<li>Culinary professionals seeking specialized skills</li>
<li>Anyone wanting a premium, personalized learning experience</li>
</ul>',
                'meta' => array(
                    'page_label'   => 'Short Course',
                    'course_type'  => 'Special Class',
                    'tuition_fee'  => '₱45,000',
                    'schedule'     => 'Monday to Friday',
                    'duration'     => '5 days',
                ),
            ),
        ),

        // =====================================================================
        // TESTIMONIALS (Custom Post Type: 'testimonial')
        // Matches the fallback testimonials in front-page.php
        // =====================================================================
        'testimonials' => array(
            array(
                'title'      => 'Beverly Yambao',
                'menu_order' => 1,
                'content'    => '<p>"Home Culinary gave me the flexible schedule I needed while still providing a comprehensive curriculum. The hands-on experience from day one made all the difference in my career."</p>',
            ),
            array(
                'title'      => 'Ralen Dave Roxas',
                'menu_order' => 2,
                'content'    => '<p>"The training at Home Culinary was practical and industry-focused. With the support of expert faculty and real kitchen experience, I was able to achieve my goals faster than I imagined."</p>',
            ),
        ),

        // =====================================================================
        // NAVIGATION MENUS
        // Three menus matching the registered locations in functions.php.
        // 'items' are defined as page slugs or custom URLs.
        // =====================================================================
        'menus' => array(
            'primary' => array(
                'name'     => 'Primary Menu',
                'location' => 'menu-1',
                'items'    => array(
                    // Each item: 'type' => 'page' uses page slug, 'type' => 'custom' uses a URL
                    array( 'type' => 'page', 'slug' => 'home',          'title' => 'Home' ),
                    array( 'type' => 'page', 'slug' => 'courses',       'title' => 'Courses' ),
                    array( 'type' => 'page', 'slug' => 'short-courses', 'title' => 'Short Courses' ),
                    array( 'type' => 'page', 'slug' => 'admissions',    'title' => 'Admissions' ),
                    array( 'type' => 'page', 'slug' => 'about',         'title' => 'About' ),
                ),
            ),
            'footer_programs' => array(
                'name'     => 'Footer Programs',
                'location' => 'footer-programs',
                'items'    => array(
                    array( 'type' => 'page', 'slug' => 'courses',       'title' => 'Courses' ),
                    array( 'type' => 'page', 'slug' => 'short-courses', 'title' => 'Short Courses' ),
                    array( 'type' => 'page', 'slug' => 'rates',         'title' => 'Rates' ),
                ),
            ),
            'footer_school' => array(
                'name'     => 'Footer School',
                'location' => 'footer-school',
                'items'    => array(
                    array( 'type' => 'page', 'slug' => 'about',          'title' => 'About' ),
                    array( 'type' => 'page', 'slug' => 'admissions',     'title' => 'Admissions' ),
                    array( 'type' => 'page', 'slug' => 'host-your-event','title' => 'Host Your Event' ),
                ),
            ),
        ),
    );
}

// Temporary script to forcefully populate Enroll Now page meta if it's currently empty
add_action('admin_init', 'force_populate_enroll_page_meta');
function force_populate_enroll_page_meta() {
    $page = get_page_by_path('enroll-now');
    if ($page) {
        $meta_fields = array(
            'page_label'        => array('Get Started', 'field_enp_page_label'),
            'hero_subtitle'     => array('Complete the admission form below to begin your journey in the culinary and hospitality industry.', 'field_enp_hero_subtitle'),
            'step_1_title'      => array('Personal Information', 'field_enp_step1_title'),
            'step_1_subtitle'   => array('Tell us about yourself so we can process your application.', 'field_enp_step1_subtitle'),
            'step_2_title'      => array('Select Your Program', 'field_enp_step2_title'),
            'step_2_subtitle'   => array('Choose the program you\'d like to enroll in. Tuition and schedule details are shown for each.', 'field_enp_step2_subtitle'),
            'step_3_title'      => array('Requirements Checklist', 'field_enp_step3_title'),
            'step_3_subtitle'   => array('Please confirm that you have prepared the following documents. Bring all original copies on your enrollment day.', 'field_enp_step3_subtitle'),
            'step_4_title'      => array('Payment Information', 'field_enp_step4_title'),
            'step_4_subtitle'   => array('Review the tuition breakdown for your selected program and choose your preferred payment method.', 'field_enp_step4_subtitle'),
            'step_5_title'      => array('Review Your Application', 'field_enp_step5_title'),
            'step_5_subtitle'   => array('Please review all information before submitting. Click "Edit" on any section to make changes.', 'field_enp_step5_subtitle'),
        );
        foreach ($meta_fields as $key => $data) {
            $value = $data[0];
            $field_key = $data[1];
            if (get_post_meta($page->ID, $key, true) === '') {
                update_post_meta($page->ID, $key, $value);
                update_post_meta($page->ID, '_' . $key, $field_key);
            }
        }
    }
}

// Temporary script to forcefully populate Admissions page meta if it's currently empty
add_action('admin_init', 'force_populate_admissions_page_meta');
function force_populate_admissions_page_meta() {
    $page = get_page_by_path('admissions');
    if ($page) {
        $meta_fields = array(
            'page_label'      => array('Join Us', 'field_adm_page_label'),
            'hero_subtitle'   => array('Your journey to a rewarding career starts here. Learn about our enrollment process, requirements, and policies.', 'field_adm_hero_subtitle'),
            'step_1_title'    => array('Evaluation', 'field_adm_step1_title'),
            'step_1_desc'     => array("Submit your application for review. Admissions are on a rolling basis — there's no fixed deadline, so you can apply anytime.", 'field_adm_step1_desc'),
            'step_2_title'    => array('Interview', 'field_adm_step2_title'),
            'step_2_desc'     => array('Meet with our admissions team for an interview that assesses your interest, motivation, and leadership potential in the culinary field.', 'field_adm_step2_desc'),
            'step_3_title'    => array('Decision', 'field_adm_step3_title'),
            'step_3_desc'     => array("You'll receive one of three outcomes: Accepted, Waitlisted, or Not Admitted. Accepted students can proceed directly to enrollment.", 'field_adm_step3_desc'),
            'policy_label'    => array('Enrollment Policies', 'field_adm_policy_label'),
            'policy_title'    => array('Tuition & Fees', 'field_adm_policy_title'),
            'policy_content'  => array('<p>A 60% tuition fee collection is required upon enrollment. The remaining 40% is payable within the term according to the agreed payment schedule.</p><p>For private sector applicants, a reservation fee is required to secure your slot. This fee is non-refundable but will be deducted from your total tuition upon enrollment.</p>', 'field_adm_policy_content'),
        );
        foreach ($meta_fields as $key => $data) {
            $value = $data[0];
            $field_key = $data[1];
            if (get_post_meta($page->ID, $key, true) === '') {
                update_post_meta($page->ID, $key, $value);
                update_post_meta($page->ID, '_' . $key, $field_key);
            }
        }
    }
}
