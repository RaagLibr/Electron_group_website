<?php
$page_title = 'Product Finder - Specialty Chemical Formulations';
$current_page = 'divisions';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Product Finder</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="divisions.php">Products &amp; Solutions</a>
            <span>/</span>
            <a href="product-finder.php" class="active">Product Finder</a>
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
                    <a href="product-finder.php" class="subpage-nav-btn active"><i class="fa fa-search"></i> Product Finder</a>
                    <a href="textile-chemicals.php" class="subpage-nav-btn"><i class="fa fa-shirt"></i> Textile Chemicals</a>
                    <a href="technical-textiles.php" class="subpage-nav-btn"><i class="fa fa-layer-group"></i> Technical Textiles</a>
                    <a href="digital-printing.php" class="subpage-nav-btn"><i class="fa fa-desktop"></i> Digital Printing (DTG)</a>
                    <a href="denim-garment-treatments.php" class="subpage-nav-btn"><i class="fa fa-vest"></i> Denim Treatments</a>
                    <a href="construction-chemicals.php" class="subpage-nav-btn"><i class="fa fa-building"></i> Construction</a>
                    <a href="artist-colours.php" class="subpage-nav-btn"><i class="fa fa-paint-brush"></i> Artist Colours</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Products-Solutions.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Products-Solutions.jpg';" alt="Product Finder - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Formulation &amp; Chemical Solution Finder</h2>
                    <p>Find the precise chemical formulation, binder, auxiliary, or coating solution engineered for your exact industrial substrate, application method, and international compliance requirement. Explore our high-performance product range below or filter instantly.</p>

                    <!-- Interactive Finder Filter Controls -->
                    <div class="finder-filter-card">
                        <div class="finder-search-row">
                            <div class="finder-search-input-wrap">
                                <i class="fa fa-search"></i>
                                <input type="text" id="finder-search" placeholder="Search by product name, grade, chemistry, or property..." oninput="filterProducts()">
                            </div>
                            <div class="finder-filter-dropdowns">
                                <select id="finder-substrate" class="finder-select" onchange="filterProducts()">
                                    <option value="">All Substrates</option>
                                    <option value="Cotton">Cotton &amp; Knits</option>
                                    <option value="Polyester">Polyester &amp; Blends</option>
                                    <option value="Denim">Denim &amp; Heavy Twill</option>
                                    <option value="Technical">Technical Fabrics &amp; Belts</option>
                                    <option value="Concrete">Concrete &amp; Masonry</option>
                                    <option value="Paper">Paper &amp; Packaging Board</option>
                                    <option value="Art">Art &amp; Canvas</option>
                                </select>

                                <select id="finder-compliance" class="finder-select" onchange="filterProducts()">
                                    <option value="">All Compliances</option>
                                    <option value="GOTS">GOTS Approved</option>
                                    <option value="ZDHC">ZDHC Gateway Level 3</option>
                                    <option value="OEKO">OEKO-TEX Standard 100</option>
                                    <option value="Zero-VOC">Zero VOC / Eco-Friendly</option>
                                </select>
                            </div>
                        </div>

                        <!-- Industry Category Pills -->
                        <div class="finder-category-pills" id="finder-pills">
                            <button type="button" class="finder-cat-btn active" onclick="setCategoryFilter('', this)">All Categories</button>
                            <button type="button" class="finder-cat-btn" onclick="setCategoryFilter('Textile Chemicals', this)">Textile Printing &amp; Chemicals</button>
                            <button type="button" class="finder-cat-btn" onclick="setCategoryFilter('Technical Textiles', this)">Technical Textiles</button>
                            <button type="button" class="finder-cat-btn" onclick="setCategoryFilter('Digital Printing', this)">Digital Printing (DTG)</button>
                            <button type="button" class="finder-cat-btn" onclick="setCategoryFilter('Denim Treatments', this)">Denim &amp; Garments</button>
                            <button type="button" class="finder-cat-btn" onclick="setCategoryFilter('Construction Chemicals', this)">Construction Chemicals</button>
                            <button type="button" class="finder-cat-btn" onclick="setCategoryFilter('Artist Colours', this)">Artist Colours</button>
                            <button type="button" class="finder-cat-btn" onclick="setCategoryFilter('Paints & Plaster', this)">Paints &amp; Plaster</button>
                            <button type="button" class="finder-cat-btn" onclick="setCategoryFilter('Paper & Packaging', this)">Paper &amp; Packaging</button>
                            <button type="button" class="finder-cat-btn" onclick="setCategoryFilter('Cosmetics & Hygienics', this)">Cosmetics &amp; Hygienics</button>
                            <button type="button" class="finder-cat-btn" onclick="setCategoryFilter('Crop Care', this)">Crop Care</button>
                        </div>
                    </div>

                    <!-- Status Bar -->
                    <div class="finder-status-bar">
                        <span id="finder-results-count">Showing all products</span>
                        <button type="button" class="finder-reset-btn" onclick="resetFinderFilters()">Reset all filters</button>
                    </div>

                    <!-- Product Results List -->
                    <div class="finder-results-grid" id="finder-results-container">
                        <!-- Populated by JavaScript -->
                    </div>

                    <!-- Custom Technical Formulation Callout -->
                    <div class="innovation-callout-box">
                        <h3><i class="fa fa-flask"></i> Custom Formulation &amp; Toll Synthesis</h3>
                        <p>Need a tailor-made binder, specialized rheology modifier, or custom polymerization recipe tailored to unique manufacturing parameters? Our Mumbai R&amp;D center formulates bespoke specialty chemical solutions.</p>
                        <a href="contact.php?subject=Custom+Formulation+Request" class="btn-callout">
                            <i class="fa fa-envelope"></i> Consult with our Chemical Engineers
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

