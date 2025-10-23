@echo off
REM ===================================================
REM   Remove Node.js Backend - Chuyển sang PHP rồi
REM   Meo meo! 🐱
REM ===================================================

echo.
echo ===================================================
echo    XOA BACKEND NODE.JS
echo ===================================================
echo.
echo Dang chuyen sang PHP backend, xoa backend Node.js...
echo.

REM Pause to allow user to close any programs using the files
echo QUAN TRONG: Truoc khi xoa, hay:
echo   1. Dong VSCode (neu dang mo thu muc backend)
echo   2. Dong File Explorer (neu dang mo thu muc backend)
echo   3. Stop backend server (neu dang chay)
echo.
pause

echo.
echo [1/6] Xoa thu muc backend...
if exist "backend" (
    rd /s /q "backend" 2>nul
    if exist "backend" (
        echo [ERROR] Khong the xoa thu muc backend!
        echo         Co the dang duoc su dung boi chuong trinh khac.
        echo.
        echo Hay thu:
        echo   1. Dong tat ca chuong trinh dang mo thu muc backend
        echo   2. Chay lai script nay
        echo.
        pause
        exit /b 1
    ) else (
        echo [OK] Da xoa thu muc backend
    )
) else (
    echo [SKIP] Thu muc backend khong ton tai
)

echo.
echo [2/6] Xoa file compare-backends.js...
if exist "compare-backends.js" (
    del /f /q "compare-backends.js" 2>nul
    echo [OK] Da xoa compare-backends.js
) else (
    echo [SKIP] File compare-backends.js khong ton tai
)

echo.
echo [3/6] Xoa file test-both-backends.bat...
if exist "test-both-backends.bat" (
    del /f /q "test-both-backends.bat" 2>nul
    echo [OK] Da xoa test-both-backends.bat
) else (
    echo [SKIP] File test-both-backends.bat khong ton tai
)

echo.
echo [4/6] Xoa file package.json (root)...
if exist "package.json" (
    del /f /q "package.json" 2>nul
    echo [OK] Da xoa package.json
) else (
    echo [SKIP] File package.json khong ton tai
)

echo.
echo [5/6] Xoa file package-lock.json (root)...
if exist "package-lock.json" (
    del /f /q "package-lock.json" 2>nul
    echo [OK] Da xoa package-lock.json
) else (
    echo [SKIP] File package-lock.json khong ton tai
)

echo.
echo [6/6] Xoa thu muc node_modules (root)...
if exist "node_modules" (
    echo Dang xoa node_modules (co the mat vai phut)...
    rd /s /q "node_modules" 2>nul
    if exist "node_modules" (
        echo [WARNING] Khong the xoa hoan toan node_modules
        echo            Mot so file co the dang duoc su dung
    ) else (
        echo [OK] Da xoa thu muc node_modules
    )
) else (
    echo [SKIP] Thu muc node_modules khong ton tai
)

echo.
echo ===================================================
echo    HOAN THANH!
echo ===================================================
echo.
echo Da xoa cac file lien quan den backend Node.js:
echo   [x] backend/
echo   [x] compare-backends.js
echo   [x] test-both-backends.bat
echo   [x] package.json
echo   [x] package-lock.json
echo   [x] node_modules/
echo.
echo Du an chi con PHP backend (backend_php/)
echo.
echo Luu y: File nay (remove-nodejs-backend.bat) van con.
echo        Ban co the xoa thu cong neu muon.
echo.
echo ===================================================
pause

