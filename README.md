# ☕ BrewBloom

**A smart coffee shop platform: order coffee your way, reserve a table, and earn loyalty points.**
Built with Laravel 11, Blade, Tailwind CSS and Alpine.js.

[![CI](https://github.com/ShifaulHasan/brewbloom-coffee-platform/actions/workflows/ci.yml/badge.svg)](https://github.com/ShifaulHasan/brewbloom-coffee-platform/actions/workflows/ci.yml)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

**Live demo:** _coming soon_

![Hero](docs/screenshots/01-hero.png)

## Try it in 30 seconds

Open the sign in page and use the **one click demo buttons**, no sign up needed.

| Role | What you can do |
|---|---|
| **Customer (demo)** | Order coffee, pay online on the demo gateway, track the order live, book a table, use loyalty points |
| **Admin (demo)** | Manage the menu, stock, banners and tables, move orders from Pending to Brewing to Ready, read the analytics |

Tip: open the customer and the admin in two browsers. When the admin moves an order forward, the customer's tracker and the public pickup board update on their own.

## Features

### Customer
- **Scroll driven hero:** a kettle pours coffee into a cup as you scroll (GSAP and SVG), with steam, floating beans and pointer parallax.
- **Live customizer:** pick size, milk and sugar level, and watch the drawing and the price change instantly.
- **Menu:** category filters, live search, Today's special, sold out items with a note from the shop.
- **Ajax cart drawer:** add, change and remove items without reloading the page.
- **Checkout:** pay at the counter or pay online, use loyalty points for a discount, leave a note for the kitchen.
- **Live order tracking:** a four step tracker that follows the kitchen in real time.
- **PDF receipts:** generated in the background by a queued job.
- **Table reservations:** choose a day, a time slot and guests, and see only the tables that are really free.
- **Loyalty points:** earn 1 point per ৳10 when you collect an order, and spend 100 points for ৳50 off.
- **Account page:** details, points history, reservations and recent orders.

### Admin
- **Dashboard:** 7 day order value chart, best sellers, orders waiting.
- **Live order board:** move orders Pending → Brewing → Ready → Collected, or cancel them.
- **Menu management:** add items with photo upload, set prices and a special price, mark an item **sold out with a note customers can read**, hide items, manage categories.
- **Content control:** hero banners (with a live preview), tables and their seats, upcoming reservations.
- Everything on the home page comes from the database, nothing is hard coded.

## Screenshots

| | |
|---|---|
| ![Menu](docs/screenshots/02-menu.png) | ![Customizer](docs/screenshots/03-customizer.png) |
| ![Cart](docs/screenshots/04-cart.png) | ![Checkout](docs/screenshots/05-checkout.png) |
| ![Order tracking](docs/screenshots/06-order-tracking.png) | ![Reservation](docs/screenshots/07-reservation.png) |
| ![Admin dashboard](docs/screenshots/08-admin-dashboard.png) | ![Admin orders](docs/screenshots/09-admin-orders.png) |

## Tech stack

| Layer | Tools |
|---|---|
| Backend | PHP 8.2, Laravel 11, MySQL or MariaDB |
| Frontend | Blade, Tailwind CSS 3, Alpine.js, GSAP and ScrollTrigger, Phosphor icons, Vite |
| Payments | SSLCommerz (sandbox) and a built in demo gateway |
| Background jobs | Laravel queue (database driver), dompdf |
| Quality | PHPUnit feature and unit tests, GitHub Actions |

## Architecture highlights

- **Service classes** hold the business rules (`OrderService`, `CartService`, `ReservationService`, `LoyaltyService`, `OrderStatusService`), so controllers stay thin.
- **Form Requests** validate every write, and authorization lives in them or in **Policies** (`OrderPolicy`, `ReservationPolicy`) and an `admin` middleware.
- **Prices are always computed on the server.** The browser only previews them.
- **Eager loading** (`with`, `withSum`, `withCount`) keeps queries flat, with no N+1 problems.
- **Transactions and row locks** (`lockForUpdate`) protect the parts that must not race: two people booking one table, two admins moving one order, spending the same points twice.
- **Idempotent operations:** payment callbacks, point refunds and status changes are safe to run twice.
- **Queued jobs** build PDF receipts after the response is sent.
- **Reusable Blade components** for forms, cards and illustrations.
- **Accessibility and motion:** keyboard friendly controls, focus states, `prefers-reduced-motion` support, animations use only `transform` and `opacity`.

## Payments

Online payment has three modes, chosen automatically by `SslCommerzService`:

| Mode | When | What happens |
|---|---|---|
| `sandbox` | SSLCommerz store keys are set | The real SSLCommerz sandbox page opens. The server then confirms the payment with the **Validation API** (transaction id and amount) before marking the order paid. |
| `demo` | No keys and `SSLCOMMERZ_DEMO=true` | A built in **demo gateway** simulates the flow (success, failure, cancel). It is clearly labelled as a simulation. |
| off | Neither | The online option is disabled. |

The demo gateway uses short lived signed URLs, and "payment received" needs an HMAC code derived from `APP_KEY`, so an order cannot be marked paid by editing a URL.
The real integration (session, validation, IPN) is in the code and works as soon as you add keys. The IPN webhook needs a public URL, so it only works once deployed.

## Database

```mermaid
erDiagram
    users ||--o{ orders : places
    users ||--o{ reservations : books
    users ||--o{ loyalty_transactions : earns
    categories ||--o{ products : contains
    products ||--o{ order_items : "sold as"
    orders ||--|{ order_items : contains
    orders ||--o{ loyalty_transactions : generates
    restaurant_tables ||--o{ reservations : "held by"

    users {
        bigint id PK
        string name
        string email UK
        string role "admin or customer"
        string phone
        int loyalty_points
    }
    categories {
        bigint id PK
        string name
        string slug UK
        int sort_order
        boolean is_active
    }
    products {
        bigint id PK
        bigint category_id FK
        string name
        string slug UK
        decimal base_price
        decimal special_price
        string image_path
        boolean is_available
        boolean is_sold_out
        string stock_note
        boolean is_special
        boolean is_customizable
    }
    customization_options {
        bigint id PK
        string type "size, milk or sugar"
        string name
        decimal price_modifier
        boolean is_default
    }
    orders {
        bigint id PK
        bigint user_id FK
        string order_number UK
        string status "pending, brewing, ready, completed, cancelled"
        string payment_status
        string payment_method
        decimal subtotal
        decimal discount
        decimal total
        int points_earned
        int points_redeemed
        string receipt_path
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        string product_name "snapshot"
        string size
        string milk
        string sugar_level
        decimal unit_price "snapshot"
        int quantity
        decimal line_total
    }
    loyalty_transactions {
        bigint id PK
        bigint user_id FK
        bigint order_id FK
        int points "positive or negative"
        string type "earned, redeemed, refunded"
    }
    restaurant_tables {
        bigint id PK
        string name UK
        int capacity
        boolean is_active
    }
    reservations {
        bigint id PK
        bigint user_id FK
        bigint restaurant_table_id FK
        date reservation_date
        time start_time
        time end_time
        int guests
        string status
    }
    banners {
        bigint id PK
        string title
        string subtitle
        string button_text
        string button_url
        boolean is_active
    }
    testimonials {
        bigint id PK
        string name
        text quote
        int rating
    }
```

Order items keep a **snapshot** of the name and price, so old orders stay correct when the menu changes.

## Getting started

**Requirements:** PHP 8.2+, Composer 2, Node 20+, MySQL or MariaDB (XAMPP works).

```bash
# 1. Get the code
git clone https://github.com/ShifaulHasan/brewbloom-coffee-platform.git
cd brewbloom-coffee-platform

# 2. Install dependencies
composer install
npm install

# 3. Configure
cp .env.example .env            # on Windows: copy .env.example .env
php artisan key:generate
```

Create an empty database named `coffee_shop` (for example in phpMyAdmin, collation `utf8mb4_unicode_ci`). The defaults in `.env` match XAMPP.

```bash
# 4. Create the tables and fill them with demo data
php artisan migrate --seed
php artisan storage:link

# 5. Run it (three terminals)
php artisan serve          # the app        -> http://127.0.0.1:8000
npm run dev                # CSS and JS
php artisan queue:listen   # background jobs (PDF receipts)
```

`migrate --seed` creates the menu, options, banners, tables, testimonials, 10 users, 36 orders (some are live today) and upcoming reservations.

**Demo accounts** (password `password`): `admin@brewbloom.test` and `customer@brewbloom.test`.

### Environment variables that matter

| Variable | Purpose |
|---|---|
| `DEMO_LOGINS` | Shows the one click demo sign in buttons. Set to `false` for a site with real data. |
| `SSLCOMMERZ_DEMO` | Enables the built in demo gateway when no store keys are set. |
| `SSLCOMMERZ_STORE_ID`, `SSLCOMMERZ_STORE_PASSWORD` | Real SSLCommerz sandbox keys (register at the SSLCommerz sandbox). |
| `QUEUE_CONNECTION` | `database` by default. A worker must run for receipts. |
| `APP_TIMEZONE` | Used for "free right now" and for reservation slots. |

## Tests

```bash
php artisan test
```

The suite uses an in memory SQLite database, so it never touches your MySQL data. It covers access control, the cart, order status changes, points redemption and refunds, and table double booking.

## Project structure

```
app/
  Enums/                 order, payment and reservation statuses
  Http/Controllers/      thin controllers (Admin/, Auth/, customer pages)
  Http/Requests/         validation and authorization
  Jobs/                  GenerateReceiptPdf
  Models/                Eloquent models and relationships
  Policies/              who can see or cancel what
  Services/              business rules
  Support/ProductArt.php picks the animated illustration for each item
resources/views/         Blade pages, components and partials
resources/js/            Alpine components, cart store, GSAP scenes
database/seeders/        realistic demo data
```

## Known limitations and ideas

- Reservation slots are fixed two hour blocks set in `config/brewbloom.php`.
- Menu photos are optional. Items without a photo show a drawn, animated illustration.
- Testimonials are seeded demo data and have no admin screen yet.
- Emails and SMS notifications are not included.

## Author

**Md. Shifaul Hasan**, Laravel developer.
GitHub: [@ShifaulHasan](https://github.com/ShifaulHasan)

Released under the [MIT License](LICENSE).
MIT License

Copyright (c) 2026 Md. Shifaul Hasan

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