<!-- Product Data & Client-Side Interactive Filtering Script -->
<script>
const productsData = [
    {
        name: "Laser® 4000 ECO",
        category: "Textile Chemicals",
        subtitle: "High-Performance Eco-Friendly Pigment Printing Binder",
        substrate: "Cotton, Polyester, Rayon & Blended Fabrics",
        chemistry: "Modified Polyacrylate Copolymer Emulsion",
        highlights: "Outstanding dry & wet rub fastness, exceptionally soft handle comparable to reactive dyes, non-yellowing film at high curing temperatures.",
        compliances: ["GOTS", "ZDHC", "OEKO", "Zero-VOC"],
        link: "textile-chemicals.php#binders"
    },
    {
        name: "Electron TZ",
        category: "Textile Chemicals",
        subtitle: "Premium Ultra-Soft Pigment Printing System Binder",
        substrate: "Knitted Cotton, Woven Apparel & Home Textiles",
        chemistry: "Specialized Self-Crosslinking Acrylic Polymer",
        highlights: "Super-soft drape, high color yield, crisp contour definition, zero tacky residue on printing screens and stencils.",
        compliances: ["GOTS", "ZDHC", "Zero-VOC"],
        link: "textile-chemicals.php#binders"
    },
    {
        name: "Laser® 5050 ECO",
        category: "Textile Chemicals",
        subtitle: "Universal Soft Pigment Printing Binder",
        substrate: "Cotton, Hosiery, Synthetic Blends",
        chemistry: "Self-Crosslinking Acrylic Emulsion",
        highlights: "Economical formulation with superior washing resistance and fastness ratings across medium to deep shade pigment printing.",
        compliances: ["ZDHC", "OEKO", "Zero-VOC"],
        link: "textile-chemicals.php#binders"
    },
    {
        name: "Laser® 4000 PT",
        category: "Digital Printing",
        subtitle: "Direct-to-Garment (DTG) Pre-treatment Primer Solution",
        substrate: "Dark & Light Cotton Garments, T-Shirts, Knits",
        chemistry: "Optimized Cationic Primer Polymer Formulation",
        highlights: "Guarantees vivid white ink opacity, minimizes fiber fibrillations, prevents ink bleed, delivers brilliant color gamut with exceptional wash durability.",
        compliances: ["OEKO", "ZDHC", "Zero-VOC"],
        link: "digital-printing.php"
    },
    {
        name: "Laser Denim Discharge System",
        category: "Denim Treatments",
        subtitle: "Revolutionary High-Stability Denim Discharge Paste",
        substrate: "Indigo-Dyed Denim, Garments, Twill",
        chemistry: "Engineered Reducing Complex with Extended Pot-Life",
        highlights: "Pioneering industry formulation: 30+ days paste stability, operates without steaming requirements, provides safe eco-friendly alternative to permanganate.",
        compliances: ["GOTS", "ZDHC", "Zero-VOC"],
        link: "denim-garment-treatments.php"
    },
    {
        name: "Winner White & Electron 3D",
        category: "Textile Chemicals",
        subtitle: "High Opacity Khadi & White Printing Ink Bases",
        substrate: "Dark Cotton, Denim, Knits, Lycra",
        chemistry: "Titanium Dioxide Dispersion with Elastomeric Polymer Base",
        highlights: "Extreme opacity, ultra-stretchable without film cracking, matte finish, soft hand-feel on dark garments.",
        compliances: ["GOTS", "OEKO", "Zero-VOC"],
        link: "textile-chemicals.php#khadi"
    },
    {
        name: "Laser 9009 & Plus 80 Series",
        category: "Textile Chemicals",
        subtitle: "Specialty Pearl & Metallic Printing Binders",
        substrate: "Fashion Apparel, Sarees, Home Textiles",
        chemistry: "High-Gloss Optical Clear Acrylic Dispersion",
        highlights: "Exceptional metallic flake and mica particle suspension, lustrous reflective shine, high wash fastness without dulling sparkle.",
        compliances: ["OEKO", "ZDHC", "Zero-VOC"],
        link: "textile-chemicals.php#special-effects"
    },
    {
        name: "Sizzler W & Sizzler SPL",
        category: "Textile Chemicals",
        subtitle: "3D Foam & Puff Printing Binders",
        substrate: "Cotton T-Shirts, Sweatshirts, Streetwear",
        chemistry: "Thermally Expandable Micro-Capsule Emulsion",
        highlights: "Uniform three-dimensional puff height, soft velvety touch, excellent wash fastness without collapsing or crumbling.",
        compliances: ["OEKO", "Zero-VOC"],
        link: "textile-chemicals.php#special-effects"
    },
    {
        name: "FoilFix 5555 & 4444",
        category: "Textile Chemicals",
        subtitle: "High Tack Foil Transfer Adhesive Binders",
        substrate: "Cotton, Polyester, Lycra Blends",
        chemistry: "Thermoplastic Hot-Melt Acrylic Emulsion",
        highlights: "Crisp sharp edge definition for metallic foils, ultra-strong transfer adhesion, resistant to repeated mechanical washing.",
        compliances: ["OEKO", "ZDHC", "Zero-VOC"],
        link: "textile-chemicals.php#special-effects"
    },
    {
        name: "Kerosol 3000 & Electron ST 60",
        category: "Textile Chemicals",
        subtitle: "Synthetic Acrylic Thickeners for Pigment Printing",
        substrate: "All Textile Substrates & Print Systems",
        chemistry: "Inverse Emulsion Polyacrylate Thickener",
        highlights: "Rapid viscosity pickup, excellent electrolyte tolerance, clear sharp outline definition, easily washable with minimal residual stiffness.",
        compliances: ["GOTS", "ZDHC", "OEKO", "Zero-VOC"],
        link: "textile-chemicals.php#thickeners"
    },
    {
        name: "Electron Blackout Coating BC-100",
        category: "Technical Textiles",
        subtitle: "3-Pass Acrylic Compound for Blackout Curtains",
        substrate: "Woven Polyester, Technical Upholstery",
        chemistry: "Foamed Acrylic Compound with Opacifying Mineral Matrix",
        highlights: "Complete 100% light blockage, soft pliable drapery drape, thermal insulating properties, resistant to dry cleaning and thermal aging.",
        compliances: ["OEKO", "Zero-VOC"],
        link: "technical-textiles.php#blackout"
    },
    {
        name: "Electron Conveyor Belt Coating CB-80",
        category: "Technical Textiles",
        subtitle: "High-Tack Polyvinyl Chloride & Silicone Rubber Coating",
        substrate: "Polyester / Polyamide Industrial Belt Fabrics",
        chemistry: "Reinforced Crosslinkable Polymer System",
        highlights: "Exceptional friction coefficient, high tensile reinforcement, heat and chemical oil resistance for heavy industrial conveyors.",
        compliances: ["Zero-VOC"],
        link: "technical-textiles.php#conveyor"
    },
    {
        name: "Electron Flame-Retardant FR-70",
        category: "Technical Textiles",
        subtitle: "Halogen-Free Protective Fabric Coating",
        substrate: "Military Canvas, Tents, Protective Apparel",
        chemistry: "Phosphorus-Nitrogen Synergistic Polymer Complex",
        highlights: "Meets stringent BS 5867 / EN ISO 11612 standards, durable char-forming mechanism, zero toxic halogen emissions during combustion.",
        compliances: ["OEKO", "Zero-VOC"],
        link: "technical-textiles.php#military"
    },
    {
        name: "Magic Student's Premium Poster Colours",
        category: "Artist Colours",
        subtitle: "Non-Toxic High Opacity Artist & Student Colours",
        substrate: "Paper, Art Board, Canvas, Mixed Media",
        chemistry: "Ultra-Fine Pigment Dispersion with Natural Gum Binders",
        highlights: "Vibrant rich hues, velvet matte finish, smooth flow, certified non-toxic and compliant with EN 71-3 toy safety European regulations.",
        compliances: ["Zero-VOC", "OEKO"],
        link: "artist-colours.php"
    },
    {
        name: "Electron Proof W (Liquid & Powder)",
        category: "Construction Chemicals",
        subtitle: "Integral Waterproofing Admixture for Concrete & Mortar",
        substrate: "Concrete, Masonry, Foundations, Water Tanks",
        chemistry: "Hydrophobic Polymer & Reactive Pore-Blocking Silicates",
        highlights: "Drastically reduces water permeability, prevents efflorescence, improves concrete workability and compressive strength.",
        compliances: ["Zero-VOC"],
        link: "construction-chemicals.php"
    },
    {
        name: "Electron Bond SBR Latex",
        category: "Construction Chemicals",
        subtitle: "Styrene-Butadiene Bonding Agent & Structural Repair Aid",
        substrate: "Concrete Slabs, Screeds, Repair Mortars",
        chemistry: "High-Solid Styrene Butadiene Copolymer Latex",
        highlights: "Exceptional adhesion to old and new concrete, enhanced flexural strength, waterproof barrier against chloride attack.",
        compliances: ["Zero-VOC"],
        link: "construction-chemicals.php"
    },
    {
        name: "Electron Hygeia-Shield TH-20",
        category: "Cosmetics & Hygienics",
        subtitle: "Skin-Safe Rheology Modifier & Disinfectant Base",
        substrate: "Personal Care Formulations, Hand Rubs, Sanitizers",
        chemistry: "Crosslinked Acrylic Rheology Polymer",
        highlights: "Crystal-clear gel clarity with 70%+ alcohol formulations, smooth skin lubricity, benzene-free and gentle on delicate skin.",
        compliances: ["OEKO", "Zero-VOC"],
        link: "cosmetics-hygienics.php"
    },
    {
        name: "Electron Bio-Safe In-Can Biocide",
        category: "Paints & Plaster",
        subtitle: "Broad-Spectrum Preservative for Architectural Paints",
        substrate: "Emulsion Paints, Textured Plasters, Joint Compounds",
        chemistry: "Synergistic Isothiazolinone Complex (BIT/MIT)",
        highlights: "Prevents in-can bacterial spoilage, long-lasting head-space protection, formaldehyde-free, low-odor formulation.",
        compliances: ["Zero-VOC"],
        link: "paints-plaster.php"
    },
    {
        name: "Electron Barrier-Pack WP",
        category: "Paper & Packaging",
        subtitle: "Eco-Friendly Water & Grease Barrier Coating",
        substrate: "Kraft Paper, Folding Carton, Corrugated Board",
        chemistry: "Aqueous Bio-Based Copolymer Barrier Dispersion",
        highlights: "Fluorochemical (PFAS)-free, 100% repulpable and recyclable, high Cobb sizing barrier for sustainable food and ecommerce packaging.",
        compliances: ["OEKO", "Zero-VOC"],
        link: "paper-packaging.php"
    },
    {
        name: "Electron Ag-Spread Sil-99",
        category: "Crop Care",
        subtitle: "Super-Spreading Organosilicone Agricultural Adjuvant",
        substrate: "Agricultural Crops, Foliar Sprays, Orchards",
        chemistry: "Polyether Modified Trisiloxane Surfactant",
        highlights: "Drastic reduction in surface tension to below 21 mN/m, rapid stomatal infiltration, rainfastness within 20 minutes of spray.",
        compliances: ["Zero-VOC"],
        link: "crop-care.php"
    }
];

