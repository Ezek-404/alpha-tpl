<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $agentId = $request->query('agent_id', '');
        $search  = trim((string) $request->query('search', ''));

        $agents = DB::table('agents')
            ->where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $query = DB::table('orders_table as o')
            ->join('agents as a', 'o.agent_id', '=', 'a.id')
            ->select(
                'o.*',
                'a.name as agent_name',
                'a.branch as agent_branch'
            );

        if ($agentId !== '') {
            $query->where('o.agent_id', (int) $agentId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('o.order_id', 'like', "%{$search}%")
                  ->orWhere('o.status', 'like', "%{$search}%")
                  ->orWhere('a.name', 'like', "%{$search}%");
            });
        }

        $orders = $query->orderByDesc('o.order_id')
            ->paginate(10)
            ->appends([
                'agent_id' => $agentId,
                'search'   => $search,
            ]);

        $orderIds = $orders->pluck('order_id')->filter()->all();
        $itemsByOrder = collect();

        if (!empty($orderIds)) {
            $itemsByOrder = DB::table('order_items_table')
                ->whereIn('order_id', $orderIds)
                ->orderBy('order_item_id', 'asc')
                ->get()
                ->groupBy('order_id');
        }

        $orders->getCollection()->transform(function ($ord) use ($itemsByOrder) {
            $orderItems = $itemsByOrder->get($ord->order_id, collect());

            $ord->ordered_policy_qty = (int) $orderItems
                ->filter(fn ($it) => strtoupper(trim((string) $it->item_type)) === 'POLICY')
                ->sum('quantity');

            $ord->items_list = $orderItems->map(function ($it) {
                $qty = (int) ($it->quantity ?? 0);
                return [
                    'order_item_id' => $it->order_item_id,
                    'item_type'     => strtoupper(trim((string) ($it->item_type ?? ''))),
                    'vehicle_type'  => $it->vehicle_type ? strtoupper(trim((string) $it->vehicle_type)) : '—',
                    'class'         => $it->class ? strtoupper(trim((string) $it->class)) : '—',
                    'quantity'      => $qty,
                    'pads'          => rtrim(rtrim(number_format($qty / 50, 2, '.', ''), '0'), '.'),
                    'start_no'      => $it->start_no ?: '—',
                    'end_no'        => $it->end_no ?: '—',
                    'is_validated'  => (bool) ($it->is_validated ?? false),
                ];
            })->values()->all();

            return $ord;
        });

        $activeOrderId = $request->query('open_transmittal');
        $activeOrder   = null;
        $activeItems   = collect();

        if ($activeOrderId) {
            $activeOrder = DB::table('orders_table as o')
                ->join('agents as a', 'o.agent_id', '=', 'a.id')
                ->where('o.order_id', (int) $activeOrderId)
                ->select('o.*', 'a.name as agent_name', 'a.branch as agent_branch')
                ->first();

            if ($activeOrder) {
                $activeItems = DB::table('order_items_table')
                    ->where('order_id', $activeOrder->order_id)
                    ->orderBy('order_item_id', 'asc')
                    ->get();
            }
        }

        return view('orders.index', compact(
            'orders',
            'agents',
            'agentId',
            'search',
            'activeOrder',
            'activeItems'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'agent_id'                        => ['required', 'integer', 'exists:agents,id'],
            'order_date'                      => ['required', 'date'],
            'or_qty'                          => ['nullable', 'integer', 'min:0'],
            'plastic_qty'                     => ['nullable', 'integer', 'min:0'],
            'remarks'                         => ['nullable', 'string', 'max:255'],
            'vehicles'                        => ['required', 'array'],
            'vehicles.*.*.enabled'            => ['nullable'],
            'vehicles.*.*.qty'                => ['nullable', 'integer', 'min:1'],
        ]);

        $selectedVehicles = [];
        foreach (['MC', 'PC', 'CV', 'TC'] as $vType) {
            foreach (['OICP', 'ISAP'] as $cls) {
                $row = $validated['vehicles'][$vType][$cls] ?? [];
                $isEnabled = !empty($row['enabled']) && (string) $row['enabled'] !== '0';

                if ($isEnabled) {
                    if (empty($row['qty']) || (int) $row['qty'] < 1) {
                        return back()
                            ->withInput()
                            ->withErrors(["vehicles.{$vType}.{$cls}.qty" => "Ilagay ang pieces para sa {$vType} ({$cls})."]);
                    }

                    $selectedVehicles[] = [
                        'vehicle_type' => $vType,
                        'class'        => $cls,
                        'qty'          => (int) $row['qty'],
                    ];
                }
            }
        }

        $orQty      = (int) ($validated['or_qty'] ?? 0);
        $plasticQty = (int) ($validated['plastic_qty'] ?? 0);

        if (empty($selectedVehicles) && $orQty <= 0 && $plasticQty <= 0) {
            return back()
                ->withInput()
                ->withErrors(['order_error' => 'Mag-check ng kahit isang OICP/ISAP row sa MC, PC, CV, TC o maglagay ng OR / Plastic quantity.']);
        }

        DB::beginTransaction();

        try {
            $agent = DB::table('agents')->where('id', (int) $validated['agent_id'])->first();

            $orderId = DB::table('orders_table')->insertGetId([
                'agent_id'    => (int) $validated['agent_id'],
                'branch'      => strtoupper($agent->branch ?? $agent->name ?? ''),
                'order_date'  => $validated['order_date'],
                'plastic_qty' => $plasticQty,
                'status'      => 'DRAFT',
                'remarks'     => $validated['remarks'] ?? null,
                'created_by'  => auth()->id(),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            $now = now();

            foreach ($selectedVehicles as$veh) {
                foreach (['COC', 'POLICY'] as $itemType) {
                    DB::table('order_items_table')->insert([
                        'order_id'     => $orderId,
                        'item_type'    => $itemType,
                        'vehicle_type' => $veh['vehicle_type'],
                        'class'        => $veh['class'],
                        'quantity'     => $veh['qty'],
                        'start_no'     => null,
                        'end_no'       => null,
                        'is_validated' => 0,
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ]);
                }
            }

            if ($orQty > 0) {
                DB::table('order_items_table')->insert([
                    'order_id'     => $orderId,
                    'item_type'    => 'OR',
                    'vehicle_type' => null,
                    'class'        => null,
                    'quantity'     => $orQty,
                    'start_no'     => null,
                    'end_no'       => null,
                    'is_validated' => 0,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('orders.index', ['open_transmittal' => $orderId])
                ->with('success', 'Na-save ang order setup. I-fill at i-validate ang mga series sa transmittal template.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['order_error' => $e->getMessage()]);
        }
    }

    private function getManagerAgentId(): int
    {
        $tsId = DB::table('agents')
            ->whereRaw("UPPER(TRIM(name)) = 'TS'")
            ->value('id');

        return $tsId ? (int) $tsId : 12;
    }

    public function validateLine(Request $request, int$orderId)
    {
        $order = DB::table('orders_table')->where('order_id',$orderId)->first();
        if (!$order) {
            return response()->json(['valid' => false, 'message' => 'Order not found.'], 404);
        }

        $itemType    = strtoupper(trim((string)$request->input('item_type', '')));
        $vehicleType = strtoupper(trim((string)$request->input('vehicle_type', '')));
        $class       = strtoupper(trim((string)$request->input('class', '')));
        $startNo     = trim((string)$request->input('start_no', ''));
        $endNo       = trim((string)$request->input('end_no', ''));
        $expectedQty = (int)$request->input('expected_qty', 0);

        if (!in_array($itemType, ['COC', 'POLICY', 'OR'], true)) {
            return response()->json(['valid' => false, 'message' => 'Invalid item type.']);
        }

        if ($startNo === '' ||$endNo === '' || !ctype_digit($startNo) || !ctype_digit($endNo)) {
            return response()->json(['valid' => false, 'message' => 'Dapat numeric ang Start No. at End No.']);
        }

        $start = (int)$startNo;
        $end   = (int)$endNo;

        if ($start >$end) {
            return response()->json(['valid' => false, 'message' => 'Ang Start No. ay hindi dapat mas mataas sa End No.']);
        }

        $rangeQty = $end -$start + 1;

        if ($expectedQty > 0 && $rangeQty >$expectedQty) {
            return response()->json([
                'valid'   => false,
                'message' => "Sumobra ({$rangeQty} pcs) sa {$expectedQty} pcs ng linyang ito.",
            ]);
        }

        [$table, $noCol,$statusCol, $hasTypeAndClass] = match ($itemType) {
            'COC'    => ['coc_table', 'coc_no', 'coc_status', true],
            'POLICY' => ['policy_table', 'policy_no', 'policy_status', true],
            'OR'     => ['or_table', 'or_no', 'status', false],
        };

        $query = DB::table($table)
            ->whereRaw("CAST({$noCol} AS UNSIGNED) BETWEEN ? AND ?", [$start,$end]);

        if ($hasTypeAndClass) {$query->where('class', $class);$query->where($itemType === 'COC' ? 'coc_type' : 'policy_type',$vehicleType);
        }

        $foundCount = (clone$query)->count();
        if ($foundCount !==$rangeQty) {
            return response()->json([
                'valid'   => false,
                'message' => "Kulang/hindi tugma sa {$table} ({$foundCount} ng {$rangeQty} ang nakita).",
            ]);
        }

        $managerId =$this->getManagerAgentId();

        $availableFromTsCount = (clone$query)
            ->where(function ($q) use ($managerId) {
                $q->where('agent_id',$managerId)
                  ->orWhereNull('agent_id');
            })
            ->whereRaw("UPPER(TRIM({$statusCol})) = 'AVAILABLE'")
            ->count();

        if ($availableFromTsCount !==$rangeQty) {
            return response()->json([
                'valid'   => false,
                'message' => "{$availableFromTsCount} lang ng {$rangeQty} ang Available kay TS / unassigned (may Used o naka-assign na sa ibang agent).",
            ]);
        }

        return response()->json([
            'valid'      => true,
            'range_qty'  => $rangeQty,
            'pads_guide' => round($rangeQty / 50, 2),
            'message'    => "VALID: {$rangeQty} pcs ({$start} - {$end}) available at handang i-assign.",
        ]);
    }

    public function saveTransmittal(Request $request, int$orderId)
    {
        $order = DB::table('orders_table')->where('order_id',$orderId)->first();
        if (!$order) {
            return back()->withErrors(['order_error' => 'Order not found.']);
        }

        $validated =$request->validate([
            'plastic_qty'          => ['nullable', 'integer', 'min:0'],
            'remarks'              => ['nullable', 'string', 'max:255'],
            'lines'                => ['required', 'array', 'min:1'],
            'lines.*.item_type'    => ['required', 'in:COC,POLICY,OR'],
            'lines.*.vehicle_type' => ['nullable', 'in:MC,PC,CV,TC'],
            'lines.*.class'        => ['nullable', 'in:OICP,ISAP'],
            'lines.*.start_no'     => ['required', 'string'],
            'lines.*.end_no'       => ['required', 'string'],
        ]);

        DB::beginTransaction();

        try {
            $plasticQty = (int) ($validated['plastic_qty'] ?? $order->plastic_qty);
            $managerId  =$this->getManagerAgentId();

            DB::table('order_items_table')->where('order_id', $orderId)->delete();

            foreach ($validated['lines'] as$idx => $line) {$itemType    = strtoupper(trim($line['item_type']));$vehicleType = !empty($line['vehicle_type']) ? strtoupper(trim($line['vehicle_type'])) : null;
                $class       = !empty($line['class']) ? strtoupper(trim($line['class'])) : null;
                $startStr    = trim($line['start_no']);
                $endStr      = trim($line['end_no']);

                if (!ctype_digit($startStr) || !ctype_digit($endStr)) {
                    throw new \Exception("Line #" . ($idx + 1) . ": Dapat numeric ang Start No. at End No.");
                }

                $start = (int)$startStr;
                $end   = (int)$endStr;

                if ($start >$end) {
                    throw new \Exception("Line #" . ($idx + 1) . ": Ang Start No. ay hindi dapat mas mataas sa End No.");
                }

                $rangeQty = $end -$start + 1;

                [$table, $noCol,$statusCol, $hasTypeAndClass] = match ($itemType) {
                    'COC'    => ['coc_table', 'coc_no', 'coc_status', true],
                    'POLICY' => ['policy_table', 'policy_no', 'policy_status', true],
                    'OR'     => ['or_table', 'or_no', 'status', false],
                };

                $seriesQuery = DB::table($table)
                    ->whereRaw("CAST({$noCol} AS UNSIGNED) BETWEEN ? AND ?", [$start,$end])
                    ->lockForUpdate();

                if ($hasTypeAndClass) {
                    if (!$vehicleType || !$class) {
                        throw new \Exception("Line #" . ($idx + 1) . ": Kailangan ng Vehicle Type at Class para sa {$itemType}.");
                    }
                    $seriesQuery->where('class', $class);$seriesQuery->where($itemType === 'COC' ? 'coc_type' : 'policy_type',$vehicleType);
                }

                $foundCount = (clone$seriesQuery)->count();
                if ($foundCount !==$rangeQty) {
                    throw new \Exception("Line #" . ($idx + 1) . " ({$itemType} {$start}-{$end}): Kulang/hindi tugma sa {$table} ({$foundCount}/{$rangeQty}).");
                }

                $tsAvailableQuery = (clone$seriesQuery)
                    ->where(function ($q) use ($managerId) {
                        $q->where('agent_id',$managerId)
                          ->orWhereNull('agent_id');
                    })
                    ->whereRaw("UPPER(TRIM({$statusCol})) = 'AVAILABLE'");

                $availableCount = (clone$tsAvailableQuery)->count();
                if ($availableCount !==$rangeQty) {
                    throw new \Exception("Line #" . ($idx + 1) . " ({$itemType} {$start}-{$end}): {$availableCount} lang ng {$rangeQty} ang Available.");
                }

                $tsAvailableQuery->update([
                    'agent_id'   => (int) $order->agent_id,$statusCol   => 'Assigned',
                    'updated_at' => now(),
                ]);

                DB::table('order_items_table')->insert([
                    'order_id'     => $orderId,
                    'item_type'    => $itemType,
                    'vehicle_type' => $vehicleType,
                    'class'        => $class,
                    'quantity'     => $rangeQty,
                    'start_no'     => $startStr,
                    'end_no'       => $endStr,
                    'is_validated' => 1,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }

            DB::table('orders_table')
                ->where('order_id', $orderId)
                ->update([
                    'plastic_qty' => $plasticQty,
                    'remarks'     => $validated['remarks'] ?? $order->remarks,
                    'status'      => 'TRANSMITTED',
                    'updated_at'  => now(),
                ]);

            DB::commit();

            return redirect()
                ->route('orders.index')
                ->with('success', "Na-save ang transmittal para sa Order #{$orderId}, naging Assigned na ang status, at nailipat na ang agent_id kay {$order->agent_id}.");

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->route('orders.index', ['open_transmittal' => $orderId])
                ->withErrors(['order_error' => $e->getMessage()]);
        }
    }

    public function printTransmittal(int $orderId)
    {
        $order = DB::table('orders_table as o')
            ->join('agents as a', 'o.agent_id', '=', 'a.id')
            ->where('o.order_id', $orderId)
            ->select(
                'o.*',
                'a.name as agent_name',
                'a.branch as agent_branch'
            )
            ->first();

        if (!$order) {
            abort(404);
        }

        $items = DB::table('order_items_table')
            ->where('order_id', $order->order_id)
            ->orderBy('order_item_id', 'asc')
            ->get();

        // I-grupo ang COC at POLICY ayon sa vehicle_type + class
        $vehicleGroups = [];$orItems = [];

        foreach ($items as$item) {
            $type = strtoupper((string)$item->item_type);
            if ($type === 'OR') {
                $orItems[] =$item;
                continue;
            }

            $vType = strtoupper((string) ($item->vehicle_type ?? ''));
            $class = strtoupper((string) ($item->class ?? ''));
            $key   = $vType . '|' .$class;

            if (!isset($vehicleGroups[$key])) {
                $vehicleGroups[$key] = [
                    'vehicle_type' => $vType,
                    'class'        => $class,
                    'coc_items'    => [],
                    'policy_items' => [],
                    'coc_total'    => 0,
                    'policy_total' => 0,
                ];
            }

            if ($type === 'COC') {$vehicleGroups[$key]['coc_items'][] =$item;
                $vehicleGroups[$key]['coc_total'] += (int)$item->quantity;
            } elseif ($type === 'POLICY') {$vehicleGroups[$key]['policy_items'][] =$item;
                $vehicleGroups[$key]['policy_total'] += (int)$item->quantity;
            }
        }

        $orTotal = array_sum(array_map(fn ($r) => (int) $r->quantity,$orItems));

        return view('orders.print', compact(
            'order',
            'items',
            'vehicleGroups',
            'orItems',
            'orTotal'
        ));
    }

    public function destroy(int $orderId)
    {
        $order = DB::table('orders_table')->where('order_id', $orderId)->first();

        if (!$order) {
            return redirect()
                ->route('orders.index')
                ->withErrors(['order_error' => "Order #{$orderId} not found."]);
        }

        if (strtoupper(trim((string) ($order->status ?? ''))) !== 'DRAFT') {
            return redirect()
                ->route('orders.index')
                ->withErrors(['order_error' => "Ang Order #{$orderId} ay {$order->status} na at hindi pwedeng burahin bilang draft."]);
        }

        DB::beginTransaction();

        try {
            DB::table('order_items_table')->where('order_id', $orderId)->delete();
            DB::table('orders_table')->where('order_id', $orderId)->delete();

            DB::commit();

            return redirect()
                ->route('orders.index')
                ->with('success', "Nabura na ang Draft Order #{$orderId}.");

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->route('orders.index')
                ->withErrors(['order_error' => $e->getMessage()]);
        }
    }
}