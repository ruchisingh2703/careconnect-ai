<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["elder_id"]) || $_SESSION["elder_role"] !== "elder") {
    header("Location: login.php");
    exit();
}

$elderId = $_SESSION["elder_id"];
$message = "";
$messageType = "success";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $latitude = $_POST["latitude"] !== "" ? $_POST["latitude"] : null;
    $longitude = $_POST["longitude"] !== "" ? $_POST["longitude"] : null;

    $query = $conn->prepare(
        "INSERT INTO sos_alerts (elder_id, latitude, longitude, status)
         VALUES (?, ?, ?, 'active')"
    );
    $query->bind_param("idd", $elderId, $latitude, $longitude);
    $query->execute();

    $activity = $conn->prepare(
        "INSERT INTO activity_logs (elder_id, activity_type, message)
         VALUES (?, 'SOS', 'Emergency SOS alert sent')"
    );
    $activity->bind_param("i", $elderId);
    $activity->execute();

    $message = "SOS alert sent successfully. Your family dashboard will show this alert.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOS Alert | CareConnect AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm p-4 text-center">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm align-self-start mb-4">
                    ← Back to Dashboard
                </a>

                <h1 class="text-danger">🚨 Emergency SOS</h1>
                <p class="lead">Press the button only if you need help.</p>

                <?php if ($message !== ""): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php else: ?>
                    <form method="POST" id="sosForm">
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">

                        <button type="submit" class="btn btn-danger btn-lg w-100 py-4 fs-3">
                            Send SOS Alert
                        </button>
                    </form>

                    <p id="locationMessage" class="text-secondary small mt-3 mb-0">
                        We will request your location when you send the alert.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById("sosForm")?.addEventListener("submit", function (event) {
    event.preventDefault();

    const form = this;
    const locationMessage = document.getElementById("locationMessage");

    if (!navigator.geolocation) {
        form.submit();
        return;
    }

    locationMessage.textContent = "Getting your location...";

    navigator.geolocation.getCurrentPosition(
        function (position) {
            document.getElementById("latitude").value = position.coords.latitude;
            document.getElementById("longitude").value = position.coords.longitude;
            form.submit();
        },
        function () {
            locationMessage.textContent = "Location was unavailable. Sending SOS alert without location.";
            form.submit();
        }
    );
});
</script>
<script src="../assets/js/theme.js"></script>
</body>
</html>