let selectedCategory = "";

function renderProducts(list) {
    const container = document.getElementById('finder-results-container');
    const countEl = document.getElementById('finder-results-count');
    
    if (!container) return;

    countEl.textContent = `Showing ${list.length} formulation${list.length === 1 ? '' : 's'}`;

    if (list.length === 0) {
        container.innerHTML = `
            <div style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 6px; padding: 40px; text-align: center;">
                <i class="fa fa-filter fa-3x" style="color: #94a3b8; margin-bottom: 15px;"></i>
                <h3 style="color: #334155; margin-bottom: 8px;">No formulations match your search criteria</h3>
                <p style="color: #64748b; font-size: 14px; margin-bottom: 18px;">Try clearing specific filters or searching for broader terms like "binder", "eco", "acrylic", or "cotton".</p>
                <button type="button" class="btn btn-primary" onclick="resetFinderFilters()">Reset All Filters</button>
            </div>
        `;
        return;
    }

    container.innerHTML = list.map(item => {
        const complianceBadges = item.compliances.map(c => {
            let cls = 'badge-primary';
            if (c === 'GOTS') cls = 'badge-gots';
            if (c === 'ZDHC') cls = 'badge-zdhc';
            if (c === 'OEKO') cls = 'badge-oeko';
            if (c === 'Zero-VOC') cls = 'badge-eco';
            return `<span class="badge-tag ${cls}"><i class="fa fa-check-circle"></i> ${c}</span>`;
        }).join(' ');

        return `
            <div class="finder-item-card">
                <div class="finder-card-header">
                    <div class="finder-card-title-wrap">
                        <h3>${item.name}</h3>
                        <div class="finder-card-subtitle">${item.subtitle} &bull; <strong style="color: #080d63;">${item.category}</strong></div>
                    </div>
                    <div class="finder-badges-row">
                        ${complianceBadges}
                    </div>
                </div>

                <p class="finder-card-desc">${item.highlights}</p>

                <div class="finder-card-specs-table">
                    <div class="finder-spec-item">
                        <strong>Target Substrates:</strong>
                        <span>${item.substrate}</span>
                    </div>
                    <div class="finder-spec-item">
                        <strong>Polymer Chemistry Base:</strong>
                        <span>${item.chemistry}</span>
                    </div>
                </div>

                <div class="finder-card-actions">
                    <a href="javascript:void(0)" onclick="selectForInquiry('${item.name.replace(/'/g, "\\'")}')" class="finder-inquire-btn">
                        <i class="fa fa-file-pdf"></i> Request TDS &amp; Sample
                    </a>
                    <a href="${item.link}" class="finder-view-link">
                        Explore Full Technical Details <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        `;
    }).join('');
}

