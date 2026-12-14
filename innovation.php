<?php
$page_title = 'Innovation & R&D Milestones - Electron Group';
$current_page = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Innovation &amp; R&amp;D</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="about.php">About</a>
            <span>/</span>
            <a href="innovation.php" class="active">Innovation</a>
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
                    <a href="expertise.php" class="subpage-nav-btn"><i class="fa fa-flask"></i> Our Expertise</a>
                    <a href="innovation.php" class="subpage-nav-btn active"><i class="fa fa-lightbulb"></i> Innovation</a>
                    <a href="product-finder.php" class="subpage-nav-btn"><i class="fa fa-search"></i> Product Finder</a>
                    <a href="our-history.php" class="subpage-nav-btn"><i class="fa fa-history"></i> Our History</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Innovation.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2023/12/Innovation.jpg';" alt="Innovation - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Pioneering New Effects, Practical Chemistry &amp; Sustainable Technologies</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        At Electron Group, innovation is not just a department—it is our defining ethos. Since our inception in 1976 under the leadership of Mr. Anil S. Patel, we have consistently developed first-in-class products that have shaped modern textile printing and specialty polymer chemistry.
                    </p>

                    <p>
                        Equipped with high-precision analytical equipment, pilot synthesis reactors, and computerized color analysis systems in our Mumbai HQ, our doctoral chemists and technologists continually introduce game-changing formulations.
                    </p>

                    <!-- Key Innovations Timeline -->
                    <h3 style="margin-top: 30px; color: #080d63;">Landmark Formulation Milestones</h3>
                    <div style="display: flex; flex-direction: column; gap: 18px; margin: 20px 0 30px 0;">
                        <div style="background: #f8fafc; border-left: 4px solid #080d63; padding: 18px 20px; border-radius: 0 4px 4px 0;">
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 16px;">World-First Steam-Free Denim Discharge (30+ Day Pot Life)</h4>
                            <p style="margin: 0; font-size: 13.5px; color: #555; line-height: 1.6;">A revolutionary breakthrough eliminating fabric steaming while offering unprecedented printing paste stability lasting over a month, drastically cutting utility bills and processing time.</p>
                        </div>

                        <div style="background: #f8fafc; border-left: 4px solid #0066ff; padding: 18px 20px; border-radius: 0 4px 4px 0;">
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 16px;">Reactive-Feel Pigment Printing Technology</h4>
                            <p style="margin: 0; font-size: 13.5px; color: #555; line-height: 1.6;">Proprietary polymer binders that deliver the ultra-soft handle and brilliant vibrancy of reactive dyes while operating in a fast pigment printing cycle with zero steam fixation and minimal wash effluent.</p>
                        </div>

                        <div style="background: #f8fafc; border-left: 4px solid #059669; padding: 18px 20px; border-radius: 0 4px 4px 0;">
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 16px;">Laser TP (I) NPE-Free Aqueous Dispersions</h4>
                            <p style="margin: 0; font-size: 13.5px; color: #555; line-height: 1.6;">High-concentration aqueous dispersions of regular and fluorescent pigments engineered with zero VOC and zero NPEs, offering maximum resistance to flocculation in high-shear systems.</p>
                        </div>

                        <div style="background: #f8fafc; border-left: 4px solid #f59e0b; padding: 18px 20px; border-radius: 0 4px 4px 0;">
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 16px;">Novelty Dimensional &amp; Chromatic Inks</h4>
                            <p style="margin: 0; font-size: 13.5px; color: #555; line-height: 1.6;">Pioneering market introduction in India of Dew Drops, Stretchable 3D Foam, Glow in the Dark (Magic 1000), Thermocolour (Magic 2000), and Solar Colour (Magic 3000).</p>
                        </div>
                    </div>

                    <div style="background: #080d63; color: #ffffff; padding: 24px; border-radius: 6px;">
                        <h4 style="margin: 0 0 8px 0; color: #ffffff; font-size: 18px;">Collaborate on Custom Chemical R&amp;D</h4>
                        <p style="margin: 0 0 14px 0; color: #e2e8f0; font-size: 14px;">Looking to engineer a proprietary binder, optimize an industrial coating, or develop an eco-friendly specialty auxiliary?</p>
                        <a href="contact.php?inquiry=R%26D+Collaboration" class="btn btn-primary" style="background: #0066ff; color: #ffffff; padding: 9px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">Initiate R&amp;D Discussion &rarr;</a>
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
