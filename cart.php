<?php
$page_title = 'Cart - Electron Group Online Store';
$current_page = 'shop';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Shopping Cart</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="shop.php">Shop</a>
            <span>/</span>
            <a href="cart.php" class="active">Cart</a>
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
                    <a href="cart.php" class="subpage-nav-btn active"><i class="fa fa-shopping-cart"></i> Cart</a>
                    <a href="checkout.php" class="subpage-nav-btn"><i class="fa fa-credit-card"></i> Checkout</a>
                    <a href="my-account.php" class="subpage-nav-btn"><i class="fa fa-user"></i> My Account</a>
                </div>

                <div class="article-body">
                    <h2>Your Sample &amp; Order Inquiry Cart</h2>
                    <p style="font-size: 15px; color: #475569; margin-bottom: 25px;">
                        Review your selected chemical formulations, sample request kits, and batch inquiries before submitting for technical processing and shipping quote.
                    </p>

                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 40px; text-align: center; margin: 30px 0;">
                        <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(8, 13, 99, 0.08); color: #080d63; display: flex; align-items: center; justify-content: center; font-size: 30px; margin: 0 auto 18px auto;">
                            <i class="fa fa-shopping-cart"></i>
                        </div>
                        <h3 style="color: #080d63; margin: 0 0 8px 0; font-size: 20px;">Your Cart is Currently Empty</h3>
                        <p style="color: #64748b; font-size: 14.5px; max-width: 500px; margin: 0 auto 20px auto; line-height: 1.6;">
                            Explore our product catalog to request formulation samples, Technical Data Sheets (TDS), or bulk pricing quotations.
                        </p>
                        <a href="shop.php" class="btn btn-primary" style="padding: 11px 24px; font-size: 14px; text-decoration: none; border-radius: 4px; display: inline-block;">Browse Product Catalog &rarr;</a>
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
