<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetMaintenance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetMaintenanceController extends Controller
{
    public function index(Asset $asset)
    {
        $asset->load('maintenances.technician');

        $maintenances = $asset->maintenances()
            ->with('technician')
            ->latest('reported_at')
            ->paginate(10);

        return view('admin.assets.maintenances.index', compact(
            'asset',
            'maintenances'
        ));
    }

    public function create(Asset $asset)
    {
        $technicians = User::whereIn('role', ['it', 'admin'])
            ->orderBy('name')
            ->get();

        return view('admin.assets.maintenances.create', compact(
            'asset',
            'technicians'
        ));
    }

    public function store(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'reported_at' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'problem_description' => ['required', 'string'],
            'action_taken' => ['nullable', 'string'],
            'handled_by' => ['nullable', 'exists:users,id'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in([
                'pending',
                'in_progress',
                'completed',
            ])],
            'completed_at' => ['nullable', 'date', 'after_or_equal:reported_at'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($validated['status'] === 'completed' && empty($validated['completed_at'])) {
            $validated['completed_at'] = now()->toDateString();
        }

        $asset->maintenances()->create($validated);
        $this->syncAssetStatus($asset);

        return redirect()
            ->route('admin.assets.maintenances.index', $asset)
            ->with('success', 'Riwayat maintenance berhasil ditambahkan.');
    }

    public function edit(Asset $asset, AssetMaintenance $maintenance)
    {
        abort_unless($maintenance->asset_id === $asset->id, 404);

        $technicians = User::whereIn('role', ['it', 'admin'])
            ->orderBy('name')
            ->get();

        return view('admin.assets.maintenances.edit', compact(
            'asset',
            'maintenance',
            'technicians'
        ));
    }

    public function update(
        Request $request,
        Asset $asset,
        AssetMaintenance $maintenance
    ) {
        abort_unless($maintenance->asset_id === $asset->id, 404);

        $validated = $request->validate([
            'reported_at' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'problem_description' => ['required', 'string'],
            'action_taken' => ['nullable', 'string'],
            'handled_by' => ['nullable', 'exists:users,id'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in([
                'pending',
                'in_progress',
                'completed',
            ])],
            'completed_at' => ['nullable', 'date', 'after_or_equal:reported_at'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($validated['status'] === 'completed' && empty($validated['completed_at'])) {
            $validated['completed_at'] = now()->toDateString();
        }

        if ($validated['status'] !== 'completed') {
            $validated['completed_at'] = null;
        }

        $maintenance->update($validated);
        $this->syncAssetStatus($asset);

        return redirect()
            ->route('admin.assets.maintenances.index', $asset)
            ->with('success', 'Riwayat maintenance berhasil diperbarui.');
    }

    public function destroy(Asset $asset, AssetMaintenance $maintenance)
    {
        abort_unless($maintenance->asset_id === $asset->id, 404);

        $maintenance->delete();
        $this->syncAssetStatus($asset);

        return redirect()
            ->route('admin.assets.maintenances.index', $asset)
            ->with('success', 'Riwayat maintenance berhasil dihapus.');
    }

    private function syncAssetStatus(Asset $asset): void
    {
        if ($asset->status === 'retired') {
            return;
        }

        $maintenances = $asset->maintenances();

        if (!$maintenances->exists()) {
            return;
        }

        if ($asset->maintenances()->where('status', 'in_progress')->exists()) {
            $status = 'maintenance';
        } elseif ($asset->maintenances()->where('status', 'pending')->exists()) {
            $status = 'damaged';
        } else {
            $status = 'active';
        }

        $asset->update(['status' => $status]);
    }
}
