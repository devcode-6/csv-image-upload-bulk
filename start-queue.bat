@echo off
echo Starting Laravel Queue Worker...
echo Press Ctrl+C to stop
echo.

:loop
php artisan queue:work --timeout=60 --sleep=3 --tries=3
echo Queue worker stopped. Restarting in 5 seconds...
timeout /t 5 /nobreak > nul
goto loop
