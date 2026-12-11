<?php
$host = 'localhost';
$dbname = 'attendance';
$dbuser = 'root';
$dbpass = '';
//ZITOUNI ABDELKADER
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('Database connection failed.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

$stmt = $pdo->prepare('SELECT id, username, password, role FROM user_account WHERE username = :username LIMIT 1');
$stmt->execute([':username' => $username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    session_start();
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    switch ($user['role']) {
        case 'student':
            header('Location: student.php');
            break;
        case 'professor':
            header('Location: professor.php');
            break;
        case 'admin':
            header('Location: admin.php');
            break;
        default:
            header('Location: login.php?error=1');
    }
    exit;
}

header('Location: login.php?error=1');
exit;
