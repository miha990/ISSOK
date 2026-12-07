<?php

namespace App\Http\Controllers;

use App\Http\Requests\Mountain\MountainStoreRequest;
use App\Http\Requests\Mountain\MountainUpdateRequest;
use App\Models\Mountain;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;

class MountainController extends Controller
{
    public function index(): View|Factory|Application
    {
        $mountains = Mountain::query()
            ->latest()
            ->paginate(10);

        return view('mountains/index', compact('mountains'));
    }

    public function create(): View|Factory|Application
    {
        return view('mountains/create');
    }

    public function store(MountainStoreRequest $request): RedirectResponse
    {
        Mountain::query()
            ->create($request->validated());

        return redirect()
            ->route('mountains.index')
            ->with('success', 'Mountain created successfully.');
    }

    public function edit(Mountain $mountain): View|Factory|Application
    {
        return view('mountains/edit', compact('mountain'));
    }

    public function update(MountainUpdateRequest $request, Mountain $mountain): RedirectResponse
    {
        $mountain->update($request->validated());

        return redirect()
            ->route('mountains.index')
            ->with('success', 'Mountain updated successfully.');
    }

    public function show(Mountain $mountain): View|Factory|Application
    {
        $mountain->loadMissing('trails');

        return view('mountains/show', compact('mountain'));
    }

    public function destroy(Mountain $mountain): RedirectResponse
    {
        $mountain->trails()->delete();

        $mountain->delete();

        return redirect()
            ->route('mountains.index')
            ->with('success', 'Mountain deleted successfully.');
    }
}
