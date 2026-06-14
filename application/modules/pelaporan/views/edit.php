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
                    <a class="nav-link" href="<?php echo site_url('Dashboard'); ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a class="nav-link active" href="<?php echo site_url('Pelaporan'); ?>">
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
                <a href="<?php echo site_url('Pelaporan'); ?>" class="btn btn-outline-dark rounded-pill px-4">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </header>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="glass-card p-5">
                        <form action="<?php echo site_url('Pelaporan/update'); ?>" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Lokasi Kejadian</label>
                                    <input type="text" name="lokasi" class="form-control" value="<?php echo $item['lokasi']; ?>">
                                    <small class="text-danger"><?php echo form_error('lokasi'); ?></small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Waktu Kejadian</label>
                                    <input type="datetime-local" name="waktu" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($item['waktu'])); ?>">
                                    <small class="text-danger"><?php echo form_error('waktu'); ?></small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Jumlah Kendaraan Terlibat</label>
                                    <input type="number" name="jumlah_kendaraan" class="form-control" value="<?php echo $item['jumlah_kendaraan']; ?>">
                                    <small class="text-danger"><?php echo form_error('jumlah_kendaraan'); ?></small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Tingkat Pelanggaran</label>
                                    <select name="tingkat_pelanggaran" class="form-select form-control">
                                        <option value="Ringan" <?php echo ($item['tingkat_pelanggaran'] == 'Ringan') ? 'selected' : ''; ?>>Ringan</option>
                                        <option value="Sedang" <?php echo ($item['tingkat_pelanggaran'] == 'Sedang') ? 'selected' : ''; ?>>Sedang</option>
                                        <option value="Berat" <?php echo ($item['tingkat_pelanggaran'] == 'Berat') ? 'selected' : ''; ?>>Berat</option>
                                    </select>
                                    <small class="text-danger"><?php echo form_error('tingkat_pelanggaran'); ?></small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi Kejadian</label>
                                <textarea name="deskripsi" class="form-control" rows="4"><?php echo $item['deskripsi']; ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Foto Bukti</label>
                                <?php if($item['foto']): ?>
                                    <div class="mb-2">
                                        <img src="<?php echo base_url('uploads/pelaporan/'.$item['foto']); ?>" width="120" class="rounded shadow-sm">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="foto" class="form-control">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary py-3 fw-bold">
                                    <i class="bi bi-save me-2"></i> Update Laporan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
