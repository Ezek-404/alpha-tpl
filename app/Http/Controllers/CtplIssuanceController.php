<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CtplIssuanceController extends Controller
{
    private function isAdminUser(): bool
    {
        return strtolower((string) auth()->user()?->role) === 'administrator';
    }

    private function applyUserScope($query, string $table = 'ctpl_issuances')
    {
        if ($this->isAdminUser()) {
            return $query;
        }

        return $query->where($table . '.created_by', auth()->id());
    }

    public function create()
    {
        $provinces = DB::table('provinces')->orderBy('province_name', 'asc')->get();

        if (strtolower(trim((string) auth()->user()?->role)) === 'encoder') {
            return view('ctpl.encode', compact('provinces'));
        }

        return view('ctpl.issuance', compact('provinces'));
    }

    public function getMunicipalities($provinceId)
    {
        $municipalities = DB::table('municipalities')
            ->where('province_id', $provinceId)
            ->orderBy('municipality_name', 'asc')
            ->get();
        return response()->json($municipalities);
    }

    public function getBarangays($municipalityId)
    {
        $barangays = DB::table('barangays')
            ->where('municipality_id', $municipalityId)
            ->orderBy('barangay_name', 'asc')
            ->get();
        return response()->json($barangays);
    }

    public function searchVehicle(Request $request)
    {
        try {
            $type = $request->input('type', 'plate_no');
            $value = trim($request->input('value', ''));

            if (empty($value)) {
                return response()->json([
                    'success' => false,
                    'data' => [],
                    'message' => 'No search term provided'
                ]);
            }

            $searchColumn = 'vehicles.' . $type;
            if ($type === 'file_no' || $type === 'mv_file') {
                $searchColumn = 'vehicles.file_no';
            }

            $vehicles = DB::table('vehicles')
                ->leftJoin('ctpl_issuances', 'vehicles.vehicle_id', '=', 'ctpl_issuances.vehicle_id')
                ->where($searchColumn, 'LIKE', '%' . $value . '%')
                ->select(
                    'vehicles.vehicle_id',
                    'vehicles.year_model',
                    'vehicles.make',
                    'vehicles.series',
                    'vehicles.color',
                    'vehicles.file_no',
                    'vehicles.file_no as mv_file',
                    'vehicles.plate_no',
                    'vehicles.chassis_no',
                    'vehicles.engine_no',
                    'vehicles.denomination',
                    'ctpl_issuances.assured',
                    'ctpl_issuances.address',
                    'ctpl_issuances.province',
                    'ctpl_issuances.municipality',
                    'ctpl_issuances.barangay',
                    'ctpl_issuances.agent',
                    'ctpl_issuances.amount',
                    'ctpl_issuances.created_at as last_transaction_date'
                )
                ->orderBy('vehicles.vehicle_id', 'desc')
                ->limit(10)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $vehicles
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'data' => [],
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function validateCoc(Request $request)
    {
        try {
            $cocNo = $request->query('coc_no');
            $classification = $request->query('classification');

            if (!$cocNo || !$classification) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Missing required validation parameters.'
                ]);
            }

            $coc = DB::table('coc_table')
                ->where('coc_no', $cocNo)
                ->first();

            if (!$coc) {
                return response()->json([
                    'valid' => false,
                    'message' => 'COC Number does not exist.'
                ]);
            }

            if (strtoupper($coc->coc_type) !== strtoupper($classification)) {
                return response()->json([
                    'valid' => false,
                    'message' => "This COC is registered for {$coc->coc_type}, not for {$classification}."
                ]);
            }

            if (strtolower($coc->coc_status) === 'used') {
                return response()->json([
                    'valid' => false,
                    'message' => 'This COC Number is already used/issued.'
                ]);
            }

            return response()->json(['valid' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'Database Error: ' . $e->getMessage()
            ]);
        }
    }

    public function validatePolicy(Request $request)
    {
        try {
            $policyNo = trim((string) $request->query('policy_no'));

            if ($policyNo === '') {
                return response()->json([
                    'valid' => false,
                    'message' => 'Policy number is required.'
                ]);
            }

            $policyRecord = DB::table('policy_table')
                ->where('policy_no', $policyNo)
                ->first();

            if (!$policyRecord) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Policy Number does not exist in Policy table.'
                ]);
            }

            if (strtolower((string) $policyRecord->policy_status) === 'used') {
                return response()->json([
                    'valid' => false,
                    'message' => 'This Policy Number is already used.'
                ]);
            }

            $alreadyInIssuances = DB::table('ctpl_issuances')
                ->where('policy_id', $policyRecord->policy_id)
                ->exists();

            if ($alreadyInIssuances) {
                return response()->json([
                    'valid' => false,
                    'message' => 'This Policy Number is already used in an issuance.'
                ]);
            }

            return response()->json([
                'valid' => true,
                'policy_id' => $policyRecord->policy_id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'Database Error: ' . $e->getMessage()
            ]);
        }
    }

    public function validateOr(Request $request)
    {
        try {
            $orNo = trim((string) $request->query('or_no'));

            if ($orNo === '') {
                return response()->json([
                    'valid' => false,
                    'message' => 'OR / Invoice number is required.'
                ]);
            }

            $orRecord = DB::table('or_table')
                ->where('or_no', $orNo)
                ->first();

            if (!$orRecord) {
                return response()->json([
                    'valid' => false,
                    'message' => 'OR / Invoice Number does not exist in OR table.'
                ]);
            }

            if (strtolower((string) $orRecord->status) === 'used') {
                return response()->json([
                    'valid' => false,
                    'message' => 'This OR / Invoice Number is already used.'
                ]);
            }

            return response()->json([
                'valid' => true,
                'or_id' => $orRecord->or_id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'Database Error: ' . $e->getMessage()
            ]);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'assured'      => 'required|string|max:100',
            'address'      => 'required|string|max:255',
            'province'     => 'required|string|max:100',
            'municipality' => 'required|string|max:100',
            'barangay'     => 'required|string|max:100',
            'denomination' => 'required|string|max:50',
            'vehicle_type' => 'nullable|string|max:20',
            'year_model'   => 'required|integer|min:1900|max:2100',
            'make'         => 'required|string|max:50',
            'series'       => 'required|string|max:50',
            'color'        => 'required|string|max:50',
            'mv_file'      => 'required|string|max:20',
            'plate_no'     => 'required|string|max:20',
            'chassis_no'   => 'required|string|max:50',
            'engine_no'    => 'required|string|max:50',
            'coc_no'       => 'required|digits:8',
            'policy_no'    => 'required|string|max:20',
            'or_no'        => 'required|string|max:20',
            'agent'        => 'required|string|max:50',
            'amount'       => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $userId = auth()->id();

            // 1. Check kung existing na ang vehicle gamit ang file_no
            $vehicle = DB::table('vehicles')
                ->where('file_no', strtoupper($validated['mv_file']))
                ->first();

            $vehicleData = [
                'year_model'   => $validated['year_model'],
                'make'         => strtoupper($validated['make']),
                'series'       => strtoupper($validated['series']),
                'denomination' => $validated['denomination'],
                'color'        => strtoupper($validated['color']),
                'plate_no'     => strtoupper($validated['plate_no']),
                'chassis_no'   => strtoupper($validated['chassis_no']),
                'engine_no'    => strtoupper($validated['engine_no']),
                'updated_at'   => now(),
            ];

            if ($vehicle) {
                $vehicleData['created_by'] = $vehicle->created_by ?? $userId;

                DB::table('vehicles')
                    ->where('vehicle_id', $vehicle->vehicle_id)
                    ->update($vehicleData);

                $vehicleId = $vehicle->vehicle_id;
            } else {
                $vehicleData['file_no'] = strtoupper($validated['mv_file']);
                $vehicleData['created_by'] = $userId;
                $vehicleData['created_at'] = now();

                $vehicleId = DB::table('vehicles')->insertGetId($vehicleData);
            }

            // 2. Hanapin at i-lock ang COC sa coc_table
            $coc = DB::table('coc_table')
                ->where('coc_no', $validated['coc_no'])
                ->lockForUpdate()
                ->first();

            if (!$coc) {
                throw new \Exception('The selected COC Number (' . $validated['coc_no'] . ') does not exist in the database.');
            }

            if (strtolower((string) $coc->coc_status) === 'used') {
                throw new \Exception('The selected COC Number (' . $validated['coc_no'] . ') is already used.');
            }

            // 3. Hanapin at i-lock ang OR sa or_table
            $orRecord = DB::table('or_table')
                ->where('or_no', trim($validated['or_no']))
                ->lockForUpdate()
                ->first();

            if (!$orRecord) {
                throw new \Exception('The selected OR / Invoice Number (' . $validated['or_no'] . ') does not exist in or_table.');
            }

            if (strtolower((string) $orRecord->status) === 'used') {
                throw new \Exception('The selected OR / Invoice Number (' . $validated['or_no'] . ') is already used.');
            }

            // 4. Hanapin at i-lock ang Policy sa policy_table (dapat existing at hindi pa Used)
            $policyNoClean = trim($validated['policy_no']);
            $existingPolicy = DB::table('policy_table')
                ->where('policy_no', $policyNoClean)
                ->lockForUpdate()
                ->first();

            if (!$existingPolicy) {
                throw new \Exception('The selected Policy Number (' . $policyNoClean . ') does not exist in policy_table.');
            }

            if (strtolower((string) $existingPolicy->policy_status) === 'used') {
                throw new \Exception('The selected Policy Number (' . $policyNoClean . ') is already used.');
            }

            $policyAlreadyIssued = DB::table('ctpl_issuances')
                ->where('policy_id', $existingPolicy->policy_id)
                ->exists();

            if ($policyAlreadyIssued) {
                throw new \Exception('The Policy Number (' . $policyNoClean . ') is already used in an existing issuance.');
            }

            $policyId = $existingPolicy->policy_id;

            // 5. I-save sa ctpl_issuances kasama ang policy_id, or_id, coc_id, at vehicle_id
            $transactionId = DB::table('ctpl_issuances')->insertGetId([
                'assured'      => strtoupper($validated['assured']),
                'address'      => strtoupper($validated['address']),
                'province'     => strtoupper($validated['province']),
                'municipality' => strtoupper($validated['municipality']),
                'barangay'     => strtoupper($validated['barangay']),
                'policy_id'    => $policyId,
                'or_id'        => $orRecord->or_id,
                'agent'        => strtoupper($validated['agent']),
                'amount'       => $validated['amount'],
                'coc_id'       => $coc->coc_id,
                'vehicle_id'   => $vehicleId,
                'created_by'   => $userId,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            // 6. I-mark na Used ang Policy sa policy_table
            DB::table('policy_table')
                ->where('policy_id', $policyId)
                ->update([
                    'policy_status' => 'Used',
                    'updated_at'    => now(),
                ]);

            // 7. I-mark na Used ang COC sa coc_table
            DB::table('coc_table')
                ->where('coc_id', $coc->coc_id)
                ->update([
                    'coc_status' => 'Used',
                    'updated_at' => now(),
                ]);

            // 8. I-mark na Used ang OR sa or_table
            DB::table('or_table')
                ->where('or_id', $orRecord->or_id)
                ->update([
                    'status'     => 'Used',
                    'updated_at' => now(),
                ]);

            DB::commit();

            return redirect()->route('ctpl.show', $transactionId)
                ->with('success', 'CTPL Policy successfully issued!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Database Error: ' . $e->getMessage());
        }
    }

    public function logs(Request $request)
    {
        $search = trim($request->query('search'));
        $tab = $request->query('tab', 'all');
        $from = $request->query('from', Carbon::today()->format('Y-m-d'));
        $to = $request->query('to', Carbon::today()->format('Y-m-d'));
        $perPage = $request->query('per_page', 10);

        $query = DB::table('ctpl_issuances')
            ->join('vehicles', 'ctpl_issuances.vehicle_id', '=', 'vehicles.vehicle_id')
            ->join('coc_table', 'ctpl_issuances.coc_id', '=', 'coc_table.coc_id')
            ->leftJoin('policy_table', 'ctpl_issuances.policy_id', '=', 'policy_table.policy_id')
            ->leftJoin('or_table', 'ctpl_issuances.or_id', '=', 'or_table.or_id')
            ->leftJoin('users', 'ctpl_issuances.created_by', '=', 'users.id')
            ->select(
                'ctpl_issuances.transaction_id as id',
                'ctpl_issuances.*',
                'policy_table.policy_no',
                'or_table.or_no',
                'or_table.status as or_status',
                'vehicles.year_model',
                'vehicles.make',
                'vehicles.series',
                'vehicles.color',
                'vehicles.plate_no',
                'vehicles.denomination',
                'vehicles.file_no as mv_file',
                'vehicles.engine_no',
                'vehicles.chassis_no',
                'coc_table.coc_no',
                'coc_table.class',
                'users.name as created_by_name'
            );

        $this->applyUserScope($query, 'ctpl_issuances');

        if ($tab === 'isap') {
            $query->where('coc_table.class', 'ISAP');
        } elseif ($tab === 'oicp') {
            $query->where('coc_table.class', 'OICP');
        }

        if (!empty($from) && !empty($to)) {
            $query->whereBetween('ctpl_issuances.created_at', [
                $from . ' 00:00:00',
                $to . ' 23:59:59'
            ]);
        } elseif (!empty($from)) {
            $query->whereDate('ctpl_issuances.created_at', '>=', $from);
        } elseif (!empty($to)) {
            $query->whereDate('ctpl_issuances.created_at', '<=', $to);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('ctpl_issuances.assured', 'LIKE', '%' . $search . '%')
                    ->orWhere('ctpl_issuances.agent', 'LIKE', '%' . $search . '%')
                    ->orWhere('policy_table.policy_no', 'LIKE', '%' . $search . '%')
                    ->orWhere('or_table.or_no', 'LIKE', '%' . $search . '%')
                    ->orWhere('coc_table.coc_no', 'LIKE', '%' . $search . '%')
                    ->orWhere('vehicles.plate_no', 'LIKE', '%' . $search . '%')
                    ->orWhere('vehicles.file_no', 'LIKE', '%' . $search . '%');
            });
        }

        $logs = $query->orderBy('ctpl_issuances.created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        if ($request->ajax()) {
            return view('ctpl.logs', compact('logs', 'from', 'to', 'tab'))->render();
        }

        return view('ctpl.logs', compact('logs', 'from', 'to', 'tab'));
    }

    public function showResult($id)
    {
        $query = DB::table('ctpl_issuances')
            ->join('vehicles', 'ctpl_issuances.vehicle_id', '=', 'vehicles.vehicle_id')
            ->join('coc_table', 'ctpl_issuances.coc_id', '=', 'coc_table.coc_id')
            ->leftJoin('policy_table', 'ctpl_issuances.policy_id', '=', 'policy_table.policy_id')
            ->leftJoin('or_table', 'ctpl_issuances.or_id', '=', 'or_table.or_id')
            ->select(
                'ctpl_issuances.*',
                'policy_table.policy_no',
                'or_table.or_no',
                'vehicles.plate_no',
                'vehicles.year_model',
                'vehicles.make',
                'vehicles.color',
                'vehicles.chassis_no',
                'vehicles.engine_no',
                'vehicles.denomination',
                'vehicles.file_no as mv_file',
                'coc_table.coc_no'
            )
            ->where('ctpl_issuances.transaction_id', $id);

        $this->applyUserScope($query, 'ctpl_issuances');

        $policy = $query->first();

        if (!$policy) {
            $exists = DB::table('ctpl_issuances')->where('transaction_id', $id)->exists();
            if ($exists) {
                abort(403, 'Unauthorized access to this transaction.');
            }
            abort(404, 'Policy not found.');
        }

        $deniv = strtoupper(trim($policy->denomination ?? ''));
        $type = 'result';

        if (str_contains($deniv, 'MC') || str_contains($deniv, 'MTC')) {
            $type = 'mc';
        } elseif (
            str_contains($deniv, 'CAR') ||
            str_contains($deniv, 'SEDAN') ||
            str_contains($deniv, 'PASSENGER') ||
            str_contains($deniv, 'HATCHBACK') ||
            str_contains($deniv, 'UTILITY') ||
            str_contains($deniv, 'SUV') ||
            str_contains($deniv, 'COUPE')
        ) {
            $type = 'pc';
        } elseif (str_contains($deniv, 'TRICYCLE')) {
            $type = 'tc';
        } elseif (str_contains($deniv, 'TRUCK') || str_contains($deniv, 'TRAILER')) {
            $type = 'cv';
        }

        $viewName = "ctpl.{$type}.show";

        if (view()->exists($viewName)) {
            return view($viewName, compact('policy'));
        }

        return view('ctpl.result', compact('policy'));
    }

    public function updateLog(\Illuminate\Http\Request $request, $transaction_id)
    {
        $request->validate([
            'assured'      => 'required|string|max:255',
            'address'      => 'required|string|max:255',
            'province'     => 'required|string|max:255',
            'municipality' => 'required|string|max:255',
            'barangay'     => 'required|string|max:255',
            'agent'        => 'nullable|string|max:255',
            'amount'       => 'nullable|numeric',
            'year_model'   => 'nullable|string|max:255',
            'make'         => 'nullable|string|max:255',
            'series'       => 'nullable|string|max:255',
            'denomination' => 'nullable|string|max:255',
            'color'        => 'nullable|string|max:255',
            'plate_no'     => 'nullable|string|max:255',
            'file_no'      => 'nullable|string|max:255',
            'engine_no'    => 'nullable|string|max:255',
            'chassis_no'   => 'nullable|string|max:255',
        ]);

        $issuance = DB::table('ctpl_issuances')
            ->where('transaction_id', $transaction_id)
            ->first();

        if (!$issuance) {
            abort(404, 'Transaction not found.');
        }

        if (!$this->isAdminUser() && (int) $issuance->created_by !== (int) auth()->id()) {
            abort(403, 'Unauthorized to update this transaction.');
        }

        DB::table('ctpl_issuances')
            ->where('transaction_id', $transaction_id)
            ->update([
                'assured'      => strtoupper($request->assured),
                'address'      => strtoupper($request->address),
                'province'     => strtoupper($request->province),
                'municipality' => strtoupper($request->municipality),
                'barangay'     => strtoupper($request->barangay),
                'agent'        => strtoupper($request->agent),
                'amount'       => $request->amount,
                'updated_at'   => now(),
            ]);

        if ($issuance->vehicle_id) {
            DB::table('vehicles')
                ->where('vehicle_id', $issuance->vehicle_id)
                ->update([
                    'year_model'   => $request->year_model,
                    'make'         => strtoupper($request->make),
                    'series'       => strtoupper($request->series),
                    'denomination' => $request->denomination,
                    'color'        => strtoupper($request->color),
                    'plate_no'     => strtoupper($request->plate_no),
                    'file_no'      => strtoupper($request->file_no),
                    'engine_no'    => strtoupper($request->engine_no),
                    'chassis_no'   => strtoupper($request->chassis_no),
                    'updated_at'   => now(),
                ]);
        }

        return redirect()->back()->with('success', 'Transaction updated successfully.');
    }

    public function cancelLog($transaction_id)
    {
        $issuance = DB::table('ctpl_issuances')
            ->where('transaction_id', $transaction_id)
            ->first();

        if (!$issuance) {
            abort(404, 'Transaction not found.');
        }

        if (!$this->isAdminUser() && (int) $issuance->created_by !== (int) auth()->id()) {
            abort(403, 'Unauthorized to cancel this transaction.');
        }

        DB::table('ctpl_issuances')
            ->where('transaction_id', $transaction_id)
            ->update([
                'status'     => 'CANCELLED',
                'updated_at' => now(),
            ]);

        return redirect()->route('ctpl.logs')->with('success', 'Policy has been cancelled successfully.');
    }

    public function getCocPolicyCategory(Request $request)
    {
        $cocNo = trim((string) $request->query('coc_no'));
        $policyNo = trim((string) $request->query('policy_no'));

        $coc = $cocNo !== ''
            ? DB::table('coc_table')->where('coc_no', $cocNo)->first()
            : null;

        $policy = $policyNo !== ''
            ? DB::table('policy_table')->where('policy_no', $policyNo)->first()
            : null;

        $raw = strtoupper(trim((string) (
            $coc->coc_type
            ?? $coc->class
            ?? $coc->category
            ?? $policy->coc_type
            ?? $policy->policy_type
            ?? $policy->class
            ?? $policy->category
            ?? ''
        )));

        $category = match (true) {
            $raw === '' => '',
            in_array($raw, ['MC', 'MTC'], true) || str_contains($raw, 'MOTORCYCLE') => 'MC',
            in_array($raw, ['PC', 'PRIVATE CAR', 'CAR'], true)
                || str_contains($raw, 'SEDAN')
                || str_contains($raw, 'HATCHBACK')
                || str_contains($raw, 'UTILITY')
                || str_contains($raw, 'SUV')
                || str_contains($raw, 'COUPE')
                || str_contains($raw, 'PASSENGER') => 'PC',
            $raw === 'TC' || str_contains($raw, 'TRICYCLE') => 'TC',
            $raw === 'CV' || str_contains($raw, 'COMMERCIAL') || str_contains($raw, 'TRUCK') || str_contains($raw, 'TRAILER') => 'CV',
            default => $raw,
        };

        return response()->json([
            'found'    => (bool) ($coc || $policy),
            'raw_type' => $raw,
            'category' => $category,
        ]);
    }

    public function storeEncodedIssuance(Request $request)
    {
        $validated = $request->validate([
            'coc_no'            => 'required|string|max:50',
            'policy_no'         => 'nullable|string|max:50',
            'or_no'             => 'nullable|string|max:50',
            'assured_name'      => 'required|string|max:150',
            'insured_address'   => 'required|string|max:255',
            'model'             => 'nullable|string|max:50',
            'make'              => 'nullable|string|max:50',
            'series'            => 'nullable|string|max:50',
            'type_of_body'      => 'required|string|max:50',
            'color'             => 'nullable|string|max:50',
            'mv_file_no'        => 'required|string|max:30',
            'plate_no'          => 'nullable|string|max:30',
            'serial_chassis_no' => 'nullable|string|max:60',
            'motor_no'          => 'nullable|string|max:60',
            'premium_paid'      => 'nullable|string|max:30',
        ]);

        DB::beginTransaction();

        try {
            $userId = auth()->id();

            $coc = DB::table('coc_table')
                ->where('coc_no', trim((string) $validated['coc_no']))
                ->lockForUpdate()
                ->first();

            if (!$coc) {
                throw new \Exception('COC Number does not exist in coc_table.');
            }

            if (strtolower((string) $coc->coc_status) === 'used') {
                throw new \Exception('COC Number is already used.');
            }

            $policyId = null;
            $policyNoClean = trim((string) ($validated['policy_no'] ?? ''));
            if ($policyNoClean !== '') {
                $policyRecord = DB::table('policy_table')
                    ->where('policy_no', $policyNoClean)
                    ->lockForUpdate()
                    ->first();

                if (!$policyRecord) {
                    throw new \Exception('Policy Number does not exist in policy_table.');
                }

                if (strtolower((string) $policyRecord->policy_status) === 'used') {
                    throw new \Exception('Policy Number is already used.');
                }

                $policyId = $policyRecord->policy_id;
            }

            $orId = null;
            $orNoClean = trim((string) ($validated['or_no'] ?? ''));
            if ($orNoClean !== '') {
                $orRecord = DB::table('or_table')
                    ->where('or_no', $orNoClean)
                    ->lockForUpdate()
                    ->first();

                if (!$orRecord) {
                    throw new \Exception('OR Number does not exist in or_table.');
                }

                if (strtolower((string) $orRecord->status) === 'used') {
                    throw new \Exception('OR Number is already used.');
                }

                $orId = $orRecord->or_id;
            }

            $mvFileClean = strtoupper(trim((string) $validated['mv_file_no']));
            $modelClean = trim((string) ($validated['model'] ?? ''));
            $seriesClean = trim((string) ($validated['series'] ?? ''));
            $resolvedSeries = $seriesClean !== '' ? $seriesClean : ($modelClean !== '' ? $modelClean : 'N/A');
            $yearModel = preg_match('/\b(19\d{2}|20\d{2}|2100)\b/', $modelClean, $m) ? (int) $m[1] : (int) date('Y');

            $vehicle = DB::table('vehicles')
                ->where('file_no', $mvFileClean)
                ->first();

            $vehicleData = [
                'year_model'   => $yearModel,
                'make'         => strtoupper(trim((string) ($validated['make'] ?? 'N/A'))),
                'series'       => strtoupper($resolvedSeries),
                'denomination' => strtoupper(trim((string) $validated['type_of_body'])),
                'color'        => strtoupper(trim((string) ($validated['color'] ?? 'N/A'))),
                'plate_no'     => strtoupper(trim((string) ($validated['plate_no'] ?? 'FOR REGISTRATION'))),
                'chassis_no'   => strtoupper(trim((string) ($validated['serial_chassis_no'] ?? 'N/A'))),
                'engine_no'    => strtoupper(trim((string) ($validated['motor_no'] ?? 'N/A'))),
                'updated_at'   => now(),
            ];

            if ($vehicle) {
                DB::table('vehicles')
                    ->where('vehicle_id', $vehicle->vehicle_id)
                    ->update($vehicleData);
                $vehicleId = $vehicle->vehicle_id;
            } else {
                $vehicleData['file_no'] = $mvFileClean;
                $vehicleData['created_by'] = $userId;
                $vehicleData['created_at'] = now();
                $vehicleId = DB::table('vehicles')->insertGetId($vehicleData);
            }

            $cleanAmount = (float) preg_replace('/[^\d.]/', '', (string) ($validated['premium_paid'] ?? '0'));

            $transactionId = DB::table('ctpl_issuances')->insertGetId([
                'assured'      => strtoupper(trim((string) $validated['assured_name'])),
                'address'      => strtoupper(trim((string) $validated['insured_address'])),
                'province'     => null,
                'municipality' => null,
                'barangay'     => null,
                'policy_id'    => $policyId,
                'or_id'        => $orId,
                'agent'        => strtoupper((string) (auth()->user()?->name ?? 'ENCODER')),
                'amount'       => $cleanAmount,
                'coc_id'       => $coc->coc_id,
                'vehicle_id'   => $vehicleId,
                'created_by'   => $userId,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            DB::table('coc_table')
                ->where('coc_id', $coc->coc_id)
                ->update([
                    'coc_status' => 'Used',
                    'updated_at' => now(),
                ]);

            if ($policyId) {
                DB::table('policy_table')
                    ->where('policy_id', $policyId)
                    ->update([
                        'policy_status' => 'Used',
                        'updated_at'    => now(),
                    ]);
            }

            if ($orId) {
                DB::table('or_table')
                    ->where('or_id', $orId)
                    ->update([
                        'status'     => 'Used',
                        'updated_at' => now(),
                    ]);
            }

            DB::commit();

            return redirect()->route('ctpl.show', $transactionId)
                ->with('success', 'CTPL Issuance saved successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Database Error: ' . $e->getMessage());
        }
    }
}