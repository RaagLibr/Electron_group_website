<?php
$page_title = 'Video Demonstrations & Factory Walkthroughs - Electron Group';
$current_page = 'news';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Title Banner -->
<div class="page-title-banner">
    <div class="container">
        <h1>Video Demonstrations</h1>
        <div class="breadcrumbs">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="news.php">News &amp; Media</a>
            <span>/</span>
            <a href="videos.php" class="active">Videos</a>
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
                    <a href="news.php" class="subpage-nav-btn"><i class="fa fa-newspaper"></i> All News</a>
                    <a href="media-center.php" class="subpage-nav-btn"><i class="fa fa-photo-video"></i> Media Center</a>
                    <a href="research.php" class="subpage-nav-btn"><i class="fa fa-flask"></i> Research</a>
                    <a href="tutorials.php" class="subpage-nav-btn"><i class="fa fa-chalkboard-teacher"></i> Tutorials</a>
                    <a href="videos.php" class="subpage-nav-btn active"><i class="fa fa-video"></i> Videos</a>
                </div>

                <div class="article-hero-img">
                    <img src="images/cloned/Innovation.jpg" onerror="this.onerror=null; this.src='https://electrongroup.com/wp-content/uploads/2023/12/Innovation.jpg';" alt="Videos - Electron Group">
                </div>

                <div class="article-body">
                    <h2>Live Demonstrations, Machine Trials &amp; Technology Showcases</h2>
                    <p style="font-size: 16px; color: #334155; line-height: 1.7; font-weight: 500;">
                        Watch our specialty chemical formulations in action across rotary print lines, direct-to-garment machines, and high-efficiency denim wash tunnels.
                    </p>

                    <!-- Video Grid -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 22px; margin: 25px 0 35px 0;">
                        <!-- Video Card 1 -->
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.04);">
                            <div style="position: relative; height: 180px; background: #080d63; display: flex; align-items: center; justify-content: center; color: #ffffff;">
                                <img src="images/service-1.jpg" alt="Denim Discharge Demo" style="position: absolute; width: 100%; height: 100%; object-fit: cover; opacity: 0.5;">
                                <a href="https://www.youtube.com/@user-gf4se8zm7i" target="_blank" style="position: relative; z-index: 2; width: 56px; height: 56px; border-radius: 50%; background: #e11d48; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 22px; text-decoration: none; box-shadow: 0 4px 14px rgba(0,0,0,0.4);">
                                    <i class="fa fa-play" style="margin-left: 3px;"></i>
                                </a>
                            </div>
                            <div style="padding: 18px;">
                                <h4 style="margin: 0 0 8px 0; color: #080d63; font-size: 16.5px;">Steam-Free Denim Discharge Demonstration</h4>
                                <p style="margin: 0; font-size: 13.5px; color: #555; line-height: 1.6;">Full walkthrough showing paste preparation, printing on dark indigo denim, and heat-curing with zero steam.</p>
                            </div>
                        </div>

                        <!-- Video Card 2 -->
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.04);">
                            <div style="position: relative; height: 180px; background: #080d63; display: flex; align-items: center; justify-content: center; color: #ffffff;">
                                <img src="images/service-3.jpg" alt="Laser TP Dispersion Demo" style="position: absolute; width: 100%; height: 100%; object-fit: cover; opacity: 0.5;">
                                <a href="https://www.youtube.com/@user-gf4se8zm7i" target="_blank" style="position: relative; z-index: 2; width: 56px; height: 56px; border-radius: 50%; background: #e11d48; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 22px; text-decoration: none; box-shadow: 0 4px 14px rgba(0,0,0,0.4);">
                                    <i class="fa fa-play" style="margin-left: 3px;"></i>
                                </a>
                            </div>
                            <div style="padding: 18px;">
                                <h4 style="margin: 0 0 8px 0; color: #080d63; font-size: 16.5px;">High-Shear Pigment Milling &amp; Dispersions</h4>
                                <p style="margin: 0; font-size: 13.5px; color: #555; line-height: 1.6;">Inside look into our automated pigment dispersion reactors and continuous quality testing laboratory.</p>
                            </div>
                        </div>
                    </div>

                    <div style="background: #f1f5f9; border-left: 4px solid #080d63; padding: 20px 24px; border-radius: 0 6px 6px 0;">
                        <h4 style="margin: 0 0 8px 0; color: #080d63; font-size: 17px;">Subscribe to Electron Group on YouTube</h4>
                        <p style="margin: 0 0 12px 0; font-size: 14px; color: #475569;">Visit our official channel for real-time video releases, tutorials, and machinery reviews.</p>
                        <a href="https://www.youtube.com/@user-gf4se8zm7i" target="_blank" class="btn btn-primary" style="background: #e11d48; color: #ffffff; padding: 9px 18px; font-size: 13.5px; display: inline-block; text-decoration: none; border-radius: 4px;"><i class="fa-brands fa-youtube"></i> Visit Official YouTube Channel &rarr;</a>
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
