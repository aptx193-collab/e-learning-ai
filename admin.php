<?php
require_once 'config.php';
redirectIfNotLoggedIn();
$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_weights'])) {
    $v = floatval($_POST['visual_weight']);
    $a = floatval($_POST['auditory_weight']);
    $r = floatval($_POST['reading_weight']);
    $k = floatval($_POST['kinesthetic_weight']);
    $stmt = $pdo->prepare("INSERT INTO classification_rules (rule_name, visual_weight, auditory_weight, reading_weight, kinesthetic_weight) VALUES ('admin_rule', ?, ?, ?, ?)");
    $stmt->execute([$v, $a, $r, $k]);
    header("Location: admin.php?updated=1");
    exit;
}

$stmt = $pdo->query("SELECT * FROM classification_rules ORDER BY id DESC LIMIT 1");
$rule = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$rule) {
    $rule = ['visual_weight' => 1, 'auditory_weight' =>1 , 'reading_weight' => 1, 'kinesthetic_weight' => 1];
}

$stmt = $pdo->prepare("SELECT scores FROM user_results WHERE user_id = ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$user_id]);
$lastResult = $stmt->fetch(PDO::FETCH_ASSOC);
if ($lastResult && $lastResult['scores']) {
    $scores = json_decode($lastResult['scores'], true);
    $freq = [
        'visual' => $scores['visual'] ?? 0,
        'auditory' => $scores['auditory'] ?? 0,
        'reading' => $scores['reading'] ?? 0,
        'kinesthetic' => $scores['kinesthetic'] ?? 0
    ];
} else {
    $freq = ['visual' => 3, 'auditory' => 4, 'reading' => 2, 'kinesthetic' => 0];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Bobot Klasifikasi AI | E-Learning</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        body { background: #f3f6f9; font-family: 'Inter', sans-serif; }
        
        .navbar {
            background-color: #0f172a !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .navbar-brand {
            font-weight: 600;
            font-size: 1.1rem;
            color: white !important;
        }
        .navbar-nav .nav-link {
            color: #9ca3af !important;
            font-weight: 500;
            margin: 0 0.1rem;
            padding: 0.4rem 0.5rem;
            border-radius: 2rem;
            font-size: 0.8rem;
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: white !important;
            background: rgba(255,255,255,0.08);
        }
        .navbar-text {
            color: white !important;
            font-size: 0.8rem;
        }
        
        .card-custom {
            border: none;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.03);
        }
        .weight-card {
            background: #f8fafc;
            border-radius: 0.8rem;
            padding: 0.8rem;
            border: 1px solid #e5e7eb;
            margin-bottom: 0.5rem;
        }
        .weight-label {
            font-weight: 600;
            font-size: 0.8rem;
            color: #1f2937;
        }
        .weight-input {
            font-size: 1rem;
            font-weight: 500;
            text-align: center;
            border-radius: 2rem;
            border: 1px solid #d1d5db;
            padding: 0.4rem;
            width: 100%;
        }
        .btn-save {
            background: #111827;
            border: none;
            border-radius: 2rem;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            color: white;
            width: 100%;
        }
        .dominant-badge {
            background: #1e40af;
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 2rem;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
        }
        
        @media (max-width: 576px) {
            .navbar-brand { font-size: 1rem; }
            h2 { font-size: 1.2rem; }
            .weight-card { padding: 0.6rem; }
            .weight-input { font-size: 0.9rem; }
            .btn-save { font-size: 0.85rem; }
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
                <li class="nav-item"><a class="nav-link" href="riwayat.php"><i class="fas fa-history me-1"></i> Riwayat</a></li>
                <li class="nav-item"><a class="nav-link active" href="admin.php"><i class="fas fa-cogs me-1"></i> Admin</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a></li>
            </ul>
            <span class="navbar-text ms-3"><i class="fas fa-user-circle me-1"></i><?= htmlspecialchars($nama) ?></span>
        </div>
    </div>
</nav>

<div class="container py-3 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <?php if (isset($_GET['updated'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 text-center small" role="alert">
                    Bobot klasifikasi berhasil diperbarui.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="text-center mb-3 mb-md-4">
                <h2 class="fw-semibold"><i class="fas fa-sliders-h me-2"></i>Aturan Bobot Klasifikasi AI</h2>
                <p class="text-muted small">Sesuaikan bobot untuk setiap gaya belajar.</p>
            </div>

            <div class="card-custom mb-3 mb-md-4">
                <div class="card-body p-3 p-md-4">
                    <h5 class="mb-3 small fw-bold">Pengaturan Bobot</h5>
                    <form method="POST">
                        <div class="row g-2 g-md-3">
                            <div class="col-6 col-md-3">
                                <div class="weight-card text-center">
                                    <div class="weight-label">Visual</div>
                                    <input type="number" step="0.1" name="visual_weight" id="visual_weight" class="weight-input" value="<?= $rule['visual_weight'] ?>" required>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="weight-card text-center">
                                    <div class="weight-label">Auditory</div>
                                    <input type="number" step="0.1" name="auditory_weight" id="auditory_weight" class="weight-input" value="<?= $rule['auditory_weight'] ?>" required>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="weight-card text-center">
                                    <div class="weight-label">Reading</div>
                                    <input type="number" step="0.1" name="reading_weight" id="reading_weight" class="weight-input" value="<?= $rule['reading_weight'] ?>" required>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="weight-card text-center">
                                    <div class="weight-label">Kinesthetic</div>
                                    <input type="number" step="0.1" name="kinesthetic_weight" id="kinesthetic_weight" class="weight-input" value="<?= $rule['kinesthetic_weight'] ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <button type="submit" name="update_weights" class="btn btn-save">Simpan Bobot</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card-custom">
                <div class="card-body p-3 p-md-4">
                    <h5 class="mb-2 small fw-bold">Simulasi Perhitungan</h5>
                    <p class="text-muted small mb-3">Data dari hasil kuesioner terakhir Anda.</p>
                    <div class="table-responsive">
                        <table class="table table-borderless" style="font-size: 0.8rem;">
                            <thead class="bg-light">
                                <tr>
                                    <th>Gaya</th>
                                    <th class="text-center">Frekuensi</th>
                                    <th class="text-center">Bobot</th>
                                    <th class="text-center">Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (['visual','auditory','reading','kinesthetic'] as $style): ?>
                                <tr>
                                    <td><?= ucfirst($style) ?></td>
                                    <td class="text-center"><?= $freq[$style] ?></td>
                                    <td class="text-center" id="weight_<?= $style ?>_display"><?= $rule[$style.'_weight'] ?></td>
                                    <td class="text-center fw-bold text-primary" id="score_<?= $style ?>">0</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-2">
                        <span class="dominant-badge" id="dominant_style">Menghitung...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const freq = {
        visual: <?= $freq['visual'] ?>,
        auditory: <?= $freq['auditory'] ?>,
        reading: <?= $freq['reading'] ?>,
        kinesthetic: <?= $freq['kinesthetic'] ?>
    };

    const inputs = {
        visual: document.getElementById('visual_weight'),
        auditory: document.getElementById('auditory_weight'),
        reading: document.getElementById('reading_weight'),
        kinesthetic: document.getElementById('kinesthetic_weight')
    };

    function updateSimulation() {
        const v = parseFloat(inputs.visual.value) || 0;
        const a = parseFloat(inputs.auditory.value) || 0;
        const r = parseFloat(inputs.reading.value) || 0;
        const k = parseFloat(inputs.kinesthetic.value) || 0;

        ['visual','auditory','reading','kinesthetic'].forEach(s => {
            document.getElementById('weight_'+s+'_display').innerText = inputs[s].value;
            document.getElementById('score_'+s).innerText = (freq[s] * parseFloat(inputs[s].value || 0)).toFixed(1);
        });

        const scores = { Visual: freq.visual*v, Auditory: freq.auditory*a, Reading: freq.reading*r, Kinesthetic: freq.kinesthetic*k };
        let maxStyle = 'Visual', maxVal = scores.Visual;
        for (const [s, val] of Object.entries(scores)) {
            if (val > maxVal) { maxVal = val; maxStyle = s; }
        }
        document.getElementById('dominant_style').innerHTML = `${maxStyle} (${maxVal.toFixed(1)})`;
    }

    Object.values(inputs).forEach(inp => inp.addEventListener('input', updateSimulation));
    updateSimulation();
</script>
</body>
</html>