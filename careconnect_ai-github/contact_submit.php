<?php
require_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$name = trim($_POST["name"]);
$email = trim($_POST["email"]);
$subject = trim($_POST["subject"]);
$message = trim($_POST["message"]);

if ($name === "" || $email === "" || $subject === "" || $message === "") {
    header("Location: index.php?contact=empty#contact");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?contact=invalid_email#contact");
    exit();
}

$query = $conn->prepare(
    "INSERT INTO contact_messages
     (sender_name, sender_email, subject, message)
     VALUES (?, ?, ?, ?)"
);

$query->bind_param("ssss", $name, $email, $subject, $message);

if ($query->execute()) {
    header("Location: index.php?contact=success#contact");
    exit();
}

header("Location: index.php?contact=error#contact");
exit();
?>