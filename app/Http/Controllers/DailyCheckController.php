<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\DailyCheck;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\DailyCheckReport;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DailyCheckController extends Controller
{

    public function index(Request $request)
    {
        $request->validate([
            'date' => ['nullable', 'date'],
            'month' => ['nullable', 'date_format:Y-m'],
            'cubicle' => ['nullable', 'string', 'max:50'],
        ]);
    
        $date = $request->input('date', now()->toDateString());
        $cubicle = $request->input('cubicle');
    
        // Pemeriksaan pada tanggal terpilih
        $checks = DailyCheck::query()
            ->whereDate('check_date', $date)
            ->whereHas('agent', function ($query) {
                $query->where('is_active', true);
            });
        
        $checkedCount = (clone $checks)->count();
        
        $summary = [
            'total' => 5,
            'ok' => (clone $checks)->where('status', 'ok')->count(),
            'problem' => (clone $checks)->where('status', 'problem')->count(),
            'unchecked' => max(0, 5 - $checkedCount),
        ];
    
        // Hanya agen yang benar-benar diperiksa
        $agents = Agent::query()
            ->where('is_active', true)
            ->whereHas('dailyChecks', function ($query) use ($date) {
                $query->whereDate('check_date', $date);
            })
            ->when($cubicle, function ($query) use ($cubicle) {
                $query->where('cubicle', $cubicle);
            })
            ->with([
                'dailyChecks' => function ($query) use ($date) {
                    $query->whereDate('check_date', $date)
                        ->with('examiner');
                },
            ])
            ->orderBy('cubicle')
            ->orderBy('name')
            ->get();
            
        // Keterangan dan pengirim laporan harian
        $report = DailyCheckReport::with('submitter')
            ->whereDate('check_date', $date)
            ->first();
            
        $cubicles = Agent::where('is_active', true)
            ->whereNotNull('cubicle')
            ->where('cubicle', '!=', '')
            ->distinct()
            ->orderBy('cubicle')
            ->pluck('cubicle');
            
        // Kalender
        $month = $request->input('month', now()->format('Y-m'));
            
        $monthStart = Carbon::createFromFormat('!Y-m', $month);
        $monthEnd = $monthStart->copy()->endOfMonth();
            
        $dailyCounts = DailyCheck::query()
            ->whereBetween('check_date', [
                $monthStart->toDateString(),
                $monthEnd->toDateString(),
            ])
            ->whereHas('agent', function ($query) {
                $query->where('is_active', true);
            })
            ->selectRaw('check_date, COUNT(*) as checked_count')
            ->groupBy('check_date')
            ->pluck('checked_count', 'check_date');
        
        $dailyExplanations = DailyCheckReport::query()
            ->whereBetween('check_date', [
                $monthStart->toDateString(),
                $monthEnd->toDateString(),
            ])
            ->get()
            ->mapWithKeys(function ($item) {
                return [
                    $item->check_date->toDateString() =>
                        trim((string) $item->explanation) !== '',
                ];
            });
        
        $calendarDays = [];
        
        // Posisi kosong sebelum tanggal 1
        for ($i = 0; $i < $monthStart->dayOfWeek; $i++) {
            $calendarDays[] = null;
        }
    
        // Isi kalender
        for ($day = 1; $day <= $monthEnd->day; $day++) {
            $calendarDate = $monthStart->copy()
                ->day($day)
                ->toDateString();
        
            $checkedCount = (int) ($dailyCounts[$calendarDate] ?? 0);
            $hasExplanation = (bool) ($dailyExplanations[$calendarDate] ?? false);
        
            if ($checkedCount === 0) {
                $status = 'none';
            } elseif ($checkedCount >= 5 || $hasExplanation) {
                $status = 'complete';
            } else {
                $status = 'partial';
            }
        
            $calendarDays[] = [
                'day' => $day,
                'date' => $calendarDate,
                'checked' => $checkedCount,
                'status' => $status,
            ];
        }
    
        // Lengkapi baris terakhir kalender
        while (count($calendarDays) % 7 !== 0) {
            $calendarDays[] = null;
        }
    
        $monthLabel = $monthStart->format('F Y');
        $previousMonth = $monthStart->copy()->subMonth()->format('Y-m');
        $nextMonth = $monthStart->copy()->addMonth()->format('Y-m');
    
        return view('daily-checks.index', compact(
            'agents',
            'report',
            'date',
            'cubicle',
            'cubicles',
            'summary',
            'calendarDays',
            'month',
            'monthLabel',
            'previousMonth',
            'nextMonth'
        ));
    }


    public function create()
    {
        $agents = Agent::where('is_active', true)
            ->orderBy('cubicle')
            ->orderBy('name')
            ->get();

        $date = now()->toDateString();

        return view('daily-checks.create', compact('agents', 'date'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'check_date' => ['required', 'date'],
            'checks' => ['required', 'array', 'min:1', 'max:5'],
            'checks.*.agent_id' => [
                'required',
                'distinct',
                Rule::exists('agents', 'id')->where('is_active', true),
            ],
            'checks.*.status' => ['required', 'in:ok,problem'],
            'checks.*.damage_note' => ['nullable', 'string', 'max:2000'],
            'explanation' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $existingCount = DailyCheck::whereDate(
                'check_date',
                $data['check_date']
            )->count();

            $newAgentIds = collect($data['checks'])
                ->pluck('agent_id')
                ->unique();

            $additionalCount = $newAgentIds
                ->filter(function ($agentId) use ($data) {
                    return ! DailyCheck::where('check_date', $data['check_date'])
                        ->where('agent_id', $agentId)
                        ->exists();
                })
                ->count();

            $totalCount = $existingCount + $additionalCount;

            if ($totalCount > 5) {
                throw ValidationException::withMessages([
                    'checks' => 'Maksimal 5 agen yang dapat diperiksa dalam satu hari.',
                ]);
            }

            if ($totalCount < 5 && empty(trim($data['explanation'] ?? ''))) {
                throw ValidationException::withMessages([
                    'explanation' => 'Keterangan wajib diisi jika agen yang diperiksa kurang dari 5 orang.',
                ]);
            }

            foreach ($data['checks'] as $check) {
                DailyCheck::updateOrCreate(
                    [
                        'agent_id' => $check['agent_id'],
                        'check_date' => $data['check_date'],
                    ],
                    [
                        'status' => $check['status'],
                        'damage_note' => $check['damage_note'] ?? null,
                        'checked_by' => $request->user()->id,
                    ]
                );
            }

            DailyCheckReport::updateOrCreate(
                ['check_date' => $data['check_date']],
                [
                    'explanation' => $data['explanation'] ?? null,
                    'submitted_by' => $request->user()->id,
                ]
            );
        });

        return redirect()
            ->route('daily-checks.index', ['date' => $data['check_date']])
            ->with('status', 'Pemeriksaan harian berhasil disimpan.');
    }
}
