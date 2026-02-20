<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'conducteur') {
                return redirect()->route('trajets.create');
            } else {
                return redirect()->route('trajets.index');
            }
        }

        return view('home');
    }
}
