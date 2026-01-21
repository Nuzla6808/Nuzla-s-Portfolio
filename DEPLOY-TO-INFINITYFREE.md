# 🚀 Deploy to InfinityFree Hosting

## Your Domain: nuzlanawshad.kesug.com

This guide will help you deploy your Laravel portfolio to InfinityFree hosting.

---

## 📋 Pre-Deployment Checklist

Before uploading, let's prepare your files:

1. ✅ Set environment to production
2. ✅ Optimize Laravel for production
3. ✅ Upload files via FTP
4. ✅ Configure the domain

---

## Step 1: Update .env for Production

Open `.env` and change these settings:

```env
APP_NAME="Nuzla's Portfolio"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://nuzlanawshad.kesug.com

LOG_CHANNEL=stack
LOG_LEVEL=error
```

**Important**: Keep your existing `APP_KEY` - don't change it!

---

## Step 2: Optimize Laravel (Run on your computer)

Open terminal in project folder and run:

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Step 3: Get Your InfinityFree FTP Details

1. Login to your InfinityFree Control Panel (VistaPanel)
2. Go to **FTP Accounts** or **FTP Details**
3. Note down:
   - **FTP Hostname**: (e.g., ftpupload.net)
   - **FTP Username**: Your account username
   - **FTP Password**: Your password
   - **FTP Port**: Usually 21

---

## Step 4: Upload Files Structure

**IMPORTANT**: InfinityFree uses a special folder structure!

### Your InfinityFree File Manager will show:
```
/htdocs/          ← Your public web folder (root)
/private/         ← For private files (if available)
```

### Upload Strategy:

#### Option A: Simple Upload (Recommended for InfinityFree)

Upload everything to `/htdocs/` and modify the structure:

1. **Upload all Laravel files** to `/htdocs/`
2. **Move public folder contents**:
   - Move everything from `/htdocs/public/` to `/htdocs/`
   - Delete the empty `/htdocs/public/` folder

3. **Update index.php** (I'll create a modified version for you below)

#### Your final structure in `/htdocs/`:
```
/htdocs/
  ├── css/              ← from public/css/
  ├── js/               ← from public/js/
  ├── images/           ← from public/images/
  ├── index.php         ← modified from public/index.php
  ├── .htaccess         ← from public/.htaccess
  ├── app/
  ├── bootstrap/
  ├── config/
  ├── resources/
  ├── routes/
  ├── storage/
  ├── vendor/
  ├── .env
  ├── artisan
  └── composer.json
```

---

## Step 5: Modified index.php for InfinityFree

Replace the content of `index.php` in `/htdocs/` with:

```php
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
*/

if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/

require __DIR__.'/vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
```

---

## Step 6: Upload via FTP

### Using FileZilla (Recommended):

1. **Download FileZilla**: https://filezilla-project.org/
2. **Connect**:
   - Host: Your FTP hostname
   - Username: Your FTP username
   - Password: Your FTP password
   - Port: 21
3. **Upload**:
   - Navigate to `/htdocs/` on the remote side
   - Upload all files from your project folder
   - This will take 10-30 minutes depending on your connection

### Upload Order (Important):
1. First: Upload vendor folder (largest, takes longest)
2. Then: Upload all other folders and files
3. Last: Upload `.env` file

---

## Step 7: Set File Permissions

In FileZilla or InfinityFree File Manager:

Set these folders to **755** or **777** permissions:
- `/htdocs/storage/`
- `/htdocs/storage/framework/`
- `/htdocs/storage/framework/cache/`
- `/htdocs/storage/framework/sessions/`
- `/htdocs/storage/framework/views/`
- `/htdocs/storage/logs/`
- `/htdocs/bootstrap/cache/`

**How to set permissions in FileZilla**:
- Right-click folder → File Permissions
- Check: Read, Write, Execute for Owner
- Numeric value: 755 or 777

---

## Step 8: Update .htaccess (Optional)

If you have issues, update `.htaccess` in `/htdocs/`:

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Disable directory browsing
Options -Indexes

# Protect sensitive files
<FilesMatch "^\.">
    Order allow,deny
    Deny from all
</FilesMatch>

<FilesMatch "(composer\.json|composer\.lock|\.env)$">
    Order allow,deny
    Deny from all
</FilesMatch>
```

---

## Step 9: Test Your Website

1. Visit: **http://nuzlanawshad.kesug.com**
2. Check all sections work
3. Test navigation
4. Test responsive design on mobile

---

## 🔧 Troubleshooting

### Problem: Blank page / 500 Error
**Solution**:
1. Check file permissions on storage and bootstrap/cache
2. Make sure .env exists with APP_KEY
3. Check error logs in InfinityFree control panel

### Problem: CSS/JS not loading
**Solution**:
1. Check that css/, js/ folders are in `/htdocs/` root
2. Update APP_URL in .env to match your domain
3. Clear browser cache (Ctrl+F5)

### Problem: "No input file specified"
**Solution**:
1. Check .htaccess is uploaded to `/htdocs/`
2. Verify mod_rewrite is enabled (usually is on InfinityFree)
3. Check index.php paths are correct

### Problem: Routes not working
**Solution**:
1. Delete cached files: `bootstrap/cache/*.php`
2. Don't cache routes on shared hosting - skip route:cache

---

## 📝 Important Notes for InfinityFree

⚠️ **Limitations to be aware of**:
- InfinityFree has a "hits limit" (requests per hour)
- CPU usage limits apply
- Some PHP functions may be disabled
- No SSH access (only FTP)
- No command-line access
- Database is optional (not needed for your portfolio)

✅ **Good news**:
- Your portfolio is static content (no database needed)
- PHP 8.x is supported
- Free SSL certificates available
- Good for portfolio websites

---

## 🎉 Post-Deployment

### Enable SSL (HTTPS):

1. Go to InfinityFree Control Panel
2. Find **SSL Certificates** or **GoGetSSL**
3. Install free SSL for your domain
4. Update .env: `APP_URL=https://nuzlanawshad.kesug.com`

### Update Links:
After SSL is enabled, all your buttons and links will automatically work with HTTPS.

---

## 🆘 Need Help?

- **InfinityFree Forum**: https://forum.infinityfree.net/
- **Support**: Check InfinityFree knowledge base
- **Laravel Docs**: https://laravel.com/docs

---

## ✅ Quick Checklist

Before going live:
- [ ] .env set to production mode (APP_ENV=production, APP_DEBUG=false)
- [ ] APP_URL matches your domain
- [ ] All files uploaded to /htdocs/
- [ ] Public folder contents moved to root
- [ ] index.php updated
- [ ] Storage folders have correct permissions
- [ ] Website loads correctly
- [ ] All sections work
- [ ] Test on mobile devices
- [ ] SSL enabled (optional but recommended)

---

**Your portfolio will be live at**: http://nuzlanawshad.kesug.com 🚀

Good luck with your deployment!

