<?php
require_once '../includes/db.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);
    $phone = trim($_POST['phone']);
    if ($password !== $confirmPassword) {
        die("❌ Passwords do not match!");
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->rowCount() > 0) {
            die("⚠️ Email already registered.");
        }

        $insert = $conn->prepare("INSERT INTO users (email, password, phone) VALUES (:email, :password, :phone)");
        $insert->execute([
            'email' => $email,
            'password' => $hashedPassword,
            'phone' => $phone
        ]);
        echo "✅ Account created successfully!";
    } catch (PDOException $e) {
        echo "❌ Database error: " . $e->getMessage();
    }
}
?>
