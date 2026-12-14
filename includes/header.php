<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/contact-handler.php';

// Default page title if not set
if (!isset($page_title)) {
    $page_title = SITE_NAME . ' - ' . SITE_TAGLINE;
} else {
    $page_title = $page_title . ' - ' . SITE_NAME;
}

if (!isset($current_page)) {
    $current_page = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="Electron Group - Leading manufacturers and exporters of Speciality Binders, Printing Inks and Eco-friendly, Bio-degradable Speciality Chemicals since 1976.">
    <link rel="shortcut icon" href="images/icon.jpg" type="image/x-icon">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<header>
  <!-- Top Bar -->
  <div class="topbar">
    <a class="contact" href="tel:+919920077766"><span class="symbol">▣</span> +91 99200 77766</a>
    <a class="contact" href="mailto:info@electrongroup.com"><span class="symbol">✉</span> info@electrongroup.com</a>
  </div>

  <!-- Navbar Floating Directly On Top Of Carousel -->
  <div class="header-nav-wrap">
    <nav class="navbar" aria-label="Main navigation">
      <a class="brand" href="index.php" aria-label="Electron home">
        <img src="images/logo.png" alt="ELECTRON" width="197" height="46">
      </a>

      <button class="menu-toggle" type="button" aria-label="Toggle navigation"
              aria-expanded="false" id="menuToggle">
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
      </button>

      <div class="nav-links" id="navLinks">
        <!-- Home -->
        <div class="nav-item">
          <div class="nav-item-header">
            <a href="index.php" class="nav-link <?php echo is_active('home', $current_page); ?>">Home</a>
          </div>
        </div>

        <!-- About Dropdown -->
        <div class="nav-item has-dropdown">
          <div class="nav-item-header">
            <a href="about.php" class="nav-link <?php echo is_active('about', $current_page); ?>">About</a>
            <button type="button" class="dropdown-toggle-btn" aria-label="Toggle About submenu" aria-expanded="false"></button>
          </div>
          <div class="dropdown-menu">
            <!-- Expertise with Nested Flyout Submenu -->
            <div class="dropdown-submenu-item has-nested">
              <a href="expertise.php" class="dropdown-submenu-toggle" role="button" aria-haspopup="true" aria-expanded="false">
                <span>Our Expertise</span>
                <i class="fa fa-chevron-right submenu-arrow"></i>
              </a>
              <div class="nested-dropdown-menu">
                <a href="product-safety.php">Product Safety</a>
                <a href="technical-service.php">Technical Service</a>
                <a href="effects-advise.php">Effects Advise</a>
                <a href="customer-service.php">Customer Service</a>
                <a href="environmental-impact.php">Environmental Impact</a>
              </div>
            </div>

            <a href="corporate-social-responsibility.php">Corporate Social Responsibility</a>
            <a href="charitable-trust.php">Electron Charitable Trust</a>
            <a href="innovation.php">Innovation</a>
            <a href="locations.php">Locations</a>
            <a href="management-board.php">Management Board</a>
            <a href="mission-vision.php">Mission &amp; Vision</a>
            <a href="our-history.php">Our History</a>
            <a href="our-team.php">Our Team</a>
          </div>
        </div>

        <!-- Products & Solutions Dropdown (Exact match to screenshot) -->
        <div class="nav-item has-dropdown">
          <div class="nav-item-header">
            <a href="divisions.php" class="nav-link <?php echo is_active('divisions', $current_page); ?>">Products &amp; Solutions</a>
            <button type="button" class="dropdown-toggle-btn" aria-label="Toggle Products &amp; Solutions submenu" aria-expanded="false"></button>
          </div>
          <div class="dropdown-menu">
            <a href="product-finder.php">Product Finder</a>

            <!-- Nested Flyout for Textile Chemicals -->
            <div class="dropdown-submenu-item has-nested">
              <a href="textile-chemicals.php" class="dropdown-submenu-toggle" role="button" aria-haspopup="true" aria-expanded="false">
                <span>Textile Chemicals</span>
                <i class="fa fa-chevron-right submenu-arrow"></i>
              </a>
              <div class="nested-dropdown-menu">
                <a href="technical-textiles.php">Technical Textiles</a>
                <a href="home-textiles.php">Home Textiles</a>
                <a href="textile-printing.php">Textile Printing</a>
                <a href="textile-finishing.php">Textile Finishing</a>
                <a href="textile-processing.php">Textile Processing</a>
              </div>
            </div>

            <a href="digital-printing.php">Digital Printing (DTG)</a>
            <a href="artist-colours.php">Artist Colours and Supplies</a>
            <a href="construction-chemicals.php">Construction Chemicals</a>
            <a href="cosmetics-hygienics.php">Cosmetics and hygeinics</a>
            <a href="denim-garment-treatments.php">Denim and Garment Treatments</a>
            <a href="fabric-processing.php">Fabric Processing</a>
            <a href="household-care.php">Household Care</a>
            <a href="laundry-chemicals.php">Laundry Chemicals</a>
            <a href="garments.php">Garments</a>
            <a href="paints-plaster.php">Paints and Plaster</a>
            <a href="paper-packaging.php">Paper and Packaging</a>
            <a href="crop-care.php">Crop Care</a>
            <a href="other-activities.php">Other Activities</a>
          </div>
        </div>

        <!-- Career -->
        <div class="nav-item">
          <div class="nav-item-header">
            <a href="career.php" class="nav-link <?php echo is_active('career', $current_page); ?>">Career</a>
          </div>
        </div>

        <!-- Sustainability Dropdown -->
        <div class="nav-item has-dropdown">
          <div class="nav-item-header">
            <a href="sustainability.php" class="nav-link <?php echo is_active('sustainability', $current_page); ?>">Sustainability</a>
            <button type="button" class="dropdown-toggle-btn" aria-label="Toggle Sustainability submenu" aria-expanded="false"></button>
          </div>
          <div class="dropdown-menu">
            <a href="sustainability.php">Sustainability Overview&rarr;</a>
            <a href="policy-guidelines.php">Policy Guidelines</a>
            <a href="goals.php">Goals</a>
            <a href="social-responsibility.php">Social Responsibility</a>
            <a href="compliance.php">Compliance</a>
            <a href="sustainability-report.php">Sustainability Report</a>
          </div>
        </div>

        <!-- News & Media Dropdown -->
        <div class="nav-item has-dropdown">
          <div class="nav-item-header">
            <a href="news-media.php" class="nav-link <?php echo is_active('news', $current_page); ?>">News &amp; Media</a>
            <button type="button" class="dropdown-toggle-btn" aria-label="Toggle News &amp; Media submenu" aria-expanded="false"></button>
          </div>
          <div class="dropdown-menu">
            <a href="news-media.php" class="dropdown-overview-link">All News &amp; Media <span>&rarr;</span></a>
            <a href="news.php">News</a>
            <a href="media-center.php">Media Center</a>
            <a href="research.php">Research</a>
            <a href="tutorials.php">Tutorials</a>
            <a href="videos.php">Videos</a>
          </div>
        </div>

        <!-- Contact -->
        <div class="nav-item">
          <div class="nav-item-header">
            <a href="contact.php" class="nav-link <?php echo is_active('contact', $current_page); ?>">Contact</a>
          </div>
        </div>

        <!-- Shop Dropdown -->
        <div class="nav-item has-dropdown">
          <div class="nav-item-header">
            <a href="shop.php" class="nav-link <?php echo is_active('shop', $current_page); ?>">Shop</a>
            <button type="button" class="dropdown-toggle-btn" aria-label="Toggle Shop submenu" aria-expanded="false"></button>
          </div>
          <div class="dropdown-menu">
            <a href="shop.php" class="dropdown-overview-link">Shop Catalog <span>&rarr;</span></a>
            <a href="shop.php">Product Catalog</a>
            <a href="cart.php">Cart</a>
            <a href="checkout.php">Checkout</a>
            <a href="my-account.php">My account</a>
          </div>
        </div>

        <!-- Quick Contact Info Pushed Below Menu Items -->
        <div class="mobile-nav-footer">
          <a href="tel:+919920077766" class="mobile-nav-action">
            <i class="fa-solid fa-phone"></i> +91 99200 77766
          </a>
          <a href="mailto:info@electrongroup.com" class="mobile-nav-action">
            <i class="fa-solid fa-envelope"></i> info@electrongroup.com
          </a>
        </div>
      </div>
    </nav>
  </div>
  <div class="nav-backdrop" id="navBackdrop" onclick="closeMenu()"></div>
</header>