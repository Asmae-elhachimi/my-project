@extends('Layouts.app')

@section('main')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Geist:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

<style>
:root{
    --bg:#080b14;--s1:#0d1120;--s2:#111827;--s3:#1a2235;
    --bdr:rgba(255,255,255,.06);--bdr2:rgba(255,255,255,.11);
    --accent:#dc2626;--accent-l:#ef4444;
    --gold:#b8975a;--gold-l:#d4af70;
    --txt:#f1f3f9;--txt2:#8b95aa;--txt3:#4a5568;
    --inp:#0a0e1a;--r:10px;
}
*{box-sizing:border-box;margin:0;padding:0}
body{background:var(--bg);font-family:'Geist',sans-serif;color:var(--txt);min-height:100vh}

.page{
    min-height:100vh;display:flex;align-items:center;
    justify-content:center;padding:40px 20px;position:relative;
}
.page::before{
    content:'';position:fixed;top:0;left:0;right:0;bottom:0;
    background:radial-gradient(ellipse 60% 40% at 20% 20%,rgba(220,38,38,.06) 0%,transparent 60%),
               radial-gradient(ellipse 50% 50% at 80% 80%,rgba(184,151,90,.04) 0%,transparent 60%);
    pointer-events:none;
}
.shell{width:100%;max-width:900px;position:relative;z-index:1}

/* PROGRESS */
.progress-bar{display:flex;align-items:center;justify-content:center;gap:0;margin-bottom:32px}
.pb-step{display:flex;align-items:center;gap:10px}
.pb-num{
    width:32px;height:32px;border-radius:50%;display:flex;align-items:center;
    justify-content:center;font-size:12px;font-weight:500;border:1px solid var(--bdr2);
    color:var(--txt3);flex-shrink:0;
}
.pb-num.done{background:var(--accent);border-color:var(--accent);color:white}
.pb-num.active{border-color:var(--accent);color:var(--accent-l);box-shadow:0 0 0 4px rgba(220,38,38,.1)}
.pb-text{font-size:12px;color:var(--txt3);white-space:nowrap}
.pb-text.active{color:var(--txt)}
.pb-line{width:48px;height:1px;background:var(--bdr2);margin:0 8px}

/* CARD */
.main-card{
    display:grid;grid-template-columns:290px 1fr;
    background:var(--s1);border:1px solid var(--bdr);border-radius:20px;overflow:hidden;
    box-shadow:0 0 0 1px rgba(255,255,255,.03),0 40px 100px rgba(0,0,0,.7);
    animation:riseUp .5s cubic-bezier(.22,.68,0,1.2) both;
}
@keyframes riseUp{from{opacity:0;transform:translateY(20px) scale(.99)}to{opacity:1;transform:none}}

/* LEFT */
.left-panel{
    background:linear-gradient(175deg,#0e1528 0%,#080b14 100%);
    border-right:1px solid var(--bdr);padding:36px 28px;
    display:flex;flex-direction:column;gap:0;position:relative;overflow:hidden;
}
.left-panel::before{
    content:'';position:absolute;top:-60px;right:-60px;
    width:180px;height:180px;border-radius:50%;
    background:radial-gradient(circle,rgba(220,38,38,.08) 0%,transparent 70%);
}
.lp-eyebrow{font-size:10px;letter-spacing:.2em;text-transform:uppercase;color:var(--accent);margin-bottom:14px;font-weight:500}
.lp-title{font-family:'Instrument Serif',serif;font-size:28px;line-height:1.2;color:var(--txt);margin-bottom:6px}
.lp-title em{font-style:italic;color:var(--gold-l)}
.lp-sub{font-size:12.5px;color:var(--txt2);margin-bottom:28px;line-height:1.6}

.price-box{background:var(--s2);border:1px solid var(--bdr2);border-radius:var(--r);padding:16px 18px;margin-bottom:24px}
.price-box-label{font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--txt3);margin-bottom:10px}
.price-row{display:flex;align-items:baseline;justify-content:space-between;margin-bottom:5px}
.price-row:last-child{margin-bottom:0}
.price-row-label{font-size:12px;color:var(--txt2)}
.price-row-val{font-size:15px;font-weight:500;color:var(--gold-l)}
.divider-line{height:1px;background:var(--bdr);margin:10px 0}

