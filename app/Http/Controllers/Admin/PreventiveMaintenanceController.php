<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\PreventiveMaintenance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PreventiveMaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $query = PreventiveMaintenance::with(['asset', 'technician'])
            ->latest('scheduled_date');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('asset', function ($asset) use ($search) {
                        $asset->where('asset_code', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        $maintenances = $query->paginate(10)->withQueryString();

        return view('admin.preventive-maintenances.index', compact('maintenances'));
    }

    public function create()
    {
        $assets = Asset::where('status', '!=', 'retired')
            ->orderBy('name')
            ->get();

        $technicians = User::whereIn('role', ['it', 'admin'])
            ->orderBy('name')
            ->get();

        return view('admin.preventive-maintenances.create', compact('assets', 'technicians'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'scheduled_date' => ['required', 'date'],
            'frequency' => ['required', Rule::in([
                'monthly', 'quarterly', 'semi_annual', 'annual',
            ])],
            'status' => ['required', Rule::in([
                'scheduled', 'in_progress', 'completed', 'postponed',
            ])],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'completed_at' => ['nullable', 'date', 'after_or_equal:scheduled_date'],
            'result' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($validated['status'] === 'completed' && empty($validated['completed_at'])) {
            $validated['completed_at'] = now()->toDateString();
        }

        PreventiveMaintenance::create($validated);

        return redirect()->route('admin.preventive-maintenances.index')
            ->with('success', 'Jadwal maintenance preventif berhasil ditambahkan.');
    }

    public function edit(PreventiveMaintenance $preventive_maintenance)
    {
        $assets = Asset::where('status', '!=', 'retired')
            ->orderBy('name')
            ->get();

        $technicians = User::whereIn('role', ['it', 'admin'])
            ->orderBy('name')
            ->get();

        return view('admin.preventive-maintenances.edit', [
            'maintenance' => $preventive_maintenance,
            'assets' => $assets,
            'technicians' => $technicians,
        ]);
    }

    public function update(Request $request, PreventiveMaintenance $preventive_maintenance)
    {
        $validated = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'scheduled_date' => ['required', 'date'],
            'frequency' => ['required', Rule::in([
                'monthly', 'quarterly', 'semi_annual', 'annual',
            ])],
            'status' => ['required', Rule::in([
                'scheduled', 'in_progress', 'completed', 'postponed',
            ])],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'completed_at' => ['nullable', 'date', 'after_or_equal:scheduled_date'],
            'result' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($validated['status'] === 'completed' && empty($validated['completed_at'])) {
            $validated['completed_at'] = now()->toDateString();
        }

        if ($validated['status'] !== 'completed') {
            $validated['completed_at'] = null;
        }

        $preventive_maintenance->update($validated);

        return redirect()->route('admin.preventive-maintenances.index')
            ->with('success', 'Jadwal maintenance preventif berhasil diperbarui.');
    }

    public function destroy(PreventiveMaintenance $preventive_maintenance)
    {
        $preventive_maintenance->delete();

        return redirect()->route('admin.preventive-maintenances.index')
            ->with('success', 'Jadwal maintenance preventif berhasil dihapus.');
    }
}
