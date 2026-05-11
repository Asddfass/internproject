<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php 
  $favicon = get_theme_mod( 'site_favicon' );
  if ( $favicon ) : ?>
    <link rel="icon" href="<?php echo esc_url( $favicon ); ?>" type="image/png">
  <?php else : ?>
    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo/Icon%20-%20Colored.png" type="image/png">
  <?php endif; ?>
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- ==================== HEADER ==================== -->
  <header class="site-header" id="site-header">
    <div class="header-inner">
      <div class="site-logo">
        <?php 
        $header_logo = get_theme_mod( 'header_logo' );
        if ( $header_logo ) {
            ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <img src="<?php echo esc_url( $header_logo ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="custom-logo" />
            </a>
            <?php
        } else {
            ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo/Horizontal - White and Colored.png" alt="<?php bloginfo( 'name' ); ?>" />
            </a>
            <?php
        }
        ?>
      </div>
      
      <?php
      // Render the primary navigation menu and strip ul/li tags to match static CSS (.main-nav > a)
      $desktop_menu = wp_nav_menu(
        array(
          'theme_location' => 'menu-1',
          'container'      => false,
          'fallback_cb'     => '__return_false',
          'items_wrap'      => '%3$s',
          'echo'            => false,
        )
      );
      
      echo '<nav class="main-nav" id="main-nav">';
      if ( $desktop_menu ) {
          // WHY regex instead of strip_tags: WordPress puts 'current-menu-item' on the <li>,
          // but our CSS expects class="active" on the <a> tag. strip_tags loses all classes.
          // This regex finds each <li>…<a>…</a>…</li> block, checks if the <li> has
          // the 'current-menu-item' class, and adds class="active" to the <a> if so.
          preg_match_all( '/<li[^>]*class="([^"]*)"[^>]*>\s*<a\s([^>]*)>(.*?)<\/a>/si', $desktop_menu, $matches, PREG_SET_ORDER );
          foreach ( $matches as $m ) {
              $li_classes = $m[1]; // Classes on the <li> element
              $a_attrs    = $m[2]; // Existing attributes on the <a> tag (href, etc.)
              $a_text     = $m[3]; // Link text (e.g. "Home", "Courses")

              // Check if this <li> is the current page
              $is_active = ( strpos( $li_classes, 'current-menu-item' ) !== false 
                          || strpos( $li_classes, 'current_page_item' ) !== false );

              if ( $is_active ) {
                  echo '<a ' . $a_attrs . ' class="active">' . $a_text . '</a>';
              } else {
                  echo '<a ' . $a_attrs . '>' . $a_text . '</a>';
              }
          }
      } else {
          // Fallback static links
          ?>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
          <a href="<?php echo esc_url( home_url( '/courses' ) ); ?>">Courses</a>
          <a href="<?php echo esc_url( home_url( '/short-courses' ) ); ?>">Short Courses</a>
          <a href="<?php echo esc_url( home_url( '/admissions' ) ); ?>">Admissions</a>
          <a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About</a>
          <?php
      }
      echo '</nav>';
      ?>

      <div class="nav-actions">
        <a href="<?php echo esc_url( home_url( '/host-your-event' ) ); ?>" class="btn btn-outline-white">Host Your Event</a>
        <a href="<?php echo esc_url( home_url( '/enroll-now' ) ); ?>" class="btn btn-primary">Enroll Now</a>
      </div>
      <button class="menu-toggle" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <!-- Mobile Nav Overlay -->
  <div class="mobile-nav" id="mobile-nav">
    <button class="mobile-nav-close" aria-label="Close menu">&times;</button>
    <?php
    // Mobile navigation reuses the same primary menu but strips ul/li tags to match static CSS
    $mobile_menu = wp_nav_menu(
      array(
        'theme_location' => 'menu-1',
        'container'      => false,
        'fallback_cb'     => '__return_false',
        'items_wrap'      => '%3$s',
        'echo'            => false,
      )
    );
    
    if ( $mobile_menu ) {
        // Same regex approach as desktop nav — transfer 'current-menu-item' to class="active"
        preg_match_all( '/<li[^>]*class="([^"]*)"[^>]*>\s*<a\s([^>]*)>(.*?)<\/a>/si', $mobile_menu, $matches, PREG_SET_ORDER );
        foreach ( $matches as $m ) {
            $li_classes = $m[1];
            $a_attrs    = $m[2];
            $a_text     = $m[3];
            $is_active = ( strpos( $li_classes, 'current-menu-item' ) !== false 
                        || strpos( $li_classes, 'current_page_item' ) !== false );
            if ( $is_active ) {
                echo '<a ' . $a_attrs . ' class="active">' . $a_text . '</a>';
            } else {
                echo '<a ' . $a_attrs . '>' . $a_text . '</a>';
            }
        }
    } else {
        // Fallback static links
        ?>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
        <a href="<?php echo esc_url( home_url( '/courses' ) ); ?>">Courses</a>
        <a href="<?php echo esc_url( home_url( '/short-courses' ) ); ?>">Short Courses</a>
        <a href="<?php echo esc_url( home_url( '/admissions' ) ); ?>">Admissions</a>
        <a href="<?php echo esc_url( home_url( '/about' ) ); ?>">About</a>
        <?php
    }
    ?>
    <a href="<?php echo esc_url( home_url( '/host-your-event' ) ); ?>" class="btn btn-outline-white">Host Your Event</a>
    <a href="<?php echo esc_url( home_url( '/enroll-now' ) ); ?>" class="btn btn-primary">Enroll Now</a>
  </div>
