# 📐 EGOSS Architecture Diagrams

## 1. System Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                      CLIENT LAYER                               │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  Frontend (Browser)                                       │  │
│  │  ├── HTML (Blade Templates)                             │  │
│  │  ├── CSS (Bootstrap 5.3 + Sass)                         │  │
│  │  ├── JavaScript (Vue 3, jQuery)                         │  │
│  │  └── Images & Assets                                   │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                    WEB SERVER LAYER (HTTP)                      │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  Routing & Middleware                                    │  │
│  │  ├── routes/web.php                                     │  │
│  │  ├── routes/console.php                                │  │
│  │  └── App\Http\Middleware                               │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                   APPLICATION LAYER (LARAVEL)                   │
│                                                                  │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  BOTBLE CMS CORE (platform/core/)                       │  │
│  │  ├── ACL (Access Control)                               │  │
│  │  ├── Dashboard                                          │  │
│  │  ├── Media Management                                  │  │
│  │  ├── Settings                                          │  │
│  │  ├── Table Builder                                     │  │
│  │  └── Support Utilities                                 │  │
│  └──────────────────────────────────────────────────────────┘  │
│                                                                  │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  FEATURE PLUGINS (platform/plugins/)                    │  │
│  │                                                          │  │
│  │  E-Commerce Layer          Content Layer               │  │
│  │  ├── ecommerce             ├── blog                    │  │
│  │  ├── payment               ├── gallery                 │  │
│  │  ├── stripe                ├── team                    │  │
│  │  ├── paypal                ├── testimonial             │  │
│  │  ├── razorpay              ├── faq                     │  │
│  │  └── ... (9 payment)       └── location                │  │
│  │                                                          │  │
│  │  Marketing Layer           Developer Tools             │  │
│  │  ├── newsletter            ├── analytics               │  │
│  │  ├── contact               ├── audit-log               │  │
│  │  ├── announcement          ├── backup                  │  │
│  │  ├── sale-popup            ├── captcha                 │  │
│  │  ├── ads                   ├── cookie-consent          │  │
│  │  └── social-login          └── translation             │  │
│  │                                                          │  │
│  └──────────────────────────────────────────────────────────┘  │
│                                                                  │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  THEME LAYER (platform/themes/ninico/)                 │  │
│  │  ├── Views & Layouts (Blade)                           │  │
│  │  ├── Widgets & Components                              │  │
│  │  ├── Assets (CSS, JS, Images)                          │  │
│  │  └── Configuration                                     │  │
│  └──────────────────────────────────────────────────────────┘  │
│                                                                  │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  CORE APPLICATION (app/)                                │  │
│  │  ├── Http\Controllers                                  │  │
│  │  ├── Models                                            │  │
│  │  ├── Providers                                         │  │
│  │  └── Exceptions                                        │  │
│  └──────────────────────────────────────────────────────────┘  │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                    BUSINESS LOGIC LAYER                         │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  Services, Repositories, Form Builders, Table Builders  │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                       DATA ACCESS LAYER                         │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  Eloquent ORM                                            │  │
│  │  ├── Models (Relationships, Mutators)                   │  │
│  │  ├── Query Builder                                      │  │
│  │  └── Migrations                                         │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                       DATABASE LAYER                            │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  MySQL 8.0                                              │  │
│  │  ├── 50+ Tables                                         │  │
│  │  ├── Users, Products, Orders, Content                  │  │
│  │  └── Relationships & Indexes                           │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘

    ┌─────────────────────────────────────────────────────┐
    │        EXTERNAL SERVICES (Integration)             │
    │  ├── Stripe, PayPal, Razorpay (Payments)          │
    │  ├── AWS S3 (File Storage)                        │
    │  ├── AWS SES (Email)                              │
    │  ├── Google APIs (Analytics)                      │
    │  └── Shippo (Shipping)                            │
    └─────────────────────────────────────────────────────┘
