<style>
    .navbar {
        min-height: 75px;
        border-bottom: 1px solid #eee;
    }

    .navbar-brand img {
        object-fit: contain;
    }

    .navbar-nav .nav-link {
        color: #222 !important;
        font-size: 15px;
        font-weight: 600;
        padding: 12px 10px !important;
        transition: 0.3s;
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
        color: #7028a5 !important;
    }

    .btn-janji {
        background-color: #7028a5;
        color: white;
        border-radius: 30px;
        padding: 10px 25px;
        font-weight: 600;
        white-space: nowrap;
        transition: 0.3s;
    }

    .btn-janji:hover {
        background-color: #541b80;
        color: white;
    }

    @media (max-width: 991px) {
        .navbar-nav {
            align-items: flex-start !important;
        }

        .btn-janji {
            display: inline-block;
            margin-bottom: 15px;
        }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid px-4">

        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('images/brawijayahead.png') }}"
                alt="Brawijaya Hospital"
                style="height: 55px; width: auto;">
        </a>
        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a href="{{ url('/') }}"
                        class="nav-link {{ Request::is('/') ? 'active fw-bold' : '' }}">
                        Home
                    </a>
                </li>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/project') }}"
                        class="nav-link {{ Request::is('project') ? 'active fw-bold' : '' }}">
                        Project
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/about') }}"
                        class="nav-link {{ Request::is('about') ? 'active fw-bold' : '' }}">
                        About
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/admin') }}"
                        class="nav-link {{ Request::is('admin') ? 'active fw-bold' : '' }}">
                        Login
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center ms-lg-4 my-3 my-lg-0">
                <i class="bi bi-telephone-fill text-danger fs-3 me-3"></i>

                <div class="lh-sm">
                    <span class="fw-bold" style="color: #7028a5;">
                        Call Center 24/7
                    </span>
                    <br>
                    <strong class="text-danger fs-5">150160</strong>
                </div>
            </div>
        </div>
    </div>
</nav>
