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
        // Kunin ang mga probinsya mula sa database nang naka-alphabetical order
        $provinces = DB::table('provinces')->orderBy('province_name', 'asc')->get();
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

            // Map frontend search type parameter to actual database column name
            $searchColumn = 'vehicles.' . $type;
            if ($type === 'file_no' || $type === 'mv_file') {
                $searchColumn = 'vehicles.file_no';
            }

            // Kunin ang sasakyan mula sa vehicles table at i-join ang latest issuance nito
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
            $policyNo = $request->query('policy_no');

            if (!$policyNo) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Policy number is required.'
                ]);
            }

            $policyExists = DB::table('ctpl_issuances') 
                ->where('policy_no', $policyNo)
                ->exists();

            if ($policyExists) {
                return response()->json([
                    'valid' => false,
                    'message' => 'This Policy Number already exists in the system.'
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

    public function store(Request $request)
    {
        // 1. Validate ang mga input kasama ang foreign key IDs
        $validated = $request->validate([
            'assured'      => 'required|string|max:100',
            'address'      => 'required|string|max:255',
            'province'     => 'required|string|max:100',
            'municipality' => 'required|string|max:100',
            'barangay'     => 'required|string|max:100',
            'denomination' => 'required|string|max:50',
            'year_model'   => 'required|integer|min:1900|max:2100',
            'make'         => 'required|string|max:50',
            'series'       => 'required|string|max:50',
            'color'        => 'required|string|max:50',
            'mv_file'      => 'required|string|max:20',
            'plate_no'     => 'required|string|max:20',
            'chassis_no'   => 'required|string|max:50',
            'engine_no'    => 'required|string|max:50',
            'coc_no'       => 'required|digits:8',
            'policy_no'    => 'required|string|max:20|unique:ctpl_issuances,policy_no',
            'agent'        => 'required|string|max:50',
            'amount'       => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $userId = auth()->id();

            // 2. Check kung existing na ang vehicle gamit ang file_no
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

            // 3. Hanapin ang COC sa coc_table gamit ang coc_no
            $coc = DB::table('coc_table')->where('coc_no', $validated['coc_no'])->first();

            if (!$coc) {
                throw new \Exception('The selected COC Number ('.$validated['coc_no'].') does not exist in the database.');
            }

            // 4. I-save sa ctpl_issuances table kasama ang Foreign Key IDs at created_by
            $transactionId = DB::table('ctpl_issuances')->insertGetId([
                'assured'      => strtoupper($validated['assured']),
                'address'      => strtoupper($validated['address']),
                'province'     => strtoupper($validated['province']),
                'municipality' => strtoupper($validated['municipality']),
                'barangay'     => strtoupper($validated['barangay']),
                'policy_no'    => $validated['policy_no'],
                'agent'        => strtoupper($validated['agent']),
                'amount'       => $validated['amount'],
                'coc_id'       => $coc->coc_id,
                'vehicle_id'   => $vehicleId,
                'created_by'   => $userId,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            // 5. Baguhin ang status ng COC patungong Used
            DB::table('coc_table')
                ->where('coc_id', $coc->coc_id)
                ->update([
                    'coc_status' => 'Used',
                    'updated_at' => now()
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

        // HINDI na kailangan i-leftJoin ang provinces, municipalities, at barangays 
        // dahil text na mismo ang nakaimbak sa ctpl_issuances table (province, municipality, barangay)
        $query = DB::table('ctpl_issuances')
            ->join('vehicles', 'ctpl_issuances.vehicle_id', '=', 'vehicles.vehicle_id')
            ->join('coc_table', 'ctpl_issuances.coc_id', '=', 'coc_table.coc_id')
            ->leftJoin('users', 'ctpl_issuances.created_by', '=', 'users.id')
            ->select(
                'ctpl_issuances.transaction_id as id', 
                'ctpl_issuances.*', 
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
            $query->where(function($q) use ($search) {
                $q->where('ctpl_issuances.assured', 'LIKE', '%' . $search . '%')
                ->orWhere('ctpl_issuances.agent', 'LIKE', '%' . $search . '%')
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
        // HINDI na kailangan i-leftJoin ang provinces, municipalities, at barangays 
        // dahil text na mismo ang nakaimbak sa ctpl_issuances table (province, municipality, barangay)
        $query = DB::table('ctpl_issuances')
            ->join('vehicles', 'ctpl_issuances.vehicle_id', '=', 'vehicles.vehicle_id')
            ->join('coc_table', 'ctpl_issuances.coc_id', '=', 'coc_table.coc_id')
            ->select(
                'ctpl_issuances.*', 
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
            'province'     => 'required|string|max:255',     // Binago mula province_id
            'municipality' => 'required|string|max:255', // Binago mula municipality_id
            'barangay'     => 'required|string|max:255',     // Binago mula barangay_id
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

        // 1. I-update ang ctpl_issuances (kasama ang mga bagong text columns para sa lokasyon)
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

        // 2. I-update ang vehicles table (Lahat ng detalye ng sasakyan)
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
                'status' => 'CANCELLED', 
                'updated_at' => now(),
            ]);

        return redirect()->route('ctpl.logs')->with('success', 'Policy has been cancelled successfully.');
    }
}