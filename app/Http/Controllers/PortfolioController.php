<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $skills = [
            'Backend' => [
                ['name' => 'PHP',        'icon' => 'fab fa-php'],
                ['name' => 'Laravel',    'icon' => 'fab fa-laravel'],
                ['name' => 'CodeIgniter 4', 'icon' => 'fas fa-fire'],
            ],
            'Frontend' => [
                ['name' => 'HTML5',      'icon' => 'fab fa-html5'],
                ['name' => 'CSS3',       'icon' => 'fab fa-css3-alt'],
                ['name' => 'JavaScript', 'icon' => 'fab fa-js'],
            ],
            'Design & Tools' => [
                ['name' => 'Figma',           'icon' => 'fab fa-figma'],
                ['name' => 'Canva',           'icon' => 'fas fa-palette'],
                ['name' => 'Git',             'icon' => 'fab fa-git-alt'],
                ['name' => 'Microsoft Office','icon' => 'fas fa-file-word'],
            ],
            'Database' => [
                ['name' => 'MySQL',      'icon' => 'fas fa-database'],
                ['name' => 'SQLite',     'icon' => 'fas fa-database'],
            ],
        ];

        $softSkills = [
            'Komunikasi & Adaptasi',
            'Kerja Sama Tim',
            'Problem-Solving',
            'Kreativitas',
            'Manajemen Waktu',
            'Disiplin',
        ];

        $experiences = [
            [
                'year'    => '2026',
                'role'    => 'Fullstack Developer',
                'company' => 'PT. Digifusion Masketteers International',
                'project' => 'Website — InstituteAbsysLMS',
                'points'  => [
                    'Merancang dan mengembangkan sistem Learning Management System (LMS) berbasis web.',
                    'Mengimplementasikan fitur manajemen kelas, modul pembelajaran, dan konten video terenkripsi.',
                    'Membangun sistem evaluasi berbasis tugas dengan rubrik penilaian terstandarisasi.',
                ],
            ],
            [
                'year'    => '2025',
                'role'    => 'Fullstack Developer',
                'company' => 'Project Based Learning',
                'project' => 'Website — Istana Laundry',
                'points'  => [
                    'Membangun website bisnis laundry dengan sistem pemesanan online terintegrasi.',
                    'Mengimplementasikan fitur penjadwalan layanan dan pengelolaan pesanan.',
                    'Mendigitalisasi pencatatan manual menjadi sistem manajemen data efisien.',
                ],
            ],
            [
                'year'    => '2025',
                'role'    => 'Data Analyst & Developer',
                'company' => 'Project Sistem Pendukung Keputusan',
                'project' => 'Analisis Statistik Pemain Premier League',
                'points'  => [
                    'Menganalisis dan mengelompokkan data statistik pemain Premier League dengan K-Means Clustering.',
                    'Memproses dataset pemain berdasarkan rating, posisi, dan durasi bermain.',
                    'Mendesain antarmuka minimalis dan intuitif untuk kemudahan operasional.',
                ],
            ],
            [
                'year'    => '2023',
                'role'    => 'Staff Magang — Divisi FLM',
                'company' => 'PT. Advantage SCM',
                'project' => 'Jakarta Pusat',
                'points'  => [
                    'Melakukan pemeriksaan dan identifikasi kerusakan mesin ATM di lapangan.',
                    'Mendiagnosis dan mendokumentasikan permasalahan teknis mesin ATM.',
                    'Berkoordinasi dengan tim vendor dalam penanganan gangguan dan pemeliharaan.',
                ],
            ],
        ];

        $projects = [
            [
                'title'       => 'InstituteAbsys LMS',
                'description' => 'Learning Management System berbasis web untuk digitalisasi proses pembelajaran institusi pendidikan.',
                'image'   => 'lms.jpg',       // ← nama file gambar
                'color'       => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'tech'        => ['Laravel', 'MySQL', 'JavaScript', 'Blade'],
                'features'    => [
                    'Manajemen kelas & modul pembelajaran',
                    'Konten video terenkripsi',
                    'Sistem evaluasi & rubrik penilaian',
                    'Content Planner & Kalkulator Ekspor',
                ],
            ],
            [
                'title'       => 'Istana Laundry',
                'description' => 'Website bisnis laundry dengan sistem pemesanan online dan manajemen operasional yang efisien.',
                'image'   => 'island.jpg',       // ← nama file gambar
                'color'       => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                'tech'        => ['Laravel', 'MySQL', 'Bootstrap', 'JavaScript'],
                'features'    => [
                    'Sistem pemesanan & penjadwalan layanan',
                    'Pengelolaan data layanan & pesanan',
                    'Dashboard admin real-time',
                    'Notifikasi status pesanan',
                ],
            ],
            [
                'title'       => 'Premier League Clustering',
                'description' => 'Sistem pendukung keputusan berbasis K-Means Clustering untuk analisis statistik pemain Premier League.',
                'image'   => 'spk.jpg',       // ← nama file gambar
                'color'       => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                'tech'        => ['PHP', 'K-Means Algorithm', 'Chart.js', 'MySQL'],
                'features'    => [
                    'Klasifikasi pemain berdasarkan rating & posisi',
                    'Visualisasi data interaktif',
                    'Eksplorasi dataset performa pemain',
                    'Antarmuka minimalis & intuitif',
                ],
            ],
        ];

        return view('portfolio', compact('skills', 'softSkills', 'experiences', 'projects'));
    }
}
