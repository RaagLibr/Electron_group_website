<?php
$page_title = 'Contact';
$current_page = 'contact';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="contact.php" class="active">Contact</a>
        </div>
    </div>
</div>

<!-- Main Contact Section -->
<section class="page-content-section">
    <div class="container">
        <div class="page-layout-grid">
            <!-- Main Content Area -->
            <article class="main-article">
                <div class="article-hero-img">
                    <img src="images/cloned/contact.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2023/12/contact.jpg';" alt="Contact Electron Group">
                </div>

                <div class="article-body">
                    <h2>Our Registered Offices &amp; Facilities</h2>
                    <p>Have an inquiry about our products, technical consultation, or bulk orders? Connect with our technical teams at any of our primary locations:</p>

                    <!-- Location Cards Grid -->
                    <div class="contact-locations-grid">
                        <!-- Mumbai HQ -->
                        <div class="location-card">
                            <h4><i class="fa fa-building"></i> Head Office - Mumbai</h4>
                            <p><strong>ELECTRON COLOUR CHEM PVT. LTD.</strong><br>
                            230, New Apollo Estate, Mogra Lane,<br>
                            Andheri (E), Mumbai – 400069, Maharashtra, India</p>
                            <p><i class="fa fa-phone"></i> <strong>Phone:</strong> +91 99200 77766<br>
                            <i class="fa fa-envelope"></i> <strong>Email:</strong> info@electrongroup.com<br>
                            <i class="fa-brands fa-whatsapp"></i> <strong>WhatsApp:</strong> +91 90760 31101</p>
                        </div>

                        <!-- Ahmedabad 1 -->
                        <div class="location-card">
                            <h4><i class="fa fa-industry"></i> Plant 1 - Ahmedabad</h4>
                            <p><strong>MAGIC CREATION PVT. LTD.</strong><br>
                            1 / 2, Hari Om Estate, Bh. Mony Hotel,<br>
                            Nr. Budhalal Tobacco, Narol Isanpur Road,<br>
                            Isanpur, Ahmedabad – 382443, Gujarat, India</p>
                            <p><i class="fa fa-envelope"></i> <strong>Inquiries:</strong> info@electrongroup.com</p>
                        </div>

                        <!-- Ahmedabad 2 -->
                        <div class="location-card" style="grid-column: span 2;">
                            <h4><i class="fa fa-industry"></i> Plant 2 - Ahmedabad</h4>
                            <p><strong>THE MAGIC PRINT</strong><br>
                            167, Behind Kozi Hotel, Nr. Ranipur Patia, Narol Sarkhej Highway, Ahmedabad – 382405, Gujarat, India</p>
                        </div>
                    </div>

                    <!-- Direct Send Form -->
                    <h3>Send Us A Detailed Message</h3>
                    <?php if (!empty($form_message)): ?>
                        <div class="alert alert-<?php echo ($form_status === 'success') ? 'success' : 'danger'; ?>">
                            <?php echo $form_message; ?>
                        </div>
                    <?php endif; ?>

                    <form action="contact.php" method="POST" class="sidebar-contact-form" style="background:#fcfcfc; padding:25px; border:1px solid #eaeaea; border-radius:3px;">
                        <input type="hidden" name="action" value="contact_submit">

                        <div class="form-group-row">
                            <div class="form-group">
                                <label for="c_first_name">First Name <span class="req">*</span></label>
                                <input type="text" id="c_first_name" name="first_name" class="form-control" required placeholder="First Name">
                            </div>
                            <div class="form-group">
                                <label for="c_last_name">Last Name</label>
                                <input type="text" id="c_last_name" name="last_name" class="form-control" placeholder="Last Name">
                            </div>
                        </div>

                        <div class="form-group-row">
                            <div class="form-group">
                                <label for="c_email">Email Address <span class="req">*</span></label>
                                <input type="email" id="c_email" name="email" class="form-control" required placeholder="name@company.com">
                            </div>
                            <div class="form-group">
                                <label for="c_phone">Phone / Mobile</label>
                                <input type="tel" id="c_phone" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX">
                            </div>
                        </div>

                        <div class="form-group-row">
                            <div class="form-group">
                                <label for="c_whatsapp">WhatsApp Number</label>
                                <input type="tel" id="c_whatsapp" name="whatsapp" class="form-control" placeholder="+91 XXXXX XXXXX">
                            </div>
                            <div class="form-group">
                                <label for="c_country">Country / Region</label>
                                <input type="text" id="c_country" name="country" class="form-control" placeholder="Country">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="c_comment">Your Detailed Requirement / Message</label>
                            <textarea id="c_comment" name="comment" class="form-control" rows="5" placeholder="Specify your desired product category, volume, or application..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="padding:12px 35px; font-size:15px;">Send Message</button>
                    </form>

                    <!-- Interactive Google Map -->
                    <h3 style="margin-top:35px;">Location Map</h3>
                    <div class="map-container">
                        <iframe title="Electron Group Mumbai Location" src="https://maps.google.com/maps?q=New%20Apollo%20Estate,%20Mogra%20Lane,%20Andheri%20East,%20Mumbai&t=&z=15&ie=UTF8&iwloc=&output=embed" loading="lazy"></iframe>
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
