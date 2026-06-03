<?php
/**
 * Timsy Food Rescue - Central Configuration
 * Edit the values below to match your environment.
 */

// ---------- Database ----------
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'timsy_food_rescue');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default WAMP root password is empty

// ---------- Site ----------
define('SITE_NAME', 'Timsy Food Rescue');
define('SITE_TAGLINE', 'Rescuing food. Feeding children. Building hope in Kenya.');
// Base URL (adjust if your folder name differs)
define('BASE_URL', '/TimsyFoodRescue');

// ---------- Organisation contact ----------
define('ORG_PHONE', '+254700000000');          // Displayed contact line
define('ORG_WHATSAPP', '254700000000');         // WhatsApp number (no +)
define('ORG_EMAIL', 'hello@timsyfoodrescue.org');

// ---------- M-Pesa (Safaricom Daraja) ----------
// Get these from https://developer.safaricom.co.ke
define('MPESA_ENV', 'sandbox');                  // 'sandbox' or 'production'
define('MPESA_CONSUMER_KEY', 'YOUR_CONSUMER_KEY');
define('MPESA_CONSUMER_SECRET', 'YOUR_CONSUMER_SECRET');
define('MPESA_SHORTCODE', '174379');             // Paybill / Till (sandbox test: 174379)
define('MPESA_PASSKEY', 'YOUR_LIPA_NA_MPESA_PASSKEY');
define('MPESA_CALLBACK_URL', 'https://your-public-domain.com/TimsyFoodRescue/api/mpesa-callback.php');
// Manual fallback (always works without API keys)
define('MPESA_PAYBILL', '400200');
define('MPESA_ACCOUNT', 'TIMSY');

// ---------- PayPal ----------
// Get from https://developer.paypal.com
define('PAYPAL_CLIENT_ID', 'YOUR_PAYPAL_CLIENT_ID'); // 'sb' works for sandbox testing
define('PAYPAL_CURRENCY', 'USD');

// ---------- Admin bootstrap ----------
// Used only by install.php to create the first admin account.
define('ADMIN_NAME', 'Administrator');
define('ADMIN_EMAIL', 'admin@timsyfoodrescue.org');
define('ADMIN_PASSWORD', 'Admin@1234'); // CHANGE THIS after first login

// ---------- Errors (turn off in production) ----------
error_reporting(E_ALL);
ini_set('display_errors', '1');

date_default_timezone_set('Africa/Nairobi');
