
@extends('layouts.app')

@section('title', 'Home - Brawijaya Hospital')

@section('content')

<style>
    .home-page {
        font-family: Arial, Helvetica, sans-serif;
        color: #111;
        padding: 15px 0 30px;
    }

    /* Banner */
    .home-banner {
        width: 100%;
        margin-bottom: 35px;
    }

    .home-banner img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 25px;
        object-fit: cover;
    }

    /* Deskripsi */
    .home-description {
        padding: 0 20px;
    }

    .home-description p {
        font-size: 20px;
        line-height: 1.5;
        margin-bottom: 20px;
        text-align: left;
        color: #111;
    }

    .home-description strong {
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .home-banner img {
            border-radius: 15px;
        }

        .home-description {
            padding: 0 10px;
        }

        .home-description p {
            font-size: 17px;
            line-height: 1.6;
        }
    }
</style>

<div class="container home-page">
    <div class="home-banner">
        <img src="{{ asset('images/brawijayahome.webp') }}"
            alt="Brawijaya Hospital Depok">
    </div>
    <div class="home-description">

        <p>
            <strong>Brawijaya Hospital – Depok</strong> adalah rumah sakit umum
            dengan konsep <strong>modern dan terintegrasi</strong>, dirancang
            untuk menjawab kebutuhan masyarakat urban yang aktif dan dinamis.
            Tidak hanya menghadirkan layanan medis berkualitas tinggi, rumah
            sakit ini juga menciptakan suasana yang ramah keluarga dan nyaman
            bagi setiap pengunjung.
        </p>

        <p>
            Fasilitas penunjang medis tersedia secara lengkap, mulai dari unit
            radiologi hingga rehabilitasi medik untuk mendukung proses diagnosis
            dan pemulihan. Kenyamanan pasien dan keluarga juga diperhatikan
            melalui fasilitas tambahan seperti kafe yang hangat dan layanan
            penitipan anak, menjadikan pengalaman berobat lebih menyenangkan.
        </p>

        <p>
            Layanan kesehatan mencakup seluruh tahapan kehidupan, mulai dari
            <strong>perawatan kehamilan dan persalinan, layanan kesehatan umum,
            pediatri, hingga perawatan gigi.</strong> Spesialisasi lainnya
            termasuk <strong>onkologi, neurologi, THT, serta dermatologi dan
            venereologi</strong>, seluruhnya ditangani oleh tenaga medis ahli
            dengan dukungan teknologi terkini untuk memastikan ketepatan
            diagnosis dan efektivitas terapi.
        </p>

        <p>
            Dengan pendekatan yang mengutamakan
            <strong>kenyamanan, keamanan, dan kepedulian</strong>,
            Brawijaya Hospital – Depok hadir sebagai ruang pemulihan
            menyeluruh—tempat di mana pasien tidak hanya mendapatkan
            perawatan medis terbaik, tetapi juga ketenangan dan dukungan
            emosional yang mereka butuhkan.
        </p>

    </div>

</div>

@endsection
