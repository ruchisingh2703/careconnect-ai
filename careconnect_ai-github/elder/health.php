<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["elder_id"]) || $_SESSION["elder_role"] !== "elder") {
    header("Location: login.php");
    exit();
}

$elderId = $_SESSION["elder_id"];
$message = "";
$messageType = "danger";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bloodPressure = trim($_POST["blood_pressure"]);
    $bloodSugar = trim($_POST["blood_sugar"]);
    $notes = trim($_POST["notes"]);
    $source = "elder";

    if ($bloodPressure === "" && $bloodSugar === "") {
        $message = "Please enter blood pressure or blood sugar.";
    } elseif (
        $bloodPressure !== "" &&
        !preg_match("/^[0-9]{2,3}\\/[0-9]{2,3}$/", $bloodPressure)
    ) {
        $message = "Blood pressure must look like 120/80.";
    } elseif ($bloodSugar !== "" && !is_numeric($bloodSugar)) {
        $message = "Blood sugar must be a number.";
    } else {
        $insert = $conn->prepare(
            "INSERT INTO health_logs
             (elder_id, blood_pressure, blood_sugar, notes, source)
             VALUES (?, ?, ?, ?, ?)"
        );

        $insert->bind_param(
            "issss",
            $elderId,
            $bloodPressure,
            $bloodSugar,
            $notes,
            $source
        );

        if ($insert->execute()) {
            $activityMessage = "Health record added";

            $activity = $conn->prepare(
                "INSERT INTO activity_logs (elder_id, activity_type, message)
                 VALUES (?, 'HEALTH_LOG', ?)"
            );
            $activity->bind_param("is", $elderId, $activityMessage);
            $activity->execute();

            $message = "Health record saved successfully.";
            $messageType = "success";
        } else {
            $message = "Unable to save health record.";
        }
    }
}

$historyQuery = $conn->prepare(
    "SELECT blood_pressure, blood_sugar, notes, recorded_at
     FROM health_logs
     WHERE elder_id = ?
     ORDER BY recorded_at DESC
     LIMIT 10"
);
$historyQuery->bind_param("i", $elderId);
$historyQuery->execute();
$healthLogs = $historyQuery->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Health | CareConnect AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm mb-3">
                ← Back to Dashboard
            </a>

            <div class="card shadow-sm p-4">
                <h1 class="h3 mb-4">Add Health Record</h1>

                <?php if ($message !== ""): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Blood pressure</label>
                            <input
                                type="text"
                                name="blood_pressure"
                                class="form-control"
                                placeholder="Example: 120/80"
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Blood sugar (mg/dL)</label>
                            <input
                                type="number"
                                name="blood_sugar"
                                class="form-control"
                                step="0.01"
                                min="0"
                                placeholder="Example: 110"
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea
                            name="notes"
                            class="form-control"
                            rows="3"
                            placeholder="Optional health note"
                        ></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Save Health Record
                    </button>
                </form>
            </div>

            <div class="card shadow-sm p-4 mt-4">
                <h2 class="h4 mb-3">Recent Health Records</h2>

                <?php if ($healthLogs->num_rows === 0): ?>
                    <p class="text-secondary mb-0">No health records yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Blood Pressure</th>
                                    <th>Blood Sugar</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($log = $healthLogs->fetch_assoc()): ?>
                                    <tr>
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
    </div>
</div>
<script src="../assets/js/theme.js"></script>
</body>
</html>