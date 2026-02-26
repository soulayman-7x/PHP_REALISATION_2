<?php 
session_start();

if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    header("Location: login.php");
    exit;
}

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

<a href="logout.php">Logout</a>