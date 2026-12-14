<?php
$page_title = 'Media Center - Downloads, Press Kits & Official Assets';
$current_page = 'news';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Media Center</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="news.php">News &amp; Media</a>
            <span>/</span>
            <a href="media-center.php" class="active">Media Center</a>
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
                    <a href="news.php" class="subpage-nav-btn"><i class="fa fa-newspaper"></i> All News</a>
                    <a href="media-center.php" class="subpage-nav-btn active"><i class="fa fa-photo-video"></i> Media Center</a>
                    <a href="research.php" class="subpage-nav-btn"><i class="fa fa-flask"></i> Research</a>
                    <a href="tutorials.php" class="subpage-nav-btn"><i class="fa fa-chalkboard-teacher"></i> Tutorials</a>
                    <a href="videos.php" class="subpage-nav-btn"><i class="fa fa-video"></i> Videos</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Innovation.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2023/12/Innovation.jpg';" alt="Media Center - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Official Media Assets, Press Releases &amp; Brand Guidelines</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Welcome to the official media resource hub of Electron Group. Here you can access high-resolution brand assets, corporate logos, executive headshots, and authenticated company backgrounders for media and editorial publications.
                    </p>

                    <!-- Media Assets Grid -->
                    <h3 style="margin-top: 30px; color: #080d63;">Downloadable Media Resources</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin: 20px 0 32px 0;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #080d63; padding: 22px; border-radius: 6px;">
                            <h4 style="margin: 0 0 8px 0; color: #080d63; font-size: 16px;">Corporate Identity Kit</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin-bottom: 12px;">Official high-resolution vector and raster logos (EPS, PNG, SVG), color palette standards, and typeface guidelines.</p>
                            <a href="contact.php?inquiry=Media+Kit" style="color: #080d63; font-weight: 600; font-size: 13px; text-decoration: none;"><i class="fa fa-download"></i> Request Corporate Kit</a>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #0066ff; padding: 22px; border-radius: 6px;">
                            <h4 style="margin: 0 0 8px 0; color: #080d63; font-size: 16px;">Product Catalog &amp; Brochure</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin-bottom: 12px;">Complete 40-page master portfolio detailing formulations across all 14 specialized divisions with technical tables.</p>
                            <a href="contact.php?inquiry=Product+Brochure" style="color: #080d63; font-weight: 600; font-size: 13px; text-decoration: none;"><i class="fa fa-download"></i> Request Master Catalog</a>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #059669; padding: 22px; border-radius: 6px;">
                            <h4 style="margin: 0 0 8px 0; color: #080d63; font-size: 16px;">Sustainability Profile</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin-bottom: 12px;">Official documentation covering Zero-VOC certifications, GOTS compliance, and environmental safety standards.</p>
                            <a href="corporate-social-responsibility.php" style="color: #080d63; font-weight: 600; font-size: 13px; text-decoration: none;"><i class="fa fa-arrow-right"></i> View CSR Documentation</a>
                        </div>
                    </div>

                    <div style="background: #080d63; color: #ffffff; padding: 24px 28px; border-radius: 6px;">
                        <h4 style="margin: 0 0 8px 0; color: #ffffff; font-size: 18px;">Journalist &amp; Editorial Inquiries</h4>
                        <p style="margin: 0 0 14px 0; color: #e2e8f0; font-size: 14px; line-height: 1.65;">
                            Members of the press requesting executive interviews, high-resolution imagery, or technical quotes can contact our corporate communications desk directly.
                        </p>
                        <a href="mailto:info@electrongroup.com?subject=Press%20Inquiry" class="btn btn-primary" style="background: #0066ff; color: #ffffff; padding: 9px 20px; text-decoration: none; border-radius: 4px; display: inline-block;"><i class="fa fa-envelope"></i> Email Media Desk</a>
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
