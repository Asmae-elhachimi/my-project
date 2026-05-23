<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Reservation;
use App\Models\Vehicule;
use App\Models\Facture;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservationPaidMail;

class ReservationController extends Controller
{
    /* ================= CREATE ================= */
    public function create($id)
    {
        $vehicule = Vehicule::findOrFail($id);

        return view('reservation.create', compact('vehicule'));
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email',
            'cin' => 'required',
            'permis' => 'required',
            'telephone' => 'required',
            'date_debut' => 'required',
            'date_fin' => 'required',
        ]);

        // ================= CLIENT (NO DUPLICATES) =================
        $client = Client::where('email', $request->email)->first();

        if (!$client) {
            $client = Client::create([
                'email' => $request->email,
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'cin' => $request->cin,
                'cin_valable' => $request->cin_valable,
                'adresse' => $request->adresse,
                'permis' => $request->permis,
                'permis_valable' => $request->permis_valable,
                'passeport' => $request->passeport,
                'telephone' => $request->telephone,
            ]);
        }

        // ================= VEHICULE =================
        $vehicule = Vehicule::findOrFail($request->id_vehicule);

        // ================= RESERVATION =================
        $reservation = Reservation::create([
            'id_client' => $client->id_client,
            'id_vehicule' => $vehicule->id_vehicule,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'statut' => 'EnAttente'
        ]);

        return redirect()->route('reservation.payment', $reservation->id_reservation);
    }

    /* ================= PAYMENT ================= */
    public function payment($id)
    {
        $reservation = Reservation::with('client', 'vehicule')
            ->findOrFail($id);

        $total = $reservation->vehicule->prix_min;

        return view('reservation.payment', compact('reservation', 'total'));
    }

    /* ================= VALIDER ================= */
    public function valider(Request $request)
    {
        $reservation = Reservation::with('vehicule', 'facture', 'client')
            ->findOrFail($request->reservation_id);

        $reservation->update([
            'statut' => 'Validée'
        ]);

        // ================= FACTURE (NO TVA) =================
        if (!$reservation->facture()->exists()) {

            Facture::create([
                'id_reservation' => $reservation->id_reservation,
                'prix_ht' => $reservation->vehicule->prix_min,
                'tva' => 0,
                'prix_ttc' => $reservation->vehicule->prix_min,
                'etat_paiement' => 'NonPaye',
                'date_facture' => now(),
            ]);
        }

        // ================= EMAIL =================
        $email = optional($reservation->client)->email;

        if (!empty($email)) {
            Mail::to($email)->send(new ReservationPaidMail($reservation));
        }

        return redirect()->route('facture.show', $reservation->id_reservation);
    }

    /* ================= FACTURE ================= */
    public function facture($id)
    {
        $reservation = Reservation::with('client', 'vehicule', 'facture')
            ->findOrFail($id);

        $facture = $reservation->facture;

        if (!$facture) {
            return back()->with('error', 'Facture pas encore générée');
        }

        return view('reservation.facture', compact('reservation', 'facture'));
    }

    /* ================= ANNULER ================= */
    public function annuler(Request $request)
    {
        $reservation = Reservation::findOrFail($request->reservation_id);

        $reservation->update([
            'statut' => 'Annulée'
        ]);

        return redirect('/');
    }
}