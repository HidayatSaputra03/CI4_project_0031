    <!-- Sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= base_url('dashboard') ?>" class="brand-link">
                <img src="<?= base_url('assets/adminlte/img/AdminLTELogo.png') ?>" alt="Logo" class="brand-image opacity-75 shadow">
                <span class="brand-text fw-light">CI4 Project 0031</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" role="navigation" aria-label="Menu utama" id="navigation">
                    <li class="nav-header">IDENTITAS</li>
                    <li class="nav-item">
                        <span class="nav-link text-body-secondary">
                            <i class="nav-icon bi bi-person-badge"></i>
                            <p><?= esc($mahasiswa['nama']) ?><br><small>NIM <?= esc($mahasiswa['nim']) ?></small></p>
                        </span>
                    </li>
                    <li class="nav-header">MENU</li>
                    <li class="nav-item">
                        <a href="<?= base_url('dashboard') ?>" class="nav-link <?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('profil-mahasiswa') ?>" class="nav-link <?= ($active ?? '') === 'profil' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-person-lines-fill"></i>
                            <p>Profil Mahasiswa</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
