<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db.php";

$errors = [];
$username = "";
$email = "";
$password = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST["username"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($username === "") {
        $errors["username"] = "Username is required!";
    }

    if ($email === "") {
        $errors["email"] = "Email is required!";
    }

    if ($password === "") {
        $errors["password"] = "Password is required!";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $errors["email"] = "Email already registered!";
        }
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("INSERT INTO users (username, email, password)
                                VALUES (:username, :email, :password)");
        $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':password' => $hashedPassword
        ]);

        $_SESSION["success"] = "✅ Registration successful. Please login.";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION["errors"] = $errors;
        $_SESSION["old"] = ['username' => $username, 'email' => $email];
        header("Location: register.php");
        exit;
    }
}
