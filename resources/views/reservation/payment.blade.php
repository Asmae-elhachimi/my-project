@extends('layouts.app')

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
    background:
        radial-gradient(ellipse 60% 40% at 20% 20%,rgba(220,38,38,.06) 0%,transparent 60%),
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
.pb-line.done{background:var(--accent);opacity:.4}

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

/* TOTAL BOX */
.total-box{
    background:var(--s2);border:1px solid var(--bdr2);
    border-radius:var(--r);padding:20px 18px;margin-bottom:24px;
}
.total-label{font-size:10px;letter-spacing:.15em;text-transform:uppercase;color:var(--txt3);margin-bottom:12px}
.total-amount{
    font-family:'Instrument Serif',serif;font-size:42px;
    line-height:1;color:var(--gold-l);margin-bottom:4px;
}
.total-currency{font-size:16px;color:var(--txt2);font-family:'Geist',sans-serif;font-weight:400}
.total-note{font-size:11.5px;color:var(--txt3);margin-top:10px;display:flex;align-items:center;gap:5px}
.total-note i{font-size:13px;color:#34d399}

.info-list{display:flex;flex-direction:column;gap:10px;margin-bottom:24px}
.info-item{display:flex;align-items:center;gap:10px;font-size:12.5px;color:var(--txt2)}
.info-item i{font-size:15px;color:var(--txt3);width:16px;flex-shrink:0}

.car-icon-area{flex:1;display:flex;align-items:flex-end;justify-content:center;padding-bottom:10px}
.car-icon-area i{font-size:90px;color:rgba(255,255,255,.04);line-height:1}

/* RIGHT */
.right-panel{padding:36px 36px 32px;display:flex;flex-direction:column;gap:0}

/* RECEIPT */
.receipt-title{
    font-size:12px;font-weight:500;color:var(--txt2);
    letter-spacing:.06em;text-transform:uppercase;margin-bottom:20px;
    display:flex;align-items:center;gap:10px;
}
.receipt-title i{font-size:16px}

.receipt{
    background:var(--s2);border:1px solid var(--bdr2);
    border-radius:var(--r);overflow:hidden;margin-bottom:24px;
}

.receipt-row{
    display:flex;align-items:flex-start;justify-content:space-between;
    padding:14px 18px;border-bottom:1px solid var(--bdr);gap:16px;
}
.receipt-row:last-child{border-bottom:none}
.receipt-row:hover{background:rgba(255,255,255,.015)}

.rr-left{display:flex;align-items:flex-start;gap:10px}
.rr-icon{
    width:30px;height:30px;border-radius:7px;
    display:flex;align-items:center;justify-content:center;
    font-size:15px;flex-shrink:0;margin-top:1px;
}
.rr-icon.red{background:rgba(220,38,38,.1);color:var(--accent-l)}
.rr-icon.blue{background:rgba(59,130,246,.1);color:#60a5fa}
.rr-icon.gold{background:rgba(184,151,90,.1);color:var(--gold-l)}
.rr-icon.green{background:rgba(52,211,153,.1);color:#34d399}

.rr-label{font-size:11px;color:var(--txt3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px}
.rr-value{font-size:13.5px;font-weight:500;color:var(--txt)}
.rr-sub{font-size:11px;color:var(--txt3);margin-top:2px}

.rr-right{text-align:right;flex-shrink:0}

/* TOTAL ROW */
.receipt-total{
    background:var(--s3);border:1px solid var(--bdr2);
    border-radius:var(--r);padding:16px 18px;
    display:flex;align-items:center;justify-content:space-between;
    margin-bottom:28px;
}
.rt-label{font-size:12px;color:var(--txt2);text-transform:uppercase;letter-spacing:.06em}
.rt-value{
    font-family:'Instrument Serif',serif;font-size:28px;
    color:var(--gold-l);line-height:1;
}
.rt-currency{font-size:14px;font-family:'Geist',sans-serif;color:var(--txt2);font-weight:400}

/* SEPARATOR */
.sep{height:1px;background:var(--bdr);margin:0 0 24px}

/* BUTTONS */
.btn-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}

.btn-valider{
    display:flex;align-items:center;justify-content:center;gap:8px;
    background:var(--accent);color:white;padding:13px 20px;border-radius:var(--r);
    font-size:13.5px;font-weight:500;font-family:'Geist',sans-serif;
    border:none;cursor:pointer;transition:background .2s,transform .15s;
    width:100%;letter-spacing:.01em;
}
.btn-valider:hover{background:#b91c1c;transform:translateY(-1px)}
.btn-valider:active{transform:none}
.btn-valider i{font-size:16px}

.btn-annuler{
    display:flex;align-items:center;justify-content:center;gap:8px;
    background:transparent;color:var(--txt2);padding:13px 20px;border-radius:var(--r);
    font-size:13.5px;font-weight:500;font-family:'Geist',sans-serif;
    border:1px solid var(--bdr2);cursor:pointer;transition:all .2s;
    width:100%;letter-spacing:.01em;
}
.btn-annuler:hover{border-color:rgba(220,38,38,.3);color:var(--accent-l);background:rgba(220,38,38,.05)}
.btn-annuler i{font-size:16px}

.secure-note{
    display:flex;align-items:center;justify-content:center;gap:6px;
    font-size:11.5px;color:var(--txt3);margin-top:16px;
}
.secure-note i{font-size:13px;color:#34d399}

@media(max-width:700px){
    .main-card{grid-template-columns:1fr}
    .left-panel{display:none}
    .right-panel{padding:24px 20px 24px}
    .btn-row{grid-template-columns:1fr}
    .pb-line{width:24px}
}
</style>

<div class="page">
<div class="shell">

    {{-- PROGRESS --}}
    <div class="progress-bar">
        <div class="pb-step">
            <div class="pb-num done"><i class="ti ti-car" style="font-size:13px" aria-hidden="true"></i></div>
            <span class="pb-text">Véhicule</span>
        </div>
        <div class="pb-line done"></div>
        <div class="pb-step">
            <div class="pb-num done"><i class="ti ti-check" style="font-size:13px" aria-hidden="true"></i></div>
            <span class="pb-text">Réservation</span>
        </div>
        <div class="pb-line done"></div>
        <div class="pb-step">
            <div class="pb-num active">3</div>
            <span class="pb-text active">Paiement</span>
        </div>
    </div>

    <div class="main-card">

        {{-- LEFT --}}
        <div class="left-panel">
            <div class="lp-eyebrow">Récapitulatif</div>
            <div class="lp-title">
                {{ $reservation->vehicule->marque }}<br>
                <em>{{ $reservation->vehicule->modele }}</em>
            </div>
            <div class="lp-sub">Vérifiez les informations avant de confirmer votre paiement.</div>

            <div class="total-box">
                <div class="total-label">Total à régler</div>
                <div class="total-amount">
                    {{ number_format($total, 0, ',', ' ') }}
                    <span class="total-currency">MAD</span>
                </div>
                <div class="total-note">
                    <i class="ti ti-shield-check" aria-hidden="true"></i>
                    Paiement 100% sécurisé
                </div>
            </div>

            <div class="info-list">
                <div class="info-item"><i class="ti ti-lock" aria-hidden="true"></i>Cryptage SSL 256-bit</div>
                <div class="info-item"><i class="ti ti-receipt" aria-hidden="true"></i>Facture générée après paiement</div>
                <div class="info-item"><i class="ti ti-refresh" aria-hidden="true"></i>Annulation possible</div>
                <div class="info-item"><i class="ti ti-headset" aria-hidden="true"></i>Support 7j/7</div>
            </div>

            <div class="car-icon-area">
                <i class="ti ti-credit-card" aria-hidden="true"></i>
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="right-panel">

            <div class="receipt-title">
                <i class="ti ti-file-invoice" aria-hidden="true"></i>
                Détail de la réservation
            </div>

            <div class="receipt">

                {{-- VEHICULE --}}
                <div class="receipt-row">
                    <div class="rr-left">
                        <div class="rr-icon red"><i class="ti ti-car" aria-hidden="true"></i></div>
                        <div>
                            <div class="rr-label">Véhicule</div>
                            <div class="rr-value">{{ $reservation->vehicule->marque }} {{ $reservation->vehicule->modele }}</div>
                            @if($reservation->vehicule->type)
                                <div class="rr-sub">{{ $reservation->vehicule->type }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- CLIENT --}}
                <div class="receipt-row">
                    <div class="rr-left">
                        <div class="rr-icon blue"><i class="ti ti-user" aria-hidden="true"></i></div>
                        <div>
                            <div class="rr-label">Client</div>
                            <div class="rr-value">{{ $reservation->client->prenom }} {{ $reservation->client->nom }}</div>
                            @if($reservation->client->email)
                                <div class="rr-sub">{{ $reservation->client->email }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- DATES --}}
                <div class="receipt-row">
                    <div class="rr-left">
                        <div class="rr-icon gold"><i class="ti ti-calendar-event" aria-hidden="true"></i></div>
                        <div>
                            <div class="rr-label">Période de location</div>
                            <div class="rr-value">
                                {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d M Y') }}
                                <span style="color:var(--txt3);font-weight:400;margin:0 4px">→</span>
                                {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d M Y') }}
                            </div>
                            @php
                                $jours = \Carbon\Carbon::parse($reservation->date_debut)->diffInDays(\Carbon\Carbon::parse($reservation->date_fin));
                            @endphp
                            <div class="rr-sub">{{ $jours }} jour{{ $jours > 1 ? 's' : '' }} de location</div>
                        </div>
                    </div>
                </div>

                {{-- TARIF --}}
                <div class="receipt-row">
                    <div class="rr-left">
                        <div class="rr-icon green"><i class="ti ti-coin" aria-hidden="true"></i></div>
                        <div>
                            <div class="rr-label">Tarif appliqué</div>
                            <div class="rr-value">{{ $reservation->vehicule->prix_min }} – {{ $reservation->vehicule->prix_max }} MAD/jour</div>
                            <div class="rr-sub">{{ $jours }} jour{{ $jours > 1 ? 's' : '' }} × tarif journalier</div>
                        </div>
                    </div>
                    <div class="rr-right">
                        <div class="rr-label">Sous-total</div>
                        <div class="rr-value" style="color:var(--gold-l)">{{ number_format($total, 0, ',', ' ') }} MAD</div>
                    </div>
                </div>

            </div>

            {{-- TOTAL --}}
            <div class="receipt-total">
                <div>
                    <div class="rt-label">Total à payer</div>
                </div>
                <div class="rt-value">
                    {{ number_format($total, 0, ',', ' ') }}
                    <span class="rt-currency">MAD</span>
                </div>
            </div>

            {{-- BUTTONS --}}
            <div class="btn-row">

                <form action="{{ route('reservation.valider') }}" method="POST">
                    @csrf
                    <input type="hidden" name="reservation_id" value="{{ $reservation->id_reservation }}">
                    <button type="submit" class="btn-valider">
                        <i class="ti ti-check" aria-hidden="true"></i>
                        Confirmer & Payer
                    </button>
                </form>

                <form action="{{ route('reservation.annuler') }}" method="POST">
                    @csrf
                    <input type="hidden" name="reservation_id" value="{{ $reservation->id_reservation }}">
                    <button type="submit" class="btn-annuler"
                            onclick="return confirm('Annuler cette réservation ?')">
                        <i class="ti ti-x" aria-hidden="true"></i>
                        Annuler
                    </button>
                </form>

            </div>

            <div class="secure-note">
                <i class="ti ti-lock" aria-hidden="true"></i>
                Transaction sécurisée — vos données sont protégées
            </div>

        </div>
    </div>
</div>
</div>

@endsection
