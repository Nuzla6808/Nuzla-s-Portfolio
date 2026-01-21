# Nuzla Nawshad - Laravel Portfolio

A modern, professional portfolio website built with Laravel featuring a dark theme, smooth animations, and fully responsive design.

## 🌟 Features

- **Modern Design**: Dark theme with cyan and purple gradient accents
- **Responsive Layout**: Fully responsive design that works on all devices
- **Smooth Animations**: Engaging scroll animations and hover effects
- **Professional Sections**:
  - Clean centered hero section
  - Professional experience timeline
  - Featured projects showcase
  - Technical and soft skills display
  - Education background
  - Contact information with references
  - Social media links

## 🛠️ Tech Stack

- **Backend**: Laravel 10.x
- **Frontend**: Blade Templates, HTML5, CSS3, JavaScript
- **Fonts**: Google Fonts (Inter & Poppins)
- **Icons**: Font Awesome 6.4.0

## 📋 Prerequisites

- PHP >= 8.1
- Composer
- Web server (Apache/Nginx)
- Optional: MySQL (if you plan to add dynamic features)

## 🚀 Installation

1. **Clone the repository**
```bash
cd "Nuzla's Portfolio"
```

2. **Install dependencies**
```bash
composer install
```

3. **Set up environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Set up the web server**

### Using PHP Built-in Server (Development)
```bash
php artisan serve
```
Then visit: `http://localhost:8000`

### Using XAMPP/WAMP (Windows)
- Place the project folder in `htdocs` or `www` directory
- Access via: `http://localhost/Nuzla's Portfolio/public`

### Using Apache
- Configure your virtual host to point to the `public` directory
- Example Apache configuration:
```apache
<VirtualHost *:80>
    ServerName nuzla-portfolio.local
    DocumentRoot "C:/path/to/Nuzla's Portfolio/public"
    <Directory "C:/path/to/Nuzla's Portfolio/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## 📁 Project Structure

```
Nuzla's Portfolio/
├── app/
│   └── Http/
│       └── Controllers/
│           └── PortfolioController.php    # Main controller
├── public/
│   ├── css/
│   │   └── style.css                      # All styles
│   ├── js/
│   │   └── app.js                         # Interactions & animations
│   ├── images/
│   │   └── profile.jpg                    # Profile image
│   └── index.php                          # Entry point
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php              # Main layout
│       ├── components/
│       │   ├── header.blade.php           # Navigation header
│       │   ├── hero.blade.php             # Hero section
│       │   ├── experience.blade.php       # Work experience
│       │   ├── projects.blade.php         # Projects showcase
│       │   ├── skills.blade.php           # Skills section
│       │   ├── education.blade.php        # Education timeline
│       │   ├── contact.blade.php          # Contact section
│       │   └── footer.blade.php           # Footer
│       └── portfolio.blade.php            # Main page
├── routes/
│   └── web.php                            # Web routes
├── .env                                   # Environment configuration
├── composer.json                          # PHP dependencies
└── README-LARAVEL.md                      # This file
```

## 🎨 Customization

### Update Profile Information

Edit the data array in `app/Http/Controllers/PortfolioController.php`:

```php
'profile' => [
    'name' => 'Your Name',
    'title' => 'Your Title',
    'email' => 'your@email.com',
    // ... more fields
],
```

### Update Experiences

Modify the `experiences` array in the controller:

```php
'experiences' => [
    [
        'title' => 'Job Title',
        'company' => 'Company Name',
        'period' => 'Start - End',
        'responsibilities' => [...]
    ],
],
```

### Update Projects

Edit the `projects` array:

```php
'projects' => [
    [
        'title' => 'Project Name',
        'description' => 'Project description',
        'tags' => ['Tag1', 'Tag2'],
        'link' => 'project-url'
    ],
],
```

### Change Colors

Edit CSS variables in `public/css/style.css`:

```css
:root {
  --bg-primary: #0a0a0a;
  --bg-secondary: #111111;
  --bg-card: #1a1a1a;
  --text-primary: #ffffff;
  --text-secondary: #b0b0b0;
  --accent: #00d9ff;
  --accent-secondary: #7b68ee;
}
```

### Clean Design

The portfolio features a clean, text-centered design without profile images.

## 📱 Responsive Design

The portfolio is fully responsive with breakpoints at:
- Desktop: > 968px
- Tablet: 768px - 968px
- Mobile: < 768px

## ✨ Features Details

### Sections

1. **Header**: Fixed navigation with smooth scroll
2. **Hero**: Clean centered introduction section
3. **Experience**: Professional work history with responsibilities
4. **Projects**: Featured projects with descriptions and tags
5. **Skills**: Technical skills grid + soft skills tags
6. **Education**: Academic qualifications timeline
7. **Contact**: Contact information and professional references
8. **Footer**: Social links and copyright

### Animations

- Smooth scroll animations on page load
- Hover effects on cards and buttons
- Parallax effect on background orbs
- Heartbeat animation on footer
- Floating animations on profile section

## 🔧 Troubleshooting

### CSS/JS not loading
- Ensure `APP_URL` in `.env` matches your local URL
- Clear browser cache
- Check file permissions

### Blank page
- Check PHP error logs
- Ensure `.htaccess` is present in `public` folder
- Verify Apache mod_rewrite is enabled

### Images not showing
- Check image path in `public/images/`
- Verify file permissions

## 🌐 Deployment

### Deploy to Production

1. Upload files to your server
2. Point domain to `public` directory
3. Update `.env`:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com
   ```
4. Run:
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

## 📞 Contact

- **Email**: nuzla9445@gmail.com
- **Phone**: +94 77 713 6277
- **LinkedIn**: [Nuzla Nawshad](https://www.linkedin.com/in/nuzla-nawshad)
- **GitHub**: [Nuzla6808](https://github.com/Nuzla6808)

## 📝 License

© 2026 Nuzla Nawshad. All rights reserved.

## 🙏 Credits

Built with ❤️ using Laravel and modern web technologies.

---

**Happy New Year 2026!** 🎉

