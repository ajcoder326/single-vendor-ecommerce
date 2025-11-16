# 🚀 EGOSS Developer Quick Reference Guide

**Quick Links to Key Information**

---

## 📚 Documentation Files

| File | Purpose |
|------|---------|
| **CODEBASE_SUMMARY.md** | Complete codebase overview (this doc) |
| **ARCHITECTURE.md** | System architecture & data flows |
| **CODEBASE_EXPLORATION.md** | Detailed codebase documentation |
| **LOCALHOST_SETUP.md** | Setup & configuration guide |
| **QUICK_START.md** | Quick reference |
| **SETUP_COMPLETE.md** | Setup verification checklist |

---

## 🎯 Project At a Glance

**Name**: EGOSS (NINICO E-Commerce)  
**Type**: Laravel 12 E-Commerce CMS  
**Base**: Botble CMS  
**Status**: ✅ Production Ready  
**URL**: http://localhost:8000  
**Admin**: http://localhost:8000/admin

---

## 💻 Starting the Server

### Using PHP Built-in Server
```powershell
cd c:\xampp\htdocs\egoss
c:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
```

### Database Access
```powershell
c:\xampp\mysql\bin\mysql.exe -u root -h 127.0.0.1 ninico
```

### Node/Webpack Asset Building
```powershell
npm run dev           # Development build
npm run production    # Production build  
npm run watch         # Watch for changes
npm run hot           # Hot reload
```

---

## 🏗️ Key Directory Structure

```
c:\xampp\htdocs\egoss\
├── app\                      # Core Laravel app code
│   ├── Http\Controllers\     # Controllers
│   ├── Models\              # Eloquent models
│   └── Providers\           # Service providers
│
├── platform\                # Botble CMS platform
│   ├── core\               # 10 core modules
│   ├── plugins\            # 30+ feature plugins
│   ├── themes\ninico\      # Active theme
│   └── packages\           # Reusable libraries
│
├── routes\                  # Route definitions
│   ├── web.php             # Web routes (delegated to plugins)
│   └── console.php         # CLI commands
│
├── config\                  # Configuration files
│   ├── app.php
│   ├── database.php
│   ├── auth.php
│   └── ... (15+ config files)
│
├── database\               # Database layer
│   ├── migrations\         # Schema migrations (13+)
│   ├── seeders/           # Demo data
│   └── factories/         # Test factories
│
├── resources\             # Asset resources
│   ├── js/
│   ├── views/
│   └── sass/
│
├── public\                # Web root
│   ├── index.php          # Entry point
│   ├── vendor/            # Package assets
│   ├── themes/            # Theme assets
│   └── storage/           # Symlink to storage
│
├── storage\               # File storage
│   ├── app/              # User uploads
│   ├── framework/        # Cache & sessions
│   └── logs/             # Application logs
│
├── tests\                # Test suites
│   ├── Unit/
│   ├── Feature/
│   └── TestCase.php
│
├── vendor\               # Composer packages (100+)
│
├── .env                  # Environment config
├── composer.json         # PHP dependencies
├── package.json          # Node dependencies
├── webpack.mix.js        # Asset compilation
├── phpunit.xml          # Test config
└── artisan              # CLI tool
```

---

## 🔌 30+ Installed Plugins

### E-Commerce (9)
- `ecommerce` - Core e-commerce
- `payment` - Payment abstraction
- `stripe` - Stripe integration
- `paypal` - PayPal integration
- `razorpay` - Razorpay integration
- `mollie` - Mollie integration
- `paystack` - Paystack integration
- `sslcommerz` - SSLCommerz integration
- `shippo` - Shipping integration

### Content (8)
- `blog` - Blog management
- `gallery` - Image galleries
- `team` - Team management
- `testimonial` - Testimonials
- `faq` - FAQ management
- `location` - Branch locations
- `simple-slider` - Homepage sliders
- `ads` - Ad management

### Marketing (4)
- `newsletter` - Email subscriptions
- `contact` - Contact forms
- `announcement` - Site announcements
- `sale-popup` - Sale notifications

### Authentication (1)
- `social-login` - OAuth (Facebook, Google, GitHub, LinkedIn, X)

### Admin Tools (6)
- `analytics` - Analytics tracking
- `audit-log` - Action logging
- `backup` - Backup system
- `captcha` - CAPTCHA support
- `cookie-consent` - Cookie banner
- `translation` - Translation management

