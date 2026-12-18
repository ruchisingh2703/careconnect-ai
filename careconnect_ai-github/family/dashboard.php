<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "family") {
    header("Location: login.php");
    exit();
}

$familyId = $_SESSION["user_id"];
$userName = $_SESSION["user_name"];

$countQuery = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM family_links
     WHERE family_user_id = ?"
);
$countQuery->bind_param("i", $familyId);
$countQuery->execute();
$elderCount = $countQuery->get_result()->fetch_assoc()["total"];

$sosQuery = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM sos_alerts s
     INNER JOIN family_links f ON s.elder_id = f.elder_id
     WHERE f.family_user_id = ? AND s.status = 'active'"
);
$sosQuery->bind_param("i", $familyId);
$sosQuery->execute();
$activeSosCount = $sosQuery->get_result()->fetch_assoc()["total"];

$healthCountQuery = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM health_logs h
     INNER JOIN family_links f ON h.elder_id = f.elder_id
     WHERE f.family_user_id = ?"
);
$healthCountQuery->bind_param("i", $familyId);
$healthCountQuery->execute();
$healthCount = $healthCountQuery->get_result()->fetch_assoc()["total"];

$activityCountQuery = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM activity_logs a
     INNER JOIN family_links f ON a.elder_id = f.elder_id
     WHERE f.family_user_id = ?
       AND DATE(a.created_at) = CURDATE()"
);
$activityCountQuery->bind_param("i", $familyId);
$activityCountQuery->execute();
$todayActivityCount = $activityCountQuery->get_result()->fetch_assoc()["total"];

$elderQuery = $conn->prepare(
    "SELECT u.id, u.full_name, u.phone, ep.preferred_language, fl.relationship_name
     FROM family_links fl
     INNER JOIN users u ON fl.elder_id = u.id
     LEFT JOIN elder_profiles ep ON u.id = ep.user_id
     WHERE fl.family_user_id = ?
     ORDER BY u.full_name"
);
$elderQuery->bind_param("i", $familyId);
$elderQuery->execute();
$elders = $elderQuery->get_result();

$healthQuery = $conn->prepare(
    "SELECT u.full_name, h.blood_pressure, h.blood_sugar, h.notes, h.recorded_at
     FROM health_logs h
     INNER JOIN family_links f ON h.elder_id = f.elder_id
     INNER JOIN users u ON h.elder_id = u.id
     WHERE f.family_user_id = ?
     ORDER BY h.recorded_at DESC
     LIMIT 10"
);
$healthQuery->bind_param("i", $familyId);
$healthQuery->execute();
$healthLogs = $healthQuery->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Dashboard | CareConnect AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="../index.php">
            CareConnect AI
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#familyNavbar"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="familyNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="alerts.php" class="nav-link text-danger">SOS Alerts</a>
                </li>
                <li class="nav-item">
                    <a href="activity.php" class="nav-link">Activity</a>
                </li>
                <li class="nav-item">
                    <span class="nav-link">
                        Hello, <?php echo htmlspecialchars($userName); ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="btn btn-outline-danger btn-sm ms-lg-2">
                        Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="mb-1">Family Dashboard</h1>
            <p class="text-secondary mb-0">
                Monitor your linked family members.
            </p>
        </div>

        <a href="add_elder.php" class="btn btn-primary">
            + Add Elder
        </a>
    </div>

    <?php if (isset($_GET["elder_added"])): ?>
        <div class="alert alert-success">
            Elder profile added and linked successfully.
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card p-3 h-100">
                <small class="text-secondary">Linked Elders</small>
                <h2 class="mt-2 mb-0"><?php echo $elderCount; ?></h2>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="alerts.php" class="text-decoration-none">
                <div class="card p-3 h-100 border-danger">
                    <small class="text-secondary">Active SOS Alerts</small>
                    <h2 class="mt-2 mb-0 text-danger"><?php echo $activeSosCount; ?></h2>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card p-3 h-100">
                <small class="text-secondary">Health Records</small>
                <h2 class="mt-2 mb-0 text-success"><?php echo $healthCount; ?></h2>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="activity.php" class="text-decoration-none">
                <div class="card p-3 h-100">
                    <small class="text-secondary">Today's Activity</small>
                    <h2 class="mt-2 mb-0 text-primary"><?php echo $todayActivityCount; ?></h2>
                </div>
            </a>
        </div>
    </div>

    <h2 class="h4 mb-3">Linked Elder Profiles</h2>

    <div class="row g-4 mb-5">
        <?php if ($elders->num_rows === 0): ?>
            <div class="col-12">
                <div class="alert alert-info">
                    No elder profile is linked yet. Click <strong>Add Elder</strong> to create one.
                </div>
            </div>
        <?php endif; ?>

        <?php while ($elder = $elders->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card p-4 h-100">
                    <h3 class="h5">
                        <?php echo htmlspecialchars($elder["full_name"]); ?>
                    </h3>

                    <p class="mb-1">
                        <strong>Relationship:</strong>
                        <?php echo htmlspecialchars($elder["relationship_name"]); ?>
                    </p>

                    <p class="mb-1">
                        <strong>Phone:</strong>
                        <?php echo htmlspecialchars($elder["phone"]); ?>
                    </p>

                    <p class="mb-0">
                        <strong>Language:</strong>
                        <?php echo htmlspecialchars($elder["preferred_language"]); ?>
                    </p>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="card shadow-sm p-4">
        <h2 class="h4 mb-3">Recent Health Records</h2>

        <?php if ($healthLogs->num_rows === 0): ?>
            <p class="text-secondary mb-0">No health records added yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Elder</th>
                            <th>Date</th>
                            <th>Blood Pressure</th>
                            <th>Blood Sugar</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($log = $healthLogs->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($log["full_name"]); ?></td>
                                <td><?php echo htmlspecialchars($log["recorded_at"]); ?></td>
                                <td><?php echo htmlspecialchars($log["blood_pressure"] ?: "-"); ?></td>
                                <td>
                                    <?php
                                    echo $log["blood_sugar"] !== null
                                        ? htmlspecialchars($log["blood_sugar"]) . " mg/dL"
                                        : "-";
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($log["notes"] ?: "-"); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/theme.js"></script>
</body>
</html>