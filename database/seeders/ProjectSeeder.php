<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::insert([
            [
                'title' => 'Memahami ISPA Pada Anak',
                'description' => 'Informasi edukasi mengenai Infeksi Saluran Pernapasan Akut (ISPA) pada anak, mulai dari gejala, penyebab, hingga cara pencegahannya.',
                'teknologi' => 'Laravel, Bootstrap, MySQL',
                'image' => 'brawijaya1.jpeg',
            ],
            [
                'title' => 'Hybrid Operating Room',
                'description' => 'Fasilitas ruang operasi modern yang menggabungkan teknologi pencitraan medis dengan prosedur pembedahan untuk mendukung pelayanan kesehatan.',
                'teknologi' => 'Laravel, Bootstrap, MySQL',
                'image' => 'brawijaya2.webp',
            ],
            [
                'title' => 'Cath Lab Brawijaya Hospital',
                'description' => 'Layanan laboratorium kateterisasi jantung untuk membantu pemeriksaan dan penanganan berbagai penyakit jantung.',
                'teknologi' => 'Laravel, Bootstrap, MySQL',
                'image' => 'brawijaya3.webp',
            ],
            [
                'title' => 'MRI Brawijaya Hospital',
                'description' => 'Layanan pemeriksaan Magnetic Resonance Imaging (MRI) menggunakan teknologi pencitraan untuk membantu diagnosis medis.',
                'teknologi' => 'Laravel, Bootstrap, MySQL',
                'image' => 'brawijaya4.webp',
            ],
            [
                'title' => 'Pelayanan Kesehatan Ibu dan Anak',
                'description' => 'Informasi layanan kesehatan ibu dan anak meliputi pemeriksaan kehamilan, persalinan, dan pelayanan kesehatan anak.',
                'teknologi' => 'Laravel, Bootstrap, MySQL',
                'image' => 'brawijaya5.webp',
            ],
            [
                'title' => 'Pelayanan Radiologi',
                'description' => 'Informasi fasilitas radiologi untuk menunjang pemeriksaan dan diagnosis pasien melalui teknologi pencitraan medis.',
                'teknologi' => 'Laravel, Bootstrap, MySQL',
                'image' => 'brawijaya6.webp',
            ],
        ]);
    }
}
