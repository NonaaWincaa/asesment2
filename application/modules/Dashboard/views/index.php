<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 p-0">
            <div class="sidebar">
                <div class="text-center mb-5">
                    <h4 class="fw-bold">ReportApp</h4>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link active" href="<?php echo site_url('Dashboard'); ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a class="nav-link" href="<?php echo site_url('Pelaporan'); ?>">
                        <i class="bi bi-file-earmark-text me-2"></i> Pelaporan
                    </a>
                    <a class="nav-link mt-5 text-danger" href="<?php echo site_url('Auth/logout'); ?>" onclick="return confirm('Yakin ingin keluar?')">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <header class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold"><?php echo $title; ?></h3>
                <div class="d-flex align-items-center">
                    <span class="me-3">Halo, <strong><?php echo $this->session->userdata('nama'); ?></strong></span>
                    <div class="bg-white rounded-circle p-2 shadow-sm">
                        <i class="bi bi-person-fill fs-5"></i>
                    </div>
                </div>
            </header>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center stat-card" style="background-color: #fff;">
                        <h6 class="text-muted">Total Laporan</h6>
                        <h2 class="fw-bold"><?php echo $stats['total']; ?></h2>
                        <i class="bi bi-folder2-open fs-1 text-primary opacity-50"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center stat-card" style="background-color: #d1fae5;">
                        <h6 class="text-muted">Pelanggaran Ringan</h6>
                        <h2 class="fw-bold"><?php echo $stats['ringan']; ?></h2>
                        <i class="bi bi-info-circle fs-1 text-success opacity-50"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center stat-card" style="background-color: #fef3c7;">
                        <h6 class="text-muted">Pelanggaran Sedang</h6>
                        <h2 class="fw-bold"><?php echo $stats['sedang']; ?></h2>
                        <i class="bi bi-exclamation-triangle fs-1 text-warning opacity-50"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-4 text-center stat-card" style="background-color: #fee2e2;">
                        <h6 class="text-muted">Pelanggaran Berat</h6>
                        <h2 class="fw-bold"><?php echo $stats['berat']; ?></h2>
                        <i class="bi bi-x-circle fs-1 text-danger opacity-50"></i>
                    </div>
                </div>
            </div>

            <div class="glass-card p-4">
                <h5 class="fw-bold mb-4">Aktivitas Terbaru</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Lokasi</th>
                                <th>Waktu</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_data as $row): ?>
                            <tr>
                                <td><?php echo $row['lokasi']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['waktu'])); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo strtolower($row['tingkat_pelanggaran']); ?>">
                                        <?php echo $row['tingkat_pelanggaran']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
