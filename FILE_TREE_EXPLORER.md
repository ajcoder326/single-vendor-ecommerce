# 📂 EGOSS Complete File Tree Explorer

**Generated**: October 19, 2025  
**Project**: EGOSS - Laravel 12 E-Commerce CMS

---

## 📦 Root Directory Structure

```
egoss/
│
├── 📄 Configuration & Documentation Files
│   ├── .env                              # Environment variables
│   ├── .gitignore                       # Git ignore rules
│   ├── artisan                          # Laravel CLI tool
│   ├── composer.json                    # PHP dependencies
│   ├── composer.lock                    # Locked PHP versions
│   ├── package.json                     # Node dependencies
│   ├── package-lock.json                # Locked Node versions
│   ├── webpack.mix.js                   # Asset compilation config
│   ├── phpunit.xml                      # Testing configuration
│   ├── docker-compose.yml               # Docker setup
│   │
│   ├── 📋 Documentation
│   ├── README.md                        # Main README
│   ├── CODEBASE_SUMMARY.md              # Complete overview (NEW)
│   ├── ARCHITECTURE.md                  # System architecture (NEW)
│   ├── DEVELOPER_GUIDE.md               # Dev quick reference (NEW)
│   ├── CODEBASE_EXPLORATION.md          # Detailed exploration
│   ├── LOCALHOST_SETUP.md               # Setup instructions
│   ├── QUICK_START.md                   # Quick reference
│   ├── SETUP_COMPLETE.md                # Setup verification
│   ├── database.sql                     # Database dump (5135 lines)
│   ├── test_sizes.php                   # Test file size info
│   └── MIGRATION_LOG.md (optional)      # Migration history
│
├── 📁 app/                              # Laravel Application Code
│   ├── Console/
│   │   ├── Kernel.php                   # Console kernel
│   │   └── Commands/                    # Custom commands
│   │
│   ├── Events/
│   │   └── (Event classes)
│   │
│   ├── Exceptions/
│   │   └── Handler.php                  # Exception handler
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php           # Base controller
│   │   │   └── (Feature controllers)
│   │   │
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php
│   │   │   ├── RedirectIfAuthenticated.php
│   │   │   ├── TrustProxies.php
│   │   │   ├── ValidatePostSize.php
│   │   │   ├── VerifyCsrfToken.php
│   │   │   └── (Other middleware)
│   │   │
│   │   ├── Requests/
│   │   │   └── (Form request classes)
│   │   │
│   │   └── Resources/
│   │       └── (API resource classes)
│   │
│   ├── Jobs/
│   │   └── (Async job classes)
│   │
│   ├── Listeners/
│   │   └── (Event listeners)
│   │
│   ├── Mail/
│   │   └── (Mailable classes)
│   │
│   ├── Models/
│   │   └── User.php                     # Base User model
│   │
│   ├── Notifications/
│   │   └── (Notification classes)
│   │
│   ├── Policies/
│   │   └── (Authorization policies)
│   │
│   ├── Providers/
│   │   ├── AppServiceProvider.php        # App service provider
│   │   ├── AuthServiceProvider.php       # Auth service provider
│   │   ├── BroadcastServiceProvider.php  # Broadcasting
│   │   ├── EventServiceProvider.php      # Event service provider
│   │   ├── RouteServiceProvider.php      # Route service provider
│   │   └── (Custom providers)
│   │
│   ├── Rules/
│   │   └── (Validation rules)
│   │
│   ├── Traits/
│   │   └── (Reusable traits)
│   │
│   └── View/
│       └── (View composers)
│
├── 📁 bootstrap/                        # Bootstrap Configuration
│   ├── app.php                          # Application bootstrap
│   └── cache/                           # Cache directory
│       ├── packages.php
│       └── services.php
│
├── 📁 config/                           # Configuration Files (15+)
│   ├── app.php                          # Application config
│   ├── auth.php                         # Authentication config
│   ├── broadcasting.php                 # Broadcasting config
│   ├── cache.php                        # Cache config
│   ├── database.php                     # Database config
│   ├── filesystems.php                  # Filesystem config
│   ├── hashing.php                      # Password hashing
│   ├── logging.php                      # Logging config
│   ├── mail.php                         # Mail configuration
│   ├── queue.php                        # Queue configuration
│   ├── sanctum.php                      # API tokens
│   ├── services.php                     # Third-party services
│   ├── session.php                      # Session config
│   └── view.php                         # View config
│
├── 📁 database/                         # Database Layer
│   ├── factories/
│   │   └── UserFactory.php              # User factory for testing
│   │
│   ├── migrations/                      # Schema Migrations (13+)
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   ├── 2014_10_12_100000_create_password_reset_tokens_table.php
│   │   ├── 2019_01_05_053554_create_jobs_table.php
│   │   ├── 2019_08_19_000000_create_failed_jobs_table.php
│   │   ├── 2019_12_14_000001_create_personal_access_tokens_table.php
│   │   ├── 2023_08_26_080444_fix_missing_copyright_widget.php
│   │   ├── 2023_09_07_025340_activate_mollie_and_sale_popup_plugin.php
│   │   ├── 2023_10_27_023808_update_page_metabox.php
│   │   ├── 2023_11_22_071805_migrate_header_messages_to_announcements_table.php
│   │   ├── 2024_03_25_000000_migrate_rename_shortcode_contact_box_to_contact_form.php
│   │   └── 2024_09_30_024515_create_sessions_table.php
│   │
│   └── seeders/
│       ├── DatabaseSeeder.php           # Main seeder
│       └── (Feature seeders)
│
├── 📁 lang/                             # Language/Localization Files
│   ├── en/                              # English translations
│   │   ├── auth.php
│   │   ├── pagination.php
│   │   ├── passwords.php
│   │   ├── validation.php
│   │   └── (Other strings)
│   │
│   └── vendor/                          # Package translations
│       ├── botble/
│       ├── laravel/
│       └── (Other packages)
│
├── 📁 platform/                         # BOTBLE CMS PLATFORM (Core!)
│   ├── 📁 core/                         # CMS Core Modules (10)
│   │   ├── acl/                         # Access Control List
│   │   │   ├── src/
│   │   │   │   ├── Models/
│   │   │   │   ├── Controllers/
│   │   │   │   ├── Services/
│   │   │   │   ├── Repositories/
│   │   │   │   ├── Forms/
│   │   │   │   └── Tables/
│   │   │   ├── resources/
│   │   │   ├── routes/
│   │   │   ├── database/
│   │   │   └── config/
│   │   │
│   │   ├── base/                        # Base Framework (Largest)
│   │   │   ├── src/
│   │   │   │   ├── Models/
│   │   │   │   ├── Controllers/
│   │   │   │   ├── Services/
│   │   │   │   ├── Repositories/
│   │   │   │   ├── Traits/
│   │   │   │   └── (Admin UI)
│   │   │   ├── resources/
│   │   │   ├── routes/
│   │   │   └── database/
│   │   │
│   │   ├── dashboard/                  # Dashboard Module
│   │   │   ├── src/
│   │   │   │   ├── Http/
│   │   │   │   ├── Services/
│   │   │   │   └── Widgets/
│   │   │   ├── resources/
│   │   │   └── routes/
│   │   │
│   │   ├── media/                      # Media Management
│   │   │   ├── src/
│   │   │   │   ├── Models/
│   │   │   │   ├── Services/
│   │   │   │   └── Repositories/
│   │   │   ├── resources/
│   │   │   ├── routes/
│   │   │   └── database/
│   │   │
│   │   ├── setting/                    # Settings Module
│   │   │   ├── src/
│   │   │   ├── resources/
│   │   │   ├── routes/
│   │   │   └── database/
│   │   │
│   │   ├── table/                      # Table Builder
│   │   │   └── src/
│   │   │       ├── Abstracts/
│   │   │       ├── Builders/
│   │   │       └── Services/
│   │   │
│   │   ├── support/                    # Support Utilities
│   │   │   └── src/
│   │   │       ├── Traits/
│   │   │       ├── Helpers/
│   │   │       └── Services/
│   │   │
│   │   ├── chart/                      # Chart Generation
│   │   │   └── src/
│   │   │
│   │   ├── icon/                       # Icon Management
│   │   │   └── src/
│   │   │
│   │   └── js-validation/              # Client Validation
│   │       └── src/
│   │
│   ├── 📁 plugins/                     # Feature Plugins (30+)
│   │   ├── ads/
│   │   │   ├── src/
│   │   │   │   ├── Models/
│   │   │   │   ├── Controllers/
│   │   │   │   ├── Services/
│   │   │   │   ├── Forms/
│   │   │   │   └── Tables/
│   │   │   ├── resources/
│   │   │   ├── routes/
│   │   │   ├── database/
│   │   │   └── plugin.json
│   │   │
│   │   ├── analytics/
│   │   ├── announcement/
│   │   ├── audit-log/
│   │   ├── backup/
│   │   ├── blog/
│   │   │   ├── src/
│   │   │   │   ├── Models/
│   │   │   │   │   ├── Post.php
│   │   │   │   │   ├── Category.php
│   │   │   │   │   └── Tag.php
│   │   │   │   ├── Controllers/
│   │   │   │   ├── Services/
│   │   │   │   ├── Repositories/
│   │   │   │   ├── Forms/
│   │   │   │   └── Tables/
│   │   │   ├── resources/
│   │   │   ├── routes/
│   │   │   ├── database/
│   │   │   └── plugin.json
│   │   │
│   │   ├── captcha/
│   │   ├── contact/
│   │   ├── cookie-consent/
│   │   ├── ecommerce/                  # CORE E-COMMERCE PLUGIN
│   │   │   ├── src/
│   │   │   │   ├── Models/
│   │   │   │   │   ├── Product.php
│   │   │   │   │   ├── Order.php
│   │   │   │   │   ├── Customer.php
│   │   │   │   │   ├── Review.php
│   │   │   │   │   ├── Cart.php
│   │   │   │   │   ├── Brand.php
│   │   │   │   │   ├── DiscountCode.php
│   │   │   │   │   └── (More models)
│   │   │   │   ├── Controllers/
│   │   │   │   │   ├── ProductController.php
│   │   │   │   │   ├── OrderController.php
│   │   │   │   │   ├── CartController.php
│   │   │   │   │   └── (More controllers)
│   │   │   │   ├── Services/
│   │   │   │   │   ├── EcommerceService.php
│   │   │   │   │   ├── ProductService.php
│   │   │   │   │   ├── OrderService.php
│   │   │   │   │   ├── CartService.php
│   │   │   │   │   └── (More services)
│   │   │   │   ├── Repositories/
│   │   │   │   │   ├── ProductRepository.php
│   │   │   │   │   ├── OrderRepository.php
│   │   │   │   │   ├── CustomerRepository.php
│   │   │   │   │   └── (More repositories)
│   │   │   │   ├── Forms/
│   │   │   │   │   ├── ProductForm.php
│   │   │   │   │   ├── OrderForm.php
│   │   │   │   │   └── (More forms)
│   │   │   │   ├── Tables/
│   │   │   │   │   ├── ProductTable.php
│   │   │   │   │   ├── OrderTable.php
│   │   │   │   │   └── (More tables)
│   │   │   │   └── Helpers/
│   │   │   ├── resources/
│   │   │   │   ├── views/              # E-commerce templates
│   │   │   │   ├── js/
│   │   │   │   └── sass/
│   │   │   ├── routes/                 # E-commerce routes
│   │   │   ├── database/               # E-commerce migrations
│   │   │   ├── public/                 # E-commerce assets
│   │   │   └── plugin.json
│   │   │
│   │   ├── faq/
│   │   ├── gallery/
│   │   ├── language/
│   │   ├── language-advanced/
│   │   ├── location/
│   │   ├── mollie/
│   │   ├── newsletter/
│   │   ├── payment/                    # Payment abstraction
│   │   ├── paypal/
│   │   ├── paystack/
│   │   ├── razorpay/
│   │   ├── sale-popup/
│   │   ├── shippo/
│   │   ├── simple-slider/
│   │   ├── social-login/
│   │   ├── sslcommerz/
│   │   ├── stripe/
│   │   ├── team/
│   │   ├── testimonial/
│   │   └── translation/
│   │
│   ├── 📁 themes/                      # Frontend Themes
│   │   └── ninico/                     # ACTIVE THEME
│   │       ├── theme.json              # Theme metadata
│   │       ├── plugin.json             # Plugin declaration
│   │       ├── config.php              # Theme configuration
│   │       ├── functions.php           # Helper functions
│   │       │
│   │       ├── layouts/                # Master layouts
│   │       │   ├── base.blade.php      # Base layout
│   │       │   ├── default.blade.php   # Default page layout
│   │       │   ├── full-width.blade.php
│   │       │   └── blank.blade.php
│   │       │
│   │       ├── views/                  # Page templates
│   │       │   ├── index.blade.php     # Homepage
│   │       │   ├── page.blade.php      # Static pages
│   │       │   ├── post.blade.php      # Blog posts
│   │       │   ├── category.blade.php  # Categories
│   │       │   ├── tag.blade.php       # Tags
│   │       │   ├── 404.blade.php       # 404 error
│   │       │   ├── 500.blade.php       # 500 error
│   │       │   ├── 503.blade.php       # 503 error
│   │       │   └── ecommerce/          # E-commerce views
│   │       │       ├── product-detail.blade.php
│   │       │       ├── product-list.blade.php
│   │       │       ├── cart.blade.php
│   │       │       └── checkout.blade.php
│   │       │
│   │       ├── partials/               # Reusable components
│   │       │   ├── header.blade.php
│   │       │   ├── footer.blade.php
│   │       │   ├── sidebar.blade.php
│   │       │   ├── breadcrumb.blade.php
│   │       │   ├── navigation.blade.php
│   │       │   └── (More partials)
│   │       │
│   │       ├── widgets/                # Custom widgets
│   │       │   ├── SiteFeaturesWidget.php
│   │       │   ├── TestimonialWidget.php
│   │       │   ├── TeamWidget.php
│   │       │   └── (More widgets)
│   │       │
│   │       ├── routes/                 # Theme-specific routes
│   │       │   └── web.php
│   │       │
│   │       ├── assets/                 # Static resources
│   │       │   ├── css/
│   │       │   │   ├── style.css       # Main stylesheet
│   │       │   │   ├── responsive.css  # Mobile styles
│   │       │   │   └── (More CSS files)
│   │       │   ├── js/
│   │       │   │   ├── app.js          # Main JS
│   │       │   │   ├── bootstrap.js
│   │       │   │   ├── components.js
│   │       │   │   └── (More JS files)
│   │       │   ├── images/
│   │       │   │   ├── logo.png
│   │       │   │   ├── banner/
│   │       │   │   ├── icons/
│   │       │   │   └── (More images)
│   │       │   ├── fonts/
│   │       │   └── plugins/             # Third-party libraries
│   │       │       ├── swiper/
│   │       │       ├── magnific-popup/
│   │       │       ├── animate/
│   │       │       └── (More plugins)
│   │       │
│   │       ├── lang/                    # Theme translations
│   │       │   └── en.json
│   │       │
│   │       ├── resources/
│   │       │   ├── js/
│   │       │   └── sass/
│   │       │
│   │       ├── webpack.mix.js           # Theme asset compilation
│   │       └── public/                  # Compiled assets
│   │           ├── css/
│   │           ├── js/
│   │           └── images/
│   │
│   └── 📁 packages/                    # Reusable Libraries
│       └── (Shared packages)
│
├── 📁 public/                           # Web Root (Document Root)
│   ├── index.php                        # Application entry point
│   ├── robots.txt                       # SEO robots file
│   ├── web.config                       # IIS configuration
│   ├── .htaccess                        # Apache configuration
│   │
│   ├── vendor/                          # Packagist vendor assets
│   ├── themes/                          # Theme assets
│   ├── storage/                         # Symlink to storage/app/public
│   │
│   └── (Compiled assets)
│
├── 📁 resources/                        # Application Resources
│   ├── css/
│   │   └── app.css
│   │
│   ├── js/
│   │   ├── app.js
│   │   ├── bootstrap.js
│   │   └── (Component files)
│   │
│   ├── views/                           # Laravel views
│   │   ├── (Admin views)
│   │   └── (Shared views)
│   │
│   └── sass/
│       └── app.scss
│
├── 📁 routes/                           # Route Definitions
│   ├── web.php                          # Web routes (Empty - delegated to plugins)
│   ├── api.php                          # API routes (optional)
│   ├── console.php                      # Console commands
│   └── channels.php                     # Broadcast channels
│
├── 📁 storage/                          # Application Storage
│   ├── app/                             # User-generated files
│   │   ├── public/                      # Publicly accessible files
│   │   └── private/                     # Private files
│   │
│   ├── framework/                       # Framework storage
│   │   ├── cache/                       # Cached data
│   │   ├── sessions/                    # Session files
│   │   └── views/                       # Compiled views
│   │
│   ├── logs/                            # Application logs
│   │   └── laravel.log                  # Main log file
│   │
│   ├── debugbar/                        # Debug toolbar data (dev)
│   │
│   └── cache_keys.json                  # Cache key registry
│
├── 📁 tests/                            # Test Suites
│   ├── TestCase.php                     # Base test class
│   │
│   ├── Feature/                         # Feature/Integration Tests
│   │   ├── ExampleTest.php
│   │   ├── ProductTest.php
│   │   ├── OrderTest.php
│   │   └── (Feature tests)
│   │
│   ├── Unit/                            # Unit Tests
│   │   ├── ExampleTest.php
│   │   ├── ProductModelTest.php
│   │   ├── OrderServiceTest.php
│   │   └── (Unit tests)
│   │
│   └── Fixtures/                        # Test fixtures/data
│
├── 📁 vendor/                           # Composer Dependencies (100+)
│   ├── laravel/
│   │   ├── framework/
│   │   ├── sanctum/
│   │   ├── tinker/
│   │   └── (Other Laravel packages)
│   │
│   ├── botble/
│   │   ├── platform/
│   │   ├── api/
│   │   ├── plugin-management/
│   │   ├── theme/
│   │   └── (30+ Botble packages)
│   │
│   ├── symfony/                        # Symfony components
│   ├── doctrine/                       # Doctrine ORM
│   ├── guzzlehttp/                     # HTTP client
│   ├── predis/                         # Redis client
│   ├── aws/                            # AWS SDK
│   ├── google/                         # Google APIs
│   ├── stripe/                         # Stripe SDK
│   ├── paypal/                         # PayPal SDK
│   ├── razorpay/                       # Razorpay SDK
│   ├── mollie/                         # Mollie SDK
│   ├── intervention/                   # Image manipulation
│   ├── league/                         # League packages
│   ├── nesbot/                         # Carbon (dates)
│   ├── maatwebsite/                    # Excel export
│   ├── mpdf/                           # PDF generation
│   ├── monolog/                        # Logging
│   ├── psr/                            # PSR standards
│   ├── composer/                       # Composer runtime
│   ├── bin/                            # Binary executables
│   └── autoload.php                    # Autoloader
│
└── 📁 node_modules/                    # NPM Dependencies (30+)
    ├── laravel-mix/
    ├── webpack/
    ├── vue/
    ├── bootstrap/
    ├── axios/
    ├── jquery/
    ├── lodash/
    ├── moment/
    ├── cropperjs/
    ├── sass/
    └── (Other Node packages)
```

