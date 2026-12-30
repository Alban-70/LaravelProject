<?php

namespace App\Http\Controllers;

use App\Models\Plante;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'plantes' => Plante::with(['type', 'user'])->latest('id')->take(4)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $typeId = $request->integer('type');
        $plantes = Plante::with(['type', 'user'])->orderBy('nom');

        if ($typeId > 0) {
            $plantes->where('type_id', $typeId);
        }

        return view('plantes.index', [
            'plantes' => $plantes->get(),
            'types' => Type::orderBy('nom')->get(),
            'typeId' => $typeId,
        ]);
    }

    public function show(Plante $plante): View
    {
        return view('plantes.show', [
            'plante' => $plante->load(['type', 'user', 'conseils.user']),
        ]);
    }
}
