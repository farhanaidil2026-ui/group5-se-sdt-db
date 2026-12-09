<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $category }} - AAC Sub-Menu</title>
    <link rel="stylesheet" href="{{ asset('assets/communication.css') }}">
</head>
<body class="aac-body">
    <div class="aac-container">
        <div class="aac-topbar">
            <button type="button" id="btnSubmenuBack" class="btn-back">
                ← Back
            </button>
        </div>

        <h1 class="submenu-title">{{ strtoupper($category) }}...</h1>
        <p class="submenu-subtitle">
            {{ $category === 'I feel' ? 'Choose an emotion' : 'Choose an activity' }}
        </p>

        <div class="cards-grid">
            @foreach($items as $item)
                <button
                    type="button"
                    class="aac-card {{ $category === 'I feel' ? 'feel-card' : 'want-card' }}"
                    data-item-id="{{ $item['itemID'] }}"
                    data-speech="{{ $item['speechText'] }}"
                    data-negative="{{ $item['isNegative'] ? '1' : '0' }}"
                >
                    <span class="card-icon">{{ $item['iconName'] }}</span>
                    @if(!empty($item['displayLabel']))
                        <span class="card-label">{{ $item['displayLabel'] }}</span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>

    <div id="feedbackOverlay" class="feedback-overlay" role="dialog" aria-live="polite">
        <div style="width:100%; max-width:600px; display:flex; justify-content:flex-start;">
            <button type="button" id="btnOverlayBack" class="btn-back">
                ← Back
            </button>
        </div>

        <div id="standardFeedback">
            <div class="feedback-heading">GET READY...</div>
            <div class="feedback-subtext" id="spokenPhraseText">Listen and speak</div>
            <div class="countdown-circle" id="countdownDisplay">03</div>
        </div>

        <div id="breathingFeedback" style="display:none; text-align:center;">
            <div class="breathing-circle" aria-hidden="true">🌬️</div>
            <div class="feedback-heading" id="breathingTitle">CALM DOWN</div>
            <div class="feedback-subtext" id="breathingPrompt">BREATHE IN... BREATHE OUT...</div>
            <div style="font-size:2rem; font-weight:800; margin-top:10px;" id="breathingCountdown">03</div>
        </div>
    </div>

    <audio id="parentAudioPlayer" preload="none"></audio>

    <script>
        const childID = {{ (int) $childID }};
        const hubUrl = "{{ route('aac.hub', ['childID' => $childID]) }}";
        const requestAudioUrl = "{{ route('aac.requestAudio') }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const overlay = document.getElementById('feedbackOverlay');
        const standardFeedback = document.getElementById('standardFeedback');
        const breathingFeedback = document.getElementById('breathingFeedback');
        const countdownDisplay = document.getElementById('countdownDisplay');
        const breathingCountdown = document.getElementById('breathingCountdown');
        const spokenPhraseText = document.getElementById('spokenPhraseText');
        const breathingTitle = document.getElementById('breathingTitle');
        const audioPlayer = document.getElementById('parentAudioPlayer');

        let countdownTimer = null;

        function tapBack() {
            if (countdownTimer) {
                clearInterval(countdownTimer);
                countdownTimer = null;
            }
            audioPlayer.pause();
            audioPlayer.currentTime = 0;
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
            }
            window.location.href = hubUrl;
        }

        document.getElementById('btnSubmenuBack').addEventListener('click', tapBack);
        document.getElementById('btnOverlayBack').addEventListener('click', tapBack);

        function startCountdown(isBreathing) {
            let seconds = 3;
            const targetEl = isBreathing ? breathingCountdown : countdownDisplay;
            targetEl.textContent = '03';

            if (countdownTimer) clearInterval(countdownTimer);

            countdownTimer = setInterval(() => {
                seconds--;
                if (seconds > 0) {
                    targetEl.textContent = '0' + seconds;
                } else {
                    clearInterval(countdownTimer);
                    countdownTimer = null;
                    overlay.classList.remove('active', 'breathing-mode');
                }
            }, 1000);
        }

        function playAudio(audioSource, playbackMode, isBreathing) {
            if (playbackMode === 'Recorded') {
                audioPlayer.src = audioSource;
                audioPlayer.onended = () => startCountdown(isBreathing);
                audioPlayer.onerror = () => speakTTS(spokenPhraseText.textContent, isBreathing);
                audioPlayer.play().catch(() => speakTTS(spokenPhraseText.textContent, isBreathing));
            } else {
                speakTTS(audioSource, isBreathing);
            }
        }

        function speakTTS(text, isBreathing) {
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.rate = 0.9;
                utterance.onend = () => startCountdown(isBreathing);
                utterance.onerror = () => startCountdown(isBreathing);
                window.speechSynthesis.speak(utterance);
            } else {
                startCountdown(isBreathing);
            }
        }

        document.querySelectorAll('.aac-card').forEach(card => {
            card.addEventListener('click', async () => {
                const itemID = card.getAttribute('data-item-id');
                const fallbackSpeech = card.getAttribute('data-speech');
                const localNegative = card.getAttribute('data-negative') === '1';

                try {
                    const response = await fetch(requestAudioUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ childID: childID, itemID: itemID })
                    });

                    const data = await response.json();
                    const isBreathing = Boolean(data.breathingFlag);
                    const labelText = data.labelText || fallbackSpeech;

                    spokenPhraseText.textContent = labelText;
                    overlay.classList.add('active');

                    if (isBreathing) {
                        overlay.classList.add('breathing-mode');
                        standardFeedback.style.display = 'none';
                        breathingFeedback.style.display = 'block';
                        breathingTitle.textContent = labelText.toUpperCase() + '... CALM DOWN';
                    } else {
                        overlay.classList.remove('breathing-mode');
                        breathingFeedback.style.display = 'none';
                        standardFeedback.style.display = 'block';
                    }

                    playAudio(data.audioSource || fallbackSpeech, data.playbackMode || 'TTS', isBreathing);
                } catch (err) {
                    spokenPhraseText.textContent = fallbackSpeech;
                    overlay.classList.add('active');
                    standardFeedback.style.display = localNegative ? 'none' : 'block';
                    breathingFeedback.style.display = localNegative ? 'block' : 'none';
                    playAudio(fallbackSpeech, 'TTS', localNegative);
                }
            });
        });
    </script>
</body>
</html>
