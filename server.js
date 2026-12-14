const http = require('http');
const fs = require('fs');
const path = require('path');
const url = require('url');
const querystring = require('querystring');
const { spawnSync } = require('child_process');

const PORT = process.env.PORT || 8000;
const ROOT = __dirname;

// Check if system php is available
let hasSystemPhp = false;
try {
    const res = spawnSync('php', ['-v'], { encoding: 'utf-8', timeout: 2000 });
    if (res.status === 0) {
        hasSystemPhp = true;
    }
} catch (e) {
    hasSystemPhp = false;
}

const MIME_TYPES = {
    '.css': 'text/css; charset=UTF-8',
    '.js': 'application/javascript; charset=UTF-8',
    '.json': 'application/json; charset=UTF-8',
    '.png': 'image/png',
    '.jpg': 'image/jpeg',
    '.jpeg': 'image/jpeg',
    '.gif': 'image/gif',
    '.svg': 'image/svg+xml',
    '.ico': 'image/x-icon',
    '.webp': 'image/webp',
    '.woff': 'font/woff',
    '.woff2': 'font/woff2',
    '.ttf': 'font/ttf',
    '.eot': 'application/vnd.ms-fontobject',
    '.otf': 'font/otf',
    '.pdf': 'application/pdf'
};

const SITE_CONSTANTS = {
    SITE_NAME: 'Electron Group',
    SITE_TAGLINE: 'Our chemistry works for you with sustainable innovations',
    COMPANY_NAME: 'Electron Colour Chem Pvt. Ltd.',
    COMPANY_LLP: 'Electron Chemicalls LLP',
    PHONE_NUMBER: '+91 99200 77766',
    EMAIL_ADDRESS: 'info@electrongroup.com',
    WEBSITE_URL: 'https://electrongroup.com',
    HQ_ADDRESS: '230, New Apollo Estate, Mogra Lane, Andheri (E), Mumbai - 400069, Maharashtra, India',
    GUJARAT_ADDRESS_1: '1/2, Hari Om Estate, Bh. Mony Hotel, Nr. Budhalal Tobacco, Narol Isanpur Road, Isanpur, Ahmedabad - 382443, Gujarat, India',
    GUJARAT_ADDRESS_2: '167, Behind Kozi Hotel, Nr. Ranipur Patia, Narol Sarkhej Highway, Ahmedabad - 382405, Gujarat, India',
    SOCIAL_TWITTER: '#',
    SOCIAL_FACEBOOK: 'https://www.facebook.com/profile.php?id=61552290184769',
    SOCIAL_LINKEDIN: 'https://www.linkedin.com/in/electron-mumbai-745946298/',
    SOCIAL_YOUTUBE: 'https://www.youtube.com/@user-gf4se8zm7i'
};

