<?php
$page_title = 'Our Team - Chemists, Technologists & Field Specialists';
$current_page = 'about';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Our Team</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="about.php">About</a>
            <span>/</span>
            <a href="our-team.php" class="active">Our Team</a>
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
                    <a href="management-board.php" class="subpage-nav-btn"><i class="fa fa-user-tie"></i> Management Board</a>
                    <a href="our-team.php" class="subpage-nav-btn active"><i class="fa fa-users"></i> Our Team</a>
                    <a href="expertise.php" class="subpage-nav-btn"><i class="fa fa-flask"></i> Our Expertise</a>
                    <a href="career.php" class="subpage-nav-btn"><i class="fa fa-briefcase"></i> Careers</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/our-team-1.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/our-team-1.jpg';" alt="Our Team - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Passionate Minds United in Formulation Excellence</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        The heart of Electron Group is our multidisciplinary team of scientists, polymer chemists, textile colorists, quality control analysts, and field application engineers.
                    </p>

                    <p>
                        With decades of collective experience in chemical synthesis and bulk industrial dyeing and printing, our team collaborates seamlessly between our Mumbai headquarters and Ahmedabad production hubs to ensure exceptional product consistency.
                    </p>

                    <!-- Departments Grid -->
                    <h3 style="margin-top: 30px; color: #080d63;">Our Functional Departments</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin: 20px 0 32px 0;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #080d63; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">
                                <i class="fa fa-flask" style="color: #080d63; margin-right: 6px;"></i> Research &amp; Synthesis
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Specialized in aqueous emulsion polymerization, surfactant dynamics, nano-dispersions, and green bio-compatible auxiliaries.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #0066ff; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">
                                <i class="fa fa-palette" style="color: #0066ff; margin-right: 6px;"></i> Application &amp; Color Lab
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Colorists and textile engineers evaluating crocking, washing fastness, curing kinetics, and shade consistency across fabrics.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #059669; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">
                                <i class="fa fa-clipboard-check" style="color: #059669; margin-right: 6px;"></i> Quality Assurance &amp; Compliance
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">Multi-stage inspection auditors overseeing raw material assay, batch viscosity, pH stability, solids content, and TDS/SDS documentation.</p>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #f59e0b; padding: 22px; border-radius: 6px;">
                            <h4 style="color: #080d63; font-size: 16.5px; margin: 0 0 8px 0;">
                                <i class="fa fa-truck-loading" style="color: #f59e0b; margin-right: 6px;"></i> Technical Field Engineers
                            </h4>
                            <p style="font-size: 13.5px; color: #555; line-height: 1.6; margin: 0;">On-site specialists providing immediate recipe optimization, line troubleshooting, and trial runs directly at client factories.</p>
                        </div>
                    </div>

                    <div style="background: #080d63; color: #ffffff; padding: 24px 28px; border-radius: 6px;">
                        <h4 style="margin: 0 0 8px 0; color: #ffffff; font-size: 18px;">Join Our Innovation Team</h4>
                        <p style="margin: 0 0 14px 0; color: #e2e8f0; font-size: 14px; line-height: 1.65;">
                            We are always seeking talented polymer chemists, sales engineers, and laboratory technicians eager to shape sustainable industrial chemistry.
                        </p>
                        <a href="career.php" class="btn btn-primary" style="background: #0066ff; color: #ffffff; padding: 9px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">View Career Opportunities &rarr;</a>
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
