<?php
$page_title = 'Shop - Product Catalog & Formulations';
$current_page = 'shop';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Product Catalog &amp; Shop</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="shop.php" class="active">Shop</a>
        </div>
    </div>
</div>

<!-- Main Shop Content Section -->
<section class="page-content-section">
    <div class="container">
        <div class="page-layout-grid">
            <!-- Products Grid Area -->
            <article class="main-article">
                <!-- Subpage Quick Navigation -->
                <div class="subpage-quick-nav">
                    <a href="shop.php" class="subpage-nav-btn active"><i class="fa fa-store"></i> All Formulations</a>
                    <a href="cart.php" class="subpage-nav-btn"><i class="fa fa-shopping-cart"></i> Cart</a>
                    <a href="checkout.php" class="subpage-nav-btn"><i class="fa fa-credit-card"></i> Checkout</a>
                    <a href="my-account.php" class="subpage-nav-btn"><i class="fa fa-user"></i> My Account</a>
                    <a href="product-finder.php" class="subpage-nav-btn"><i class="fa fa-search"></i> Product Finder</a>
                    <a href="divisions.php" class="subpage-nav-btn"><i class="fa fa-th-large"></i> All Divisions</a>
                </div>

                <!-- B2B Storefront Notice Banner -->
                <div class="shop-b2b-notice">
                    <div class="shop-b2b-notice-text">
                        <h3><i class="fa fa-boxes-packing"></i> B2B Industrial Chemical Supply &amp; Sample Program</h3>
                        <p>Specialty binders, pigment dispersions, and eco-friendly auxiliaries available in test sample packs (5 Kg) and commercial bulk lots (30 Kg carboys to 200 Kg HDPE drums). Direct dispatch from Mumbai HQ and Ahmedabad production units.</p>
                    </div>
                    <div class="shop-b2b-actions">
                        <a href="contact.php?inquiry=bulk_quote" class="shop-b2b-btn"><i class="fa fa-file-invoice"></i> Request Bulk Quote</a>
                        <a href="tel:+919920077766" class="shop-b2b-btn-outline"><i class="fa fa-phone"></i> +91 99200 77766</a>
                    </div>
                </div>

                <!-- Search & Filters Control Card -->
                <div class="shop-controls-card">
                    <div class="shop-search-bar-row">
                        <div class="shop-search-input-wrap">
                            <i class="fa fa-search"></i>
                            <input type="text" id="shopSearchInput" class="shop-search-input" placeholder="Search formulations by name, chemistry, or application..." autocomplete="off">
                        </div>
                        <div class="shop-filter-selects">
                            <select id="shopCategorySelect" class="shop-select">
                                <option value="all">All Categories</option>
                                <option value="textile">Textile Printing &amp; Binders</option>
                                <option value="denim">Denim &amp; Garments</option>
                                <option value="technical">Technical Textiles</option>
                                <option value="digital">Digital Printing (DTG)</option>
                                <option value="art">Art &amp; Magic Colours</option>
                                <option value="coatings">Paints, Plasters &amp; Biocides</option>
                                <option value="packaging">Paper &amp; Packaging</option>
                                <option value="agriculture">Crop Care &amp; Agriculture</option>
                                <option value="construction">Construction Polymers</option>
                            </select>

                            <select id="shopPackSelect" class="shop-select">
                                <option value="all">All Packaging Sizes</option>
                                <option value="sample">5 Kg Sample Pail</option>
                                <option value="carboy">30 Kg Carboy</option>
                                <option value="drum">200 Kg HDPE Drum</option>
                            </select>
                        </div>
                    </div>

                    <!-- Category Quick Filter Pills -->
                    <div class="shop-cat-pills-wrap" id="shopCatPills">
                        <button class="shop-cat-pill active" data-category="all">All (12)</button>
                        <button class="shop-cat-pill" data-category="textile">Textile Chemicals (3)</button>
                        <button class="shop-cat-pill" data-category="denim">Denim &amp; Laundry (2)</button>
                        <button class="shop-cat-pill" data-category="technical">Technical Textiles (1)</button>
                        <button class="shop-cat-pill" data-category="digital">Digital Printing (1)</button>
                        <button class="shop-cat-pill" data-category="art">Art Supplies (1)</button>
                        <button class="shop-cat-pill" data-category="coatings">Paints &amp; Biocides (1)</button>
                        <button class="shop-cat-pill" data-category="packaging">Packaging (1)</button>
                        <button class="shop-cat-pill" data-category="agriculture">Crop Care (1)</button>
                        <button class="shop-cat-pill" data-category="construction">Construction (1)</button>
                    </div>
                </div>

                <!-- Products Counter & Reset -->
                <div class="shop-stats-bar">
                    <span id="shopCountLabel">Showing all <strong>12</strong> commercial formulations</span>
                    <button type="button" id="shopResetBtn" class="shop-reset-filters" style="display:none;">Reset Filters</button>
                </div>

                <!-- Products Grid -->
                <div class="shop-grid" id="shopGrid">
                    <!-- Product 1 -->
                    <div class="shop-card" data-category="textile" data-pack="sample carboy drum">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Textile-Printing.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Textile-Printing.jpg';" alt="Laser TP (I) Pigment Dispersion" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">ZDHC Level 3</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Pigments &amp; Dispersions</div>
                            <h3 class="shop-card-title">Laser TP (I) Pigment Dispersion</h3>
                            <p class="shop-card-desc">Surfactant-based aqueous dispersion of high-grade regular and fluorescent pigments. NPE and VOC free with superior dispersion stability in filled binders.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 5 Kg Pail | 30 Kg Carboy | 200 Kg Drum<br>
                                <strong>Compliance:</strong> GOTS 6.0, OEKO-TEX Eco-Passport
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Laser+TP+(I)+Pigment+Dispersion" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=1" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="shop-card" data-category="denim" data-pack="sample carboy drum">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Denim-and-Garment-Treatments.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Denim-and-Garment-Treatments.jpg';" alt="Denim Discharge Formulation Kit" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">Patented System</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Denim Treatments</div>
                            <h3 class="shop-card-title">Denim Discharge Formulation Kit</h3>
                            <p class="shop-card-desc">High stability denim discharge printing paste with 30+ day pot life. Eliminates steam fixation, drastically reducing thermal energy and wastewater toxicity.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 5 Kg Trial Kit | 30 Kg Carboy | 200 Kg Drum<br>
                                <strong>Compliance:</strong> Zero Hazardous Chemicals, ZDHC Compliant
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Denim+Discharge+Formulation+Kit" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=2" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="shop-card" data-category="textile" data-pack="sample carboy drum">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Textile-Finishing.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Textile-Finishing.jpg';" alt="Reactive-Feel Textile Printing Binder" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">GOTS Approved</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Textile Chemicals</div>
                            <h3 class="shop-card-title">Reactive-Feel Printing Binder</h3>
                            <p class="shop-card-desc">Self-crosslinking acrylic polymer delivering an ultra-soft handle and vibrant depth matching reactive dyes on cotton and blends with zero steaming.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 30 Kg Carboy | 200 Kg Drum<br>
                                <strong>Fastness:</strong> Rub Fastness Grade 4-5 | Wash 60°C
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Reactive-Feel+Textile+Printing+Binder" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=3" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="shop-card" data-category="technical" data-pack="carboy drum">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Technical-Textiles.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Technical-Textiles.jpg';" alt="Technical Textile Flame Retardant" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">DIN 4102 B1</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Technical Textiles</div>
                            <h3 class="shop-card-title">Technical Flame Retardant Compound</h3>
                            <p class="shop-card-desc">Halogen-free aqueous flame retardant formulation engineered for military fabrics, automotive upholstery, and contract architectural curtaining.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 30 Kg Carboy | 200 Kg Drum<br>
                                <strong>Standard:</strong> BS 5867 Part 2, NFPA 701
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Technical+Textile+Flame+Retardant" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=4" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 5 -->
                    <div class="shop-card" data-category="digital" data-pack="sample carboy">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Digital-Printing-DTG.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/03/laser-pt-4000-5kg.jpeg';" alt="Laser® 4000 PT Pre-treatment Chemical" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">DTG Benchmark</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Digital Printing (DTG)</div>
                            <h3 class="shop-card-title">Laser® 4000 PT Pre-treatment</h3>
                            <p class="shop-card-desc">Specialized direct-to-garment pre-treatment fluid for dark and light cotton shirts. Delivers outstanding white ink opacity, wide color gamut, and zero crystallization.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 5 Kg Container | 25 Kg Carboy<br>
                                <strong>Application:</strong> Manual spray or automatic machine
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Laser+4000+PT+Pre-treatment+Chemical" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=5" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 6 -->
                    <div class="shop-card" data-category="art" data-pack="sample carboy">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Artist-Colours-and-Supplies.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Artist-Colours-and-Supplies.jpg';" alt="Magic Colours Premium Artist Acrylics" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">EN 71-3 Certified</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Art &amp; Craft Supplies</div>
                            <h3 class="shop-card-title">Magic Colours Artist Acrylics</h3>
                            <p class="shop-card-desc">Non-toxic, high pigment load fine artist acrylic emulsion. Superior lightfastness, buttery consistency, and smooth inter-mixability for canvas, paper, and wood.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 500ml Jars | 5 Kg Pail | Bulk Compound<br>
                                <strong>Safety:</strong> Non-toxic, Child-Safe, EN 71-3
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Magic+Colours+Premium+Artist+Acrylics" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=6" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 7 -->
                    <div class="shop-card" data-category="coatings" data-pack="sample carboy drum">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Paints-and-Plaster.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Paints-and-Plaster.jpg';" alt="Speciality Paint Preservatives &amp; Biocides" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">Broad Spectrum</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Paints &amp; Plaster</div>
                            <h3 class="shop-card-title">Speciality Paint In-Can Biocide</h3>
                            <p class="shop-card-desc">High-potency micro-biocide preventing in-can bacterial degradation, gassing, and viscosity loss in water-based architectural paints, primers, and plasters.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 25 Kg Carboy | 200 Kg Drum<br>
                                <strong>Dosage:</strong> 0.1% to 0.25% by formulation weight
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Speciality+Paint+Preservatives+and+Biocides" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=7" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 8 -->
                    <div class="shop-card" data-category="packaging" data-pack="carboy drum">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Paper-and-Packaging.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Paper-and-Packaging.jpg';" alt="Bio-Shield Eco Barrier Coating" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">PFAS Free</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Paper &amp; Packaging</div>
                            <h3 class="shop-card-title">Bio-Shield Aqueous Barrier Coating</h3>
                            <p class="shop-card-desc">Repulpable and fully biodegradable water and grease barrier coating for folding boxboards and paper cups. Completely free from fluorochemicals (PFAS/PFOS).</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 30 Kg Carboy | 200 Kg Drum<br>
                                <strong>Food Contact:</strong> Compliant with FDA 176.170
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Bio-Shield+Eco+Barrier+Coating" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=8" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 9 -->
                    <div class="shop-card" data-category="textile" data-pack="sample carboy drum">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Garments.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Garments.jpg';" alt="Hydro-Max Silicone Softening Emulsion" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">Zero Yellowing</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Textile Finishing</div>
                            <h3 class="shop-card-title">Hydro-Max Micro-Silicone Softener</h3>
                            <p class="shop-card-desc">Hydrophilic amino-silicone micro-emulsion imparting luxurious drape, cashmere softness, and enhanced shear stability without thermomigration on whites.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 30 Kg Carboy | 200 Kg Drum<br>
                                <strong>Ionic Nature:</strong> Non-ionic to weakly cationic
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Hydro-Max+Silicone+Softening+Emulsion" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=9" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 10 -->
                    <div class="shop-card" data-category="agriculture" data-pack="sample carboy">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Crop-Care.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Crop-Care.jpg';" alt="Agro-Spread Organosilicone Surfactant" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">Super-Spreader</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Crop Care &amp; Agriculture</div>
                            <h3 class="shop-card-title">Agro-Spread Super-Spreading Adjuvant</h3>
                            <p class="shop-card-desc">Polyether-modified trisiloxane agricultural surfactant that drastically lowers aqueous spray surface tension below 21 mN/m for rapid stomatal infiltration.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 1 Kg Bottle | 5 Kg Pail | 20 Kg Carboy<br>
                                <strong>Rainfastness:</strong> Enhanced within 30 minutes
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Agro-Spread+Organosilicone+Surfactant" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=10" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 11 -->
                    <div class="shop-card" data-category="denim" data-pack="carboy drum">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Laundry-Chemicals.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Laundry-Chemicals.jpg';" alt="Heavy-Duty Laundry Booster Surfactant" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">Low COD Formula</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Laundry &amp; Institutional Care</div>
                            <h3 class="shop-card-title">Heavy-Duty Detergent Booster</h3>
                            <p class="shop-card-desc">Concentrated non-ionic surfactant booster for institutional laundries and industrial workwear. Cuts mineral greying and stubborn grease at lower wash temperatures.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 35 Kg Carboy | 200 Kg Drum<br>
                                <strong>Biodegradability:</strong> OECD 301B > 70%
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Heavy-Duty+Laundry+Booster+Surfactant" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=11" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 12 -->
                    <div class="shop-card" data-category="construction" data-pack="carboy drum">
                        <div class="shop-card-img-wrap">
                            <img src="images/cloned/Construction-Chemicals.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2024/01/Construction-Chemicals.jpg';" alt="Elasto-Proof Integral Waterproofing Latex" class="shop-card-img">
                            <div class="shop-card-badges-overlay">
                                <span class="shop-tag shop-tag-cert">SBR Polymer</span>
                                <span class="shop-tag shop-tag-stock">In Stock</span>
                            </div>
                        </div>
                        <div class="shop-card-body">
                            <div class="shop-card-category">Construction Chemicals</div>
                            <h3 class="shop-card-title">Elasto-Proof Waterproofing SBR</h3>
                            <p class="shop-card-desc">Styrene-butadiene co-polymer latex for waterproof slurry coats, bonding old-to-new concrete, and repair mortars with extraordinary adhesion and tensile flexure.</p>
                            <div class="shop-card-specs">
                                <strong>Packaging:</strong> 20 Kg Carboy | 50 Kg Drum | 200 Kg Barrel<br>
                                <strong>Coverage:</strong> 70-80 sq.ft / kg in 2 coats
                            </div>
                            <div class="shop-card-actions">
                                <a href="contact.php?product=Elasto-Proof+Integral+Waterproofing+Latex" class="shop-btn-primary"><i class="fa fa-envelope"></i> Inquire / TDS</a>
                                <a href="cart.php?add=12" class="shop-btn-sample"><i class="fa fa-vial"></i> Sample</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- No Results State -->
                <div id="shopNoResults" style="display:none; padding: 45px; text-align: center; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 6px; margin-bottom: 30px;">
                    <i class="fa fa-flask fa-3x" style="color: #080d63; margin-bottom: 15px; display: inline-block;"></i>
                    <h3 style="color:#0f172a; margin-bottom: 8px;">No Formulations Found</h3>
                    <p style="color:#64748b; max-width: 500px; margin: 0 auto 18px auto;">We couldn't find any formulations matching your search filter. Try clearing filters or submit a bespoke synthesis inquiry.</p>
                    <button type="button" class="btn btn-primary" onclick="resetShopFilters()"><i class="fa fa-rotate-left"></i> View All Formulations</button>
                </div>

                <!-- B2B Assurance Footing -->
                <div class="shop-reassurance-grid">
                    <div class="shop-reassurance-item">
                        <i class="fa fa-industry"></i>
                        <div>
                            <h5>Direct From Manufacturer</h5>
                            <p>Synthesized at our 6,000 MT/year certified facilities</p>
                        </div>
                    </div>
                    <div class="shop-reassurance-item">
                        <i class="fa fa-shield-halved"></i>
                        <div>
                            <h5>Lab Certified Quality</h5>
                            <p>Batch-level COA, TDS, and safety data sheets provided</p>
                        </div>
                    </div>
                    <div class="shop-reassurance-item">
                        <i class="fa fa-truck-fast"></i>
                        <div>
                            <h5>Nationwide &amp; Global Export</h5>
                            <p>Fast dispatch from Mumbai port and industrial hubs</p>
                        </div>
                    </div>
                    <div class="shop-reassurance-item">
                        <i class="fa fa-headset"></i>
                        <div>
                            <h5>Formulation Advisory</h5>
                            <p>Doctoral chemists on-call for application trials</p>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Sidebar Form -->
            <aside class="sidebar-wrapper">
                <?php require_once __DIR__ . '/includes/sidebar-form.php'; ?>
            </aside>
        </div>
    </div>
