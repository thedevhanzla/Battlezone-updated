<!-- Bootstrap Icons Link (head tag me daalna na bhoolo) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: rgba(15, 25, 35, 0.9); backdrop-filter: blur(10px);">
    <div class="container">
        <a class="navbar-brand fs-3 fw-bold" href="#">
            <span class="text-primary">Battle</span>Zone
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">           
                    <a class="nav-link {{ request()->routeIs('UserSite.index') ? 'active' : '' }}" href="{{ route('UserSite.index') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('UserSite.about') ? 'active' : '' }}" href="{{ route('UserSite.about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('UserSite.tournaments') ? 'active' : '' }}" href="{{ route('UserSite.tournaments') }}">Tournaments</a>
                </li>

                <!-- Legal Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Legal</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('UserSite.privacy') }}">Privacy Policy</a></li>
                        <li><a class="dropdown-item" href="{{ route('UserSite.termsservices') }}">Terms of Services</a></li>
                        <li><a class="dropdown-item" href="{{ route('UserSite.refund') }}">Refund Policy</a></li>
                        <li><a class="dropdown-item" href="{{ route('UserSite.responsiblegaming') }}">Responsible Gaming</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('UserSite.contact') ? 'active' : '' }}" href="{{ route('UserSite.contact') }}">Contact</a>
                </li>

                <!-- If User is Logged In -->
                @auth
                <li class="nav-item dropdown ms-lg-3">
                    <a class="btn  rounded-pill px-4 d-flex align-items-center dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-2"></i> Account
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="accountDropdown" style="min-width: 250px;">
                        <li class="mb-2 px-2">
                            <div class="fw-bold text-primary">{{ Auth::user()->name }}</div>
                            <div class="small text-muted">UID: {{ Auth::user()->in_game_uid }}</div>
                            <div class="small text-muted">{{ Auth::user()->email }}</div>
                            <div class="d-flex justify-content-between align-items-center mt-2 balance-box">
                                <span class="fw-bold">Balance</span>
                                <span>{{ Auth::user()->balance ?? 0 }} <i class="bi bi-coin text-warning coin-spin"></i></span>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href=""><i class="bi bi-person me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href=""><i class="bi bi-gear me-2"></i> Settings</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endauth

                <!-- If User is Guest -->
                @guest
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-primary rounded-pill px-4" href="{{ route('register') }}">Register</a>
                </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>
