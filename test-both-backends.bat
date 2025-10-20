@echo off
REM ===================================================
REM   Test Both Backends - Node.js vs PHP
REM   Meo meo! 🐱
REM ===================================================

echo.
echo ===================================================
echo    TESTING BOTH BACKENDS
echo ===================================================
echo.

REM Test Node.js Backend
echo [1/2] Testing Node.js Backend (port 3000)...
echo.

curl -s http://localhost:3000/api/products?limit=1 > nul 2>&1
if %errorlevel% equ 0 (
    echo [OK] Node.js backend is running
    echo URL: http://localhost:3000/api
    curl -s http://localhost:3000/api/products?limit=1
) else (
    echo [ERROR] Node.js backend is NOT running!
    echo.
    echo To start Node.js backend:
    echo   cd backend
    echo   npm run dev
)

echo.
echo ---------------------------------------------------
echo.

REM Test PHP Backend
echo [2/2] Testing PHP Backend (port 8000)...
echo.

curl -s http://localhost:8000/api/products?limit=1 > nul 2>&1
if %errorlevel% equ 0 (
    echo [OK] PHP backend is running
    echo URL: http://localhost:8000/api
    curl -s http://localhost:8000/api/products?limit=1
) else (
    echo [ERROR] PHP backend is NOT running!
    echo.
    echo To start PHP backend:
    echo   cd backend_php
    echo   php -S localhost:8000
)

echo.
echo ===================================================
echo    SUMMARY
echo ===================================================
echo.

REM Check both
curl -s http://localhost:3000/api/products?limit=1 > nul 2>&1
set NODE_STATUS=%errorlevel%

curl -s http://localhost:8000/api/products?limit=1 > nul 2>&1
set PHP_STATUS=%errorlevel%

if %NODE_STATUS% equ 0 (
    echo [OK] Node.js: Running on port 3000
) else (
    echo [X]  Node.js: Not running
)

if %PHP_STATUS% equ 0 (
    echo [OK] PHP: Running on port 8000
) else (
    echo [X]  PHP: Not running
)

echo.

if %NODE_STATUS% equ 0 if %PHP_STATUS% equ 0 (
    echo ===================================================
    echo    BOTH BACKENDS ARE RUNNING! 🎉
    echo ===================================================
    echo.
    echo You can now toggle between them in Flutter:
    echo   File: mobile_app/lib/constants/api_constants.dart
    echo   Change: _usePhpBackend = false/true
    echo.
    echo Node.js: _usePhpBackend = false
    echo PHP:     _usePhpBackend = true
    echo.
) else (
    echo ===================================================
    echo    SOME BACKENDS ARE NOT RUNNING
    echo ===================================================
    echo.
    echo Please start the missing backend(s):
    echo.
    if %NODE_STATUS% neq 0 (
        echo Start Node.js:
        echo   cd backend
        echo   npm run dev
        echo.
    )
    if %PHP_STATUS% neq 0 (
        echo Start PHP:
        echo   cd backend_php
        echo   php -S localhost:8000
        echo.
    )
)

echo ===================================================
pause

