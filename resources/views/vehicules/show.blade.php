@extends('layouts.app')

@section('main')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Geist:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

<style>
:root{
    --bg:#080b14;
    --s1:#0d1120;
    --s2:#111827;
    --bdr:rgba(255,255,255,.06);
    --accent:#dc2626;
    --gold:#d4af70;
    --txt:#f1f3f9;
    --txt2:#8b95aa;
    --r:14px;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:var(--bg);
    color:var(--txt);
    font-family:'Geist',sans-serif;
}

.page{
    padding:40px 20px;
}

.container-show{
    max-width:1200px;
    margin:auto;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:var(--txt2);
    text-decoration:none;
    margin-bottom:25px;
    font-size:14px;
}

.back-btn:hover{
    color:white;
}

.hero{
    display:grid;
    grid-template-columns:1fr 380px;
    gap:24px;
}

.carousel-wrap{
    background:var(--s1);
    border-radius:18px;
    overflow:hidden;
    border:1px solid var(--bdr);
}

/* IMAGE HD */
.carousel-slide{
    height:560px;
    background:#000;
    overflow:hidden;
}

.carousel-slide img{
    width:100%;
    height:100%;
    object-fit:cover;
    object-position:center;
    display:block;
    transition:transform .4s ease;
    image-rendering:auto;
}

.carousel-slide img:hover{
    transform:scale(1.03);
}

.info-panel{
    display:flex;
    flex-direction:column;
    gap:18px;
}

.card-dark{
    background:var(--s1);
    border:1px solid var(--bdr);
    border-radius:var(--r);
    padding:22px;
}

.car-title{
    font-size:36px;
    line-height:1.1;
    margin-bottom:10px;
    font-family:'Instrument Serif',serif;
}

.price{
    font-size:38px;
    color:var(--gold);
    margin-top:18px;
}

.price span{
    font-size:16px;
    color:var(--txt2);
}

.stats{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}

.stat{
    background:var(--s2);
    border-radius:10px;
    padding:14px;
}

.stat-label{
    color:var(--txt2);
    font-size:12px;
    margin-bottom:5px;
}

.stat-value{
    font-size:15px;
}

.reserve-btn{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    width:100%;
    background:var(--accent);
    color:white;
    text-decoration:none;
    padding:15px;
    border-radius:12px;
    font-size:15px;
    font-weight:600;
    transition:.2s;
}

.reserve-btn:hover{
    background:#b91c1c;
    color:white;
    transform:translateY(-2px);
}

.features{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}

.feature{
    display:flex;
    align-items:center;
    gap:8px;
    color:var(--txt2);
    font-size:13px;
}

.carousel-control-prev,
.carousel-control-next{
    width:60px;
}

.carousel-control-prev-icon,
.carousel-control-next-icon{
    background-size:70%;
}

@media(max-width:900px){

    .hero{
        grid-template-columns:1fr;
    }

    .carousel-slide{
        height:350px;
    }
}

@media(max-width:500px){

    .stats{
        grid-template-columns:1fr;
    }

    .carousel-slide{
        height:260px;
    }

    .car-title{
        font-size:28px;
    }
}
</style>

<div class="page">
<div class="container-show">

    <a href="{{ route('vehicules.index') }}" class="back-btn">
        <i class="ti ti-arrow-left"></i>
        Retour aux véhicules
    </a>

    @php
        $images = array_filter([
            $v->image ?? null,
            $v->image1 ?? null,
            $v->image2 ?? null,
            $v->image3 ?? null,
        ]);
    @endphp

    <div class="hero">

        {{-- LEFT --}}
        <div class="carousel-wrap">

            @if(count($images))

            <div id="vehiculeCarousel"
                 class="carousel slide"
                 data-bs-ride="carousel"
                 data-bs-interval="3500">

                <div class="carousel-inner">

                    @foreach($images as $key => $img)

                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">

                        <div class="carousel-slide">

                            <img
                                src="{{ asset('images/' . trim($img)) }}"
                                class="img-fluid"
                                loading="lazy"
                                alt="{{ $v->marque }} {{ $v->modele }}"
                            >

                        </div>

                    </div>

                    @endforeach

                </div>

                @if(count($images) > 1)

                <button class="carousel-control-prev"
                        type="button"
                        data-bs-target="#vehiculeCarousel"
                        data-bs-slide="prev">

                    <span class="carousel-control-prev-icon"></span>

                </button>

                <button class="carousel-control-next"
                        type="button"
                        data-bs-target="#vehiculeCarousel"
                        data-bs-slide="next">

                    <span class="carousel-control-next-icon"></span>

                </button>

                @endif

            </div>

            @else

            <div class="carousel-slide d-flex align-items-center justify-content-center">
                <h4>Aucune image disponible</h4>
            </div>

            @endif

        </div>

        {{-- RIGHT --}}
        <div class="info-panel">

            <div class="card-dark">

                <div class="car-title">
                    {{ $v->marque }}
                    <br>
                    {{ $v->modele }}
                </div>

                <div style="color:var(--txt2)">
                    {{ $v->type }}
                </div>

                <div class="price">
                    {{ $v->prix_min }}
                    <span>MAD / jour</span>
                </div>

            </div>

            <div class="stats">

                <div class="stat">
                    <div class="stat-label">Marque</div>
                    <div class="stat-value">{{ $v->marque }}</div>
                </div>

                <div class="stat">
                    <div class="stat-label">Modèle</div>
                    <div class="stat-value">{{ $v->modele }}</div>
                </div>

                <div class="stat">
                    <div class="stat-label">Type</div>
                    <div class="stat-value">{{ $v->type }}</div>
                </div>

                <div class="stat">
                    <div class="stat-label">Prix</div>
                    <div class="stat-value">{{ $v->prix_min }} MAD</div>
                </div>

            </div>

            <div class="card-dark">

                <a href="{{ route('reservation.create', $v->id_vehicule) }}"
                   class="reserve-btn">

                    <i class="ti ti-calendar-plus"></i>
                    Réserver maintenant

                </a>

            </div>

            <div class="card-dark">

                <div style="margin-bottom:15px;font-weight:600">
                    Services inclus
                </div>

                <div class="features">

                    <div class="feature">
                        <i class="ti ti-shield-check"></i>
                        Assurance incluse
                    </div>

                    <div class="feature">
                        <i class="ti ti-tools"></i>
                        Assistance 24h/24
                    </div>

                    <div class="feature">
                        <i class="ti ti-gas-station"></i>
                        Carburant
                    </div>

                    <div class="feature">
                        <i class="ti ti-map-pin"></i>
                        Livraison possible
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
</div>

@endsection