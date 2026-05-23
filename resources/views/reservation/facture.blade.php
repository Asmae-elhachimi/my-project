@extends('layouts.app')

@section('main')

<div class="container d-flex justify-content-center py-5" style="min-height:90vh;">

    {{-- FACTURE --}}
    <div id="printArea"
         style="
            width:100%;
            max-width:850px;
            background:white;
            padding:40px;
            border-radius:12px;
            box-shadow:0 10px 40px rgba(0,0,0,0.08);
         ">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h3 class="fw-bold mb-1">LOCATION VOITURES</h3>
                <small class="text-muted">Safi, Maroc</small>
            </div>

            <div class="text-end">
                <h4 class="fw-bold text-danger mb-1">FACTURE</h4>
                <small>N° {{ $facture->id_facture ?? '---' }}</small>
            </div>

        </div>

        <hr>

        @if(empty($facture))

            <div class="alert alert-warning text-center">
                Facture pas encore générée
            </div>

        @else

        {{-- INFOS --}}
        <div class="row mb-4">

            <div class="col-6">
                <h6 class="text-muted">FACTURÉ À</h6>
                <div class="fw-semibold">
                    {{ $reservation->client->nom }} {{ $reservation->client->prenom }}
                </div>
                <small>CIN: {{ $reservation->client->cin }}</small><br>
                <small>Tél: {{ $reservation->client->telephone }}</small>
            </div>

            <div class="col-6 text-end">
                <h6 class="text-muted">DÉTAILS</h6>
                <small>Date: {{ $facture->date_facture }}</small><br>
                <small>
                    {{ $reservation->date_debut }} → {{ $reservation->date_fin }}
                </small>
            </div>

        </div>

        {{-- TABLE --}}
        <table class="table">

            <thead>
                <tr style="border-bottom:2px solid #000;">
                    <th>Description</th>
                    <th class="text-end">Prix</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>
                        Location voiture :
                        <strong>{{ $reservation->vehicule->marque }} - {{ $reservation->vehicule->modele }}</strong>
                    </td>
                    <td class="text-end">
                        {{ number_format($facture->prix_ht,2) }} DH
                    </td>
                </tr>

                <tr>
                    <td>TVA ({{ $facture->tva }}%)</td>
                    <td class="text-end">
                        {{ number_format($facture->prix_ht * $facture->tva / 100,2) }} DH
                    </td>
                </tr>

            </tbody>

        </table>

        {{-- TOTAL --}}
        <div class="d-flex justify-content-end mt-4">

            <div style="width:280px;">

                <div class="d-flex justify-content-between mb-2">
                    <span>Total HT</span>
                    <span>{{ number_format($facture->prix_ht,2) }} DH</span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>TVA</span>
                    <span>{{ $facture->tva }}%</span>
                </div>

                <div class="d-flex justify-content-between fw-bold border-top pt-2 fs-5">
                    <span>Total TTC</span>
                    <span class="text-danger">
                        {{ number_format($facture->prix_ttc,2) }} DH
                    </span>
                </div>

            </div>

        </div>

        {{-- STATUS --}}
        <div class="mt-4">
            <span class="badge bg-dark px-3 py-2">
                Statut: {{ $facture->etat_paiement }}
            </span>
        </div>

        {{-- SIGNATURE --}}
        <div class="mt-5 d-flex justify-content-between">

            <div>
                <small class="text-muted">Signature client</small>
                <div style="height:60px;"></div>
                ______________________
            </div>

            <div class="text-end">
                <small class="text-muted">Signature société</small>
                <div style="height:60px;"></div>
                ______________________
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="text-center mt-5">
            <small class="text-muted">
                Merci pour votre confiance ❤️ <br>
                Location Voitures - Safi
            </small>
        </div>

        @endif

    </div>

</div>

{{-- BUTTON PRINT --}}
 <div class="text-center no-print mb-5">

    <button onclick="printFacture()"
            style="
                background:#111;
                color:white;
                padding:12px 30px;
                border:none;
                border-radius:10px;
                font-weight:600;
                box-shadow:0 5px 15px rgba(0,0,0,0.2);
                transition:0.3s;
            "
            onmouseover="this.style.background='#c0392b'"
            onmouseout="this.style.background='#111'">🖨 Imprimer

    </button>

</div>


{{-- SCRIPT PRINT --}}
<script>
function printFacture() {
    window.print();
}
</script>

{{-- CSS PRINT --}}
<style>

@media print {

    body {
        background: white !important;
    }

    nav,
    footer,
    .no-print {
        display: none !important;
    }

    #printArea {
        width: 100% !important;
        margin: 0 auto !important;
        box-shadow: none !important;
    }

    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

}

@page {
    size: A4;
    margin: 15mm;
}

</style>

@endsection