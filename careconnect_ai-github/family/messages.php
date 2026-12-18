<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "family") {
    header("Location: login.php");
    exit();
}

$conn->query("UPDATE contact_messages SET status = 'read' WHERE status = 'new'");

$messages = $conn->query(
    "SELECT id, sender_name, sender_email, subject, message, status, created_at
     FROM contact_messages
     ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages | CareConnect AI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-light">

<nav class="navbar bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="../index.php">
            CareConnect AI
        </a>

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
    <div class="mb-4">
        <h1 class="fw-bold">Contact Messages</h1>
        <p class="text-secondary mb-0">
            Messages submitted from the public Contact Us form.
        </p>
    </div>

    <div class="card p-4">
        <?php if ($messages->num_rows === 0): ?>
            <p class="text-secondary mb-0">No messages received yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($item = $messages->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item["sender_name"]); ?></td>
                                <td><?php echo htmlspecialchars($item["sender_email"]); ?></td>
                                <td><?php echo htmlspecialchars($item["subject"]); ?></td>
                                <td><?php echo htmlspecialchars($item["message"]); ?></td>
                                <td><?php echo htmlspecialchars($item["created_at"]); ?></td>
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