@echo off
REM ===================================================
REM   Phone Store API - Auto Setup Script
REM   Meo meo! 🐱
REM ===================================================

echo.
echo ===================================================
echo    PHONE STORE API - AUTO SETUP
echo ===================================================
echo.

REM Check if PHP is installed
echo [1/6] Checking PHP...
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP is not installed or not in PATH!
    echo.
    echo Please install PHP first:
    echo   - XAMPP: https://www.apachefriends.org/
    echo   - Laragon: https://laragon.org/
    echo   - PHP: https://windows.php.net/download/
    echo.
    pause
    exit /b 1
)
echo [OK] PHP is installed
php -v

REM Check if Composer is installed
echo.
echo [2/6] Checking Composer...
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [WARNING] Composer is not installed!
    echo.
    echo Please install Composer:
    echo   https://getcomposer.org/Composer-Setup.exe
    echo.
    echo After installing, run this script again.
    pause
    exit /b 1
)
echo [OK] Composer is installed
composer --version

REM Install dependencies
echo.
echo [3/6] Installing dependencies...
if not exist "vendor" (
    echo Running: composer install
    composer install
    if %errorlevel% neq 0 (
        echo [ERROR] Failed to install dependencies!
        pause
        exit /b 1
    )
    echo [OK] Dependencies installed
) else (
    echo [OK] Dependencies already installed
)

REM Create .env file
echo.
echo [4/6] Creating .env file...
if not exist ".env" (
    if exist ".env.example" (
        copy .env.example .env >nul
        echo [OK] .env file created from .env.example
        echo.
        echo IMPORTANT: Please edit .env file with your database credentials!
        echo   - DB_HOST (default: localhost)
        echo   - DB_NAME (default: phone_store)
        echo   - DB_USER (default: root)
        echo   - DB_PASSWORD (default: empty)
        echo   - JWT_SECRET (CHANGE THIS!)
        echo.
    ) else (
        echo [ERROR] .env.example not found!
        pause
        exit /b 1
    )
) else (
    echo [OK] .env file already exists
)

REM Create directories
echo.
echo [5/6] Creating directories...
if not exist "logs" mkdir logs
if not exist "uploads" mkdir uploads
echo [OK] Directories created

REM Run setup checker
echo.
echo [6/6] Running setup checker...
php check-setup.php
if %errorlevel% neq 0 (
    echo.
    echo [WARNING] Setup checker found some issues.
    echo Please fix them before starting the server.
    echo.
    pause
    exit /b 1
)

REM Success
echo.
echo ===================================================
echo    SETUP COMPLETE! 🎉
echo ===================================================
echo.
echo Next steps:
echo   1. Edit .env file with your database credentials
echo   2. Create database: CREATE DATABASE phone_store;
echo   3. Import schema: mysql -u root -p phone_store ^< ../database/schema.sql
echo   4. Start server: php -S localhost:8000
echo   5. Test API: http://localhost:8000/api
echo.
echo To start the server now, press any key...
pause >nul

echo.
echo Starting server on http://localhost:8000
echo Press Ctrl+C to stop
echo.
php -S localhost:8000

