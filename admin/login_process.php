<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Verify password
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                
                // Save session info
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'] ?? 'guest';

                // Return JSON success
                echo json_encode([
                    "success" => true,
                    "role" => $user['role'] ?? 'user'
                ]);
                exit;
            } else {
                echo json_encode([
                    "success" => false,
                    "message" => "Invalid password"
                ]);
                exit;
            }
        } else {
            echo json_encode([
                "success" => false,
                "message" => "No user found with that email"
            ]);
            exit;
        }
    } catch (PDOException $e) {
        echo json_encode([
            "success" => false,
            "message" => "Database error: " . $e->getMessage()
        ]);
        exit;
    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "message" => "Unexpected error: " . $e->getMessage()
        ]);
        exit;
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
    exit;
}
?>
