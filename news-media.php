<?php
$page_title = 'News & Media - Corporate Announcements, Research & Tutorials';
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
            <a href="news-media.php" class="active">News &amp; Media</a>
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
                    <a href="news-media.php" class="subpage-nav-btn active"><i class="fa fa-newspaper"></i> News &amp; Media Hub</a>
                    <a href="news.php" class="subpage-nav-btn"><i class="fa fa-bullhorn"></i> News &amp; Press</a>
                    <a href="media-center.php" class="subpage-nav-btn"><i class="fa fa-photo-video"></i> Media Center</a>
                    <a href="research.php" class="subpage-nav-btn"><i class="fa fa-flask"></i> Research</a>
                    <a href="tutorials.php" class="subpage-nav-btn"><i class="fa fa-chalkboard-teacher"></i> Tutorials</a>
                    <a href="videos.php" class="subpage-nav-btn"><i class="fa fa-video"></i> Videos</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Innovation.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2023/12/Innovation.jpg';" alt="News &amp; Media Hub - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Knowledge, Industry Insights &amp; Scientific Advancements</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Welcome to the <strong>Electron Group News &amp; Media Portal</strong>. As an established global developer of specialty polymers, sustainable textile binders, and performance coatings since 1976, we actively document our product breakthroughs, technical tutorials, peer-reviewed whitepapers, and corporate updates.
                    </p>

                    <p>
                        Explore our five specialized media resource centers below to discover formulation guides, video demonstrations, laboratory research, and press kit archives:
                    </p>

                    <!-- The 5 Resource Sections Grid -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin: 30px 0;">
                        <!-- 1. News -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #080d63; padding: 22px; border-radius: 6px; display: flex; flex-direction: column;">
                            <h4 style="color: #080d63; font-size: 17px; margin: 0 0 10px 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-bullhorn" style="color: #080d63;"></i> Corporate News &amp; Press
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0 0 16px 0; flex-grow: 1;">
                                Real-time updates on groundbreaking product launches, international trade expo showcases, regulatory certifications, and plant expansion milestones.
                            </p>
                            <a href="news.php" class="finder-view-link" style="display: inline-flex;">Read Latest News <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- 2. Media Center -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #0066ff; padding: 22px; border-radius: 6px; display: flex; flex-direction: column;">
                            <h4 style="color: #080d63; font-size: 17px; margin: 0 0 10px 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-photo-video" style="color: #0066ff;"></i> Media Center &amp; Press Kit
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0 0 16px 0; flex-grow: 1;">
                                Download verified high-resolution vector logos, executive management portraits, official company fact sheets, and brand usage guidelines for media publications.
                            </p>
                            <a href="media-center.php" class="finder-view-link" style="display: inline-flex;">Open Media Center <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- 3. Research -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #059669; padding: 22px; border-radius: 6px; display: flex; flex-direction: column;">
                            <h4 style="color: #080d63; font-size: 17px; margin: 0 0 10px 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-flask" style="color: #059669;"></i> Scientific Research Papers
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0 0 16px 0; flex-grow: 1;">
                                In-depth technical papers on emulsion polymerization kinetics, rheology profiling in polyacrylate thickeners, and waterborne PFAS-free barrier physics.
                            </p>
                            <a href="research.php" class="finder-view-link" style="display: inline-flex;">Browse Research Papers <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- 4. Tutorials -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #d97706; padding: 22px; border-radius: 6px; display: flex; flex-direction: column;">
                            <h4 style="color: #080d63; font-size: 17px; margin: 0 0 10px 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-chalkboard-teacher" style="color: #d97706;"></i> Master Printer Tutorials
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0 0 16px 0; flex-grow: 1;">
                                Practical recipe guides for mesh counts, squeegee hardness, curing parameters, and paste preparation for 3D foam puff, metallic pearl, and DTG printing.
                            </p>
                            <a href="tutorials.php" class="finder-view-link" style="display: inline-flex;">Explore Practical Guides <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- 5. Videos -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #7c3aed; padding: 22px; border-radius: 6px; display: flex; flex-direction: column;">
                            <h4 style="color: #080d63; font-size: 17px; margin: 0 0 10px 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-video" style="color: #7c3aed;"></i> Video Demonstrations
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0 0 16px 0; flex-grow: 1;">
                                Watch our chemistry in action: high-speed rotary printing mill trials, cold denim discharge reactions, Magic Colours laboratory testing, and plant tours.
                            </p>
                            <a href="videos.php" class="finder-view-link" style="display: inline-flex;">Watch Video Demos <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Featured Headline Story -->
                    <h3 style="color: #080d63; font-size: 20px; margin-top: 35px;">Featured Editorial Spotlight</h3>
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); margin-top: 15px;">
                        <span style="font-size: 12px; font-weight: 700; color: #0066ff; text-transform: uppercase; letter-spacing: 0.5px;">Breakthrough Innovation</span>
                        <h4 style="margin: 8px 0 10px 0; color: #080d63; font-size: 18px;">
                            Zero-Steam Denim Discharge: How Cold Chemistry is Saving Millions of Liters of Water
                        </h4>
                        <p style="margin: 0 0 14px 0; font-size: 14px; color: #475569; line-height: 1.65;">
                            Traditional denim bleaching relied heavily on toxic potassium permanganate sprays or unstable discharge pastes with 4-hour pot lives that required pressurized steam ovens. Electron’s proprietary 30-day pot life paste eliminates steaming entirely, offering massive cost reductions and zero hazardous airborne manganese emissions for wash operators.
                        </p>
                        <a href="denim-garment-treatments.php" style="color: #080d63; font-weight: 600; font-size: 13.5px; text-decoration: none;">Read Technical Feature &rarr;</a>
                    </div>

                    <!-- Callout -->
                    <div class="innovation-callout-box" style="margin-top: 40px;">
                        <h3><i class="fa fa-envelope"></i> Media Desk &amp; Press Inquiries</h3>
                        <p>For journalist inquiries, interview requests with technical directors, or permission to republish our research whitepapers, contact our PR communications desk.</p>
                        <a href="contact.php?subject=Media+Inquiry+-+Electron+Group" class="btn-callout">
                            <i class="fa fa-envelope"></i> Contact Media Communications Desk
                        </a>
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
