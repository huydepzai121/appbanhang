# Update PATH to use Flutter 3.24.5 (User level)

Write-Host "Updating PATH environment variable (User level)..." -ForegroundColor Cyan

# Get current User PATH
$oldPath = [Environment]::GetEnvironmentVariable("Path", "User")

# Remove old Flutter paths
$newPath = $oldPath -replace "D:\\flutter_windows_3.29.1-stable\\flutter\\bin;", ""
$newPath = $newPath -replace ";D:\\flutter_windows_3.29.1-stable\\flutter\\bin", ""

# Add Flutter 3.24.5 if not already there
if ($newPath -notlike "*D:\flutter_3.24.5\flutter\bin*") {
    $newPath = "D:\flutter_3.24.5\flutter\bin;" + $newPath
    Write-Host "Adding Flutter 3.24.5 to PATH..." -ForegroundColor Yellow
} else {
    Write-Host "Flutter 3.24.5 already in PATH!" -ForegroundColor Yellow
}

# Set new PATH
[Environment]::SetEnvironmentVariable("Path", $newPath, "User")

Write-Host "PATH updated successfully!" -ForegroundColor Green
Write-Host "Please close all terminals and open a new one!" -ForegroundColor Cyan

