<?php
require_once __DIR__ . '/../includes/functions.php';

function admin(): ?array { return $_SESSION['admin'] ?? null; }

function require_admin(): void {
    if (!admin()) {
        header('Location: ' . url('admin/login.php'));
        exit;
    }
}

function admin_login(string $email, string $password): bool {
    $stmt = db()->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([trim($email)]);
    $row = $stmt->fetch();
    if ($row && password_verify($password, $row['password_hash'])) {
        $_SESSION['admin'] = ['id' => $row['id'], 'name' => $row['name'], 'email' => $row['email']];
        return true;
    }
    return false;
}

function admin_logout(): void {
    unset($_SESSION['admin']);
}
