<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CocController extends Controller
{
    private function getTabConfig(string $tab): array
    {
        return match ($tab) {
            'policy' => [
                'tab'         => 'policy',
                'label'       => 'POLICY',
                'table'       => 'policy_table',
                'id_col'      => 'policy_id',
                'no_col'      => 'policy_no',
                'type_col'    => 'policy_type',
                'class_col'   => 'class',
                'status_col'  => 'policy_status',
                'has_type'    => true,
                'has_class'   => true,
                'placeholder' => 'SEARCH POLICY NUMBER, TYPE, CLASS, OR STATUS...',
                'add_btn'     => 'ADD POLICY SERIES',
                'no_header'   => 'POLICY NUMBER',
            ],
            'invoice' => [
                'tab'         => 'invoice',
                'label'       => 'INVOICE',
                'table'       => 'or_table',
                'id_col'      => 'or_id',
                'no_col'      => 'or_no',
                'type_col'    => null,
                'class_col'   => null,
                'status_col'  => 'status',
                'has_type'    => false,
                'has_class'   => false,
                'placeholder' => 'SEARCH INVOICE NUMBER OR STATUS...',
                'add_btn'     => 'ADD INVOICE SERIES',
                'no_header'   => 'INVOICE NUMBER',
            ],
            default => [
                'tab'         => 'coc',
                'label'       => 'COC',
                'table'       => 'coc_table',
                'id_col'      => 'coc_id',
                'no_col'      => 'coc_no',
                'type_col'    => 'coc_type',
                'class_col'   => 'class',
                'status_col'  => 'coc_status',
                'has_type'    => true,
                'has_class'   => true,
                'placeholder' => 'SEARCH COC NUMBER, TYPE, CLASS, OR STATUS...',
                'add_btn'     => 'ADD COC SERIES',
                'no_header'   => 'COC NUMBER',
            ],
        };
    }

    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['coc', 'policy', 'invoice'], true)
            ? $request->query('tab')
            : 'coc';

        $config = $this->getTabConfig($tab);
        $search = trim((string) $request->query('search', ''));

        $query = DB::table($config['table']);

        if ($search !== '') {
            $query->where(function ($q) use ($search, $config) {
                $q->where($config['no_col'], 'like', "%{$search}%")
                  ->orWhere($config['status_col'], 'like', "%{$search}%");

                if ($config['has_type']) {
                    $q->orWhere($config['type_col'], 'like', "%{$search}%");
                }
                if ($config['has_class']) {
                    $q->orWhere($config['class_col'], 'like', "%{$search}%");
                }
            });
        }

        $items = $query->orderByDesc($config['id_col'])
            ->paginate(10)
            ->appends([
                'tab'    => $tab,
                'search' => $search,
            ]);

        if ($request->ajax()) {
            return view('components.coc-table', [
                'items'  => $items,
                'config' => $config,
                'tab'    => $tab,
                'search' => $search,
            ]);
        }

        return view('coc.index', compact('items', 'config', 'tab', 'search'));
    }

    public function checkAvailability(Request $request)
    {
        $tab = in_array($request->query('tab'), ['coc', 'policy', 'invoice'], true)
            ? $request->query('tab')
            : 'coc';

        $config = $this->getTabConfig($tab);
        $start = (int) $request->query('start', 0);
        $end   = (int) $request->query('end', 0);

        if ($start <= 0 || $end <= 0 || $start > $end) {
            return response()->json([
                'available' => false,
                'message'   => 'Invalid series range.',
            ]);
        }

        if (($end - $start + 1) > 5000) {
            return response()->json([
                'available' => false,
                'message'   => 'Maximum of 5,000 series items per batch.',
            ]);
        }

        $existing = DB::table($config['table'])
            ->whereRaw("CAST({$config['no_col']} AS UNSIGNED) BETWEEN ? AND ?", [$start, $end])
            ->count();

        if ($existing > 0) {
            return response()->json([
                'available' => false,
                'message'   => "{$existing} {$config['label']} number(s) already exist in this range.",
            ]);
        }

        return response()->json([
            'available' => true,
            'message'   => 'Series range is available.',
        ]);
    }

    public function store(Request $request)
    {
        $tab = in_array($request->input('tab'), ['coc', 'policy', 'invoice'], true)
            ? $request->input('tab')
            : 'coc';

        $config = $this->getTabConfig($tab);

        $rules = [
            'start_no' => ['required', 'numeric', 'min:1'],
            'end_no'   => ['required', 'numeric', 'gte:start_no'],
        ];

        if ($config['has_type']) {
            $rules['vehicle_type'] = ['required', 'in:MC,TC,PC,CV'];
        }
        if ($config['has_class']) {
            $rules['class'] = ['required', 'in:ISAP,OICP'];
        }

        $validated = $request->validate($rules);

        $start = (int) $validated['start_no'];
        $end   = (int) $validated['end_no'];
        $padLength = strlen(trim((string) $request->input('start_no')));

        if (($end - $start + 1) > 5000) {
            return back()
                ->withInput()
                ->withErrors(['end_no' => 'Maximum of 5,000 series items per batch.']);
        }

        $now = now();
        $userId = Auth::id() ?? 1;
        $rows = [];
        $insertedCount = 0;

        for ($num = $start; $num <= $end; $num++) {
            $formattedNo = str_pad((string) $num, $padLength, '0', STR_PAD_LEFT);

            $row = [
                $config['no_col']     => $formattedNo,
                $config['status_col'] => 'Available',
                'created_by'          => $userId,
                'created_at'          => $now,
                'updated_at'          => $now,
            ];

            if ($config['has_type']) {
                $row[$config['type_col']] = strtoupper($validated['vehicle_type']);
            }
            if ($config['has_class']) {
                $row[$config['class_col']] = strtoupper($validated['class']);
            }

            $rows[] = $row;
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            $insertedCount += DB::table($config['table'])->insertOrIgnore($chunk);
        }

        return redirect()
            ->route('coc.index', ['tab' => $tab])
            ->with('success', "{$insertedCount} {$config['label']} series record(s) added.");
    }

    public function deleteSeries(Request $request)
    {
        $tab = in_array($request->input('tab'), ['coc', 'policy', 'invoice'], true)
            ? $request->input('tab')
            : 'coc';

        $config = $this->getTabConfig($tab);

        $validated = $request->validate([
            'start_no' => ['required', 'numeric', 'min:1'],
            'end_no'   => ['required', 'numeric', 'gte:start_no'],
        ]);

        $start = (int) $validated['start_no'];
        $end   = (int) $validated['end_no'];

        try {
            $deleted = DB::table($config['table'])
                ->whereRaw("CAST({$config['no_col']} AS UNSIGNED) BETWEEN ? AND ?", [$start, $end])
                ->whereRaw("UPPER(TRIM({$config['status_col']})) = 'AVAILABLE'")
                ->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('coc.index', ['tab' => $tab])
                ->withErrors(['delete_error' => "Cannot delete one or more {$config['label']} records because they are linked to existing transactions."]);
        }

        return redirect()
            ->route('coc.index', ['tab' => $tab])
            ->with('success', "{$deleted} available {$config['label']} record(s) deleted.");
    }
}