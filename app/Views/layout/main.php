<?= $this->include('layout/header') ?>
<?= $this->include('layout/topbar') ?>
<?= $this->include('layout/sidebar') ?>

    <!-- Konten utama: diisi oleh section 'content' dari tiap halaman -->
    <main class="app-main">
        <?= $this->renderSection('content') ?>
    </main>

<?= $this->include('layout/footer') ?>