```

---

## 2. Plugin Architecture

```
                         ┌─────────────────────┐
                         │  Botble CMS Core    │
                         │  (Base Services)    │
                         └──────────┬──────────┘
                                    │
         ┌──────────────────────────┼──────────────────────────┐
         │                          │                          │
    ┌────▼────┐              ┌─────▼──────┐            ┌──────▼─────┐
    │ ACL     │              │ Dashboard  │            │   Media    │
    │ Module  │              │  Module    │            │  Module    │
    └────┬────┘              └─────┬──────┘            └──────┬─────┘
         │                         │                         │
         └─────────────────────────┼─────────────────────────┘
                                   │
         ┌─────────────────────────┼─────────────────────────┐
         │                                                   │
    ┌────▼──────────────────┐              ┌────────────────▼─────┐
    │   PLUGIN LAYER        │              │   PLUGIN LAYER       │
    │                       │              │                      │
    │ E-Commerce Plugins:   │              │ Content Plugins:    │
    │ ├── ecommerce         │              │ ├── blog            │
    │ ├── payment           │              │ ├── gallery         │
    │ ├── stripe            │              │ ├── team            │
    │ ├── paypal            │              │ ├── testimonial     │
    │ ├── razorpay          │              │ ├── faq             │
    │ ├── mollie            │              │ └── location        │
    │ ├── paystack          │              │                     │
    │ ├── sslcommerz        │              │ Marketing Plugins:  │
    │ └── shippo            │              │ ├── newsletter      │
    │                       │              │ ├── contact         │
    │ Each Plugin Structure:│              │ ├── announcement    │
    │ ├── src/             │              │ ├── sale-popup      │
    │ │  ├── Models/       │              │ ├── ads             │
    │ │  ├── Controllers/  │              │ ├── social-login    │
    │ │  ├── Services/     │              │ └── analytics       │
    │ │  ├── Repositories/ │              │                     │
    │ │  └── Forms/        │              │ Admin Tools:        │
    │ ├── resources/       │              │ ├── audit-log       │
    │ │  ├── views/        │              │ ├── backup          │
    │ │  ├── js/           │              │ ├── captcha         │
    │ │  └── sass/         │              │ ├── cookie-consent  │
    │ ├── database/        │              │ └── translation     │
    │ ├── routes/          │              │                     │
    │ ├── config/          │              │                     │
    │ └── plugin.json      │              │                     │
    └────┬──────────────────┘              └────────────┬────────┘
         │                                             │
         └─────────────────────────┬───────────────────┘
                                   │
                          ┌────────▼────────┐
                          │  Theme Layer    │
                          │   (ninico)      │
                          │                 │
                          │ ├── views/     │
                          │ ├── layouts/   │
                          │ ├── assets/    │
                          │ └── config.php │
                          └────────────────┘
```

---

## 3. E-Commerce Data Flow

```
CUSTOMER JOURNEY:
═══════════════════════════════════════════════════════════════════

1. BROWSE PHASE
   ┌─────────────────┐
   │ User visits     │
   │ homepage        │
   └────────┬────────┘
            │
            ▼
   ┌─────────────────┐       ┌──────────────────────┐
   │ Query Products  │──────►│ ProductRepository    │
   │                 │       │ Eager load relations │
   └────────┬────────┘       └──────────┬───────────┘
            │                           │
            ▼                           ▼
   ┌─────────────────────────────────────────────┐
   │ MySQL: ec_products, ec_categories, images  │
   └────────────────────────────────────────────┘
            │
            ▼
   ┌─────────────────┐
   │ Render view     │
   │ with products   │
   └────────┬────────┘


2. DETAIL VIEW
   ┌──────────────────────┐
   │ User clicks          │
   │ on product           │
   └────────┬─────────────┘
            │
            ▼
   ┌──────────────────────┐       ┌──────────────────────┐
   │ Fetch product detail │──────►│ Product Model        │
   │ + reviews + variants │       │ + Relations          │
   └────────┬─────────────┘       └──────────┬───────────┘
            │                                │
            ▼                                ▼
   ┌────────────────────────────────────────────────┐
   │ MySQL: Load related reviews, variants, images │
   └────────────────────────────────────────────────┘
            │
            ▼
   ┌──────────────────────┐
   │ Render product page  │
   │ with all info        │
   └─────────────────────┘


