<?php

namespace App\Http\Controllers;

use App\Models\Plante;
use Inertia\Inertia;
use Inertia\Response;

class CatalogueController extends Controller
{
    public function index(): Response
    {
        $plantes = Plante::with(['type', 'conseils'])->get();

        return Inertia::render('Catalogue', [
            'plantes' => $plantes,
        ]);
    }
}
