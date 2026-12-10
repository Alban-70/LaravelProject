<?php

namespace App\Http\Controllers;

use App\Models\Plante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConseilController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Conseils/Create', [
            'plantes' => Plante::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->conseils()->create($this->validateConseil($request));

        return to_route('home');
    }

    public function edit(Request $request, int $id): Response
    {
        $conseil = $request->user()->conseils()->findOrFail($id);

        return Inertia::render('Conseils/Edit', [
            'conseil' => $conseil,
            'plantes' => Plante::all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $conseil = $request->user()->conseils()->findOrFail($id);
        $conseil->update($this->validateConseil($request));

        return to_route('home');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $conseil = $request->user()->conseils()->findOrFail($id);
        $conseil->delete();

        return to_route('home');
    }

    private function validateConseil(Request $request): array
    {
        return $request->validate([
            'plante_id' => 'required|exists:plantes,id',
            'contenu' => 'required|string',
        ], [
            'plante_id.required' => 'La plante est obligatoire.',
            'plante_id.exists' => 'La plante sélectionnée n’existe pas.',
            'contenu.required' => 'Le conseil est obligatoire.',
        ]);
    }
}
