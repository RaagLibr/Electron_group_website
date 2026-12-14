<?php
/**
 * Electron Group - Configuration & Site Metadata
 */

// Site Information
define('SITE_NAME', 'Electron Group');
define('SITE_TAGLINE', 'Our chemistry works for you with sustainable innovations');
define('COMPANY_NAME', 'Electron Colour Chem Pvt. Ltd.');
define('COMPANY_LLP', 'Electron Chemicalls LLP');
define('PHONE_NUMBER', '+91 99200 77766');
define('EMAIL_ADDRESS', 'info@electrongroup.com');
define('WEBSITE_URL', 'https://electrongroup.com');

// Address Information
define('HQ_ADDRESS', '230, New Apollo Estate, Mogra Lane, Andheri (E), Mumbai - 400069, Maharashtra, India');
define('GUJARAT_ADDRESS_1', '1/2, Hari Om Estate, Bh. Mony Hotel, Nr. Budhalal Tobacco, Narol Isanpur Road, Isanpur, Ahmedabad - 382443, Gujarat, India');
define('GUJARAT_ADDRESS_2', '167, Behind Kozi Hotel, Nr. Ranipur Patia, Narol Sarkhej Highway, Ahmedabad - 382405, Gujarat, India');

// Social Links
$social_links = [
    'facebook' => 'https://www.facebook.com/profile.php?id=61552290184769',
    'linkedin' => 'https://www.linkedin.com/in/electron-mumbai-745946298/',
    'youtube'  => 'https://www.youtube.com/@user-gf4se8zm7i',
    'twitter'  => '#'
];

// Helper to determine active menu item
function is_active($page_name, $current_page) {
    return ($page_name === $current_page) ? 'active' : '';
}
?>