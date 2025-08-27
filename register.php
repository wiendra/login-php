<?php
    session_start();
    $errors = $_SESSION['errors'] ?? [];
    $old = $_SESSION['old'] ?? [];
    unset($_SESSION['errors'], $_SESSION['old']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        .card {
            width: 300px;
            height: 350px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 16px;
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }
        .input {
            margin: 10px 0;
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        .button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            margin-bottom: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .error {
            color: red;
            font-size: 0.9em;
            margin-top: -8px;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Register</h1>
        <form action="register-action.php" method="post">
            <input type="text" name="username" placeholder="username" class="input"
                   value="<?= htmlspecialchars($old['username'] ?? '') ?>">
            <?php if (!empty($errors['username'])): ?>
                <div class="error"><?= htmlspecialchars($errors['username']) ?></div>
            <?php endif; ?>

            <input type="email" name="email" placeholder="email" class="input"
                   value="<?= htmlspecialchars($old['email'] ?? '') ?>">
            <?php if (!empty($errors['email'])): ?>
                <div class="error"><?= htmlspecialchars($errors['email']) ?></div>
            <?php endif; ?>

            <input type="password" name="password" placeholder="password" class="input">
            <?php if (!empty($errors['password'])): ?>
                <div class="error"><?= htmlspecialchars($errors['password']) ?></div>
            <?php endif; ?>
            <button type="submit" class="button">Register</button>
        </form>
        <a href="index.php">Login</a>
    </div>
</body>
</html>