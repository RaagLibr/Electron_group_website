<?php
$page_title = 'Customer Service & Global Supply - Electron Group';
$current_page = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Customer Service</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="about.php">About</a>
            <span>/</span>
            <a href="expertise.php">Our Expertise</a>
            <span>/</span>
            <a href="customer-service.php" class="active">Customer Service</a>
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
                    <a href="technical-service.php" class="subpage-nav-btn"><i class="fa fa-cogs"></i> Technical Service</a>
                    <a href="effects-advise.php" class="subpage-nav-btn"><i class="fa fa-magic"></i> Effects Advise</a>
                    <a href="customer-service.php" class="subpage-nav-btn active"><i class="fa fa-headset"></i> Customer Service</a>
                    <a href="environmental-impact.php" class="subpage-nav-btn"><i class="fa fa-leaf"></i> Environmental Impact</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/contact.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2023/12/contact.jpg';" alt="Customer Service - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Responsive Global Communication &amp; Supply Reliability</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Customer satisfaction is the backbone of our longevity. Since 1976, we have cultivated enduring partnerships with textile processors, chemical distributors, and garment exporters through prompt communication, swift sample dispatch, and uncompromised fulfillment reliability.
                    </p>

                    <p>
                        With modern manufacturing units in Ahmedabad producing over <strong>6,000 M.T. annually</strong>, we guarantee seamless supply continuity for high-volume industrial clients without batch delays.
                    </p>

                    <!-- Service Metrics -->
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin: 30px 0;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #080d63; padding: 22px; text-align: center; border-radius: 6px;">
                            <h3 style="color: #080d63; font-size: 30px; margin: 0 0 6px 0; font-weight: 700;">6,000+</h3>
                            <p style="font-size: 13.5px; color: #64748b; margin: 0; font-weight: 500;">Metric Tons Annual Output</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #0066ff; padding: 22px; text-align: center; border-radius: 6px;">
                            <h3 style="color: #0066ff; font-size: 30px; margin: 0 0 6px 0; font-weight: 700;">&lt; 24 Hrs</h3>
                            <p style="font-size: 13.5px; color: #64748b; margin: 0; font-weight: 500;">Technical Response Window</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #059669; padding: 22px; text-align: center; border-radius: 6px;">
                            <h3 style="color: #059669; font-size: 30px; margin: 0 0 6px 0; font-weight: 700;">20+</h3>
                            <p style="font-size: 13.5px; color: #64748b; margin: 0; font-weight: 500;">Countries Export Reach</p>
                        </div>
                    </div>

                    <h3 style="color: #080d63; margin-top: 25px;">What Sets Our Service Apart</h3>
                    <ul style="margin: 16px 0 24px 20px; line-height: 1.8; color: #334155;">
                        <li><strong>Fast Track Sample Dispatch:</strong> Complimentary formulation samples dispatched within 48 hours for laboratory evaluation.</li>
                        <li><strong>Dedicated Key Account Management:</strong> Direct point-of-contact for order tracking, customized export packaging, and scheduling.</li>
                        <li><strong>Batch Traceability:</strong> Complete retention sample archiving and Quality Control certificates accompanying every container shipment.</li>
                        <li><strong>Export Logistics Coordination:</strong> Complete documentation assistance including Bill of Lading, Certificate of Analysis (CoA), and GOTS transaction certificates.</li>
                    </ul>

                    <div style="background: #f1f5f9; border-left: 4px solid #080d63; padding: 20px 24px; border-radius: 0 6px 6px 0;">
                        <h4 style="margin: 0 0 8px 0; color: #080d63; font-size: 17px;">Need Assistance With an Active Order?</h4>
                        <p style="margin: 0 0 12px 0; font-size: 14px; color: #475569;">Our customer care team is available Monday through Saturday from 9:30 AM to 6:30 PM IST.</p>
                        <a href="tel:+919920077766" class="btn btn-primary" style="padding: 9px 18px; font-size: 13.5px; display: inline-block;"><i class="fa fa-phone"></i> Call +91 99200 77766</a>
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
