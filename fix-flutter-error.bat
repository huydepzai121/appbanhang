@echo off
echo ========================================
echo FIX FLUTTER TYPE ERROR - ADVANCED
echo ========================================
echo.

echo [1/7] Killing ALL Flutter/Dart processes...
taskkill /F /IM dart.exe 2>nul
taskkill /F /IM flutter.exe 2>nul
taskkill /F /IM Code.exe 2>nul
taskkill /F /IM chrome.exe 2>nul
timeout /t 2 /nobreak >nul
echo Done!
echo.

echo [2/7] Removing build cache manually...
cd mobile_app
if exist build rmdir /s /q build
if exist .dart_tool rmdir /s /q .dart_tool
if exist .flutter-plugins del /f /q .flutter-plugins
if exist .flutter-plugins-dependencies del /f /q .flutter-plugins-dependencies
if exist pubspec.lock del /f /q pubspec.lock
echo Done!
echo.

echo [3/7] Cleaning Flutter cache...
call flutter clean
echo Done!
echo.

echo [4/7] Repairing Flutter pub cache (this may take a while)...
call flutter pub cache clean
echo Done!
echo.

echo [5/7] Getting dependencies...
call flutter pub get
echo Done!
echo.

echo [6/7] Precaching Flutter artifacts...
call flutter precache
echo Done!
echo.

echo [7/7] Running Flutter doctor...
call flutter doctor
echo.

echo ========================================
echo DONE! Try running your app now.
echo ========================================
echo.
echo If error persists:
echo 1. Restart your computer
echo 2. Run this script again
echo 3. Or try: flutter channel stable ^&^& flutter upgrade
echo.
pause

