<?php
session_start();
require_once "../config/database.php";

header("Content-Type: application/json");

if (!isset($_SESSION["elder_id"]) || $_SESSION["elder_role"] !== "elder") {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Not logged in"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

$transcript = trim($data["transcript"] ?? "");
$language = trim($data["language"] ?? "en-IN");
$intent = trim($data["intent"] ?? "UNKNOWN");
$elderId = $_SESSION["elder_id"];

if ($transcript === "") {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Voice command is empty"]);
    exit();
}

$query = $conn->prepare(
    "INSERT INTO voice_commands (elder_id, transcript, language_code, intent, result)
     VALUES (?, ?, ?, ?, ?)"
);

$result = "Voice command received";
$query->bind_param("issss", $elderId, $transcript, $language, $intent, $result);
$query->execute();

$activityMessage = "Voice command: " . $transcript;

$activity = $conn->prepare(
    "INSERT INTO activity_logs (elder_id, activity_type, message)
     VALUES (?, 'VOICE_COMMAND', ?)"
);
$activity->bind_param("is", $elderId, $activityMessage);
$activity->execute();

echo json_encode(["success" => true]);
