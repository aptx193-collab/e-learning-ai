<?php
require_once 'config.php';
redirectIfNotLoggedIn();
$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];
// Ambil riwayat aktivitas user
$stmt = $pdo->prepare("
    SELECT l.*, 
           COALESCE(a.title, 'Quiz AI') as title, 
           COALESCE(a.type, 'quiz') as type 
    FROM user_activity_log l 
    LEFT JOIN activities a ON l.activity_id = a.id 
    WHERE l.user_id = ? 
    ORDER BY l.created_at DESC
");
$stmt->execute([$user_id]);
$logs = $stmt->fetchAll();

// Hitung statistik
$total_activities = count($logs);
$avg_score = $total_activities > 0 ? round(array_sum(array_column($logs, 'score_performance')) / $total_activities) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Belajar - E-Learning AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f1f5f9; }
        
        .navbar {
            background-color: #0f172a !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .navbar-brand {
            font-weight: 600;
            font-size: 1.25rem;
            color: white !important;
        }
        .navbar-nav .nav-link {
            color: #9ca3af !important;
            font-weight: 500;
            margin: 0 0.15rem;
            padding: 0.4rem 0.6rem;
            border-radius: 2rem;
            font-size: 0.85rem;
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: white !important;
            background: rgba(255,255,255,0.08);
        }
        .navbar-text {
            color: white !important;
            font-size: 0.85rem;
        }
        
        .hero-stats {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-radius: 1.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .hero-stats h2 {
            font-size: 1.3rem;
        }
        .hero-stats p {
            font-size: 0.85rem;
        }
        .stat-card {
            background: rgba(255,255,255,0.1);
            border-radius: 1rem;
            padding: 0.8rem;
            text-align: center;
        }
        .stat-number { font-size: 1.5rem; font-weight: 800; color: white; }
        .stat-label { font-size: 0.7rem; color: #cbd5e1; }
        
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        .filter-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }
        .filter-chip {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 2rem;
            padding: 0.3rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;
        }
        .filter-chip.active {
            background: #1e293b;
            color: white;
        }
        .search-box {
            flex: 1;
            min-width: 150px;
        }
        .search-box input {
            border: 1px solid #e2e8f0;
            border-radius: 2rem;
            padding: 0.4rem 1rem 0.4rem 2.2rem;
            width: 100%;
            font-size: 0.8rem;
        }
        
        .timeline-card {
            background: white;
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 0.8rem;
            border-left: 4px solid;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .timeline-card h5 {
            font-size: 0.9rem;
        }
        .badge-style {
            background: #eef2ff;
            color: #1e40af;
            border-radius: 2rem;
            padding: 0.15rem 0.6rem;
            font-size: 0.65rem;
            font-weight: 600;
        }
        .badge-type {
            border-radius: 2rem;
            padding: 0.15rem 0.6rem;
            font-size: 0.65rem;
        }
        .score-badge {
            background: #f1f5f9;
            border-radius: 2rem;
            padding: 0.25rem 0.8rem;
            font-weight: 700;
            font-size: 0.8rem;
        }
        
        @media (max-width: 576px) {
            .navbar-brand { font-size: 1rem; }
            .hero-stats { padding: 1rem; }
            .hero-stats h2 { font-size: 1.1rem; }
            .stat-number { font-size: 1.2rem; }
            .timeline-card .row > div {
                margin-bottom: 0.5rem;
            }
            .filter-bar {
                flex-direction: column;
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
                <li class="nav-item"><a class="nav-link" href="kuesioner.php"><i class="fas fa-clipboard-list me-1"></i> Kuesioner</a></li>
                <li class="nav-item"><a class="nav-link active" href="riwayat.php"><i class="fas fa-history me-1"></i> Riwayat</a></li>
                <li class="nav-item"><a class="nav-link" href="admin.php"><i class="fas fa-cogs me-1"></i> Admin</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a></li>
            </ul>
            <span class="navbar-text ms-3"><i class="fas fa-user-circle me-1"></i><?= htmlspecialchars($nama) ?></span>
        </div>
    </div>
</nav>

<div class="container py-3 py-md-4">
    <div class="hero-stats">
        <h2 class="text-white fw-bold mb-2"><i class="fas fa-history me-2"></i>Riwayat Belajar</h2>
        <p class="text-white-50 mb-3">Setiap langkah belajarmu tercatat di sini</p>
        <div class="row g-2">
            <div class="col-6">
                <div class="stat-card">
                    <div class="stat-number"><?= $total_activities ?></div>
                    <div class="stat-label">Total Aktivitas</div>
                </div>
            </div>
            <div class="col-6">
                <div class="stat-card">
                    <div class="stat-number"><?= $avg_score ?></div>
                    <div class="stat-label">Rata-rata Skor</div>
                </div>
            </div>
        </div>
    </div>

    <div class="filter-bar">
        <div class="filter-group">
            <button class="filter-chip active" data-filter="all">Semua</button>
            <button class="filter-chip" data-filter="video">📹 Video</button>
            <button class="filter-chip" data-filter="teks">📖 Teks</button>
            <button class="filter-chip" data-filter="praktik">✋ Praktik</button>
            <button class="filter-chip" data-filter="quiz">🧠 Quiz AI</button>
        </div>
        <div class="search-box">
            <i class="fas fa-search position-absolute" style="left: 0.8rem; top: 50%; transform: translateY(-50%); color: #94a3b8; z-index: 1;"></i>
            <input type="text" id="searchInput" placeholder="Cari aktivitas..." style="position: relative;">
        </div>
    </div>

    <div id="riwayatContainer">
        <?php if ($total_activities > 0): ?>
            <?php foreach ($logs as $log): 
                $type = $log['type'] ?? 'quiz';
                $borderColors = ['video' => '#3b82f6', 'teks' => '#10b981', 'praktik' => '#f59e0b', 'quiz' => '#8b5cf6'];
                $borderColor = $borderColors[$type] ?? '#64748b';
                $typeLabel = ucfirst($type);
                $styleBefore = strtoupper($log['style_before'] ?? 'Umum');
            ?>
            <div class="timeline-card" data-id="<?= $log['id'] ?>" data-type="<?= $type ?>" style="border-left-color: <?= $borderColor ?>;">
                <div class="row align-items-center">
                    <div class="col-12 col-md-7">
                        <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                            <span class="badge-style"><?= $styleBefore ?></span>
                            <span class="badge-type" style="background: <?= $borderColor ?>20; color: <?= $borderColor ?>;"><?= $typeLabel ?></span>
                        </div>
                        <h5 class="fw-semibold mb-1"><?= htmlspecialchars($log['title'] ?? 'Kuis AI') ?></h5>
                        <p class="text-muted small mb-0">
                            <i class="far fa-calendar-alt me-1"></i> <?= date('d M Y, H:i', strtotime($log['created_at'])) ?>
                        </p>
                        <?php if (!empty($log['summary'])): ?>
                            <p class="text-secondary small mt-1 mb-0"><i class="fas fa-pen me-1"></i> <?= htmlspecialchars(substr($log['summary'], 0, 60)) ?>...</p>
                        <?php endif; ?>
                    </div>
                    <div class="col-6 col-md-3 text-md-center mt-2 mt-md-0">
                        <div class="score-badge d-inline-block">
                            🎯 <strong><?= (int)$log['score_performance'] ?></strong>
                        </div>
                    </div>
                    <div class="col-6 col-md-2 text-end mt-2 mt-md-0">
                        <div class="d-flex gap-1 justify-content-end">
                            <?php if ($type === 'quiz'): ?>
                            <button class="btn btn-sm btn-outline-primary" onclick="viewQuizDetail(<?= $log['id'] ?>, '<?= htmlspecialchars($log['summary'] ?? '') ?>')" title="Lihat Detail" style="font-size: 0.7rem; padding: 0.2rem 0.5rem;">
                                <i class="fas fa-eye"></i>
                            </button>
                            <?php endif; ?>
                            <button class="btn btn-sm" onclick="deleteRecord(<?= $log['id'] ?>, this)" title="Hapus" style="color: #94a3b8; font-size: 0.7rem; padding: 0.2rem 0.5rem;">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5 bg-white rounded-4">
                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                <h5>Belum ada riwayat aktivitas</h5>
                <p class="text-muted small">Ikuti kuesioner dan kerjakan aktivitas untuk mencatat perkembanganmu.</p>
                <a href="kuesioner.php" class="btn btn-primary rounded-pill px-4">Mulai Kuesioner</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="modal fade" id="quizDetailModal" tabindex="-1" aria-labelledby="quizDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none;">
                <h5 class="modal-title" id="quizDetailLabel"><i class="fas fa-bar-chart"></i> Detail Quiz AI</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="quizDetailContent">
                <div class="text-center"><div class="spinner-border text-primary"></div></div>
            </div>
        </div>
    </div>
</div>

<script>
    function viewQuizDetail(activityId, summary) {
        const modal = new bootstrap.Modal(document.getElementById('quizDetailModal'));
        const contentDiv = document.getElementById('quizDetailContent');
        
        let detailHTML = '<div class="quiz-detail-content">';
        try {
            const parts = summary.split('|').map(p => p.trim());
            detailHTML += '<div class="mb-3">';
            parts.forEach(part => {
                if (part.includes('Topik:')) {
                    detailHTML += `<p><strong>📚 Topik:</strong> ${part.replace('Topik:', '').trim()}</p>`;
                } else if (part.includes('Skor:')) {
                    detailHTML += `<p><strong>🎯 Skor:</strong> <span style="font-size: 1.2rem; color: #667eea; font-weight: bold;">${part.replace('Skor:', '').trim()}</span></p>`;
                }
            });
            detailHTML += '</div>';
            detailHTML += `<hr>
            <div class="alert alert-info">Detail jawaban telah disimpan di database.</div>
            <a href="kuesioner.php" class="btn btn-primary w-100">Kerjakan Quiz Lagi</a>`;
        } catch (e) {
            detailHTML += `<p>${summary}</p>`;
        }
        detailHTML += '</div>';
        contentDiv.innerHTML = detailHTML;
        modal.show();
    }

    function deleteRecord(id, btnElement) {
        Swal.fire({
            title: 'Hapus riwayat ini?',
            text: "Data tidak dapat dikembalikan setelah dihapus.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('hapus_riwayat.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Terhapus!', 'Riwayat berhasil dihapus.', 'success');
                        const card = btnElement.closest('.timeline-card');
                        card.remove();
                        const remaining = document.querySelectorAll('.timeline-card').length;
                        document.querySelector('.stat-number').innerText = remaining;
                    } else {
                        Swal.fire('Gagal!', data.message || 'Terjadi kesalahan.', 'error');
                    }
                });
            }
        });
    }

    // Filter dan Search
    document.querySelectorAll('.filter-chip').forEach(chip => {
        chip.addEventListener('click', () => {
            document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            filterItems();
        });
    });
    document.getElementById('searchInput').addEventListener('keyup', filterItems);
    
    function filterItems() {
        const filter = document.querySelector('.filter-chip.active')?.dataset.filter || 'all';
        const keyword = document.getElementById('searchInput').value.toLowerCase();
        document.querySelectorAll('.timeline-card').forEach(card => {
            const type = card.dataset.type;
            const title = card.querySelector('h5')?.innerText.toLowerCase() || '';
            card.style.display = (filter === 'all' || type === filter) && (!keyword || title.includes(keyword)) ? '' : 'none';
        });
    }
</script>
</body>
</html>