.info-list{display:flex;flex-direction:column;gap:10px;margin-bottom:24px}
.info-item{display:flex;align-items:center;gap:10px;font-size:12.5px;color:var(--txt2)}
.info-item i{font-size:15px;color:var(--txt3);width:16px;flex-shrink:0}

.car-icon-area{flex:1;display:flex;align-items:flex-end;justify-content:center;padding-bottom:10px}
.car-icon-area i{font-size:90px;color:rgba(255,255,255,.04);line-height:1}

/* RIGHT */
.right-panel{padding:36px 36px 28px;display:flex;flex-direction:column;gap:0;overflow-y:auto}

.section-sep{height:1px;background:var(--bdr);margin:24px 0}

.section-head{display:flex;align-items:center;gap:10px;margin-bottom:18px}
.section-num{
    width:22px;height:22px;border-radius:50%;background:var(--accent);color:white;
    font-size:11px;font-weight:500;display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.section-title{font-size:12px;font-weight:500;color:var(--txt2);letter-spacing:.06em;text-transform:uppercase}

/* GRID */
.fg{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fg .full{grid-column:1/-1}

/* FIELD */
.f{display:flex;flex-direction:column;gap:5px}
.f label{font-size:11px;font-weight:500;color:var(--txt3);letter-spacing:.04em;text-transform:uppercase}
.f label .opt{font-weight:400;opacity:.6;text-transform:none;font-size:10px;letter-spacing:0}
.iw{position:relative}
.iw i.ic{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:15px;color:var(--txt3);pointer-events:none;transition:color .2s}

input[type="text"],input[type="email"],input[type="tel"],input[type="date"]{
    width:100%;background:var(--inp);border:1px solid var(--bdr2);border-radius:var(--r);
    padding:10px 12px 10px 38px;font-size:13px;color:var(--txt);
    font-family:'Geist',sans-serif;outline:none;transition:border-color .2s,box-shadow .2s;
    color-scheme:dark;-webkit-appearance:none;
}
input:focus{border-color:rgba(220,38,38,.45);box-shadow:0 0 0 3px rgba(220,38,38,.07)}
.iw:focus-within i.ic{color:var(--accent-l)}
input::placeholder{color:rgba(107,114,128,.35);font-size:12.5px}

/* DATES */
.dates-row{display:grid;grid-template-columns:1fr 20px 1fr;gap:0;align-items:end;grid-column:1/-1}
.arrow-sep{display:flex;align-items:center;justify-content:center;padding-bottom:10px;color:var(--txt3);font-size:14px}

/* ESTIMATE */
.estimate{
    background:var(--s3);border:1px solid var(--bdr2);border-radius:var(--r);
    padding:14px 16px;display:none;align-items:center;justify-content:space-between;
    gap:12px;flex-wrap:wrap;grid-column:1/-1;
    animation:fadeIn .3s ease;
}
@keyframes fadeIn{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:none}}
.est-item{display:flex;flex-direction:column;gap:3px}
.est-label{font-size:10px;text-transform:uppercase;letter-spacing:.1em;color:var(--txt3)}
.est-val{font-size:14px;font-weight:500;color:var(--txt)}
.est-val.gold{color:var(--gold-l)}
.est-sep{width:1px;height:28px;background:var(--bdr2)}

/* ALERT */
.alert{background:rgba(220,38,38,.08);border:1px solid rgba(220,38,38,.2);border-radius:var(--r);padding:12px 16px;margin-bottom:20px}
.alert li{font-size:12.5px;color:#fca5a5;list-style:none;display:flex;align-items:center;gap:7px;padding:2px 0}
.alert li::before{content:'·';font-size:16px;color:var(--accent-l);line-height:1}

/* FOOTER */
.form-footer{
    display:flex;align-items:center;justify-content:space-between;gap:16px;
    padding-top:20px;border-top:1px solid var(--bdr);margin-top:8px;
}
.secure{display:flex;align-items:center;gap:6px;font-size:11.5px;color:var(--txt3)}
.secure i{font-size:14px;color:#34d399}
.btn-submit{
    display:inline-flex;align-items:center;gap:9px;background:var(--accent);color:white;
    padding:12px 26px;border-radius:var(--r);font-size:13.5px;font-weight:500;
    font-family:'Geist',sans-serif;border:none;cursor:pointer;
    transition:background .2s,transform .15s;letter-spacing:.01em;
}
.btn-submit:hover{background:#b91c1c;transform:translateY(-1px)}
.btn-submit:active{transform:none}
.btn-submit i{font-size:16px}

@media(max-width:700px){
    .main-card{grid-template-columns:1fr}
    .left-panel{display:none}
    .right-panel{padding:24px 20px 20px}
    .fg{grid-template-columns:1fr}
    .fg .full,.dates-row{grid-column:1/-1}
    .dates-row{grid-template-columns:1fr;gap:14px}
    .arrow-sep{display:none}
    .form-footer{flex-direction:column;align-items:stretch}
    .btn-submit{width:100%;justify-content:center}
    .pb-line{width:24px}
}
</style>

<div class="page">
<div class="shell">

    <div class="progress-bar">
        <div class="pb-step">
            <div class="pb-num done"><i class="ti ti-car" style="font-size:13px" aria-hidden="true"></i></div>
            <span class="pb-text">Véhicule</span>
        </div>
        <div class="pb-line"></div>
        <div class="pb-step">
            <div class="pb-num active">2</div>
            <span class="pb-text active">Réservation</span>
        </div>
        <div class="pb-line"></div>
        <div class="pb-step">
            <div class="pb-num">3</div>
            <span class="pb-text">Paiement</span>
        </div>
    </div>

    <div class="main-card">

        <div class="left-panel">
            <div class="lp-eyebrow">Location premium</div>
            <div class="lp-title">
                {{ $vehicule->marque }}<br>
                <em>{{ $vehicule->modele }}</em>
            </div>
            <div class="lp-sub">Remplissez le formulaire pour finaliser votre réservation.</div>

            <div class="price-box">
                <div class="price-box-label">Tarif journalier</div>
                <div class="price-row">
                    <span class="price-row-label">Prix min</span>
                    <span class="price-row-val">{{ $vehicule->prix_min }} MAD</span>
                </div>
                <div class="divider-line"></div>
                <div class="price-row">
                    <span class="price-row-label">Prix max</span>
                    <span class="price-row-val">{{ $vehicule->prix_max }} MAD</span>
                </div>
            </div>

            <div class="info-list">
                <div class="info-item"><i class="ti ti-circle-check" aria-hidden="true"></i>Disponible immédiatement</div>
                <div class="info-item"><i class="ti ti-shield-check" aria-hidden="true"></i>Données sécurisées SSL</div>
                <div class="info-item"><i class="ti ti-refresh" aria-hidden="true"></i>Annulation flexible</div>
                <div class="info-item"><i class="ti ti-headset" aria-hidden="true"></i>Support 7j/7</div>
            </div>

            <div class="car-icon-area">
                <i class="ti ti-car" aria-hidden="true"></i>
            </div>
        </div>

        <div class="right-panel">

            @if($errors->any())
                <div class="alert">
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form action="{{ route('reservation.store') }}" method="POST" autocomplete="off">
                @csrf
                <input type="hidden" name="id_vehicule" value="{{ $vehicule->id_vehicule }}">

                {{-- 1. CLIENT --}}
                <div class="section-head">
                    <div class="section-num">1</div>
                    <span class="section-title">Informations client</span>
                </div>
                <div class="fg">
                    <div class="f">
                        <label>Nom</label>
                        <div class="iw">
                            <input type="text" name="nom" value="{{ old('nom') }}" placeholder="nom" required>
                            <i class="ti ti-user ic" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="f">
                        <label>Prénom</label>
                        <div class="iw">
                            <input type="text" name="prenom" value="{{ old('prenom') }}" placeholder="prenom" required>
                            <i class="ti ti-user ic" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="f full">
                        <label>Email</label>
                        <div class="iw">
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="exemple@email.com" required>
                            <i class="ti ti-mail ic" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="f">
                        <label>Téléphone</label>
                        <div class="iw">
                            <input type="tel" name="telephone" value="{{ old('telephone') }}"
                                   placeholder="0612345678" pattern="[0-9]{10}" maxlength="10" required>
                            <i class="ti ti-phone ic" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="f">
                        <label>Adresse <span class="opt">(optionnel)</span></label>
                        <div class="iw">
                            <input type="text" name="adresse" value="{{ old('adresse') }}" placeholder="Safi">
                            <i class="ti ti-map-pin ic" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>

                <div class="section-sep"></div>

                {{-- 2. DOCUMENTS --}}
                <div class="section-head">
                    <div class="section-num">2</div>
                    <span class="section-title">Documents d'identité</span>
                </div>
                <div class="fg">
                    <div class="f">
                        <label>CIN</label>
                        <div class="iw">
                            <input type="text" name="cin" value="{{ old('cin') }}" placeholder="AB123456" required>
                            <i class="ti ti-id-badge-2 ic" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="f">
                        <label>CIN valable jusqu'au <span class="opt">(opt.)</span></label>
                        <div class="iw">
                            <input type="date" name="cin_valable" value="{{ old('cin_valable') }}">
                            <i class="ti ti-calendar ic" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="f">
                        <label>N° Permis <span class="opt">(opt.)</span></label>
                        <div class="iw">
                            <input type="text" name="permis" value="{{ old('permis') }}" placeholder="B-12345">
                            <i class="ti ti-steering-wheel ic" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="f">
                        <label>Permis valable jusqu'au <span class="opt">(opt.)</span></label>
                        <div class="iw">
                            <input type="date" name="permis_valable" value="{{ old('permis_valable') }}">
                            <i class="ti ti-calendar ic" aria-hidden="true"></i>
                        </div>
                    </div>
                    <div class="f full">
                        <label>Passeport <span class="opt">(opt.)</span></label>
                        <div class="iw">
                            <input type="text" name="passeport" value="{{ old('passeport') }}" placeholder="AB1234567">
                            <i class="ti ti-passport ic" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>

                <div class="section-sep"></div>

                {{-- 3. DATES --}}
                <div class="section-head">
                    <div class="section-num">3</div>
                    <span class="section-title">Période de location</span>
                </div>
                <div class="fg">
                    <div class="dates-row">
                        <div class="f">
                            <label>Date de début</label>
                            <div class="iw">
                                <input type="date" name="date_debut" id="date_debut" value="{{ old('date_debut') }}" required>
                                <i class="ti ti-calendar-plus ic" aria-hidden="true"></i>
                            </div>
                        </div>
                        <div class="arrow-sep"><i class="ti ti-arrow-right" aria-hidden="true"></i></div>
                        <div class="f">
                            <label>Date de fin</label>
                            <div class="iw">
                                <input type="date" name="date_fin" id="date_fin" value="{{ old('date_fin') }}" required>
                                <i class="ti ti-calendar-check ic" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>

                    <div class="estimate" id="estimate">
                        <div class="est-item">
                            <span class="est-label">Durée</span>
                            <span class="est-val" id="eDuree">—</span>
                        </div>
                        <div class="est-sep"></div>
                        <div class="est-item">
                            <span class="est-label">Min estimé</span>
                            <span class="est-val gold" id="eMin">—</span>
                        </div>
                        <div class="est-sep"></div>
                        <div class="est-item">
                            <span class="est-label">Max estimé</span>
                            <span class="est-val gold" id="eMax">—</span>
                        </div>
                        <div class="est-sep"></div>
                        <div class="est-item">
                            <span class="est-label">Véhicule</span>
                            <span class="est-val" style="font-size:12px">{{ $vehicule->marque }} {{ $vehicule->modele }}</span>
                        </div>
                    </div>
                </div>

                <div class="form-footer">
                    <div class="secure">
                        <i class="ti ti-lock" aria-hidden="true"></i>
                        Paiement sécurisé SSL
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="ti ti-check" aria-hidden="true"></i>
                        Confirmer la réservation
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
</div>

<script>
const pMin={{ $vehicule->prix_min??0 }},pMax={{ $vehicule->prix_max??0 }};
const deb=document.getElementById('date_debut'),fin=document.getElementById('date_fin');
const est=document.getElementById('estimate');
const today=new Date().toISOString().split('T')[0];
deb.min=today;fin.min=today;
function calc(){
    if(!deb.value||!fin.value){est.style.display='none';return}
    const j=Math.round((new Date(fin.value)-new Date(deb.value))/86400000);
    if(j<=0){est.style.display='none';return}
    document.getElementById('eDuree').textContent=j+(j>1?' jours':' jour');
    document.getElementById('eMin').textContent=(j*pMin).toLocaleString('fr-MA')+' MAD';
    document.getElementById('eMax').textContent=(j*pMax).toLocaleString('fr-MA')+' MAD';
    est.style.display='flex';
}
deb.addEventListener('change',()=>{fin.min=deb.value;calc()});
fin.addEventListener('change',calc);
</script>

@endsection
