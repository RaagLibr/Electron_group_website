# Electron Group (electrongroup.com) - Full Website Sitemap & Menu Structure

This document outlines the complete architectural sitemap, menu hierarchy, and page cloning roadmap for the entire WordPress website located at [electrongroup.com](https://electrongroup.com).

---

## 1. Primary Navigation Menu Hierarchy

```
├── 1.0 Home (/)
│
├── 2.0 About (/about/)
│   ├── 2.1 Our Expertise (Flyout Submenu)
│   │   ├── 2.1.1 Product Safety (/about/expertise/product-safety/)
│   │   ├── 2.1.2 Technical Service (/about/expertise/technical-service/)
│   │   ├── 2.1.3 Effects Advise (/about/expertise/effects-advise/)
│   │   ├── 2.1.4 Customer Service (/about/expertise/customer-service/)
│   │   └── 2.1.5 Environmental Impact (/about/expertise/environmental-impact/)
│   ├── 2.2 Corporate Social Responsibility (/about/responsibility/)
│   ├── 2.3 Electron Charitable Trust (/about/trust/)
│   ├── 2.4 Innovation (/about/innovation/)
│   ├── 2.5 Locations (/about/locations/)
│   ├── 2.6 Management Board (/about/management/)
│   ├── 2.7 Mission & Vision (/about/mission-vision/)
│   ├── 2.8 Our History (/about/history/)
│   └── 2.9 Our Team (/about/team/)
│
├── 3.0 Products & Solutions (/products/)
│   ├── 3.1 Product Finder (/product-finder/)
│   ├── 3.2 Textile Chemicals (Flyout Submenu) (/divisions/textile-chemicals/)
│   │   ├── 3.2.1 Technical Textiles (/divisions/technical-textiles/)
│   │   ├── 3.2.2 Home Textiles (/divisions/home-textiles/)
│   │   ├── 3.2.3 Textile Printing (/divisions/textile-printing/)
│   │   ├── 3.2.4 Textile Finishing (/divisions/textile-finishing/)
│   │   └── 3.2.5 Textile Processing (/divisions/textile-processing/)
│   ├── 3.3 Digital Printing (DTG) (/divisions/digital-printing/)
│   ├── 3.4 Artist Colours and Supplies (/divisions/artist-colours/)
│   ├── 3.5 Construction Chemicals (/divisions/construction-chemicals/)
│   ├── 3.6 Cosmetics and hygeinics (/divisions/cosmetics-hygienics/)
│   ├── 3.7 Denim and Garment Treatments (/divisions/denim-garments/)
│   ├── 3.8 Fabric Processing (/divisions/fabric-processing/)
│   ├── 3.9 Household Care (/divisions/household-care/)
│   ├── 3.10 Laundry Chemicals (/divisions/laundry-chemicals/)
│   ├── 3.11 Garments (/divisions/garments/)
│   ├── 3.12 Paints and Plaster (/divisions/paints-plaster/)
│   ├── 3.13 Paper and Packaging (/divisions/paper-packaging/)
│   ├── 3.14 Crop Care (/divisions/crop-care/)
│   └── 3.15 Other Activities (/divisions/other-activities/)
│
├── 4.0 Career (/career/)
│   ├── 4.1 Company Culture & Workplace Values
│   ├── 4.2 Current Openings / Job Roles
│   └── 4.3 Resume Submission & Application Form
│
├── 5.0 Sustainability (/sustainability/) -> sustainability.php
│   ├── 5.1 Sustainability Overview -> sustainability.php
│   ├── 5.2 Policy Guidelines -> policy-guidelines.php
│   ├── 5.3 Goals -> goals.php
│   ├── 5.4 Social Responsibility -> social-responsibility.php
│   ├── 5.5 Compliance -> compliance.php
│   └── 5.6 Sustainability Report -> sustainability-report.php
│
├── 6.0 News & Media (/news-media/) -> news-media.php
│   ├── 6.1 News & Media Overview -> news-media.php
│   ├── 6.2 News Articles & Press -> news.php
│   ├── 6.3 Media Center & Assets -> media-center.php
│   ├── 6.4 Research Papers & Whitepapers -> research.php
│   ├── 6.5 Technical Tutorials & Recipes -> tutorials.php
│   └── 6.6 Video Demonstrations -> videos.php
│
├── 7.0 Contact (/contact/)
│   ├── 7.1 Corporate Headquarters (Mumbai, Maharashtra)
│   ├── 7.2 Manufacturing Plants (Ahmedabad Units 1 & 2, Gujarat)
│   ├── 7.3 Direct Technical & Business Inquiry Form
│   └── 7.4 Global Representative Contacts
│
└── 8.0 Shop (WooCommerce Catalog) (/shop/)
    ├── 8.1 Product Catalog Grid & Category Filters
    ├── 8.2 Product Detail View (TDS/MSDS Inquiries)
    ├── 8.3 Cart (/cart/)
    ├── 8.4 Checkout (/checkout/)
    └── 8.5 My Account (/my-account/)
```

---

## 2. Top Header Utility Bar & Footer Sitemap

### 2.1 Top Header Utility Bar
- **Direct Phone Contact:** `+91 99200 77766`
- **Official Inquiries Email:** `info@electrongroup.com`
- **Branding:** Electron Group Logo linking to `/index.php`

### 2.2 Global Footer Sitemap

```
├── Column 1: Site Search & Overview
│   ├── Search Site Form (GET /shop.php?s=...)
│   └── Company Bio (Established 1976, leading specialty binders & sustainable chemical innovations)
│
├── Column 2: Quick Links
│   ├── Home (index.php)
│   ├── About Us (about.php)
│   ├── Products & Solutions (divisions.php)
│   ├── Sustainability (sustainability.php)
│   ├── Careers (career.php)
│   └── Contact Us (contact.php)
│
├── Column 3: Key Divisions
│   ├── Product Finder (product-finder.php)
│   ├── Textile Chemicals (textile-chemicals.php)
│   ├── Technical Textiles (technical-textiles.php)
│   ├── Digital Printing DTG (digital-printing.php)
│   ├── Denim & Garments (denim-garment-treatments.php)
│   └── Construction Chemicals (construction-chemicals.php)
│
├── Column 4: Contact & Facilities
│   ├── Mumbai HQ Address & Tel/Email
│   ├── Ahmedabad Manufacturing Facility 1
│   └── Ahmedabad Manufacturing Facility 2
│
└── Bottom Sub-footer
    ├── Copyright Notice © 2026 Electron Colour Chem Pvt. Ltd.
    └── Social Channels:
        ├── X (Twitter)
        ├── Facebook
        ├── LinkedIn
        └── YouTube
```

---

## 3. Detailed Clone Matrix & File Inventory

The table below maps each original WordPress route to its local cloned file, layout template, and current implementation status.

| # | Menu Section | Original WordPress Route | Local File / URL Route | Layout Template Type | Status in Codebase |
|---|---|---|---|---|---|
| 1 | **Home** | `/` | `index.php` | Full Homepage with Carousel, Divisions Grid, Core Innovations | ✅ Completed |
| 2 | **About Overview** | `/about/` | `about.php` | Article + Sidebar Form Layout | ✅ Completed |
| 3 | **Our Expertise** | `/about/expertise/` | `expertise.php` | Dedicated Expertise Hub & 5 Core Pillars | ✅ Completed |
| 4 | ↳ *Product Safety* | `/about/expertise/product-safety/` | `product-safety.php` | Dedicated Compliance, ZDHC, APEO-free | ✅ Completed |
| 5 | ↳ *Technical Service* | `/about/expertise/technical-service/` | `technical-service.php` | Dedicated Field Trials & Application Support | ✅ Completed |
| 6 | ↳ *Effects Advise* | `/about/expertise/effects-advise/` | `effects-advise.php` | Dedicated Special Effects (Dew Drops, Foam, Inks) | ✅ Completed |
| 7 | ↳ *Customer Service* | `/about/expertise/customer-service/` | `customer-service.php` | Dedicated Capacity & Export Operations | ✅ Completed |
| 8 | ↳ *Environmental Impact* | `/about/expertise/environmental-impact/` | `environmental-impact.php` | Dedicated Steam-free, Zero-VOC Eco Solutions | ✅ Completed |
| 9 | **Corporate Social Responsibility** | `/about/responsibility/` | `corporate-social-responsibility.php` | Cloned Article, Code of Conduct, 3 Pillars, Trust | ✅ Completed |
| 10 | **Electron Charitable Trust** | `/about/trust/` | `charitable-trust.php` | Dedicated 1977 Philanthropy & Grants Profile | ✅ Completed |
| 11 | **Innovation** | `/about/innovation/` | `innovation.php` | Dedicated 48-Year R&D Formulation Timeline | ✅ Completed |
| 12 | **Locations** | `/about/locations/` | `locations.php` | Dedicated Mumbai HQ & Ahmedabad Plants 1 & 2 | ✅ Completed |
| 13 | **Management Board** | `/about/management/` | `management-board.php` | Dedicated Leadership & Corporate Governance | ✅ Completed |
| 14 | **Mission & Vision** | `/about/mission-vision/` | `mission-vision.php` | Dedicated Core Values & Corporate Aims | ✅ Completed |
| 15 | **Our History** | `/about/history/` | `our-history.php` | Dedicated Historical Chronology 1976–Present | ✅ Completed |
| 16 | **Our Team** | `/about/team/` | `our-team.php` | Dedicated Scientific & Application Department Roster | ✅ Completed |
| 17 | **Products Overview** | `/products/` | `divisions.php` | Master Catalog Grid of 14+ Industrial Sectors | ✅ Completed |
| 18 | **Product Finder** | `/product-finder/` | `product-finder.php` | Interactive Filter & Search Formulation App | ✅ Completed |
| 19 | **Textile Chemicals** | `/products/textile-chemicals/` | `textile-chemicals.php` | Dedicated Product Portfolio & Technical Specs | ✅ Completed |
| 20 | ↳ *Technical Textiles* | `/products/technical-textiles/` | `technical-textiles.php` | Flame retardants, military IRR & blackout coatings | ✅ Completed |
| 21 | ↳ *Home Textiles* | `/products/home-textiles/` | `home-textiles.php` | Pearl, metallic, brasso & 3D foam decor prints | ✅ Completed |
| 22 | ↳ *Textile Printing* | `/products/textile-printing/` | `textile-printing.php` | Self-crosslinking acrylic & PU binders | ✅ Completed |
| 23 | ↳ *Textile Finishing* | `/products/textile-finishing/` | `textile-finishing.php` | Silicone softeners, DWR water repellents & resins | ✅ Completed |
| 24 | ↳ *Textile Processing* | `/products/textile-processing/` | `textile-processing.php` | Pre-treatment enzymes, scouring & dye-bath fixers | ✅ Completed |
| 25 | **Digital Printing (DTG)** | `/products/digital-printing/` | `digital-printing.php` | Dedicated Laser® 4000 PT Primer Portfolio | ✅ Completed |
| 26 | **Artist Colours & Supplies** | `/products/artist-colours/` | `artist-colours.php` | Dedicated Magic Colours EN 71-3 Certified Line | ✅ Completed |
| 27 | **Construction Chemicals** | `/products/construction-chemicals/` | `construction-chemicals.php` | Dedicated Waterproofing & Admixture Portfolio | ✅ Completed |
| 28 | **Cosmetics & Hygienics** | `/products/cosmetics-hygienics/` | `cosmetics-hygienics.php` | Dedicated Skin-Safe Polymer & Biocide Line | ✅ Completed |
| 29 | **Denim & Garments** | `/products/denim-treatments/` | `denim-garment-treatments.php` | Dedicated Steam-Free 30-Day Pot Life Discharge | ✅ Completed |
| 30 | **Fabric Processing** | `/products/fabric-processing/` | `fabric-processing.php` | Dedicated Pre-treatment & Auxiliaries Portfolio | ✅ Completed |
| 31 | **Household Care** | `/products/household-care/` | `household-care.php` | Dedicated Detergent & Surfactant Portfolio | ✅ Completed |
| 32 | **Laundry Chemicals** | `/products/laundry-chemicals/` | `laundry-chemicals.php` | Dedicated Industrial Washing & Bleaching Line | ✅ Completed |
| 33 | **Garments** | `/products/garments/` | `garments.php` | Dedicated Industrial Garment Finishing Line | ✅ Completed |
| 34 | **Paints & Plaster** | `/products/paints-plaster/` | `paints-plaster.php` | Dedicated Polymer Binders & Additive Line | ✅ Completed |
| 35 | **Paper & Packaging** | `/products/paper-packaging/` | `paper-packaging.php` | Dedicated Sizing & Barrier Chemistry Line | ✅ Completed |
| 36 | **Crop Care** | `/products/crop-care/` | `crop-care.php` | Dedicated Agricultural Spreading Adjuvants | ✅ Completed |
| 37 | **Other Activities** | `/products/other-activities/` | `other-activities.php` | Dedicated Toll Synthesis & Custom Formulations | ✅ Completed |
| 38 | **Career** | `/career/` | `career.php` | Workplace Values & Direct Resume Submission Form | ✅ Completed |
| 39 | **Sustainability** | `/sustainability/` | `sustainability.php` | Full Sustainability Portal & Eco Philosophy | ✅ Completed |
| 40 | ↳ *Policy Guidelines* | `/sustainability/policy-guidelines/` | `policy-guidelines.php` | 5 Strategic Pillars, ISO 14001, Eco Stewardship | ✅ Completed |
| 41 | ↳ *Goals* | `/sustainability/goals/` | `goals.php` | Zero-VOC, Steam-Free, 2026-2030 Roadmap Targets | ✅ Completed |
| 42 | ↳ *Social Responsibility* | `/sustainability/social-responsibility/` | `social-responsibility.php` | People-First, Electron Charitable Trust, Safety | ✅ Completed |
| 43 | ↳ *Compliance* | `/sustainability/compliance/` | `compliance.php` | ZDHC Level 3, GOTS, OEKO-TEX, REACH, EN 71-3 | ✅ Completed |
| 44 | ↳ *Sustainability Report* | `/sustainability/sustainability-report/` | `sustainability-report.php` | Annual ESG Audit, Emissions & Water Scorecard | ✅ Completed |
| 45 | **News & Media** | `/news-media/` | `news-media.php` | Master News & Media Resource Portal | ✅ Completed |
| 46 | ↳ *News* | `/news-media/news/` | `news.php` | Press Releases & Corporate Announcements | ✅ Completed |
| 47 | ↳ *Media Center* | `/news-media/media-center/` | `media-center.php` | Brand Assets, Press Kit & High-Res Logos | ✅ Completed |
| 48 | ↳ *Research* | `/news-media/research/` | `research.php` | Polymer Science Whitepapers & Studies | ✅ Completed |
| 49 | ↳ *Tutorials* | `/news-media/tutorials/` | `tutorials.php` | Master Printer Recipes & Step-by-Step Guides | ✅ Completed |
| 50 | ↳ *Videos* | `/news-media/videos/` | `videos.php` | Live Machine Demos & YouTube Trials | ✅ Completed |
| 51 | **Contact Us** | `/contact/` | `contact.php` | Office Coordinates, Maps & Direct Inquiry Form | ✅ Completed |
| 52 | **Shop / Storefront** | `/shop/` | `shop.php` | Filterable E-Commerce Catalog with TDS Actions | ✅ Completed |
| 53 | ↳ *Cart* | `/cart/` | `cart.php` | Sample Order & Formulation Cart | ✅ Completed |
| 54 | ↳ *Checkout* | `/checkout/` | `checkout.php` | Billing, Delivery & Logistics Submission | ✅ Completed |
| 55 | ↳ *My Account* | `/my-account/` | `my-account.php` | Commercial Client Sign-In & Registration Portal | ✅ Completed |

---

## 4. Technical Architecture of the Cloned Site

1. **Header System ([includes/header.php](includes/header.php)):**
   - Implements semantic `<nav>` with two-level nested flyout dropdowns.
   - Desktop and mobile-responsive drawer with accordion support.
   - Dynamic active page highlighting (`is_active()` helper).

2. **Content Layouts:**
   - Standard 2-column layout with responsive `<article class="main-article">` and `<aside class="sidebar-wrapper">`.
   - Sidebar includes the unified inquiry form (`includes/sidebar-form.php`).
   - Catalog layout with responsive CSS grid for product categories and divisions.

3. **Backend & URL Emulation ([server.js](server.js)):**
   - Serves clean URL routes (e.g. `/about/responsibility`, `/responsibility`, `/csr`).
   - Real-time template compilation for PHP tags (`is_active()`, `$page_title`, dynamic `header.php`, `footer.php`, `sidebar-form.php`).
   - In-memory search filtering for `/shop.php?s=query`.
   - Native cache-busting headers for instant CSS/JS reload.

4. **Styling & Assets ([css/style.css](css/style.css)):**
   - Precision alignment matching electrongroup.com's signature dark navy palette (`#080d63`, `#030722`, and translucent `rgba(4, 9, 56, 0.92)`).
   - Standard typography with Google Font *Roboto*.

---

## 5. Cloned Authentic Media Assets

All 29 authentic banner, hero, and product images from `electrongroup.com` have been downloaded locally with full resolution and saved into both local asset directories:
- `images/cloned/`: Flat directory for fast local template paths.
- `wp-content/uploads/`: Mirror hierarchy matching the official WordPress media library (`2023/12/`, `2024/01/`, `2024/02/`, `2024/03/`).

All 55 page templates use `<img src="images/cloned/<filename>" onerror="this.onerror=null; this.src='https://electrongroup.com/...';">`, ensuring instant offline local performance with reliable remote fallback.
