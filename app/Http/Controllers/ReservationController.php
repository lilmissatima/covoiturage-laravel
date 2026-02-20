<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Trajet;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
 
    public function create($trajetId)
    {
        $trajet = Trajet::findOrFail($trajetId);

        if (!Auth::check() || Auth::user()->role !== 'passager') {
            return redirect()->route('login')->with('error', 'Vous devez être connecté en tant que passager pour réserver.');
        }

        return view('reservations.create', compact('trajet'));
    }

   
    public function store(Request $request, $trajetId)
    {
        $trajet = Trajet::findOrFail($trajetId);

        if (!Auth::check() || Auth::user()->role !== 'passager') {
            return redirect()->route('login')->with('error', 'Vous devez être connecté en tant que passager pour réserver.');
        }

        $request->validate([
            'places_reservees' => 'required|integer|min:1|max:' . $trajet->places_disponibles,
        ]);

        $reservation = Reservation::create([
            'trajet_id' => $trajet->id,
            'passager_id' => Auth::id(),
            'places_reservees' => $request->places_reservees,
            'statut' => 'active', 
        ]);

        
        $trajet->places_disponibles -= $reservation->places_reservees;
        $trajet->save();

        return redirect()->route('trajets.index')->with('success', 'Réservation effectuée avec succès !');
    }

   
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'passager') {
            return redirect()->route('login')->with('error', 'Vous devez être connecté en tant que passager pour voir vos réservations.');
        }

        $reservations = Reservation::where('passager_id', Auth::id())
                                   ->with('trajet.conducteur')
                                   ->get();

        return view('reservations.index', compact('reservations'));
    }

    
    public function annuler($id)
    {
        $reservation = Reservation::findOrFail($id);

        if ($reservation->passager_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }

        if ($reservation->statut !== 'active') {
            return redirect()->back()->with('error', 'Cette réservation ne peut plus être annulée.');
        }

        $trajet = $reservation->trajet;
        $trajet->places_disponibles += $reservation->places_reservees;
        $trajet->save();

      
        $reservation->update([
            'statut' => 'annulee',
            'annulee_a' => now(),
            'annulee_par' => 'passager',
        ]);

        return redirect()->back()->with('success', 'Réservation annulée avec succès !');
    }

    
    public function terminer($id)
    {
        $reservation = Reservation::findOrFail($id);

        if ($reservation->passager_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }

        if ($reservation->statut !== 'active') {
            return redirect()->back()->with('error', 'Impossible de terminer cette réservation.');
        }

        $reservation->update([
            'statut' => 'terminee',
        ]);

        return redirect()->back()->with('success', 'Trajet marqué comme terminé !');
    }
}
