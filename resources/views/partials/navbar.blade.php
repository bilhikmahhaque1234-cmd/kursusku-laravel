<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <!-- Logo & Nama Aplikasi -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="/">
            <img src="{{ asset('images/logo.jpg') }}" 
                 alt="Logo KursusKu" 
                 width="36" 
                 height="36" 
                 style="object-fit: cover; border-radius: 50%; display: inline-block;">
            <span class="fw-bold">KursusKu</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuUtama"
                aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Beranda</a>
                </li>

                {{-- Menu untuk Visitor (Belum Login) --}}
                @guest
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('courses*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Course</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pendaftaran*') ? 'active' : '' }}"
                           href="{{ route('pendaftaran') }}">Pendaftaran</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-light btn-sm fw-bold px-3" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>
                @endguest

                {{-- Menu untuk Staff (Admin & Operator) --}}
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('courses*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Course</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('participants*') ? 'active' : '' }}" href="{{ route('participants.index') }}">Participant</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('enrollments*') ? 'active' : '' }}" href="{{ route('enrollments.index') }}">Enrollment</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pendaftaran*') ? 'active' : '' }}" href="{{ route('pendaftaran') }}">Pendaftaran</a>
                    </li>

                    {{-- Menu Akun Staff hanya tampil untuk Admin --}}
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('staff*') ? 'active' : '' }}" href="{{ route('staff.index') }}">Akun Staff</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('audit-logs*') ? 'active' : '' }}" href="{{ route('audit.index') }}">Audit Log</a>
                        </li>
                    @endif

                    {{-- Dropdown Profil & Logout --}}
                    <li class="nav-item dropdown ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-light btn-sm dropdown-toggle fw-semibold d-inline-flex align-items-center gap-2"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="badge bg-success rounded-circle">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <span class="dropdown-item-text small text-muted">
                                    Role: <strong>{{ ucfirst(auth()->user()->role) }}</strong>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard & Profil</a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger fw-semibold">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>