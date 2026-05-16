<?php

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signup.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $email === '' || $password === '') {
    header('Location: signup.html?error=missing_fields');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: signup.html?error=invalid_email');
    exit;
}

if (strlen($password) < 8) {
    header('Location: signup.html?error=weak_password');
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare(
        'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)'
    );

    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password' => $passwordHash,
    ]);

    header('Location: index.html?signup=success');
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23505') {
        header('Location: signup.html?error=user_exists');
        exit;
    }

    header('Location: signup.html?error=signup_failed');
    exit;
}
