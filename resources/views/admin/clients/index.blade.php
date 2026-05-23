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

/* PAGE HEADER */
.page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
.page-header h3{font-size:18px;font-weight:600;color:#0f172a}

/* SEARCH */
.search-wrap{display:flex;align-items:center;gap:10px;background:white;border:0.5px solid #e2e8f0;border-radius:10px;padding:9px 14px;margin-bottom:18px;max-width:400px}
.search-wrap i{font-size:18px;color:#94a3b8}
.search-wrap input{border:none;outline:none;font-size:13.5px;color:#0f172a;background:transparent;flex:1}

/* STATS ROW */
.stats-mini{display:flex;gap:14px;margin-bottom:22px}
.stat-mini{background:white;border-radius:10px;padding:14px 18px;border:0.5px solid #f1f5f9;display:flex;align-items:center;gap:12px;flex:1}
.stat-mini-icon{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:18px}
.stat-mini-label{font-size:12px;color:#64748b}
.stat-mini-value{font-size:20px;font-weight:600;color:#0f172a}

/* TABLE */
.table-section{background:white;border-radius:14px;border:1px solid #f1f5f9;box-shadow:0 1px 4px rgba(0,0,0,.04);overflow:hidden}
table{width:100%;border-collapse:collapse;font-size:13px}
thead tr{background:#f8fafc}
th{padding:11px 18px;text-align:left;font-weight:600;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #f1f5f9}
td{padding:13px 18px;color:#0f172a;border-bottom:1px solid #f8fafc;vertical-align:middle}
tr:last-child td{border-bottom:none}
tr:hover td{background:#f8fafc}

/* AVATAR */
.client-cell{display:flex;align-items:center;gap:10px}
.mini-avatar{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;flex-shrink:0;background:#eff6ff;color:#1d4ed8}
.client-name{font-weight:600;font-size:13px;color:#0f172a}
.client-email{font-size:11px;color:#94a3b8;margin-top:2px}

/* BADGES */
.cin-badge{background:#f1f5f9;color:#475569;padding:3px 9px;border-radius:6px;font-size:11.5px;font-weight:500;font-family:monospace}
.res-count{display:inline-flex;align-items:center;gap:4px;background:#eff6ff;color:#1d4ed8;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:500}

/* ACTIONS */
.btn-voir{display:inline-flex;align-items:center;gap:5px;background:#0f172a;color:white;padding:6px 14px;border-radius:8px;font-size:12.5px;font-weight:500;text-decoration:none;transition:background .15s}
.btn-voir:hover{background:#1e293b}
.btn-voir i{font-size:14px}

/* EMPTY */
.empty-state{text-align:center;padding:56px;color:#94a3b8}
.empty-state i{font-size:42px;display:block;margin-bottom:12px}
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
            <h2>Clients</h2>
            <div class="topbar-right">
                <i class="ti ti-bell"></i>
                <div class="avatar-admin">AD</div>
            </div>
        </div>

        <!-- STATS MINI -->
        <div class="stats-mini">
            <div class="stat-mini">
                <div class="stat-mini-icon" style="background:#eff6ff;color:#3b82f6"><i class="ti ti-users"></i></div>
                <div>
                    <div class="stat-mini-label">Total clients</div>
                    <div class="stat-mini-value">{{ $clients->total() }}</div>
                </div>
            </div>
            <div class="stat-mini">
                <div class="stat-mini-icon" style="background:#f0fdf4;color:#16a34a"><i class="ti ti-user-check"></i></div>
                <div>
                    <div class="stat-mini-label">Avec réservations</div>
                    <div class="stat-mini-value">{{ $clients->filter(fn($c) => $c->reservations_count > 0)->count() }}</div>
                </div>
            </div>
            <div class="stat-mini">
                <div class="stat-mini-icon" style="background:#fdf4ff;color:#7e22ce"><i class="ti ti-user-plus"></i></div>
                <div>
                    <div class="stat-mini-label">Nouveaux ce mois</div>
                    <div class="stat-mini-value">{{ $newThisMonth }}</div>
                </div>
            </div>
        </div>

        <!-- SEARCH -->
        <div class="search-wrap">
            <i class="ti ti-search"></i>
            <input type="text" id="searchInput" placeholder="Rechercher par nom, email, CIN…">
        </div>

        <!-- TABLE -->
        <div class="table-section">
            <table id="clientsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Téléphone</th>
                        <th>CIN</th>
                        <th>Ville</th>
                        <th>Réservations</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($clients as $client)
                    <tr>
                        <td style="color:#94a3b8;font-weight:600">{{ $client->id_client }}</td>
                        <td>
                            <div class="client-cell">
                                <div class="mini-avatar">
                                    {{ strtoupper(substr($client->prenom ?? 'N', 0, 1)) }}{{ strtoupper(substr($client->nom ?? 'A', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="client-name">{{ $client->prenom }} {{ $client->nom }}</div>
                                    <div class="client-email">{{ $client->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $client->telephone ?? '—' }}</td>
                        <td><span class="cin-badge">{{ $client->cin ?? '—' }}</span></td>
                        <td style="color:#64748b">{{ $client->adresse ?? '—' }}</td>
                        <td>
                            <span class="res-count">
                                <i class="ti ti-calendar-check" style="font-size:13px"></i>
                                {{ $client->reservations_count }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.clients.show', $client->id_client) }}" class="btn-voir">
                                <i class="ti ti-eye"></i>Voir profil
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="ti ti-users-off"></i>
                                <p>Aucun client enregistré</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($clients->hasPages())
        <div style="margin-top:16px;display:flex;justify-content:center">
            {{ $clients->links() }}
        </div>
        @endif

    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('input', function(){
    const q = this.value.toLowerCase();
    document.querySelectorAll('#clientsTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>

@endsection
