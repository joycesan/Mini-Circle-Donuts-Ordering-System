# Ukay Chic Closet - Online Ordering System

A full PHP/MySQL online ordering website for an **ukay-ukay / clothing store**.

## Features

### Customer
- No customer login required
- Product listing with images, price, stock, category
- Add to Cart and Order Now
- Cart update/remove quantity
- Checkout form
- GCash online payment through PayMongo Checkout Session
- Manual GCash QR fallback with proof upload
- COD / Pick-up payment option
- Order confirmation with tracking code
- Track order by order code and contact number

### Admin
- Secure admin login
- Dashboard cards and recent orders
- New order notification badge, popup, and polling every 5 seconds
- Order management
- Update order status and payment status
- Print receipt
- Export CSV
- Product CRUD with image upload
- Category CRUD
- Business and GCash settings

## Owner Admin Setup

This version is ready for selling to a business owner. There is **no default admin account** in the database.

After importing the database, open:

`http://localhost/mini-circle-ordering-system/owner_setup.php`

The real business owner will create their own admin account, business details, and GCash details. After one admin account is created, the setup page automatically closes and redirects to the admin login.

---

## Local XAMPP Setup

1. Download or unzip this folder:
   `mini-circle-ordering-system`

2. Move the folder to:
   `C:\xampp\htdocs\mini-circle-ordering-system`

3. Start XAMPP:
   - Apache: Start
   - MySQL: Start

4. Open phpMyAdmin:
   `http://localhost/phpmyadmin`

5. Import database:
   - Click **New**
   - Create database name: `mini_circle_orders`
   - Click the database
   - Click **Import**
   - Choose: `database/mini_circle_orders.sql`
   - Click **Go**

6. Copy environment file:
   - Copy `.env.example`
   - Rename the copy to `.env`

7. Keep local config like this:
   ```env
   APP_URL="http://localhost/mini-circle-ordering-system"
   DB_HOST="localhost"
   DB_NAME="mini_circle_orders"
   DB_USER="root"
   DB_PASS=""
   ```

8. Open customer website:
   `http://localhost/mini-circle-ordering-system`

9. Create the owner admin first:
   `http://localhost/mini-circle-ordering-system/owner_setup.php`

10. After setup, open admin login:
   `http://localhost/mini-circle-ordering-system/admin/login.php`

---

## How to Test Customer Ordering

1. Open `products.php`
2. Click **Add** or **Order Now**
3. Go to cart
4. Checkout
5. Fill in details
6. Choose payment:
   - Cash on Delivery
   - Manual GCash
   - PayMongo GCash

For PayMongo GCash to redirect, you must add your PayMongo test secret key in `.env`.

---

## PayMongo GCash Setup

This project uses PayMongo Checkout Sessions.

### Test/Sandbox Mode

1. Create or log in to your PayMongo account.
2. Get your **test public key** and **test secret key**.
3. Add them to `.env`:

```env
PAYMONGO_PUBLIC_KEY="pk_test_xxxxxxxxx"
PAYMONGO_SECRET_KEY="sk_test_xxxxxxxxx"
PAYMONGO_WEBHOOK_SECRET="your_webhook_secret_if_available"
```

4. In PayMongo dashboard, create a webhook pointing to:

Local testing needs a public tunnel like ngrok:
`https://your-ngrok-url.ngrok-free.app/mini-circle-ordering-system/webhook/payment_webhook.php`

Online/cPanel:
`https://yourdomain.com/webhook/payment_webhook.php`

5. Listen to:
- `payment.paid`
- `payment.failed`

### Live Mode

1. Make sure your PayMongo account is approved for live payments.
2. Replace test keys with live keys in `.env`:

```env
PAYMONGO_PUBLIC_KEY="pk_live_xxxxxxxxx"
PAYMONGO_SECRET_KEY="sk_live_xxxxxxxxx"
```

3. Change:
```env
APP_ENV="production"
APP_URL="https://yourdomain.com"
```

4. Update webhook URL in PayMongo dashboard to your real domain:
`https://yourdomain.com/webhook/payment_webhook.php`

Important: Never put the secret key in frontend JavaScript.

---

## Manual GCash QR Fallback

1. Login to admin.
2. Go to **Settings / GCash**.
3. Enter:
   - GCash Name
   - GCash Number
   - Upload GCash QR image
