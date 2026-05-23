@extends('layouts.app')

@section('main')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

<style>
*{box-sizing:border-box;margin:0;padding:0}

body{
    background:#f1f5f9;
    font-family:'Segoe UI',sans-serif;
}

.admin-wrapper{
    display:flex;
    min-height:100vh;
}

/* ── SIDEBAR ── */
.sidebar{
    width:220px;
    background:#0f172a;
    padding:20px 16px;
    display:flex;
    flex-direction:column;
    gap:4px;
    flex-shrink:0;
    position:sticky;
    top:0;
    height:100vh;
}

.sidebar-logo{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 12px;
    margin-bottom:16px;
}

.logo-icon{
    width:36px;
    height:36px;
    background:#3b82f6;
    border-radius:8px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:18px;
}

.logo-text{
    font-size:15px;
    font-weight:600;
    color:white;
}

.nav-item{
    display:flex;
    align-items:center;
    gap:10px;
    padding:9px 12px;
    border-radius:8px;
    color:#94a3b8;
    font-size:13.5px;
    text-decoration:none;
    transition:background .15s,color .15s;
}

.nav-item:hover,
.nav-item.active{
    background:#1e293b;
    color:white;
}

.nav-item i{font-size:17px;width:18px}

.sidebar-spacer{flex:1}

