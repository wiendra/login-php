<?php
    session_start();
    $errors = $_SESSION["errors"] ?? [];
    $old    = $_SESSION["old"] ?? [];
    $success = $_SESSION["success"] ?? null;
    unset($_SESSION["errors"], $_SESSION["old"], $_SESSION["success"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

<body>
    <div class="card">
        <h1>Login</h1>
        <?php if ($success): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>
        <?php if (!empty($errors['login'])): ?>
            <div class="error"><?= $errors['login'] ?></div>
        <?php endif; ?>
        <form action="login-action.php" method="post">
            <input type="text" name="identifier" placeholder="Username or Email"
                   value="<?= htmlspecialchars($old['identifier'] ?? '') ?>" class="input">
            <?php if (!empty($errors['identifier'])): ?><div class="error"><?= $errors['identifier'] ?></div><?php endif; ?>

            <input type="password" name="password" placeholder="Password" class="input">
            <?php if (!empty($errors['password'])): ?><div class="error"><?= $errors['password'] ?></div><?php endif; ?>

            <button type="submit" class="button">Login</button>
        </form>
        <a href="register.php">Register</a>
    </div>
</body>

</body>
</html>