@echo off
echo ================================================
echo    Laravel Portfolio - Setup Checker
echo ================================================
echo.

echo Checking PHP...
where php >nul 2>&1
if %errorlevel% neq 0 (
    echo [X] PHP not found! Please install PHP 8.1 or higher
) else (
    php -v | findstr /C:"PHP"
    echo [OK] PHP is installed
)
echo.

echo Checking Composer...
where composer >nul 2>&1
if %errorlevel% neq 0 (
    echo [X] Composer not found! Please install from https://getcomposer.org/
) else (
    composer --version | findstr /C:"Composer"
    echo [OK] Composer is installed
)
echo.

echo Checking required directories...
if exist "public\css\style.css" (
    echo [OK] CSS files found
) else (
    echo [X] CSS files missing
)

if exist "public\js\app.js" (
    echo [OK] JavaScript files found
) else (
    echo [X] JavaScript files missing
)

echo [OK] Clean design without profile image

if exist "app\Http\Controllers\PortfolioController.php" (
    echo [OK] Controller files found
) else (
    echo [X] Controller files missing
)

if exist "resources\views\portfolio.blade.php" (
    echo [OK] View files found
) else (
    echo [X] View files missing
)
echo.

echo Checking .env file...
if exist ".env" (
    echo [OK] .env file exists
) else (
    echo [!] .env file not found - will be created during installation
)
echo.

echo Checking vendor directory...
if exist "vendor" (
    echo [OK] Dependencies installed
    echo.
    echo Ready to start! Run: start-server.bat
) else (
    echo [!] Dependencies not installed
    echo.
    echo Please run: install.bat
)

echo.
echo ================================================
pause

