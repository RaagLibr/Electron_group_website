<?php
$page_title = 'Checkout - Sample Request & Order Finalization';
$current_page = 'shop';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Checkout</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="shop.php">Shop</a>
            <span>/</span>
            <a href="checkout.php" class="active">Checkout</a>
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
                    <a href="shop.php" class="subpage-nav-btn"><i class="fa fa-th"></i> All Products</a>
                    <a href="cart.php" class="subpage-nav-btn"><i class="fa fa-shopping-cart"></i> Cart</a>
                    <a href="checkout.php" class="subpage-nav-btn active"><i class="fa fa-credit-card"></i> Checkout</a>
                    <a href="my-account.php" class="subpage-nav-btn"><i class="fa fa-user"></i> My Account</a>
                </div>

                <div class="article-body">
                    <h2>Sample Dispatch &amp; Industrial Order Checkout</h2>
                    <p style="font-size: 15px; color: #475569; margin-bottom: 25px;">
                        Provide your facility delivery address, company GST details, and preferred dispatch method. Our logistics division handles both domestic transport across India and international seafreight / airfreight.
                    </p>

                    <!-- Order Form -->
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 28px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                        <h3 style="color: #080d63; font-size: 19px; margin-top: 0; margin-bottom: 20px;">Billing &amp; Delivery Information</h3>
                        <form method="post" action="contact.php">
                            <input type="hidden" name="action" value="contact_submit">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                                <div>
                                    <label style="display: block; font-size: 13.5px; font-weight: 500; margin-bottom: 6px;">Company / Mill Name *</label>
                                    <input type="text" name="company" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 13.5px; font-weight: 500; margin-bottom: 6px;">Contact Person *</label>
                                    <input type="text" name="first_name" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                                <div>
                                    <label style="display: block; font-size: 13.5px; font-weight: 500; margin-bottom: 6px;">Official Email *</label>
                                    <input type="email" name="email" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 13.5px; font-weight: 500; margin-bottom: 6px;">Phone / WhatsApp *</label>
                                    <input type="tel" name="phone" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
                                </div>
                            </div>

                            <div style="margin-bottom: 16px;">
                                <label style="display: block; font-size: 13.5px; font-weight: 500; margin-bottom: 6px;">Delivery / Port Address *</label>
                                <textarea name="message" rows="3" required placeholder="Factory or warehouse address, City, State, Country, Postal Code..." style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px; resize: vertical;"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary" style="padding: 12px 26px; font-size: 14.5px; font-weight: 600; background: #080d63; color: #ffffff; border: none; border-radius: 4px; cursor: pointer;">
                                Submit Order &amp; Request Proforma Invoice &rarr;
                            </button>
                        </form>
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
