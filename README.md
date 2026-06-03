# Timsy Food Rescue

A food rescue platform for Kenya — connecting surplus food and cash donations to **verified children's rescue homes**. Built with **PHP + MySQL** (runs natively on WAMP) and a modern, fully responsive Tailwind UI.

## Features

- **Public site** with a polished, mobile-first landing page.
- **Donate food** — donors enter what they want to donate, location (county + address) and phone number. No account needed.
- **Donate cash** — tabbed interface for **M-Pesa STK push**, **PayPal**, and a **manual Paybill** fallback.
- **Rescue home registration** — homes apply and are held as *pending* until verified.
- **Admin dashboard** — login, view food donations, verify/reject homes, track cash donations, and **chat applicants on WhatsApp**.

## Tech stack

- PHP 7.4+ / 8.x, MySQL (PDO)
- Tailwind CSS (CDN), Alpine.js, Lucide icons
- Safaricom Daraja (M-Pesa) + PayPal JS SDK

## Setup (WAMP)

1. Ensure WAMP is running (Apache + MySQL green icon).
2. Files live in `c:/wamp64/www/TimsyFoodRescue`.
3. Open the installer once: <http://localhost/TimsyFoodRescue/install.php>
   - Creates the database `timsy_food_rescue`, all tables, the first admin and demo data.
4. Visit the site: <http://localhost/TimsyFoodRescue/index.php>
5. Admin login: <http://localhost/TimsyFoodRescue/admin/login.php>
   - Email: `admin@timsyfoodrescue.org`
   - Password: `Admin@1234` (change in `config/config.php`, then re-run installer or update via DB)
6. **Delete or rename `install.php`** after setup.

## Configuration

All settings live in `config/config.php`:

| Setting | Purpose |
|---|---|
| `DB_*` | MySQL connection (WAMP defaults: user `root`, empty password) |
| `ORG_WHATSAPP` | Your WhatsApp number for chat links (format `2547XXXXXXXX`) |
| `MPESA_*` | Safaricom Daraja credentials for live STK push |
| `MPESA_PAYBILL` / `MPESA_ACCOUNT` | Manual fallback shown on the Paybill tab |
| `PAYPAL_CLIENT_ID` | PayPal app client id (`sb` works for quick sandbox tests) |

### M-Pesa notes
- Without real Daraja keys, the M-Pesa tab gracefully tells users to use the **Paybill** tab — the rest of the app still works.
- `MPESA_CALLBACK_URL` must be a **public HTTPS URL** (e.g. via ngrok) for Safaricom to post results to `api/mpesa-callback.php`.

### PayPal notes
- Amounts are charged in `PAYPAL_CURRENCY` using a rough KES→USD conversion in `donate-cash.php` (`/130`). Adjust as needed.

## Project structure

```
TimsyFoodRescue/
├── config/        config.php, db.php
├── includes/      functions.php, header.php, footer.php
├── api/           mpesa-stk.php, mpesa-callback.php, paypal-record.php
├── admin/         login, dashboard, donations, rescue-homes, cash-donations
├── index.php      landing page
├── donate-food.php
├── donate-cash.php
├── register-home.php
└── install.php    one-time setup
```

## Security checklist for production
- Change the admin password and `error_reporting`/`display_errors` to off in `config/config.php`.
- Delete `install.php`.
- Serve over HTTPS.
- Verify PayPal orders server-side (currently captured client-side) for higher assurance.
