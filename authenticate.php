<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$userid   = isset($_POST['userid']) ? trim($_POST['userid']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($userid === '' || $password === '') {
    $error = urlencode('Please provide both a userid and password.');
    header("Location: login.php?error={$error}");
    exit;
}

require 'db.php';

try {
    $stmt = $pdo->prepare('SELECT id, userid, password_hash, full_name, role FROM users WHERE userid = :userid LIMIT 1');
    $stmt->execute(['userid' => $userid]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['userid']    = $user['userid'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role'];

        header('Location: intranet.php');
        exit;
    } else {
        $error = urlencode('Invalid credentials. Please check your Crew ID and Access Code.');
        header("Location: login.php?error={$error}");
        exit;
    }

} catch (Exception $e) {
    $error = urlencode('An unexpected error occurred. Please try again later.');
    header("Location: login.php?error={$error}");
    exit;
}
