@extends('layouts.app')

@section('main')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#f1f5f9;font-family:'Segoe UI',sans-serif}

.admin-wrapper{display:flex;min-height:100vh}

/* SIDEBAR */
.sidebar{width:220px;background:#0f172a;padding:20px 16px;display:flex;flex-direction:column;gap:4px;flex-shrink:0;position:sticky;top:0;height:100vh}
.sidebar-logo{display:flex;align-items:center;gap:10px;padding:10px 12px;margin-bottom:16px}
.logo-icon{width:36px;height:36px;background:#3b82f6;border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;font-size:18px}
.logo-text{font-size:15px;font-weight:600;color:white}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;color:#94a3b8;font-size:13.5px;text-decoration:none;transition:background .15s,color .15s}
.nav-item:hover,.nav-item.active{background:#1e293b;color:white}
.nav-item i{font-size:17px;width:18px}
.sidebar-spacer{flex:1}
.nav-item.logout{color:#f87171}
.nav-item.logout:hover{background:#1e293b;color:#fca5a5}

/* CONTENT */
.content{flex:1;padding:28px;overflow:auto}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
.topbar h2{font-size:20px;font-weight:600;color:#0f172a}
.topbar-right{display:flex;align-items:center;gap:12px}
.topbar-right i{font-size:22px;color:#64748b;cursor:pointer}
.avatar-admin{width:36px;height:36px;border-radius:50%;background:#3b82f6;display:flex;align-items:center;justify-content:center;color:white;font-size:14px;font-weight:600}

/* BREADCRUMB */
.breadcrumb{display:flex;align-items:center;gap:6px;font-size:13px;color:#94a3b8;margin-bottom:20px}
.breadcrumb a{color:#64748b;text-decoration:none}
.breadcrumb a:hover{color:#3b82f6}
.breadcrumb i{font-size:14px}

/* LAYOUT */
.profile-layout{display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:start}

/* CARDS */
.card{background:white;border-radius:14px;border:1px solid #f1f5f9;box-shadow:0 1px 4px rgba(0,0,0,.04);overflow:hidden;margin-bottom:16px}
.card-header{padding:18px 22px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:10px}
.card-header h3{font-size:14px;font-weight:600;color:#0f172a}
.card-header i{font-size:18px;color:#64748b}
.card-body{padding:20px 22px}

/* PROFILE HERO */
.profile-hero{background:white;border-radius:14px;border:1px solid #f1f5f9;box-shadow:0 1px 4px rgba(0,0,0,.04);padding:28px 22px;text-align:center;margin-bottom:16px}
.hero-avatar{width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#1d4ed8);display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;color:white;margin:0 auto 14px}
.hero-name{font-size:18px;font-weight:700;color:#0f172a;margin-bottom:4px}
.hero-email{font-size:13px;color:#64748b;margin-bottom:14px}
.hero-badges{display:flex;justify-content:center;gap:8px;flex-wrap:wrap}
.hero-badge{display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:20px;font-size:11.5px;font-weight:500}
.hero-badge.blue{background:#eff6ff;color:#1d4ed8}
.hero-badge.green{background:#f0fdf4;color:#16a34a}
.hero-badge.purple{background:#fdf4ff;color:#7e22ce}

/* INFO ROWS */
.info-row{display:flex;align-items:flex-start;gap:12px;padding:11px 0;border-bottom:1px solid #f8fafc}
.info-row:last-child{border-bottom:none}
.info-icon{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;margin-top:1px}
.info-label{font-size:11.5px;color:#94a3b8;margin-bottom:2px}
.info-value{font-size:13.5px;color:#0f172a;font-weight:500}

/* DOC PILL */
.doc-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:7px;font-size:12px;font-weight:500;margin-bottom:4px}
.doc-pill.valid{background:#f0fdf4;color:#16a34a}
.doc-pill.invalid{background:#fef2f2;color:#dc2626}
.doc-pill.na{background:#f1f5f9;color:#64748b}
.doc-pill i{font-size:13px}

/* STAT BOXES */
.stat-boxes{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:0}
.stat-box{background:#f8fafc;border-radius:10px;padding:14px;text-align:center}
.stat-box-value{font-size:22px;font-weight:700;color:#0f172a}
.stat-box-label{font-size:11px;color:#94a3b8;margin-top:3px}

/* TABLE */
.table-section{background:white;border-radius:14px;border:1px solid #f1f5f9;box-shadow:0 1px 4px rgba(0,0,0,.04);overflow:hidden}
.table-header-row{padding:18px 22px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:10px}
.table-header-row h3{font-size:14px;font-weight:600;color:#0f172a}
.table-header-row i{font-size:18px;color:#64748b}

table{width:100%;border-collapse:collapse;font-size:13px}
thead tr{background:#f8fafc}
th{padding:10px 16px;text-align:left;font-weight:600;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #f1f5f9}
td{padding:12px 16px;color:#0f172a;border-bottom:1px solid #f8fafc;vertical-align:middle}
tr:last-child td{border-bottom:none}
tr:hover td{background:#f8fafc}

/* STATUS */
.status{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:20px;font-size:11.5px;font-weight:500}
.status .dot{width:6px;height:6px;border-radius:50%}
.status.confirmed{background:#f0fdf4;color:#16a34a}.status.confirmed .dot{background:#22c55e}
.status.pending{background:#fffbeb;color:#d97706}.status.pending .dot{background:#f59e0b}
.status.cancelled{background:#fef2f2;color:#dc2626}.status.cancelled .dot{background:#ef4444}

/* CAR CELL */
.car-cell{display:flex;align-items:center;gap:6px}
.car-cell i{font-size:15px;color:#3b82f6}

/* BACK BTN */
.btn-back{display:inline-flex;align-items:center;gap:7px;background:white;color:#64748b;padding:8px 16px;border-radius:9px;font-size:13px;font-weight:500;text-decoration:none;border:1px solid #e2e8f0;margin-bottom:20px;transition:background .15s}
.btn-back:hover{background:#f8fafc}

/* EMPTY */
.empty-state{text-align:center;padding:40px;color:#94a3b8}
.empty-state i{font-size:36px;display:block;margin-bottom:10px}
</style>

<div class="admin-wrapper">

    <div class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon"><i class="ti ti-car"></i></div>
            <span class="logo-text">Car Admin</span>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="ti ti-layout-dashboard"></i>Dashboard
        </a>
        <a href="{{ route('admin.vehicules.index') }}" class="nav-item {{ request()->routeIs('admin.vehicules.*') ? 'active' : '' }}">
            <i class="ti ti-car-garage"></i>Véhicules
        </a>
        <a href="#" class="nav-item"><i class="ti ti-calendar-event"></i>Réservations</a>
        <a href="{{ route('admin.clients.index') }}" class="nav-item {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
            <i class="ti ti-users"></i>Clients
        </a>
        <a href="#" class="nav-item"><i class="ti ti-chart-bar"></i>Statistiques</a>
        <a href="#" class="nav-item"><i class="ti ti-settings"></i>Paramètres</a>
        <div class="sidebar-spacer"></div>
        <a href="{{ route('admin.logout') }}" class="nav-item logout">
            <i class="ti ti-logout"></i>Déconnexion
        </a>
    </div>

    <div class="content">

        <div class="topbar">
            <h2>Profil client</h2>
            <div class="topbar-right">
                <i class="ti ti-bell"></i>
                <div class="avatar-admin">AD</div>
            </div>
        </div>

        <!-- BREADCRUMB -->
        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <i class="ti ti-chevron-right"></i>
            <a href="{{ route('admin.clients.index') }}">Clients</a>
            <i class="ti ti-chevron-right"></i>
            <span>{{ $client->prenom }} {{ $client->nom }}</span>
        </div>

        <a href="{{ route('admin.clients.index') }}" class="btn-back">
            <i class="ti ti-arrow-left"></i>Retour aux clients
        </a>

        <div class="profile-layout">

            <!-- ── LEFT COLUMN ── -->
            <div>

                <!-- PROFILE HERO -->
                <div class="profile-hero">
                    <div class="hero-avatar">
                        {{ strtoupper(substr($client->prenom ?? 'N', 0, 1)) }}{{ strtoupper(substr($client->nom ?? 'A', 0, 1)) }}
                    </div>
                    <div class="hero-name">{{ $client->prenom }} {{ $client->nom }}</div>
                    <div class="hero-email">{{ $client->email }}</div>
                    <div class="hero-badges">
                        <span class="hero-badge blue">
                            <i class="ti ti-calendar-check" style="font-size:12px"></i>
                            {{ $client->reservations->count() }} réservation(s)
                        </span>
                        @if($client->reservations->where('statut','confirmée')->count() > 0)
                        <span class="hero-badge green">
                            <i class="ti ti-circle-check" style="font-size:12px"></i>
                            Client actif
                        </span>
                        @endif
                    </div>
                </div>

                <!-- STATS BOXES -->
                <div class="card">
                    <div class="card-header">
                        <i class="ti ti-chart-pie"></i>
                        <h3>Statistiques</h3>
                    </div>
                    <div class="card-body">
                        <div class="stat-boxes">
                            <div class="stat-box">
                                <div class="stat-box-value">{{ $client->reservations->count() }}</div>
                                <div class="stat-box-label">Total réservations</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-box-value" style="color:#16a34a">
                                    {{ $client->reservations->where('statut','confirmée')->count() }}
                                </div>
                                <div class="stat-box-label">Confirmées</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-box-value" style="color:#d97706">
                                    {{ $client->reservations->whereIn('statut',['en attente','pending'])->count() }}
                                </div>
                                <div class="stat-box-label">En attente</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-box-value" style="color:#dc2626">
                                    {{ $client->reservations->whereIn('statut',['annulée','cancelled'])->count() }}
                                </div>
                                <div class="stat-box-label">Annulées</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DOCUMENTS -->
                <div class="card">
                    <div class="card-header">
                        <i class="ti ti-file-certificate"></i>
                        <h3>Documents</h3>
                    </div>
                    <div class="card-body">

                        <div style="margin-bottom:12px">
                            <div class="info-label" style="margin-bottom:6px">CIN</div>
                            @if($client->cin)
                                <span class="doc-pill {{ $client->cin_valable ? 'valid' : 'invalid' }}">
                                    <i class="ti ti-{{ $client->cin_valable ? 'circle-check' : 'circle-x' }}"></i>
                                    {{ $client->cin }} — {{ $client->cin_valable ? 'Valable' : 'Expiré' }}
                                </span>
                            @else
                                <span class="doc-pill na"><i class="ti ti-minus"></i>Non renseigné</span>
                            @endif
                        </div>

                        <div style="margin-bottom:12px">
                            <div class="info-label" style="margin-bottom:6px">Permis de conduire</div>
                            @if($client->permis)
                                <span class="doc-pill {{ $client->permis_valable ? 'valid' : 'invalid' }}">
                                    <i class="ti ti-{{ $client->permis_valable ? 'circle-check' : 'circle-x' }}"></i>
                                    {{ $client->permis }} — {{ $client->permis_valable ? 'Valable' : 'Expiré' }}
                                </span>
                            @else
                                <span class="doc-pill na"><i class="ti ti-minus"></i>Non renseigné</span>
                            @endif
                        </div>

                        <div>
                            <div class="info-label" style="margin-bottom:6px">Passeport</div>
                            @if($client->passeport)
                                <span class="doc-pill valid">
                                    <i class="ti ti-circle-check"></i>
                                    {{ $client->passeport }}
                                </span>
                            @else
                                <span class="doc-pill na"><i class="ti ti-minus"></i>Non renseigné</span>
                            @endif
                        </div>

                    </div>
                </div>

            </div>

            <!-- ── RIGHT COLUMN ── -->
            <div>

                <!-- PERSONAL INFO -->
                <div class="card" style="margin-bottom:16px">
                    <div class="card-header">
                        <i class="ti ti-user-circle"></i>
                        <h3>Informations personnelles</h3>
                    </div>
                    <div class="card-body">

                        <div class="info-row">
                            <div class="info-icon" style="background:#eff6ff;color:#3b82f6">
                                <i class="ti ti-user"></i>
                            </div>
                            <div>
                                <div class="info-label">Nom complet</div>
                                <div class="info-value">{{ $client->prenom }} {{ $client->nom }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon" style="background:#f0fdf4;color:#16a34a">
                                <i class="ti ti-mail"></i>
                            </div>
                            <div>
                                <div class="info-label">Email</div>
                                <div class="info-value">{{ $client->email ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon" style="background:#fff7ed;color:#f59e0b">
                                <i class="ti ti-phone"></i>
                            </div>
                            <div>
                                <div class="info-label">Téléphone</div>
                                <div class="info-value">{{ $client->telephone ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon" style="background:#fdf4ff;color:#7e22ce">
                                <i class="ti ti-map-pin"></i>
                            </div>
                            <div>
                                <div class="info-label">Adresse</div>
                                <div class="info-value">{{ $client->adresse ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon" style="background:#f1f5f9;color:#475569">
                                <i class="ti ti-id-badge"></i>
                            </div>
                            <div>
                                <div class="info-label">CIN</div>
                                <div class="info-value" style="font-family:monospace">{{ $client->cin ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-icon" style="background:#f0fdfa;color:#0f766e">
                                <i class="ti ti-steering-wheel"></i>
                            </div>
                            <div>
                                <div class="info-label">N° Permis</div>
                                <div class="info-value" style="font-family:monospace">{{ $client->permis ?? '—' }}</div>
                            </div>
                        </div>

                        @if($client->passeport)
                        <div class="info-row">
                            <div class="info-icon" style="background:#fef2f2;color:#dc2626">
                                <i class="ti ti-passport"></i>
                            </div>
                            <div>
                                <div class="info-label">Passeport</div>
                                <div class="info-value" style="font-family:monospace">{{ $client->passeport }}</div>
                            </div>
                        </div>
                        @endif

                    </div>
                </div>

                <!-- RESERVATIONS HISTORY -->
                <div class="table-section">
                    <div class="table-header-row">
                        <i class="ti ti-history"></i>
                        <h3>Historique des réservations</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Véhicule</th>
                                <th>Début</th>
                                <th>Fin</th>
                                <th>Durée</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($client->reservations as $res)
                            <tr>
                                <td style="color:#94a3b8;font-weight:600">#{{ $res->id_reservation }}</td>
                                <td>
                                    <div class="car-cell">
                                        <i class="ti ti-car"></i>
                                        {{ $res->vehicule->marque ?? '?' }} {{ $res->vehicule->modele ?? '' }}
                                    </div>
                                </td>
                                <td style="color:#64748b">{{ \Carbon\Carbon::parse($res->date_debut)->format('d/m/Y') }}</td>
                                <td style="color:#64748b">{{ \Carbon\Carbon::parse($res->date_fin)->format('d/m/Y') }}</td>
                                <td>
                                    @php
                                        $jours = \Carbon\Carbon::parse($res->date_debut)->diffInDays(\Carbon\Carbon::parse($res->date_fin));
                                    @endphp
                                    <span style="font-weight:500">{{ $jours }} j</span>
                                </td>
                                <td>
                                    @php $s = strtolower($res->statut ?? '') @endphp
                                    @if(in_array($s, ['confirmée','confirmee','confirmed']))
                                        <span class="status confirmed"><span class="dot"></span>Confirmée</span>
                                    @elseif(in_array($s, ['annulée','annulee','cancelled','canceled']))
                                        <span class="status cancelled"><span class="dot"></span>Annulée</span>
                                    @else
                                        <span class="status pending"><span class="dot"></span>En attente</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="ti ti-calendar-off"></i>
                                        <p>Aucune réservation</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
