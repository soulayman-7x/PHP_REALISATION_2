<?php
session_start();

$users = [

    [
        "name" => "SOULAYMAN",
        "password" => "admin123",
        "role" => "ADMIN",
        "active" => true
    ],

    [
        "name" => "Sara",
        "password" => "pass456",
        "role" => "trainer",
        "active" => true
    ],

    [
        "name" => "Leila",
        "password" => "test789",
        "role" => "student",
        "active" => false
    ],

    [
        "name" => "Alae",
        "password" => "test309",
        "role" => "student",
        "active" => true
    ]
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $message = '';
    $user_find = false;

    foreach ($users as $user) {
        if ($username === $user['name'] && $password === $user['password']) {
            $user_find = true;

            if ($user['active'] == true) {
                session_regenerate_id(true);
                $_SESSION['auth'] = true;
                $_SESSION['username'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                header("Location: dashboard.php");
                exit;
            } else {
                $message = "Account deactivated!";
                break;
            }
        }
    }

    if ($user_find === false) {
        $message = "Incorrect credentials";
    }

    echo $message;
}   

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X // LOGIN</title>
</head>

<body>
    <div class="container">
        <h1>Login</h1>
        <form action="login.php" method="POST">

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <br><br>
            <input type="submit" value="Login">
        </form>
    </div>
</body>

</html>