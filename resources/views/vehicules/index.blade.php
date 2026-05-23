@extends('layouts.app')

@section('main')

<div class="vlx-page">

    {{-- HERO --}}
    <div class="vlx-hero">
        <span class="vlx-brand">Karim Luxe Car</span>
        <h1 class="vlx-title">Nos Véhicules</h1>
        <p class="vlx-subtitle">Sélection premium disponible à  Safi</p>

        <div class="vlx-stats">
            <div class="vlx-stat">
                <span class="vlx-stat-num">{{ $vehicules->count() }}</span>
                <span class="vlx-stat-label">Véhicules</span>
            </div>
            <div class="vlx-stat-divider"></div>
            <div class="vlx-stat">
                <span class="vlx-stat-num">250+</span>
                <span class="vlx-stat-label">Clients</span>
            </div>
            <div class="vlx-stat-divider"></div>
            <div class="vlx-stat">
                <span class="vlx-stat-num">5 ★</span>
                <span class="vlx-stat-label">Note</span>
            </div>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="vlx-filters">
        <button class="vlx-filter active" data-filter="all">Tous</button>
        <button class="vlx-filter" data-filter="manuelle">Manuelle</button>
        <button class="vlx-filter" data-filter="automatique">Automatique</button>
        <button class="vlx-filter" data-filter="disponible">Disponible</button>
    </div>

    {{-- GRID --}}
    <div class="vlx-grid" id="vlxGrid">
        @foreach($vehicules as $v)
        <div class="vlx-card"
             data-type="{{ strtolower($v->type) }}"
             data-dispo="{{ $v->isCurrentlyAvailable() ? 'disponible' : 'indisponible' }}">

            {{-- IMAGE --}}
            <div class="vlx-img-wrap">
                <img src="{{ asset('images/' . $v->image) }}"
                     alt="{{ $v->marque }} {{ $v->modele }}"
                     class="vlx-img"
                     loading="lazy">
                <div class="vlx-img-overlay"></div>

                {{-- BADGES TOP LEFT --}}
                <div class="vlx-badges">
                    @if($v->isCurrentlyAvailable())
                        <span class="vlx-badge vlx-badge-green">
                            <span class="vlx-dot"></span> Disponible
                        </span>
                    @else
                        <span class="vlx-badge vlx-badge-orange">
                            <span class="vlx-dot"></span> Non disponible
                        </span>
                    @endif
                    <span class="vlx-badge vlx-badge-white">{{ ucfirst($v->type) }}</span>
                </div>

                {{-- FAV BUTTON TOP RIGHT --}}
                <button class="vlx-fav" aria-label="Ajouter aux favoris">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06
                                 a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78
                                 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                    </svg>
                </button>
            </div>

            {{-- BODY --}}
            <div class="vlx-body">
                <div class="vlx-car-name">{{ $v->marque }} {{ $v->modele }}</div>
                <div class="vlx-car-meta">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    Safi
                </div>

                <div class="vlx-price-row">
                    <div class="vlx-price">
                        {{ $v->prix_min }}
                        @if($v->prix_max && $v->prix_max != $v->prix_min)
                            – {{ $v->prix_max }}
                        @endif
                        <span class="vlx-price-unit">DH/j</span>
                    </div>
                    <a href="{{ route('vehicules.show', $v->id_vehicule) }}"
                       class="vlx-btn-detail">
                        Détails
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
        @endforeach
    </div>

    {{-- EMPTY STATE --}}
    <div class="vlx-empty" id="vlxEmpty" style="display:none;">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.5" opacity="0.3">
            <circle cx="12" cy="12" r="10"/>
            <path d="M8 15s1.5-2 4-2 4 2 4 2M9 9h.01M15 9h.01"/>
        </svg>
        <p>Aucun véhicule trouvé</p>
    </div>

</div>

{{-- STYLES --}}
<style>
/* ===== RESET & BASE ===== */
.vlx-page {
    max-width: 1100px;
    margin: 0 auto;
    padding: 3rem 1.5rem 4rem;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
}

/* ===== HERO ===== */
.vlx-hero {
    text-align: center;
    margin-bottom: 2.5rem;
}
.vlx-brand {
    display: inline-block;
    font-size: 11px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: #c0392b;
    margin-bottom: 0.75rem;
    font-weight: 600;
}
.vlx-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0 0 0.5rem;
    letter-spacing: -0.5px;
}
.vlx-subtitle {
    font-size: 15px;
    color: #888;
    margin: 0 0 2rem;
}