4. Customer can choose **Manual GCash QR** and upload proof of payment.
5. Admin opens the order and verifies proof manually.
6. Admin changes payment status to **Paid**.

---

## cPanel / Shared Hosting Upload Guide

1. Zip the project folder.
2. Login to your hosting cPanel.
3. Open **File Manager**.
4. Go to `public_html`.
5. Upload the zip.
6. Extract it.
7. If your domain should open directly to the system, move all files inside `mini-circle-ordering-system` into `public_html`.
8. Create MySQL database in cPanel:
   - MySQL Database Wizard
   - Create database
   - Create database user
   - Assign user with all privileges
9. Open phpMyAdmin in cPanel.
10. Import `database/mini_circle_orders.sql`.
11. Create `.env` file in your website root:

```env
APP_NAME="Ukay Chic Closet"
APP_URL="https://yourdomain.com"
APP_ENV="production"

DB_HOST="localhost"
DB_NAME="cpaneluser_mini_circle_orders"
DB_USER="cpaneluser_dbuser"
DB_PASS="your_database_password"

PAYMONGO_PUBLIC_KEY="pk_live_or_test_xxxxx"
PAYMONGO_SECRET_KEY="sk_live_or_test_xxxxx"
PAYMONGO_WEBHOOK_SECRET=""
```

12. Make upload folders writable:
   - `assets/uploads/products`
   - `assets/uploads/payments`
   - `assets/uploads/logo`

Usually permission `755` works. If upload fails, ask hosting support.

13. Open your domain and test.

---

## Order Status Flow

Admin can update:
- Pending
- Confirmed
- Preparing
- Out for Delivery
- Ready for Pick-up
- Completed
- Cancelled

Payment statuses:
- Unpaid
- Pending
- Paid
- Failed
- Refunded

---

## Files to Edit Most Often

- `.env` for website URL, database, PayMongo keys
- `assets/css/style.css` for design
- `admin/settings.php` for business/GCash settings
- `database/mini_circle_orders.sql` for fresh import

---

## Notes

- This is built for standard PHP hosting and XAMPP.
- Customer does not need an account.
- Admin pages are protected by session login.
- SQL injection protection uses PDO prepared statements.
- Passwords use `password_hash()` and `password_verify()`.
- Uploads accept image files only.
- PayMongo needs valid API keys and webhook registration to process real GCash payments.

---

## Selling / Client Handover Guide

Use this flow if you will sell the website to another business owner:

1. Upload the website files to the client hosting/cPanel.
2. Import `database/mini_circle_orders.sql` in phpMyAdmin.
3. Edit `.env` with the client domain and database details.
4. Open `/owner_setup.php` on the client website.
5. Let the real owner enter their business details and create their own admin email/password.
6. After setup, the owner can login at `/admin/login.php`.
7. For extra security, you may delete or rename `owner_setup.php` after the owner account is created. The file is already protected because it will not run if an admin account exists.

Important: Do not give your own admin email/password to the client. Let the owner create their own admin account.


## Theme / Background Settings

The owner can now change the customer website background so the website does not always look like a clothing-store design.

1. Log in to `/admin/login.php`.
2. Go to **Settings / Theme**.
3. Choose a customer background preset: Fashion Rose/Pink, Soft Pastel, Vintage Boutique/Brown, Clean Minimal, Fresh Clean/Green, or Dark Elegant.
4. Optional: upload a custom background image. Recommended size is 1920x1080 JPG/PNG/WEBP.
5. Click **Save Settings**.

If you already imported the old database, open phpMyAdmin and run:

```sql
source database/upgrade_theme_background.sql
```

Or manually open `database/upgrade_theme_background.sql`, copy the SQL, and run it in phpMyAdmin.


## cPanel / Online Upload Guide

1. Zip the project folder or use the included package.
2. Log in to your hosting cPanel.
3. Open **File Manager** and go to **public_html**.
4. Upload the project zip and extract it.
5. Create a MySQL database and database user in cPanel.
6. Import `database/mini_circle_orders.sql` into phpMyAdmin.
7. Edit `.env` with your live domain, database name, username, and password.
8. Point `APP_URL` to your live domain, for example: `https://yourdomain.com`.
9. If the project is inside a folder, update `APP_URL` to include that folder name.
10. Open your website, run `owner_setup.php`, then log in as the owner/admin.

This package is already organized for shared hosting / cPanel upload.
