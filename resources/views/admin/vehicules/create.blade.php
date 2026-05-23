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
 
.logo-text{font-size:15px;font-weight:600;color:white}
 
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
.nav-item.active{background:#1e293b;color:white}
.nav-item i{font-size:17px;width:18px}
.sidebar-spacer{flex:1}
.nav-item.logout{color:#f87171}
.nav-item.logout:hover{background:#1e293b;color:#fca5a5}
 
/* ── CONTENT ── */
.content{flex:1;padding:28px;overflow:auto}
 
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:28px;
}
 
.topbar h2{font-size:20px;font-weight:600;color:#0f172a}
 
.topbar-right{display:flex;align-items:center;gap:12px}
.topbar-right i{font-size:22px;color:#64748b;cursor:pointer}
 
.avatar{
    width:36px;height:36px;border-radius:50%;
    background:#3b82f6;display:flex;align-items:center;
    justify-content:center;color:white;font-size:14px;font-weight:600;
}
 
/* ── BREADCRUMB ── */
.breadcrumb{
    display:flex;
    align-items:center;
    gap:6px;
    font-size:13px;
    color:#94a3b8;
    margin-bottom:20px;
}
 
.breadcrumb a{color:#64748b;text-decoration:none}
.breadcrumb a:hover{color:#3b82f6}
.breadcrumb i{font-size:14px}
 
/* ── FORM CARD ── */
.form-card{
    background:white;
    border-radius:14px;
    border:1px solid #f1f5f9;
    box-shadow:0 1px 4px rgba(0,0,0,.04);
    overflow:hidden;
    max-width:680px;
}
 
.form-card-header{
    padding:20px 28px;
    border-bottom:1px solid #f1f5f9;
    display:flex;
    align-items:center;
    gap:12px;
}
 
.form-card-header .header-icon{
    width:40px;
    height:40px;
    background:#eff6ff;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    color:#3b82f6;
}
 
.form-card-header h3{font-size:16px;font-weight:600;color:#0f172a}
.form-card-header p{font-size:12.5px;color:#94a3b8;margin-top:2px}
 
.form-body{padding:28px}
 
/* ── FORM GRID ── */
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
    margin-bottom:18px;
}
 
.form-group{display:flex;flex-direction:column;gap:6px}
.form-group.full{grid-column:1/-1}
 
label{
    font-size:12.5px;
    font-weight:600;
    color:#374151;
    display:flex;
    align-items:center;
    gap:5px;
}
 
label i{font-size:14px;color:#3b82f6}
 
.input-wrap{position:relative}
 
.input-wrap i.input-icon{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    font-size:16px;
    color:#94a3b8;
    pointer-events:none;
}
 
input[type="text"],
input[type="number"],
select,
textarea{
    width:100%;
    border:1px solid #e2e8f0;
    border-radius:9px;
    padding:10px 14px;
    font-size:13.5px;
    color:#0f172a;
    background:white;
    outline:none;
    transition:border-color .15s,box-shadow .15s;
    font-family:inherit;
}
 
input[type="text"]:focus,
input[type="number"]:focus,
select:focus,
textarea:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 3px rgba(59,130,246,.1);
}
 
input.with-icon,
select.with-icon{padding-left:38px}
 
/* ── FILE UPLOAD ── */
.file-upload-area{
    border:2px dashed #e2e8f0;
    border-radius:12px;
    padding:28px;
    text-align:center;
    cursor:pointer;
    transition:border-color .15s,background .15s;
    position:relative;
}
 
.file-upload-area:hover{
    border-color:#3b82f6;
    background:#f8faff;
}
 
.file-upload-area input[type="file"]{
    position:absolute;
    inset:0;
    opacity:0;
    cursor:pointer;
    width:100%;
    height:100%;
}
 
.file-upload-icon{
    font-size:32px;
    color:#94a3b8;
    display:block;
    margin-bottom:8px;
}
 
.file-upload-text{
    font-size:13.5px;
    color:#64748b;
    margin-bottom:4px;
}
 
.file-upload-hint{font-size:12px;color:#94a3b8}
 
#imagePreview{
    max-width:100%;
    max-height:180px;
    border-radius:9px;
    margin-top:12px;
    display:none;
    object-fit:cover;
}
 
/* ── ERRORS ── */
.error-msg{
    font-size:12px;
    color:#dc2626;
    display:flex;
    align-items:center;
    gap:4px;
    margin-top:2px;
}
 
.error-msg i{font-size:13px}
 
/* ── FORM FOOTER ── */
.form-footer{
    padding:20px 28px;
    border-top:1px solid #f1f5f9;
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:10px;
}
 
.btn-cancel{
    display:inline-flex;
    align-items:center;
    gap:7px;
    background:white;
    color:#64748b;
    padding:9px 18px;
    border-radius:9px;
    font-size:13.5px;
    font-weight:500;
    text-decoration:none;
    border:1px solid #e2e8f0;
    cursor:pointer;
    transition:background .15s;
}
 
.btn-cancel:hover{background:#f8fafc}
.btn-cancel i{font-size:16px}
 
.btn-submit{
    display:inline-flex;
    align-items:center;
    gap:7px;
    background:#3b82f6;
    color:white;
    padding:9px 22px;
    border-radius:9px;
    font-size:13.5px;
    font-weight:500;
    border:none;
    cursor:pointer;
    transition:background .15s;
}
 
.btn-submit:hover{background:#2563eb}
.btn-submit i{font-size:16px}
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
 
        {{-- BREADCRUMB --}}
        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <i class="ti ti-chevron-right"></i>
            <a href="{{ route('admin.vehicules.index') }}">Véhicules</a>
            <i class="ti ti-chevron-right"></i>
            <span>Ajouter</span>
        </div>
 
        {{-- FORM CARD --}}
        <div class="form-card">
 
            <div class="form-card-header">
                <div class="header-icon">
                    <i class="ti ti-car-garage"></i>
                </div>
                <div>
                    <h3>Ajouter un véhicule</h3>
                    <p>Remplissez les informations du nouveau véhicule</p>
                </div>
            </div>
 
            <form method="POST"
                  action="{{ route('admin.vehicules.store') }}"
                  enctype="multipart/form-data">
                @csrf
 
                <div class="form-body">
 
                    <div class="form-grid">
 
                        {{-- MARQUE --}}
                        <div class="form-group">
                            <label><i class="ti ti-brand-speedtest"></i>Marque</label>
                            <div class="input-wrap">
                                <i class="ti ti-car input-icon"></i>
                                <input type="text"
                                       name="marque"
                                       class="with-icon"
                                       placeholder="Ex: Toyota, Dacia…"
                                       value="{{ old('marque') }}">
                            </div>
                            @error('marque')
                                <span class="error-msg">
                                    <i class="ti ti-alert-circle"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>
 
                        {{-- MODELE --}}
                        <div class="form-group">
                            <label><i class="ti ti-template"></i>Modèle</label>
                            <div class="input-wrap">
                                <i class="ti ti-id-badge input-icon"></i>
                                <input type="text"
                                       name="modele"
                                       class="with-icon"
                                       placeholder="Ex: Corolla, Duster…"
                                       value="{{ old('modele') }}">
                            </div>
                            @error('modele')
                                <span class="error-msg">
                                    <i class="ti ti-alert-circle"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>
 
                        {{-- TYPE --}}
                        <div class="form-group">
                            <label><i class="ti ti-tag"></i>Type de véhicule</label>
                            <div class="input-wrap">
                                <i class="ti ti-category input-icon"></i>
                                <select name="type" class="with-icon">
                                    <option value="">Sélectionner…</option>
                                    @foreach(['Sedan','SUV','Citadine','Berline','Break','Monospace'] as $t)
                                        <option value="{{ $t }}" {{ old('type') == $t ? 'selected' : '' }}>
                                            {{ $t }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('type')
                                <span class="error-msg">
                                    <i class="ti ti-alert-circle"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>
 
                        {{-- PRIX MIN --}}
                        <div class="form-group">
                            <label><i class="ti ti-coin"></i>Prix minimum (MAD/jour)</label>
                            <div class="input-wrap">
                                <i class="ti ti-currency-dirham input-icon"></i>
                                <input type="number"
                                       name="prix_min"
                                       class="with-icon"
                                       placeholder="Ex: 300"
                                       min="0"
                                       value="{{ old('prix_min') }}">
                            </div>
                            @error('prix_min')
                                <span class="error-msg">
                                    <i class="ti ti-alert-circle"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>
 
                        {{-- PRIX MAX --}}
                        <div class="form-group">
                            <label><i class="ti ti-coins"></i>Prix maximum (MAD/jour)</label>
                            <div class="input-wrap">
                                <i class="ti ti-currency-dirham input-icon"></i>
                                <input type="number"
                                       name="prix_max"
                                       class="with-icon"
                                       placeholder="Ex: 500"
                                       min="0"
                                       value="{{ old('prix_max') }}">
                            </div>
                            @error('prix_max')
                                <span class="error-msg">
                                    <i class="ti ti-alert-circle"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>
 
                        {{-- IMAGE --}}
                        <div class="form-group full">
                            <label><i class="ti ti-photo"></i>Photo du véhicule</label>
                            <div class="file-upload-area" id="dropZone">
                                <input type="file"
                                       name="image"
                                       id="imageInput"
                                       accept="image/*">
                                <i class="ti ti-cloud-upload file-upload-icon"></i>
                                <div class="file-upload-text">
                                    Cliquez ou glissez une image ici
                                </div>
                                <div class="file-upload-hint">PNG, JPG, WEBP — max 2 MB</div>
                                <img id="imagePreview" alt="Aperçu">
                            </div>
                            @error('image')
                                <span class="error-msg">
                                    <i class="ti ti-alert-circle"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>
 
                    </div>
                </div>
 
                <div class="form-footer">
                    <a href="{{ route('admin.vehicules.index') }}" class="btn-cancel">
                        <i class="ti ti-x"></i>Annuler
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="ti ti-device-floppy"></i>Enregistrer
                    </button>
                </div>
 
            </form>
        </div>
 
    </div>
</div>
 
<script>
document.getElementById('imageInput').addEventListener('change', function(){
    const file = this.files[0];
    if(!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('imagePreview');
        preview.src = e.target.result;
        preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
});
</script>
 
@endsection