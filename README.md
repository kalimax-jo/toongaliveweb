# 🛍️ Toonga Web - E-commerce Management Platform

A modern e-commerce management platform built with Laravel and Vue.js, featuring a comprehensive admin dashboard for managing products, vendors, contracts, and sales.

## 🚀 Tech Stack

- **Backend**: Laravel 11.x
- **Frontend**: Vue.js 3.x
- **Styling**: Tailwind CSS 4.x
- **Build Tool**: Vite 7.x
- **Database**: MySQL/PostgreSQL
- **PDF Generation**: DomPDF
- **HTTP Client**: Axios

## ✨ Features

### 🔐 Admin Dashboard
- **Product Management**: Create, edit, delete, and manage product inventory
- **Category Management**: Organize products with hierarchical categories  
- **Vendor Management**: Manage vendor relationships and contracts
- **User Management**: Handle user accounts and permissions
- **Sales Analytics**: Track and analyze sales performance
- **Contract Management**: Generate and manage vendor contracts
- **System Settings**: Configure application-wide settings

### 🛒 E-commerce Core
- Product catalog with images and detailed descriptions
- Category-based product organization
- Vendor and partner management
- Order processing and tracking
- Miles/rewards system integration
- PDF contract generation

## 🏗️ Architecture

### Frontend (Vue.js)
```
Browser → Vue Components → Axios API Calls → Display Data
```

### Backend (Laravel)
```
API Request → Routes → Controllers → Models → Database → JSON Response
```

### Key Components
- **Vue Components**: Interactive UI elements in `resources/js/components/`
- **API Controllers**: Handle business logic in `app/Http/Controllers/Api/`
- **Models**: Database interactions in `app/Models/`
- **Routes**: API endpoints defined in `routes/api.php`

## 📁 Project Structure

```
toonga_web/
├── app/
│   ├── Http/Controllers/
│   │   ├── Api/              # API endpoints
│   │   ├── Admin/            # Admin panel controllers
│   │   └── Auth/             # Authentication
│   ├── Models/               # Eloquent models
│   └── Helpers/              # Utility classes
├── resources/
│   ├── js/
│   │   ├── components/       # Vue.js components
│   │   ├── composables/      # Vue composition functions
│   │   └── app.js           # Main Vue application
│   ├── views/               # Blade templates
│   └── css/                 # Styling
├── routes/
│   ├── api.php              # API routes
│   └── web.php              # Web routes
├── database/
│   ├── migrations/          # Database schema
│   └── seeders/             # Sample data
└── public/                  # Static assets
```

## 🛠️ Installation & Setup

### Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js 16+ and npm
- MySQL/PostgreSQL database

### 1. Clone and Install Dependencies
```bash
# Clone the repository
git clone <repository-url>
cd toonga_web

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 2. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toonga_web
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 3. Database Setup
```bash
# Run migrations
php artisan migrate

# Seed the database (optional)
php artisan db:seed
```

### 4. Start Development Servers
```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start Vite development server
npm run dev
```

### 5. Access the Application
- **Main App**: http://localhost:8000
- **Vue App**: http://localhost:8000/vue
- **Admin Dashboard**: http://localhost:8000/admin

## 🔄 Development Workflow

### Frontend Development
- Edit Vue components in `resources/js/components/`
- Components auto-reload with Vite hot module replacement
- All components are registered in `resources/js/app.js`

### Backend Development
- API endpoints in `routes/api.php`
- Controllers in `app/Http/Controllers/Api/`
- Models in `app/Models/`
- Changes require browser refresh

### Database Changes
```bash
# Create new migration
php artisan make:migration create_table_name

# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback
```

## 📡 API Endpoints

### Products
- `GET /api/admin/products` - List all products
- `GET /api/admin/products/{id}` - Get single product
- `PUT /api/admin/products/{id}` - Update product
- `DELETE /api/admin/products/{id}` - Delete product
- `POST /api/admin/products/bulk` - Bulk operations

### Categories
- `GET /api/categories` - List categories
- `GET /api/product-categories` - Categories for products

### Vendors
- `GET /api/vendors` - List vendors

## 🔧 Key Files

### Frontend Entry Points
- `resources/js/app.js` - Main Vue application
- `resources/views/welcome-vue.blade.php` - Vue app container
- `resources/js/components/ProductEditManagement.vue` - Product editing interface

### Backend Core
- `app/Http/Controllers/Api/ProductController.php` - Product API logic
- `app/Models/Product.php` - Product model
- `routes/api.php` - API route definitions

## 🚦 Build & Deployment

### Development Build
```bash
npm run dev          # Start development server
```

### Production Build
```bash
npm run build        # Build for production
php artisan optimize # Optimize Laravel
```

## 🧪 Testing

```bash
# Run PHP tests
php artisan test

# Run specific test
php artisan test --filter ProductTest
```

## 📚 Documentation

### Frontend-Backend Communication
The application uses a modern SPA architecture:

1. **Vue.js frontend** makes HTTP requests to Laravel API endpoints
2. **Laravel backend** processes requests and returns JSON responses
3. **Axios** handles HTTP communication with automatic CSRF token inclusion
4. **Vite** provides fast development builds and hot module replacement

### Security Features
- CSRF protection on all API requests
- Input validation and sanitization
- File upload security
- Authentication middleware

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

For support and questions:
- Check the documentation above
- Review Laravel docs: https://laravel.com/docs
- Review Vue.js docs: https://vuejs.org/guide/

---

**Built with ❤️ using Laravel + Vue.js**

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
