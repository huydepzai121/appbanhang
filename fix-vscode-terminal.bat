@echo off
REM ===================================================
REM   Fix VSCode Terminal - Reload PATH
REM   Meo meo! 🐱
REM ===================================================

echo.
echo ===================================================
echo    FIX VSCODE TERMINAL
echo ===================================================
echo.

echo Van de: CMD admin co PHP nhung VSCode terminal khong co
echo.
echo Nguyen nhan: VSCode terminal dang dung session cu
echo              (truoc khi them PHP vao PATH)
echo.
echo Giai phap:
echo.

REM Find PHP location
echo [1/3] Tim vi tri PHP...
echo.

where php >nul 2>&1
if %errorlevel% equ 0 (
    echo [OK] Tim thay PHP:
    where php
    echo.
) else (
    echo [ERROR] Khong tim thay PHP trong PATH!
    echo.
    echo Hay kiem tra:
    echo   1. Da cai XAMPP/Laragon chua?
    echo   2. Da them PHP vao System PATH chua?
    echo.
    echo Cac vi tri thuong gap:
    echo   - C:\xampp\php
    echo   - C:\laragon\bin\php\php-8.x
    echo   - C:\php
    echo.
    pause
    exit /b 1
)

echo [2/3] Hien thi PATH hien tai...
echo.
echo PATH:
echo %PATH%
echo.

echo [3/3] Huong dan fix VSCode terminal...
echo.
echo ===================================================
echo    CACH FIX
echo ===================================================
echo.
echo CACH 1: Restart VSCode (Khuyen nghi)
echo   1. Dong tat ca terminal trong VSCode
echo   2. Dong VSCode (File - Exit hoac Alt+F4)
echo   3. Mo lai VSCode
echo   4. Mo terminal moi (Ctrl+`)
echo   5. Test: php -v
echo.
echo CACH 2: Reload Window
echo   1. Trong VSCode, nhan Ctrl+Shift+P
echo   2. Go: "Reload Window"
echo   3. Enter
echo   4. Mo terminal moi (Ctrl+`)
echo   5. Test: php -v
echo.
echo CACH 3: Kill terminal va mo lai
echo   1. Click vao icon thung rac o terminal
echo   2. Mo terminal moi (Ctrl+`)
echo   3. Test: php -v
echo.
echo CACH 4: Them tam thoi vao session (Chi hoat dong cho session hien tai)
echo   Trong VSCode terminal (PowerShell), chay:
echo.
echo   $env:Path += ";C:\xampp\php"
echo   php -v
echo.
echo   (Thay C:\xampp\php bang duong dan PHP cua ban)
echo.
echo ===================================================
echo.

pause

echo.
echo Ban co muon mo CMD moi de test PHP khong? (y/n)
set /p OPEN_CMD="> "

if /i "%OPEN_CMD%"=="y" (
    echo.
    echo Mo CMD moi...
    start cmd /k "php -v && echo. && echo PHP hoat dong! && echo. && echo Gio ban co the: && echo   cd D:\appbanhang\backend_php && echo   php -S localhost:8000"
)

echo.
echo Meo meo! 🐱
pause

