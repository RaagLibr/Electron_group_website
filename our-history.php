<?php
$page_title = 'Our History - Over 48 Years of Innovation Heritage';
$current_page = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Our History</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="about.php">About</a>
            <span>/</span>
            <a href="our-history.php" class="active">Our History</a>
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
                    <a href="our-history.php" class="subpage-nav-btn active"><i class="fa fa-history"></i> Our History</a>
                    <a href="charitable-trust.php" class="subpage-nav-btn"><i class="fa fa-heart"></i> Charitable Trust</a>
                    <a href="innovation.php" class="subpage-nav-btn"><i class="fa fa-lightbulb"></i> Innovation</a>
                    <a href="our-team.php" class="subpage-nav-btn"><i class="fa fa-users"></i> Our Team</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Our-History.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Our-History.jpg';" alt="Our History - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Nearly Half A Century of Excellence (1976 – Present)</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Founded in 1976 under the inspirational leadership of <strong>Mr. Anil S. Patel</strong>, Electron Group started with a bold mission: to build world-class specialty chemical synthesis and binder formulations right here in India.
                    </p>

                    <p>
                        From modest beginnings, our commitment to intense R&amp;D, continuous product introduction, and ethical customer relationships enabled us to carve a commanding niche in Indian and international markets.
                    </p>

                    <!-- Timeline -->
                    <h3 style="margin-top: 30px; color: #080d63;">Historical Milestones</h3>
                    <div style="position: relative; border-left: 3px solid #080d63; margin: 25px 0 35px 20px; padding-left: 24px;">
                        <!-- 1976 -->
                        <div style="position: relative; margin-bottom: 28px;">
                            <div style="position: absolute; left: -31px; top: 3px; width: 14px; height: 14px; border-radius: 50%; background: #080d63; border: 3px solid #ffffff;"></div>
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 18px;">1976 – The Inception</h4>
                            <p style="margin: 0; font-size: 14px; color: #475569; line-height: 1.6;">Electron Colour Chem was established in Mumbai, pioneering domestic formulation of specialty textile pigment printing binders.</p>
                        </div>

                        <!-- 1977 -->
                        <div style="position: relative; margin-bottom: 28px;">
                            <div style="position: absolute; left: -31px; top: 3px; width: 14px; height: 14px; border-radius: 50%; background: #e11d48; border: 3px solid #ffffff;"></div>
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 18px;">1977 – Foundation of Electron Charitable Trust</h4>
                            <p style="margin: 0; font-size: 14px; color: #475569; line-height: 1.6;">Mr. Anil S. Patel founded the trust, creating a permanent institutional vehicle for student scholarships, medical aid, and community development.</p>
                        </div>

                        <!-- 1980s-1990s -->
                        <div style="position: relative; margin-bottom: 28px;">
                            <div style="position: absolute; left: -31px; top: 3px; width: 14px; height: 14px; border-radius: 50%; background: #0066ff; border: 3px solid #ffffff;"></div>
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 18px;">1980s–1990s – Era of Novel Special Effects</h4>
                            <p style="margin: 0; font-size: 14px; color: #475569; line-height: 1.6;">Electron spearheaded novel effects in India: Stretchable 3D Foam, Bubble Printing, Dew Drops, Glow in the Dark, Thermocolour, and Solar Colour inks.</p>
                        </div>

                        <!-- 2000s -->
                        <div style="position: relative; margin-bottom: 28px;">
                            <div style="position: absolute; left: -31px; top: 3px; width: 14px; height: 14px; border-radius: 50%; background: #059669; border: 3px solid #ffffff;"></div>
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 18px;">2000s – Gujarat Manufacturing Expansion &amp; SGIA Membership</h4>
                            <p style="margin: 0; font-size: 14px; color: #475569; line-height: 1.6;">Commissioned high-volume polymer synthesis and dispersion plants in Ahmedabad, expanding capacity to over 6,000 M.T. annually. Inducted into SGIA, U.S.A.</p>
                        </div>

                        <!-- 2010s to Present -->
                        <div style="position: relative;">
                            <div style="position: absolute; left: -31px; top: 3px; width: 14px; height: 14px; border-radius: 50%; background: #f59e0b; border: 3px solid #ffffff;"></div>
                            <h4 style="margin: 0 0 6px 0; color: #080d63; font-size: 18px;">2010s–Present – Green Chemistry, Global Exports &amp; DTG</h4>
                            <p style="margin: 0; font-size: 14px; color: #475569; line-height: 1.6;">Pioneered zero-steam denim discharge, reactive-feel pigment systems, water-based digital printing primers (Laser® 4000 PT), and exported to over 20 nations.</p>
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