function filterProducts() {
    const query = (document.getElementById('finder-search').value || '').trim().toLowerCase();
    const substrate = document.getElementById('finder-substrate').value.toLowerCase();
    const compliance = document.getElementById('finder-compliance').value;

    const filtered = productsData.filter(item => {
        // Category pill filter
        if (selectedCategory && item.category !== selectedCategory) {
            return false;
        }

        // Substrate filter
        if (substrate && !item.substrate.toLowerCase().includes(substrate)) {
            return false;
        }

        // Compliance filter
        if (compliance && !item.compliances.some(c => c.includes(compliance))) {
            return false;
        }

        // Query search
        if (query) {
            const haystack = `${item.name} ${item.category} ${item.subtitle} ${item.substrate} ${item.chemistry} ${item.highlights}`.toLowerCase();
            if (!haystack.includes(query)) {
                return false;
            }
        }

        return true;
    });

    renderProducts(filtered);
}

function setCategoryFilter(category, buttonEl) {
    selectedCategory = category;
    
    // Update active pill button
    const buttons = document.querySelectorAll('#finder-pills .finder-cat-btn');
    buttons.forEach(btn => btn.classList.remove('active'));
    if (buttonEl) {
        buttonEl.classList.add('active');
    }

    filterProducts();
}

function resetFinderFilters() {
    document.getElementById('finder-search').value = '';
    document.getElementById('finder-substrate').value = '';
    document.getElementById('finder-compliance').value = '';
    selectedCategory = '';

    const buttons = document.querySelectorAll('#finder-pills .finder-cat-btn');
    buttons.forEach((btn, idx) => {
        if (idx === 0) btn.classList.add('active');
        else btn.classList.remove('active');
    });

    filterProducts();
}

function selectForInquiry(productName) {
    // Populate the sidebar inquiry form
    const commentField = document.getElementById('side_comment');
    if (commentField) {
        commentField.value = `Technical Data Sheet (TDS) & Sample Evaluation Request for: ${productName}`;
        commentField.focus();
        
        // Smoothly scroll to the sidebar form
        const formEl = document.querySelector('.sidebar-section');
        if (formEl) {
            formEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    } else {
        // Fallback: redirect to contact page
        window.location.href = `contact.php?product=${encodeURIComponent(productName)}`;
    }
}

// Initial render on load
document.addEventListener('DOMContentLoaded', () => {
    // Check if query parameter exists
    const urlParams = new URLSearchParams(window.location.search);
    const cat = urlParams.get('category');
    const q = urlParams.get('q');

    if (q) {
        document.getElementById('finder-search').value = q;
    }

    if (cat) {
        selectedCategory = cat;
        const buttons = document.querySelectorAll('#finder-pills .finder-cat-btn');
        buttons.forEach(btn => {
            if (btn.textContent.includes(cat)) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
    }

    filterProducts();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
