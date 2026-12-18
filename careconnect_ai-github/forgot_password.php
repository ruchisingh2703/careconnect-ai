<?php
require_once "config/database.php";

$message = "";
$resetLink = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        $userQuery = $conn->prepare(
            "SELECT id, full_name FROM users WHERE email = ?"
        );
        $userQuery->bind_param("s", $email);
        $userQuery->execute();

        $user = $userQuery->get_result()->fetch_assoc();

        if (!$user) {
            $message = "No account was found with this email address.";
        } else {
            $conn->query(
                "DELETE FROM password_resets
                 WHERE user_id = " . (int)$user["id"]
            );

            $token = bin2hex(random_bytes(32));
            $tokenHash = hash("sha256", $token);
            $expiresAt = date("Y-m-d H:i:s", strtotime("+1 hour"));

            $insert = $conn->prepare(
                "INSERT INTO password_resets (user_id, token_hash, expires_at)
                 VALUES (?, ?, ?)"
            );

            $insert->bind_param(
                "iss",
                $user["id"],
                $tokenHash,
                $expiresAt
            );

            if ($insert->execute()) {
                $resetLink = "http://localhost/careconnect_ai/reset_password.php?token=" . $token;

                $message = "A password reset link has been created.";
            } else {
                $message = "Unable to create reset link. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | CareConnect AI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card p-4 shadow-sm">
                <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">
                    ← Back to Home
                </a>

                <h1 class="h3 text-center mb-2">Forgot Password?</h1>

                <p class="text-center text-secondary mb-4">
                    Enter your registered email address to reset your password.
                </p>

                <?php if ($message !== ""): ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($resetLink !== ""): ?>
                    <div class="alert alert-success">
                        <strong>Local XAMPP testing link:</strong><br><br>

                        <a href="<?php echo htmlspecialchars($resetLink); ?>">
                            Reset My Password
                        </a>

                        <p class="small mt-3 mb-0">
                            This link expires in one hour. In a deployed project,
                            this link should be sent by email.
                        </p>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Registered Email Address</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Create Reset Link
                    </button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Remember your password?
                    <a href="family/login.php">Family Login</a>
                    |
                    <a href="elder/login.php">Elder Login</a>
                </p>
            </div>
        </div>
    </div>
</div>

</body>
</html>