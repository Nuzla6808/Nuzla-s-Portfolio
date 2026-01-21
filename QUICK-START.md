# 🚀 Quick Start Guide - Nuzla's Portfolio

## Option 1: Using PHP Built-in Server (Fastest for Development)

1. Open terminal in the project root directory
2. Run:
```bash
php artisan serve
```
3. Open browser and visit: `http://localhost:8000`

That's it! Your portfolio is now running! 🎉

---

## Option 2: Using XAMPP (Windows)

1. Install XAMPP from https://www.apachefriends.org/
2. Copy this project folder to `C:\xampp\htdocs\`
3. Open XAMPP Control Panel and start Apache
4. Visit: `http://localhost/Nuzla's Portfolio/public`

---

## Option 3: Using WAMP (Windows)

1. Install WAMP from http://www.wampserver.com/
2. Copy this project folder to `C:\wamp64\www\`
3. Start WAMP server
4. Visit: `http://localhost/Nuzla's Portfolio/public`

---

## 📝 Before First Run

### Install Composer Dependencies (Required)

1. Download and install Composer from https://getcomposer.org/
2. Open terminal in project root
3. Run:
```bash
composer install
```

### Generate Application Key

```bash
php artisan key:generate
```

---


## ✏️ Customize Your Content

All portfolio content is in: `app/Http/Controllers/PortfolioController.php`

Open this file and update:
- Your name, title, and contact info
- Work experiences
- Projects
- Skills
- Education

Save the file and refresh your browser!

---

## 🎨 Change Colors

Edit `public/css/style.css` and modify the CSS variables:

```css
:root {
  --accent: #00d9ff;           /* Change primary color */
  --accent-secondary: #7b68ee;  /* Change secondary color */
  --bg-primary: #0a0a0a;       /* Change background */
}
```

---

## ❓ Common Issues

### Problem: "composer: command not found"
**Solution**: Install Composer from https://getcomposer.org/

### Problem: Page shows directory listing
**Solution**: Make sure you're accessing the `public` folder or use `php artisan serve`

### Problem: Styles not loading
**Solution**: 
1. Hard refresh browser (Ctrl+F5)
2. Check that files exist in `public/css/` and `public/js/`

### Problem: Class not found errors
**Solution**: Run `composer install` and `composer dump-autoload`

---

## 📱 Test on Mobile

After starting the server, find your computer's IP address:
- Windows: Open CMD and run `ipconfig`
- Look for IPv4 Address (e.g., 192.168.1.5)
- On your phone, visit: `http://YOUR-IP:8000`

---

## 🌐 Deploy Online

### Free Hosting Options:
1. **InfinityFree** - Free PHP hosting
2. **000webhost** - Free web hosting
3. **Heroku** - Free cloud platform

Upload files and point the domain to the `public` folder!

---

## 💡 Tips

- ✅ Test on different screen sizes
- ✅ Update social media links to your profiles
- ✅ Add your actual projects and experiences
- ✅ Customize the color scheme to match your brand

---

## 🆘 Need Help?

- Check `README-LARAVEL.md` for detailed documentation
- Contact: nuzla9445@gmail.com

---

**Happy Coding! 🎉**

