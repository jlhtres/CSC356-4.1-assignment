<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: login.php?error=' . urlencode('You have been logged out.'));
exit;
