# Electron Group Website (PHP)

A clean, responsive clone of [https://electrongroup.com/](https://electrongroup.com/) built using **Vanilla PHP, modern Vanilla CSS, and JavaScript**.

---

## 📁 Folder Structure

```text
electron_website/
├── index.php                  # Main Homepage (Hero carousel, 3 Core Services, 4 Portfolio cards, Stats)
├── about.php                  # Company background (est. 1976), leadership, milestones, R&D
├── divisions.php              # Products & Solutions (Textile Printing, Dispersions, DTG, Denim, etc.)
├── sustainability.php         # Eco-innovations, NPE/VOC-free chemistry, compliance
├── career.php                 # Career opportunities, job listings, and application
├── contact.php                # Mumbai HQ & Gujarat plant details, Google Maps embed, inquiry form
├── shop.php                   # Product catalog with real-time search filtering
├── product-finder.php         # Interactive product finder across all divisions
├── textile-chemicals.php      # Division: Textile Chemicals
├── digital-printing.php       # Division: Digital Printing (DTG)
├── artist-colours.php         # Division: Artist Colours and Supplies
├── construction-chemicals.php # Division: Construction Chemicals
├── cosmetics-hygienics.php    # Division: Cosmetics & Hygienics
├── denim-garment-treatments.php # Division: Denim & Garment Treatments
├── fabric-processing.php      # Division: Fabric Processing
├── household-care.php         # Division: Household Care
├── laundry-chemicals.php      # Division: Laundry Chemicals
├── garments.php               # Division: Garments
├── paints-plaster.php         # Division: Paints and Plaster
├── paper-packaging.php        # Division: Paper and Packaging
├── crop-care.php              # Division: Crop Care
├── other-activities.php       # Division: Other Activities
│
├── includes/
│   ├── config.php             # Site constants (phone, email, addresses, social links)
│   ├── header.php             # Topbar, hero-header, brand logo, and dropdown navigation
│   ├── footer.php             # Social links, 4 widget columns, search form, copyright
│   ├── contact-handler.php    # Pure vanilla PHP form validation and submission handler
│   └── sidebar-form.php       # Reusable sidebar inquiry form component
│
├── css/
│   └── style.css              # Custom Vanilla CSS with translucent dropdowns & deep blue highlights
│
├── js/
│   └── main.js                # Vanilla JS for hero carousel, mobile navigation, and alert dismiss
│
├── images/                    # Local high-res assets (logo, slides, services, portfolio)
├── run-website.bat            # One-click launcher
└── server.js                  # Local web & PHP server
```

---

## 🚀 How to Run

### Option 1: One-Click Run (Recommended)
Double-click `run-website.bat` in this folder. It will automatically detect your environment, start the server, and open `http://localhost:8000/index.php` in your browser.

### Option 2: PHP Built-in Server (If PHP is installed)
```bash
php -S localhost:8000
```
Then open [http://localhost:8000/index.php](http://localhost:8000/index.php).

### Option 3: Local Web Server
```bash
cmd /c 'set ELECTRON_RUN_AS_NODE=1 && "%LOCALAPPDATA%\Programs\Microsoft VS Code\Code.exe" server.js'
```
Then open [http://localhost:8000/index.php](http://localhost:8000/index.php) in your browser.
