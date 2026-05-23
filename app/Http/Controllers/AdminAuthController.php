<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Models\Vehicule;
use App\Models\Reservation;
use App\Models\Client;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = DB::table('administrateurs')
            ->where('Email', $request->email)
            ->first();

        if ($admin && Hash::check($request->password, $admin->Mot_de_Passe)) {

            session([
                'admin_id' => $admin->ID_Utilisateur,
                'admin_email' => $admin->Email
            ]);

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Email ou mot de passe incorrect');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $vehicules = Vehicule::count();
        $reservations = Reservation::count();
        $clients = Client::count();

        $vehiculesReserves = Reservation::distinct('id_vehicule')->count('id_vehicule');
        $vehiculesDisponibles = $vehicules - $vehiculesReserves;

        $latestReservations = Reservation::with(['client', 'vehicule'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'vehicules',
            'reservations',
            'clients',
            'vehiculesReserves',
            'vehiculesDisponibles',
            'latestReservations'
        ));
    }

     

        
}