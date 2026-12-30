<?php

namespace App\Http\Controllers;

use App\Models\Plante;
use App\Models\Type;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class JardinController extends Controller
{
    public function index(Request $request): View
    {
        return view('jardin.index', [
            'plantes' => $request->user()->plantes()->with('type')->orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('jardin.create', [
            'types' => Type::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->plantes()->create($this->validatePlant($request));

        return to_route('jardin.index')->with('status', 'Votre plante a été ajoutée.');
    }

    public function edit(Plante $plante): View
    {
        Gate::authorize('manage-plante', $plante);

        return view('jardin.edit', [
            'plante' => $plante,
            'types' => Type::orderBy('nom')->get(),
        ]);
    }

    public function update(Request $request, Plante $plante): RedirectResponse
    {
        Gate::authorize('manage-plante', $plante);

        $plante->update($this->validatePlant($request));

        return to_route('jardin.index')->with('status', 'Votre plante a été modifiée.');
    }

    public function destroy(Plante $plante): RedirectResponse
    {
        Gate::authorize('manage-plante', $plante);

        $plante->delete();

        return to_route('jardin.index')->with('status', 'Votre plante a été supprimée.');
    }

    private function validatePlant(Request $request): array
    {
        return $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'exposition' => 'required|string|max:255',
            'frequence_arrosage' => 'required|string|max:255',
            'type_id' => 'required|exists:types,id',
        ], [
            'nom.required' => 'Le nom de la plante est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'exposition.required' => 'L’exposition est obligatoire.',
            'frequence_arrosage.required' => 'La fréquence d’arrosage est obligatoire.',
            'type_id.required' => 'Le type de plante est obligatoire.',
            'type_id.exists' => 'Le type sélectionné n’existe pas.',
        ]);
    }
}
