<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.auth.login');
    }

    public function loginProcess(Request $request)
    {
        // 1. Valider les données du formulaire
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Récupérer les identifiants
        $credentials = $request->only('email', 'password');

        // 3. Tenter de connecter l'utilisateur
        if (Auth::attempt($credentials)) {

            // 4. VÉRIFICATION CRUCIALE : L'utilisateur est-il un admin ?
            if (Auth::user()->is_admin) {
                $request->session()->regenerate(); // Régénère la session
                return redirect()->intended('/admin/dashboard'); // Redirige vers le dashboard
            }

            // Si c'est un utilisateur normal, on le déconnecte et on renvoie une erreur
            Auth::logout();
            return back()->withErrors([
                'email' => 'Vous n\'avez pas les permissions administrateur.',
            ])->onlyInput('email');
        }

        // 5. Si l'authentification échoue (mauvais email ou mdp)
        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas.',
        ])->onlyInput('email');
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function usersManagement()
    {
        return view('admin.users-management');
    }
    public function resultsValidation()
    {
        return view('admin.results-validation');
    }
    public function geography()
    {
        return view('admin.geography');
    }
}
