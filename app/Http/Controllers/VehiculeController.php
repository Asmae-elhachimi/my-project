<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicule;

class VehiculeController extends Controller
{
    /* =========================
       PUBLIC LIST (cards page)
    ========================= */
    public function index()
    {
        $vehicules = Vehicule::all();
        return view('vehicules.index', compact('vehicules'));
    }

    /* =========================
       SHOW SINGLE VEHICULE
    ========================= */
    public function show($id)
    {
        $v = Vehicule::findOrFail($id);
        return view('vehicules.show', compact('v'));
    }

    /* =========================
       ADMIN LIST (CRUD page)
    ========================= */
    public function adminIndex()
    {
        $vehicules = Vehicule::latest()->paginate(10);
        return view('admin.vehicules.index', compact('vehicules'));
    }

    /* =========================
       CREATE FORM
    ========================= */
    public function create()
    {
        return view('admin.vehicules.create');
    }

    /* =========================
       STORE VEHICULE
    ========================= */
    public function store(Request $request)
    {
        $request->validate([
            'marque' => 'required',
            'modele' => 'required',
            'type' => 'required',
            'prix_min' => 'required|numeric',
            'prix_max' => 'nullable|numeric',
            'image' => 'required|image'
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        Vehicule::create([
            'marque' => $request->marque,
            'modele' => $request->modele,
            'type' => $request->type,
            'prix_min' => $request->prix_min,
            'prix_max' => $request->prix_max,
            'image' => $imageName
        ]);

        return redirect()->route('admin.vehicules.index');
    }

    /* =========================
       EDIT FORM
    ========================= */
    public function edit($id)
    {
        $vehicule = Vehicule::findOrFail($id);
        return view('admin.vehicules.edit', compact('vehicule'));
    }

    /* =========================
       UPDATE
    ========================= */
    public function update(Request $request, $id)
    {
        $vehicule = Vehicule::findOrFail($id);

        $data = $request->only([
            'marque',
            'modele',
            'type',
            'prix_min',
            'prix_max'
        ]);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

        $vehicule->update($data);

        return redirect()->route('admin.vehicules.index');
    }

    /* =========================
       DELETE
    ========================= */
    public function destroy($id)
    {
        Vehicule::destroy($id);
        return back();
    }
}