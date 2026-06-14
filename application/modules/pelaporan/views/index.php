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
                    <a class="nav-link <?php echo ($this->uri->segment(1) == 'Dashboard') ? 'active' : ''; ?>" href="<?php echo site_url('Dashboard'); ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a class="nav-link <?php echo ($this->uri->segment(1) == 'Pelaporan') ? 'active' : ''; ?>" href="<?php echo site_url('Pelaporan'); ?>">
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

            <div class="glass-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Daftar Laporan Pelanggaran</h5>
                    <a href="<?php echo site_url('Pelaporan/tambah'); ?>" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Buat Laporan
                    </a>
                </div>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success border-0 shadow-sm"><?php echo $this->session->flashdata('success'); ?></div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Foto</th>
                                <th>Lokasi</th>
                                <th>Waktu</th>
                                <th>Kendaraan</th>
                                <th>Tingkat</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pelaporan_list)): ?>
                                <?php foreach ($pelaporan_list as $row): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($row['foto'])): ?>
                                                <img src="<?php echo base_url('uploads/pelaporan/' . $row['foto']); ?>" width="60" height="60" class="rounded object-fit-cover shadow-sm">
                                            <?php else: ?>
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($row['lokasi']); ?></div>
                                            <small class="text-muted"><?php echo substr($row['deskripsi'], 0, 30); ?>...</small>
                                        </td>
                                        <td><?php echo date('d M Y, H:i', strtotime($row['waktu'])); ?></td>
                                        <td><span class="badge bg-white text-dark border shadow-sm"><?php echo $row['jumlah_kendaraan']; ?> unit</span></td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower($row['tingkat_pelanggaran']); ?> px-3 py-2">
                                                <?php echo $row['tingkat_pelanggaran']; ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group shadow-sm rounded">
                                                <a href="<?php echo site_url('Pelaporan/edit/'.$row['id']); ?>" class="btn btn-sm btn-white text-warning border-end" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <a href="<?php echo site_url('Pelaporan/hapus/'.$row['id']); ?>" class="btn btn-sm btn-white text-danger" title="Hapus" onclick="return confirm('Hapus laporan ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data laporan.
                                    </td>
                                </tr>
                            <?php endif; ?>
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
