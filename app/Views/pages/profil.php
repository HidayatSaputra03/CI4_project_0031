<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Profil Mahasiswa</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil Mahasiswa</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row">

            <!-- Kartu foto & nama -->
            <div class="col-md-4">
                <div class="card card-primary card-outline mb-4">
                    <div class="card-body text-center">
                        <!-- Placeholder foto profil (ganti dengan <img> jika sudah punya foto) -->
                        <!-- <i class="bi bi-person-circle text-secondary" style="font-size: 7rem; line-height: 1;"></i> -->
                         <img src="<?= base_url('assets/adminlte/img/profil-desktop.png') ?>"
                            alt="Foto <?= esc($mahasiswa['nama']) ?>"
                            class="rounded-circle border border-3 border-primary-subtle"
                            style="width: 140px; height: 140px; object-fit: cover;">
                        <h4 class="mt-3 mb-1"><?= esc($mahasiswa['nama']) ?></h4>
                        <p class="text-body-secondary mb-0">NIM <?= esc($mahasiswa['nim']) ?></p>
                    </div>
                </div>
            </div>

            <!-- Detail identitas -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Identitas Mahasiswa</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <tbody>
                                    <tr><th style="width: 35%">Nama</th><td><?= esc($mahasiswa['nama']) ?></td></tr>
                                    <tr><th>NIM</th><td><?= esc($mahasiswa['nim']) ?></td></tr>
                                    <tr><th>Program Studi</th><td><?= esc($mahasiswa['prodi']) ?></td></tr>
                                    <tr><th>Fakultas</th><td><?= esc($mahasiswa['fakultas']) ?></td></tr>
                                    <tr><th>Perguruan Tinggi</th><td><?= esc($mahasiswa['perguruan']) ?></td></tr>
                                    <tr><th>Semester</th><td><?= esc($mahasiswa['semester']) ?></td></tr>
                                    <tr><th>Mata Kuliah</th><td><?= esc($mahasiswa['mata_kuliah']) ?></td></tr>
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
