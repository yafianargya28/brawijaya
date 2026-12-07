
@extends('layouts.app')

@section('title', 'Sekilas Brawijaya Hospital')

@section('content')

<style>
    .sekilas-page {
        font-family: Arial, Helvetica, sans-serif;
        color: #111;
        padding: 15px 0 40px;
    }

    .judul-sekilas {
        color: #7028a5;
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 35px;
    }

    .sekilas-image {
        width: 100%;
        height: 445px;
        object-fit: cover;
        border-radius: 18px;
    }

    .sekilas-text {
        font-size: 20px;
        line-height: 1.5;
        color: #111;
    }

    .sekilas-text p {
        margin-bottom: 20px;
    }

    .visi-misi {
        margin-top: 45px;
        padding-left: 5px;
    }

    .visi-misi h2 {
        color: #7028a5;
        font-size: 38px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .visi-misi p {
        font-size: 20px;
        line-height: 1.5;
        margin-bottom: 22px;
    }

    .cerita-kami {
        margin-top: 25px;
    }

    .tagline {
        font-size: 20px;
        font-style: italic;
        margin-top: 25px;
    }

    @media (max-width: 768px) {
        .judul-sekilas {
            font-size: 36px;
        }

        .sekilas-image {
            height: auto;
            margin-bottom: 20px;
        }

        .sekilas-text,
        .visi-misi p {
            font-size: 17px;
        }

        .visi-misi h2 {
            font-size: 30px;
        }
    }
</style>

<div class="container sekilas-page">

    <!-- JUDUL -->
    <h1 class="judul-sekilas">Sekilas</h1>

    <!-- GAMBAR DAN DESKRIPSI -->
    <div class="row align-items-start">

        <div class="col-lg-6 mb-4">
            <img src="{{ asset('images/brawijayaabout.webp') }}"
                alt="Brawijaya Hospital"
                class="sekilas-image">
        </div>

        <div class="col-lg-6 sekilas-text">

            <p>
                Brawijaya Hospital Group adalah penyedia layanan kesehatan
                swasta terkemuka di Indonesia, yang menghadirkan perawatan
                berkualitas tinggi dan berpusat pada pasien melalui jaringan
                enam rumah sakit dan satu klinik: Antasari, Saharjo, Taman Mini,
                Duren Tiga, Depok, Tangerang, dan Klinik Kemang.
            </p>

            <p>
                Didirikan pada tahun 2006 sebagai pelopor rumah sakit ibu dan
                anak, Brawijaya Hospital Group telah berkembang menjadi jaringan
                layanan kesehatan komprehensif dengan layanan unggulan di bidang
                jantung, onkologi, fertilitas, ortopedi, dan bedah minimal invasif.
                Saat ini kami melayani lebih dari satu juta pasien setiap tahun,
                termasuk peserta BPJS Kesehatan dan Tenaga Kerja
                (khusus di Brawijaya Hospital Tangerang).
            </p>

            <p>
                Didukung oleh lebih dari 600 dokter ahli serta 1.000 perawat dan
                staf profesional, layanan kami diperkuat dengan teknologi medis
                mutakhir seperti Hybrid Operating Room, Cath Lab, MRI, PGT-A,
                ICSI, dan Timelapse Incubator. Pusat-pusat unggulan kami—
                BraveHeart Cardiovascular Center, Klinik Fertilitas Benih IVF
                Center, dan Comprehensive Children Center—menjadi rujukan
                nasional untuk kasus-kasus medis kompleks.
            </p>

        </div>
    </div>

    <!-- VISI DAN MISI -->
    <div class="visi-misi">

        <h2>Visi</h2>

        <p>
            Menjadi jaringan layanan kesehatan terpercaya di Indonesia
            dengan pusat-pusat keunggulan medis yang terdepan.
        </p>

        <h2>Misi</h2>

        <p>
            Menyediakan layanan kesehatan untuk Indonesia yang berfokus
            pada pasien dengan taraf internasional dengan mengadopsi
            teknologi terkini.
        </p>

        <!-- CERITA KAMI -->
        <div class="cerita-kami">

            <h2>Cerita Kami</h2>

            <p>
                Bermula dari Antasari, kami terus berkembang ke berbagai
                wilayah di Jakarta, Depok, dan Tangerang.
            </p>

            <p>
                Untuk memperkuat pertumbuhan jangka panjang, pada tahun 2024
                kami menjalin kemitraan strategis dengan PT Saratoga
                Investama Sedaya Tbk dan PT Persada Capital Investama.
                Melalui kolaborasi ini, kami menargetkan perluasan kapasitas
                layanan hingga lebih dari 1.000 tempat tidur pasien—guna
                menjangkau lebih banyak keluarga Indonesia dengan layanan
                yang unggul, aman, dan mudah diakses.
            </p>

            <p class="tagline">
                Brawijaya Hospital—Your Trusted Care
            </p>

        </div>
    </div>

</div>

@endsection
