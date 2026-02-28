# E-commerce Order Flow

A Laravel application demonstrating a simple order flow: browse products, cart, checkout, and admin order management with full refunds.

## Design

**Models:** User, Product, Order, OrderItem, CartItem. Orders have many order items (with snapshot price/quantity). Cart is one row per user+product, so adding the same product again just bumps quantity.

**Services:** CartService, CheckoutService, RefundService hold the logic; controllers just call them. CheckoutService uses CartService to clear the cart after a successful order. Refund is a single invokable controller.

**Enums:** OrderStatus (Completed, Refunded) and UserRole (Admin, User). Refund rules live in custom exceptions under `App\Exceptions\Order`; the controller catches OrderException and shows the message.

**Concurrency:** We use `lockForUpdate()` in transactions for checkout, refund, and cart add/update so we don’t oversell or double-refund. 

**Cart display:** CartItemData is a small readonly DTO built from CartItem for the cart view (name, price, quantity, line total).

## Trade-offs

- Full-order refunds only (no partial refunds).
- Order status is only Completed or Refunded (no Pending, Cancelled, etc.).
- Stock goes down at checkout and back up on refund. Nothing is reserved while items are in the cart.
- Only admins can refund (admin middleware). No customer self-serve refund.

## Setup

You need PHP 8.2+, Composer, Node/npm, and MySQL (or change `.env` for another DB).

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### Database

Create a MySQL database (e.g. `order_flow_db`) and set it in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=order_flow_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

Run migrations:

```bash
php artisan migrate
```

###  Seed data 

Seeds an admin user, two regular users, and 10 products:

```bash
php artisan db:seed
```

Seeded users (password for all: `password`):

| Email            | Role  |
|------------------|-------|
| admin@example.com | Admin |
| user1@example.com | User  |
| user2@example.com | User  |

Open **http://localhost:8000** in your browser.

### Run tests

```bash
php artisan test
```

---

## Quick flow

1. **Guest**: View home, browse products.  
2. **User**: Log in → add products to cart → adjust quantities → checkout (cart is cleared, order is created, stock is reduced).  
3. **Admin**: Log in as admin → visit `/admin/orders` → refund a completed order (stock is restored, order status set to Refunded).
