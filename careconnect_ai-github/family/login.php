<?php
session_start();
require_once "../config/database.php";

$message = "";

if (isset($_GET["registered"])) {
    $message = "Registration successful. Please log in.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $query = $conn->prepare(
        "SELECT id, full_name, password, role
         FROM users
         WHERE email = ? AND role = 'family'"
    );

    $query->bind_param("s", $email);
    $query->execute();

    $user = $query->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["full_name"];
        $_SESSION["user_role"] = $user["role"];

        header("Location: dashboard.php");
        exit();
    }

    $message = "Invalid email or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Login | CareConnect AI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm p-4">
                <a href="../index.php" class="btn btn-outline-secondary btn-sm mb-3">
                    ← Back to Home
                </a>

                <h1 class="h3 text-center mb-2">Family Login</h1>

                <p class="text-center text-secondary mb-4">
                    Sign in to monitor your linked elder profiles.
                </p>

                <?php if ($message !== ""): ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Login
                    </button>

                    <div class="text-end mt-3">
                        <a href="../forgot_password.php" class="small">
                            Forgot Password?
                        </a>
                    </div>
                </form>

                <p class="text-center mt-3 mb-0">
                    New user?
                    <a href="register.php">Create Family Account</a>
                </p>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/theme.js"></script>
</body>
</html>