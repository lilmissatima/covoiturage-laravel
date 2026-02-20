<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;  
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
       
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:conducteur,passager',
        ]);

       
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        
        
        Auth::login($user);

       
        if ($user->role === 'conducteur') {
            return redirect()->route('trajets.create')
                ->with('success', 'Bienvenue conducteur ! Crée ton premier trajet.');
        } else {
            return redirect()->route('trajets.index')
                ->with('success', 'Bienvenue ! Voici les trajets disponibles.');
        }
    }
}
