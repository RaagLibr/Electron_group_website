<?php
/**
 * Reusable Sidebar Inquiry Form Component
 */
?>
<div class="sidebar-section">
    <div class="sidebar-widget">
        <h3 class="sidebar-widget-title">Quick Inquiry</h3>

        <?php if (!empty($form_message)): ?>
            <div class="alert alert-<?php echo ($form_status === 'success') ? 'success' : 'danger'; ?>">
                <?php echo $form_message; ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="POST" class="sidebar-contact-form">
            <input type="hidden" name="action" value="contact_submit">
            
            <div class="form-group-row">
                <div class="form-group">
                    <label for="side_first_name">First Name <span class="req">*</span></label>
                    <input type="text" id="side_first_name" name="first_name" class="form-control" required placeholder="First Name">
                </div>
                <div class="form-group">
                    <label for="side_last_name">Last Name</label>
                    <input type="text" id="side_last_name" name="last_name" class="form-control" placeholder="Last Name">
                </div>
            </div>

            <div class="form-group">
                <label for="side_email">Email <span class="req">*</span></label>
                <input type="email" id="side_email" name="email" class="form-control" required placeholder="name@example.com">
            </div>

            <div class="form-group">
                <label for="side_phone">Mobile Number</label>
                <input type="tel" id="side_phone" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX">
            </div>

            <div class="form-group">
                <label for="side_whatsapp">WhatsApp Number</label>
                <input type="tel" id="side_whatsapp" name="whatsapp" class="form-control" placeholder="+91 XXXXX XXXXX">
            </div>

            <div class="form-group">
                <label for="side_country">Country</label>
                <input type="text" id="side_country" name="country" class="form-control" placeholder="Your Country">
            </div>

            <div class="form-group">
                <label for="side_comment">Requirement / Comment</label>
                <textarea id="side_comment" name="comment" class="form-control" rows="4" placeholder="How can our chemistry help you?"></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Submit Inquiry</button>
        </form>
    </div>

    <!-- Direct Contact Box -->
    <div class="sidebar-widget contact-box-widget">
        <h3 class="sidebar-widget-title">Get In Touch</h3>
        <p class="sidebar-desc">Need immediate technical assistance or product guidance?</p>
        <ul class="sidebar-contact-list">
            <li><i class="fa fa-phone"></i> <strong>Call:</strong> +91 99200 77766</li>
            <li><i class="fa fa-envelope"></i> <strong>Email:</strong> info@electrongroup.com</li>
            <li><i class="fa-brands fa-whatsapp"></i> <strong>WhatsApp:</strong> +91 90760 31101</li>
            <li><i class="fa fa-clock"></i> <strong>Hours:</strong> Mon - Sat: 9:30 AM - 6:30 PM</li>
        </ul>
    </div>
</div>
