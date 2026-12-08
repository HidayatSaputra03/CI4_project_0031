<?php

namespace App\Controllers;

class Pages extends BaseController
{
    /**
     * Data identitas mahasiswa (contoh, tanpa database).
     * NIM sudah diisi; data lain masih placeholder dan perlu diganti sendiri.
     */
    private array $mahasiswa = [
        'nama'          => 'M. Hidayat Saputra',
        'nim'           => '25.230.0031',
        'prodi'         => 'Sistem Informasi',
        'fakultas'      => 'Teknologi Informasi',
        'perguruan'     => 'Institut Widya Pratama',
        'semester'      => '3',
        'mata_kuliah'   => 'Pemrograman Berbasis Web 2',
    ];

    public function dashboard(): string
    {
        $data = [
            'title'     => 'Dashboard',
            'active'    => 'dashboard',
            'mahasiswa' => $this->mahasiswa,
            // Data ringkas untuk small box (data contoh, bukan dari database)
            'ringkasan' => [
                ['angka' => 2, 'label' => 'Halaman Dinamis',  'icon' => 'bi-window-stack', 'warna' => 'text-bg-primary'],
                ['angka' => 5, 'label' => 'File Layout Modular', 'icon' => 'bi-layout-text-window-reverse', 'warna' => 'text-bg-success'],
                ['angka' => \CodeIgniter\CodeIgniter::CI_VERSION, 'label' => 'Versi CodeIgniter', 'icon' => 'bi-fire', 'warna' => 'text-bg-warning'],
                ['angka' => '4.x', 'label' => 'Versi AdminLTE', 'icon' => 'bi-speedometer2', 'warna' => 'text-bg-danger'],
            ],
            'teknologi' => [
                ['nama' => 'PHP',           'fungsi' => 'Bahasa pemrograman sisi server'],
                ['nama' => 'CodeIgniter 4', 'fungsi' => 'Framework MVC, View Layouts, dan Routing'],
                ['nama' => 'Bootstrap 5',   'fungsi' => 'Grid dan komponen responsif'],
                ['nama' => 'AdminLTE',      'fungsi' => 'Template dashboard admin'],
            ],
        ];

        return view('pages/dashboard', $data);
    }

    public function profil(): string
    {
        $data = [
            'title'     => 'Profil Mahasiswa',
            'active'    => 'profil',
            'mahasiswa' => $this->mahasiswa,
        ];

        return view('pages/profil', $data);
    }
}
