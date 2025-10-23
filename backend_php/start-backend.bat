@echo off
echo ========================================
echo   PHP BACKEND AUTO-RESTART
echo ========================================
echo.
echo Backend dang chay tren: http://0.0.0.0:3000
echo Nhan Ctrl+C de dung.
echo.

:loop
php -S 0.0.0.0:3000
echo.
echo [!] Backend da tat. Tu dong khoi dong lai sau 3 giay...
timeout /t 3 /nobreak >nul
goto loop

