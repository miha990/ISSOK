<?php

namespace App\Http\Controllers;

use App\Http\Requests\Trail\TrailStoreRequest;
use App\Http\Requests\Trail\TrailUpdateRequest;
use App\Models\Mountain;
use App\Models\Trail;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TrailController extends Controller
{
    public function index(Request $request): View|Factory|Application
    {
        $trails = Trail::query()
            ->with('mountain')
            ->when($request->filled('difficulty'),
                fn ($query) => $query->where('difficulty', $request->get('difficulty')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('trails/index', compact('trails'));
    }

    public function create(): View|Factory|Application
    {
        $mountains = Mountain::query()->orderBy('name')->get();

        return view('trails/create', compact('mountains'));
    }

    public function store(TrailStoreRequest $request): RedirectResponse
    {
        Trail::query()
            ->create($request->validated());

        return redirect()
            ->route('trails.index')
            ->with('success', 'Trail created successfully.');
    }

    public function edit(Trail $trail): View|Factory|Application
    {
        $mountains = Mountain::query()->orderBy('name')->get();

        return view('trails/edit', compact('trail', 'mountains'));
    }

    public function update(TrailUpdateRequest $request, Trail $trail): RedirectResponse
    {
        $trail->update($request->validated());

        return redirect()
            ->route('trails.index')
            ->with('success', 'Trail updated successfully.');
    }

    public function show(Trail $trail): View|Factory|Application
    {
        $trail->loadMissing('mountain');

        return view('trails/show', compact('trail'));
    }

    public function destroy(Trail $trail): RedirectResponse
    {
        $trail->delete();

        return redirect()
            ->route('trails.index')
            ->with('success', 'Trail deleted successfully.');
    }
}
