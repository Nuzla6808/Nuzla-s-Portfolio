@echo off
echo ═══════════════════════════════════════════════════════════
echo    Preparing Laravel Portfolio for InfinityFree Deployment
echo    Domain: nuzlanawshad.kesug.com
echo ═══════════════════════════════════════════════════════════
echo.

echo [STEP 1] Checking for Composer...
where composer >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Composer not found!
    echo Please install Composer first.
    pause
    exit /b 1
)
echo ✓ Composer found
echo.

echo [STEP 2] Installing production dependencies...
echo This may take a few minutes...
call composer install --optimize-autoloader --no-dev
if %errorlevel% neq 0 (
    echo ERROR: Failed to install dependencies
    pause
    exit /b 1
)
echo ✓ Dependencies installed
echo.

echo [STEP 3] Caching configuration...
php artisan config:cache
if %errorlevel% neq 0 (
    echo WARNING: Config cache failed (this is OK for InfinityFree)
)
echo.

echo [STEP 4] Caching routes...
php artisan route:cache
if %errorlevel% neq 0 (
    echo WARNING: Route cache failed (this is OK for InfinityFree)
)
echo.

echo [STEP 5] Caching views...
php artisan view:cache
if %errorlevel% neq 0 (
    echo WARNING: View cache failed (this is OK for InfinityFree)
)
echo.

echo ═══════════════════════════════════════════════════════════
echo    Preparation Complete!
echo ═══════════════════════════════════════════════════════════
echo.
echo NEXT STEPS:
echo.
echo 1. Open .env and update these lines:
echo    APP_ENV=production
echo    APP_DEBUG=false
echo    APP_URL=http://nuzlanawshad.kesug.com
echo.
echo 2. Read DEPLOY-TO-INFINITYFREE.md for full instructions
echo.
echo 3. Use FileZilla to upload files via FTP
echo.
echo 4. Follow the deployment-checklist.txt
echo.
echo ═══════════════════════════════════════════════════════════
pause

