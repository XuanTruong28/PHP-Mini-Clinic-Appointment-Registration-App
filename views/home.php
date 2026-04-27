<?php
/** * File: views/home.php
 * @var array $data 
 */
if (!isset($data)) $data = [];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['title'] ?? 'Hệ thống Y tế') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8f9fa;
            color: #334155;
        }
        .navbar-custom {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .hero-section {
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            border-radius: 0 0 2rem 2rem;
        }
        .clinic-card {
            border: none;
            border-radius: 1rem;
            transition: all 0.3s ease;
            height: 100%;
        }
        .clinic-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }
        .doctor-avatar {
            width: 60px;
            height: 60px;
            background-color: #e0f2fe;
            color: #0369a1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }
        .badge-open { background-color: #dcfce7; color: #166534; }
        .badge-full { background-color: #fee2e2; color: #991b1b; }
        .footer-note {
            background-color: #1e293b;
            color: #94a3b8;
            border-radius: 1rem;
            padding: 2rem;
            margin-top: 50px;
        }
        code { color: #f472b6; }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom py-3">
        <div class="container">
            <span class="navbar-brand mb-0 h1 fw-bold text-primary">🏥 HCMUS Medical</span>
            <span class="text-muted d-none d-md-inline">Hotline: <span class="text-danger fw-bold"><?= htmlspecialchars($data['hotline'] ?? 'N/A') ?></span></span>
        </div>
    </nav>

    <div class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3"><?= htmlspecialchars($data['app_name'] ?? 'Phòng Khám Đa Khoa') ?></h1>
            <p class="lead">Đặt lịch khám nhanh chóng, chăm sóc sức khỏe tận tâm mỗi ngày.</p>
        </div>
    </div>

    <div class="container">
        <h2 class="fw-bold mb-4">Danh sách bác sĩ trực hôm nay</h2>
        
        <div class="row g-4">
            <?php if (!empty($data['clinics'])): ?>
                <?php foreach ($data['clinics'] as $clinic): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card clinic-card p-4">
                            <div class="doctor-avatar">
                                <?= substr($clinic['doctor'], 4, 1) ?> </div>
                            <h4 class="fw-bold text-dark"><?= htmlspecialchars($clinic['doctor']) ?></h4>
                            <p class="text-primary fw-semibold mb-2"><?= htmlspecialchars($clinic['specialty']) ?></p>
                            
                            <div class="d-flex align-items-center mb-3">
                                <span class="me-2 text-muted small">🕒 <?= htmlspecialchars($clinic['time_slot']) ?></span>
                            </div>

                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="badge rounded-pill <?= $clinic['available_slots'] > 0 ? 'badge-open' : 'badge-full' ?> p-2 px-3">
                                    <?= $clinic['available_slots'] > 0 ? "Còn {$clinic['available_slots']} chỗ" : "Đã đầy lịch" ?>
                                </span>
                                <?php if ($clinic['available_slots'] > 0): ?>
                                    <button class="btn btn-outline-primary btn-sm rounded-pill px-3">Đặt lịch ngay</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Hiện tại không có lịch khám nào khả dụng.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="footer-note">
            <h5 class="text-white mb-3 fw-bold">🛠 Developer API Documentation (Week 2)</h5>
            <div class="row">
                <div class="col-md-6">
                    <p class="small mb-1">Get Clinics List:</p>
                    <p><code>GET /api/clinics</code></p>
                </div>
                <div class="col-md-6">
                    <p class="small mb-1">Register Appointment:</p>
                    <p><code>POST /api/appointments</code></p>
                </div>
            </div>
            <hr class="border-secondary">
            <p class="small mb-0 text-center text-secondary">© 2026 HCMUS Student - PHP Lab Project</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>