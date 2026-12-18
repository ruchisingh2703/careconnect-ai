<?php
session_start();

if (!isset($_SESSION["elder_id"]) || $_SESSION["elder_role"] !== "elder") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voice Commands | CareConnect AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm mb-3">
                ← Back to Dashboard
            </a>

            <div class="card shadow-sm p-4 text-center">
                <h1 class="h3">🎙 Voice Commands</h1>
                <p class="text-secondary">
                    Select a language, tap the microphone, then speak.
                </p>

                <div class="mb-4 text-start">
                    <label for="language" class="form-label">Voice language</label>
                    <select id="language" class="form-select">
                        <option value="en-IN">English</option>
                        <option value="hi-IN">Hindi / हिन्दी</option>
                    </select>
                </div>

                <button id="listenButton" class="btn btn-primary btn-lg w-100 py-4">
                    🎙 Tap and Speak
                </button>

                <div id="statusBox" class="alert alert-info mt-4">
                    Ready to listen.
                </div>

                <div class="text-start mt-4">
                    <h2 class="h5">Try saying:</h2>
                    <ul class="mb-0">
                        <li>“I need help” / “मुझे मदद चाहिए”</li>
                        <li>“What time is it?” / “समय क्या है?”</li>
                        <li>“Open my health” / “मेरा स्वास्थ्य खोलो”</li>
                        <li>“Open my contacts” / “मेरे संपर्क खोलो”</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

const listenButton = document.getElementById("listenButton");
const languageSelect = document.getElementById("language");
const statusBox = document.getElementById("statusBox");

function speak(text, language) {
    if (!("speechSynthesis" in window)) {
        return;
    }

    window.speechSynthesis.cancel();

    const speech = new SpeechSynthesisUtterance(text);
    speech.lang = language;
    window.speechSynthesis.speak(speech);
}

function saveVoiceCommand(transcript, language, intent) {
    fetch("log_voice.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            transcript: transcript,
            language: language,
            intent: intent
        })
    });
}

function handleCommand(transcript, language) {
    const command = transcript.toLowerCase();
    let intent = "UNKNOWN";

    const isHelp =
        command.includes("help") ||
        command.includes("emergency") ||
        command.includes("मदद") ||
        command.includes("सहायता");

    const isTime =
        command.includes("time") ||
        command.includes("समय");

    const isHealth =
        command.includes("health") ||
        command.includes("blood pressure") ||
        command.includes("स्वास्थ्य") ||
        command.includes("हेल्थ");

    const isContacts =
        command.includes("contact") ||
        command.includes("call") ||
        command.includes("संपर्क") ||
        command.includes("कॉल");

    if (isHelp) {
        intent = "SOS";
        statusBox.className = "alert alert-danger mt-4";
        statusBox.textContent = "Emergency command recognized. Opening SOS page...";
        speak(language === "hi-IN" ? "आपातकालीन सहायता पृष्ठ खोल रहा हूँ" : "Opening emergency help page", language);
        saveVoiceCommand(transcript, language, intent);

        setTimeout(() => {
            window.location.href = "sos.php";
        }, 1500);

        return;
    }

    if (isTime) {
        intent = "TIME";
        const now = new Date();
        const currentTime = now.toLocaleTimeString(
            language === "hi-IN" ? "hi-IN" : "en-IN",
            { hour: "numeric", minute: "2-digit" }
        );

        statusBox.className = "alert alert-success mt-4";
        statusBox.textContent = "The time is " + currentTime;
        speak(
            language === "hi-IN"
                ? "अभी समय है " + currentTime
                : "The time is " + currentTime,
            language
        );
    } else if (isHealth) {
        intent = "HEALTH";
        statusBox.className = "alert alert-success mt-4";
        statusBox.textContent = "Opening your health page...";
        speak(language === "hi-IN" ? "आपका स्वास्थ्य पृष्ठ खोल रहा हूँ" : "Opening your health page", language);

        saveVoiceCommand(transcript, language, intent);

        setTimeout(() => {
            window.location.href = "health.php";
        }, 1500);

        return;
    } else if (isContacts) {
        intent = "CONTACTS";
        statusBox.className = "alert alert-success mt-4";
        statusBox.textContent = "Opening your contacts...";
        speak(language === "hi-IN" ? "आपके संपर्क खोल रहा हूँ" : "Opening your contacts", language);

        saveVoiceCommand(transcript, language, intent);

        setTimeout(() => {
            window.location.href = "contacts.php";
        }, 1500);

        return;
    } else {
        statusBox.className = "alert alert-warning mt-4";
        statusBox.textContent = "Command heard, but not recognized yet.";
        speak(
            language === "hi-IN"
                ? "माफ़ कीजिए, मैं इस आदेश को नहीं समझ पाया"
                : "Sorry, I did not understand that command",
            language
        );
    }

    saveVoiceCommand(transcript, language, intent);
}

if (!SpeechRecognition) {
    listenButton.disabled = true;
    statusBox.className = "alert alert-warning mt-4";
    statusBox.textContent = "Voice recognition is not supported in this browser. Please use Chrome or Edge.";
} else {
    const recognition = new SpeechRecognition();

    recognition.interimResults = false;
    recognition.continuous = false;

    listenButton.addEventListener("click", function () {
        recognition.lang = languageSelect.value;
        statusBox.className = "alert alert-info mt-4";
        statusBox.textContent = "Listening...";
        listenButton.disabled = true;
        recognition.start();
    });

    recognition.onresult = function (event) {
        const transcript = event.results[0][0].transcript;
        const language = languageSelect.value;

        statusBox.className = "alert alert-info mt-4";
        statusBox.textContent = "You said: " + transcript;

        handleCommand(transcript, language);
    };

    recognition.onerror = function () {
        statusBox.className = "alert alert-danger mt-4";
        statusBox.textContent = "We could not hear you. Allow microphone access and try again.";
    };

    recognition.onend = function () {
        listenButton.disabled = false;
    };
}
</script>
<script src="../assets/js/theme.js"></script>
</body>
</html>