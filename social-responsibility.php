<?php
$page_title = 'Social Responsibility & Community Stewardship - Electron Group';
$current_page = 'sustainability';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Social Responsibility</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="sustainability.php">Sustainability</a>
            <span>/</span>
            <a href="social-responsibility.php" class="active">Social Responsibility</a>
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
                    <a href="sustainability.php" class="subpage-nav-btn"><i class="fa fa-arrow-left"></i> Overview</a>
                    <a href="policy-guidelines.php" class="subpage-nav-btn"><i class="fa fa-clipboard-check"></i> Policy Guidelines</a>
                    <a href="goals.php" class="subpage-nav-btn"><i class="fa fa-bullseye"></i> Goals</a>
                    <a href="social-responsibility.php" class="subpage-nav-btn active"><i class="fa fa-hands-helping"></i> Social Responsibility</a>
                    <a href="compliance.php" class="subpage-nav-btn"><i class="fa fa-certificate"></i> Compliance</a>
                    <a href="sustainability-report.php" class="subpage-nav-btn"><i class="fa fa-file-alt"></i> Sustainability Report</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/corporate-social-responsibility_.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/corporate-social-responsibility_.jpg';" alt="Social Responsibility - Electron Group">
                </div>

                <div class="article-body">
                    <h2>A People-First Philosophy: Uplifting Communities &amp; Protecting Workers</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        At Electron Group, true sustainability starts with people. We believe that ethical chemical manufacturing must foster human dignity, equitable community development, and exemplary workplace safety. Our social responsibility programs are spearheaded by the <strong>Electron Charitable Trust</strong>, active since 1977, and enforced through our corporate <strong>Code of Conduct</strong>.
                    </p>

                    <!-- Key Pillars of Social Impact -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin: 30px 0;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #080d63; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 17px; margin: 0 0 10px 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-graduation-cap" style="color: #080d63;"></i> Education &amp; Scholarships
                            </h4>
                            <p style="font-size: 14px; color: #555; line-height: 1.6; margin: 0;">
                                Direct educational grants, textbook sponsorships, and tuition assistance for children of factory personnel and underprivileged students across Ahmedabad and Mumbai.
                            </p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #0066ff; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 17px; margin: 0 0 10px 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-heartbeat" style="color: #0066ff;"></i> Healthcare &amp; Medical Outreach
                            </h4>
                            <p style="font-size: 14px; color: #555; line-height: 1.6; margin: 0;">
                                Free health checkup camps, vision testing, equipment donations to municipal community hospitals, and subsidized critical medical care for surrounding rural communities.
                            </p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #059669; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 17px; margin: 0 0 10px 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-shield-alt" style="color: #059669;"></i> Ethical Code of Conduct
                            </h4>
                            <p style="font-size: 14px; color: #555; line-height: 1.6; margin: 0;">
                                Binding governance rules for all staff and commercial suppliers: zero tolerance for child labor or forced labor, fair living wages, and comprehensive occupational health standards.
                            </p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 4px solid #d97706; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 17px; margin: 0 0 10px 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-hard-hat" style="color: #d97706;"></i> Occupational Safety
                            </h4>
                            <p style="font-size: 14px; color: #555; line-height: 1.6; margin: 0;">
                                Over 1.2 million safe working hours achieved with zero reportable lost-time injuries, supported by continuous personal protective equipment (PPE) training and emergency response drills.
                            </p>
                        </div>
                    </div>

                    <!-- Trust History -->
                    <h3>The Electron Charitable Trust (Founded 1977)</h3>
                    <p>
                        Established nearly half a century ago by founder Mr. Anil S. Patel, the Electron Charitable Trust reflects the group's deeply rooted philanthropic ethos. By dedicating a fixed percentage of annual corporate earnings toward public welfare, the trust has supported hundreds of families, funded village clean drinking water facilities, and provided relief during regional emergencies.
                    </p>

                    <!-- Links -->
                    <div class="innovation-callout-box">
                        <h3><i class="fa fa-hand-holding-heart"></i> Explore Our Philanthropic Initiatives</h3>
                        <p>Learn more about our historical grants, trust leadership, and corporate governance framework in our dedicated CSR section.</p>
                        <a href="corporate-social-responsibility.php" class="btn-callout">
                            <i class="fa fa-book"></i> Read Full CSR Policy &amp; Trust Details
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
