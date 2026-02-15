<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; // Assure-toi d’avoir créé un modèle Post

class PostController extends Controller
{
    /**
     * Stocke un nouveau post dans la base de données.
     */
    public function store(Request $request)
    {
        // Valider le formulaire
        $request->validate([
            'content' => 'required|string|max:500',
        ]);

        // Créer un nouveau post associé à l'utilisateur connecté
        Post::create([
            'user_id' => $request->user()->id,
            'content' => $request->content,
        ]);

        // Rediriger vers le dashboard avec un message
        return redirect()->route('dashboard')->with('success', 'Post publié avec succès !');
    }
}
