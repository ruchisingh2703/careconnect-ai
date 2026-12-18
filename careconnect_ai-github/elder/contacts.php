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
    $contactName = trim($_POST["contact_name"]);
    $phone = trim($_POST["phone"]);
    $relationship = trim($_POST["relationship"]);
    $isSosContact = isset($_POST["is_sos_contact"]) ? 1 : 0;

    if ($contactName === "" || $relationship === "") {
        $message = "Please enter the contact name and relationship.";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Phone number must contain exactly 10 digits.";
    } else {
        $insert = $conn->prepare(
            "INSERT INTO emergency_contacts
             (elder_id, contact_name, phone, relationship_name, is_sos_contact)
             VALUES (?, ?, ?, ?, ?)"
        );

        $insert->bind_param(
            "isssi",
            $elderId,
            $contactName,
            $phone,
            $relationship,
            $isSosContact
        );

        if ($insert->execute()) {
            $message = "Contact added successfully.";
            $messageType = "success";
        } else {
            $message = "Unable to add contact.";
        }
    }
}

$contactQuery = $conn->prepare(
    "SELECT id, contact_name, phone, relationship_name, is_sos_contact
     FROM emergency_contacts
     WHERE elder_id = ?
     ORDER BY contact_name"
);
$contactQuery->bind_param("i", $elderId);
$contactQuery->execute();
$contacts = $contactQuery->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Contacts | CareConnect AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm mb-3">
                ← Back to Dashboard
            </a>

            <div class="card shadow-sm p-4 mb-4">
                <h1 class="h3 mb-4">Add Contact</h1>

                <?php if ($message !== ""): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact name</label>
                            <input type="text" name="contact_name" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Relationship</label>
                            <input
                                type="text"
                                name="relationship"
                                class="form-control"
                                placeholder="Example: Son"
                                required
                            >
                        </div>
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

                    <div class="form-check mb-3">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_sos_contact"
                            id="isSosContact"
                            checked
                        >
                        <label class="form-check-label" for="isSosContact">
                            Use this contact for SOS alerts
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Save Contact
                    </button>
                </form>
            </div>

            <div class="card shadow-sm p-4">
                <h2 class="h4 mb-3">My Saved Contacts</h2>

                <?php if ($contacts->num_rows === 0): ?>
                    <p class="text-secondary mb-0">No contacts saved yet.</p>
                <?php else: ?>
                    <div class="row g-3">
                        <?php while ($contact = $contacts->fetch_assoc()): ?>
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h3 class="h5 mb-1">
                                        <?php echo htmlspecialchars($contact["contact_name"]); ?>
                                    </h3>

                                    <p class="mb-1">
                                        <?php echo htmlspecialchars($contact["relationship_name"]); ?>
                                    </p>

                                    <p class="text-secondary mb-3">
                                        <?php echo htmlspecialchars($contact["phone"]); ?>
                                    </p>

                                    <?php if ($contact["is_sos_contact"]): ?>
                                        <span class="badge text-bg-danger mb-3">SOS Contact</span>
                                    <?php endif; ?>

                                    <a
                                        href="tel:<?php echo htmlspecialchars($contact["phone"]); ?>"
                                        class="btn btn-success w-100"
                                    >
                                        📞 Call
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/theme.js"></script>
</body>
</html>