---

## 📊 Quick File Count

| Directory | File Types | Count |
|-----------|-----------|-------|
| `app/` | PHP | ~50+ |
| `platform/core/` | PHP | ~500+ |
| `platform/plugins/` | PHP | ~1000+ |
| `platform/themes/ninico/` | Blade, CSS, JS | ~100+ |
| `database/migrations/` | PHP | 13 |
| `resources/` | Blade, JS, SCSS | ~50+ |
| `tests/` | PHP | ~20+ |
| `config/` | PHP | 15 |
| `storage/logs/` | Log | Growing |
| `vendor/` | PHP | 100+ packages |
| `node_modules/` | JS | 30+ packages |

---

## 🗂️ Key Directories Explained

### `app/` - Laravel Application
Your custom application code lives here. Contains controllers, models, middleware, and business logic specific to this project.

### `platform/core/` - CMS Core
The foundation of Botble CMS. Contains core modules like ACL, Dashboard, Media, Settings, etc.

### `platform/plugins/` - Feature Plugins
30+ feature plugins that extend functionality. Each plugin is self-contained with its own routes, views, and logic.

### `platform/themes/ninico/` - Active Theme
The frontend theme. Contains all HTML templates, stylesheets, JavaScript, and theme configuration.

### `config/` - Configuration
Application settings like database, cache, email, authentication, etc.

