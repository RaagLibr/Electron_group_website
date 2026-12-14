<?php
$page_title = 'Technical Service & Field Support - Application Engineering';
$current_page = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Technical Service</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="about.php">About</a>
            <span>/</span>
            <a href="expertise.php">Our Expertise</a>
            <span>/</span>
            <a href="technical-service.php" class="active">Technical Service</a>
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
                    <a href="expertise.php" class="subpage-nav-btn"><i class="fa fa-arrow-left"></i> Our Expertise</a>
                    <a href="product-safety.php" class="subpage-nav-btn"><i class="fa fa-shield-alt"></i> Product Safety</a>
                    <a href="technical-service.php" class="subpage-nav-btn active"><i class="fa fa-cogs"></i> Technical Service</a>
                    <a href="effects-advise.php" class="subpage-nav-btn"><i class="fa fa-magic"></i> Effects Advise</a>
                    <a href="customer-service.php" class="subpage-nav-btn"><i class="fa fa-headset"></i> Customer Service</a>
                    <a href="environmental-impact.php" class="subpage-nav-btn"><i class="fa fa-leaf"></i> Environmental Impact</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/about-us.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/about-us.jpg';" alt="Technical Service - Electron Group">
                </div>

                <div class="article-body">
                    <h2>On-Site Trials, Formulation Tuning &amp; Hands-On Support</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Our service does not end with delivery. Electron Group stands alongside our clients at the factory floor, offering end-to-end technical assistance to guarantee peak formulation efficiency, zero downtime, and exceptional print results.
                    </p>

                    <p>
                        With a dedicated team of textile technologists, colorists, and chemical application engineers, we troubleshoot complex process challenges across rotary printing, flatbed screens, digital print primers, and denim discharge processing.
                    </p>

                    <!-- Technical Capabilities Grid -->
                    <h3 style="margin-top: 30px; color: #080d63;">Our Technical Service Scope</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin: 20px 0 32px 0;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #080d63; padding: 20px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16px; margin: 0 0 8px 0;">Factory Trial Runs</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Our technical representatives conduct pilot trials directly on your production machinery to calibrate screen mesh, squeegee pressure, and curing time.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #0066ff; padding: 20px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16px; margin: 0 0 8px 0;">Color &amp; Recipe Matching</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">State-of-the-art spectrophotometric shade matching laboratory providing rapid turnaround on custom shade recipes using our Laser TP (I) pigment dispersions.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #059669; padding: 20px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16px; margin: 0 0 8px 0;">Process Optimization</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Formulation fine-tuning to eliminate steam fixation, lower curing temperatures, and achieve a soft, reactive-like hand feel on natural and synthetic fibers.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #f59e0b; padding: 20px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16px; margin: 0 0 8px 0;">Troubleshooting &amp; QA</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Resolving fastness issues, crocking challenges, fabric yellowing, and screen choking through rheology adjustments and specialty fixers.</p>
                        </div>
                    </div>

                    <div style="background: #080d63; color: #ffffff; padding: 24px; border-radius: 6px; margin-top: 25px;">
                        <h4 style="margin: 0 0 8px 0; color: #ffffff; font-size: 18px;">Need On-Site Technical Support?</h4>
                        <p style="margin: 0 0 14px 0; color: #e2e8f0; font-size: 14px;">Contact our technical division to schedule an on-site demonstration or receive tailored formulation guidance.</p>
                        <a href="contact.php?inquiry=Technical+Service+Request" class="btn btn-primary" style="background: #0066ff; color: #ffffff; padding: 9px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">Request Technical Trial &rarr;</a>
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
