@echo off
echo ========================================
echo FIX FLUTTER TYPE MISMATCH ERROR
echo ========================================
echo.
echo This script will fix the type error in Flutter SDK
echo by cleaning all caches and rebuilding.
echo.
pause

echo.
echo [1/6] Killing all Flutter processes...
taskkill /F /IM dart.exe 2>nul
taskkill /F /IM flutter.exe 2>nul
taskkill /F /IM Code.exe 2>nul
timeout /t 2 /nobreak >nul
echo Done!

echo.
echo [2/6] Cleaning project cache...
cd mobile_app
if exist build (
    echo Removing build folder...
    rmdir /s /q build
)
if exist .dart_tool (
    echo Removing .dart_tool folder...
    rmdir /s /q .dart_tool
)
if exist .flutter-plugins (
    del /f /q .flutter-plugins
)
if exist .flutter-plugins-dependencies (
    del /f /q .flutter-plugins-dependencies
)
if exist pubspec.lock (
    del /f /q pubspec.lock
)
echo Done!

echo.
echo [3/6] Cleaning Flutter SDK cache...
echo This will remove corrupted SDK files...
cd ..
set FLUTTER_ROOT=D:\flutter_windows_3.29.1-stable\flutter
if exist "%FLUTTER_ROOT%\bin\cache" (
    echo Removing Flutter cache...
    rmdir /s /q "%FLUTTER_ROOT%\bin\cache"
)
echo Done!

echo.
echo [4/6] Rebuilding Flutter SDK...
cd mobile_app
call flutter doctor
echo Done!

echo.
echo [5/6] Getting dependencies...
call flutter pub get
echo Done!

echo.
echo [6/6] Verifying installation...
call flutter --version
echo.

echo ========================================
echo COMPLETED!
echo ========================================
echo.
echo Now try running your app:
echo   flutter run
echo.
echo If error persists, you may need to:
echo 1. Reinstall Flutter SDK completely
echo 2. Or use a different Flutter version
echo.
pause

