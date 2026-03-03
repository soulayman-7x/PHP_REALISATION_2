<?php 
session_start();

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7X // DASHBOARD</title>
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
            /* display: flex; */
            height: 100vh;
            background-image: 
                linear-gradient(rgba(0, 243, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 243, 255, 0.02) 1px, transparent 1px);
            background-size: 50px 50px;
            overflow: hidden;
        }

        header {
            width: 100%;
            height: 70px;
            margin-bottom: 150px;
            background: var(--card-bg);
            border-bottom: 1px solid var(--neon-cyan);
            display: flex;
            justify-content: space-between;
            flex-direction: row;
            padding: 10px ;
            backdrop-filter: blur(10px);
            z-index: 10;
        }

        .logo {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            font-size: 2.3rem;
            color: var(--neon-cyan);
            text-shadow: 0 0 10px var(--neon-cyan);
            letter-spacing: 5px;
            margin-bottom: auto;
        }

        .logo span {
            color: var(--text-main);
            text-shadow: none;
            font-size: 1.5rem;
        }

        .main-content {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            position: relative;
        }

        .welcome-text {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            color: var(--neon-cyan);
            text-align: center;
            letter-spacing: 3px;
            text-transform: uppercase;
            border: 1px solid var(--neon-cyan);
            padding: 40px;
            background: rgba(0, 0, 0, 0.5);
            box-shadow: 0 0 30px rgba(0, 243, 255, 0.1);
            margin-bottom: 40px;
        }

        a {
            text-decoration: none;
            color: var(--neon-pink);
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2rem;
            padding: 15px 40px;
            border: 1px solid var(--neon-pink);
            transition: all 0.3s ease;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        a:hover {
            background: var(--neon-pink);
            color: var(--bg-color);
            box-shadow: 0 0 20px var(--neon-pink);
        }
    </style>
</head>

<body>
    <header class="sidebar">
        <div class="logo">7X<span>SYS</span></div>
        <div class="user-role"><?php echo $_SESSION['role']; ?></div>
    </header>

    <main class="main-content">
        <div class="welcome-text">
            <?php 

            $name = $_SESSION['username'];
            $role = $_SESSION["role"];

            switch ($role) {
                case 'ADMIN':
                    echo "Administrator Area. Welcome " . $name;
                    break;

                case 'trainer':
                    echo "Trainer Area. Welcome " . $name;
                    break;

                case 'student':
                    echo "Student Area. Welcome " . $name;
                    break;
            }
            ?>
        </div>
        
        <a href="logout.php">Logout</a>
    </main>
</body>

</html>