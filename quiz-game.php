<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Pemrograman - Edisi Modern</title>
    <style>
        :root {
            --primary: #6c5ce7;
            --secondary: #a29bfe;
            --accent: #fd79a8;
            --success: #00b894;
            --danger: #d63031;
            --warning: #fdcb6e;
            --dark: #2d3436;
            --light: #f8f9fa;
            --glass: rgba(255, 255, 255, 0.25);
            --shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background blobs */
        .bg-blob {
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(108, 92, 231, 0.4) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(60px);
            animation: float 20s infinite ease-in-out;
            z-index: -1;
        }
        .blob1 {
            top: -20%;
            left: -10%;
            animation-delay: 0s;
        }
        .blob2 {
            bottom: -20%;
            right: -10%;
            background: radial-gradient(circle, rgba(253, 121, 168, 0.4) 0%, transparent 70%);
            animation-delay: -7s;
        }
        .blob3 {
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: radial-gradient(circle, rgba(162, 155, 254, 0.3) 0%, transparent 70%);
            animation-delay: -14s;
        }

        @keyframes float {
            0%,
            100% {
                transform: translateY(0) scale(1);
            }
            33% {
                transform: translateY(-30px) scale(1.05);
            }
            66% {
                transform: translateY(20px) scale(0.95);
            }
        }

        .game-container {
            background: var(--glass);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 30px;
            padding: 2.5rem;
            max-width: 650px;
            width: 100%;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            transition: all 0.3s ease;
            z-index: 1;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .game-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .game-header h1 {
            font-size: 2.8rem;
            font-weight: 700;
            background: linear-gradient(to right, #fff, #c2b8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            letter-spacing: -1px;
        }
        .game-header p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            font-weight: 300;
        }

        /* Timer Bar */
        .timer-section {
            margin-bottom: 1.5rem;
        }
        .timer-bar-bg {
            width: 100%;
            height: 8px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }
        .timer-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--success), var(--warning), var(--danger));
            border-radius: 10px;
            width: 100%;
            transition: width 0.1s linear;
        }
        .timer-text {
            text-align: right;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }

        /* Scoreboard */
        .score-board {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.3);
            padding: 1rem 1.5rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            backdrop-filter: blur(8px);
            font-weight: 500;
            flex-wrap: wrap;
            gap: 0.8rem;
        }
        .score-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .score-item i {
            font-style: normal;
            font-size: 1.2rem;
        }
        .score-value {
            font-weight: 700;
            color: var(--warning);
        }

        .hint-btn {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            backdrop-filter: blur(4px);
        }
        .hint-btn:hover:not(:disabled) {
            background: rgba(255, 255, 255, 0.3);
            border-color: white;
            transform: scale(1.03);
        }
        .hint-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
            filter: grayscale(1);
        }

        .question-container {
            margin-bottom: 1.5rem;
        }
        .question-text {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 1.8rem;
            line-height: 1.4;
            color: #fff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .options {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .option {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            padding: 1rem 1.5rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 1.05rem;
            color: #fff;
            backdrop-filter: blur(4px);
            position: relative;
            overflow: hidden;
        }
        .option:hover:not(.disabled) {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.6);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }
        .option.selected {
            background: var(--primary);
            border-color: var(--secondary);
            box-shadow: 0 0 20px rgba(108, 92, 231, 0.6);
        }
        .option.correct {
            background: var(--success);
            border-color: #00cec9;
            animation: pulse 0.6s ease;
        }
        .option.wrong {
            background: var(--danger);
            border-color: #ff7675;
            animation: shake 0.5s ease;
        }
        .option.disabled {
            pointer-events: none;
            opacity: 0.7;
        }
        .option.eliminated {
            visibility: hidden;
            pointer-events: none;
            height: 0;
            padding: 0;
            margin: 0;
            border: 0;
            overflow: hidden;
            transition: all 0.5s ease;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.02);
            }
            100% {
                transform: scale(1);
            }
        }
        @keyframes shake {
            0%,
            100% {
                transform: translateX(0);
            }
            20% {
                transform: translateX(-8px);
            }
            40% {
                transform: translateX(8px);
            }
            60% {
                transform: translateX(-5px);
            }
            80% {
                transform: translateX(5px);
            }
        }

        .feedback {
            text-align: center;
            margin: 1.5rem 0;
            font-weight: 600;
            font-size: 1.1rem;
            min-height: 2rem;
            transition: all 0.3s;
        }
        .feedback.correct {
            color: #55efc4;
        }
        .feedback.wrong {
            color: #ff7675;
        }
        .feedback.timeout {
            color: #ffeaa7;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
            justify-content: center;
        }
        .btn {
            padding: 0.9rem 2rem;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            letter-spacing: 0.5px;
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            flex: 1;
        }
        .btn:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
            background: rgba(255, 255, 255, 0.3);
        }
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        .btn-primary {
            background: linear-gradient(45deg, #6c5ce7, #a29bfe);
            border: none;
            font-size: 1.1rem;
        }
        .btn-primary:hover:not(:disabled) {
            background: linear-gradient(45deg, #5a4bd1, #9085f0);
        }

        /* End Screen */
        .game-end {
            text-align: center;
            animation: fadeInUp 0.8s ease;
        }
        .game-end h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(to right, #f9ca24, #f0932b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .final-score {
            font-size: 4rem;
            font-weight: 800;
            color: #fdcb6e;
            margin: 1rem 0;
            text-shadow: 0 0 20px rgba(253, 203, 110, 0.5);
        }
        .rating-stars {
            font-size: 2.5rem;
            margin: 1rem 0;
            letter-spacing: 0.2rem;
        }
        .leaderboard {
            background: rgba(0, 0, 0, 0.4);
            border-radius: 20px;
            padding: 1.5rem;
            margin: 2rem 0;
            backdrop-filter: blur(8px);
            text-align: left;
        }
        .leaderboard h3 {
            text-align: center;
            margin-bottom: 1rem;
            color: #ffeaa7;
        }
        .leaderboard-list {
            list-style: none;
        }
        .leaderboard-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0.8rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-weight: 500;
        }
        .leaderboard-item:last-child {
            border-bottom: none;
        }
        .btn-replay {
            background: linear-gradient(45deg, #fd79a8, #e84393);
            border: none;
            margin-top: 1rem;
        }

        @media (max-width: 480px) {
            .game-container {
                padding: 1.8rem;
            }
            .game-header h1 {
                font-size: 2.2rem;
            }
            .question-text {
                font-size: 1.2rem;
            }
            .option {
                padding: 0.8rem 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="bg-blob blob1"></div>
    <div class="bg-blob blob2"></div>
    <div class="bg-blob blob3"></div>

    <div class="game-container" id="gameContainer">
        <!-- Dynamic content injected by JS -->
    </div>

    <script>
        (function() {
            // Soal-soal kuis
            const questions = [{
                q: "Apa yang dimaksud dengan 'Variable' dalam pemrograman?",
                options: [
                    "Tempat untuk menyimpan data dengan nama tertentu",
                    "Perintah untuk menjalankan program",
                    "Jenis error dalam kode",
                    "Fungsi matematika khusus"
                ],
                correct: 0
            }, {
                q: "Manakah yang merupakan tipe data primitif?",
                options: ["Array", "String", "Object", "List"],
                correct: 1
            }, {
                q: "Apa kepanjangan dari 'API'?",
                options: [
                    "Application Programming Interface",
                    "Advanced Programming Integration",
                    "Application Process Integration",
                    "Advanced Process Interface"
                ],
                correct: 0
            }, {
                q: "Struktur data manakah yang menggunakan prinsip LIFO (Last In First Out)?",
                options: ["Queue", "Stack", "Array", "Tree"],
                correct: 1
            }, {
                q: "Berapa nilai output dari: 5 + 3 * 2?",
                options: ["10", "11", "16", "13"],
                correct: 1
            }, {
                q: "Apa fungsi dari 'Loop' dalam pemrograman?",
                options: [
                    "Menampilkan output ke layar",
                    "Mengulang blok kode beberapa kali",
                    "Mendeklarasikan variabel",
                    "Menyimpan data dalam file"
                ],
                correct: 1
            }, {
                q: "Manakah yang merupakan bahasa pemrograman tingkat tinggi?",
                options: ["Assembly", "Machine Code", "Python", "Bytecode"],
                correct: 2
            }, {
                q: "Apa itu 'Algorithm'?",
                options: [
                    "Nama sebuah bahasa pemrograman",
                    "Urutan langkah-langkah untuk menyelesaikan masalah",
                    "Jenis error kompilasi",
                    "Peralatan untuk debugging"
                ],
                correct: 1
            }];

            // State game
            let currentIndex = 0;
            let score = 0;
            let totalMaxScore = questions.length * 100; // 100 poin max per soal
            let answered = false;
            let timerInterval = null;
            let timeLeft = 15;
            const TIME_PER_QUESTION = 15;
            let hintUsed = false; // Bantuan 50:50 hanya bisa sekali sepanjang game

            // Leaderboard via localStorage
            const LEADERBOARD_KEY = 'quizPemrogramanLeaderboard';

            function getLeaderboard() {
                const data = localStorage.getItem(LEADERBOARD_KEY);
                return data ? JSON.parse(data) : [];
            }

            function saveToLeaderboard(newScore, total) {
                const board = getLeaderboard();
                const entry = {
                    score: newScore,
                    total: total,
                    date: new Date().toLocaleDateString('id-ID'),
                    percentage: Math.round((newScore / totalMaxScore) * 100)
                };
                board.push(entry);
                board.sort((a, b) => b.percentage - a.percentage || b.score - a.score);
                // Simpan maks 5 teratas
                const top5 = board.slice(0, 5);
                localStorage.setItem(LEADERBOARD_KEY, JSON.stringify(top5));
                return top5;
            }

            // Audio feedback sederhana (Web Audio API)
            function playSound(type) {
                try {
                    const audioCtx = new(window.AudioContext || window.webkitAudioContext)();
                    const oscillator = audioCtx.createOscillator();
                    const gainNode = audioCtx.createGain();
                    oscillator.connect(gainNode);
                    gainNode.connect(audioCtx.destination);

                    if (type === 'correct') {
                        oscillator.frequency.setValueAtTime(800, audioCtx.currentTime);
                        oscillator.frequency.exponentialRampToValueAtTime(1200, audioCtx.currentTime + 0.1);
                        oscillator.type = 'sine';
                        gainNode.gain.setValueAtTime(0.3, audioCtx.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.3);
                        oscillator.start(audioCtx.currentTime);
                        oscillator.stop(audioCtx.currentTime + 0.3);
                    } else if (type === 'wrong') {
                        oscillator.frequency.setValueAtTime(300, audioCtx.currentTime);
                        oscillator.frequency.exponentialRampToValueAtTime(150, audioCtx.currentTime + 0.2);
                        oscillator.type = 'sawtooth';
                        gainNode.gain.setValueAtTime(0.2, audioCtx.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.4);
                        oscillator.start(audioCtx.currentTime);
                        oscillator.stop(audioCtx.currentTime + 0.4);
                    }
                } catch (e) {
                    // Fallback: abaikan jika audio tidak didukung
                }
            }

            // Render seluruh tampilan game
            function renderGame() {
                const container = document.getElementById('gameContainer');
                if (currentIndex >= questions.length) {
                    renderEndScreen(container);
                    return;
                }

                const q = questions[currentIndex];
                const questionHTML = `
                    <div class="game-header">
                        <h1>💻 Quiz Pemrograman</h1>
                        <p>Uji pengetahuanmu dengan sentuhan modern!</p>
                    </div>
                    <div class="timer-section">
                        <div class="timer-bar-bg">
                            <div class="timer-bar-fill" id="timerBarFill" style="width: 100%;"></div>
                        </div>
                        <div class="timer-text" id="timerText">⏳ ${timeLeft} detik</div>
                    </div>
                    <div class="score-board">
                        <div class="score-item">
                            <span>📋</span> Soal <span class="score-value" id="currentQDisplay">${currentIndex + 1}</span>/${questions.length}
                        </div>
                        <div class="score-item">
                            <span>⭐</span> Skor <span class="score-value" id="scoreDisplay">${score}</span>
                        </div>
                        <button class="hint-btn" id="hintBtn" ${hintUsed ? 'disabled' : ''}>
                            💡 50:50 ${hintUsed ? '(terpakai)' : ''}
                        </button>
                    </div>
                    <div class="question-container">
                        <div class="question-text" id="questionText">${q.q}</div>
                        <div class="options" id="optionsContainer">
                            ${q.options.map((opt, idx) => `
                                <div class="option" data-index="${idx}">${opt}</div>
                            `).join('')}
                        </div>
                    </div>
                    <div class="feedback" id="feedbackMessage"></div>
                    <div class="action-buttons">
                        <button class="btn btn-primary" id="nextBtn" disabled>Pertanyaan Berikutnya ➡️</button>
                    </div>
                `;

                container.innerHTML = questionHTML;

                // Attach event listeners
                document.querySelectorAll('.option').forEach(opt => {
                    opt.addEventListener('click', optionClickHandler);
                });
                document.getElementById('nextBtn').addEventListener('click', nextQuestionHandler);
                document.getElementById('hintBtn').addEventListener('click', useHint);

                // Mulai timer
                startTimer();

                // Reset answered state
                answered = false;
            }

            function optionClickHandler(e) {
                if (answered) return;
                const selectedIdx = parseInt(e.currentTarget.getAttribute('data-index'));
                handleAnswer(selectedIdx);
            }

            function handleAnswer(selectedIdx) {
                if (answered) return;
                answered = true;
                clearInterval(timerInterval);

                const q = questions[currentIndex];
                const optionsElements = document.querySelectorAll('.option');
                const feedbackDiv = document.getElementById('feedbackMessage');
                const nextBtn = document.getElementById('nextBtn');

                // Disable semua opsi
                optionsElements.forEach(opt => opt.classList.add('disabled'));

                // Highlight jawaban benar
                optionsElements[q.correct].classList.add('correct');

                let pointsEarned = 0;
                let feedbackText = '';
                let feedbackClass = '';

                if (selectedIdx === q.correct) {
                    // Hitung skor berdasarkan sisa waktu (max 100)
                    pointsEarned = Math.ceil((timeLeft / TIME_PER_QUESTION) * 100);
                    score += pointsEarned;
                    feedbackText = `🎉 Benar! +${pointsEarned} poin`;
                    feedbackClass = 'correct';
                    playSound('correct');
                } else {
                    optionsElements[selectedIdx].classList.add('wrong');
                    feedbackText = `😞 Salah! Jawaban benar: ${q.options[q.correct]}`;
                    feedbackClass = 'wrong';
                    playSound('wrong');
                }

                feedbackDiv.textContent = feedbackText;
                feedbackDiv.className = `feedback ${feedbackClass}`;
                document.getElementById('scoreDisplay').textContent = score;
                nextBtn.disabled = false;
                nextBtn.focus();
            }

            function timeoutHandler() {
                if (answered) return;
                answered = true;
                clearInterval(timerInterval);

                const q = questions[currentIndex];
                const optionsElements = document.querySelectorAll('.option');
                const feedbackDiv = document.getElementById('feedbackMessage');
                const nextBtn = document.getElementById('nextBtn');

                optionsElements.forEach(opt => opt.classList.add('disabled'));
                optionsElements[q.correct].classList.add('correct');

                feedbackDiv.textContent = `⏰ Waktu habis! Jawaban: ${q.options[q.correct]}`;
                feedbackDiv.className = 'feedback timeout';
                playSound('wrong');
                nextBtn.disabled = false;
                document.getElementById('timerText').textContent = '⏳ 0 detik';
                document.getElementById('timerBarFill').style.width = '0%';
            }

            function startTimer() {
                timeLeft = TIME_PER_QUESTION;
                updateTimerDisplay();
                clearInterval(timerInterval);
                timerInterval = setInterval(() => {
                    timeLeft--;
                    updateTimerDisplay();
                    if (timeLeft <= 0) {
                        clearInterval(timerInterval);
                        timeoutHandler();
                    }
                }, 1000);
            }

            function updateTimerDisplay() {
                const timerText = document.getElementById('timerText');
                const timerBar = document.getElementById('timerBarFill');
                if (timerText) timerText.textContent = `⏳ ${timeLeft} detik`;
                if (timerBar) timerBar.style.width = `${(timeLeft / TIME_PER_QUESTION) * 100}%`;
            }

            function useHint() {
                if (hintUsed || answered) return;
                hintUsed = true;
                const hintBtn = document.getElementById('hintBtn');
                hintBtn.disabled = true;
                hintBtn.innerHTML = '💡 50:50 (terpakai)';

                const q = questions[currentIndex];
                const optionsElements = document.querySelectorAll('.option');
                const correctIdx = q.correct;

                // Dapatkan indeks opsi salah
                const wrongIndices = [];
                optionsElements.forEach((opt, idx) => {
                    if (idx !== correctIdx) wrongIndices.push(idx);
                });

                // Pilih 2 opsi salah secara acak untuk dihilangkan
                shuffleArray(wrongIndices);
                const toEliminate = wrongIndices.slice(0, 2);

                toEliminate.forEach(idx => {
                    optionsElements[idx].classList.add('eliminated');
                });

                // Fokuskan perhatian ke opsi tersisa
            }

            function shuffleArray(arr) {
                for (let i = arr.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [arr[i], arr[j]] = [arr[j], arr[i]];
                }
            }

            function nextQuestionHandler() {
                clearInterval(timerInterval);
                currentIndex++;
                if (currentIndex < questions.length) {
                    renderGame();
                } else {
                    renderEndScreen(document.getElementById('gameContainer'));
                }
            }

            function renderEndScreen(container) {
                clearInterval(timerInterval);
                const percentage = Math.round((score / totalMaxScore) * 100);
                let stars = '';
                if (percentage >= 90) stars = '⭐⭐⭐⭐⭐';
                else if (percentage >= 70) stars = '⭐⭐⭐⭐';
                else if (percentage >= 50) stars = '⭐⭐⭐';
                else if (percentage >= 30) stars = '⭐⭐';
                else stars = '⭐';

                const topScores = saveToLeaderboard(score, totalMaxScore);

                const leaderboardHTML = topScores.length > 0 ? `
                    <div class="leaderboard">
                        <h3>🏆 Papan Skor Tertinggi</h3>
                        <ul class="leaderboard-list">
                            ${topScores.map((entry, i) => `
                                <li class="leaderboard-item">
                                    <span>${i+1}. ${entry.date}</span>
                                    <span>${entry.percentage}% (${entry.score}/${entry.total*100})</span>
                                </li>
                            `).join('')}
                        </ul>
                    </div>
                ` : '';

                container.innerHTML = `
                    <div class="game-end">
                        <h2>🎉 Kuis Selesai!</h2>
                        <div class="rating-stars">${stars}</div>
                        <div class="final-score">${score} / ${totalMaxScore}</div>
                        <p style="font-size:1.2rem; margin:1rem 0;">Skor kamu: ${percentage}%</p>
                        <p style="color:rgba(255,255,255,0.7);">${getMotivationalMessage(percentage)}</p>
                        ${leaderboardHTML}
                        <button class="btn btn-replay" onclick="location.reload()">🔄 Main Lagi</button>
                    </div>
                `;
            }

            function getMotivationalMessage(percentage) {
                if (percentage === 100) return 'Sempurna! Kamu jenius pemrograman! 🌟';
                if (percentage >= 80) return 'Luar biasa! Pengetahuanmu sangat baik! 👏';
                if (percentage >= 60) return 'Bagus! Terus asah kemampuanmu! 📚';
                if (percentage >= 40) return 'Tidak buruk! Banyak yang bisa dipelajari lagi. 💪';
                return 'Jangan menyerah! Terus belajar dan berkembang! 🚀';
            }

            // Inisialisasi game
            renderGame();
        })();
    </script>
</body>
</html>