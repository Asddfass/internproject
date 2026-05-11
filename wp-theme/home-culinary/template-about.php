<?php
/**
 * Template Name: About Page
 * Every text section reads from post_meta with hardcoded fallback defaults.
 * WHY: This lets admin users edit ALL content from the ACF meta boxes.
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
            <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'page_label', true) ?: 'About Us'; ?></p>
            <h1><?php echo get_post_meta(get_the_ID(), 'hero_title', true) ?: 'Real Skills, Real Opportunities'; ?></h1>
        </div>
    </section>

    <!-- WHO WE ARE -->
    <section class="section bg-white">
        <div class="container">
            <div class="split">
                <div class="split-image fade-up">
                    <?php 
                    $who_we_are_img = home_culinary_get_image_url(get_the_ID(), 'who_we_are_image') ?: 'https://placehold.co/1200x800/eeeeee/333333?text=No+Image';
                    ?>
                    <img src="<?php echo esc_url($who_we_are_img); ?>" alt="Students in culinary class" class="hero-img-tall" />
                </div>
                <div class="split-text fade-up stagger-2">
                    <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'who_label', true) ?: 'Who We Are'; ?></p>
                    <h2><?php echo get_post_meta(get_the_ID(), 'who_title', true) ?: 'More Than a School — A Training Ground for Life'; ?></h2>
                    <?php 
                    $who_content = get_post_meta(get_the_ID(), 'who_content', true);
                    if ( ! empty( $who_content ) ) {
                        echo apply_filters('the_content', $who_content);
                    } else {
                    ?>
                        <p>At Home Culinary and Technical School (HC), we help aspiring chefs, hospitality professionals,
                            and career shifters gain the skills, confidence, and certifications they need to thrive.</p>
                        <p>We offer TESDA National Certificate (NC II) programs, workshops, and short courses that blend
                            management theory with practical experience — all in a warm, supportive environment.</p>
                        <p style="margin-top: 20px; font-weight: 600; color: #0a3428;">We welcome learners at every
                            stage:</p>
                        <ul class="about-list">
                            <li>Career starters seeking an industry-ready edge</li>
                            <li>Professionals aiming for career growth or change</li>
                            <li>Food lovers &amp; entrepreneurs turning passion into expertise</li>
                            <li>Young learners exploring hospitality and culinary arts</li>
                        </ul>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW WE PREPARE YOU -->
    <section class="section bg-cream">
        <div class="container">
            <div class="split" style="direction: rtl;">
                <div class="split-image fade-up" style="direction: ltr;">
                    <?php 
                    $prepare_img = home_culinary_get_image_url(get_the_ID(), 'prepare_image') ?: 'https://placehold.co/1200x800/eeeeee/333333?text=No+Image';
                    ?>
                    <img src="<?php echo esc_url($prepare_img); ?>" alt="Chef teaching students" class="hero-img-tall" />
                </div>
                <div class="split-text fade-up stagger-2" style="direction: ltr;">
                    <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'prepare_label', true) ?: 'How We Prepare You'; ?></p>
                    <h2><?php echo get_post_meta(get_the_ID(), 'prepare_title', true) ?: 'Expert Teaching, Hands-On Practice, Real-World Experience'; ?></h2>
                    <?php 
                    $prepare_content = get_post_meta(get_the_ID(), 'prepare_content', true);
                    if ( ! empty( $prepare_content ) ) {
                        echo apply_filters('the_content', $prepare_content);
                    } else {
                    ?>
                        <p>We combine expert teaching, hands-on practice, and real-world experience to help you thrive in the culinary and hospitality industries.</p>
                        <ul class="about-list">
                            <li><strong>Expert Faculty</strong> — Learn from seasoned industry professionals</li>
                            <li><strong>Hands-On Training</strong> — Real-world kitchen and service experience from day one</li>
                            <li><strong>Internship Opportunities</strong> — Partnered placements with hotels &amp; establishments</li>
                            <li><strong>In-Demand Skills</strong> — Competencies sought after by employers worldwide</li>
                        </ul>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>

    <!-- WHERE WE'RE HEADED -->
    <section class="section bg-white">
        <div class="container">
            <div class="split">
                <div class="split-image fade-up">
                    <?php 
                    $headed_img = home_culinary_get_image_url(get_the_ID(), 'headed_image') ?: 'https://placehold.co/1200x800/eeeeee/333333?text=No+Image';
                    ?>
                    <img src="<?php echo esc_url($headed_img); ?>" alt="Culinary students plating food" class="hero-img-tall" />
                </div>
                <div class="split-text fade-up stagger-2">
                    <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'headed_label', true) ?: "Where We're Headed"; ?></p>
                    <h2><?php echo get_post_meta(get_the_ID(), 'headed_title', true) ?: 'Real Skills, Real Character, Real Opportunities'; ?></h2>
                    <?php 
                    $headed_content = get_post_meta(get_the_ID(), 'headed_content', true);
                    if ( ! empty( $headed_content ) ) {
                        echo apply_filters('the_content', $headed_content);
                    } else {
                    ?>
                        <p>Our mission is simple: real skills, real character, and real opportunities for every student.</p>
                        <p>We are committed to being the leading TESDA-accredited training center for culinary and hospitality education — producing graduates who don't just know the theory, but can perform with confidence, integrity, and professionalism in any real-world setting.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW WE TEACH -->
    <section class="section bg-cream">
        <div class="container">
            <div class="split" style="direction: rtl;">
                <div class="split-image fade-up" style="direction: ltr;">
                    <?php 
                    $teach_img = home_culinary_get_image_url(get_the_ID(), 'teach_image') ?: 'https://placehold.co/1200x800/eeeeee/333333?text=No+Image';
                    ?>
                    <img src="<?php echo esc_url($teach_img); ?>" alt="Hands-on culinary training" class="hero-img-tall" />
                </div>
                <div class="split-text fade-up stagger-2" style="direction: ltr;">
                    <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'teach_label', true) ?: 'How We Teach'; ?></p>
                    <h2><?php echo get_post_meta(get_the_ID(), 'teach_title', true) ?: 'The Best Way to Learn Is by Doing'; ?></h2>
                    <?php 
                    $teach_content = get_post_meta(get_the_ID(), 'teach_content', true);
                    if ( ! empty( $teach_content ) ) {
                        echo apply_filters('the_content', $teach_content);
                    } else {
                    ?>
                        <p>We believe the best way to learn is by doing — through practice, projects, and real-world training.</p>
                        <ul class="about-list">
                            <li>Patterned after global education and industry standards</li>
                            <li>Modeled on corporate management training in technical &amp; vocational sciences</li>
                            <li>Strengthens technical skills through hands-on, real-world projects</li>
                            <li>Builds leadership, independence, and professional maturity</li>
                        </ul>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>

    <!-- WHO WE SERVE -->
    <section class="section bg-white">
        <div class="container">
            <div class="section-header fade-up">
                <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'serve_label', true) ?: 'Who We Serve'; ?></p>
                <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'serve_title', true) ?: 'A Place for Everyone Who Loves Food'; ?></h2>
                <p class="section-subtitle"><?php echo get_post_meta(get_the_ID(), 'serve_subtitle', true) ?: "Whether you're starting a new career, advancing your skills, or simply pursuing a passion — there's a place for you at Home Culinary."; ?></p>
            </div>
            
            <?php
            // Collect all defined cards
            $cards = array();
            for ($i = 1; $i <= 6; $i++) {
                $title = get_post_meta(get_the_ID(), 'serve_card_' . $i . '_title', true);
                $desc = get_post_meta(get_the_ID(), 'serve_card_' . $i . '_desc', true);
                if (!empty($title)) {
                    $cards[] = array('title' => $title, 'desc' => $desc);
                }
            }
            
            // Cards will only display if the user has provided a title in the ACF meta box.
            
            $count = count($cards);
            // Default card-grid-4 is for 4 columns. We can force the grid to adjust if there are fewer cards.
            $grid_style = ($count < 4) ? 'grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); justify-content: center;' : '';
            ?>
            <div class="card-grid <?php echo ($count === 4) ? 'card-grid-4' : ''; ?>" style="<?php echo $grid_style; ?>">
                <?php foreach ($cards as $index => $card) : 
                    $num = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                ?>
                <div class="card fade-up stagger-<?php echo ($index % 4) + 1; ?>" style="text-align:center; height: 100%; display: flex; flex-direction: column;">
                    <div class="card-body" style="flex: 1; display: flex; flex-direction: column; justify-content: flex-start;">
                        <h3 style="font-size:2.5rem; color: #b57e0f; margin-bottom: 16px; font-family: 'Fraunces', serif;"><?php echo $num; ?></h3>
                        <h3><?php echo esc_html($card['title']); ?></h3>
                        <p style="flex: 1;"><?php echo wp_kses_post($card['desc']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- OUR RATES -->
    <section class="section bg-cream text-center">
        <div class="container fade-up">
            <p class="section-label"><?php echo get_post_meta(get_the_ID(), 'rates_label', true) ?: 'Tuition & Fees'; ?></p>
            <h2 class="section-title"><?php echo get_post_meta(get_the_ID(), 'rates_title', true) ?: 'Our Rates'; ?></h2>
            <p class="section-subtitle"><?php echo get_post_meta(get_the_ID(), 'rates_subtitle', true) ?: 'We believe in transparent and accessible education. View our complete tuition breakdown for all TESDA-accredited programs and short courses.'; ?></p>
            <a href="<?php echo esc_url( home_url( '/rates' ) ); ?>" class="btn btn-primary">View Rates & Tuition</a>
        </div>
    </section>

    <!-- CTA -->
    <section class="quote-section bg-white">
        <div class="container fade-up">
            <blockquote class="text-teal" style="color: #0a3428;">
                <?php echo get_post_meta(get_the_ID(), 'cta_quote', true) ?: '"We don\'t just teach recipes — we build careers. Join a community where passion meets purpose."'; ?>
            </blockquote>
            <div style="margin-top: 40px;">
                <a href="<?php echo esc_url( home_url( '/enroll-now' ) ); ?>" class="btn btn-outline">Start Your Journey</a>
            </div>
        </div>
    </section>

<?php endwhile; ?>

<?php get_footer(); ?>
