<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Dashboard</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <!-- Small box -->
        <div class="row">
            <?php foreach ($ringkasan as $item): ?>
                <div class="col-lg-3 col-6">
                    <div class="small-box <?= esc($item['warna']) ?>">
                        <div class="inner">
                            <h3><?= esc($item['angka']) ?></h3>
                            <p><?= esc($item['label']) ?></p>
                        </div>
                        <i class="bi <?= esc($item['icon']) ?> small-box-icon"></i>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="row">
            <!-- Info aplikasi -->
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Tentang Aplikasi</h3>
                    </div>
                    <div class="card-body">
                        <p>
                            Aplikasi ini adalah tugas mata kuliah <strong><?= esc($mahasiswa['mata_kuliah']) ?></strong>.
                            Template dashboard AdminLTE diintegrasikan ke CodeIgniter 4 menggunakan
                            <em>View Layouts</em>, sehingga header, topbar, sidebar, dan footer ditulis sekali
                            lalu dipakai oleh semua halaman.
                        </p>
                        <p class="mb-0">
                            Data pada halaman ini dikirim dari <code>Controller Pages</code> ke View
                            (tanpa database).
                        </p>
                    </div>
                </div>
            </div>

            <!-- Teknologi -->
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Teknologi yang Digunakan</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr><th style="width: 10px">#</th><th>Teknologi</th><th>Fungsi</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($teknologi as $i => $t): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td><?= esc($t['nama']) ?></td>
                                            <td><?= esc($t['fungsi']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