.nav-item.logout{color:#f87171}
.nav-item.logout:hover{background:#1e293b;color:#fca5a5}

/* ── CONTENT ── */
.content{
    flex:1;
    padding:28px;
    overflow:auto;
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:28px;
}

.topbar h2{
    font-size:20px;
    font-weight:600;
    color:#0f172a;
}

.topbar-right{
    display:flex;
    align-items:center;
    gap:12px;
}

.topbar-right i{
    font-size:22px;
    color:#64748b;
    cursor:pointer;
}

.avatar{
    width:36px;
    height:36px;
    border-radius:50%;
    background:#3b82f6;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:14px;
    font-weight:600;
}

/* ── STAT CARDS ── */
.stats{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:16px;
    margin-bottom:28px;
}

.stat-card{
    background:white;
    border-radius:14px;
    padding:18px 16px;
    border:1px solid #f1f5f9;
    box-shadow:0 1px 4px rgba(0,0,0,.04);
    position:relative;
    overflow:hidden;
}

.stat-card::before{
    content:'';
    position:absolute;
    top:-18px;
    right:-18px;
    width:64px;
    height:64px;
    border-radius:50%;
    opacity:.08;
}

.stat-card.blue::before  {background:#3b82f6}
.stat-card.violet::before{background:#8b5cf6}
.stat-card.teal::before  {background:#14b8a6}
.stat-card.amber::before {background:#f59e0b}
.stat-card.green::before {background:#22c55e}

.stat-icon{
    width:40px;
    height:40px;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:14px;
    font-size:20px;
}

.stat-card.blue  .stat-icon{background:#eff6ff;color:#3b82f6}
.stat-card.violet .stat-icon{background:#f5f3ff;color:#8b5cf6}
.stat-card.teal  .stat-icon{background:#f0fdfa;color:#14b8a6}
.stat-card.amber .stat-icon{background:#fffbeb;color:#f59e0b}
.stat-card.green .stat-icon{background:#f0fdf4;color:#22c55e}

.stat-label{
    font-size:12px;
    color:#64748b;
    margin-bottom:4px;
}

.stat-value{
    font-size:26px;
    font-weight:700;
    color:#0f172a;
    line-height:1;
}

.stat-trend{
    font-size:11px;
    margin-top:8px;
    display:flex;
    align-items:center;
    gap:3px;
    color:#64748b;
}

/* ── TABLE ── */
.table-section{
    background:white;
    border-radius:14px;
    border:1px solid #f1f5f9;
    box-shadow:0 1px 4px rgba(0,0,0,.04);
    overflow:hidden;
}

.table-header{
    padding:18px 22px;
    border-bottom:1px solid #f1f5f9;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.table-header h3{
    font-size:15px;
    font-weight:600;
    color:#0f172a;
}

.view-all{
    font-size:12.5px;
    color:#3b82f6;
    display:flex;
    align-items:center;
    gap:4px;
    cursor:pointer;
    text-decoration:none;
}

table{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}

thead tr{background:#f8fafc}

th{
    padding:11px 18px;
    text-align:left;
    font-weight:600;
    color:#64748b;
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:.05em;
    border-bottom:1px solid #f1f5f9;
}

td{
    padding:12px 18px;
    color:#0f172a;
    border-bottom:1px solid #f8fafc;
    vertical-align:middle;
}

tr:last-child td{border-bottom:none}
tr:hover td{background:#f8fafc}

/* CLIENT CELL */
.client-link{
    text-decoration:none;
    display:flex;
    align-items:center;
    gap:10px;
}

.client-link:hover .client-name{
    color:#3b82f6;
    text-decoration:underline;
}

.mini-avatar{
    width:32px;
    height:32px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:11px;
    font-weight:600;
    flex-shrink:0;
    background:#eff6ff;
    color:#3b82f6;
}

.client-name{
    font-weight:500;
    font-size:13px;
    color:#0f172a;
    transition:color .15s;
}

.client-addr{
    font-size:11px;
    color:#94a3b8;
    margin-top:1px;
}

/* CAR CELL */
.car-cell{
    display:flex;
    align-items:center;
    gap:6px;
}

.car-cell i{font-size:15px;color:#3b82f6}

/* STATUS */
.status{
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:4px 10px;
    border-radius:20px;
    font-size:11.5px;
    font-weight:500;
    white-space:nowrap;
}

.status .dot{
    width:6px;
    height:6px;
    border-radius:50%;
    flex-shrink:0;
}

.status.confirmed {background:#f0fdf4;color:#16a34a}
.status.confirmed .dot{background:#22c55e}
.status.pending   {background:#fffbeb;color:#d97706}
.status.pending .dot{background:#f59e0b}
.status.cancelled {background:#fef2f2;color:#dc2626}
.status.cancelled .dot{background:#ef4444}

/* EMPTY */
.empty-state{
    text-align:center;
    padding:48px;
    color:#94a3b8;
}

.empty-state i{font-size:36px;display:block;margin-bottom:10px}
</style>

<div class="admin-wrapper">

    {{-- ── SIDEBAR ── --}}
    <div class="sidebar">

        <div class="sidebar-logo">
            <div class="logo-icon"><i class="ti ti-car"></i></div>
            <span class="logo-text">Car Admin</span>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="ti ti-layout-dashboard"></i>Dashboard
        </a>

        <a href="{{ route('admin.vehicules.index') }}"
           class="nav-item {{ request()->routeIs('admin.vehicules.*') ? 'active' : '' }}">
            <i class="ti ti-car-garage"></i>Véhicules
        </a>

        <a href="#" class="nav-item">
            <i class="ti ti-calendar-event"></i>Réservations
        </a>

        <a href="{{ route('admin.clients.index') }}"
           class="nav-item {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
            <i class="ti ti-users"></i>Clients
        </a>

        <a href="#" class="nav-item">
            <i class="ti ti-chart-bar"></i>Statistiques
        </a>

        <a href="#" class="nav-item">
            <i class="ti ti-settings"></i>Paramètres
        </a>

        <div class="sidebar-spacer"></div>

        <a href="{{ route('admin.logout') }}" class="nav-item logout">
            <i class="ti ti-logout"></i>Déconnexion
        </a>

    </div>

    {{-- ── CONTENT ── --}}
    <div class="content">

        <div class="topbar">
            <h2>Tableau de bord</h2>
            <div class="topbar-right">
                <i class="ti ti-bell"></i>
                <div class="avatar">AD</div>
            </div>
        </div>

        {{-- STAT CARDS --}}
        <div class="stats">

            <div class="stat-card blue">
                <div class="stat-icon"><i class="ti ti-car"></i></div>
                <div class="stat-label">Véhicules</div>
                <div class="stat-value">{{ $vehicules }}</div>
                <div class="stat-trend">
                    <i class="ti ti-steering-wheel" style="font-size:12px"></i>Parc total
                </div>
            </div>

            <div class="stat-card violet">
                <div class="stat-icon"><i class="ti ti-calendar-check"></i></div>
                <div class="stat-label">Réservations</div>
                <div class="stat-value">{{ $reservations }}</div>
                <div class="stat-trend">
                    <i class="ti ti-trending-up" style="font-size:12px;color:#22c55e"></i>Ce mois
                </div>
            </div>

            <div class="stat-card teal">
                <div class="stat-icon"><i class="ti ti-users"></i></div>
                <div class="stat-label">Clients</div>
                <div class="stat-value">{{ $clients }}</div>
                <div class="stat-trend">
                    <i class="ti ti-trending-up" style="font-size:12px;color:#22c55e"></i>Inscrits
                </div>
            </div>

            <div class="stat-card amber">
                <div class="stat-icon"><i class="ti ti-clock-pause"></i></div>
                <div class="stat-label">Réservés</div>
                <div class="stat-value">{{ $vehiculesReserves }}</div>
                <div class="stat-trend">
                    <i class="ti ti-point" style="font-size:12px;color:#f59e0b"></i>En location
                </div>
            </div>

            <div class="stat-card green">
                <div class="stat-icon"><i class="ti ti-circle-check"></i></div>
                <div class="stat-label">Disponibles</div>
                <div class="stat-value">{{ $vehiculesDisponibles }}</div>
                <div class="stat-trend">
                    <i class="ti ti-trending-up" style="font-size:12px;color:#22c55e"></i>Libres
                </div>
            </div>

        </div>

        {{-- TABLE --}}
        <div class="table-section">

            <div class="table-header">
                <h3>Dernières réservations</h3>
                <a href="{{ route('admin.clients.index') }}" class="view-all">
                    Voir tous les clients <i class="ti ti-arrow-right" style="font-size:12px"></i>
                </a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Véhicule</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>

                @forelse($latestReservations as $res)
                    <tr>
                        <td style="color:#94a3b8;font-weight:600">#{{ $res->id_reservation }}</td>

                        {{-- CLIENT CLIQUABLE --}}
                        <td>
                            @if($res->client)
                                <a href="{{ route('admin.clients.show', $res->client->id_client) }}"
                                   class="client-link">
                                    <div class="mini-avatar">
                                        {{ strtoupper(substr($res->client->prenom ?? 'N', 0, 1)) }}{{ strtoupper(substr($res->client->nom ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="client-name">
                                            {{ $res->client->nom }} {{ $res->client->prenom }}
                                        </div>
                                        @if($res->client->adresse)
                                            <div class="client-addr">{{ $res->client->adresse }}</div>
                                        @endif
                                    </div>
                                </a>
                            @else
                                <span style="color:#94a3b8">N/A</span>
                            @endif
                        </td>

                        <td style="color:#64748b">{{ $res->client->email ?? 'N/A' }}</td>
                        <td>{{ $res->client->telephone ?? 'N/A' }}</td>

                        <td>
                            <div class="car-cell">
                                <i class="ti ti-car"></i>
                                {{ $res->vehicule->marque ?? '' }} {{ $res->vehicule->modele ?? '' }}
                            </div>
                        </td>

                        <td style="color:#64748b">{{ $res->date_debut }}</td>
                        <td style="color:#64748b">{{ $res->date_fin }}</td>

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
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="ti ti-calendar-off"></i>
                                Aucune réservation pour le moment
                            </div>
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
