<?php
$page_title = 'Application Tutorials & Technical Guides - Electron Group';
$current_page = 'news';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Application Tutorials</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="news.php">News &amp; Media</a>
            <span>/</span>
            <a href="tutorials.php" class="active">Tutorials</a>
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
                    <a href="media-center.php" class="subpage-nav-btn"><i class="fa fa-photo-video"></i> Media Center</a>
                    <a href="research.php" class="subpage-nav-btn"><i class="fa fa-flask"></i> Research</a>
                    <a href="tutorials.php" class="subpage-nav-btn active"><i class="fa fa-chalkboard-teacher"></i> Tutorials</a>
                    <a href="videos.php" class="subpage-nav-btn"><i class="fa fa-video"></i> Videos</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Textile-Printing.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Textile-Printing.jpg';" alt="Tutorials - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Step-by-Step Processing Guides for Master Printers</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Ensure flawless production runs with our practical technical guides. Each tutorial outlines recommended mesh counts, squeegee hardness, paste preparation ratios, and curing profiles.
                    </p>

                    <!-- Tutorials List -->
                    <div style="display: flex; flex-direction: column; gap: 20px; margin: 25px 0 35px 0;">
                        <!-- Tutorial 1 -->
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 22px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <span style="background: rgba(8, 13, 99, 0.1); color: #080d63; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 4px;">Denim Processing</span>
                                <span style="font-size: 13px; color: #64748b;">Guide #101</span>
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: #080d63; font-size: 18px;">How to Prepare and Print Steam-Free Denim Discharge Paste</h3>
                            <p style="margin: 0 0 12px 0; font-size: 13.5px; color: #555; line-height: 1.6;">
                                Learn the exact mixing ratios for Electron's Denim Discharge Kit, pot life storage instructions (stable up to 30+ days), and flash-cure guidelines without fabric steaming.
                            </p>
                            <a href="denim-garment-treatments.php" style="color: #080d63; font-weight: 600; font-size: 13px; text-decoration: none;">View Complete Recipe &rarr;</a>
                        </div>

                        <!-- Tutorial 2 -->
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 22px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <span style="background: rgba(0, 102, 255, 0.1); color: #0066ff; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 4px;">Textile Printing</span>
                                <span style="font-size: 13px; color: #64748b;">Guide #102</span>
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: #080d63; font-size: 18px;">Achieving Reactive-Feel Softness with Pigment Binders</h3>
                            <p style="margin: 0 0 12px 0; font-size: 13.5px; color: #555; line-height: 1.6;">
                                A walkthrough on adjusting thickener viscosity and crosslinker concentration to match the ultra-soft hand feel of reactive dye prints while slashing water and power usage.
                            </p>
                            <a href="textile-chemicals.php" style="color: #080d63; font-weight: 600; font-size: 13px; text-decoration: none;">View Complete Recipe &rarr;</a>
                        </div>

                        <!-- Tutorial 3 -->
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 22px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <span style="background: rgba(5, 150, 105, 0.1); color: #059669; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 4px;">Digital DTG</span>
                                <span style="font-size: 13px; color: #64748b;">Guide #103</span>
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: #080d63; font-size: 18px;">Optimal Pre-Treatment Application for DTG Dark Cotton Garments</h3>
                            <p style="margin: 0 0 12px 0; font-size: 13.5px; color: #555; line-height: 1.6;">
                                Calibration guide for spray weight (grams per sq. meter), heat press hovering, and parchment pressure to eliminate staining halos when using Laser® 4000 PT primer.
                            </p>
                            <a href="digital-printing.php" style="color: #080d63; font-weight: 600; font-size: 13px; text-decoration: none;">View Complete Recipe &rarr;</a>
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
