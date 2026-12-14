<?php
$page_title = 'Environmental Impact & Sustainability - Eco-Friendly Chemistry';
$current_page = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Environmental Impact</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="about.php">About</a>
            <span>/</span>
            <a href="expertise.php">Our Expertise</a>
            <span>/</span>
            <a href="environmental-impact.php" class="active">Environmental Impact</a>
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
                    <a href="customer-service.php" class="subpage-nav-btn"><i class="fa fa-headset"></i> Customer Service</a>
                    <a href="environmental-impact.php" class="subpage-nav-btn active"><i class="fa fa-leaf"></i> Environmental Impact</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/corporate-social-responsibility_.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/corporate-social-responsibility_.jpg';" alt="Environmental Impact - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Our Chemistry Works For You – And The Planet</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        At Electron Group, environmental stewardship is not an optional marketing initiative; it is an imperative operational commitment. As chemical manufacturers, we recognize our profound responsibility to cut energy consumption, preserve water resources, and eliminate toxic effluent discharge across global supply chains.
                    </p>

                    <p>
                        Through targeted molecular design and bio-compatible polymer technology, our chemical ranges empower textile mills, dye houses, and coating facilities to drastically shrink their environmental footprint.
                    </p>

                    <!-- Ecological Innovations -->
                    <h3 style="margin-top: 30px; color: #080d63;">Transformational Ecological Innovations</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin: 20px 0 32px 0;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #10b981; padding: 20px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16px; margin: 0 0 8px 0;">Steam-Free Pigment Fixation</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Our reactive-feel pigment binders eliminate high-energy steam chambers, saving millions of BTU thermal units and cutting carbon emissions dramatically.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #059669; padding: 20px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16px; margin: 0 0 8px 0;">Zero VOC &amp; NPE Free</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Laser TP (I) series pigment dispersions contain zero Volatile Organic Compounds and zero NPEs, safeguarding air quality and preventing aquatic bioaccumulation.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #0066ff; padding: 20px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16px; margin: 0 0 8px 0;">Effluent &amp; Water Savings</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">By replacing reactive dye wash-off cycles with zero-wash pigment systems, our processes reduce industrial freshwater usage by up to 80% per meter of fabric.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #080d63; padding: 20px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16px; margin: 0 0 8px 0;">Biodegradable Auxiliaries</h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Engineered with high biological oxygen demand (BOD) compatibility, our leveling and softening agents degrade safely in standard municipal and industrial ETP facilities.</p>
                        </div>
                    </div>

                    <!-- Direct CSR Link -->
                    <div style="background: #f1f5f9; border-left: 4px solid #10b981; padding: 22px 24px; border-radius: 0 6px 6px 0; margin-top: 25px;">
                        <h4 style="margin: 0 0 8px 0; color: #080d63; font-size: 17px;">Explore Our Sustainability &amp; CSR Policies</h4>
                        <p style="margin: 0 0 14px 0; font-size: 14px; color: #475569; line-height: 1.65;">Learn more about our community accountability, employee environmental training, and ethical playbook.</p>
                        <a href="corporate-social-responsibility.php" class="btn btn-primary" style="padding: 9px 18px; font-size: 13.5px; display: inline-block;">View Corporate Social Responsibility &rarr;</a>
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
