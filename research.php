<?php
$page_title = 'Technical Research & Formulation Science - Electron Group';
$current_page = 'news';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Research &amp; Formulation Science</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="news.php">News &amp; Media</a>
            <span>/</span>
            <a href="research.php" class="active">Research</a>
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
                    <a href="research.php" class="subpage-nav-btn active"><i class="fa fa-flask"></i> Research</a>
                    <a href="tutorials.php" class="subpage-nav-btn"><i class="fa fa-chalkboard-teacher"></i> Tutorials</a>
                    <a href="videos.php" class="subpage-nav-btn"><i class="fa fa-video"></i> Videos</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Products-Solutions.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Products-Solutions.jpg';" alt="Research - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Advanced Polymer Physics, Dispersions &amp; Green Synthesis</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        The chemical industry is undergoing a historic shift toward bio-compatibility, energy minimization, and ultra-low toxicity. Electron Group's research division leads this transformation through applied polymer research and cutting-edge pigment dispersion engineering.
                    </p>

                    <!-- Core Research Thrusts -->
                    <h3 style="margin-top: 30px; color: #080d63;">Primary Scientific Domains</h3>
                    <div style="display: flex; flex-direction: column; gap: 20px; margin: 20px 0 32px 0;">
                        <div style="background: #f8fafc; border-left: 4px solid #080d63; padding: 20px; border-radius: 0 6px 6px 0;">
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 17px;">Surfactant Science in High-Shear Pigment Systems</h4>
                            <p style="margin: 0; font-size: 13.5px; color: #555; line-height: 1.65;">
                                Investigating electrostatic and steric stabilization mechanisms to eliminate agglomeration in aqueous pigment pastes under high-speed rotary printing conditions.
                            </p>
                        </div>

                        <div style="background: #f8fafc; border-left: 4px solid #0066ff; padding: 20px; border-radius: 0 6px 6px 0;">
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 17px;">Self-Crosslinking Acrylic Emulsions Without Formaldehyde</h4>
                            <p style="margin: 0; font-size: 13.5px; color: #555; line-height: 1.65;">
                                Developing functional copolymer architectures that crosslink at lower curing temperatures (130°C–140°C) with zero free-formaldehyde release, yielding soft elastomeric films with superior crocking resistance.
                            </p>
                        </div>

                        <div style="background: #f8fafc; border-left: 4px solid #059669; padding: 20px; border-radius: 0 6px 6px 0;">
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 17px;">Aqueous Primers for Direct-to-Garment (DTG) Inks</h4>
                            <p style="margin: 0; font-size: 13.5px; color: #555; line-height: 1.65;">
                                Engineering polyvalent salt coagulants and specialty primers (Laser® 4000 PT) that rapidly flash-coagulate pigment ink droplets on dark cotton and polyester fabrics, maximizing optical density while preventing fiber bleed.
                            </p>
                        </div>
                    </div>

                    <div style="background: #f1f5f9; border-left: 4px solid #080d63; padding: 20px 24px; border-radius: 0 6px 6px 0;">
                        <h4 style="margin: 0 0 8px 0; color: #080d63; font-size: 17px;">Request Technical Whitepapers &amp; Test Reports</h4>
                        <p style="margin: 0 0 12px 0; font-size: 14px; color: #475569;">Our R&amp;D team shares technical whitepapers and laboratory comparison data with qualified chemical engineers and institutional researchers.</p>
                        <a href="contact.php?inquiry=Research+Whitepapers" class="btn btn-primary" style="padding: 9px 18px; font-size: 13.5px; display: inline-block;">Request Research Data &rarr;</a>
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
