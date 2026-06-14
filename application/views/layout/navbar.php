<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?php echo site_url('Dashboard'); ?>">SmartFlood Sensor</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo site_url('Dashboard'); ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo site_url('Monitoring'); ?>">Monitoring</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning" href="<?php echo site_url('auth/logout'); ?>" onclick="return confirm('Yakin ingin logout?')">Logout (<?php echo $this->session->userdata('name'); ?>)</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
