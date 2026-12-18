<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "family") {
    header("Location: login.php");
    exit();
}

$familyId = $_SESSION["user_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $alertId = (int) $_POST["alert_id"];
    $newStatus = $_POST["status"];

    if (!in_array($newStatus, ["acknowledged", "resolved"])) {
        $message = "Invalid alert action.";
    } else {
        $update = $conn->prepare(
            "UPDATE sos_alerts s
             INNER JOIN family_links f ON s.elder_id = f.elder_id
             SET s.status = ?
             WHERE s.id = ? AND f.family_user_id = ?"
        );

        $update->bind_param("sii", $newStatus, $alertId, $familyId);
        $update->execute();

        if ($update->affected_rows > 0) {
            $message = "SOS alert updated successfully.";
        } else {
            $message = "Unable to update this SOS alert.";
        }
    }
}

$alertsQuery = $conn->prepare(
    "SELECT s.id, s.latitude, s.longitude, s.status, s.triggered_at, u.full_name
     FROM sos_alerts s
     INNER JOIN family_links f ON s.elder_id = f.elder_id
     INNER JOIN users u ON s.elder_id = u.id
     WHERE f.family_user_id = ?
     ORDER BY
        CASE s.status
            WHEN 'active' THEN 1
            WHEN 'acknowledged' THEN 2
            ELSE 3
        END,
        s.triggered_at DESC"
);

$alertsQuery->bind_param("i", $familyId);
$alertsQuery->execute();
$alerts = $alertsQuery->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOS Alerts | CareConnect AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-light">

<nav class="navbar bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="../index.php">CareConnect AI</a>
        <div>
            <a href="dashboard.php" class="btn btn-outline-primary btn-sm me-2">Dashboard</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h1 class="mb-1">SOS Alerts</h1>
    <p class="text-secondary mb-4">Emergency alerts from your linked elders.</p>

    <?php if ($message !== ""): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if ($alerts->num_rows === 0): ?>
        <div class="alert alert-success">No SOS alerts have been sent.</div>
    <?php endif; ?>

    <div class="row g-4">
        <?php while ($alert = $alerts->fetch_assoc()): ?>
            <?php
            $badgeClass = "secondary";

            if ($alert["status"] === "active") {
                $badgeClass = "danger";
            } elseif ($alert["status"] === "acknowledged") {
                $badgeClass = "warning";
            } elseif ($alert["status"] === "resolved") {
                $badgeClass = "success";
            }
            ?>

            <div class="col-md-6">
                <div class="card shadow-sm p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="h5 mb-1">
                                🚨 <?php echo htmlspecialchars($alert["full_name"]); ?>
                            </h2>
                            <small class="text-secondary">
                                <?php echo htmlspecialchars($alert["triggered_at"]); ?>
                            </small>
                        </div>

                        <span class="badge text-bg-<?php echo $badgeClass; ?>">
                            <?php echo ucfirst(htmlspecialchars($alert["status"])); ?>
                        </span>
                    </div>

                    <?php if ($alert["latitude"] !== null && $alert["longitude"] !== null): ?>
                        <p>
                            <strong>Location:</strong><br>
                            <a
                                href="https://www.google.com/maps?q=<?php echo $alert["latitude"]; ?>,<?php echo $alert["longitude"]; ?>"
                                target="_blank"
                            >
                                View on Google Maps
                            </a>
                        </p>
                    <?php else: ?>
                        <p class="text-secondary">Location was not available.</p>
                    <?php endif; ?>

                    <?php if ($alert["status"] === "active"): ?>
                        <form method="POST" class="mt-auto">
                            <input type="hidden" name="alert_id" value="<?php echo $alert["id"]; ?>">
                            <input type="hidden" name="status" value="acknowledged">

                            <button type="submit" class="btn btn-warning w-100">
                                Acknowledge Alert
                            </button>
                        </form>
                    <?php elseif ($alert["status"] === "acknowledged"): ?>
                        <form method="POST" class="mt-auto">
                            <input type="hidden" name="alert_id" value="<?php echo $alert["id"]; ?>">
                            <input type="hidden" name="status" value="resolved">

                            <button type="submit" class="btn btn-success w-100">
                                Mark as Resolved
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<script src="../assets/js/theme.js"></script>
</body>
</html>