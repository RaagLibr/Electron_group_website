<?php
$page_title = 'Mission & Vision - Sustainable Chemical Formulations';
$current_page = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Mission &amp; Vision</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="about.php">About</a>
            <span>/</span>
            <a href="mission-vision.php" class="active">Mission &amp; Vision</a>
        </div>
    </div>
</div>

<!-- Main Page Content Section -->
<section class="page-content-section">
    <div class="container">
        <div class="page-layout-grid">
            <!-- Main Content Area -->
            <article class="main-article">
                <!-- Subpage Quick Navigation -->
                <div class="subpage-quick-nav">
                    <a href="about.php" class="subpage-nav-btn"><i class="fa fa-info-circle"></i> About Overview</a>
                    <a href="mission-vision.php" class="subpage-nav-btn active"><i class="fa fa-bullseye"></i> Mission &amp; Vision</a>
                    <a href="our-history.php" class="subpage-nav-btn"><i class="fa fa-history"></i> Our History</a>
                    <a href="our-team.php" class="subpage-nav-btn"><i class="fa fa-users"></i> Our Team</a>
                    <a href="corporate-social-responsibility.php" class="subpage-nav-btn"><i class="fa fa-hands-helping"></i> CSR</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/mission-vision.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/mission-vision.jpg';" alt="Mission &amp; Vision - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Our Driving Purpose &amp; Aspirational Future</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        At Electron Group, our philosophy is straightforward: <em>"Our Chemistry Works For You."</em> We exist to deliver precision chemical technologies that empower our partners to manufacture world-class goods while actively protecting natural habitats.
                    </p>

                    <!-- Dual Mission & Vision Cards -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin: 30px 0;">
                        <!-- Mission Card -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #080d63; padding: 26px; border-radius: 6px;">
                            <div style="width: 48px; height: 48px; border-radius: 8px; background: rgba(8, 13, 99, 0.08); color: #080d63; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 14px;">
                                <i class="fa fa-bullseye"></i>
                            </div>
                            <h3 style="margin: 0 0 10px 0; color: #080d63; font-size: 20px;">Our Mission</h3>
                            <blockquote style="margin: 0 0 12px 0; padding-left: 12px; border-left: 3px solid #080d63; font-size: 14.5px; color: #080d63; font-weight: 600; font-style: italic;">
                                "Our mission is to drive positive impacts on technology, people, and the environment, creating a lasting difference."
                            </blockquote>
                            <p style="font-size: 13.5px; color: #475569; line-height: 1.65; margin: 0;">
                                To innovate, formulate, and manufacture cutting-edge, eco-friendly specialty chemicals, pigment binders, and dispersions that elevate client product quality, maximize production efficiency, and drastically reduce carbon and water footprints.
                            </p>
                        </div>

                        <!-- Vision Card -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #0066ff; padding: 26px; border-radius: 6px;">
                            <div style="width: 48px; height: 48px; border-radius: 8px; background: rgba(0, 102, 255, 0.08); color: #0066ff; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 14px;">
                                <i class="fa fa-eye"></i>
                            </div>
                            <h3 style="margin: 0 0 10px 0; color: #080d63; font-size: 20px;">Our Vision</h3>
                            <p style="font-size: 14px; color: #475569; line-height: 1.7; margin: 0;">
                                To be acclaimed globally as India's most innovative, trusted, and sustainable specialty chemicals partner—recognized worldwide for breakthrough green formulations, zero-steam pigment technology, and customer-first service.
                            </p>
                        </div>
                    </div>

                    <!-- Core Values -->
                    <h3 style="color: #080d63; margin-top: 35px;">Our Core Corporate Values</h3>
                    <ul style="margin: 16px 0 24px 20px; line-height: 1.8; color: #334155;">
                        <li><strong>Customer Centrality:</strong> We measure our success solely by the commercial yield and technical satisfaction of our valued clients.</li>
                        <li><strong>Uncompromised Quality:</strong> Stringent multi-parameter testing across all 6,000+ M.T. of annual production.</li>
                        <li><strong>Ecological Stewardship:</strong> Designing formulations that conserve clean water, reduce thermal energy demands, and prevent aquatic toxicity.</li>
                        <li><strong>Scientific Integrity:</strong> Honest application guidelines, clear technical data sheets, and verified safety testing.</li>
                        <li><strong>People-First Culture:</strong> Investing in our people, respecting diversity, and giving back through the Electron Charitable Trust.</li>
                    </ul>
                </div>
            </article>

            <!-- Sidebar -->
            <aside class="sidebar-wrapper">
                <?php require_once __DIR__ . '/includes/sidebar-form.php'; ?>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
