# Varahi Infratech Website

A modern, fast, SEO-friendly, fully responsive construction company website built with Core PHP 8.2, MySQL (PDO), Bootstrap 5, JavaScript, and PHPMailer.

## Tech Stack

- **Frontend:** HTML5, CSS3, Bootstrap 5, JavaScript, AOS Animation, Swiper Slider, GLightbox, Font Awesome
- **Backend:** Core PHP 8.2, PDO (Prepared Statements)
- **Database:** MySQL
- **Email:** PHPMailer (SMTP)
- **Hosting:** Hostinger Shared Hosting

## Features

- Responsive, premium design with modern UI/UX
- SEO optimized with meta tags, Open Graph, Twitter Cards, Schema.org
- Dynamic project portfolio with categories and filtering
- Contact form with enquiry management
- Email notifications for enquiries
- Secure admin dashboard
- Project management (CRUD)
- Enquiry management with search, filter, status tracking
- Admin user management (Super Admin role)
- Site settings management
- Lazy loading, animations, lightbox gallery
- WhatsApp floating button, call button, back to top

## Installation

### 1. Database

1. Create a MySQL database named `varahi_infratech`
2. Import `database/varahi.sql` into your database

### 2. Configuration

Edit `config/database.php` and update database credentials:

```php
private $host = 'localhost';
private $db_name = 'varahi_infratech';
private $username = 'your_username';
private $password = 'your_password';
```

Edit `config/config.php` and update:

```php
define('BASE_URL', 'https://yourdomain.com');
```

Edit `config/mail.php` and update SMTP settings:

```php
'host'       => 'smtp.hostinger.com',
'username'   => 'info@varahiinfratech.com',
'password'   => 'your-smtp-password',
```

### 3. Upload

Upload all files to your hosting server's public_html directory.

### 4. Directories

Ensure the following directories have write permissions (0755):

- `uploads/projects/`

### 5. Admin Login

Navigate to `https://yourdomain.com/admin/login.php`

**Default Credentials:**
- Email: admin@varahiinfratech.com
- Password: admin@123

## Folder Structure

```
/
├── index.php
├── about.php
├── services.php
├── projects.php
├── project-detail.php
├── contact.php
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── logout.php
│   ├── profile.php
│   ├── projects/
│   ├── enquiries/
│   ├── users/
│   └── settings/
├── api/
├── config/
├── includes/
├── uploads/projects/
├── assets/
├── database/
├── email-templates/
└── vendor/ (PHPMailer)
```

## Security

- PDO prepared statements for all database queries
- Password hashing with bcrypt
- Session-based authentication
- Input validation and sanitization
- XSS prevention with htmlspecialchars
- CSRF protection
- File upload validation
- Directory listing disabled
- Sensitive files protected via .htaccess

## Performance

- Lazy loading images
- Optimized CSS and JavaScript
- Browser caching via .htaccess
- Gzip compression
- Minified third-party assets via CDN
- Optimized SQL queries with indexes

## License

Private - All rights reserved. Varahi Infratech.
