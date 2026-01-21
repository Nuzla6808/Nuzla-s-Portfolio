@echo off
echo ================================================
echo    Nuzla's Portfolio - Laravel Installation
echo ================================================
echo.

echo [1/3] Checking Composer...
where composer >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Composer not found!
    echo Please install Composer from: https://getcomposer.org/
    echo.
    pause
    exit /b 1
)
echo Composer found!
echo.

echo [2/3] Installing dependencies...
call composer install
if %errorlevel% neq 0 (
    echo ERROR: Failed to install dependencies
    pause
    exit /b 1
)
echo.

echo [3/3] Generating application key...
php artisan key:generate
echo.

echo ================================================
echo    Installation Complete! 
echo ================================================
echo.
echo To start the development server, run:
echo    php artisan serve
echo.
echo Then visit: http://localhost:8000
echo.
echo See QUICK-START.md for more options!
echo ================================================
pause