3. ADD TO CART
   ┌──────────────────────┐
   │ User clicks          │
   │ "Add to Cart"        │
   └────────┬─────────────┘
            │
            ▼
   ┌──────────────────────┐       ┌──────────────────────┐
   │ Validate product +   │──────►│ CartService          │
   │ variant availability │       │ Inventory check      │
   └────────┬─────────────┘       └──────────┬───────────┘
            │                                │
            ▼                                ▼
   ┌──────────────────────┐     ┌─────────────────────┐
   │ Add to cart session/ │────►│ ec_cart table       │
   │ database             │     │ (persistent storage)│
   └────────┬─────────────┘     └─────────────────────┘
            │
            ▼
   ┌──────────────────────┐
   │ Return updated cart  │
   │ totals to frontend   │
   └─────────────────────┘


4. CHECKOUT
   ┌──────────────────────┐
   │ User proceeds to     │
   │ checkout             │
   └────────┬─────────────┘
            │
            ▼
   ┌──────────────────────┐       ┌──────────────────────┐
   │ Render checkout form │──────►│ CheckoutService      │
   │ - Address           │       │ - Validate cart     │
   │ - Shipping          │       │ - Calculate tax     │
   │ - Payment           │       │ - Shipping rates    │
   └────────┬─────────────┘       └──────────────────────┘
            │
            ▼
   ┌──────────────────────┐
   │ User selects options │
   │ and submits          │
   └────────┬─────────────┘


5. PAYMENT PROCESSING
   ┌──────────────────────┐
   │ Process payment      │
   │ with selected method │
   └────────┬─────────────┘
            │
      ┌─────┴─────┐
      │            │
      ▼            ▼
   ┌─────┐    ┌──────────┐
   │Direct    │ Gateway  │
   │Process   │ Redirect │
   └────┬─────┴────┬─────┘
        │          │
        ▼          ▼
   ┌────────────────────────┐
   │ POST to Payment API    │
   │ (Stripe/PayPal/etc)    │
   └────────┬───────────────┘
            │
            ▼
   ┌────────────────────────┐
   │ Receive payment status │
   │ (success/failure)      │
   └────────┬───────────────┘


6. ORDER CREATION
   ┌──────────────────────┐
   │ Payment successful   │
   └────────┬─────────────┘
            │
            ▼
   ┌──────────────────────┐       ┌──────────────────────┐
   │ Create Order record  │──────►│ OrderService         │
   │ + OrderItems         │       │ Transaction handling │
   └────────┬─────────────┘       └──────────┬───────────┘
            │                                │
            ▼                                ▼
   ┌────────────────────────────────────────────────┐
   │ MySQL INSERT:                                  │
   │ ├── ec_orders                                 │
   │ ├── ec_order_items                            │
   │ ├── ec_order_addresses                        │
   │ └── order status = "pending"                  │
   └────────┬───────────────────────────────────────┘
            │
            ▼
   ┌──────────────────────┐
   │ Clear cart           │
   │ Send confirmation    │
   │ email                │
   └─────────────────────┘


7. ORDER FULFILLMENT (Admin)
   ┌──────────────────────────────┐
   │ Admin views order in admin   │
   │ panel                        │
   └────────┬─────────────────────┘
            │
            ▼
   ┌──────────────────────────────┐
   │ Admin processes order:        │
   │ ├── Verify payment           │
   │ ├── Pick items from stock    │
   │ ├── Generate shipment        │
   │ └── Update status to shipped │
   └────────┬─────────────────────┘
            │
            ▼
   ┌──────────────────────────────┐
   │ MySQL UPDATE:                │
   │ ├── order status = "shipped" │
   │ ├── shipping tracking        │
   │ └── timestamp                │
   └────────┬─────────────────────┘
            │
            ▼
   ┌──────────────────────────────┐
   │ Send shipping email to       │
   │ customer with tracking       │
   └──────────────────────────────┘

```

---

## 4. Database Relationships

```
USERS & AUTHENTICATION
══════════════════════════════════════════

    users
    ├── id (PK)
    ├── name
    ├── email
    ├── password
    ├── email_verified_at
    └── remember_token
         │
         ├──────────► personal_access_tokens (1:Many)
         ├──────────► sessions (1:Many)
         └──────────► password_reset_tokens (1:Many)


