@echo off
echo ========================================
echo  UPDATE FLUTTER PATH TO 3.24.5
echo ========================================
echo.

echo QUAN TRONG: Script nay can chay voi quyen Administrator!
echo.
echo Nhan phim bat ky de tiep tuc...
pause >nul

echo.
echo [1/3] Kiem tra Flutter 3.24.5 da duoc giai nen chua...

if not exist "D:\flutter_3.24.5\flutter\bin\flutter.bat" (
    echo.
    echo [ERROR] Khong tim thay Flutter 3.24.5!
    echo.
    echo Vui long:
    echo 1. Download: flutter_windows_3.24.5-stable.zip
    echo 2. Giai nen vao: D:\flutter_3.24.5\
    echo 3. Chay lai script nay
    echo.
    pause
    exit /b 1
)

echo [OK] Da tim thay Flutter 3.24.5!
echo.

echo [2/3] Cap nhat PATH environment variable...
echo.

powershell -Command "Start-Process powershell -ArgumentList '-NoProfile -ExecutionPolicy Bypass -Command \"$oldPath = [Environment]::GetEnvironmentVariable(''Path'', ''Machine''); $newPath = $oldPath -replace ''D:\\\\flutter_windows_3.29.1-stable\\\\flutter\\\\bin;'', ''''; $newPath = $newPath -replace '';D:\\\\flutter_windows_3.29.1-stable\\\\flutter\\\\bin'', ''''; [Environment]::SetEnvironmentVariable(''Path'', $newPath, ''Machine''); $currentPath = [Environment]::GetEnvironmentVariable(''Path'', ''Machine''); if ($currentPath -notlike ''*D:\\flutter_3.24.5\\flutter\\bin*'') { $newPath = ''D:\\flutter_3.24.5\\flutter\\bin;'' + $currentPath; [Environment]::SetEnvironmentVariable(''Path'', $newPath, ''Machine''); Write-Host ''PATH updated successfully!''; } else { Write-Host ''Flutter 3.24.5 already in PATH!''; }\"' -Verb RunAs -Wait"

echo.
echo [3/3] Hoan thanh!
echo.
echo ========================================
echo  XONG! 
echo ========================================
echo.
echo Vui long:
echo 1. DONG TAT CA terminal va VS Code
echo 2. MO terminal MOI
echo 3. Chay: flutter --version
echo 4. Phai thay: Flutter 3.24.5
echo.
pause

