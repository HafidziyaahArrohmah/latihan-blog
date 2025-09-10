    {{-- <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow" data-bs-theme="dark">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">Hafidziyah Arrohmah</a>
        <input class="form-control form-control-dark w-100" type="text" placeholder="Search" aria-label="Search">
        <div class="navbar-nav">
            <div class="nav-item text-nowrap">
                <form action="/logout" method="post">
                    @csrf
                    <button type="submit" class="nav-link px-3 bg-dark border-0">
                        Logout<span data-feather="log-out"></span>
                    </button>
                </form>
            </div>
        </div>
    </header> --}}

     <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">Hafidziyah Arrohmah</a>
            <input class="form-control form-control-dark w-100" type="text" placeholder="Search" aria-label="Search">

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Menu
                    </a>
                    <!-- kasih tema light di sini -->
                    <ul class="dropdown-menu dropdown-menu-end position-absolute" data-bs-theme="light">
                        <li>
                            <a class="dropdown-item" href="/">
                                <i data-feather="home"></i> Home
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="/logout" method="post">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i data-feather="log-out"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>

                </li>
            </ul>
        </div>
    </header>
