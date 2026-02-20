<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrajetController extends Controller
{
    private $quartiers = [
        'Guéliz', 'Hivernage', 'Massira', 'Daoudiat',
        'Agdal', 'Sidi Youssef', 'Mhamid', 'Targa'
    ];

    private $destinations = [
        'EMSI Centre', 'EMSI Guéliz'
    ];

    
    public function index()
    {
        $trajets = Trajet::with('conducteur')
            ->where('statut', 'Disponible')
            ->get();

        return view('trajets.index', compact('trajets'));
    }

   
    public function create()
    {
        if (!Auth::check() || Auth::user()->role !== 'conducteur') {
            return redirect()->route('home')
                             ->with('error', 'Seuls les conducteurs peuvent créer un trajet.');
        }

        return view('trajets.create', [
            'quartiers' => $this->quartiers,
            'destinations' => $this->destinations
        ]);
    }

  
    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'conducteur') {
            return redirect()->route('home')
                             ->with('error', 'Seuls les conducteurs peuvent créer un trajet.');
        }

        $request->validate([
            'depart' => 'required|in:' . implode(',', $this->quartiers),
            'destination' => 'required|in:' . implode(',', $this->destinations),
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
            'places_disponibles' => 'required|integer|min:1|max:4',
            'prix' => 'required|numeric|min:0',
            'telephone' => 'required|string',
            'commentaire' => 'nullable|string|max:255',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        Trajet::create([
            'conducteur_id' => Auth::id(),
            'depart' => $request->depart,
            'destination' => $request->destination,
            'date_depart' => $request->date_depart,
            'heure_depart' => $request->heure_depart,
            'places_disponibles' => $request->places_disponibles,
            'prix' => $request->prix,
            'telephone' => $request->telephone,
            'commentaire' => $request->commentaire,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'statut' => 'Disponible',
        ]);

        return redirect()
            ->route('trajets.index')
            ->with('success', 'Trajet publié avec succès');
    }

 
    public function terminer($id)
    {
        $trajet = Trajet::findOrFail($id);

      
        if ($trajet->conducteur_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }

      
        $trajet->statut = 'termine';
        $trajet->save();

        
        $trajet->reservations()
               ->where('statut', 'active')
               ->update(['statut' => 'terminee']);

        return redirect()->back()->with('success', 'Trajet terminé et toutes les réservations mises à jour.');
    }

   
    public function annuler($id)
    {
        $trajet = Trajet::findOrFail($id);

       
        if ($trajet->conducteur_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }

      
        $trajet->statut = 'annule';
        $trajet->save();

        
        $trajet->reservations()
               ->where('statut', 'active')
               ->update(['statut' => 'annulee']);

        return redirect()->back()->with('success', 'Trajet annulé et toutes les réservations mises à jour.');
    }
}
