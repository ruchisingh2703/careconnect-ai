<?php
require_once "config/database.php";

$message = "";
$token = $_GET["token"] ?? $_POST["token"] ?? "";
$validReset = false;
$resetData = null;

if ($token !== "") {
    $tokenHash = hash("sha256", $token);

    $query = $conn->prepare(
        "SELECT id, user_id
         FROM password_resets
         WHERE token_hash = ?
         AND expires_at > NOW()
         LIMIT 1"
    );

    $query->bind_param("s", $tokenHash);
    $query->execute();

    $resetData = $query->get_result()->fetch_assoc();

    if ($resetData) {
        $validReset = true;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $validReset) {
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    if (strlen($password) < 6) {
        $message = "Password must contain at least 6 characters.";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $updateUser = $conn->prepare(
            "UPDATE users SET password = ? WHERE id = ?"
        );

        $updateUser->bind_param(
            "si",
            $hashedPassword,
            $resetData["user_id"]
        );

        if ($updateUser->execute()) {
            $deleteReset = $conn->prepare(
                "DELETE FROM password_resets WHERE id = ?"
            );

            $deleteReset->bind_param("i", $resetData["id"]);
            $deleteReset->execute();

            $message = "Password reset successfully. Please log in.";
            $validReset = false;
        } else {
            $message = "Unable to reset password. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | CareConnect AI</title>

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

                <h1 class="h3 text-center mb-4">Reset Password</h1>

                <?php if ($message !== ""): ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($validReset): ?>
                    <form method="POST">
                        <input
                            type="hidden"
                            name="token"
                            value="<?php echo htmlspecialchars($token); ?>"
                        >

                        <div class="mb-3">
                            <label class="form-label">New Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                minlength="6"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>

                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                minlength="6"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Reset Password
                        </button>
                    </form>
                <?php elseif ($message === ""): ?>
                    <div class="alert alert-danger">
                        This reset link is invalid or expired.
                    </div>

                    <a href="forgot_password.php" class="btn btn-primary w-100">
                        Create New Reset Link
                    </a>
                <?php else: ?>
                    <div class="text-center mt-3">
                        <a href="family/login.php" class="btn btn-primary me-2">
                            Family Login
                        </a>

                        <a href="elder/login.php" class="btn btn-outline-primary">
                            Elder Login
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>