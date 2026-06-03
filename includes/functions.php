<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escape output */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

/** Build a clean URL from BASE_URL (hides the .php extension) */
function url(string $path = ''): string {
    $path = ltrim($path, '/');

    // Separate off any #fragment and ?query so we only touch the file part
    $frag = '';
    if (($h = strpos($path, '#')) !== false) { $frag = substr($path, $h); $path = substr($path, 0, $h); }
    $query = '';
    if (($q = strpos($path, '?')) !== false) { $query = substr($path, $q); $path = substr($path, 0, $q); }

    // Drop trailing .php and collapse index -> directory root
    if (strtolower(substr($path, -4)) === '.php') { $path = substr($path, 0, -4); }
    if ($path === 'index') { $path = ''; }

    return BASE_URL . '/' . $path . $query . $frag;
}

/** Flash messages */
function set_flash(string $type, string $msg): void { $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg]; }
function get_flashes(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

/** CSRF */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_verify(): bool { return isset($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']); }

/** Normalise a Kenyan phone number to 2547######## */
function normalize_phone_ke(string $phone): string {
    $p = preg_replace('/\D+/', '', $phone);
    if (strpos($p, '0') === 0) { $p = '254' . substr($p, 1); }
    elseif (strpos($p, '254') !== 0 && strlen($p) === 9) { $p = '254' . $p; }
    elseif (strpos($p, '7') === 0 && strlen($p) === 9) { $p = '254' . $p; }
    return $p;
}

/** WhatsApp chat link */
function whatsapp_link(string $phone, string $text = ''): string {
    $num = normalize_phone_ke($phone);
    $q = $text ? ('?text=' . rawurlencode($text)) : '';
    return "https://wa.me/{$num}{$q}";
}

/** Kenyan counties */
function ke_counties(): array {
    return [
        'Mombasa','Kwale','Kilifi','Tana River','Lamu','Taita Taveta','Garissa','Wajir','Mandera',
        'Marsabit','Isiolo','Meru','Tharaka Nithi','Embu','Kitui','Machakos','Makueni','Nyandarua',
        'Nyeri','Kirinyaga','Muranga','Kiambu','Turkana','West Pokot','Samburu','Trans Nzoia','Uasin Gishu',
        'Elgeyo Marakwet','Nandi','Baringo','Laikipia','Nakuru','Narok','Kajiado','Kericho','Bomet',
        'Kakamega','Vihiga','Bungoma','Busia','Siaya','Kisumu','Homa Bay','Migori','Kisii','Nyamira',
        'Nairobi'
    ];
}

/** Status badge classes */
function status_badge(string $status): string {
    $map = [
        'new' => 'bg-blue-100 text-blue-700',
        'contacted' => 'bg-amber-100 text-amber-700',
        'collected' => 'bg-emerald-100 text-emerald-700',
        'cancelled' => 'bg-rose-100 text-rose-700',
        'pending' => 'bg-amber-100 text-amber-700',
        'verified' => 'bg-emerald-100 text-emerald-700',
        'rejected' => 'bg-rose-100 text-rose-700',
        'completed' => 'bg-emerald-100 text-emerald-700',
        'failed' => 'bg-rose-100 text-rose-700',
    ];
    return $map[$status] ?? 'bg-slate-100 text-slate-700';
}
