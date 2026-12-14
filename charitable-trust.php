<?php
$page_title = 'The Electron Charitable Trust - Founded 1977';
$current_page = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Electron Charitable Trust</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="about.php">About</a>
            <span>/</span>
            <a href="charitable-trust.php" class="active">Charitable Trust</a>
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
                    <a href="corporate-social-responsibility.php" class="subpage-nav-btn"><i class="fa fa-hands-helping"></i> CSR</a>
                    <a href="charitable-trust.php" class="subpage-nav-btn active"><i class="fa fa-heart"></i> Charitable Trust</a>
                    <a href="our-history.php" class="subpage-nav-btn"><i class="fa fa-history"></i> Our History</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/corporate-social-responsibility_.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/corporate-social-responsibility_.jpg';" alt="Electron Charitable Trust">
                </div>

                <div class="article-body">
                    <h2>Nearly 50 Years of Community Empowerment &amp; Social Welfare</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Established in <strong>1977</strong> under the vision of founder <strong>Mr. Anil S. Patel</strong>, the Electron Charitable Trust is the social heart of the Electron Group. For almost half a century, the trust has worked tirelessly to uplift underprivileged families and support educational and healthcare needs.
                    </p>

                    <p>
                        At Electron, we believe that true industrial leadership must be measured by how positively we affect human lives. A dedicated portion of corporate revenues is channeled annually through the trust to drive tangible community projects in Maharashtra and Gujarat.
                    </p>

                    <!-- Trust Initiatives -->
                    <h3 style="margin-top: 30px; color: #080d63;">Primary Initiatives of the Trust</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin: 20px 0 32px 0;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #080d63; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">
                                <i class="fa fa-graduation-cap" style="color: #080d63; margin-right: 6px;"></i> Educational Scholarships
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Merit-based scholarships providing tuition, textbooks, and laboratory fees for deserving students pursuing higher secondary and engineering studies.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #e11d48; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">
                                <i class="fa fa-heartbeat" style="color: #e11d48; margin-right: 6px;"></i> Healthcare &amp; Medical Aid
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Regular free diagnostic medical camps, cataract surgical aid, preventive health screenings, and emergency medical subsidies for factory workers and neighboring villages.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #059669; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">
                                <i class="fa fa-tools" style="color: #059669; margin-right: 6px;"></i> Vocational Training
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Technical skill development programs for local youth and women, fostering sustainable employment opportunities in modern textile finishing and warehousing.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #f59e0b; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">
                                <i class="fa fa-hands" style="color: #f59e0b; margin-right: 6px;"></i> Disaster Relief
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Rapid emergency supplies, food distribution, and rebuilding aid during natural catastrophes, floods, and public health crises.</p>
                        </div>
                    </div>

                    <div style="background: #080d63; color: #ffffff; padding: 24px 28px; border-radius: 6px;">
                        <h4 style="margin: 0 0 8px 0; color: #ffffff; font-size: 18px;">Partner With Our Community Initiatives</h4>
                        <p style="margin: 0 0 14px 0; color: #e2e8f0; font-size: 14px; line-height: 1.65;">
                            Learn more about our philanthropic milestones or partner with the Electron Charitable Trust on vocational and educational programs.
                        </p>
                        <a href="contact.php?inquiry=Charitable+Trust" class="btn btn-primary" style="background: #0066ff; color: #ffffff; padding: 9px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">Get In Touch With The Trust &rarr;</a>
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
