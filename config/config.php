<?php
/**
 * Timsy Touch - Central Configuration
 * Edit the values below to match your environment.
 */

// ---------- Database ----------
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'timsy_food_rescue');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default WAMP root password is empty

// ---------- Site ----------
define('SITE_NAME', 'Timsy Touch');
define('SITE_TAGLINE', 'Rescuing food. Feeding children. Building hope in Kenya.');
// Base URL (adjust if your folder name differs)
define('BASE_URL', '/TimsyFoodRescue');

// ---------- Organisation contact ----------
define('ORG_PHONE', '+254700000000');          // Displayed contact line
define('ORG_WHATSAPP', '254700000000');         // WhatsApp number (no +)
define('ORG_EMAIL', 'hello@timsytouch.org');

// ---------- M-Pesa (Safaricom Daraja) ----------
// Get these from https://developer.safaricom.co.ke
define('MPESA_ENV', 'production');                  // 'sandbox' or 'production'
define('MPESA_CONSUMER_KEY', 'lXirulDrhRTsteUGh0GRnAOPG3DprHkXQKunTMCpFQDlm9Bt');
define('MPESA_CONSUMER_SECRET', '974WCcFF9caAOq4rD70a8196ZZZA27Zl3IGZDtKrQpkj7vARsF0zvIiNp0GuxDZT');
define('MPESA_SHORTCODE', '4115293');             // Paybill / Till (sandbox test: 174379)
define('MPESA_PASSKEY', '76b6d66d29fb05777599f5d18f5fb675c1970e8ae2c3c9b4884a85043efddb41');
define('MPESA_CALLBACK_URL', 'https://6eb4-102-219-210-222.ngrok-free.app/TimsyFoodRescue/api/mpesa-callback.php');
// Manual fallback (always works without API keys)
define('MPESA_PAYBILL', '4115392');
define('MPESA_ACCOUNT', 'TIMSY TOUCH');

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
