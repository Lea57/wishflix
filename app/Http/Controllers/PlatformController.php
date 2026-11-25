<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use App\Http\Requests\StorePlatformRequest;
use App\Http\Requests\UpdatePlatformRequest;

class PlatformController extends Controller
{
    public function index()
    {
        $platforms = Platform::withCount('games')->orderBy('name')->get();

        return view('platforms.index', compact('platforms'));
    }

    public function create()
    {
        return view('platforms.create');
    }

    public function store(StorePlatformRequest $request)
    {
        Platform::create($request->validated());

        return redirect()
            ->route('platforms.index')
            ->with('success', 'Plateforme créée avec succès !');
    }

    public function edit(Platform $platform)
    {
        return view('platforms.edit', compact('platform'));
    }

    public function update(UpdatePlatformRequest $request, Platform $platform)
    {
        $platform->update($request->validated());

        return redirect()
            ->route('platforms.index')
            ->with('success', 'Plateforme modifiée avec succès !');
    }

    public function destroy(Platform $platform)
    {
        $platform->games()->detach();

        $platform->delete();

        return redirect()
            ->route('platforms.index')
            ->with('success', 'Plateforme supprimée avec succès !');
    }
}
