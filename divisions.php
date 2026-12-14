<?php
$page_title = 'Products & Solutions - Specialty Chemical Formulations';
$current_page = 'divisions';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Products &amp; Solutions</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="divisions.php" class="active">Products &amp; Solutions</a>
        </div>
    </div>
</div>

<!-- Main Page Content Section -->
<section class="page-content-section">
    <div class="container">
        <div class="page-layout-grid">
            <!-- Article Body -->
            <article class="main-article">
                <!-- Subpage Quick Navigation -->
                <div class="subpage-quick-nav">
                    <a href="divisions.php" class="subpage-nav-btn active"><i class="fa fa-th-large"></i> All Solutions</a>
                    <a href="product-finder.php" class="subpage-nav-btn"><i class="fa fa-search"></i> Product Finder</a>
                    <a href="textile-chemicals.php" class="subpage-nav-btn"><i class="fa fa-shirt"></i> Textile Chemicals</a>
                    <a href="technical-textiles.php" class="subpage-nav-btn"><i class="fa fa-layer-group"></i> Technical Textiles</a>
                    <a href="digital-printing.php" class="subpage-nav-btn"><i class="fa fa-desktop"></i> Digital Printing (DTG)</a>
                    <a href="denim-garment-treatments.php" class="subpage-nav-btn"><i class="fa fa-vest"></i> Denim Treatments</a>
                    <a href="construction-chemicals.php" class="subpage-nav-btn"><i class="fa fa-building"></i> Construction</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Products-Solutions.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Products-Solutions.jpg';" alt="Products and Solutions - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Advanced Chemical Engineering Across Industries</h2>
                    <p>Electron Group develops and manufactures high-performance speciality chemical solutions tailored to meet stringent performance benchmarks, global sustainability regulations, and industrial productivity demands worldwide. Explore our specialized divisions below or utilize our interactive <strong>Product Finder</strong> to locate precise technical formulations.</p>

                    <!-- Interactive Finder Banner Callout -->
                    <div class="innovation-callout-box" style="margin: 20px 0 35px 0;">
                        <h3><i class="fa fa-search"></i> Interactive Product Finder</h3>
                        <p>Search over 150+ specialized chemical formulations, pigment binders, eco-friendly auxiliaries, and polymer dispersions filtered by substrate, application, and compliance certifications (GOTS, ZDHC Level 3, OEKO-TEX).</p>
                        <a href="product-finder.php" class="btn-callout">
                            <i class="fa fa-filter"></i> Launch Interactive Product Finder
                        </a>
                    </div>

                    <div class="divisions-catalog-grid">
                        <!-- Division 1: Product Finder -->
                        <div class="division-box" id="product-finder">
                            <h4><i class="fa fa-search"></i> Product Finder</h4>
                            <p>Quickly identify the ideal formulation, binder, auxiliary, or dispersion for your specific manufacturing process and substrate requirements.</p>
                            <a href="product-finder.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Launch Finder <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 2: Textile Chemicals -->
                        <div class="division-box" id="textile-printing">
                            <h4><i class="fa fa-shirt"></i> Textile Chemicals</h4>
                            <p>Speciality binders, eco-friendly auxiliaries, and functional finishes. Our formulations deliver vibrant prints, lush hand-feel, and water-saving processing across 5 specialized divisions:</p>
                            <div style="margin: 8px 0 12px 0; font-size: 12px; display: flex; flex-wrap: wrap; gap: 6px;">
                                <a href="technical-textiles.php" style="color: #0066ff; background: #e0f2fe; padding: 3px 8px; border-radius: 3px; text-decoration: none; font-weight: 500;">Technical Textiles</a>
                                <a href="home-textiles.php" style="color: #0066ff; background: #e0f2fe; padding: 3px 8px; border-radius: 3px; text-decoration: none; font-weight: 500;">Home Textiles</a>
                                <a href="textile-printing.php" style="color: #0066ff; background: #e0f2fe; padding: 3px 8px; border-radius: 3px; text-decoration: none; font-weight: 500;">Textile Printing</a>
                                <a href="textile-finishing.php" style="color: #0066ff; background: #e0f2fe; padding: 3px 8px; border-radius: 3px; text-decoration: none; font-weight: 500;">Textile Finishing</a>
                                <a href="textile-processing.php" style="color: #0066ff; background: #e0f2fe; padding: 3px 8px; border-radius: 3px; text-decoration: none; font-weight: 500;">Textile Processing</a>
                            </div>
                            <a href="textile-chemicals.php" class="finder-view-link" style="margin-top: 4px; display: inline-flex;">Explore Textile Chemicals Overview <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 3: Technical Textiles -->
                        <div class="division-box" id="technical-textiles">
                            <h4><i class="fa fa-layer-group"></i> Technical Textiles</h4>
                            <p>Specialist coatings for blackout curtains, conveyor belts, flame-retardant military fabrics, medical barriers, and digital print enhancement.</p>
                            <a href="technical-textiles.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Technical Textiles <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 4: Digital Printing DTG -->
                        <div class="division-box" id="digital-printing">
                            <h4><i class="fa fa-desktop"></i> Digital Printing (DTG)</h4>
                            <p>Cutting-edge pre-treatment primers (Laser® 4000 PT) and digital printing binders designed for vibrant ink pickup, high wash fastness, and sharp ink-jet detail.</p>
                            <a href="digital-printing.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Digital Printing <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 5: Artist Colours -->
                        <div class="division-box" id="artist-colours">
                            <h4><i class="fa fa-paint-brush"></i> Artist Colours &amp; Supplies</h4>
                            <p>Under our <strong>Magic Colours</strong> brand: non-toxic student poster colours (EN 71-3 compliant), fine artist acrylics, fabric paints, and sparkling craft mediums.</p>
                            <a href="artist-colours.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Artist Colours <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 6: Construction Chemicals -->
                        <div class="division-box" id="construction">
                            <h4><i class="fa fa-building"></i> Construction Chemicals</h4>
                            <p>Concrete admixtures, Electron Proof W waterproofing barriers, SBR bonding latex, and elastomeric wall coatings formulated for harsh weather resilience.</p>
                            <a href="construction-chemicals.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Construction <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 7: Cosmetics & Hygienics -->
                        <div class="division-box" id="cosmetics">
                            <h4><i class="fa fa-spa"></i> Cosmetics and Hygienics</h4>
                            <p>Skin-safe additives, polymer thickeners, antibacterial barrier agents, and alcohol-tolerant sanitizer rheology modifiers complying with strict safety standards.</p>
                            <a href="cosmetics-hygienics.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Cosmetics <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 8: Denim & Garments -->
                        <div class="division-box" id="denim">
                            <h4><i class="fa fa-vest"></i> Denim and Garment Treatments</h4>
                            <p>World-first denim discharge technology with 30+ day paste pot life without steaming requirements. Eco-wash enzyme boosters and silicone softeners.</p>
                            <a href="denim-garment-treatments.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Denim Treatments <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 9: Fabric Processing -->
                        <div class="division-box" id="fabric-processing">
                            <h4><i class="fa fa-layer-group"></i> Fabric Processing</h4>
                            <p>Comprehensive pre-treatment scouring, non-silicate peroxide bleaching stabilizers, mercerizing penetrants, and formaldehyde-free dye fixing agents.</p>
                            <a href="fabric-processing.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Fabric Processing <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 10: Household Care -->
                        <div class="division-box" id="household-care">
                            <h4><i class="fa fa-home"></i> Household Care</h4>
                            <p>Formulations and specialty polymers for hard surface cleaners, concentrated dishwashing gels, streak-free glass cleaners, and floor hygiene products.</p>
                            <a href="household-care.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Household Care <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 11: Laundry Chemicals -->
                        <div class="division-box" id="laundry-chemicals">
                            <h4><i class="fa fa-soap"></i> Laundry Chemicals</h4>
                            <p>Commercial and institutional laundry detergents, oxygen destainers, anti-greying polymers, and cationic fabric conditioners built for heavy-duty wash cycles.</p>
                            <a href="laundry-chemicals.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Laundry Chemicals <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 12: Garments -->
                        <div class="division-box" id="garments">
                            <h4><i class="fa fa-shirt"></i> Garments &amp; Processing</h4>
                            <p>Full spectrum garment washing, silicone micro-emulsions, durable press anti-crease resins, and peach-skin touch finishes for fashion export apparel.</p>
                            <a href="garments.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Garments <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 13: Paints and Plaster -->
                        <div class="division-box" id="paints">
                            <h4><i class="fa fa-fill-drip"></i> Paints and Plaster</h4>
                            <p>Pure acrylic emulsions, styrene-acrylic binders, associative thickeners, in-can BIT/MIT biocides, and dry-film algaecides for architectural coatings.</p>
                            <a href="paints-plaster.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Paints &amp; Plaster <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 14: Paper and Packaging -->
                        <div class="division-box" id="paper">
                            <h4><i class="fa fa-box"></i> Paper and Packaging</h4>
                            <p>PFAS-free eco-barrier coatings, surface sizing chemicals (SAE), and dry strength resins for recyclable food packaging and corrugated boxes.</p>
                            <a href="paper-packaging.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Paper &amp; Packaging <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 15: Crop Care -->
                        <div class="division-box" id="crop-care">
                            <h4><i class="fa fa-seedling"></i> Crop Care</h4>
                            <p>Super-spreading organosilicone agricultural adjuvants, foliar wetting agents, and rainfastness enhancers to optimize crop protection delivery.</p>
                            <a href="crop-care.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Crop Care <i class="fa fa-arrow-right"></i></a>
                        </div>

                        <!-- Division 16: Other Activities -->
                        <div class="division-box" id="other">
                            <h4><i class="fa fa-cogs"></i> Other Activities</h4>
                            <p>Custom toll manufacturing, contract polymer synthesis, private-label packaging, and ISO-certified laboratory analysis across diverse chemical applications.</p>
                            <a href="other-activities.php" class="finder-view-link" style="margin-top: 12px; display: inline-flex;">Explore Other Activities <i class="fa fa-arrow-right"></i></a>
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
