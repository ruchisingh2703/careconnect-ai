<?php
session_start();
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];
    $language = $_POST["preferred_language"];
    $address = trim($_POST["address"]);

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Phone number must contain exactly 10 digits.";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $message = "This email is already registered.";
        } else {
            try {
                $conn->begin_transaction();

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $role = "elder";

                $userQuery = $conn->prepare(
                    "INSERT INTO users (full_name, email, password, role, phone)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $userQuery->bind_param(
                    "sssss",
                    $fullName,
                    $email,
                    $hashedPassword,
                    $role,
                    $phone
                );
                $userQuery->execute();

                $elderId = $conn->insert_id;

                $profileQuery = $conn->prepare(
                    "INSERT INTO elder_profiles (user_id, preferred_language, address)
                     VALUES (?, ?, ?)"
                );
                $profileQuery->bind_param("iss", $elderId, $language, $address);
                $profileQuery->execute();

                $conn->commit();

                header("Location: login.php?registered=1");
                exit();
            } catch (Throwable $error) {
                $conn->rollback();
                $message = "Unable to create your account. Please try again.";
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
    <title>Elder Registration | CareConnect AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm p-4">
                <a href="../index.php" class="btn btn-outline-secondary btn-sm mb-3">
                    ← Back to Home
                </a>

                <h1 class="h3 text-center mb-2">Create Elder Account</h1>
                <p class="text-center text-secondary mb-4">
                    Create your CareConnect AI account.
                </p>

                <?php if ($message !== ""): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone number</label>
                            <input
                                type="tel"
                                name="phone"
                                class="form-control"
                                inputmode="numeric"
                                pattern="[0-9]{10}"
                                minlength="10"
                                maxlength="10"
                                title="Enter exactly 10 digits."
                                required
                            >
                            <small class="text-secondary">Enter exactly 10 digits.</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                minlength="6"
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm password</label>
                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                minlength="6"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preferred language</label>
                        <select name="preferred_language" class="form-select" required>
                            <option value="English">English</option>
                            <option value="Hindi">Hindi / हिन्दी</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea
                            name="address"
                            class="form-control"
                            rows="3"
                            placeholder="Optional"
                        ></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Create Elder Account
                    </button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/theme.js"></script>
</body>
</html>