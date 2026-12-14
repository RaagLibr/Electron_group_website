<?php
$page_title = 'News & Media - Electron Group Announcements & Industry Insights';
$current_page = 'news';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>News &amp; Media</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="news.php" class="active">News &amp; Media</a>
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
                    <a href="news.php" class="subpage-nav-btn active"><i class="fa fa-newspaper"></i> All News</a>
                    <a href="media-center.php" class="subpage-nav-btn"><i class="fa fa-photo-video"></i> Media Center</a>
                    <a href="research.php" class="subpage-nav-btn"><i class="fa fa-flask"></i> Research</a>
                    <a href="tutorials.php" class="subpage-nav-btn"><i class="fa fa-chalkboard-teacher"></i> Tutorials</a>
                    <a href="videos.php" class="subpage-nav-btn"><i class="fa fa-video"></i> Videos</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/about-us.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/about-us.jpg';" alt="News &amp; Media - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Latest Press Releases, Industry News &amp; Formulation Updates</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Stay informed about novel product launches, international trade fairs, regulatory certifications, and green chemistry breakthroughs from Electron Group.
                    </p>

                    <!-- News Articles Grid -->
                    <div style="display: flex; flex-direction: column; gap: 24px; margin: 30px 0;">
                        <!-- Article 1 -->
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                            <span style="font-size: 12px; font-weight: 700; color: #0066ff; text-transform: uppercase; letter-spacing: 0.5px;">Product Innovation</span>
                            <h3 style="margin: 8px 0 10px 0; color: #080d63; font-size: 19px;">
                                Electron Unveils Zero-Steam Denim Discharge System with 30-Day Pot Life
                            </h3>
                            <p style="margin: 0 0 14px 0; font-size: 14px; color: #475569; line-height: 1.65;">
                                In a major breakthrough for industrial garment processing, Electron Group has formulated a high-stability denim discharge paste requiring zero steam fixation, drastically reducing water usage and boiler energy costs for denim wash mills.
                            </p>
                            <a href="denim-garment-treatments.php" style="color: #080d63; font-weight: 600; font-size: 13.5px; text-decoration: none;">Read Product Details &rarr;</a>
                        </div>

                        <!-- Article 2 -->
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                            <span style="font-size: 12px; font-weight: 700; color: #059669; text-transform: uppercase; letter-spacing: 0.5px;">Sustainability &amp; Compliance</span>
                            <h3 style="margin: 8px 0 10px 0; color: #080d63; font-size: 19px;">
                                Entire Laser TP (I) Pigment Dispersion Line Certified NPE &amp; VOC Free
                            </h3>
                            <p style="margin: 0 0 14px 0; font-size: 14px; color: #475569; line-height: 1.65;">
                                Meeting the highest environmental safety benchmarks, Electron's signature aqueous pigment dispersion line achieves full compliance with European chemical regulations, ensuring clean effluent discharge and zero toxic emissions.
                            </p>
                            <a href="environmental-impact.php" style="color: #080d63; font-weight: 600; font-size: 13.5px; text-decoration: none;">View Environmental Impact &rarr;</a>
                        </div>

                        <!-- Article 3 -->
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                            <span style="font-size: 12px; font-weight: 700; color: #f59e0b; text-transform: uppercase; letter-spacing: 0.5px;">Global Reach</span>
                            <h3 style="margin: 8px 0 10px 0; color: #080d63; font-size: 19px;">
                                SGIA USA Membership Deepens Electron's International Export Network
                            </h3>
                            <p style="margin: 0 0 14px 0; font-size: 14px; color: #475569; line-height: 1.65;">
                                Through continuous collaboration with international screenprinting and graphic imaging associations, Electron Group delivers global formulation trends to textile printers across Asia, the Middle East, Europe, and Latin America.
                            </p>
                            <a href="expertise.php" style="color: #080d63; font-weight: 600; font-size: 13.5px; text-decoration: none;">Learn About Our Expertise &rarr;</a>
                        </div>
                    </div>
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
