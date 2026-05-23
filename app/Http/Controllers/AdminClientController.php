<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class AdminClientController extends Controller
{
    /**
     * Liste de tous les clients
     */
    public function index()
    {
        $clients = Client::withCount('reservations')
            ->orderBy('id_client', 'desc')
            ->paginate(15);

        $newThisMonth = Client::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('admin.clients.index', compact('clients', 'newThisMonth'));
    }

    /**
     * Profil complet d'un client + ses réservations
     */
    public function show($id)
    {
        $client = Client::with(['reservations.vehicule'])
            ->findOrFail($id);

        return view('admin.clients.show', compact('client'));
    }
}
