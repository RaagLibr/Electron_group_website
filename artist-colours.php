<?php
$page_title = 'Artist Colours & Supplies - Magic Colours';
$current_page = 'divisions';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Artist Colours &amp; Supplies</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="divisions.php">Products &amp; Solutions</a>
            <span>/</span>
            <a href="artist-colours.php" class="active">Artist Colours</a>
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
                    <a href="divisions.php" class="subpage-nav-btn"><i class="fa fa-th-large"></i> All Solutions</a>
                    <a href="product-finder.php" class="subpage-nav-btn"><i class="fa fa-search"></i> Product Finder</a>
                    <a href="textile-chemicals.php" class="subpage-nav-btn"><i class="fa fa-shirt"></i> Textile Chemicals</a>
                    <a href="artist-colours.php" class="subpage-nav-btn active"><i class="fa fa-paint-brush"></i> Artist Colours</a>
                    <a href="construction-chemicals.php" class="subpage-nav-btn"><i class="fa fa-building"></i> Construction</a>
                    <a href="denim-garment-treatments.php" class="subpage-nav-btn"><i class="fa fa-vest"></i> Denim Treatments</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Artist-Colours-and-Supplies.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Artist-Colours-and-Supplies.jpg';" alt="Artist Colours and Supplies - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Magic Colours &bull; Premium Non-Toxic Artistic Formulations</h2>
                    <p>Under our flagship consumer and fine-arts brand <strong>Magic Colours</strong>, Electron combines half a century of pigment dispersion mastery and polymer chemistry with child-safe, eco-friendly consumer product manufacturing. Designed for school students, fine artists, hobbyists, and professional design studios, our products are non-toxic, highly pigmented, and fully compliant with international safety standards including <strong>EN 71-3</strong>.</p>

                    <!-- Features -->
                    <div class="features-icon-grid">
                        <div class="feature-icon-card">
                            <i class="fa fa-shield-alt"></i>
                            <h4>EN 71-3 Certified Safe</h4>
                            <p>Strictly heavy-metal free, non-toxic, and tested under European toy safety standards to ensure complete safety for children and students.</p>
                        </div>
                        <div class="feature-icon-card">
                            <i class="fa fa-palette"></i>
                            <h4>Intense Pigmentation</h4>
                            <p>Micronized organic and inorganic pigments provide exceptional color vibrancy, opacity, lightfastness, and velvety smooth brush flow.</p>
                        </div>
                        <div class="feature-icon-card">
                            <i class="fa fa-tint-slash"></i>
                            <h4>Crack-Free Drying</h4>
                            <p>Engineered flexibility prevents paint films from flaking, chalking, or cracking when applied in heavy impasto or opaque layers.</p>
                        </div>
                    </div>

                    <!-- Product Lines -->
                    <h3>Magic Colours Product Portfolio</h3>
                    <div class="tech-spec-table-wrap">
                        <table class="tech-spec-table">
                            <thead>
                                <tr>
                                    <th>Product Range</th>
                                    <th>Medium Base</th>
                                    <th>Finish &amp; Texture</th>
                                    <th>Target Audience &amp; Usage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Magic Student's Premium Poster Colours</strong></td>
                                    <td>Water-soluble natural gum binder</td>
                                    <td>Rich, opaque velvet matte</td>
                                    <td>Schools, art students, graphic illustration, design sketching, and calligraphy. Intermixable without muddying.</td>
                                </tr>
                                <tr>
                                    <td><strong>Magic Fine Art Acrylic Emulsions</strong></td>
                                    <td>100% pure acrylic polymer emulsion</td>
                                    <td>Satin gloss, flexible film</td>
                                    <td>Canvas painting, mixed-media, wood, plaster, and terracotta. Quick-drying, waterproof once cured.</td>
                                </tr>
                                <tr>
                                    <td><strong>Magic Fabric &amp; Hobby Colours</strong></td>
                                    <td>Elastomeric self-crosslinking acrylic</td>
                                    <td>Soft flexible touch</td>
                                    <td>Custom fabric painting on cotton t-shirts, tote bags, denim, and canvas shoes. Washable after iron fixation.</td>
                                </tr>
                                <tr>
                                    <td><strong>Magic Sparkle Glitters &amp; Neon Inks</strong></td>
                                    <td>Clear optical gel suspension</td>
                                    <td>High-shine metallic &amp; glow</td>
                                    <td>Craft projects, festive cards, poster highlights, and decorative artistic accents. Non-shedding formulation.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Callout to Shop / Finder -->
                    <div class="innovation-callout-box">
                        <h3><i class="fa fa-shopping-bag"></i> Wholesale &amp; Retail Supply Inquiries</h3>
                        <p>Looking for bulk institutional school supplies, private label OEM art kits, or distributorship opportunities for Magic Colours? Contact our sales team for catalogs and commercial price lists.</p>
                        <a href="shop.php" class="btn-callout">
                            <i class="fa fa-shopping-cart"></i> Browse Magic Colours in Catalog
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
