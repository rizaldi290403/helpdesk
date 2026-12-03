<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $assets = Asset::with('agent')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('asset_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhereHas('agent', function ($agentQuery) use ($search) {
                            $agentQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.assets.index', compact('assets', 'search'));
    }

    public function create()
    {
        $agents = Agent::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.assets.create', compact('agents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_code' => ['required', 'string', 'max:100', 'unique:assets,asset_code'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:150'],
            'purchase_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'agent_id' => ['nullable', 'exists:agents,id'],
            'status' => ['required', Rule::in(['active', 'damaged', 'maintenance', 'retired'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        Asset::create($validated);

        return redirect()
            ->route('admin.assets.index')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(Asset $asset)
    {
        $agents = Agent::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.assets.edit', compact('asset', 'agents'));
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'asset_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('assets', 'asset_code')->ignore($asset->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:150'],
            'purchase_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'agent_id' => ['nullable', 'exists:agents,id'],
            'status' => ['required', Rule::in(['active', 'damaged', 'maintenance', 'retired'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $asset->update($validated);

        return redirect()
            ->route('admin.assets.index')
            ->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()
            ->route('admin.assets.index')
            ->with('success', 'Aset berhasil dihapus.');
    }
}
