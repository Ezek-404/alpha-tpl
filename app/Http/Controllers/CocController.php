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
        $defaultAgentId = 12;
        $rows = [];
        $insertedCount = 0;

        for ($num = $start; $num <= $end; $num++) {
            $formattedNo = str_pad((string) $num, $padLength, '0', STR_PAD_LEFT);

            $row = [
                $config['no_col']     => $formattedNo,
                $config['status_col'] => 'Available',
                'agent_id'            => $defaultAgentId,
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

    public function inspectCancelItem(Request $request)
    {
        $type = strtolower(trim((string) $request->query('type', '')));
        $no   = trim((string) $request->query('no', ''));

        if ($no === '' || !in_array($type, ['coc', 'policy', 'or'], true)) {
            return response()->json([
                'found' => false,
            ]);
        }

        [$table, $noCol, $statusCol] = match ($type) {
            'coc'    => ['coc_table', 'coc_no', 'coc_status'],
            'policy' => ['policy_table', 'policy_no', 'policy_status'],
            'or'     => ['or_table', 'or_no', 'status'],
        };

        $row = DB::table($table . ' as t')
            ->leftJoin('agents as a', 't.agent_id', '=', 'a.id')
            ->whereRaw("TRIM(t.{$noCol}) = ?", [$no])
            ->select(
                "t.{$noCol} as item_no",
                "t.{$statusCol} as status",
                't.agent_id',
                'a.name as agent_name'
            )
            ->first();

        if (!$row) {
            return response()->json([
                'found'    => true,
                'exists'   => false,
                'agent_id' => null,
                'message'  => 'NOT FOUND IN DATABASE',
            ]);
        }

        $statusVal = strtoupper(trim((string) ($row->status ?? 'AVAILABLE')));
        $agentId = !is_null($row->agent_id) && $row->agent_id !== '' ? (int) $row->agent_id : null;
        $agentLabel = $row->agent_name
            ? strtoupper(trim((string) $row->agent_name)) . (!is_null($agentId) ? " (#{$agentId})" : '')
            : (!is_null($agentId) ? "AGENT #{$agentId}" : 'UNASSIGNED');

        $canCancel = in_array($statusVal, ['USED', 'ASSIGNED'], true);

        return response()->json([
            'found'      => true,
            'exists'     => true,
            'can_cancel' => $canCancel,
            'status'     => $statusVal,
            'agent_id'   => $agentId,
            'agent_name' => $agentLabel,
            'message'    => "STATUS: {$statusVal} | ASSIGNED TO: {$agentLabel}",
        ]);
    }

    public function cancelPolicy(Request $request)
    {
        $validated = $request->validate([
            'coc_no'    => ['required', 'string', 'max:100'],
            'policy_no' => ['required', 'string', 'max:100'],
            'or_no'     => ['nullable', 'string', 'max:100'],
        ], [
            'coc_no.required'    => 'Kailangan ilagay ang COC Number.',
            'policy_no.required' => 'Kailangan ilagay ang Policy Number.',
        ]);

        $cocNo    = trim((string) $validated['coc_no']);
        $policyNo = trim((string) $validated['policy_no']);
        $orNo     = isset($validated['or_no']) ? trim((string) $validated['or_no']) : '';
        $tab      = in_array($request->input('tab'), ['coc', 'policy', 'invoice'], true)
            ? $request->input('tab')
            : 'coc';

        DB::beginTransaction();

        try {
            $cocRow = DB::table('coc_table')
                ->whereRaw('TRIM(coc_no) = ?', [$cocNo])
                ->lockForUpdate()
                ->first();

            if (!$cocRow) {
                throw new \Exception("Hindi nahanap ang COC Number na {$cocNo} sa coc_table.");
            }

            $cocStatusUpper = strtoupper(trim((string) ($cocRow->coc_status ?? '')));
            if (!in_array($cocStatusUpper, ['USED', 'ASSIGNED'], true)) {
                throw new \Exception("Hindi ma-cancel ang COC {$cocNo} ({$cocRow->coc_status}). Dapat Used o Assigned lang.");
            }

            $policyRow = DB::table('policy_table')
                ->whereRaw('TRIM(policy_no) = ?', [$policyNo])
                ->lockForUpdate()
                ->first();

            if (!$policyRow) {
                throw new \Exception("Hindi nahanap ang Policy Number na {$policyNo} sa policy_table.");
            }

            $policyStatusUpper = strtoupper(trim((string) ($policyRow->policy_status ?? '')));
            if (!in_array($policyStatusUpper, ['USED', 'ASSIGNED'], true)) {
                throw new \Exception("Hindi ma-cancel ang Policy {$policyNo} ({$policyRow->policy_status}). Dapat Used o Assigned lang.");
            }

            $cocAgentId = !is_null($cocRow->agent_id) && $cocRow->agent_id !== '' ? (int) $cocRow->agent_id : null;
            $policyAgentId = !is_null($policyRow->agent_id) && $policyRow->agent_id !== '' ? (int) $policyRow->agent_id : null;

            if ($cocAgentId !== $policyAgentId) {
                throw new \Exception('AGENT MISMATCH: DAPAT PARE-PAREHO ANG AGENT ID NG COC, POLICY, AT OR.');
            }

            $orRow = null;
            if ($orNo !== '') {
                $orRow = DB::table('or_table')
                    ->whereRaw('TRIM(or_no) = ?', [$orNo])
                    ->lockForUpdate()
                    ->first();

                if (!$orRow) {
                    throw new \Exception("Hindi nahanap ang OR Number na {$orNo} sa or_table.");
                }

                $orStatusUpper = strtoupper(trim((string) ($orRow->status ?? '')));
                if (!in_array($orStatusUpper, ['USED', 'ASSIGNED'], true)) {
                    throw new \Exception("Hindi ma-cancel ang OR {$orNo} ({$orRow->status}). Dapat Used o Assigned lang.");
                }

                $orAgentId = !is_null($orRow->agent_id) && $orRow->agent_id !== '' ? (int) $orRow->agent_id : null;
                if ($cocAgentId !== $orAgentId) {
                    throw new \Exception('AGENT MISMATCH: DAPAT PARE-PAREHO ANG AGENT ID NG COC, POLICY, AT OR.');
                }
            }

            $now = now();

            DB::table('coc_table')
                ->where('coc_id', $cocRow->coc_id)
                ->update([
                    'coc_status' => 'Cancelled',
                    'updated_at' => $now,
                ]);

            DB::table('policy_table')
                ->where('policy_id', $policyRow->policy_id)
                ->update([
                    'policy_status' => 'Cancelled',
                    'updated_at'    => $now,
                ]);

            if ($orRow) {
                DB::table('or_table')
                    ->where('or_id', $orRow->or_id)
                    ->update([
                        'status'     => 'Cancelled',
                        'updated_at' => $now,
                    ]);
            }

            DB::commit();

            $message = "Na-cancel na ang Policy {$policyNo} at COC {$cocNo}" . ($orRow ? " at OR {$orNo}." : ".");

            return redirect()
                ->route('coc.index', ['tab' => $tab])
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->route('coc.index', ['tab' => $tab])
                ->withInput()
                ->withErrors(['delete_error' => $e->getMessage()]);
        }
    }
}