### `database/` - Database
Migrations define the database schema. Seeders populate demo data. Factories generate test data.

### `resources/` - Frontend Resources
Blade templates, Vue components, CSS/Sass files, and JavaScript files for the admin interface.

### `routes/` - URL Routing
Defines URL patterns and maps them to controllers. Most routes are handled by plugins.

### `storage/` - File Storage
Uploaded files, cached data, session files, and application logs.

### `vendor/` - Dependencies
All Composer packages (PHP dependencies) installed via composer.json

### `node_modules/` - JavaScript Dependencies
All npm packages (JavaScript dependencies) installed via package.json

---

## 🔄 File Organization Patterns

### Plugin Structure Pattern
Every plugin in `platform/plugins/{name}/` follows:
```
{name}/
├── src/                      # Source code
│   ├── Models/              # Eloquent models
│   ├── Controllers/         # HTTP controllers
│   ├── Services/            # Business logic
│   ├── Repositories/        # Data access
│   ├── Forms/               # Admin forms
│   ├── Tables/              # Admin tables
│   └── Traits/              # Reusable code
├── resources/               # Frontend
│   ├── views/              # Blade templates
│   ├── js/                 # JavaScript
│   └── sass/               # Stylesheets
├── database/                # Database
│   └── migrations/          # Schema changes
├── routes/                  # Plugin routes
├── config/                  # Plugin config
├── plugin.json              # Plugin metadata
└── composer.json            # PHP dependencies
```

