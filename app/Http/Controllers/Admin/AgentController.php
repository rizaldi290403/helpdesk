<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        $agents = Agent::withCount('dailyChecks')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.agents.index', compact('agents'));
    }

    public function create()
    {
        return view('admin.agents.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'extension' => ['nullable', 'string', 'max:50'],
            'cubicle' => ['nullable', 'string', 'max:50'],
        ]);

        $data['is_active'] = true;

        Agent::create($data);

        return redirect()->route('admin.agents.index')
            ->with('status', 'Data agen berhasil ditambahkan.');
    }

    public function edit(Agent $agent)
    {
        return view('admin.agents.edit', compact('agent'));
    }

    public function update(Request $request, Agent $agent)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'extension' => ['nullable', 'string', 'max:50'],
            'cubicle' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $agent->update($data);

        return redirect()->route('admin.agents.index')
            ->with('status', 'Data agen berhasil diperbarui.');
    }

    public function destroy(Agent $agent)
    {
        if ($agent->dailyChecks()->exists()) {
            return back()->with(
                'error',
                'Agen memiliki riwayat pemeriksaan dan tidak bisa dihapus.'
            );
        }

        $agent->delete();

        return redirect()->route('admin.agents.index')
            ->with('status', 'Data agen berhasil dihapus.');
    }
}
