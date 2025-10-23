@echo off
REM ===================================================
REM   Start PHP Backend Server
REM   Meo meo! 🐱
REM ===================================================

echo.
echo ===================================================
echo    START PHP BACKEND SERVER
echo ===================================================
echo.

REM Add PHP to PATH for this session
set PATH=%PATH%;D:\xampp\php

REM Check PHP
echo [1/3] Kiem tra PHP...
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP khong hoat dong!
    echo.
    echo Hay dam bao:
    echo   1. Da cai XAMPP vao D:\xampp
    echo   2. File D:\xampp\php\php.exe ton tai
    echo.
    pause
    exit /b 1
)

echo [OK] PHP hoat dong!
php -v
echo.

REM Check MySQL
echo [2/3] Kiem tra MySQL...
echo.
echo [INFO] Hay dam bao MySQL dang chay trong XAMPP Control Panel
echo.

REM Start server
echo [3/3] Start server...
echo.
echo ===================================================
echo    SERVER DANG CHAY
echo ===================================================
echo.
echo URL: http://localhost:8000
echo.
echo Test API:
echo   - Browser: http://localhost:8000/api/products
echo   - Login: http://localhost:8000/api/auth/login
echo.
echo Nhan Ctrl+C de stop server
echo.
echo ===================================================
echo.

cd backend_php
php -S localhost:8000

