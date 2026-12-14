<?php
$page_title = 'My Account - Electron Group Client Portal';
$current_page = 'shop';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>My Account</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="shop.php">Shop</a>
            <span>/</span>
            <a href="my-account.php" class="active">My Account</a>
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
                    <a href="checkout.php" class="subpage-nav-btn"><i class="fa fa-credit-card"></i> Checkout</a>
                    <a href="my-account.php" class="subpage-nav-btn active"><i class="fa fa-user"></i> My Account</a>
                </div>

                <div class="article-body">
                    <h2>Client Portal &amp; Account Sign-In</h2>
                    <p style="font-size: 15px; color: #475569; margin-bottom: 25px;">
                        Access your client portal to track active chemical dispatches, download historical batch Certificates of Analysis (CoA), and review custom formulation agreements.
                    </p>

                    <!-- Login & Registration Dual Forms -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin: 30px 0;">
                        <!-- Login Box -->
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 26px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                            <h3 style="color: #080d63; font-size: 18px; margin-top: 0; margin-bottom: 16px;">Sign In</h3>
                            <form method="post" action="my-account.php">
                                <div style="margin-bottom: 14px;">
                                    <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 5px;">Username or Email *</label>
                                    <input type="text" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
                                </div>
                                <div style="margin-bottom: 16px;">
                                    <label style="display: block; font-size: 13px; font-weight: 500; margin-bottom: 5px;">Password *</label>
                                    <input type="password" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
                                </div>
                                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px; font-size: 14px; background: #080d63; color: #ffffff; border: none; border-radius: 4px; cursor: pointer;">
                                    Sign In to Portal
                                </button>
                            </form>
                        </div>

                        <!-- Register Box -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 26px;">
                            <h3 style="color: #080d63; font-size: 18px; margin-top: 0; margin-bottom: 16px;">Register New Business Account</h3>
                            <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-bottom: 18px;">
                                Registered corporate buyers gain access to wholesale industrial pricing, direct TDS/SDS technical downloads, and scheduled freight status.
                            </p>
                            <a href="contact.php?inquiry=Client+Registration" class="btn btn-outline" style="display: block; text-align: center; padding: 10px; font-size: 14px; border: 1px solid #080d63; color: #080d63; text-decoration: none; border-radius: 4px; font-weight: 500;">
                                Apply for Commercial Client Account &rarr;
                            </a>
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