### Localization (2)
- `language` - Language switcher
- `language-advanced` - Multi-language support

---

## 🎨 Theme: NINICO

**Location**: `platform/themes/ninico/`

### Theme Structure
```
ninico/
├── views/              # Page templates
├── layouts/            # Master layouts
├── partials/           # Reusable components
├── widgets/            # Custom widgets
├── assets/             # CSS, JS, images
├── config.php          # Theme configuration
├── functions/          # Helper functions
├── lang/               # Translations
└── webpack.mix.js      # Asset compilation
```

### Key Theme Features
✅ Responsive Design  
✅ E-Commerce Optimized  
✅ Multi-Layout Support  
✅ Widget System  
✅ Shortcode Support  

---

## 🗄️ Database Overview

**Database**: `ninico`  
**Host**: `127.0.0.1`  
**User**: `root`  
**Password**: (empty)

### Core Tables (50+)

**E-Commerce**
- `ec_products`, `ec_orders`, `ec_customers`
- `ec_product_categories`, `ec_product_variants`
- `ec_order_items`, `ec_reviews`, `ec_cart`
- `ec_brands`, `ec_discount_codes`

**Content**
- `posts`, `categories`, `galleries`
- `teams`, `testimonials`, `faqs`, `locations`

**Users**
- `users`, `activations`, `sessions`
- `personal_access_tokens`, `password_reset_tokens`

**System**
- `settings`, `audit_logs`, `jobs`
- `media_files`, `media_folders`
- `admin_notifications`, `cache`

---

## 🛣️ Key Routes

### Frontend Customer Routes
```
GET  /                          # Homepage
GET  /products                  # Product listing
GET  /products/{slug}           # Product detail
GET  /cart                      # Shopping cart
GET  /checkout                  # Checkout page
GET  /customer/overview         # Account dashboard
GET  /customer/orders           # Order history
GET  /blog                      # Blog listing
GET  /contact                   # Contact form
```

### Admin Routes
```
GET  /admin                     # Dashboard
GET  /admin/products            # Product management
GET  /admin/orders              # Order management
GET  /admin/customers           # Customer management
GET  /admin/posts               # Blog management
GET  /admin/settings            # Settings
```

---

## 🔐 Admin Access

**URL**: http://localhost:8000/admin

### Default Credentials
See `SETUP_COMPLETE.md` for current admin credentials

### Create New Admin User
```bash
c:\xampp\php\php.exe artisan tinker
```

Then run:
```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password123'),
]);
```

---

## 💼 Key Models & Relationships

### Core Models
```php
// E-Commerce
Product::with('categories', 'variants', 'reviews')->get()
Order::with('items', 'customer', 'addresses')->find($id)
Customer::with('orders', 'reviews')->find($id)

// Content
Post::with('categories', 'tags')->get()
Gallery::with('images')->get()

// System
User::with('roles', 'permissions')->find($id)
```

### Accessing Relations
```php
$product = Product::find($id);
$product->categories;          // Many-to-many
$product->variants;            // Has-many
$product->reviews;             // Has-many
$product->brand;               // Belongs-to
```

---

## 🛠️ Common Artisan Commands

### Database
```bash
php artisan migrate                    # Run migrations
php artisan migrate:rollback           # Rollback migrations
php artisan migrate:refresh --seed     # Refresh & seed
php artisan tinker                     # Interactive shell
```

### Plugins & Assets
```bash
php artisan plugin:publish             # Publish plugin assets
php artisan cms:publish:assets         # Publish CMS assets
php artisan cache:clear                # Clear application cache
```

### Code Quality
```bash
php artisan pint                       # Code formatting
php artisan test                       # Run tests
php artisan test --coverage            # With coverage report
```

### Utilities
```bash
php artisan storage:link               # Link storage folder
php artisan queue:work                 # Process jobs
php artisan schedule:work              # Run scheduler
```

---

## 📝 Creating New Features

### 1. Create Migration
```bash
php artisan make:migration create_features_table
```

### 2. Create Model
```bash
php artisan make:model Feature
```

### 3. Create Controller
```bash
php artisan make:controller FeatureController --resource
```

### 4. Create Requests (Validation)
```bash
php artisan make:request StoreFeatureRequest
```

