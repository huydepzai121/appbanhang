@echo off
echo ========================================
echo CLEAN AND BUILD FLUTTER APP
echo ========================================
echo.

echo [1/5] Stopping all Gradle daemons...
cd mobile_app\android
call gradlew.bat --stop 2>nul
cd ..\..
timeout /t 2 /nobreak >nul
echo Done!

echo.
echo [2/5] Removing all build caches...
cd mobile_app
if exist build rmdir /s /q build
if exist .dart_tool rmdir /s /q .dart_tool
if exist android\.gradle rmdir /s /q android\.gradle
if exist android\app\build rmdir /s /q android\app\build
echo Done!

echo.
echo [3/5] Running Flutter clean...
D:\flutter_3.24.5\flutter\bin\flutter.bat clean
echo Done!

echo.
echo [4/5] Getting dependencies...
D:\flutter_3.24.5\flutter\bin\flutter.bat pub get
echo Done!

echo.
echo [5/5] Building and running app...
D:\flutter_3.24.5\flutter\bin\flutter.bat run

