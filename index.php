<?php
$page_title = 'Electron Store - Our chemistry works for you with sustainable innovations';
$current_page = 'home';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Slider Section -->
<section class="homepage_mycarousel">
    <div class="carousel-slides">
        <!-- Slide 1 -->
        <div class="carousel-slide active">
            <img src="images/slide-1.jpg" alt="Welcome to Innovation">
            <div class="carousel-overlay"></div>
            <div class="carousel-caption">
                <div class="slide-text-bg1"><h2>Welcome to Innovation</h2></div>
                <div class="slide-text-bg2"><h1>Speciality Chemical Solutions</h1></div>
                <div class="slide-text-bg3">
                    <p>The state-of-the-art product development, manufacturing, distribution, marketing and retail facilities. 50 years of experience and a penchant for research, all under one roof!</p>
                </div>
                <a href="about.php" class="carousel-btn">Discover More</a>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-slide">
            <img src="images/slide-2.jpg" alt="Perfection comes from little details">
            <div class="carousel-overlay"></div>
            <div class="carousel-caption">
                <div class="slide-text-bg1"><h2>Perfection comes from ...</h2></div>
                <div class="slide-text-bg2"><h1>Attention To Detail</h1></div>
                <div class="slide-text-bg3">
                    <p>...the little details that are vital. Little things make big things happen in textile &amp; polymer chemistry.</p>
                </div>
                <a href="divisions.php" class="carousel-btn">View Solutions</a>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-slide">
            <img src="images/slide-3.jpg" alt="Penetration. Tack. Fastness.">
            <div class="carousel-overlay"></div>
            <div class="carousel-caption">
                <div class="slide-text-bg1"><h2>Penetration. Tack. Fastness.</h2></div>
                <div class="slide-text-bg2"><h1>Pigment Printing Expertise</h1></div>
                <div class="slide-text-bg3">
                    <p>Softness, Brightness, Sharpness, Depth, Levelling... Precision Pigment Printing Expertise for international standards.</p>
                </div>
                <a href="divisions.php#pigment-dispersions" class="carousel-btn">Explore Range</a>
            </div>
        </div>

        <!-- Slide 4 -->
        <div class="carousel-slide">
            <img src="images/slide-4.jpg" alt="Flexible Products Suit your needs">
            <div class="carousel-overlay"></div>
            <div class="carousel-caption">
                <div class="slide-text-bg1"><h2>Flexible Products</h2></div>
                <div class="slide-text-bg2"><h1>Suit your needs</h1></div>
                <div class="slide-text-bg3">
                    <p>Comprehensive solutions with optional additives to make your industrial processes versatile, cost-effective, and sustainable.</p>
                </div>
                <a href="contact.php" class="carousel-btn">Inquire Now</a>
            </div>
        </div>
    </div>

    <!-- Slider Arrows -->
    <button class="carousel-arrow carousel-prev" aria-label="Previous Slide"><i class="fa fa-chevron-left"></i></button>
    <button class="carousel-arrow carousel-next" aria-label="Next Slide"><i class="fa fa-chevron-right"></i></button>

    <!-- Slider Dots -->
    <div class="carousel-dots">
        <button class="carousel-dot active" aria-label="Slide 1"></button>
        <button class="carousel-dot" aria-label="Slide 2"></button>
        <button class="carousel-dot" aria-label="Slide 3"></button>
        <button class="carousel-dot" aria-label="Slide 4"></button>
    </div>
</section>

<!-- Services Section (Core Innovations with Floating Circular Badges) -->
<section class="service-section">
    <div class="container">
        <div class="section_heading_title">
            <h2>Our Core Innovations</h2>
            <p>Advancing chemical technology with cost-effective, eco-conscious, and high-efficiency formulations.</p>
        </div>

        <div class="services-grid">
            <!-- Service 1 -->
            <div class="service-card">
                <div class="service-card-badge">
                    <img src="images/service-1.jpg" alt="Denim Discharge">
                </div>
                <div class="service-content">
                    <h3><a href="divisions.php#denim">Denim Discharge</a></h3>
                    <p>For the first time in the world, a denim discharge technology with high stability and print paste pot life of more than a month. Cost saving process without the need for steaming the fabric. Printing paste can be customized for the degree of discharge, sharpness, and penetration as desired.</p>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="service-card">
                <div class="service-card-badge">
                    <img src="images/service-2.jpg" alt="Pigment prints that feel like reactive">
                </div>
                <div class="service-content">
                    <h3><a href="divisions.php#textile-printing">Pigment prints that feel like reactive</a></h3>
                    <p>Save energy, time, water and money by adopting our extremely soft and bright pigment printing system that will give results just like it was printed with reactive dyes. Technology that is cost saving matched with quick production, greatly reduces pollution.</p>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="service-card">
                <div class="service-card-badge">
                    <img src="images/service-3.jpg" alt="Pigment Dispersions">
                </div>
                <div class="service-content">
                    <h3><a href="divisions.php#pigment-dispersions">Pigment Dispersions</a></h3>
                    <p>The Laser TP (I) series is our premier range of NPE and VOC free surfactant-based aqueous dispersions of fluorescent and regular pigments. They yield maximum colour strength and economic value due to their excellent resistance to flocculation in highly filled systems.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio / Division Section -->