E-COMMERCE ENTITIES
════════════════════════════════════════════

    ec_products (Core)
    ├── id (PK)
    ├── name, slug, description
    ├── sku, barcode
    ├── price, cost
    ├── quantity (stock)
    ├── status
    └── relations:
         ├──────────► ec_product_categories (Many:Many)
         ├──────────► ec_product_attributes (1:Many)
         ├──────────► ec_product_variations (1:Many)
         ├──────────► ec_product_images (1:Many)
         ├──────────► ec_reviews (1:Many)
         ├──────────► ec_order_items (1:Many)
         └──────────► ec_brands (Many:1)


    ec_orders (Order Header)
    ├── id (PK)
    ├── order_code (unique)
    ├── customer_id (FK)
    ├── status (pending, processing, shipped, delivered, cancelled)
    ├── total_amount
    ├── payment_method
    ├── shipping_method
    ├── created_at
    └── relations:
         ├──────────► ec_customers (Many:1)
         ├──────────► ec_order_items (1:Many)
         ├──────────► ec_order_addresses (1:Many)
         └──────────► users (for admin)


    ec_order_items (Order Line Items)
    ├── id (PK)
    ├── order_id (FK)
    ├── product_id (FK)
    ├── quantity
    ├── price_per_item
    └── relations:
         ├──────────► ec_orders (Many:1)
         └──────────► ec_products (Many:1)


    ec_customers
    ├── id (PK)
    ├── email
    ├── phone
    ├── name
    ├── status
    └── relations:
         ├──────────► ec_orders (1:Many)
         ├──────────► ec_customer_addresses (1:Many)
         └──────────► ec_reviews (1:Many)


    ec_cart
    ├── id (PK)
    ├── customer_id / session_id
    ├── product_id (FK)
    ├── quantity
    └── relations:
         └──────────► ec_products (Many:1)


CONTENT ENTITIES
════════════════════════════════════════════

    posts (Blog Posts)
    ├── id (PK)
    ├── title, slug, content
    ├── description
    ├── status, created_at
    └── relations:
         ├──────────► categories (Many:Many via post_category)
         ├──────────► posts_tags (Many:Many)
         └──────────► posts_translations (1:Many)


    categories (Blog Categories)
    ├── id (PK)
    ├── name, slug
    ├── description
    └── relations:
         ├──────────► posts (Many:Many)
         └──────────► categories_translations (1:Many)


    galleries
    ├── id (PK)
    ├── title, slug, description
    └── relations:
         └──────────► gallery_images (1:Many)


    gallery_images
    ├── id (PK)
    ├── gallery_id (FK)
    ├── image_url
    ├── title
    └── relations:
         └──────────► galleries (Many:1)


MEDIA & STORAGE
════════════════════════════════════════════

    media_files
    ├── id (PK)
    ├── name
    ├── url / path
    ├── mime_type
    ├── size
    ├── folder_id (FK)
    └── relations:
         ├──────────► media_folders (Many:1)
         └──────────► media_file_downloads (1:Many)


    media_folders
    ├── id (PK)
    ├── name, slug
    └── relations:
         └──────────► media_files (1:Many)


MARKETING & ENGAGEMENT
════════════════════════════════════════════

    newsletter_subscriptions
    ├── id (PK)
    ├── email
    ├── status
    └── created_at


    contacts
    ├── id (PK)
    ├── name, email
    ├── phone, subject
    ├── message
    └── created_at


    announcements
    ├── id (PK)
    ├── title, content
    ├── status, created_at
    └── publish_at


SYSTEM & CONFIG
════════════════════════════════════════════

    settings
    ├── id (PK)
    ├── key (unique)
    ├── value
    └── group


    audit_logs
    ├── id (PK)
    ├── user_id
    ├── action
    ├── model
    ├── created_at
    └── relations:
         └──────────► users (Many:1)
```

---

## 5. Request/Response Flow

```
TYPICAL REQUEST LIFECYCLE
═════════════════════════════════════════════════════════════════════

┌──────────────────────────────────────────────────────────────────┐
│                      1. REQUEST ENTRY                            │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Browser Request  →  public/index.php  →  bootstrap/app.php    │
│                                                                  │
└────────────────────────────┬─────────────────────────────────────┘
                             │
                             ▼