/* STATS */
.vlx-stats {
    display: inline-flex;
    align-items: center;
    gap: 0;
    background: #f8f8f8;
    border: 1px solid #ebebeb;
    border-radius: 999px;
    padding: 0.6rem 2rem;
}
.vlx-stat {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0 1.5rem;
}
.vlx-stat-num {
    font-size: 18px;
    font-weight: 700;
    color: #1a1a1a;
    line-height: 1;
}
.vlx-stat-label {
    font-size: 11px;
    color: #aaa;
    margin-top: 3px;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.vlx-stat-divider {
    width: 1px;
    height: 30px;
    background: #e0e0e0;
}

/* ===== FILTERS ===== */
.vlx-filters {
    display: flex;
    gap: 8px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 2.5rem;
}
.vlx-filter {
    padding: 7px 20px;
    border-radius: 999px;
    border: 1px solid #e0e0e0;
    background: #fff;
    font-size: 13px;
    color: #666;
    cursor: pointer;
    font-weight: 500;
}
.vlx-filter:hover {
    border-color: #bbb;
    color: #333;
}
.vlx-filter.active {
    background: #1a1a1a;
    color: #fff;
    border-color: #1a1a1a;
}

/* ===== GRID ===== */
.vlx-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
}

/* ===== CARD ===== */
.vlx-card {
    background: #fff;
    border: 1px solid #ebebeb;
    border-radius: 16px;
    overflow: hidden;
}
.vlx-card:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.07);
    border-color: #d8d8d8;
}

/* IMAGE */
.vlx-img-wrap {
    position: relative;
    height: 300px;
    overflow: hidden;
    background: #f5f5f5;
}
.vlx-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 35%;
}
.vlx-img-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0) 50%);
    pointer-events: none;
}

/* BADGES */
.vlx-badges {
    position: absolute;
    top: 10px;
    left: 10px;
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}
.vlx-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 999px;
}
.vlx-badge-green {
    background: #d1fae5;
    color: #065f46;
}
.vlx-badge-orange {
    background: #fef3c7;
    color: #92400e;
}
.vlx-badge-white {
    background: rgba(255,255,255,0.92);
    color: #444;
    border: 1px solid rgba(0,0,0,0.08);
}
.vlx-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    display: inline-block;
}

/* FAV BUTTON */
.vlx-fav {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(255,255,255,0.9);
    border: 1px solid rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #aaa;
    padding: 0;
}
.vlx-fav:hover {
    color: #e74c3c;
    background: #fff;
}
.vlx-fav.active {
    color: #e74c3c;
    fill: #e74c3c;
}

/* BODY */
.vlx-body {
    padding: 1rem 1.1rem 1.25rem;
}
.vlx-car-name {
    font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 4px;
}
.vlx-car-meta {
    font-size: 12px;
    color: #aaa;
    display: flex;
    align-items: center;
    gap: 4px;
    margin-bottom: 14px;
}
.vlx-price-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.vlx-price {
    font-size: 18px;
    font-weight: 700;
    color: #1a1a1a;
}
.vlx-price-unit {
    font-size: 13px;
    font-weight: 400;
    color: #aaa;
}
.vlx-btn-detail {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 16px;
    background: #c0392b;
    color: #fff;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}
.vlx-btn-detail:hover {
    background: #a93226;
    color: #fff;
    text-decoration: none;
}

/* EMPTY STATE */
.vlx-empty {
    text-align: center;
    padding: 4rem 0;
    color: #bbb;
    font-size: 14px;
}
.vlx-empty p { margin-top: 1rem; }

/* ===== RESPONSIVE ===== */
@media (max-width: 600px) {
    .vlx-title { font-size: 1.6rem; }
    .vlx-stats { padding: 0.5rem 1rem; }
    .vlx-stat { padding: 0 1rem; }
    .vlx-grid { grid-template-columns: 1fr; }
}
</style>

{{-- SCRIPTS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // --- FILTER ---
    const filters  = document.querySelectorAll('.vlx-filter');
    const cards    = document.querySelectorAll('.vlx-card');
    const empty    = document.getElementById('vlxEmpty');

    filters.forEach(btn => {
        btn.addEventListener('click', function () {
            filters.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const f = this.dataset.filter;
            let visible = 0;

            cards.forEach(card => {
                const type  = card.dataset.type;
                const dispo = card.dataset.dispo;

                const show = f === 'all'
                    || f === type
                    || (f === 'disponible' && dispo === 'disponible');

                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            empty.style.display = visible === 0 ? 'block' : 'none';
        });
    });

    // --- FAVORITE ---
    document.querySelectorAll('.vlx-fav').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            this.classList.toggle('active');
            const svg = this.querySelector('svg');
            if (this.classList.contains('active')) {
                svg.setAttribute('fill', '#e74c3c');
                svg.setAttribute('stroke', '#e74c3c');
            } else {
                svg.setAttribute('fill', 'none');
                svg.setAttribute('stroke', 'currentColor');
            }
        });
    });

});
</script>

@endsection
