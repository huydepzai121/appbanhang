@echo off
echo ========================================
echo  HOAN THANH CAI DAT FLUTTER 3.24.5
echo ========================================
echo.

echo Script nay se:
echo 1. Kiem tra Flutter 3.24.5
echo 2. Clean project cache
echo 3. Get dependencies
echo 4. Chay app
echo.
pause

echo.
echo [1/5] Kiem tra Flutter version...
flutter --version

echo.
echo Neu thay Flutter 3.24.5 thi OK!
echo Neu van thay 3.29.1 thi:
echo   - Dong terminal nay
echo   - Mo terminal MOI
echo   - Chay lai script nay
echo.
echo Nhan phim bat ky de tiep tuc...
pause >nul

echo.
echo [2/5] Xoa cache project...
cd mobile_app

if exist build (
    echo Xoa build folder...
    powershell -Command "Remove-Item -Path build -Recurse -Force -ErrorAction SilentlyContinue"
)

if exist .dart_tool (
    echo Xoa .dart_tool folder...
    powershell -Command "Remove-Item -Path .dart_tool -Recurse -Force -ErrorAction SilentlyContinue"
)

if exist pubspec.lock (
    echo Xoa pubspec.lock...
    del /f /q pubspec.lock
)

echo [OK] Da xoa cache!
echo.

echo [3/5] Get dependencies...
flutter pub get

echo.
echo [4/5] Kiem tra dependencies...
if errorlevel 1 (
    echo.
    echo [ERROR] Pub get failed!
    echo Vui long kiem tra loi va thu lai.
    pause
    exit /b 1
)

echo [OK] Dependencies da duoc cai dat!
echo.

echo [5/5] San sang chay app!
echo.
echo ========================================
echo  XONG!
echo ========================================
echo.
echo Bay gio ban co the chay app bang:
echo.
echo   flutter run
echo.
echo hoac:
echo.
echo   flutter run -d chrome
echo.
pause