┌──────────────────────────────────────────────────────────────────┐
│                   2. MIDDLEWARE PIPELINE                         │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  App\Http\Middleware\*                                           │
│  ├── TrustProxies                                               │
│  ├── HandleCors                                                 │
│  ├── PreventRequestsDuringMaintenance                           │
│  ├── ValidatePostSize                                           │
│  ├── TrimStrings                                                │
│  ├── ConvertEmptyStringsToNull                                  │
│  ├── EncryptCookies                                             │
│  ├── AddQueuedCookiesToResponse                                 │
│  ├── StartSession                                               │
│  ├── ShareErrorsFromSession                                     │
│  ├── VerifyCsrfToken (POST requests)                            │
│  └── SubstituteBindings                                         │
│                                                                  │
└────────────────────────────┬─────────────────────────────────────┘
                             │
                             ▼
┌──────────────────────────────────────────────────────────────────┐
│                   3. ROUTING                                     │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Route Matching:                                                 │
│  ├── Check routes/web.php                                       │
│  ├── Check plugin routes                                        │
│  └── Check theme routes                                         │
│                                                                  │
│  Routes Resolve To:                                             │
│  ├── Controller Action                                          │
│  ├── View                                                       │
│  ├── Redirect                                                   │
│  └── Response                                                   │
│                                                                  │
└────────────────────────────┬─────────────────────────────────────┘
                             │
                             ▼
┌──────────────────────────────────────────────────────────────────┐
│                   4. CONTROLLER ACTION                           │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Example: ProductController@show                                │
│  ├── Validate request inputs                                    │
│  ├── Call business logic:                                       │
│  │   ├── Service layer                                         │
│  │   └── Repository layer                                      │
│  ├── Process data                                               │
│  └── Return response/view                                       │
│                                                                  │
└────────────────────────────┬─────────────────────────────────────┘
                             │
                             ▼
┌──────────────────────────────────────────────────────────────────┐
│                   5. DATA ACCESS LAYER                           │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Repository Query:                                              │
│  ├── Build query with Eloquent                                 │
│  ├── Apply filters/scopes                                      │
│  ├── Load relations (eager loading)                            │
│  └── Execute query                                              │
│                                                                  │
│  Database Query:                                                │
│  ├── Hit MySQL (with cache layer first)                        │
│  ├── Return results                                             │
│  └── Return to application                                      │
│                                                                  │
└────────────────────────────┬─────────────────────────────────────┘
                             │
                             ▼
┌──────────────────────────────────────────────────────────────────┐
│                   6. RESPONSE BUILDING                           │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Data Processing:                                               │
│  ├── Transform data                                             │
│  ├── Apply business logic                                       │
│  └── Prepare for view/API                                       │
│                                                                  │
│  Response Generation:                                           │
│  ├── Render Blade template (if HTML)                            │
│  ├── Return JSON (if API)                                       │
│  ├── Redirect (if needed)                                       │
│  └── Add headers/cookies                                        │
│                                                                  │
└────────────────────────────┬─────────────────────────────────────┘
                             │
                             ▼
┌──────────────────────────────────────────────────────────────────┐
│                   7. MIDDLEWARE RESPONSE                         │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Middleware Post-Processing:                                    │
│  ├── Add response headers                                       │
│  ├── Set cookies                                                │
│  ├── Compress response (gzip)                                   │
│  └── Log request (optional)                                     │
│                                                                  │
└────────────────────────────┬─────────────────────────────────────┘
                             │
                             ▼
