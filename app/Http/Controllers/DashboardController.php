<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $types = ['MC', 'PC', 'TC', 'CV'];

        // Sa database mo:
        // coc_type = MC, PC, TC, CV
        // class    = ISAP, OICP
        $rows = DB::table('coc_table')
            ->select('coc_type', 'class', 'coc_status', DB::raw('COUNT(*) as total'))
            ->groupBy('coc_type', 'class', 'coc_status')
            ->get();

        // Overall per vehicle type (MC, PC, TC, CV)
        $data = [];

        // Breakdown per provider (ISAP at OICP) -> per vehicle type (MC, PC, TC, CV)
        $breakdown = [
            'ISAP' => [],
            'OICP' => [],
        ];

        foreach ($types as $type) {
            $data[$type] = [
                'available' => 0,
                'used'      => 0,
            ];

            foreach (['ISAP', 'OICP'] as $provider) {
                $breakdown[$provider][$type] = [
                    'available' => 0,
                    'used'      => 0,
                ];
            }
        }

        foreach ($rows as $row) {
            $type     = strtoupper(trim((string) ($row->coc_type ?? '')));
            $provider = strtoupper(trim((string) ($row->class ?? '')));
            $status   = strtolower(trim((string) ($row->coc_status ?? '')));
            $total    = (int) ($row->total ?? 0);

            if (!in_array($type, $types, true)) {
                continue;
            }

            if ($status === 'available') {
                $data[$type]['available'] += $total;
                if (isset($breakdown[$provider][$type])) {
                    $breakdown[$provider][$type]['available'] += $total;
                }
            } elseif ($status === 'used') {
                $data[$type]['used'] += $total;
                if (isset($breakdown[$provider][$type])) {
                    $breakdown[$provider][$type]['used'] += $total;
                }
            }
        }

        $isapAvailableTotal = array_sum(array_column($breakdown['ISAP'], 'available'));
        $oicpAvailableTotal = array_sum(array_column($breakdown['OICP'], 'available'));

        $todayTransactionsCount = DB::table('ctpl_issuances')
            ->whereDate('created_at', Carbon::today())
            ->count();

        return view('dashboard', compact(
            'data',
            'breakdown',
            'isapAvailableTotal',
            'oicpAvailableTotal',
            'todayTransactionsCount'
        ));
    }
}