### Theme Structure Pattern
```
{theme}/
├── views/                   # Page templates
├── layouts/                # Master layouts
├── partials/               # Reusable components
├── widgets/                # Custom widgets
├── assets/                 # CSS, JS, images
├── routes/                 # Theme routes
├── lang/                   # Translations
├── config.php              # Configuration
└── webpack.mix.js          # Asset compilation
```

---

## 🔗 Cross-File Dependencies

### Entry Points
```
Browser Request
    ↓
public/index.php
    ↓
bootstrap/app.php
    ↓
app/Providers/* (service providers)
    ↓
routes/web.php → plugin routes
    ↓
Platform/plugins/*/routes/
    ↓
Plugin Controllers
    ↓
Plugin Views/Responses
```

### Data Flow
```
Frontend Form
    ↓
POST to Route
    ↓
Controller Action
    ↓
Service/Repository
    ↓
Eloquent Model
    ↓
Database (MySQL)
    ↓
Response back to Frontend
```

---

## 📝 File Naming Conventions

### PHP Classes
- **Models**: `Product.php` (Singular)
- **Controllers**: `ProductController.php` (Singular + Controller)
- **Services**: `ProductService.php` (Feature + Service)
- **Repositories**: `ProductRepository.php` (Feature + Repository)
- **Forms**: `ProductForm.php` (Feature + Form)
- **Tables**: `ProductTable.php` (Feature + Table)
- **Migrations**: `2024_09_30_024515_create_products_table.php` (Timestamp + Description)