┌──────────────────────────────────────────────────────────────────┐
│                   8. RESPONSE TO BROWSER                         │
├──────────────────────────────────────────────────────────────────┤
│                                                                  │
│  HTTP Response:                                                 │
│  ├── Status Code (200, 404, 500, etc.)                          │
│  ├── Headers                                                    │
│  ├── Body (HTML/JSON)                                           │
│  └── Cookies                                                    │
│                                                                  │
│  Browser Processes:                                             │
│  ├── Parse HTML                                                 │
│  ├── Load CSS/JS                                                │
│  ├── Render page                                                │
│  ├── Execute JavaScript (Vue 3, jQuery)                         │
│  └── Display to user                                            │
│                                                                  │
└──────────────────────────────────────────────────────────────────┘
```

---

## 6. Feature Module Interactions

```
                         ┌─────────────────┐
                         │   User Action   │
                         │  (e.g., Add to  │
                         │     Cart)       │
                         └────────┬────────┘
                                  │
                    ┌─────────────┴─────────────┐
                    │                           │
                    ▼                           ▼
            ┌──────────────┐          ┌──────────────────┐
            │   Frontend   │          │   Admin Panel    │
            │  (Customer)  │          │  (Staff)         │
            └──────┬───────┘          └────────┬─────────┘
                   │                          │
                   ▼                          ▼
            ┌──────────────────────────────────────────────┐
            │         API Endpoints / Routes               │
            └────────────────┬─────────────────────────────┘
                             │
           ┌─────────────────┼──────────────────────┐
           │                 │                      │
           ▼                 ▼                      ▼
      ┌──────────┐      ┌──────────┐          ┌──────────┐
      │E-commerce│      │  Blog    │          │ Contact  │
      │ Plugin   │      │ Plugin   │          │ Plugin   │
      └────┬─────┘      └────┬─────┘          └────┬─────┘
           │                 │                     │
           ├─────────────────┼─────────────────────┤
           │                 │                     │
           ▼                 ▼                     ▼
      ┌─────────────────────────────────────────────────┐
      │         Services & Repositories                 │
      │  ├── ProductService                            │
      │  ├── OrderService                              │
      │  ├── PostService                               │
      │  └── ContactService                            │
      └────────────────────┬────────────────────────────┘
                           │
                    ┌──────┴──────┐
                    │             │
                    ▼             ▼
            ┌──────────────┐  ┌──────────────┐
            │  Models      │  │  Cache       │
            │  (Eloquent)  │  │  (Redis)     │
            └────────┬─────┘  └─────┬────────┘
                     │              │
                     ▼              ▼
            ┌────────────────────────────┐
            │      MySQL Database        │
            │  (50+ Tables)              │
            └────────────────────────────┘
```

---

## 7. Admin Panel Navigation Tree

```
ADMIN DASHBOARD (localhost:8000/admin)
═════════════════════════════════════════════════════════════════

Dashboard (Home)
│
├── 📦 E-Commerce
│   ├── Products
│   │   ├── All Products
│   │   ├── Add New
│   │   ├── Categories
│   │   ├── Attributes
│   │   ├── Brands
│   │   └── Reviews
│   ├── Orders
│   │   ├── All Orders
│   │   ├── Pending
│   │   ├── Processing
│   │   └── Shipped
│   ├── Customers
│   │   ├── All Customers
│   │   ├── Add New
│   │   └── Addresses
│   ├── Discounts
│   │   ├── Coupons
│   │   └── Bulk Discounts
│   └── Reports
│       ├── Sales
│       ├── Products
│       └── Customers
│
├── 📝 Content
│   ├── Posts (Blog)
│   │   ├── All Posts
│   │   ├── Add New
│   │   ├── Categories
│   │   └── Tags
│   ├── Pages
│   │   ├── All Pages
│   │   └── Add New
│   ├── Galleries
│   │   ├── All Galleries
│   │   └── Add New
│   ├── Teams
│   ├── Testimonials
│   ├── FAQs
│   └── Locations
│
├── 📧 Marketing
│   ├── Newsletter
│   │   ├── Subscribers
│   │   └── Campaigns
│   ├── Announcements
│   ├── Ads
│   ├── Sale Popups
│   ├── Contacts
│   └── Analytics
│
├── 👥 Users & Permissions
│   ├── Users
│   ├── Roles
│   ├── Permissions
│   └── ACL
│
├── ⚙️ Settings
│   ├── General Settings
│   ├── Email Settings
│   ├── Payment Methods
│   │   ├── Stripe
│   │   ├── PayPal
│   │   ├── Razorpay
│   │   ├── Mollie
│   │   ├── Paystack
│   │   └── SSLCommerz
│   ├── Shipping Settings
│   ├── Tax Settings
│   ├── Currency
│   └── Localization
│
├── 🔌 Plugins
│   ├── Installed Plugins (30+)
│   ├── Plugin Settings
│   ├── Activate/Deactivate
│   └── Remove
│
├── 🎨 Themes
│   ├── Installed Themes
│   ├── Activate Theme
│   ├── Theme Settings
│   └── Customize
│
├── 📁 Media
│   ├── Media Library
│   ├── Upload Files
│   └── Organize Folders
│
├── 📊 Reports & Analytics
│   ├── Sales Report
│   ├── Customer Report
│   ├── Traffic Analytics
│   └── Top Products
│
├── 🔍 SEO
│   ├── Meta Tags
│   ├── Sitemap
│   ├── Robots.txt
│   └── Analytics Integration
│
├── 🛡️ Security
│   ├── Audit Logs
│   ├── Activity Log
│   ├── Backup
│   └── Restore
│
└── 📋 Tools
    ├── Import/Export
    ├── Data Synchronization
    ├── Translation
    ├── Language Settings
    └── Clear Cache
