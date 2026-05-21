<?php
require_once 'config.php';
redirectIfNotLoggedIn();
$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner - E-Learning AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(145deg, #f4f7fc 0%, #e9eef5 100%);
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            line-height: 1.5;
        }

        /* ========== NAVBAR ========== */
        .navbar {
            background-color: #0f172a !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 0.75rem 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: -0.3px;
            color: white !important;
        }
        .navbar-nav .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            margin: 0 0.15rem;
            padding: 0.5rem 0.7rem;
            border-radius: 2rem;
            transition: all 0.2s ease;
            font-size: 0.85rem;
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
        }
        .navbar-text {
            color: #f1f5f9 !important;
            font-weight: 500;
            font-size: 0.85rem;
        }

        /* ========== HEADER ========== */
        .kuesioner-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .kuesioner-header h2 {
            font-weight: 800;
            background: linear-gradient(135deg, #1e293b, #3b82f6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-size: 1.6rem;
        }
        .kuesioner-header p {
            color: #475569;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        /* ========== PERTANYAAN ========== */
        .question {
            background: #ffffff;
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 0.8rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            border: 1px solid #edf2f7;
        }
        .question p {
            margin-bottom: 0.6rem;
        }
        .question p strong {
            font-size: 0.9rem;
            color: #0f172a;
        }

        /* ========== OPSI JAWABAN ========== */
        .form-check-inline {
            display: inline-flex;
            align-items: center;
            margin-right: 0.5rem;
            margin-bottom: 0.4rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 2rem;
            padding: 0.3rem 0.8rem;
            transition: all 0.2s;
        }
        .form-check-inline:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }
        .form-check-input {
            margin-right: 0.4rem;
            cursor: pointer;
            width: 0.9rem;
            height: 0.9rem;
        }
        .form-check-label {
            font-size: 0.8rem;
            color: #334155;
            cursor: pointer;
            white-space: nowrap;
        }

        /* ========== TOMBOL ANALISIS ========== */
        .btn-analyze {
            background: #0f172a;
            border: none;
            border-radius: 3rem;
            padding: 0.7rem 1.8rem;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            color: white;
        }
        .btn-analyze:hover {
            background: #1e293b;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        /* ========== RESPONSIF UNTUK HP ========== */
        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1rem;
            }
            .navbar-nav .nav-link {
                padding: 0.4rem 0.5rem;
                font-size: 0.8rem;
                margin: 0;
            }
            .navbar-text {
                font-size: 0.8rem;
                margin-left: 0.5rem !important;
            }

            .kuesioner-header h2 {
                font-size: 1.3rem;
            }
            .kuesioner-header p {
                font-size: 0.8rem;
            }

            .question {
                padding: 0.8rem;
                margin-bottom: 0.6rem;
            }
            .question p strong {
                font-size: 0.85rem;
            }

            .form-check-inline {
                display: flex;
                width: 100%;
                margin-right: 0;
                margin-bottom: 0.3rem;
                padding: 0.4rem 0.8rem;
            }
            .form-check-label {
                font-size: 0.8rem;
                white-space: normal;
            }

            .btn-analyze {
                width: 100%;
                padding: 0.7rem 1rem;
            }

            /* Generator quiz di HP */
            #generateQuizBtn {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-brain me-2"></i>E-Learning AI</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i> Beranda</a></li>
                <li class="nav-item"><a class="nav-link active" href="kuesioner.php"><i class="fas fa-clipboard-list me-1"></i> Kuesioner</a></li>
                <li class="nav-item"><a class="nav-link" href="riwayat.php"><i class="fas fa-history me-1"></i> Riwayat</a></li>
                <li class="nav-item"><a class="nav-link" href="admin.php"><i class="fas fa-cogs me-1"></i> Admin</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a></li>
            </ul>
            <span class="navbar-text ms-3">
                <i class="fas fa-user-circle me-1"></i><?= htmlspecialchars($nama) ?>
            </span>
        </div>
    </div>
</nav>

<div class="container mt-3 mt-md-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10">
            <div class="card shadow-sm">
                <div class="card-body px-3 px-md-4">
                    <div class="kuesioner-header">
                        <h2><i class="fas fa-clipboard-list me-2"></i> Kuesioner Gaya Belajar</h2>
                        <p>Jawab 8 pertanyaan berikut untuk mengetahui kecenderungan gaya belajar Anda</p>
                    </div>
                    <div id="questions-container"></div>
                    <div class="text-center mt-4">
                        <button id="analyzeBtn" class="btn btn-analyze"><i class="fas fa-chart-line me-2"></i> Analisis dengan AI</button>
                    </div>
                    
                    <div id="resultArea" style="display:none;" class="mt-4">
                        <div class="alert alert-info">
                            <h5>Hasil Klasifikasi AI</h5>
                            <div id="resultDetail"></div>
                        </div>
                        <div id="rekomendasiAktivitas"></div>
                        <div id="kontenAktivitas"></div>
                        <div id="performaForm"></div>
                    </div>

                    <div class="mt-5 p-3 border rounded bg-light">
                        <h5><i class="fas fa-magic"></i> Generate Quiz</h5>
                        <div class="row g-2">
                            <div class="col-12 col-md-5 mb-2 mb-md-0">
                                <input type="text" id="quizTopic" class="form-control" placeholder="Topik (contoh: 'Dasar AI')">
                            </div>
                            <div class="col-6 col-md-3 mb-2 mb-md-0">
                                <select id="quizCount" class="form-select">
                                    <option value="3">3 Soal</option>
                                    <option value="5" selected>5 Soal</option>
                                    <option value="10">10 Soal</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-4">
                                <button id="generateQuizBtn" class="btn btn-success w-100">
                                    <i class="fas fa-bolt"></i> Generate Quiz
                                </button>
                            </div>
                        </div>
                        <div id="quizResultArea" style="display:none;" class="mt-3">
                            <div id="quizQuestions"></div>
                            <button id="submitQuizBtn" class="btn btn-primary mt-2">Submit Jawaban</button>
                            <div id="quizFeedback"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="script-final.js"></script>
</body>
</html>