<section class="portfolio-section">
    <div class="container">
        <div class="section_heading_title" style="text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; margin-bottom: 35px;">
            <h1 style="text-align: center; display: inline-block;">Specialised Divisions</h1>
            <h5 style="text-align: center; margin: 0 auto; max-width: 700px;">Explore our wide spectrum of applications from world-class textiles to fine art supplies.</h5>
        </div>

        <div class="portfolio-grid">
            <!-- Item 1 -->
            <div class="portfolio-card">
                <div class="portfolio-media">
                    <img src="images/portfolio-1.jpg" alt="Textile Printing">
                    <div class="portfolio-overlay">
                        <h4>Textile Printing</h4>
                        <p>Fuel the world fashion with innovative effects, practical technology and environmentally friendly products for your bulk requirements.</p>
                        <a href="divisions.php#textile-printing"><i class="fa fa-chevron-circle-right fa-lg"></i></a>
                    </div>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="portfolio-card">
                <div class="portfolio-media">
                    <img src="images/portfolio-2.jpg" alt="Technical Textiles">
                    <div class="portfolio-overlay">
                        <h4>Technical Textiles</h4>
                        <p>Flame retardants, Water Proofing, Blackout coatings, Digital Canvas, Bonding Adhesives, Moisture Management, and Medical Textiles.</p>
                        <a href="divisions.php#technical-textiles"><i class="fa fa-chevron-circle-right fa-lg"></i></a>
                    </div>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="portfolio-card">
                <div class="portfolio-media">
                    <img src="images/portfolio-3.jpg" alt="Garments">
                    <div class="portfolio-overlay">
                        <h4>Garments</h4>
                        <p>Vertically integrated in textiles, Electron can take fashion from research to retail market within days. Technologically superior finishes.</p>
                        <a href="divisions.php#garments"><i class="fa fa-chevron-circle-right fa-lg"></i></a>
                    </div>
                </div>
            </div>

            <!-- Item 4 -->
            <div class="portfolio-card">
                <div class="portfolio-media">
                    <img src="images/portfolio-4.jpg" alt="Colours and Art Supplies">
                    <div class="portfolio-overlay">
                        <h4>Colours &amp; Art Supplies</h4>
                        <p>Holi colours to fill your life with joy or acrylic artist colours. From poster, glitter, glass colours to craft glue under Magic Colours. Proudly Make in India.</p>
                        <a href="divisions.php#artist-colours"><i class="fa fa-chevron-circle-right fa-lg"></i></a>
                    </div>
                </div>
            </div>

            <!-- Item 5 (Duplicate 1) -->
            <div class="portfolio-card">
                <div class="portfolio-media">
                    <img src="images/portfolio-1.jpg" alt="Textile Printing">
                    <div class="portfolio-overlay">
                        <h4>Textile Printing</h4>
                        <p>Fuel the world fashion with innovative effects, practical technology and environmentally friendly products for your bulk requirements.</p>
                        <a href="divisions.php#textile-printing"><i class="fa fa-chevron-circle-right fa-lg"></i></a>
                    </div>
                </div>
            </div>

            <!-- Item 6 (Duplicate 2) -->
            <div class="portfolio-card">
                <div class="portfolio-media">
                    <img src="images/portfolio-2.jpg" alt="Technical Textiles">
                    <div class="portfolio-overlay">
                        <h4>Technical Textiles</h4>
                        <p>Flame retardants, Water Proofing, Blackout coatings, Digital Canvas, Bonding Adhesives, Moisture Management, and Medical Textiles.</p>
                        <a href="divisions.php#technical-textiles"><i class="fa fa-chevron-circle-right fa-lg"></i></a>
                    </div>
                </div>
            </div>

            <!-- Item 7 (Duplicate 3) -->
            <div class="portfolio-card">
                <div class="portfolio-media">
                    <img src="images/portfolio-3.jpg" alt="Garments">
                    <div class="portfolio-overlay">
                        <h4>Garments</h4>
                        <p>Vertically integrated in textiles, Electron can take fashion from research to retail market within days. Technologically superior finishes.</p>
                        <a href="divisions.php#garments"><i class="fa fa-chevron-circle-right fa-lg"></i></a>
                    </div>
                </div>
            </div>

            <!-- Item 8 (Duplicate 4) -->
            <div class="portfolio-card">
                <div class="portfolio-media">
                    <img src="images/portfolio-4.jpg" alt="Colours and Art Supplies">
                    <div class="portfolio-overlay">
                        <h4>Colours &amp; Art Supplies</h4>
                        <p>Holi colours to fill your life with joy or acrylic artist colours. From poster, glitter, glass colours to craft glue under Magic Colours. Proudly Make in India.</p>
                        <a href="divisions.php#artist-colours"><i class="fa fa-chevron-circle-right fa-lg"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Company Legacy & Highlights -->
<section class="intro-section">
    <div class="container">
        <div class="intro-grid">
            <div class="intro-text">
                <h2>Leader In Indian Chemical Innovations</h2>
                <p>Since our inception in 1976 under the visionary leadership of <strong>Mr. Anil S. Patel</strong>, Electron Group has carved an indelible niche in Speciality Binders, Printing Inks, and Eco-friendly Bio-degradable Speciality Chemicals.</p>
                <p>As a member of SGIA (U.S.A.), we remain continuously aligned with global technological breakthroughs, ensuring our customers benefit from state-of-the-art formulations with clear application guidelines and prompt technical service.</p>
                <a href="about.php" class="btn btn-primary" style="margin-top: 10px;">Read Company History</a>
            </div>

            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-number">1976</div>
                    <div class="stat-label">Inception Year</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">6000+</div>
                    <div class="stat-label">M.T. Annual Output</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Years of Research</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Make in India</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