### Blade Templates
- **Views**: `product.blade.php` (singular, lowercase)
- **Layouts**: `app.blade.php`
- **Partials**: `_header.blade.php` (prefix with underscore)

### CSS/SCSS
- **Main**: `app.scss` or `style.css`
- **Component**: `_buttons.scss` (component naming with underscore)

### JavaScript
- **Main**: `app.js`
- **Components**: `ProductCard.js` (PascalCase)

---

## 🎯 Essential Files to Know

**Must Read First:**
1. `CODEBASE_SUMMARY.md` ← Start here
2. `ARCHITECTURE.md` ← Understand system
3. `DEVELOPER_GUIDE.md` ← Daily reference

**Configuration to Understand:**
1. `.env` ← Environment variables
2. `config/app.php` ← App config
3. `config/database.php` ← Database config
4. `config/auth.php` ← Authentication

**Entry Points:**
1. `public/index.php` ← Web entry point
2. `artisan` ← CLI entry point
3. `bootstrap/app.php` ← App bootstrap

**Key Models:**
1. `app/Models/User.php`
2. `platform/plugins/ecommerce/src/Models/Product.php`
3. `platform/plugins/ecommerce/src/Models/Order.php`

**Database:**
1. `database/migrations/` ← All schema changes
2. `database/seeders/` ← Demo data
3. `database.sql` ← Full database dump

