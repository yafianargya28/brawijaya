@extends('admin.template')

@section('title', 'Dashboard Admin')

@section('content')

<style>
    .dashboard-card-link {
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .dashboard-card {
        border: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .dashboard-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.10) !important;
    }

    .dashboard-card .card-body {
        padding: 25px;
    }

    .dashboard-icon {
        width: 75px;
        height: 75px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
</style>

<div class="container-fluid px-0">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Admin</h3>
        <p class="text-muted mb-0">
            Selamat datang di halaman administrasi Brawijaya Hospital.
        </p>
    </div>
    <div class="card border-0 shadow-sm mb-4"
        style="background: linear-gradient(120deg, #7028a5, #a66bc9); border-radius: 15px;">

        <div class="card-body p-4 text-white">
            <h4 class="fw-bold mb-2">
                Selamat Datang, Administrator!
            </h4>

            <p class="mb-0">
                Kelola informasi, pengguna, dan konten website
                Brawijaya Hospital melalui dashboard admin.
            </p>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <a href="{{ route('admin.home') }}"
                class="dashboard-card-link">

                <div class="card dashboard-card shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-2">
                                    Dashboard
                                </p>

                                <h4 class="fw-bold mb-0">
                                    Home
                                </h4>
                            </div>

                            <div class="dashboard-icon"
                                style="background: #f1e5fa; color: #7028a5;">

                                <i class="bi bi-house-door fs-2"></i>

                            </div>

                        </div>

                        <hr>

                        <small class="text-muted">
                            Halaman utama administrator
                        </small>

                    </div>
                </div>

            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.users.index') }}"
                class="dashboard-card-link">

                <div class="card dashboard-card shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-2">
                                    Pengelolaan
                                </p>

                                <h4 class="fw-bold mb-0">
                                    Users
                                </h4>
                            </div>

                            <div class="dashboard-icon"
                                style="background: #e4f1ff; color: #2878c7;">

                                <i class="bi bi-people fs-2"></i>

                            </div>

                        </div>

                        <hr>

                        <small class="text-muted">
                            Kelola data pengguna website
                        </small>

                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.projects.index') }}"
            class="dashboard-card-link">

                <div class="card dashboard-card shadow-sm h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-2">
                                    Project
                                </p>

                                <h4 class="fw-bold mb-0">
                                    Brawijaya Hospital
                                </h4>
                            </div>

                            <div class="dashboard-icon"
                                style="background: #e5f7ed; color: #23945a;">

                                <i class="bi bi-hospital fs-2"></i>

                            </div>

                        </div>

                        <hr>

                        <small class="text-muted">
                            Kunjungi Project Brawijaya Hospital
                        </small>

                    </div>
                </div>

            </a>
        </div>

    </div>
    <div class="card border-0 shadow-sm"
        style="border-radius: 15px;">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-info-circle me-2"
                    style="color: #7028a5;"></i>

                Informasi Dashboard
            </h5>

            <p class="text-muted mb-0">
                Dashboard ini digunakan untuk membantu administrator
                dalam mengelola website Brawijaya Hospital.
                Administrator dapat mengakses menu pengelolaan pengguna
                serta mengatur informasi yang tersedia pada website.
            </p>

        </div>
    </div>

</div>

@endsection