<header class="bg-white sticky-top shadow-sm" style="z-index: 100;">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light py-3">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                    <i class="fas fa-mosque text-white"></i>
                </div>
                <span class="fw-bold" style="font-size: 1.5rem; color: var(--secondary-color);">সাইমুম শিল্পীগোষ্ঠী</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto ms-lg-4 align-items-lg-center">
                    <li class="nav-item mx-1">
                        <a class="nav-link active fw-medium px-2 py-1" href="/">হোম</a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link fw-medium px-2 py-1" href="#">কোর্সসমূহ</a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link fw-medium px-2 py-1" href="#">আমাদের সম্পর্কে</a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link fw-medium px-2 py-1" href="#">যোগাযোগ</a>
                    </li>
                </ul>

                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item mx-1">
                        <a class="nav-link fw-medium px-2 py-1" href="{{ route('login') }}">লগইন</a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="btn btn-primary px-3 py-1 fw-bold rounded-pill" href="{{ route('admin.dashboard') }}">অ্যাডমিন</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<style>
    .navbar-brand {
        color: var(--secondary-color) !important;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .nav-link {
        color: var(--text-dark) !important;
        position: relative;
        margin: 0 3px;
        border-radius: 6px;
        transition: all 0.3s ease;
        font-weight: 500;
        font-size: 0.95rem;
    }

    .nav-link:hover {
        color: var(--primary-color) !important;
        background-color: rgba(255, 117, 31, 0.05);
    }

    .nav-link.active {
        color: var(--primary-color) !important;
        background-color: rgba(255, 117, 31, 0.1);
        font-weight: 600;
    }

    .navbar-toggler:focus {
        box-shadow: none;
    }

    .navbar-toggler {
        border-radius: 6px;
        padding: 0.25rem 0.5rem;
        border: 1px solid rgba(0, 0, 0, 0.1);
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2845, 55, 72, 0.75%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    @media (max-width: 991.98px) {
        .navbar-collapse {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background-color: white;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 0 0 8px 8px;
            padding: 1rem;
            z-index: 100;
        }

        .navbar-nav {
            flex-direction: column;
        }

        .nav-item {
            margin: 0.25rem 0;
        }

        .nav-link {
            text-align: center;
            border-radius: 6px;
            padding: 0.75rem 1rem !important;
            margin: 0.25rem 0;
        }

        .navbar-nav:first-child {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .navbar-nav:last-child {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .btn-primary {
            width: 100%;
            margin-top: 0.5rem;
        }
    }

    @media (min-width: 992px) {
        .nav-link:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: linear-gradient(90deg, rgba(255,117,31,0.1) 0%, rgba(255,117,31,0) 100%);
            border-radius: 6px;
            transition: width 0.3s ease;
            z-index: -1;
        }

        .nav-link:hover:before {
            width: 100%;
        }
    }

    /* Ensure header doesn't block other content */
    header {
        z-index: 100 !important;
    }
</style>
