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

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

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
                $message = "ACCOUNT DEACTIVATED!";
                break;
            }
        }
    }

    if ($user_find === false) {
        $message = "INCORRECT CREDENTIALS";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X // LOGIN</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&family=Rajdhani:wght@500;700&display=swap');

        :root {
            --bg-color: #050505;
            --card-bg: rgba(20, 20, 30, 0.6);
            --neon-cyan: #00f3ff;
            --neon-pink: #ff00ff;
            --text-main: #e0e0e0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            font-family: 'Rajdhani', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: 
                linear-gradient(rgba(0, 243, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 243, 255, 0.04) 1px, transparent 1px);
            background-size: 40px 40px;
            overflow: hidden;
        }

        .container {
            background: var(--card-bg);
            padding: 50px 40px;
            width: 400px;
            position: relative;
            backdrop-filter: blur(12px);
            border-top: 2px solid var(--neon-cyan);
            border-bottom: 2px solid var(--neon-pink);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.8);
        }

        .container::before, .container::after {
            content: '';
            position: absolute;
            width: 2px;
            height: 100%;
            top: 0;
        }

        .container::before {
            left: 0;
            background: linear-gradient(to bottom, var(--neon-cyan), transparent);
        }

        .container::after {
            right: 0;
            background: linear-gradient(to top, var(--neon-pink), transparent);
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 40px;
            letter-spacing: 4px;
            color: var(--text-main);
            text-shadow: 0 0 10px var(--neon-cyan), 0 0 20px rgba(255, 0, 255, 0.5);
        }

        h1 span {
            color: var(--neon-cyan);
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: var(--neon-cyan);
            font-size: 1.1rem;
            letter-spacing: 2px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 30px;
            background: rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(0, 243, 255, 0.2);
            border-left: 3px solid var(--neon-cyan);
            color: var(--text-main);
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.2rem;
            outline: none;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: var(--neon-cyan);
            border-left: 3px solid var(--neon-pink);
            box-shadow: 0 0 15px rgba(0, 243, 255, 0.15);
        }

        input[type="submit"] {
            width: 100%;
            padding: 15px;
            margin-top: 10px;
            background: transparent;
            border: 1px solid var(--neon-pink);
            color: var(--neon-pink);
            font-family: 'Orbitron', sans-serif;
            font-size: 1.1rem;
            font-weight: bold;
            letter-spacing: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background: var(--neon-pink);
            color: var(--bg-color);
            box-shadow: 0 0 20px var(--neon-pink);
        }

        .error-message {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid #ff003c;
            border-left: 4px solid #ff003c;
            color: #ff003c;
            padding: 12px;
            margin-bottom: 25px;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.9rem;
            text-align: center;
            letter-spacing: 2px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1><span>7X</span> LOGIN</h1>
        
        <?php if (!empty($message)): ?>
            <div class="error-message"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="username">USERNAME</label>
            <input type="text" id="username" name="username" autocomplete="off" required>
            
            <label for="password">PASSWORD</label>
            <input type="password" id="password" name="password" required>
            
            <input type="submit" value="ENTER">
        </form>
    </div>
</body>

</html>