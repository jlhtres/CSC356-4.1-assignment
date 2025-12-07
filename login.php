<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: intranet.php');
    exit;
}

$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mars Tours Employee Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h1><span class="accent">Mars</span> Tours Intranet</h1>
    <p class="meta-text">
        Authorized crew only. Please log in to access the employee intranet.
    </p>

    <?php if (!empty($error)): ?>
        <div class="error-message">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form id="loginForm" method="post" action="authenticate.php" novalidate>
        <label for="userid">Crew ID</label>
        <input type="text" id="userid" name="userid" placeholder="e.g., jhenderson">

        <label for="password">Access Code</label>
        <input type="password" id="password" name="password" placeholder="••••••••">

        <div id="clientError" class="error-message" style="display:none;"></div>

        <button type="submit">Enter Intranet</button>
    </form>

    <p class="meta-text">
        Trouble logging in? Contact Mission Control IT.
    </p>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function (event) {
    const userField = document.getElementById('userid');
    const passField = document.getElementById('password');
    const errorBox = document.getElementById('clientError');

    let messages = [];

    if (!userField.value.trim()) {
        messages.push('Please enter your Crew ID.');
    }

    if (!passField.value.trim()) {
        messages.push('Please enter your Access Code.');
    }

    if (messages.length > 0) {
        event.preventDefault();
        errorBox.style.display = 'block';
        errorBox.textContent = messages.join(' ');
    } else {
        errorBox.style.display = 'none';
    }
});
</script>
</body>
</html>
