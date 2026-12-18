<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "family") {
    header("Location: login.php");
    exit();
}

$familyId = $_SESSION["user_id"];

$query = $conn->prepare(
    "SELECT u.full_name, a.activity_type, a.message, a.created_at
     FROM activity_logs a
     INNER JOIN family_links f ON a.elder_id = f.elder_id
     INNER JOIN users u ON a.elder_id = u.id
     WHERE f.family_user_id = ?
     ORDER BY a.created_at DESC
     LIMIT 50"
);

$query->bind_param("i", $familyId);
$query->execute();
$activities = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity History | CareConnect AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-light">

<nav class="navbar bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="../index.php">CareConnect AI</a>

        <div>
            <a href="dashboard.php" class="btn btn-outline-primary btn-sm me-2">
                Dashboard
            </a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h1 class="mb-1">Activity History</h1>
    <p class="text-secondary mb-4">
        Recent activity from all linked elder profiles.
    </p>

    <div class="card shadow-sm p-4">
        <?php if ($activities->num_rows === 0): ?>
            <p class="text-secondary mb-0">
                No activity has been recorded yet.
            </p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Elder</th>
                            <th>Activity</th>
                            <th>Details</th>
                            <th>Date and Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($activity = $activities->fetch_assoc()): ?>
                            <?php
                            $badgeClass = "secondary";

                            if ($activity["activity_type"] === "SOS") {
                                $badgeClass = "danger";
                            } elseif ($activity["activity_type"] === "HEALTH_LOG") {
                                $badgeClass = "success";
                            } elseif ($activity["activity_type"] === "VOICE_COMMAND") {
                                $badgeClass = "primary";
                            }
                            ?>

                            <tr>
                                <td><?php echo htmlspecialchars($activity["full_name"]); ?></td>
                                <td>
                                    <span class="badge text-bg-<?php echo $badgeClass; ?>">
                                        <?php echo htmlspecialchars($activity["activity_type"]); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($activity["message"]); ?></td>
                                <td><?php echo htmlspecialchars($activity["created_at"]); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="../assets/js/theme.js"></script>
</body>
</html>