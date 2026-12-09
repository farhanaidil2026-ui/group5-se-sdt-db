
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Record Parent Voice | AESS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f3ef;
            color: #383838;
        }

        .page {
            max-width: 1050px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #888;
            font-size: 14px;
        }

        .main-layout {
            display: grid;
            grid-template-columns: 0.85fr 1.2fr;
            gap: 25px;
        }

        .card {
            background: #fff;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.04);
        }

        .card h2 {
            font-size: 18px;
            margin-top: 0;
            margin-bottom: 22px;
        }

        /* Voice type selection */

        .voice-option {
            display: block;
            width: 100%;
            padding: 16px;
            margin-bottom: 15px;
            background: white;
            border: 1px solid #e5e1dd;
            border-radius: 12px;
            color: #555;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .voice-option:hover,
        .voice-option.active {
            border-color: #df8293;
            background: #fff0f3;
            color: #c95f77;
        }

        /* Recorder */

        .recorder {
            text-align: center;
        }

        .mic-button {
            width: 135px;
            height: 135px;
            margin: 20px auto;
            border: 10px solid #f8d7df;
            border-radius: 50%;
            background: #fff0f3;
            color: #dc8195;
            font-size: 48px;
            cursor: pointer;
            box-shadow: 0 0 0 8px #fce9ed;
            transition: 0.2s;
        }

        .mic-button.recording {
            animation: pulse 1.2s infinite;
            background: #f9d2dc;
        }

        @keyframes pulse {
            50% {
                box-shadow: 0 0 0 17px #fce9ed;
            }
        }

        .timer {
            font-size: 19px;
            font-weight: bold;
            margin: 15px 0 25px;
            color: #d8758c;
        }

        .controls {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            cursor: pointer;
            font-weight: bold;
        }

        .start-btn {
            background: #e47f93;
            color: white;
        }

        .stop-btn {
            background: #f2e6e8;
            color: #a66b79;
        }

        .save-btn {
            width: 100%;
            margin-top: 30px;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: #dedede;
            color: #777;
            font-weight: bold;
            cursor: not-allowed;
        }

        .save-btn.ready {
            background: #e47f93;
            color: white;
            cursor: pointer;
        }

        .status {
            margin-top: 18px;
            font-size: 13px;
            color: #888;
        }

        audio {
            width: 100%;
            margin-top: 20px;
        }

        /* Saved recordings */

        .saved-section {
            margin-top: 30px;
        }

        .recording-item {
            padding: 18px;
            border: 1px solid #eee;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .recording-item strong {
            display: block;
            margin-bottom: 8px;
        }

        .recording-item small {
            color: #999;
        }

        .recording-item audio {
            display: block;
        }

        /* Success popup */

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.35);
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 10;
        }

        .modal-content {
            background: white;
            width: 320px;
            padding: 35px 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .modal-content h2 {
            font-size: 19px;
            color: #555;
            line-height: 1.6;
        }

        .modal-content button {
            margin-top: 15px;
            background: #e47f93;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 12px 25px;
            cursor: pointer;
        }

        /* Mobile */

        @media (max-width: 700px) {
            .page {
                margin: 15px auto;
                padding: 15px;
            }

            .main-layout {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="header">
        <h1>Record Parent Voice</h1>
        <p>Record and save your voice for your child's communication support.</p>
    </div>

    <div class="main-layout">

        <!-- LEFT: VOICE TYPE -->

        <section class="card">

            <h2>Parent Voice Chosen</h2>

            <button type="button"
                    class="voice-option active"
                    data-type="Non-verbal">
                Non-verbal
            </button>

            <button type="button"
                    class="voice-option"
                    data-type="Single Word">
                Single Word
            </button>

            <button type="button"
                    class="voice-option"
                    data-type="Short Phrases">
                Short Phrases
            </button>

        </section>

        <!-- RIGHT: RECORDER -->

        <section class="card recorder">

            <h2>Recording Parent Voice</h2>

            <button type="button"
                    class="mic-button"
                    id="micButton"
                    aria-label="Microphone">
                <span id="micIcon">🎙</span>
            </button>

            <div class="timer" id="timer">
                00:00
            </div>

            <div class="controls">

                <button type="button"
                        class="btn start-btn"
                        id="startButton">
                    ● Start Recording
                </button>

                <button type="button"
                        class="btn stop-btn"
                        id="stopButton"
                        disabled>
                    ■ Stop Recording
                </button>

            </div>

            <div class="status" id="status">
                Select a voice type and start recording.
            </div>

            <audio id="previewAudio" controls hidden></audio>

            <button type="button"
                    class="save-btn"
                    id="saveButton"
                    disabled>
                ▣ SAVE
            </button>

        </section>

    </div>

    <!-- PREVIOUS RECORDINGS -->

    <section class="card saved-section">

        <h2>Saved Parent Voices</h2>

        @forelse ($recordings as $record)

            <div class="recording-item">

                <strong>{{ $record->voice_type }}</strong>

                <small>{{ $record->created_at }}</small>

                <audio controls preload="none">
                    <source src="{{ asset($record->file_path) }}">
                    Your browser does not support audio playback.
                </audio>

            </div>

        @empty

            <p class="status">No recordings saved yet.</p>

        @endforelse

    </section>

    <p style="margin-top:25px;">
        <a href="{{ route('parent.dashboard') }}" style="color:#777;">
            ← Back to Parent Dashboard
        </a>
    </p>

</div>

<!-- SUCCESS POPUP -->

<div class="modal" id="successModal">

    <div class="modal-content">

        <h2>
            ✓<br>
            VOICE HAS<br>
            BEEN SAVED
        </h2>

        <button type="button" onclick="closeSuccessModal()">
            Done
        </button>

    </div>

</div>

<script>

// ==========================================
// 1. RECORDING VARIABLES
// ==========================================

let mediaRecorder = null;
let audioChunks = [];
let audioBlob = null;
let audioUrl = null;
let selectedVoiceType = "Non-verbal";

let seconds = 0;
let timerInterval = null;


// ==========================================
// 2. ELEMENTS
// ==========================================

const micButton = document.getElementById("micButton");
const startButton = document.getElementById("startButton");
const stopButton = document.getElementById("stopButton");
const saveButton = document.getElementById("saveButton");

const timerDisplay = document.getElementById("timer");
const statusDisplay = document.getElementById("status");

const previewAudio = document.getElementById("previewAudio");
const successModal = document.getElementById("successModal");


// ==========================================
// 3. SELECT VOICE TYPE
// ==========================================

document.querySelectorAll(".voice-option").forEach(button => {

    button.addEventListener("click", function() {

        if (mediaRecorder && mediaRecorder.state === "recording") {
            alert("Please stop recording before changing voice type.");
            return;
        }

        document.querySelectorAll(".voice-option").forEach(item => {
            item.classList.remove("active");
        });

        this.classList.add("active");

        selectedVoiceType = this.dataset.type;

        statusDisplay.textContent =
            "Selected: " + selectedVoiceType;

    });

});


// ==========================================
// 4. START RECORDING
// ==========================================

startButton.addEventListener("click", async function() {

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        alert("Your browser does not support microphone recording.");
        return;
    }

    try {

        const stream = await navigator.mediaDevices.getUserMedia({
            audio: true
        });

        let mimeType = "";

        if (MediaRecorder.isTypeSupported("audio/webm;codecs=opus")) {
            mimeType = "audio/webm;codecs=opus";
        } else if (MediaRecorder.isTypeSupported("audio/mp4")) {
            mimeType = "audio/mp4";
        } else if (MediaRecorder.isTypeSupported("audio/ogg")) {
            mimeType = "audio/ogg";
        }

        mediaRecorder = mimeType
            ? new MediaRecorder(stream, { mimeType })
            : new MediaRecorder(stream);

        audioChunks = [];
        audioBlob = null;

        mediaRecorder.ondataavailable = function(event) {

            if (event.data.size > 0) {
                audioChunks.push(event.data);
            }

        };

        mediaRecorder.onstop = function() {

            const actualType = mediaRecorder.mimeType || "audio/webm";

            audioBlob = new Blob(audioChunks, {
                type: actualType
            });

            if (audioUrl) {
                URL.revokeObjectURL(audioUrl);
            }

            audioUrl = URL.createObjectURL(audioBlob);

            previewAudio.src = audioUrl;
            previewAudio.hidden = false;

            saveButton.disabled = false;
            saveButton.classList.add("ready");

            statusDisplay.textContent =
                "Recording completed. You can preview before saving.";

            stream.getTracks().forEach(track => track.stop());

        };

        mediaRecorder.start();

        seconds = 0;

        timerDisplay.textContent = "00:00";

        timerInterval = setInterval(function() {

            seconds++;

            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;

            timerDisplay.textContent =
                String(minutes).padStart(2, "0") + ":" +
                String(remainingSeconds).padStart(2, "0");

        }, 1000);

        micButton.classList.add("recording");

        startButton.disabled = true;
        stopButton.disabled = false;
        saveButton.disabled = true;

        previewAudio.hidden = true;

        statusDisplay.textContent = "Recording in progress...";

    } catch (error) {

        alert("Unable to access microphone. Please allow microphone permission.");

        console.error(error);

    }

});


// ==========================================
// 5. STOP RECORDING
// ==========================================

stopButton.addEventListener("click", function() {

    if (mediaRecorder && mediaRecorder.state === "recording") {

        mediaRecorder.stop();

        clearInterval(timerInterval);

        micButton.classList.remove("recording");

        startButton.disabled = false;
        stopButton.disabled = true;

    }

});


// ==========================================
// 6. SAVE RECORDING TO LARAVEL
// ==========================================

saveButton.addEventListener("click", async function() {

    if (!audioBlob) {
        alert("Please record your voice first.");
        return;
    }

    saveButton.disabled = true;
    saveButton.textContent = "SAVING...";

    const formData = new FormData();

    const extension = audioBlob.type.includes("mp4")
        ? "mp4"
        : audioBlob.type.includes("ogg")
            ? "ogg"
            : audioBlob.type.includes("mpeg")
                ? "mp3"
                : audioBlob.type.includes("wav")
                    ? "wav"
                    : "webm";

    formData.append(
        "audio",
        audioBlob,
        "parent-voice." + extension
    );

    formData.append("voice_type", selectedVoiceType);

    try {

        const response = await fetch(
            "{{ route('parent.record-voice.upload') }}",
            {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                    "Accept": "application/json"
                },
                body: formData
            }
        );

        const result = await response.json();

        if (result.success) {

            successModal.style.display = "flex";

        } else {

            alert(result.message || "Unable to save recording.");

            saveButton.disabled = false;
            saveButton.textContent = "▣ SAVE";

        }

    } catch (error) {

        alert("Unable to save recording. Please try again.");

        console.error(error);

        saveButton.disabled = false;
        saveButton.textContent = "▣ SAVE";

    }

});


// ==========================================
// 7. SUCCESS POPUP
// ==========================================

function closeSuccessModal() {

    successModal.style.display = "none";

    window.location.reload();

}

</script>

</body>
</html>
