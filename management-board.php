<?php
$page_title = 'Management Board & Corporate Governance - Electron Group';
$current_page = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Management Board</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="about.php">About</a>
            <span>/</span>
            <a href="management-board.php" class="active">Management Board</a>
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
                    <a href="management-board.php" class="subpage-nav-btn active"><i class="fa fa-user-tie"></i> Management Board</a>
                    <a href="mission-vision.php" class="subpage-nav-btn"><i class="fa fa-bullseye"></i> Mission &amp; Vision</a>
                    <a href="our-history.php" class="subpage-nav-btn"><i class="fa fa-history"></i> Our History</a>
                    <a href="our-team.php" class="subpage-nav-btn"><i class="fa fa-users"></i> Our Team</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Management-Board.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Management-Board.jpg';" alt="Management Board - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Visionary Leadership Driving Decades of Chemical Excellence</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Guided by visionary founder <strong>Mr. Anil S. Patel</strong> since 1976, the Management Board of Electron Group combines deep technical acumen, ethical governance, and a relentless focus on sustainable value creation.
                    </p>

                    <p>
                        Our leadership team oversees multi-disciplinary operations spanning synthesis laboratories, automated manufacturing infrastructure, global export compliance, and community action programs.
                    </p>

                    <!-- Leadership Pillars -->
                    <h3 style="margin-top: 30px; color: #080d63;">Governance Principles &amp; Strategic Vision</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin: 20px 0 32px 0;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #080d63; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">Scientific Foresight</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Reinvesting a substantial share of profits annually into clean R&amp;D, advanced testing equipment, and automated process control.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #0066ff; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">Ethical Compliance</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Enforcing our corporate "Playbook" Code of Conduct, ensuring fair employment, transparent trade practices, and zero environmental compromises.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #059669; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">Global Competitiveness</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Leveraging SGIA U.S.A. membership to benchmark Indian manufacturing standards against international leaders in Europe and the Americas.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #e11d48; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">Community Legacy</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Preserving the enduring legacy of the Electron Charitable Trust (established 1977), ensuring sustainable welfare for communities surrounding our plants.</p>
                        </div>
                    </div>

                    <div style="background: #f1f5f9; border-left: 4px solid #080d63; padding: 20px 24px; border-radius: 0 6px 6px 0;">
                        <h4 style="margin: 0 0 8px 0; color: #080d63; font-size: 17px;">Inquiries for Executive Leadership &amp; Joint Ventures</h4>
                        <p style="margin: 0 0 12px 0; font-size: 14px; color: #475569;">To reach our executive board for corporate inquiries, distribution agreements, or institutional partnerships:</p>
                        <a href="contact.php?inquiry=Board+Inquiry" class="btn btn-primary" style="padding: 9px 18px; font-size: 13.5px; display: inline-block;">Contact Executive Office &rarr;</a>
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
