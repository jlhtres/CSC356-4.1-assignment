<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php?error=' . urlencode('Please log in to access the intranet.'));
    exit;
}

$nextFlightTourists = 42;
$spaceshipsAvailable = 7;
$onDutyCrew = 19;
$launchWindow = 'Sol 312 – 18:45 MTC';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mars Tours Employee Intranet</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container intranet-wrapper">
    <div class="header-row">
        <div>
            <h2>Welcome back, <span class="accent"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span></h2>
            <div class="badge">
                <span class="badge-dot"></span>
                <?php echo htmlspecialchars($_SESSION['role']); ?> – Clearance Level: Red Dust
            </div>
        </div>
        <div class="logout-link">
            Logged in as <strong><?php echo htmlspecialchars($_SESSION['userid']); ?></strong><br>
            <a href="logout.php">Log out</a>
        </div>
    </div>

    <div class="intranet-grid" style="margin-top:1.5rem;">
        <div class="card">
            <h3>Next Mars Shuttle – Mission Overview</h3>
            <p class="meta-text">
                The following statistics are synced with Mission Control. Verify before liftoff.
            </p>
            <div class="stats">
                <div class="stat">
                    <div class="stat-label">Tourists Booked (Next Flight)</div>
                    <div class="stat-value"><?php echo $nextFlightTourists; ?></div>
                </div>
                <div class="stat">
                    <div class="stat-label">Spaceships On Standby</div>
                    <div class="stat-value"><?php echo $spaceshipsAvailable; ?></div>
                </div>
                <div class="stat">
                    <div class="stat-label">Crew On Duty Today</div>
                    <div class="stat-value"><?php echo $onDutyCrew; ?></div>;
                </div>
                <div class="stat">
                    <div class="stat-label">Next Launch Window</div>
                    <div class="stat-value"><?php echo htmlspecialchars($launchWindow); ?></div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>HR & Liability Center</h3>
            <p class="meta-text">
                Review these forms before your next shift.
            </p>
            <ul class="links-list">
                <li>
                    <a href="#" onclick="alert('Employee Spaceship Theft Liability Waiver (HR-42B) would open here.'); return false;">
                        Spaceship Theft Liability Waiver (HR-42B)
                    </a>
                </li>
                <li>
                    <a href="#" onclick="alert('Multi-Planet Non-Compete Agreement would open here.'); return false;">
                        Multi-Planet Non-Compete Agreement (HR-19X)
                    </a>
                </li>
                <li>
                    <a href="#" onclick="alert('Wormhole Incident Report Template would open here.'); return false;">
                        Wormhole Incident Report Template
                    </a>
                </li>
                <li>
                    <a href="#" onclick="alert('Meteor Shower Hazard Acknowledgement would open here.'); return false;">
                        Meteor Shower Hazard Acknowledgement
                    </a>
                </li>
            </ul>

            <p class="meta-text" style="margin-top:1rem;">
                By remaining logged in, you acknowledge Mars Tours is not responsible if you “borrow” a ship and
                start a rival tourism company on Europa.
            </p>
        </div>
    </div>
</div>
</body>
</html>
