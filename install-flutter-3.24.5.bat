@echo off
echo ========================================
echo  CAI DAT FLUTTER 3.24.5 TU DONG
echo ========================================
echo.

REM Kiem tra file ZIP
if not exist "D:\flutter_windows_3.24.5-stable.zip" (
    echo [ERROR] Khong tim thay file ZIP!
    echo.
    echo Vui long download file tu:
    echo https://storage.googleapis.com/flutter_infra_release/releases/stable/windows/flutter_windows_3.24.5-stable.zip
    echo.
    echo Luu vao: D:\flutter_windows_3.24.5-stable.zip
    echo.
    pause
    exit /b 1
)

echo [OK] Da tim thay file ZIP!
echo.

REM Kiem tra size
for %%A in ("D:\flutter_windows_3.24.5-stable.zip") do set size=%%~zA
if %size% LSS 100000000 (
    echo [WARNING] File ZIP co ve nho hon binh thuong!
    echo Size: %size% bytes
    echo Expected: ~1.2 GB
    echo.
    echo File co the chua download xong.
    echo.
    pause
)

echo [1/5] Giai nen Flutter 3.24.5...
echo Vui long doi, co the mat 2-3 phut...
echo.

REM Xoa thu muc cu neu ton tai
if exist "D:\flutter_3.24.5" (
    echo Xoa thu muc cu...
    rmdir /s /q "D:\flutter_3.24.5"
)

REM Giai nen bang PowerShell
powershell -Command "Expand-Archive -Path 'D:\flutter_windows_3.24.5-stable.zip' -DestinationPath 'D:\flutter_3.24.5' -Force"

if not exist "D:\flutter_3.24.5\flutter\bin\flutter.bat" (
    echo [ERROR] Giai nen that bai!
    echo.
    pause
    exit /b 1
)

echo [OK] Giai nen thanh cong!
echo.

echo [2/5] Cap nhat PATH environment variable...
echo.

REM Cap nhat PATH
powershell -Command "$oldPath = [Environment]::GetEnvironmentVariable('Path', 'Machine'); $newPath = $oldPath -replace 'D:\\flutter_windows_3.29.1-stable\\flutter\\bin;', ''; $newPath = $newPath -replace ';D:\\flutter_windows_3.29.1-stable\\flutter\\bin', ''; [Environment]::SetEnvironmentVariable('Path', $newPath, 'Machine'); $currentPath = [Environment]::GetEnvironmentVariable('Path', 'Machine'); if ($currentPath -notlike '*D:\flutter_3.24.5\flutter\bin*') { $newPath = 'D:\flutter_3.24.5\flutter\bin;' + $currentPath; [Environment]::SetEnvironmentVariable('Path', $newPath, 'Machine'); }"

echo [OK] Da cap nhat PATH!
echo.

echo [3/5] Kill processes...
taskkill /F /IM dart.exe 2>nul
taskkill /F /IM flutter.exe 2>nul
taskkill /F /IM Code.exe 2>nul

echo.
echo [4/5] Xoa cache project...
cd mobile_app

if exist build (
    powershell -Command "Remove-Item -Path build -Recurse -Force -ErrorAction SilentlyContinue"
)

if exist .dart_tool (
    powershell -Command "Remove-Item -Path .dart_tool -Recurse -Force -ErrorAction SilentlyContinue"
)

if exist pubspec.lock (
    del /f /q pubspec.lock
)

echo [OK] Da xoa cache!
echo.

echo [5/5] Hoan thanh!
echo.
echo ========================================
echo  CAI DAT THANH CONG!
echo ========================================
echo.
echo QUAN TRONG:
echo 1. DONG TAT CA terminal va VS Code
echo 2. MO terminal MOI
echo 3. Chay: flutter --version
echo 4. Phai thay: Flutter 3.24.5
echo 5. Chay: cd D:\appbanhang\mobile_app
echo 6. Chay: flutter pub get
echo 7. Chay: flutter run
echo.
pause

