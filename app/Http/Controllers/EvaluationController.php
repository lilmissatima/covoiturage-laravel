<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\User;
use App\Models\Trajet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
   
    public function create($trajet_id)
    {
      
        if (!Auth::check() || Auth::user()->role !== 'passager') {
            return redirect()->route('login')->with('error', 'Vous devez être connecté en tant que passager pour évaluer.');
        }

        $trajet = Trajet::with('conducteur')->findOrFail($trajet_id);

        return view('evaluations.create', compact('trajet'));
    }

  
    public function store(Request $request, $trajet_id)
    {
        
        if (!Auth::check() || Auth::user()->role !== 'passager') {
            return redirect()->route('login')->with('error', 'Vous devez être connecté en tant que passager pour évaluer.');
        }

        $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:255',
        ]);

        $trajet = Trajet::with('conducteur')->findOrFail($trajet_id);

        $evaluateur_id = Auth::id();          
        $user_id = $trajet->conducteur_id;    

        if (!$user_id) {
            return back()->withErrors(['error' => 'Impossible de trouver le conducteur pour ce trajet.']);
        }

        Evaluation::create([
            'evaluateur_id' => $evaluateur_id,
            'user_id'       => $user_id,
            'trajet_id'     => $trajet->id,
            'note'          => $request->note,
            'commentaire'   => $request->commentaire,
            'type'          => 'conducteur',
        ]);


        $this->updateMoyenne($user_id);

        return redirect()->back()->with('success', 'Évaluation enregistrée !');
    }

    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'passager') {
            return redirect()->route('login')->with('error', 'Vous devez être connecté en tant que passager pour voir vos évaluations.');
        }

        $evaluations = Evaluation::where('evaluateur_id', Auth::id()) ->with('trajet', 'user') ->get();

        return view('evaluations.index', compact('evaluations'));
    }

    
    protected function updateMoyenne($user_id)
    {
        $user = User::findOrFail($user_id);

        $user->moyenne_conducteur = Evaluation::where('user_id', $user_id)
            ->where('type', 'conducteur')
            ->avg('note');

        $user->nb_trajets_conducteur = Evaluation::where('user_id', $user_id)
            ->where('type', 'conducteur')
            ->count();

        $user->save();
    }
}