```

---

## 8. Technology Stack

```
FRONTEND
════════════════════════════════════════════════════
    Browser Environment
    │
    ├── HTML Generation
    │   └── Blade Templates (PHP)
    │
    ├── Styling
    │   ├── Bootstrap 5.3.7 (Framework)
    │   ├── Sass/SCSS (Preprocessing)
    │   └── Custom CSS
    │
    ├── Interactivity
    │   ├── Vue 3.3.4 (Framework)
    │   ├── jQuery 3.7.1 (DOM Manipulation)
    │   └── Axios 1.12.0 (HTTP Requests)
    │
    ├── UI Libraries
    │   ├── Magnific Popup (Lightbox)
    │   ├── Swiper (Carousel)
    │   ├── Cropperjs (Image Cropping)
    │   └── Various Bootstrap plugins
    │
    └── Utilities
        ├── Lodash 4.17.21 (Helper Functions)
        ├── Moment.js 2.30.1 (Date/Time)
        └── Sanitize HTML 2.17.0


BACKEND
════════════════════════════════════════════════════
    Web Server (Apache/Nginx with FastCGI)
    │
    └── PHP 8.2 / 8.3
        │
        ├── Framework
        │   └── Laravel 12.0 (MVC Framework)
        │
        ├── ORM & Database
        │   ├── Eloquent ORM
        │   ├── Query Builder
        │   ├── Doctrine DBAL (Migrations)
        │   └── MySQL 8.0
        │
        ├── CMS Platform
        │   └── Botble CMS
        │       ├── Core Modules (10)
        │       └── Plugins (30+)
        │
        ├── Authentication
        │   ├── Laravel Sanctum (API tokens)
        │   ├── Native Laravel Auth
        │   └── OAuth (Social Login)
        │
        ├── Caching
        │   ├── Predis (Redis Client)
        │   ├── File Cache
        │   └── Database Cache
        │
        ├── HTTP & API
        │   ├── Guzzle 7.9 (HTTP Client)
        │   └── JSON-RPC support
        │
        ├── Queue & Jobs
        │   ├── Laravel Queue
        │   └── Job Processing
        │
        ├── Mail & Notifications
        │   ├── Multiple drivers
        │   └── Queue support
        │
        └── Development Tools
            ├── Artisan CLI
            ├── Tinker (REPL)
            ├── Debugbar
            ├── Larastan (Static Analysis)
            └── Pint (Code Style)


DATABASE
════════════════════════════════════════════════════
    MySQL 8.0
    │
    ├── 50+ Tables
    ├── Foreign Keys
    ├── Indexes
    ├── Views
    └── Stored Procedures (optional)


EXTERNAL SERVICES
════════════════════════════════════════════════════
    Payment Gateways
    ├── Stripe
    ├── PayPal
    ├── Razorpay
    ├── Mollie
    ├── Paystack
    └── SSLCommerz

    Cloud Services
    ├── AWS S3 (File Storage)
    ├── AWS SES (Email Sending)
    └── AWS Translate (Translation)

    Third-party APIs
    ├── Google (Analytics, Maps)
    ├── Shippo (Shipping)
    └── Social Media (OAuth)


BUILD & DEPLOYMENT
════════════════════════════════════════════════════
    Development
    ├── Laravel Mix
    ├── Webpack (Bundling)
    ├── Node Package Manager (npm)
    └── Sass Compiler

    Testing
    ├── PHPUnit 11.0.1
    ├── Test Database
    └── Factories & Seeders

    DevOps
    ├── Docker & Docker Compose
    ├── Laravel Sail
    └── Environment Configuration
```

---

This comprehensive architecture documentation covers all major aspects of the EGOSS project!
