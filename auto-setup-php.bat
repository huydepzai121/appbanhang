@echo off
REM ===================================================
REM   Auto Setup PHP Backend
REM   Meo meo! 🐱
REM ===================================================

echo.
echo ===================================================
echo    AUTO SETUP PHP BACKEND
echo ===================================================
echo.

REM Check if running as admin
net session >nul 2>&1
if %errorlevel% neq 0 (
    echo [WARNING] Script khong chay voi quyen Admin
    echo           Mot so buoc co the that bai
    echo.
    echo Hay click phai vao file nay va chon "Run as administrator"
    echo.
    pause
)

REM Step 1: Check PHP
echo [1/8] Kiem tra PHP...
php -v >nul 2>&1
if %errorlevel% equ 0 (
    echo [OK] PHP da duoc cai dat
    php -v
) else (
    echo [ERROR] PHP chua duoc cai dat!
    echo.
    echo ===================================================
    echo    CAI DAT PHP
    echo ===================================================
    echo.
    echo Chon mot trong cac cach sau:
    echo.
    echo 1. CAI XAMPP (Khuyen nghi - De nhat):
    echo    - Download: https://www.apachefriends.org/download.html
    echo    - Chon: XAMPP for Windows (PHP 8.2)
    echo    - Cai dat vao: C:\xampp
    echo    - Sau khi cai, them vao PATH: C:\xampp\php
    echo.
    echo 2. CAI LARAGON (Nhe, nhanh):
    echo    - Download: https://laragon.org/download/
    echo    - Chon: Laragon Full
    echo    - Tu dong them vao PATH
    echo.
    echo 3. CAI PHP STANDALONE:
    echo    - Download: https://windows.php.net/download/
    echo    - Giai nen vao: C:\php
    echo    - Them vao PATH: C:\php
    echo.
    echo ===================================================
    echo.
    echo Sau khi cai xong:
    echo   1. Restart terminal/CMD
    echo   2. Chay lai script nay
    echo.
    pause
    exit /b 1
)

echo.

REM Step 2: Check Composer
echo [2/8] Kiem tra Composer...
composer --version >nul 2>&1
if %errorlevel% equ 0 (
    echo [OK] Composer da duoc cai dat
    composer --version
) else (
    echo [ERROR] Composer chua duoc cai dat!
    echo.
    echo Download Composer:
    echo   https://getcomposer.org/download/
    echo.
    echo Chon: Composer-Setup.exe
    echo.
    echo Sau khi cai xong, restart terminal va chay lai script nay.
    echo.
    pause
    exit /b 1
)

echo.

REM Step 3: Create .env file
echo [3/8] Tao file .env...
cd backend_php
if exist ".env" (
    echo [SKIP] File .env da ton tai
) else (
    if exist ".env.example" (
        copy .env.example .env >nul
        echo [OK] Da tao file .env tu .env.example
        echo.
        echo [INFO] Hay kiem tra va sua thong tin database trong file .env
        echo        File: backend_php\.env
        echo.
    ) else (
        echo [ERROR] File .env.example khong ton tai!
        exit /b 1
    )
)

echo.

REM Step 4: Install dependencies
echo [4/8] Cai dat dependencies (composer install)...
if exist "vendor" (
    echo [SKIP] Thu muc vendor da ton tai
    echo        Neu muon cai lai, xoa thu muc vendor va chay lai script
) else (
    echo Dang cai dat... (co the mat 1-2 phut)
    composer install
    if %errorlevel% equ 0 (
        echo [OK] Da cai dat dependencies
    ) else (
        echo [ERROR] Cai dat that bai!
        pause
        exit /b 1
    )
)

echo.

REM Step 5: Check MySQL
echo [5/8] Kiem tra MySQL...
mysql --version >nul 2>&1
if %errorlevel% equ 0 (
    echo [OK] MySQL da duoc cai dat
    mysql --version
) else (
    echo [WARNING] MySQL chua duoc cai dat hoac chua trong PATH
    echo.
    echo Neu da cai XAMPP:
    echo   1. Mo XAMPP Control Panel
    echo   2. Click Start o dong MySQL
    echo.
    echo Neu chua cai MySQL:
    echo   - XAMPP da bao gom MySQL
    echo   - Hoac download: https://dev.mysql.com/downloads/mysql/
    echo.
)

echo.

REM Step 6: Check database
echo [6/8] Kiem tra database...
echo.
echo [INFO] Hay dam bao:
echo   1. MySQL dang chay (XAMPP Control Panel - MySQL - Start)
echo   2. Database 'phone_store' da duoc tao
echo   3. Da import file schema.sql va sample_data.sql
echo.
echo Cach tao database:
echo   1. Mo phpMyAdmin: http://localhost/phpmyadmin
echo   2. Username: root, Password: (de trong)
echo   3. Tab SQL, chay: CREATE DATABASE phone_store;
echo   4. Chon database phone_store
echo   5. Tab Import, chon file: database\schema.sql
echo   6. Tab Import, chon file: database\sample_data.sql
echo.

pause

echo.

REM Step 7: Test setup
echo [7/8] Kiem tra setup...
php check-setup.php
if %errorlevel% equ 0 (
    echo [OK] Setup hoan tat!
) else (
    echo [WARNING] Co mot so van de, hay kiem tra lai
)

echo.

REM Step 8: Instructions to start server
echo [8/8] Huong dan start server...
echo.
echo ===================================================
echo    SETUP HOAN TAT!
echo ===================================================
echo.
echo De start PHP backend:
echo.
echo   cd backend_php
echo   php -S localhost:8000
echo.
echo Sau do test:
echo   - Browser: http://localhost:8000/api/products
echo   - Hoac: curl http://localhost:8000/api/products
echo.
echo ===================================================
echo.

pause

REM Ask if user wants to start server now
echo.
set /p START_NOW="Ban co muon start server ngay bay gio? (y/n): "
if /i "%START_NOW%"=="y" (
    echo.
    echo Starting PHP server on http://localhost:8000...
    echo.
    echo Nhan Ctrl+C de stop server
    echo.
    php -S localhost:8000
) else (
    echo.
    echo OK! Ban co the start server sau bang lenh:
    echo   cd backend_php
    echo   php -S localhost:8000
    echo.
)

echo.
echo Meo meo! 🐱
pause

