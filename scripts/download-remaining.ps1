[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12 -bor [Net.SecurityProtocolType]::Tls13

$baseDir = $PSScriptRoot + "\.."
$clonedDir = Join-Path $baseDir "images\cloned"

$wc = New-Object System.Net.WebClient
$wc.Headers.Add("User-Agent", "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36")
$wc.Headers.Add("Accept", "image/avif,image/webp,image/apng,image/svg+xml,image/*,*/*;q=0.8")
$wc.Headers.Add("Referer", "https://electrongroup.com/")

$items = @(
    @{
        Url = "https://electrongroup.com/wp-content/uploads/2024/01/Cosmetics-and-hygeinics.jpg"
        LocalWp = "wp-content\uploads\2024\01\Cosmetics-and-hygeinics.jpg"
        Cloned = "Cosmetics-and-hygeinics.jpg"
    },
    @{
        Url = "https://electrongroup.com/wp-content/uploads/2024/03/laser-pt-4000-5kg.jpeg"
        LocalWp = "wp-content\uploads\2024\03\laser-pt-4000-5kg.jpeg"
        Cloned = "Digital-Printing-DTG.jpg"
    }
)

foreach ($item in $items) {
    $fullWp = Join-Path $baseDir $item.LocalWp
    $wpFolder = Split-Path $fullWp -Parent
    if (!(Test-Path $wpFolder)) {
        New-Item -ItemType Directory -Force -Path $wpFolder | Out-Null
    }
    $fullCloned = Join-Path $clonedDir $item.Cloned

    Write-Host "Fetching $($item.Url)..."
    try {
        $wc.DownloadFile($item.Url, $fullWp)
        Copy-Item -Path $fullWp -Destination $fullCloned -Force
        # Also copy Cosmetics-and-hygienics.jpg so both spellings work locally
        if ($item.Cloned -eq "Cosmetics-and-hygeinics.jpg") {
            Copy-Item -Path $fullWp -Destination (Join-Path $clonedDir "Cosmetics-and-hygienics.jpg") -Force
        }
        $sz = (Get-Item $fullWp).Length
        Write-Host " [OK] Saved $($item.Cloned) ($([Math]::Round($sz/1024)) KB)"
    } catch {
        Write-Host " [FAIL] $($item.Cloned): $_"
    }
}
