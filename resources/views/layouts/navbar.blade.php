{{-- Barre supérieure --}}
<div style="background:#0e0e0e; border-bottom:1px solid #1c1c1c; padding:6px 2rem; display:flex; align-items:center; justify-content:space-between;">
    <div style="display:flex; align-items:center; gap:1.5rem;">
        <span style="color:#666; font-size:11.5px; display:flex; align-items:center; gap:6px;">
            <i class="bi bi-telephone-fill" style="color:#c0392b; font-size:12px;"></i>
            +212 0771 873 328
        </span>
        <span style="color:#666; font-size:11.5px; display:flex; align-items:center; gap:6px;">
            <i class="bi bi-envelope-fill" style="color:#c0392b; font-size:12px;"></i>
            Karimluxecar@gmail.com
        </span>
        <span style="color:#666; font-size:11.5px; display:flex; align-items:center; gap:6px;">
            <i class="bi bi-clock-fill" style="color:#c0392b; font-size:12px;"></i>
            Lun–Sam 8h–20h
        </span>
    </div>
</div>

{{-- Navbar principale --}}
<nav class="navbar navbar-expand-lg py-0" style="background:#0b0b0b; border-bottom:1px solid #1a1a1a; min-height:72px;">
    <div class="container-fluid px-4">

        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.jpeg') }}"
                 alt="Karim Luxe Car"
                 style="width:140px; height:60px; object-fit:contain;">
        </a>

        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav"
                style="filter:invert(1);">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link px-4 fw-semibold"
                       href="{{ url('/') }}"
                       style="color:{{ request()->is('/') ? '#e74c3c' : '#777' }};
                              height:72px; display:flex; align-items:center;
                              border-bottom: 2px solid {{ request()->is('/') ? '#c0392b' : 'transparent' }};
                              font-size:13px; letter-spacing:0.3px;">
                        Accueil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-4 fw-semibold"
                       href="{{ url('/vehicules') }}"
                       style="color:{{ request()->is('vehicules*') ? '#e74c3c' : '#777' }};
                              height:72px; display:flex; align-items:center;
                              border-bottom: 2px solid {{ request()->is('vehicules*') ? '#c0392b' : 'transparent' }};
                              font-size:13px; letter-spacing:0.3px;">
                        Véhicules
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-4 fw-semibold"
                       href="{{ url('/vehicules') }}"
                       style="color:{{ request()->is('reservation*') ? '#e74c3c' : '#777' }};
                              height:72px; display:flex; align-items:center;
                              border-bottom: 2px solid {{ request()->is('reservation*') ? '#c0392b' : 'transparent' }};
                              font-size:13px; letter-spacing:0.3px;">
                        Réservation
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-4 fw-semibold"
                       href="#contact"
                       style="color:#777; height:72px; display:flex; align-items:center;
                              border-bottom:2px solid transparent;
                              font-size:13px; letter-spacing:0.3px;">
                        Contact
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.login') }}"
                   style="background:transparent; color:#aaa; border:1px solid #2a2a2a;
                          padding:8px 16px; border-radius:6px; font-size:13px;
                          text-decoration:none;">
                    Connexion
                </a>
                <a href="{{ url('/vehicules') }}"
                   style="background:#c0392b; color:#fff; border:none;
                          padding:9px 22px; border-radius:6px; font-size:13px;
                          font-weight:600; letter-spacing:0.5px; text-decoration:none;
                          display:flex; align-items:center; gap:6px;">
                    <i class="bi bi-calendar-plus"></i> Réserver
                </a>
            </div>
        </div>

    </div>
</nav>
<div style="height:3px; background:#c0392b;"></div>