</section>

<!-- Interactive Real-Time Filtering Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('shopSearchInput');
    const categorySelect = document.getElementById('shopCategorySelect');
    const packSelect = document.getElementById('shopPackSelect');
    const catPills = document.querySelectorAll('#shopCatPills .shop-cat-pill');
    const cards = document.querySelectorAll('#shopGrid .shop-card');
    const countLabel = document.getElementById('shopCountLabel');
    const noResults = document.getElementById('shopNoResults');
    const resetBtn = document.getElementById('shopResetBtn');

    let currentCategory = 'all';
    let currentPack = 'all';
    let searchQuery = '';

    function applyFilters() {
        let visibleCount = 0;

        cards.forEach(card => {
            const cardCat = card.getAttribute('data-category') || '';
            const cardPack = card.getAttribute('data-pack') || '';
            const textContent = card.innerText.toLowerCase();

            const matchesCategory = (currentCategory === 'all' || cardCat.toLowerCase() === currentCategory.toLowerCase());
            const matchesPack = (currentPack === 'all' || cardPack.toLowerCase().includes(currentPack.toLowerCase()));
            const matchesSearch = !searchQuery || textContent.includes(searchQuery);

            if (matchesCategory && matchesPack && matchesSearch) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Update stats
        if (countLabel) {
            countLabel.innerHTML = 'Showing <strong>' + visibleCount + '</strong> of 12 commercial formulations';
        }

        if (noResults) {
            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        const isFiltered = currentCategory !== 'all' || currentPack !== 'all' || searchQuery !== '';
        if (resetBtn) {
            resetBtn.style.display = isFiltered ? 'inline-block' : 'none';
        }
    }

    // Category pills click
    catPills.forEach(pill => {
        pill.addEventListener('click', function() {
            catPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            currentCategory = this.getAttribute('data-category') || 'all';
            if (categorySelect) categorySelect.value = currentCategory;
            applyFilters();
        });
    });

    // Category select dropdown
    if (categorySelect) {
        categorySelect.addEventListener('change', function() {
            currentCategory = this.value;
            catPills.forEach(p => {
                if (p.getAttribute('data-category') === currentCategory) {
                    p.classList.add('active');
                } else {
                    p.classList.remove('active');
                }
            });
            applyFilters();
        });
    }

    // Pack size dropdown
    if (packSelect) {
        packSelect.addEventListener('change', function() {
            currentPack = this.value;
            applyFilters();
        });
    }

    // Search input
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            searchQuery = this.value.trim().toLowerCase();
            applyFilters();
        });
    }

    // Reset button
    window.resetShopFilters = function() {
        currentCategory = 'all';
        currentPack = 'all';
        searchQuery = '';
        if (searchInput) searchInput.value = '';
        if (categorySelect) categorySelect.value = 'all';
        if (packSelect) packSelect.value = 'all';
        catPills.forEach(p => {
            if (p.getAttribute('data-category') === 'all') {
                p.classList.add('active');
            } else {
                p.classList.remove('active');
            }
        });
        applyFilters();
    };

    if (resetBtn) {
        resetBtn.addEventListener('click', window.resetShopFilters);
    }

    // Check URL parameters (e.g. ?s=pigment)
    const urlParams = new URLSearchParams(window.location.search);
    const sParam = urlParams.get('s');
    if (sParam && searchInput) {
        searchInput.value = sParam;
        searchQuery = sParam.toLowerCase();
        applyFilters();
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
