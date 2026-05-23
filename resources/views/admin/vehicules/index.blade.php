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
 
/* ── PAGE HEADER ── */
.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
 
.page-header h3{
    font-size:18px;
    font-weight:600;
    color:#0f172a;
}
 
.btn-primary{
    display:inline-flex;
    align-items:center;
    gap:7px;
    background:#3b82f6;
    color:white;
    padding:9px 18px;
    border-radius:9px;
    font-size:13.5px;
    font-weight:500;
    text-decoration:none;
    border:none;
    cursor:pointer;
    transition:background .15s;
}
 
.btn-primary:hover{background:#2563eb}
.btn-primary i{font-size:16px}
 
/* ── SEARCH ── */
.search-wrap{
    display:flex;
    align-items:center;
    gap:10px;
    background:white;
    border:0.5px solid #e2e8f0;
    border-radius:10px;
    padding:9px 14px;
    margin-bottom:18px;
    max-width:380px;
}
 
.search-wrap i{font-size:18px;color:#94a3b8}
 
.search-wrap input{
    border:none;
    outline:none;
    font-size:13.5px;
    color:#0f172a;
    background:transparent;
    flex:1;
}
 
/* ── TABLE ── */
.table-section{
    background:white;
    border-radius:14px;
    border:1px solid #f1f5f9;
    box-shadow:0 1px 4px rgba(0,0,0,.04);
    overflow:hidden;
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
    padding:13px 18px;
    color:#0f172a;
    border-bottom:1px solid #f8fafc;
    vertical-align:middle;
}
 
tr:last-child td{border-bottom:none}
tr:hover td{background:#f8fafc}
 
/* car image placeholder */
.car-thumb{
    width:54px;
    height:36px;
    border-radius:7px;
    object-fit:cover;
    border:1px solid #e2e8f0;
}
 
.car-thumb-icon{
    width:54px;
    height:36px;
    border-radius:7px;
    background:#f1f5f9;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    color:#94a3b8;
}
 
/* brand+model */
.car-brand{font-weight:600;font-size:13px;color:#0f172a}
.car-model{font-size:11px;color:#94a3b8;margin-top:2px}
 
/* type badge */
.type-badge{
    display:inline-flex;
    align-items:center;
    gap:4px;
    padding:4px 10px;
    border-radius:20px;
    font-size:11.5px;
    font-weight:500;
}
 
/* dispo badge */
.dispo{
    display:inline-flex;
    align-items:center;
    gap:5px;
    font-size:12px;
    font-weight:500;
}
 
.dispo .dot{
    width:7px;
    height:7px;
    border-radius:50%;
}
 
.dispo.libre{color:#16a34a}
.dispo.libre .dot{background:#22c55e}
.dispo.loue{color:#dc2626}
.dispo.loue .dot{background:#ef4444}
 
/* prix */
.prix-cell{
    font-weight:500;
    font-size:13px;
    color:#0f172a;
}
 
.prix-sub{
    font-size:11px;
    color:#94a3b8;
    margin-top:1px;
}
 
/* action buttons */
.actions-cell{display:flex;gap:6px;align-items:center}
 
.btn-edit{
    display:inline-flex;
    align-items:center;
    gap:4px;
    background:#eff6ff;
    color:#1d4ed8;
    padding:5px 11px;
    border-radius:7px;
    font-size:12px;
    font-weight:500;
    text-decoration:none;
    border:none;
    cursor:pointer;
    transition:background .15s;
}
 
.btn-edit:hover{background:#dbeafe}
.btn-edit i{font-size:13px}
 
.btn-delete{
    display:inline-flex;
    align-items:center;
    gap:4px;
    background:#fef2f2;
    color:#dc2626;
    padding:5px 11px;
    border-radius:7px;
    font-size:12px;
    font-weight:500;
    border:none;
    cursor:pointer;
    transition:background .15s;
}
 
.btn-delete:hover{background:#fee2e2}
.btn-delete i{font-size:13px}
 
/* empty state */
.empty-state{
    text-align:center;
    padding:56px;
    color:#94a3b8;
}
 
.empty-state i{font-size:42px;display:block;margin-bottom:12px}
.empty-state p{font-size:14px}
 
/* alert */
.alert-success{
    background:#f0fdf4;
    border:1px solid #bbf7d0;
    color:#15803d;
    padding:12px 16px;
    border-radius:10px;
    margin-bottom:18px;
    font-size:13.5px;
    display:flex;
    align-items:center;
    gap:8px;
}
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
 
        <a href="#" class="nav-item"><i class="ti ti-calendar-event"></i>Réservations</a>
        <a href="#" class="nav-item"><i class="ti ti-users"></i>Clients</a>
        <a href="#" class="nav-item"><i class="ti ti-chart-bar"></i>Statistiques</a>
        <a href="#" class="nav-item"><i class="ti ti-settings"></i>Paramètres</a>
 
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
 
        @if(session('success'))
            <div class="alert-success">
                <i class="ti ti-circle-check" style="font-size:18px"></i>
                {{ session('success') }}
            </div>
        @endif
 
        <div class="page-header">
            <h3>Gestion des véhicules</h3>
            <a href="{{ route('admin.vehicules.create') }}" class="btn-primary">
                <i class="ti ti-plus"></i>Ajouter véhicule
            </a>
        </div>
 
        <div class="search-wrap">
            <i class="ti ti-search"></i>
            <input type="text" id="searchInput" placeholder="Rechercher par marque, modèle…">
        </div>
 
        <div class="table-section">
            <table id="vehiculesTable">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Marque / Modèle</th>
                        <th>Type</th>
                        <th>Disponibilité</th>
                        <th>Prix / jour</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
 
                @forelse($vehicules as $v)
                    <tr>
                        {{-- PHOTO --}}
                        <td>
                            @if($v->image)
                                <img src="{{ asset('images/'.$v->image) }}"
                                     class="car-thumb"
                                     alt="{{ $v->marque }} {{ $v->modele }}">
                            @else
                                <div class="car-thumb-icon">
                                    <i class="ti ti-car"></i>
                                </div>
                            @endif
                        </td>
 
                        {{-- MARQUE / MODELE --}}
                        <td>
                            <div class="car-brand">{{ $v->marque }}</div>
                            <div class="car-model">{{ $v->modele }}</div>
                        </td>
 
                        {{-- TYPE --}}
                        <td>
                            @php
                                $typeColors = [
                                    'suv'       => 'background:#f0fdf4;color:#15803d',
                                    'sedan'     => 'background:#eff6ff;color:#1d4ed8',
                                    'citadine'  => 'background:#fdf4ff;color:#7e22ce',
                                    'berline'   => 'background:#fff7ed;color:#c2410c',
                                    'break'     => 'background:#f0fdfa;color:#0f766e',
                                    'monospace' => 'background:#fefce8;color:#a16207',
                                ];
                                $typeKey = strtolower($v->type ?? '');
                                $typeStyle = $typeColors[$typeKey] ?? 'background:#f1f5f9;color:#475569';
                            @endphp
                            <span class="type-badge" style="{{ $typeStyle }}">
                                <i class="ti ti-tag" style="font-size:12px"></i>
                                {{ ucfirst($v->type ?? 'N/A') }}
                            </span>
                        </td>
 
                        {{-- DISPO --}}
                        <td>
                            @if($v->isCurrentlyAvailable())
                                <span class="dispo libre">
                                    <span class="dot"></span>Disponible
                                </span>
                            @else
                                <span class="dispo loue">
                                    <span class="dot"></span>En location
                                </span>
                            @endif
                        </td>
 
                        {{-- PRIX --}}
                        <td>
                            <div class="prix-cell">{{ $v->prix_min }} – {{ $v->prix_max }} MAD</div>
                            <div class="prix-sub">par jour</div>
                        </td>
 
                        {{-- ACTIONS --}}
                        <td>
                            <div class="actions-cell">
                                <a href="{{ route('admin.vehicules.edit', $v->id_vehicule) }}"
                                   class="btn-edit">
                                    <i class="ti ti-edit"></i>Modifier
                                </a>
 
                                <form action="{{ route('admin.vehicules.destroy', $v->id_vehicule) }}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Supprimer ce véhicule ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">
                                        <i class="ti ti-trash"></i>Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="ti ti-car-off"></i>
                                <p>Aucun véhicule enregistré</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
 
                </tbody>
            </table>
        </div>
 
    </div>
</div>
 
<script>
document.getElementById('searchInput').addEventListener('input', function(){
    const q = this.value.toLowerCase();
    document.querySelectorAll('#vehiculesTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
 
@endsection