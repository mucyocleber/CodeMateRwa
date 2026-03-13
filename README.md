# CodeMateRwa

<div align="center">
  <img src="images/logo/logo.png" alt="CodeMateRwa Logo" width="200" height="200">
  
  <h3>🚀 Empowering Rwanda's Tech Innovation</h3>
  
  [![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
  [![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://mysql.com)
  [![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=flat-square&logo=javascript&logoColor=black)](https://javascript.com)
  [![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3+-7952B3?style=flat-square&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
  [![License](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)
</div>

---

## 📋 Table of Contents

- [About](#about)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Admin Panel](#admin-panel)
- [API Documentation](#api-documentation)
- [Contributing](#contributing)
- [License](#license)
- [Contact](#contact)

---

## 🎯 About

**CodeMateRwa** is Rwanda's premier technology company website, designed to showcase innovative digital solutions and foster the next generation of tech talent. This comprehensive web platform serves as both a corporate website and a community hub for Rwanda's growing tech ecosystem.

### 🌟 Mission
To democratize technology access across Rwanda and East Africa by delivering world-class digital solutions that empower businesses, transform communities, and drive sustainable economic growth.

### 🔮 Vision
To establish Rwanda as the Silicon Valley of Africa by 2030, where cutting-edge technology solutions are born, world-class talent is nurtured, and digital innovation drives inclusive economic prosperity.

---

## ✨ Features

### 🎨 Frontend Features
- **Modern Responsive Design** - Mobile-first approach with stunning UI/UX
- **Interactive Hero Section** - Dynamic animations and engaging content
- **Service Showcase** - Comprehensive service portfolio with detailed descriptions
- **Project Gallery** - Interactive portfolio with filtering and search capabilities
- **Team Profiles** - Professional team member showcases
- **Blog System** - Content management with categories and tags
- **Event Management** - Upcoming events and registration system
- **Contact Forms** - Multiple contact methods with form validation
- **Newsletter Subscription** - Email marketing integration
- **Testimonials** - Client feedback and success stories
- **Dark/Light Mode** - Theme switching capability
- **Multi-language Support** - Internationalization ready

### 🔧 Backend Features
- **Admin Dashboard** - Comprehensive content management system
- **User Management** - Role-based access control (RBAC)
- **Content Management** - Articles, events, projects, and services
- **File Upload System** - Image and document management
- **Email System** - SMTP integration with multiple providers
- **Analytics Dashboard** - Real-time statistics and insights
- **Security Features** - SQL injection protection, XSS prevention
- **API Endpoints** - RESTful API for mobile app integration
- **Database Optimization** - Efficient queries and caching
- **Backup System** - Automated database backups

### 🚀 Advanced Features
- **AI Chat Widget** - Intelligent customer support
- **Push Notifications** - Real-time updates and alerts
- **Social Media Integration** - Seamless social sharing
- **SEO Optimization** - Search engine friendly structure
- **Performance Monitoring** - System health tracking
- **Internship Portal** - Application and management system
- **Partner Management** - Business partnership tracking
- **Event Registration** - Online event booking system

---

## 🛠 Tech Stack

### Frontend
- **HTML5** - Semantic markup and accessibility
- **CSS3** - Modern styling with Flexbox and Grid
- **JavaScript (ES6+)** - Interactive functionality
- **Bootstrap 5** - Responsive framework
- **Font Awesome** - Icon library
- **AOS (Animate On Scroll)** - Scroll animations

### Backend
- **PHP 8.0+** - Server-side scripting
- **MySQL 8.0+** - Relational database
- **PDO** - Database abstraction layer
- **PHPMailer** - Email handling
- **JWT** - Authentication tokens

### Development Tools
- **XAMPP** - Local development environment
- **Git** - Version control
- **Composer** - Dependency management (optional)
- **VS Code** - Recommended IDE

### Third-party Integrations
- **Google OAuth** - Social authentication
- **Gmail API** - Email services
- **Google Analytics** - Website analytics
- **reCAPTCHA** - Spam protection
- **Cloudflare** - CDN and security

---

## 📁 Project Structure

```
codematerwa/
├── 📁 admin/                    # Admin panel
│   ├── 📁 api/                  # Admin API endpoints
│   ├── 📁 articles/             # Article management
│   ├── 📁 events/               # Event management
│   ├── 📁 users/                # User management
│   ├── 📁 projects/             # Project management
│   ├── 📁 includes/             # Admin includes
│   └── dashboard.php            # Main dashboard
├── 📁 assets/                   # Static assets
│   ├── 📁 css/                  # Stylesheets
│   ├── 📁 js/                   # JavaScript files
│   └── 📁 images/               # Image assets
├── 📁 auth/                     # Authentication system
│   ├── login.php                # User login
│   ├── register.php             # User registration
│   └── google-signin.php        # OAuth integration
├── 📁 config/                   # Configuration files
│   ├── database.php             # Database connection
│   ├── settings.php             # Site settings
│   └── email.php                # Email configuration
├── 📁 includes/                 # Shared components
│   ├── header.php               # Site header
│   ├── footer.php               # Site footer
│   └── hero.php                 # Hero section
├── 📁 uploads/                  # User uploads
│   ├── 📁 articles/             # Article images
│   ├── 📁 events/               # Event images
│   └── 📁 avatars/              # User avatars
├── 📁 vendor/                   # Third-party libraries
├── index.php                    # Homepage
├── about.php                    # About page
├── services.php                 # Services page
├── projects.php                 # Portfolio page
├── contact.php                  # Contact page
└── README.md                    # This file
```

---

## 🚀 Installation

### Prerequisites
- **PHP 8.0+** with extensions: PDO, MySQL, GD, cURL, OpenSSL
- **MySQL 8.0+** or MariaDB 10.4+
- **Apache/Nginx** web server
- **Composer** (optional, for dependencies)

### Step 1: Clone Repository
```bash
git clone https://github.com/yourusername/codematerwa.git
cd codematerwa
```

### Step 2: Database Setup
1. Create a MySQL database:
```sql
CREATE DATABASE codematerwa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import the database schema:
```bash
mysql -u username -p codematerwa < config/setup_database.sql
```

3. Run additional setup scripts:
```bash
mysql -u username -p codematerwa < config/init.sql
mysql -u username -p codematerwa < config/admin_setup.sql
```

### Step 3: Configuration
1. Copy environment configuration:
```bash
cp config/.env.example config/.env
```

2. Update database credentials in `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'codematerwa');
```

3. Configure email settings in `config/email.php`

### Step 4: Set Permissions
```bash
chmod 755 uploads/
chmod 755 logs/
chmod 644 config/.env
```

### Step 5: Create Admin User
```bash
php admin/setup_admin_user.php
```

### Step 6: Web Server Configuration

#### Apache (.htaccess)
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]

# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
```

#### Nginx
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
    fastcgi_index index.php;
    include fastcgi_params;
}
```

---

## ⚙️ Configuration

### Environment Variables
Create a `.env` file in the `config/` directory:

```env
# Database Configuration
DB_HOST=localhost
DB_USER=your_username
DB_PASS=your_password
DB_NAME=codematerwa

# Email Configuration
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=your_email@gmail.com
SMTP_PASS=your_app_password

# Google OAuth
GOOGLE_CLIENT_ID=your_client_id
GOOGLE_CLIENT_SECRET=your_client_secret

# Site Configuration
SITE_URL=https://yourdomain.com
SITE_NAME=CodeMateRwa
DEBUG_MODE=false
```

### Site Settings
Access the admin panel at `/admin/` to configure:
- Site information
- Social media links
- Contact details
- Email templates
- SEO settings

---

## 📖 Usage

### Frontend Navigation
- **Homepage** (`/`) - Company overview and hero section
- **About** (`/about.php`) - Company story and team
- **Services** (`/services.php`) - Service offerings
- **Projects** (`/projects.php`) - Portfolio showcase
- **Blog** (`/blog.php`) - Articles and insights
- **Events** (`/events.php`) - Upcoming events
- **Contact** (`/contact.php`) - Contact information and forms

### User Authentication
- **Registration** (`/auth/register.php`) - New user signup
- **Login** (`/auth/login.php`) - User authentication
- **Google OAuth** - Social login integration
- **Profile** (`/profile.php`) - User dashboard

### Content Management
- Articles with rich text editor
- Event creation and management
- Project portfolio updates
- Team member profiles
- Service descriptions

---

## 🔐 Admin Panel

Access the admin panel at `/admin/` with administrator credentials.

### Dashboard Features
- **Real-time Analytics** - Live statistics and metrics
- **Content Management** - CRUD operations for all content
- **User Management** - User roles and permissions
- **File Manager** - Upload and organize media files
- **Email System** - Send newsletters and notifications
- **Security Monitoring** - Login logs and security alerts

### Admin Sections
- **📊 Dashboard** - Overview and statistics
- **👥 Users** - User management and roles
- **📝 Articles** - Blog post management
- **📅 Events** - Event creation and tracking
- **🚀 Projects** - Portfolio management
- **🛠 Services** - Service offerings
- **👨‍💼 Team** - Team member profiles
- **💬 Testimonials** - Client feedback
- **🤝 Partners** - Business partnerships
- **📧 Contacts** - Message management
- **🎓 Internships** - Internship applications
- **⚙️ Settings** - Site configuration

---

## 📡 API Documentation

### Authentication
```http
POST /admin/api/auth.php
Content-Type: application/json

{
  "username": "admin",
  "password": "password"
}
```

### Get Articles
```http
GET /admin/api/articles.php
Authorization: Bearer {token}
```

### Create Article
```http
POST /admin/api/articles.php
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Article Title",
  "content": "Article content...",
  "status": "published"
}
```

### Dashboard Statistics
```http
GET /admin/api/dashboard_stats.php
Authorization: Bearer {token}
```

---

## 🤝 Contributing

We welcome contributions from the community! Here's how you can help:

### Development Setup
1. Fork the repository
2. Create a feature branch: `git checkout -b feature/amazing-feature`
3. Make your changes
4. Run tests: `php tests/run_tests.php`
5. Commit changes: `git commit -m 'Add amazing feature'`
6. Push to branch: `git push origin feature/amazing-feature`
7. Open a Pull Request

### Coding Standards
- Follow PSR-12 coding standards for PHP
- Use meaningful variable and function names
- Comment complex logic
- Write unit tests for new features
- Ensure responsive design for frontend changes

### Bug Reports
Please use the GitHub issue tracker to report bugs:
- Describe the bug clearly
- Include steps to reproduce
- Provide system information
- Add screenshots if applicable

---

## 🔒 Security

### Security Features
- **SQL Injection Protection** - Prepared statements
- **XSS Prevention** - Input sanitization
- **CSRF Protection** - Token validation
- **Password Hashing** - Bcrypt encryption
- **Session Security** - Secure session handling
- **File Upload Validation** - Type and size restrictions

### Security Best Practices
- Regular security updates
- Strong password policies
- Two-factor authentication (planned)
- Regular security audits
- Encrypted data transmission

### Reporting Security Issues
Please report security vulnerabilities to: security@codematerwa.com

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

```
MIT License

Copyright (c) 2024 CodeMateRwa

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 📞 Contact

### CodeMateRwa Team
- **Website**: [https://codematerwa.com](https://codematerwa.com)
- **Email**: codematerwa@gmail.com
- **Phone**: +250 791 291 980
- **WhatsApp**: +250 781 697 097
- **Address**: Kigali Innovation City, Rwanda

### Social Media
- **LinkedIn**: [CodeMateRwa](https://linkedin.com/company/codematerwa)
- **Twitter**: [@CodeMateRwa](https://twitter.com/codematerwa)
- **Facebook**: [CodeMateRwa](https://facebook.com/codematerwa)
- **Instagram**: [@CodeMateRwa](https://instagram.com/codematerwa)

### Support
- **Documentation**: [docs.codematerwa.com](https://docs.codematerwa.com)
- **Support Email**: support@codematerwa.com
- **Community Forum**: [community.codematerwa.com](https://community.codematerwa.com)

---

## 🙏 Acknowledgments

- **Rwanda Development Board** - For supporting tech innovation
- **University of Rwanda** - Academic partnerships
- **Kigali Innovation City** - Providing workspace and community
- **Open Source Community** - For the amazing tools and libraries
- **Our Clients** - For trusting us with their digital transformation
- **Contributors** - Everyone who has contributed to this project

---

## 📈 Roadmap

### Version 2.0 (Q2 2024)
- [ ] Mobile application (React Native)
- [ ] Advanced analytics dashboard
- [ ] Multi-language support
- [ ] Payment gateway integration
- [ ] Advanced search functionality

### Version 2.1 (Q3 2024)
- [ ] AI-powered chatbot
- [ ] Video content management
- [ ] Advanced user roles
- [ ] API rate limiting
- [ ] Performance optimizations

### Version 3.0 (Q4 2024)
- [ ] Microservices architecture
- [ ] Real-time collaboration tools
- [ ] Advanced reporting system
- [ ] Third-party integrations
- [ ] Enterprise features

---

<div align="center">
  <h3>🚀 Built with ❤️ in Rwanda</h3>
  <p>Transforming Rwanda's Digital Future, One Line of Code at a Time</p>
  
  <img src="https://img.shields.io/badge/Made%20in-Rwanda-00A1DE?style=for-the-badge&logo=data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDJMMTMuMDkgOC4yNkwyMCA5TDEzLjA5IDE1Ljc0TDEyIDIyTDEwLjkxIDE1Ljc0TDQgOUwxMC45MSA4LjI2TDEyIDJaIiBmaWxsPSJ3aGl0ZSIvPgo8L3N2Zz4K" alt="Made in Rwanda">
</div>