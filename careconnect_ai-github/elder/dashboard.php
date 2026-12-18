<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["elder_id"]) || $_SESSION["elder_role"] !== "elder") {
    header("Location: login.php");
    exit();
}

$elderId = $_SESSION["elder_id"];
$elderName = $_SESSION["elder_name"];

$healthQuery = $conn->prepare(
    "SELECT blood_pressure, blood_sugar, recorded_at
     FROM health_logs
     WHERE elder_id = ?
     ORDER BY recorded_at DESC
     LIMIT 1"
);
$healthQuery->bind_param("i", $elderId);
$healthQuery->execute();
$latestHealth = $healthQuery->get_result()->fetch_assoc();

$contactQuery = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM emergency_contacts
     WHERE elder_id = ?"
);
$contactQuery->bind_param("i", $elderId);
$contactQuery->execute();
$contactCount = $contactQuery->get_result()->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elder Dashboard | CareConnect AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
    
</head>
<body class="bg-light">

<nav class="navbar bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="../index.php">CareConnect AI</a>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1>Welcome, <?php echo htmlspecialchars($elderName); ?></h1>
        <p class="lead text-secondary">How can we help you today?</p>
    </div>

    <div class="row justify-content-center g-4">
        <div class="col-md-6">
            <a href="sos.php" class="btn btn-danger w-100 p-4 fs-3">
                🚨 I Need Help
            </a>
        </div>

        <div class="col-md-6">
            <a href="voice.php" class="btn btn-primary w-100 p-4 fs-3">
                🎙 Tap and Speak
            </a>
        </div>

        <div class="col-md-6">
            <a href="health.php" class="btn btn-success w-100 p-4 fs-3">
                ♥ My Health
            </a>
        </div>

        <div class="col-md-6">
            <a href="contacts.php" class="btn btn-warning w-100 p-4 fs-3">
                📞 My Contacts
            </a>
        </div>

        <div class="col-md-6">
            <div class="card p-4 h-100 text-center">
                <h2 class="h4">Saved Contacts</h2>
                <p class="display-6 text-primary mb-0"><?php echo $contactCount; ?></p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 h-100 text-center">
                <h2 class="h4">Latest Health Record</h2>

                <?php if ($latestHealth): ?>
                    <p class="fs-3 mb-1">
                        BP: <?php echo htmlspecialchars($latestHealth["blood_pressure"] ?: "Not entered"); ?>
                    </p>

                    <?php if ($latestHealth["blood_sugar"] !== null): ?>
                        <p class="mb-1">
                            Sugar: <?php echo htmlspecialchars($latestHealth["blood_sugar"]); ?> mg/dL
                        </p>
                    <?php endif; ?>

                    <p class="text-secondary mb-0">
                        Recorded: <?php echo htmlspecialchars($latestHealth["recorded_at"]); ?>
                    </p>
                <?php else: ?>
                    <p class="text-secondary mb-0">No health record added yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/theme.js"></script>
</body>
</html>