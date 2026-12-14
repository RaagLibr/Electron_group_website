<?php
$page_title = 'Sustainability Goals & Environmental Targets - Electron Group';
$current_page = 'sustainability';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Sustainability Goals</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="sustainability.php">Sustainability</a>
            <span>/</span>
            <a href="goals.php" class="active">Goals</a>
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
                    <a href="goals.php" class="subpage-nav-btn active"><i class="fa fa-bullseye"></i> Goals</a>
                    <a href="social-responsibility.php" class="subpage-nav-btn"><i class="fa fa-hands-helping"></i> Social Responsibility</a>
                    <a href="compliance.php" class="subpage-nav-btn"><i class="fa fa-certificate"></i> Compliance</a>
                    <a href="sustainability-report.php" class="subpage-nav-btn"><i class="fa fa-file-alt"></i> Sustainability Report</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Sustainability-Report.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/02/Sustainability-Report.jpg';" alt="Sustainability Goals - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Measurable Goals: Driving Circularity &amp; Clean Chemistry</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Our environmental strategy is built on quantifiable, science-aligned targets. By rethinking chemical synthesis pathways and innovating breakthrough application techniques, Electron Group helps commercial mills, garment laundries, paper converters, and paint manufacturers lower resource consumption while delivering superior finished product quality.
                    </p>

                    <!-- Strategic Environmental Goals -->
                    <div class="features-icon-grid">
                        <div class="feature-icon-card">
                            <i class="fa fa-tint-slash" style="color: #0066ff;"></i>
                            <h4>Steam-Free Textile Printing</h4>
                            <p>Eliminates high-temperature steam fixation chambers in pigment printing, saving over 80% thermal energy and cutting freshwater wash consumption by millions of liters annually.</p>
                        </div>

                        <div class="feature-icon-card">
                            <i class="fa fa-leaf" style="color: #059669;"></i>
                            <h4>100% Zero-VOC &amp; APEO-Free</h4>
                            <p>Complete elimination of Alkylphenol Ethoxylates (APEO/NPEO) and volatile organic solvents across all liquid printing binders and pigment dispersions.</p>
                        </div>

                        <div class="feature-icon-card">
                            <i class="fa fa-vest" style="color: #7c3aed;"></i>
                            <h4>30-Day Pot Life Denim Discharge</h4>
                            <p>World-first denim discharge technology with 30+ day paste stability without steaming, eliminating hazardous potassium permanganate (PP spray) in garment laundering.</p>
                        </div>

                        <div class="feature-icon-card">
                            <i class="fa fa-recycle" style="color: #ea580c;"></i>
                            <h4>PFAS-Free Recyclable Barriers</h4>
                            <p>Replacing toxic per- and polyfluoroalkyl substances (PFAS/PFOS) in food packaging with 100% repulpable, bio-compatible waterborne polymer barriers.</p>
                        </div>
                    </div>

                    <!-- Roadmap Targets Table -->
                    <h3 style="color: #080d63; font-size: 20px; margin-top: 35px;">2026–2030 Ecological Target Roadmap</h3>
                    <div class="tech-spec-table-wrap">
                        <table class="tech-spec-table">
                            <thead>
                                <tr>
                                    <th>Focus Area</th>
                                    <th>Baseline (2020)</th>
                                    <th>Current Status (2025)</th>
                                    <th>2030 Target</th>
                                    <th>Strategic Action Plan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Wastewater Recycling</strong></td>
                                    <td>55% Recycled</td>
                                    <td>82% Recycled</td>
                                    <td><strong>100% Zero Liquid Discharge</strong></td>
                                    <td>Expanding multi-effect evaporation and closed-loop reactor cleaning lines.</td>
                                </tr>
                                <tr>
                                    <td><strong>Solar Energy Adoption</strong></td>
                                    <td>0 kW</td>
                                    <td>450 kW Rooftop</td>
                                    <td><strong>1.2 MW Capacity (75% Clean Energy)</strong></td>
                                    <td>Phase II solar rooftop installations across Gujarat manufacturing plants.</td>
                                </tr>
                                <tr>
                                    <td><strong>Bio-Based Feedstocks</strong></td>
                                    <td>12% Biomass</td>
                                    <td>34% Bio-Based</td>
                                    <td><strong>65% Renewable Carbon</strong></td>
                                    <td>Synthesizing acrylate polymers from non-food agricultural biomass.</td>
                                </tr>
                                <tr>
                                    <td><strong>Packaging Circularity</strong></td>
                                    <td>40% Reusable Drums</td>
                                    <td>78% IBC Recirculation</td>
                                    <td><strong>95% Closed-Loop Return</strong></td>
                                    <td>Customer empty-drum buyback and refurbishing program across India.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Callout -->
                    <div class="innovation-callout-box">
                        <h3><i class="fa fa-chart-line"></i> Track Our Progress</h3>
                        <p>View our annual audited energy and emissions data, carbon footprint assessments, and third-party validation in our comprehensive corporate report.</p>
                        <a href="sustainability-report.php" class="btn-callout">
                            <i class="fa fa-book-open"></i> Read Full Sustainability Report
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
