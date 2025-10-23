$url = "https://storage.googleapis.com/flutter_infra_release/releases/stable/windows/flutter_windows_3.24.5-stable.zip"
$output = "D:\flutter_windows_3.24.5-stable.zip"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host " DOWNLOADING FLUTTER 3.24.5" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "URL: $url" -ForegroundColor Yellow
Write-Host "Output: $output" -ForegroundColor Yellow
Write-Host "Size: ~1.2 GB" -ForegroundColor Yellow
Write-Host ""

# Check if file already exists
if (Test-Path $output) {
    $size = (Get-Item $output).Length / 1MB
    Write-Host "File already exists! Size: $([math]::Round($size, 2)) MB" -ForegroundColor Green
    $response = Read-Host "Do you want to re-download? (y/n)"
    if ($response -ne 'y') {
        Write-Host "Skipping download." -ForegroundColor Yellow
        exit 0
    }
    Remove-Item $output -Force
}

Write-Host "Starting download..." -ForegroundColor Green
Write-Host ""

try {
    # Download with progress
    $ProgressPreference = 'Continue'
    Invoke-WebRequest -Uri $url -OutFile $output -UseBasicParsing
    
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Green
    Write-Host " DOWNLOAD COMPLETE!" -ForegroundColor Green
    Write-Host "========================================" -ForegroundColor Green
    
    $finalSize = (Get-Item $output).Length / 1MB
    Write-Host "File size: $([math]::Round($finalSize, 2)) MB" -ForegroundColor Green
    Write-Host "Location: $output" -ForegroundColor Green
    
} catch {
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Red
    Write-Host " DOWNLOAD FAILED!" -ForegroundColor Red
    Write-Host "========================================" -ForegroundColor Red
    Write-Host "Error: $_" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please download manually from:" -ForegroundColor Yellow
    Write-Host $url -ForegroundColor Cyan
    exit 1
}