const CATALOG = [
    {
        id: 1,
        title: 'Laser TP (I) Pigment Dispersion',
        category: 'Pigments & Dispersions',
        image: 'images/cloned/Textile-Printing.jpg',
        desc: 'Surfactant-based aqueous dispersion of high-grade regular & fluorescent pigments. NPE and VOC free.'
    },
    {
        id: 2,
        title: 'Denim Discharge Formulation Kit',
        category: 'Denim Treatments',
        image: 'images/cloned/Denim-and-Garment-Treatments.jpg',
        desc: 'High stability denim discharge paste with 30+ day pot life. Steaming not required.'
    },
    {
        id: 3,
        title: 'Reactive-Feel Textile Printing Binder',
        category: 'Textile Chemicals',
        image: 'images/cloned/Textile-Finishing.jpg',
        desc: 'Superior softness and brightness system delivering reactive-like finish with zero steam fixation.'
    },
    {
        id: 4,
        title: 'Technical Textile Flame Retardant',
        category: 'Technical Textiles',
        image: 'images/cloned/Technical-Textiles.jpg',
        desc: 'Durable flame-retardant coating and formulation for military, automotive, and interior fabrics.'
    },
    {
        id: 5,
        title: 'Magic Colours Premium Artist Acrylics',
        category: 'Art & Craft Supplies',
        image: 'images/cloned/Artist-Colours-and-Supplies.jpg',
        desc: 'Artist-grade acrylics, poster paints, glitter pastes and paper glues under Magic Colours brand.'
    },
    {
        id: 6,
        title: 'Speciality Paint Preservatives & Biocides',
        category: 'Paints & Plaster',
        image: 'images/cloned/Paints-and-Plaster.jpg',
        desc: 'High efficiency in-can and dry-film biocides for architectural paints and plaster systems.'
    }
];

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function renderPhpTemplate(filePath, requestContext) {
    const { query, body, reqPath } = requestContext;
    let content = fs.readFileSync(filePath, 'utf-8');

    // Extract $page_title
    let pageTitle = SITE_CONSTANTS.SITE_NAME + ' - ' + SITE_CONSTANTS.SITE_TAGLINE;
    const titleMatch = content.match(/\$page_title\s*=\s*['"]([^'"]+)['"]/);
    if (titleMatch) {
        pageTitle = titleMatch[1] + ' - ' + SITE_CONSTANTS.SITE_NAME;
    }

    // Extract $current_page
    let currentPage = 'home';
    const pageMatch = content.match(/\$current_page\s*=\s*['"]([^'"]+)['"]/);
    if (pageMatch) {
        currentPage = pageMatch[1];
    }

    // Handle form submissions if POST
    let formStatus = null;
    let formMessage = '';
    if (body && body.action === 'contact_submit') {
        const firstName = (body.first_name || '').trim();
        const email = (body.email || '').trim();
        if (!firstName || !email) {
            formStatus = 'danger';
            formMessage = 'Please provide your name and a valid email address.';
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            formStatus = 'danger';
            formMessage = 'Please enter a valid email address.';
        } else {
            formStatus = 'success';
            formMessage = `Thank you, ${escapeHtml(firstName)}! Your inquiry has been successfully received. Our team will contact you shortly.`;
        }
    }

    // Load partials
    const headerPath = path.join(ROOT, 'includes', 'header.php');
    const footerPath = path.join(ROOT, 'includes', 'footer.php');
    const sidebarPath = path.join(ROOT, 'includes', 'sidebar-form.php');

    let headerHtml = fs.existsSync(headerPath) ? fs.readFileSync(headerPath, 'utf-8') : '';
    let footerHtml = fs.existsSync(footerPath) ? fs.readFileSync(footerPath, 'utf-8') : '';
    let sidebarHtml = fs.existsSync(sidebarPath) ? fs.readFileSync(sidebarPath, 'utf-8') : '';

    // Process header
    headerHtml = headerHtml.replace(/<\?php\s+echo\s+time\(\);\s*\?>/g, String(Date.now()));
    headerHtml = headerHtml.replace(/<\?php\s+echo\s+htmlspecialchars\(\$page_title\);\s*\?>/g, escapeHtml(pageTitle));
    const navKeys = ['home', 'about', 'divisions', 'career', 'sustainability', 'news', 'shop', 'contact'];
    navKeys.forEach(k => {
        const regex = new RegExp(`<\\?php\\s+echo\\s+is_active\\(['"]${k}['"],\\s*\\$current_page\\);\\s*\\?>`, 'g');
        headerHtml = headerHtml.replace(regex, k === currentPage ? 'active' : '');
    });
    // Remove opening PHP block in header
    headerHtml = headerHtml.replace(/<\?php[\s\S]*?\?>\s*<!DOCTYPE html>/, '<!DOCTYPE html>');

    // Process footer
    const currentYear = new Date().getFullYear();
    footerHtml = footerHtml.replace(/<\?php\s+echo\s+date\(['"]Y['"]\);\s*\?>/g, String(currentYear));
    footerHtml = footerHtml.replace(/<\?php\s+echo\s+COMPANY_NAME;\s*\?>/g, SITE_CONSTANTS.COMPANY_NAME);
    footerHtml = footerHtml.replace(/<\?php\s+echo\s+HQ_ADDRESS;\s*\?>/g, SITE_CONSTANTS.HQ_ADDRESS);
    footerHtml = footerHtml.replace(/<\?php\s+echo\s+PHONE_NUMBER;\s*\?>/g, SITE_CONSTANTS.PHONE_NUMBER);
    footerHtml = footerHtml.replace(/<\?php\s+echo\s+EMAIL_ADDRESS;\s*\?>/g, SITE_CONSTANTS.EMAIL_ADDRESS);
    footerHtml = footerHtml.replace(/<\?php\s+echo\s+\$social_links\['twitter'\];\s*\?>/g, SITE_CONSTANTS.SOCIAL_TWITTER);
    footerHtml = footerHtml.replace(/<\?php\s+echo\s+\$social_links\['facebook'\];\s*\?>/g, SITE_CONSTANTS.SOCIAL_FACEBOOK);
    footerHtml = footerHtml.replace(/<\?php\s+echo\s+\$social_links\['linkedin'\];\s*\?>/g, SITE_CONSTANTS.SOCIAL_LINKEDIN);
    footerHtml = footerHtml.replace(/<\?php\s+echo\s+\$social_links\['youtube'\];\s*\?>/g, SITE_CONSTANTS.SOCIAL_YOUTUBE);
    footerHtml = footerHtml.replace(/<\?php[\s\S]*?\?>/g, '');

    // Process sidebar
    if (formMessage) {
        sidebarHtml = sidebarHtml.replace(/<\?php if \(!empty\(\$form_message\)\): \?>[\s\S]*?<\?php endif; \?>/, `
            <div class="alert alert-${formStatus}">
                ${formMessage}
            </div>
        `);
    } else {
        sidebarHtml = sidebarHtml.replace(/<\?php if \(!empty\(\$form_message\)\): \?>[\s\S]*?<\?php endif; \?>/, '');
    }
    sidebarHtml = sidebarHtml.replace(/<\?php\s+echo\s+htmlspecialchars\(\$_SERVER\['REQUEST_URI'\]\);\s*\?>/g, escapeHtml(reqPath));
    sidebarHtml = sidebarHtml.replace(/<\?php[\s\S]*?\?>/g, '');

    // Replace partial inclusions in page content
    content = content.replace(/<\?php[\s\S]*?require_once __DIR__ \. '\/includes\/header\.php';\s*\?>/, headerHtml);
    content = content.replace(/<\?php\s+require_once __DIR__ \. '\/includes\/sidebar-form\.php';\s*\?>/g, sidebarHtml);
    content = content.replace(/<\?php\s+require_once __DIR__ \. '\/includes\/footer\.php';\s*\?>/, footerHtml);

    // Page-specific dynamic handling
    // 1. contact.php alert
    if (formMessage) {
        content = content.replace(/<\?php if \(!empty\(\$form_message\)\): \?>[\s\S]*?<\?php endif; \?>/, `
            <div class="alert alert-${formStatus}">
                ${formMessage}
            </div>
        `);
    } else {
        content = content.replace(/<\?php if \(!empty\(\$form_message\)\): \?>[\s\S]*?<\?php endif; \?>/, '');
    }

    // 2. shop.php catalog rendering
    if (path.basename(filePath) === 'shop.php') {
        const searchQuery = (query.s || '').trim();
        let filtered = CATALOG;
        if (searchQuery) {
            const sq = searchQuery.toLowerCase();
            filtered = CATALOG.filter(item =>
                item.title.toLowerCase().includes(sq) ||
                item.category.toLowerCase().includes(sq) ||
                item.desc.toLowerCase().includes(sq)
            );
        }

        // Search query indicator
        if (searchQuery) {
            const searchHtml = `
                <p style="margin-top:10px; font-weight:500;">
                    Search results for "<em>${escapeHtml(searchQuery)}</em>" (${filtered.length} found):
                    <a href="shop.php" style="margin-left:10px; font-size:12px; color:red;">Clear Filter</a>
                </p>
            `;
            content = content.replace(/<\?php if \(!empty\(\$search_query\)\): \?>[\s\S]*?<\?php endif; \?>/, searchHtml);
        } else {
            content = content.replace(/<\?php if \(!empty\(\$search_query\)\): \?>[\s\S]*?<\?php endif; \?>/, '');
        }

        // Shop items loop
        let cardsHtml = '';
        if (filtered.length > 0) {
            filtered.forEach(prod => {
                cardsHtml += `
                    <div class="shop-card">
                        <img src="${escapeHtml(prod.image)}" alt="${escapeHtml(prod.title)}" class="shop-card-img">
                        <div class="shop-card-body">
                            <div class="shop-card-category">${escapeHtml(prod.category)}</div>
                            <h3 class="shop-card-title">${escapeHtml(prod.title)}</h3>
                            <p class="shop-card-desc">${escapeHtml(prod.desc)}</p>
                            <a href="contact.php?product=${encodeURIComponent(prod.title)}" class="btn btn-primary btn-block">Inquire / Request TDS</a>
                        </div>
                    </div>
                `;
            });
        } else {
            cardsHtml = `
                <div style="grid-column: span 3; padding: 40px; text-align: center; background: #fbfbfb; border: 1px solid #eaeaea;">
                    <i class="fa fa-info-circle fa-2x" style="color:#080d63; margin-bottom:10px;"></i>
                    <p>No products matched your search. Please try another query or contact us directly.</p>
                    <a href="shop.php" class="btn btn-primary" style="margin-top:15px;">View All Products</a>
                </div>
            `;
        }

        // Replace shop loop
        content = content.replace(/<\?php if \(count\(\$filtered_catalog\) > 0\): \?>[\s\S]*?<\?php endif; \?>/, cardsHtml);
    }

    // Clean up any remaining PHP tags
    content = content.replace(/<\?php[\s\S]*?\?>/g, '');

    return content;
}

const server = http.createServer((req, res) => {
    const parsedUrl = url.parse(req.url, true);
    let pathname = decodeURIComponent(parsedUrl.pathname);

    // Map root to index.php
    if (pathname === '/' || pathname === '/index.html') {
        pathname = '/index.php';
    }

    // Strip trailing slash for uniform routing (except root)
    if (pathname !== '/' && pathname.endsWith('/')) {
        pathname = pathname.slice(0, -1);
    }

    // Custom clean route aliases
    const routeAliases = {
        '/about/responsibility': '/corporate-social-responsibility.php',
        '/responsibility': '/corporate-social-responsibility.php',
        '/csr': '/corporate-social-responsibility.php',
        '/corporate-social-responsibility': '/corporate-social-responsibility.php',
        '/about/expertise': '/expertise.php',
        '/about/expertise/product-safety': '/product-safety.php',
        '/about/expertise/technical-service': '/technical-service.php',
        '/about/expertise/effects-advise': '/effects-advise.php',
        '/about/expertise/customer-service': '/customer-service.php',
        '/about/expertise/environmental-impact': '/environmental-impact.php',
        '/about/trust': '/charitable-trust.php',
        '/about/charitable-trust': '/charitable-trust.php',
        '/about/innovation': '/innovation.php',
        '/about/locations': '/locations.php',
        '/about/management': '/management-board.php',
        '/about/management-board': '/management-board.php',
        '/about/mission': '/mission-vision.php',
        '/about/mission-vision': '/mission-vision.php',
        '/about/history': '/our-history.php',
        '/about/our-history': '/our-history.php',
        '/about/team': '/our-team.php',
        '/about/our-team': '/our-team.php',
        '/products': '/divisions.php',
        '/products-solutions': '/divisions.php',
        '/divisions': '/divisions.php',
        '/divisions/textile-chemicals': '/textile-chemicals.php',
        '/products/textile-chemicals': '/textile-chemicals.php',
        '/divisions/technical-textiles': '/technical-textiles.php',
        '/products/technical-textiles': '/technical-textiles.php',
        '/divisions/home-textiles': '/home-textiles.php',
        '/products/home-textiles': '/home-textiles.php',
        '/divisions/textile-printing': '/textile-printing.php',
        '/products/textile-printing': '/textile-printing.php',
        '/divisions/textile-finishing': '/textile-finishing.php',
        '/products/textile-finishing': '/textile-finishing.php',
        '/divisions/textile-processing': '/textile-processing.php',
        '/products/textile-processing': '/textile-processing.php',
        '/divisions/digital-printing': '/digital-printing.php',
        '/products/digital-printing': '/digital-printing.php',
        '/divisions/artist-colours': '/artist-colours.php',
        '/products/artist-colours': '/artist-colours.php',
        '/divisions/construction-chemicals': '/construction-chemicals.php',
        '/products/construction-chemicals': '/construction-chemicals.php',
        '/divisions/cosmetics-hygienics': '/cosmetics-hygienics.php',
        '/products/cosmetics-hygienics': '/cosmetics-hygienics.php',
        '/divisions/denim-treatments': '/denim-garment-treatments.php',
        '/divisions/denim-garments': '/denim-garment-treatments.php',
        '/products/denim-treatments': '/denim-garment-treatments.php',
        '/divisions/fabric-processing': '/fabric-processing.php',
        '/products/fabric-processing': '/fabric-processing.php',
        '/divisions/household-care': '/household-care.php',
        '/products/household-care': '/household-care.php',
        '/divisions/laundry-chemicals': '/laundry-chemicals.php',
        '/products/laundry-chemicals': '/laundry-chemicals.php',
        '/divisions/garments': '/garments.php',
        '/products/garments': '/garments.php',
        '/divisions/paints-plaster': '/paints-plaster.php',
        '/products/paints-plaster': '/paints-plaster.php',
        '/divisions/paper-packaging': '/paper-packaging.php',
        '/products/paper-packaging': '/paper-packaging.php',
        '/divisions/crop-care': '/crop-care.php',
        '/products/crop-care': '/crop-care.php',
        '/divisions/other-activities': '/other-activities.php',
        '/products/other-activities': '/other-activities.php',
        '/divisions/product-finder': '/product-finder.php',
        '/product-finder': '/product-finder.php',
        '/sustainability': '/sustainability.php',
        '/sustainability/policy-guidelines': '/policy-guidelines.php',
        '/policy-guidelines': '/policy-guidelines.php',
        '/sustainability/goals': '/goals.php',
        '/goals': '/goals.php',
        '/sustainability/social-responsibility': '/social-responsibility.php',
        '/social-responsibility': '/social-responsibility.php',
        '/sustainability/compliance': '/compliance.php',
        '/compliance': '/compliance.php',
        '/sustainability/sustainability-report': '/sustainability-report.php',
        '/sustainability/report': '/sustainability-report.php',
        '/sustainability-report': '/sustainability-report.php',
        '/news-media': '/news-media.php',
        '/news-media/news': '/news.php',
        '/news-media/media-center': '/media-center.php',
        '/news-media/research': '/research.php',
        '/news-media/tutorials': '/tutorials.php',
        '/news-media/videos': '/videos.php',
    };
    if (routeAliases[pathname]) {
        pathname = routeAliases[pathname];
    }

    // Map clean URLs (without extension) to .php
    if (!path.extname(pathname)) {
        if (fs.existsSync(path.join(ROOT, pathname + '.php'))) {
            pathname = pathname + '.php';
        }
    }

    const filePath = path.join(ROOT, pathname);

    // Path traversal protection
    if (!filePath.startsWith(ROOT)) {
        res.writeHead(403, { 'Content-Type': 'text/plain' });
        return res.end('403 Forbidden');
    }

    // Parse request body for POST
    let bodyData = '';
    req.on('data', chunk => {
        bodyData += chunk;
        if (bodyData.length > 1e6) {
            req.connection.destroy();
        }
    });

    req.on('end', () => {
        let parsedBody = {};
        if (req.method === 'POST' && bodyData) {
            try {
                parsedBody = querystring.parse(bodyData);
            } catch (e) {
                parsedBody = {};
            }
        }

        fs.stat(filePath, (err, stats) => {
            if (err || !stats.isFile()) {
                res.writeHead(404, { 'Content-Type': 'text/html; charset=UTF-8' });
                return res.end(`
                    <!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <title>404 Not Found - Electron Group</title>
                        <link rel="stylesheet" href="/css/style.css">
                    </head>
                    <body style="padding: 50px; text-align: center; font-family: Roboto, sans-serif;">
                        <h1 style="color: #080d63;">404 - Page Not Found</h1>
                        <p>The requested page was not found on this server.</p>
                        <a href="/index.php" class="btn btn-primary" style="display:inline-block; margin-top:20px; padding:10px 20px; background:#080d63; color:#fff; text-decoration:none; border-radius:3px;">Back to Homepage</a>
                    </body>
                    </html>
                `);
            }

            const ext = path.extname(filePath).toLowerCase();

            // Handle PHP files
            if (ext === '.php') {
                try {
                    let renderedHtml = '';
                    if (hasSystemPhp) {
                        const phpProc = spawnSync('php', ['-f', filePath], {
                            cwd: ROOT,
                            encoding: 'utf-8',
                            env: {
                                ...process.env,
                                REQUEST_METHOD: req.method,
                                REQUEST_URI: req.url,
                                QUERY_STRING: parsedUrl.search ? parsedUrl.search.substring(1) : ''
                            }
                        });
                        if (phpProc.status === 0 && phpProc.stdout) {
                            renderedHtml = phpProc.stdout;
                        }
                    }

                    if (!renderedHtml) {
                        renderedHtml = renderPhpTemplate(filePath, {
                            query: parsedUrl.query,
                            body: parsedBody,
                            reqPath: req.url
                        });
                    }

                    res.writeHead(200, {
                        'Content-Type': 'text/html; charset=UTF-8',
                        'Cache-Control': 'no-cache'
                    });
                    return res.end(renderedHtml);
                } catch (renderErr) {
                    console.error('PHP render error:', renderErr);
                    res.writeHead(500, { 'Content-Type': 'text/plain; charset=UTF-8' });
                    return res.end('Internal Server Error rendering PHP page: ' + renderErr.message);
                }
            }

            // Static files (css, js, images, etc.)
            const contentType = MIME_TYPES[ext] || 'application/octet-stream';
            const isCodeAsset = ext === '.css' || ext === '.js';
            res.writeHead(200, {
                'Content-Type': contentType,
                'Cache-Control': isCodeAsset ? 'no-cache, no-store, must-revalidate' : 'public, max-age=3600'
            });

            const readStream = fs.createReadStream(filePath);
            readStream.pipe(res);
        });
    });
});

if (require.main === module) {
    server.listen(PORT, () => {
        console.log(`=======================================================`);
        console.log(` Electron Group PHP Website is running!`);
        console.log(` Local URL: http://localhost:${PORT}/index.php`);
        console.log(` Network URL: http://127.0.0.1:${PORT}/index.php`);
        console.log(` Press Ctrl+C in terminal to stop.`);
        console.log(`=======================================================`);
    });

    server.on('error', (err) => {
        if (err.code === 'EADDRINUSE') {
            console.warn(`Port ${PORT} is in use. Trying port ${Number(PORT) + 1}...`);
            server.listen(Number(PORT) + 1);
        } else {
            console.error('Server error:', err);
        }
    });
}

module.exports = { renderPhpTemplate };
