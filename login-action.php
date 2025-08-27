<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db.php";

$errors = [];
$identifier = "";
$password   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST["identifier"] ?? "");
    $password   = trim($_POST["password"] ?? "");

    if ($identifier === "") {
        $errors["identifier"] = "Username or Email is required!";
    }

    if ($password === "") {
        $errors["password"] = "Password is required!";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :identifier OR email = :identifier LIMIT 1");
        $stmt->execute([':identifier' => $identifier]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password'])) {
            $errors["login"] = "Invalid credentials!";
        } else {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["success"] = "Welcome back, " . htmlspecialchars($user["username"]) . "!";
            header("Location: page.php");
            exit;
        }
    }

    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = ['identifier' => $identifier];
    header("Location: index.php");
    exit;
}