**Frontend:**
1. `platform/themes/ninico/` ← Active theme
2. `resources/` ← Admin resources
3. `webpack.mix.js` ← Asset compilation

---

## ⚡ File Location Quick Reference

| Need to... | Look in... |
|-----------|-----------|
| Add a page | `platform/themes/ninico/views/` |
| Create an API endpoint | `app/Http/Controllers/` or plugin controller |
| Add database table | `database/migrations/` |
| Create a model | `app/Models/` or plugin models |
| Define routes | `routes/web.php` or plugin routes |
| Configure app | `config/` |
| Find error | `storage/logs/laravel.log` |
| Manage uploads | `storage/app/` |
| Build assets | Edit `.scss` or `.js` → run `npm run dev` |
| Write tests | `tests/` |
| Configure plugins | `platform/plugins/{name}/config/` |
| Customize theme | `platform/themes/ninico/` |
| Add admin interface | Create Form + Table in plugin |
| Email templates | `resources/mail/` (if custom) |
| Translations | `lang/` or plugin lang files |

---

**Total Project Size**: ~500MB+ (with vendor and node_modules)  
**Production Ready**: ✅ Yes  
**Documentation**: ✅ Complete  
**Status**: 🟢 Live & Operational

---

*This file tree represents the complete EGOSS project structure as of October 19, 2025.*
