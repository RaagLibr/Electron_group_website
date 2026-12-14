<?php
/**
 * Electron Group - Site Footer
 */
?>
<!-- Footer Section -->
<footer class="footer_section">
    <!-- Footer Social Bar -->
    <div class="footer-social-area">
        <div class="container">
            <ul class="footer-social-icons">
                <li><a href="<?php echo $social_links['twitter']; ?>" title="Twitter"><i class="fa-brands fa-x-twitter"></i></a></li>
                <li><a href="<?php echo $social_links['facebook']; ?>" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                <li><a href="<?php echo $social_links['linkedin']; ?>" target="_blank" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a></li>
                <li><a href="<?php echo $social_links['youtube']; ?>" target="_blank" title="YouTube"><i class="fa-brands fa-youtube"></i></a></li>
            </ul>
        </div>
    </div>

    <!-- Footer Widgets -->
    <div class="container">
        <div class="footer-widgets-grid">
            <!-- Widget 1: Search & About -->
            <div class="footer-widget">
                <h4 class="widget-title">Search Site</h4>
                <form method="get" action="shop.php" class="search-widget-form">
                    <input type="text" name="s" class="search_widget_input" placeholder="Search products, solutions..." required>
                    <button type="submit" class="search_btn"><i class="fa fa-search"></i> Search</button>
                </form>
                <div class="widget-about">
                    <p>Established in 1976, Electron Group is an industry leader in Speciality Binders, Printing Inks, and Sustainable Chemical Formulations for global clients.</p>
                </div>
            </div>

            <!-- Widget 2: Quick Links -->
            <div class="footer-widget">
                <h4 class="widget-title">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="index.php"><i class="fa fa-angle-right"></i> Home</a></li>
                    <li><a href="about.php"><i class="fa fa-angle-right"></i> About Us</a></li>
                    <li><a href="divisions.php"><i class="fa fa-angle-right"></i> Products &amp; Solutions</a></li>
                    <li><a href="sustainability.php"><i class="fa fa-angle-right"></i> Sustainability</a></li>
                    <li><a href="career.php"><i class="fa fa-angle-right"></i> Careers</a></li>
                    <li><a href="contact.php"><i class="fa fa-angle-right"></i> Contact Us</a></li>
                </ul>
            </div>

            <!-- Widget 3: Key Divisions -->
            <div class="footer-widget">
                <h4 class="widget-title">Key Divisions</h4>
                <ul class="footer-links">
                    <li><a href="product-finder.php"><i class="fa fa-angle-right"></i> Product Finder</a></li>
                    <li><a href="textile-chemicals.php"><i class="fa fa-angle-right"></i> Textile Chemicals</a></li>
                    <li><a href="technical-textiles.php"><i class="fa fa-angle-right"></i> Technical Textiles</a></li>
                    <li><a href="digital-printing.php"><i class="fa fa-angle-right"></i> Digital Printing (DTG)</a></li>
                    <li><a href="denim-garment-treatments.php"><i class="fa fa-angle-right"></i> Denim &amp; Garments</a></li>
                    <li><a href="construction-chemicals.php"><i class="fa fa-angle-right"></i> Construction Chemicals</a></li>
                </ul>
            </div>

            <!-- Widget 4: Contact Info -->
            <div class="footer-widget">
                <h4 class="widget-title">Headquarters</h4>
                <ul class="footer-contact-details">
                    <li>
                        <i class="fa fa-map-marker-alt"></i>
                        <span><?php echo HQ_ADDRESS; ?></span>
                    </li>
                    <li>
                        <i class="fa fa-phone"></i>
                        <span><a href="tel:+919920077766"><?php echo PHONE_NUMBER; ?></a></span>
                    </li>
                    <li>
                        <i class="fa fa-envelope"></i>
                        <span><a href="mailto:<?php echo EMAIL_ADDRESS; ?>"><?php echo EMAIL_ADDRESS; ?></a></span>
                    </li>
                    <li>
                        <i class="fa fa-globe"></i>
                        <span>www.electrongroup.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-copyright">
            <p>Copyright &copy; <?php echo date('Y'); ?> - <strong><?php echo COMPANY_NAME; ?></strong>. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<!-- Back to top button -->
<button class="back-to-top" id="backToTop" title="Go to top"><i class="fa fa-chevron-up"></i></button>

<!-- Main JS -->
<script src="js/main.js"></script>
</body>
</html>
