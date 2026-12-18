<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "family") {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $language = $_POST["preferred_language"];
    $address = trim($_POST["address"]);
    $relationship = trim($_POST["relationship"]);
    $familyId = $_SESSION["user_id"];

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Phone number must contain exactly 10 digits.";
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

                $linkQuery = $conn->prepare(
                    "INSERT INTO family_links (elder_id, family_user_id, relationship_name)
                     VALUES (?, ?, ?)"
                );
                $linkQuery->bind_param("iis", $elderId, $familyId, $relationship);
                $linkQuery->execute();

                $conn->commit();

                header("Location: dashboard.php?elder_added=1");
                exit();
            } catch (Throwable $error) {
                $conn->rollback();
                $message = "Unable to add elder profile. Please try again.";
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
    <title>Add Elder | CareConnect AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm p-4">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm mb-3">
                    ← Back to Dashboard
                </a>

                <h1 class="h3 mb-4">Add Elder Profile</h1>

                <?php if ($message !== ""): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Elder's full name</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Relationship</label>
                            <input type="text" name="relationship" class="form-control"
                                   placeholder="Example: Mother" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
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

                    <div class="mb-3">
                        <label class="form-label">Temporary password for elder login</label>
                        <input type="password" name="password" class="form-control" minlength="6" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preferred language</label>
                        <select name="preferred_language" class="form-select" required>
                            <option value="English">English</option>
                            <option value="Hindi">Hindi</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Add and Link Elder
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/theme.js"></script>
</body>
</html>