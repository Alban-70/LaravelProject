<?php

namespace App\Http\Controllers;

use App\Models\Conseil;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ConseilController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plante_id' => 'required|exists:plantes,id',
            'contenu' => 'required|string',
        ], [
            'plante_id.required' => 'La plante est obligatoire.',
            'plante_id.exists' => 'La plante sélectionnée n’existe pas.',
            'contenu.required' => 'Le conseil est obligatoire.',
        ]);

        $conseil = $request->user()->conseils()->create($validated);

        return to_route('plantes.show', $conseil->plante_id)->with('status', 'Votre conseil a été publié.');
    }

    public function edit(Conseil $conseil): View
    {
        Gate::authorize('manage-conseil', $conseil);

        return view('conseils.edit', [
            'conseil' => $conseil,
        ]);
    }

    public function update(Request $request, Conseil $conseil): RedirectResponse
    {
        Gate::authorize('manage-conseil', $conseil);

        $conseil->update($request->validate([
            'contenu' => 'required|string',
        ], [
            'contenu.required' => 'Le conseil est obligatoire.',
        ]));

        return to_route('plantes.show', $conseil->plante_id)->with('status', 'Votre conseil a été modifié.');
    }

    public function destroy(Conseil $conseil): RedirectResponse
    {
        Gate::authorize('manage-conseil', $conseil);

        $conseil->delete();

        return to_route('plantes.show', $conseil->plante_id)->with('status', 'Votre conseil a été supprimé.');
    }
}
