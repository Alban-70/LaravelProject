<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class JardinController extends Controller
{
    public function index(Request $request): Response
    {
        $plantes = $request->user()->plantes()->with('type')->get();
        $types = Type::all();

        return Inertia::render('Jardin/Index', [
            'plantes' => $plantes,
            'types' => $types,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->plantes()->create($this->validatePlant($request));

        return to_route('jardin.index');
    }

    public function edit(Request $request, int $id): Response
    {
        $plante = $request->user()->plantes()->findOrFail($id);
        $types = Type::all();

        return Inertia::render('Jardin/Edit', [
            'plante' => $plante,
            'types' => $types,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $plante = $request->user()->plantes()->findOrFail($id);
        $plante->update($this->validatePlant($request));

        return to_route('jardin.index');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $plante = $request->user()->plantes()->findOrFail($id);
        $plante->delete();

        return to_route('jardin.index');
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
