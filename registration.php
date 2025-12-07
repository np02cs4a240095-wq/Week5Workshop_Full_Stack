<?php
$name = $email = $password = $confirmPassword = "";
$errors = [];
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if (strlen($password) < 8 || !preg_match("/[!@#$%^&*]/", $password)) {
        $errors[] = "Password must be at least 8 characters and include a special character.";
    }
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $usersFile = "users.json";
        if (!file_exists($usersFile)) {
            file_put_contents($usersFile, "[]");
        }

        $users = json_decode(file_get_contents($usersFile), true);

        
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];
        $users[] = $newUser;

        if (file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT))) {
            $successMessage = "Registration successful!";
            $name = $email = $password = $confirmPassword = "";
        } else {
            $errors[] = "Error saving user data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 380px;
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        label {
            margin-top: 12px;
            font-size: 14px;
            display: block;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 8px;
            border: none;
            outline: none;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            transition: 0.3s;
        }

        input:focus {
            background: rgba(255, 255, 255, 0.45);
            box-shadow: 0 0 8px #ffffffa8;
        }

        .btn {
            margin-top: 18px;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            background: #00e1ff;
            color: #000;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            font-size: 15px;
        }

        .btn:hover {
            background: #14ffec;
            transform: scale(1.03);
        }

        .error, .success {
            padding: 10px;
            border-radius: 6px;
            margin-top: 10px;
            font-size: 14px;
            text-align: center;
            animation: fadeIn 0.4s ease-in-out;
        }

        .error {
            background: rgba(255, 0, 0, 0.4);
        }

        .success {
            background: rgba(0, 255, 0, 0.4);
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Register Account</h2>

    <?php if (!empty($successMessage)): ?>
        <div class="success"><?= $successMessage ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <div class="error"><?= $error ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="post" action="">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">

        <label>Password:</label>
        <input type="password" name="password">

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">

        <button type="submit" class="btn">Register</button>
    </form>
</div>

</body>
</html>
