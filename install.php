<?php
/**
 * Timsy Food Rescue - Installer
 * Visit /TimsyFoodRescue/install.php once to create the database, tables,
 * the first admin account and demo seed data.
 */
require_once __DIR__ . '/config/config.php';

$messages = [];
$error = null;

try {
    // Connect without DB selected to create it
    $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $messages[] = "Database `" . DB_NAME . "` ready.";
    $pdo->exec("USE `" . DB_NAME . "`");

    // ---- Tables ----
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(160) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS food_donations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        donor_name VARCHAR(160) NOT NULL,
        phone VARCHAR(40) NOT NULL,
        food_type VARCHAR(120) NOT NULL,
        quantity VARCHAR(120) NOT NULL,
        description TEXT,
        county VARCHAR(80) NOT NULL,
        location VARCHAR(200) NOT NULL,
        pickup_time VARCHAR(120),
        status ENUM('new','contacted','collected','cancelled') DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS rescue_homes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        home_name VARCHAR(180) NOT NULL,
        contact_person VARCHAR(160) NOT NULL,
        phone VARCHAR(40) NOT NULL,
        whatsapp VARCHAR(40),
        email VARCHAR(160),
        county VARCHAR(80) NOT NULL,
        location VARCHAR(200) NOT NULL,
        children_count INT DEFAULT 0,
        registration_no VARCHAR(120),
        description TEXT,
        status ENUM('pending','verified','rejected') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS cash_donations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        donor_name VARCHAR(160) NOT NULL,
        phone VARCHAR(40),
        email VARCHAR(160),
        amount DECIMAL(12,2) NOT NULL,
        method ENUM('mpesa','paypal','manual') NOT NULL,
        payment_method VARCHAR(20) NOT NULL,
        reference VARCHAR(160),
        status ENUM('pending','completed','failed') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    $messages[] = "Tables created.";

    // ---- First admin ----
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE email = ?");
    $stmt->execute([ADMIN_EMAIL]);
    if ((int)$stmt->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO admins (name, email, password_hash) VALUES (?,?,?)")
            ->execute([ADMIN_NAME, ADMIN_EMAIL, password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT)]);
        $messages[] = "Admin account created: " . ADMIN_EMAIL . " (password from config).";
    } else {
        $messages[] = "Admin account already exists.";
    }

    // ---- Seed demo data ----
    if ((int)$pdo->query("SELECT COUNT(*) FROM food_donations")->fetchColumn() === 0) {
        $foods = [
            ['Mary Wanjiku','+254712345678','Cooked rice & beans','Approx. 40 servings','Surplus from event catering','Nairobi','Westlands, near Sarit Centre','Today before 6pm','new'],
            ['Hilton Hotel','+254733111222','Bread & pastries','60 loaves','Daily surplus bakery items','Nairobi','Upper Hill','Every morning','contacted'],
            ['Green Grocers Ltd','+254700998877','Fresh vegetables','25 kg','Slightly imperfect but fresh produce','Kiambu','Thika Road, Ruiru','Weekends','collected'],
            ['Amina Yusuf','+254722334455','Maize flour & cooking oil','10 packets','Donation drive contribution','Mombasa','Nyali','Flexible','new'],
        ];
        $st = $pdo->prepare("INSERT INTO food_donations (donor_name,phone,food_type,quantity,description,county,location,pickup_time,status) VALUES (?,?,?,?,?,?,?,?,?)");
        foreach ($foods as $f) { $st->execute($f); }
        $messages[] = "Seeded " . count($foods) . " sample food donations.";
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM rescue_homes")->fetchColumn() === 0) {
        $homes = [
            ['Hope Children Home','Pastor John Kamau','+254711222333','254711222333','hope@example.org','Nairobi','Kasarani','48','OP.218/051/2014','Home for orphaned and vulnerable children since 2014.','verified'],
            ['Mama Care Rescue Centre','Grace Achieng','+254722445566','254722445566','mamacare@example.org','Kisumu','Kondele','32','REG/2018/0042','Rescue centre for street-connected children.','pending'],
            ['Sunrise Childrens Shelter','Daniel Mutua','+254700334455','254700334455','sunrise@example.org','Machakos','Athi River','25',null,'Newly established shelter awaiting documentation.','pending'],
        ];
        $st = $pdo->prepare("INSERT INTO rescue_homes (home_name,contact_person,phone,whatsapp,email,county,location,children_count,registration_no,description,status) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        foreach ($homes as $h) { $st->execute($h); }
        $messages[] = "Seeded " . count($homes) . " sample rescue homes.";
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM cash_donations")->fetchColumn() === 0) {
        $cash = [
            ['Peter Otieno','+254712000111',null,'2000.00','mpesa','mpesa','QGR45TXYZ','completed'],
            ['Anonymous',null,'donor@example.com','50.00','paypal','paypal','PAYID-XYZ','completed'],
            ['Faith Njeri','+254733222111',null,'500.00','manual','manual',null,'pending'],
        ];
        $st = $pdo->prepare("INSERT INTO cash_donations (donor_name,phone,email,amount,method,payment_method,reference,status) VALUES (?,?,?,?,?,?,?,?)");
        foreach ($cash as $c) { $st->execute($c); }
        $messages[] = "Seeded " . count($cash) . " sample cash donations.";
    }

} catch (Throwable $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Install &middot; <?= SITE_NAME ?></title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6">
  <div class="max-w-xl w-full bg-white rounded-2xl shadow-xl p-8">
    <h1 class="text-2xl font-bold text-emerald-700 mb-1"><?= SITE_NAME ?> &mdash; Installer</h1>
    <p class="text-slate-500 mb-6 text-sm">One-time setup of database, tables, admin and demo data.</p>
    <?php if ($error): ?>
      <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-4">
        <strong>Error:</strong> <?= htmlspecialchars($error) ?>
      </div>
    <?php else: ?>
      <ul class="space-y-2 mb-6">
        <?php foreach ($messages as $m): ?>
          <li class="flex items-start gap-2 text-slate-700"><span class="text-emerald-500">&#10004;</span><?= htmlspecialchars($m) ?></li>
        <?php endforeach; ?>
      </ul>
      <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4 text-sm text-emerald-800 mb-6">
        Setup complete. Admin login: <strong><?= ADMIN_EMAIL ?></strong> / password from <code>config/config.php</code>.
        <br>Please delete or rename <code>install.php</code> after setup.
      </div>
    <?php endif; ?>
    <div class="flex gap-3">
      <a href="<?= BASE_URL ?>/index.php" class="flex-1 text-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-lg">Go to site</a>
      <a href="<?= BASE_URL ?>/admin/login.php" class="flex-1 text-center bg-slate-800 hover:bg-slate-900 text-white font-semibold py-3 rounded-lg">Admin login</a>
    </div>
  </div>
</body>
</html>