### 5. Create Routes
Edit `routes/web.php`:
```php
Route::resource('features', FeatureController::class);
```

### 6. Create Views
- `resources/views/features/index.blade.php`
- `resources/views/features/create.blade.php`
- `resources/views/features/edit.blade.php`
- `resources/views/features/show.blade.php`

### 7. Build Assets
```bash
npm run dev
```

### 8. Test
```bash
php artisan test
```

---

## 🔍 Finding Code

### Search for Specific Feature
```bash
# Search for a string in files
grep -r "search_term" platform/plugins/ecommerce/src/

# Search in models
grep -r "class Product" app/Models/
```

### List Plugin Files
```powershell
Get-ChildItem -Path "platform/plugins/ecommerce/src" -Recurse
```

### View Plugin Structure
Each plugin follows this structure:
```
plugin-name/
├── src/                    # Source code
│   ├── Models/            # Eloquent models
│   ├── Controllers/       # HTTP controllers
│   ├── Services/          # Business logic
│   ├── Repositories/      # Data access
│   ├── Forms/             # Form builders
│   └── Tables/            # Table builders
├── resources/
│   ├── views/            # Blade templates
│   ├── js/               # JavaScript
│   └── sass/             # Stylesheets
├── database/
│   ├── migrations/       # Schema migrations
│   └── seeders/          # Test data
├── routes/               # Plugin routes
├── config/               # Configuration
├── plugin.json           # Plugin metadata
└── composer.json         # PHP dependencies
```

---

## 🧪 Testing

### Run Tests
```bash
# All tests
php artisan test

# Specific test file
php artisan test tests/Unit/ProductTest.php

# With coverage
php artisan test --coverage

# Specific test method
php artisan test tests/Unit/ProductTest.php --filter=testExample
```

### Write Tests
```php
// tests/Unit/ProductTest.php
<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Product;

class ProductTest extends TestCase
{
    public function test_product_can_be_created()
    {
        $product = Product::create([
            'name' => 'Test Product',
            'price' => 99.99,
        ]);

        $this->assertNotNull($product->id);
    }
}
```

---

## 🚀 Performance Tips

### 1. Eager Loading (Prevent N+1)
```php
// ❌ Bad - causes N+1 queries
$products = Product::all();
foreach ($products as $product) {
    echo $product->category->name;  // Query per product!
}

// ✅ Good - single query with eager loading
$products = Product::with('category')->get();
foreach ($products as $product) {
    echo $product->category->name;  // No additional queries
}
```

### 2. Pagination
```php
// Instead of loading all records
$products = Product::paginate(20);
```

### 3. Caching
```php
$products = Cache::remember('products', 60, function () {
    return Product::all();
});
```

### 4. Database Indexes
Check `database/migrations/` for key fields that should be indexed.

---

## 🛡️ Security Best Practices

### 1. Validate Input
```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
    'password' => 'required|min:8|confirmed',
]);
```

### 2. Protect from CSRF
Blade forms automatically include CSRF token:
```blade
<form method="POST">
    @csrf
    ...
</form>
```

### 3. Authorize Actions
```php
$this->authorize('update', $product);
```

### 4. Escape Output
```blade
<!-- Blade automatically escapes -->
{{ $user->name }}

<!-- Output raw (DANGER - sanitize first!) -->
{!! $html !!}
```

### 5. Hash Passwords
```php
$user->password = bcrypt($request->password);
```

---

## 📱 Mobile Responsive Development

### Bootstrap Breakpoints
```css
/* Extra small (Mobile) */
@media (max-width: 575.98px) { ... }

/* Small tablets */
@media (min-width: 576px) and (max-width: 767.98px) { ... }

/* Medium tablets */
@media (min-width: 768px) and (max-width: 991.98px) { ... }

/* Large desktops */
@media (min-width: 992px) and (max-width: 1199.98px) { ... }

/* Extra large */
@media (min-width: 1200px) { ... }
```

### Test Responsive
Press F12 in browser → Click "Toggle device toolbar" → Test different sizes

---

## 🌐 Multi-Language Support

### Adding a Language
1. Create language files in `lang/{code}/`
2. Add to settings
3. Switch via language plugin

### Using Translations in Code
```php
// PHP
__('messages.welcome')

// Blade
{{ __('messages.welcome') }}
```

### Translation Files
- `lang/en/` - English
- `lang/vendor/` - Package translations
- `platform/themes/ninico/lang/` - Theme translations

