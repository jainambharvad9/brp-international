# BRP International - Premium Agricultural Export Company

<p align="center">
  <strong>Fresh, Certified Agricultural Products for Global Markets</strong>
</p>

<p align="center">
  <a href="https://github.com/yourusername/brp_project"><img src="https://img.shields.io/badge/License-MIT-yellow.svg" alt="License"></a>
  <a href="#"><img src="https://img.shields.io/badge/PHP-8.2+-blue.svg" alt="PHP Version"></a>
  <a href="#"><img src="https://img.shields.io/badge/Laravel-11.0+-red.svg" alt="Laravel Version"></a>
  <a href="#"><img src="https://img.shields.io/badge/Status-Active-brightgreen.svg" alt="Status"></a>
</p>

---

## 📋 About BRP International

**BRP International** is a third-generation agricultural export business specializing in sourcing and exporting premium quality fruits, vegetables, and makhana (fox nuts) to global markets. We are committed to delivering farm-fresh, hygienic, and naturally grown produce while maintaining the highest export standards.

### 🌾 Products Offered
- 🌶️ **Green Chillies** - Fresh, pungent, export-quality
- 🍅 **Tomatoes** - Vine-ripened, nutrient-rich
- 🧅 **Onions** - Premium quality with long shelf life
- 🥔 **Potatoes** - High-grade, certified produce
- 🥬 **Drumsticks (Moringa)** - Nutrient-dense vegetables
- 🍌 **Bananas** - Fresh, premium export grade
- 🫘 **Makhana (Fox Nuts)** - High-quality processing grade

### ✅ Certifications
- **FSSAI** - Food Safety and Standards Authority of India
- **APEDA** - Agricultural and Processed Food Products Export Development Authority
- **ISO Certified** - International Quality Standards
- **IEC: EXYPP0020E** - Official Export License

---

## 🚀 Features

### Web Application
- **Modern, Responsive Design** - Mobile-first Bootstrap 5 framework
- **Product Showcase** - Interactive carousel with product details
- **Certificate Management** - Display and download export certifications
- **Blog Section** - Agricultural insights and company updates
- **Contact Management** - Integrated contact forms with email notifications
- **Admin Dashboard** - Manage products, certificates, and content
- **SEO Optimized** - Meta tags, structured data, and fast loading

### Technology Stack
- **Backend**: Laravel 11.x
- **Frontend**: Bootstrap 5, Blade Templating
- **Database**: MySQL with Laravel Eloquent ORM
- **Build Tools**: Vite, npm
- **Styling**: Custom CSS with modern animations
- **Icons**: Bootstrap Icons

---

## 📦 Installation

### Prerequisites
- PHP 8.2 or higher
- MySQL 5.7 or higher
- Node.js 16+ and npm
- Composer

### Setup Instructions

1. **Clone the repository**
```bash
git clone https://github.com/yourusername/brp_project.git
cd brp_project
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node dependencies**
```bash
npm install
```

4. **Create environment file**
```bash
cp .env.example .env
```

5. **Generate application key**
```bash
php artisan key:generate
```

6. **Configure database** (Edit `.env`)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=brp_project
DB_USERNAME=root
DB_PASSWORD=
```

7. **Run migrations and seeders**
```bash
php artisan migrate
php artisan db:seed
```

8. **Build frontend assets**
```bash
npm run build
```

9. **Start development server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

---

## 🛠️ Development

### For Development
```bash
npm run dev
```

### For Production
```bash
npm run build
php artisan optimize
```

---

## 📁 Project Structure

```
brp_project/
├── app/
│   ├── Http/Controllers/      # Application controllers
│   ├── Models/                 # Eloquent models
│   └── Providers/              # Service providers
├── resources/
│   ├── css/                    # Stylesheets
│   ├── js/                     # JavaScript files
│   └── views/                  # Blade templates
│       ├── pages/              # Page templates
│       ├── components/         # Reusable components
│       └── layouts/            # Base layouts
├── database/
│   ├── migrations/             # Database migrations
│   ├── seeders/                # Database seeders
│   └── factories/              # Model factories
├── public/
│   ├── images/                 # Product images
│   ├── documents/              # Certificates & documents
│   └── logo/                   # Company logos
├── routes/                     # Application routes
├── config/                     # Configuration files
└── storage/                    # File storage
```

---

## 📱 Main Pages

### Public Pages
- **Home** (`/`) - Landing page with product carousel and features
- **Products** (`/products`) - Product listing and details
- **Certificates** (`/certificates`) - Export certifications and licenses
- **Blog** (`/blog`) - Agricultural news and insights
- **Contact** (`/contact`) - Contact form and company information
- **About** (`/about`) - Company history and mission

### Admin Dashboard
- **Product Management** - Create, update, delete products
- **Certificate Management** - Manage certifications
- **Blog Management** - Post management and publishing
- **Contact Messages** - View and manage inquiries
- **Analytics** - Traffic and performance metrics

---

## 🔧 Configuration

### Environment Variables (.env)
```env
APP_NAME="BRP International"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=brp_project
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_FROM_ADDRESS=brpinternational7511@gmail.com
MAIL_FROM_NAME="BRP International"
```

---

## 📧 Contact Information

**BRP International**

📍 **Address**: Milanpara, Khusibaugh, Purnia East, Purnia, Bihar 854305, India

📧 **Email**: brpinternational7511@gmail.com

📱 **WhatsApp**: +91 8058001915

🔗 **Instagram**: [@brp_international](https://www.instagram.com/brp_international)

---

## 📄 License

This project is licensed under the **MIT License** - see the LICENSE file for details.

---

## 🤝 Support

For technical support or inquiries:
- Email: brpinternational7511@gmail.com
- WhatsApp: +91 8058001915

---

## 🎯 Contributing

We welcome contributions to improve this project. Please feel free to submit pull requests or report issues through GitHub.

---

## 📊 Current Status

✅ **Production Ready**  
✅ **All Certifications Active**  
✅ **SEO Optimized**  
✅ **Mobile Responsive**  
✅ **Regular Updates**

---

**Last Updated**: March 2026  
**Maintained By**: BRP International Team

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
