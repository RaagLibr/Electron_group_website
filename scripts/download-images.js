const fs = require('fs');
const path = require('path');
const https = require('https');
const http = require('http');

const ROOT = path.resolve(__dirname, '..');

const IMAGES = [
    'https://electrongroup.com/wp-content/uploads/2024/01/about-us.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Products-Solutions.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/corporate-social-responsibility_.jpg',
    'https://electrongroup.com/wp-content/uploads/2023/12/Innovation.jpg',
    'https://electrongroup.com/wp-content/uploads/2023/12/contact.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Management-Board.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/mission-vision.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Our-History.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/our-team-1.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Technical-Textiles.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Home-Textiles.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Textile-Printing.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Textile-Finishing.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Textile-Processing.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Digital-Printing-DTG.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Artist-Colours-and-Supplies.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Construction-Chemicals.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Cosmetics-and-hygienics.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Denim-and-Garment-Treatments.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Fabric-Processing.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Household-Care.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Laundry-Chemicals.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Garments.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Paints-and-Plaster.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Paper-and-Packaging.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Crop-Care.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/01/Other-Activities.jpg',
    'https://electrongroup.com/wp-content/uploads/2024/02/Sustainability-Report.jpg',
    'https://electrongroup.com/wp-content/uploads/2023/12/environmental-impact_-1.jpg'
];

function downloadFile(url, destPath) {
    return new Promise((resolve, reject) => {
        fs.mkdirSync(path.dirname(destPath), { recursive: true });

        const file = fs.createWriteStream(destPath);
        const options = {
            headers: {
                'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept': 'image/avif,image/webp,image/apng,image/svg+xml,image/*,*/*;q=0.8',
                'Referer': 'https://electrongroup.com/'
            },
            timeout: 15000
        };

        const protocol = url.startsWith('https') ? https : http;
        const req = protocol.get(url, options, res => {
            if (res.statusCode >= 300 && res.statusCode < 400 && res.headers.location) {
                // Follow redirect
                file.close();
                fs.unlinkSync(destPath);
                return downloadFile(res.headers.location, destPath).then(resolve).catch(reject);
            }

            if (res.statusCode !== 200) {
                file.close();
                if (fs.existsSync(destPath)) fs.unlinkSync(destPath);
                return resolve({ url, success: false, status: res.statusCode });
            }

            res.pipe(file);
            file.on('finish', () => {
                file.close(() => {
                    const stats = fs.statSync(destPath);
                    if (stats.size > 0) {
                        resolve({ url, success: true, size: stats.size, path: destPath });
                    } else {
                        fs.unlinkSync(destPath);
                        resolve({ url, success: false, error: 'Empty file' });
                    }
                });
            });
        });

        req.on('error', err => {
            file.close();
            if (fs.existsSync(destPath)) fs.unlinkSync(destPath);
            resolve({ url, success: false, error: err.message });
        });

        req.on('timeout', () => {
            req.abort();
            file.close();
            if (fs.existsSync(destPath)) fs.unlinkSync(destPath);
            resolve({ url, success: false, error: 'Timeout' });
        });
    });
}

async function run() {
    console.log(`Starting download of ${IMAGES.length} authentic images...`);
    const results = [];

    const clonedDir = path.join(ROOT, 'images', 'cloned');
    fs.mkdirSync(clonedDir, { recursive: true });

    for (let i = 0; i < IMAGES.length; i++) {
        const imgUrl = IMAGES[i];
        const parsed = new URL(imgUrl);
        // Map to relative path matching original WordPress URL (e.g., wp-content/uploads/2024/01/foo.jpg)
        const relWpPath = parsed.pathname.startsWith('/') ? parsed.pathname.substring(1) : parsed.pathname;
        const localWpPath = path.join(ROOT, relWpPath);

        const filename = path.basename(parsed.pathname);
        const localClonedPath = path.join(clonedDir, filename);

        console.log(`[${i + 1}/${IMAGES.length}] Downloading ${filename}...`);
        const res = await downloadFile(imgUrl, localWpPath);

        if (res.success) {
            // Also duplicate to images/cloned/ for simple local references
            try {
                fs.copyFileSync(localWpPath, localClonedPath);
            } catch (e) {}
            console.log(`  -> Saved (${Math.round(res.size / 1024)} KB)`);
            results.push({ filename, success: true, size: res.size });
        } else {
            console.log(`  -> Failed (${res.status || res.error})`);
            results.push({ filename, success: false, error: res.status || res.error });
        }
    }

    console.log('\nDownload complete summary:');
    const successful = results.filter(r => r.success).length;
    console.log(`Success: ${successful}/${results.length}`);
    fs.writeFileSync(path.join(ROOT, 'scripts', 'download-report.json'), JSON.stringify(results, null, 2));
}

run().catch(console.error);