---

## 📊 Important Statistics

| Metric | Count |
|--------|-------|
| **Plugins** | 30+ |
| **Database Tables** | 50+ |
| **Routes** | 100+ |
| **Models** | 50+ |
| **Controllers** | 30+ |
| **Views** | 100+ |
| **PHP Packages** | 100+ |
| **Node Packages** | 30+ |
| **Products** | 75 |
| **Customers** | 10 |

---

## ⚡ Quick Command Reference

```bash
# Development Setup
composer install
npm install
php artisan key:generate
php artisan migrate --seed

# Start Development
php artisan serve --host=127.0.0.1 --port=8000
npm run watch

# Database Operations
php artisan migrate
php artisan migrate:rollback
php artisan db:seed
php artisan tinker

# Asset Building
npm run dev
npm run production
npm run watch

# Code Quality
php artisan pint
php artisan test
php artisan larastan

# Cache Management
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan config:cache

# Debugging
php artisan tinker
php artisan logs:tail
```

---

## 🔗 Useful Resources

### Official Docs
- **Laravel**: https://laravel.com/docs
- **Botble**: https://botble.com/docs
- **Bootstrap**: https://getbootstrap.com/docs
- **Vue 3**: https://vuejs.org/guide/

### Local Resources
- **Full Documentation**: Read `CODEBASE_EXPLORATION.md`
- **Architecture Details**: Read `ARCHITECTURE.md`
- **Setup Guide**: Read `LOCALHOST_SETUP.md`
- **Database Dump**: `database.sql` (5135 lines)

---

## 🎓 Learning Path

1. **Understand Laravel Basics** (1-2 days)
   - Controllers, Models, Routes
   - Blade templating, Eloquent ORM

2. **Learn Botble CMS** (2-3 days)
   - Plugin structure
   - Admin interface
   - Theme system

3. **Explore E-Commerce Plugin** (2-3 days)
   - Product management
   - Order processing
   - Payment integration

4. **Build Custom Features** (ongoing)
   - Create new plugins
   - Customize theme
   - Extend functionality

---

## 🆘 Troubleshooting

### Issue: Port 8000 already in use
**Solution**: Use different port
```bash
php artisan serve --port=8001
```

### Issue: Database connection fails
**Solution**: Check `.env` file for correct credentials
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ninico
DB_USERNAME=root
DB_PASSWORD=
```

### Issue: CSS/JS not loading
**Solution**: Publish assets
```bash
php artisan cms:publish:assets
npm run dev
```

### Issue: 500 error in browser
**Solution**: 
1. Check logs: `storage/logs/laravel.log`
2. Enable debug mode: `.env` → `APP_DEBUG=true`
3. Check file permissions

### Issue: Migration fails
**Solution**:
```bash
php artisan migrate:rollback
php artisan migrate
```

---

## 📞 Getting Help

1. **Check Logs**: `storage/logs/laravel.log`
2. **Debug Console**: Press F12 in browser
3. **Artisan Tinker**: `php artisan tinker`
4. **Test Database**: `php artisan migrate --seed`
5. **Clear Cache**: `php artisan cache:clear`

---

## ✅ Checklist for New Developers

- [ ] Read CODEBASE_SUMMARY.md
- [ ] Read ARCHITECTURE.md
- [ ] Understand directory structure
- [ ] Review plugin architecture
- [ ] Explore theme files
- [ ] Run server locally
- [ ] Access admin panel
- [ ] Browse database tables
- [ ] Create a test feature
- [ ] Run tests
- [ ] Build assets with npm

---

## 🎯 Next Steps

1. **Explore Admin Interface** → http://localhost:8000/admin
2. **Review E-Commerce Features** → Browse products, cart, orders
3. **Study Plugin Structure** → Examine `platform/plugins/ecommerce/src/`
4. **Check Theme Files** → Explore `platform/themes/ninico/`
5. **Try Creating Feature** → Follow "Creating New Features" section
6. **Write Tests** → Add tests in `tests/` directory
7. **Customize** → Modify theme, add plugins, extend functionality

---

**Status**: ✅ Production Ready  
**Server**: http://localhost:8000  
**Admin**: http://localhost:8000/admin  
**Documentation**: Complete & Comprehensive

**Good luck! Happy coding! 🚀**

