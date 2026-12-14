[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12 -bor [Net.SecurityProtocolType]::Tls13

$images = @(
    "https://electrongroup.com/wp-content/uploads/2024/01/about-us.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Products-Solutions.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/corporate-social-responsibility_.jpg",
    "https://electrongroup.com/wp-content/uploads/2023/12/Innovation.jpg",
    "https://electrongroup.com/wp-content/uploads/2023/12/contact.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Management-Board.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/mission-vision.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Our-History.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/our-team-1.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Technical-Textiles.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Home-Textiles.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Textile-Printing.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Textile-Finishing.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Textile-Processing.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Digital-Printing-DTG.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Artist-Colours-and-Supplies.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Construction-Chemicals.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Cosmetics-and-hygienics.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Denim-and-Garment-Treatments.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Fabric-Processing.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Household-Care.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Laundry-Chemicals.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Garments.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Paints-and-Plaster.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Paper-and-Packaging.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Crop-Care.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/01/Other-Activities.jpg",
    "https://electrongroup.com/wp-content/uploads/2024/02/Sustainability-Report.jpg",
    "https://electrongroup.com/wp-content/uploads/2023/12/environmental-impact_-1.jpg"
)

$baseDir = $PSScriptRoot + "\.."
$clonedDir = Join-Path $baseDir "images\cloned"
if (!(Test-Path $clonedDir)) {
    New-Item -ItemType Directory -Force -Path $clonedDir | Out-Null
}

$wc = New-Object System.Net.WebClient
$wc.Headers.Add("User-Agent", "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36")
$wc.Headers.Add("Accept", "image/avif,image/webp,image/apng,image/svg+xml,image/*,*/*;q=0.8")
$wc.Headers.Add("Referer", "https://electrongroup.com/")

$count = 0
$total = $images.Count

Write-Host "===================================================="
Write-Host " Downloading $total authentic images locally"
Write-Host " Target directory: images\cloned\ and wp-content\uploads\"
Write-Host "===================================================="

foreach ($url in $images) {
    $uri = [System.Uri]$url
    $relPath = $uri.AbsolutePath.TrimStart('/')
    $localWpPath = Join-Path $baseDir $relPath
    $wpFolder = Split-Path $localWpPath -Parent
    if (!(Test-Path $wpFolder)) {
        New-Item -ItemType Directory -Force -Path $wpFolder | Out-Null
    }

    $fileName = Split-Path $relPath -Leaf
    $clonedPath = Join-Path $clonedDir $fileName

    try {
        $wc.DownloadFile($url, $localWpPath)
        Copy-Item -Path $localWpPath -Destination $clonedPath -Force
        $size = (Get-Item $localWpPath).Length
        $kb = [Math]::Round($size / 1024)
        Write-Host " [OK] $fileName ($kb KB)"
        $count++
    } catch {
        Write-Host " [FAIL] $fileName - $($_.Exception.Message)"
    }
}

Write-Host "===================================================="
Write-Host " Complete: Downloaded $count of $total images."
Write-Host "===================================================="
