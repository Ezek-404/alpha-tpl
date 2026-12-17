@props([
    'items' => null,
    'cocs' => null,
    'search' => '',
    'tab' => 'coc',
    'config' => null,
])

@php
    $records = $items ?? $cocs;

    $cfg = $config ?? match ($tab) {
        'policy' => [
            'tab'         => 'policy',
            'label'       => 'POLICY',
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
            'id_col'      => 'or_id',
            'no_col'      => 'or_no',
            'type_col'    => null,
            'class_col'   => null,
            'status_col'  => 'or_status',
            'has_type'    => false,
            'has_class'   => false,
            'placeholder' => 'SEARCH INVOICE NUMBER OR STATUS...',
            'add_btn'     => 'ADD INVOICE SERIES',
            'no_header'   => 'INVOICE NUMBER',
        ],
        default => [
            'tab'         => 'coc',
            'label'       => 'COC',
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

    $totalColumns = 4 + ($cfg['has_type'] ? 1 : 0) + ($cfg['has_class'] ? 1 : 0);
@endphp

<!-- Binalot natin sa Alpine.js state x-data para sa open/close ng modal -->
<div x-data="{ openAddModal: false, openDeleteModal: false, openCancelModal: false }" class="uppercase coc-table-vivid" style="color: #0f172a;">

    @if (session('success'))
        <div id="flash-success-alert"
             class="rounded flex justify-between items-center text-xs font-extrabold tracking-wider uppercase"
             style="margin-bottom: 1.25rem; padding: 0.75rem 1rem; background-color: #dcfce7; border: 1.5px solid #15803d; color: #14532d;">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" style="color: #14532d;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ strtoupper(session('success')) }}</span>
            </div>
            <button type="button"
                    onclick="document.getElementById('flash-success-alert').remove()"
                    style="color: #14532d; margin-left: 0.75rem;"
                    class="text-base font-extrabold leading-none">&times;</button>
        </div>
    @endif

    @if ($errors->any() || $errors->has('delete_error'))
        <div id="flash-error-alert"
             class="rounded flex justify-between items-center text-xs font-extrabold tracking-wider uppercase"
             style="margin-bottom: 1.25rem; padding: 0.75rem 1rem; background-color: #fee2e2; border: 1.5px solid #b91c1c; color: #7f1d1d;">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" style="color: #7f1d1d;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>{{ strtoupper($errors->first('delete_error') ?: $errors->first()) }}</span>
            </div>
            <button type="button"
                    onclick="document.getElementById('flash-error-alert').remove()"
                    style="color: #7f1d1d; margin-left: 0.75rem;"
                    class="text-base font-extrabold leading-none">&times;</button>
        </div>
    @endif

    <!-- Top Actions: Search Input Area at Buttons -->
    <div class="flex flex-col md:flex-row justify-between items-stretch md:items-center gap-3" style="margin-bottom: 1.25rem;">
        <div class="w-full md:w-72 lg:w-80 shrink-0">
            <input
                type="text"
                name="search_input"
                value="{{ $search }}"
                placeholder="{{ $cfg['placeholder'] }}"
                class="w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                style="background-color: #ffffff; color: #0f172a; border: 1.5px solid #475569; padding: 0.55rem 0.85rem;">
        </div>

        <div class="flex flex-col sm:flex-row sm:flex-nowrap items-stretch sm:items-center shrink-0" style="gap: 0.6rem;">
            <button type="button"
                    @click="openAddModal = true"
                    class="inline-flex items-center justify-center shrink-0 rounded text-xs font-extrabold tracking-wider uppercase whitespace-nowrap transition duration-150 cursor-pointer"
                    style="background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d; padding: 0.55rem 0.95rem;">
                {{ $cfg['add_btn'] }}
            </button>
            <button type="button"
                    @click="openDeleteModal = true"
                    class="inline-flex items-center justify-center shrink-0 rounded text-xs font-extrabold tracking-wider uppercase whitespace-nowrap transition duration-150 cursor-pointer"
                    style="background-color: #b91c1c; color: #ffffff; border: 1.5px solid #7f1d1d; padding: 0.55rem 0.95rem;">
                DELETE SERIES
            </button>
            <button type="button"
                    @click="openCancelModal = true; $nextTick(() => $refs.cancelCocInput?.focus())"
                    class="inline-flex items-center justify-center shrink-0 rounded text-xs font-extrabold tracking-wider uppercase whitespace-nowrap transition duration-150 cursor-pointer"
                    style="background-color: #fef08a; color: #713f12 !important; border: 1.5px solid #a16207; padding: 0.55rem 0.95rem;">
                CANCEL POLICY
            </button>
        </div>
    </div>

    <!-- Responsive Table Card Wrapper -->
    <div class="rounded-md overflow-hidden" style="background-color: #ffffff; border: 2px solid #475569;">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr style="background-color: #e2e8f0; border-bottom: 2px solid #475569;">
                        <th class="text-[11px] font-extrabold tracking-wider uppercase" style="color: #0f172a; padding: 0.75rem 1.25rem;">ID</th>
                        <th class="text-[11px] font-extrabold tracking-wider uppercase" style="color: #0f172a; padding: 0.75rem 1.25rem;">{{ $cfg['no_header'] }}</th>
                        @if ($cfg['has_type'])
                            <th class="text-[11px] font-extrabold tracking-wider uppercase" style="color: #0f172a; padding: 0.75rem 1.25rem;">VEHICLE TYPE</th>
                        @endif
                        @if ($cfg['has_class'])
                            <th class="text-[11px] font-extrabold tracking-wider uppercase" style="color: #0f172a; padding: 0.75rem 1.25rem;">CLASS</th>
                        @endif
                        <th class="text-[11px] font-extrabold tracking-wider uppercase" style="color: #0f172a; padding: 0.75rem 1.25rem;">STATUS</th>
                        <th class="text-[11px] font-extrabold tracking-wider uppercase" style="color: #0f172a; padding: 0.75rem 1.25rem;">CREATED AT</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $item)
                        @php
                            $rowId       = $item->{$cfg['id_col']} ?? '-';
                            $rowNo       = $item->{$cfg['no_col']} ?? '-';
                            $rowType     = $cfg['has_type'] ? ($item->{$cfg['type_col']} ?? '-') : null;
                            $rowClass    = $cfg['has_class'] ? ($item->{$cfg['class_col']} ?? 'ISAP') : null;
                            $rawStatus   = $item->{$cfg['status_col']} ?? 'Available';
                            $statusUpper = strtoupper(trim((string) $rawStatus));
                        @endphp
                        <tr style="background-color: #ffffff; border-bottom: 1.5px solid #cbd5e1;">
                            <td class="text-xs font-extrabold tracking-wide" style="color: #0f172a; padding: 0.65rem 1.25rem;">
                                {{ $rowId }}
                            </td>
                            <td class="text-xs font-extrabold tracking-wide" style="color: #0f172a; padding: 0.65rem 1.25rem;">
                                {{ strtoupper((string) $rowNo) }}
                            </td>
                            @if ($cfg['has_type'])
                                <td class="text-xs font-extrabold tracking-wide" style="color: #0f172a; padding: 0.65rem 1.25rem;">
                                    {{ strtoupper((string) $rowType) }}
                                </td>
                            @endif
                            @if ($cfg['has_class'])
                                <td class="text-xs font-extrabold tracking-wide" style="color: #14532d; padding: 0.65rem 1.25rem;">
                                    {{ strtoupper((string) $rowClass) }}
                                </td>
                            @endif
                            <td class="text-xs" style="padding: 0.65rem 1.25rem;">
                                @if($statusUpper === 'AVAILABLE')
                                    <span class="inline-flex items-center rounded text-[11px] font-extrabold tracking-wider uppercase"
                                          style="background-color: #dcfce7; color: #14532d; border: 1.5px solid #15803d; padding: 0.2rem 0.6rem;">
                                        AVAILABLE
                                    </span>
                                @elseif($statusUpper === 'CANCELLED')
                                    <span class="inline-flex items-center rounded text-[11px] font-extrabold tracking-wider uppercase"
                                          style="background-color: #e2e8f0; color: #0f172a; border: 1.5px solid #475569; padding: 0.2rem 0.6rem;">
                                        CANCELLED
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded text-[11px] font-extrabold tracking-wider uppercase"
                                          style="background-color: #fee2e2; color: #7f1d1d; border: 1.5px solid #b91c1c; padding: 0.2rem 0.6rem;">
                                        {{ $statusUpper }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-xs font-bold tracking-wide" style="color: #0f172a; padding: 0.65rem 1.25rem;">
                                {{ strtoupper((string) $item->created_at) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $totalColumns }}" class="text-center text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; padding: 2rem 1.25rem;">
                                NO {{ $cfg['label'] }} RECORDS FOUND.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Section -->
        <div class="flex flex-col sm:flex-row justify-between items-center text-xs font-extrabold uppercase custom-pagination-container"
             style="gap: 0.75rem; padding: 0.8rem 1.25rem; background-color: #f1f5f9; border-top: 2px solid #475569; color: #0f172a;">
            <div>
                SHOWING
                <span class="font-extrabold" style="color: #000000;">{{ $records->firstItem() ?? 0 }}</span>
                TO
                <span class="font-extrabold" style="color: #000000;">{{ $records->lastItem() ?? 0 }}</span>
                OF
                <span class="font-extrabold" style="color: #000000;">{{ $records->total() }}</span>
                RESULTS
            </div>
            <div class="flex items-center justify-end">
                {{ $records->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

    <!-- ================= MODAL COMPONENT (CANCEL POLICY) ================= -->
    <div x-show="openCancelModal"
         x-cloak
         @keydown.escape.window="openCancelModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 uppercase"
         style="display: none; background-color: rgba(15, 23, 42, 0.55);">
        <div class="absolute inset-0" @click="openCancelModal = false"></div>

        <div class="relative w-full max-w-md rounded-md shadow-xl overflow-hidden z-10"
             style="background-color: #ffffff; border: 2px solid #475569; padding: 1.5rem; color: #0f172a;">

            <div class="flex justify-between items-center"
                 style="margin-bottom: 1.15rem; padding-bottom: 0.75rem; border-bottom: 2px solid #94a3b8;">
                <h3 class="text-sm font-extrabold tracking-wider uppercase" style="color: #7f1d1d;">
                    CANCEL POLICY
                </h3>
                <button type="button"
                        @click="openCancelModal = false"
                        style="color: #0f172a;"
                        class="text-xl font-extrabold leading-none cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('coc.cancelPolicy') }}" method="POST" onsubmit="return validateCancelAgentMatch(event)">
                @csrf
                <input type="hidden" name="tab" value="{{ $tab }}">

                <div style="margin-bottom: 0.9rem;">
                    <label class="block text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-bottom: 0.35rem;">
                        COC NUMBER <span style="color: #b91c1c;">*</span>
                    </label>
                    <input type="text"
                           id="cancel_coc_no"
                           x-ref="cancelCocInput"
                           name="coc_no"
                           value="{{ old('coc_no') }}"
                           required
                           placeholder="ENTER COC NUMBER..."
                           oninput="scheduleCancelDetect('coc', this.value, 'coc')"
                           onblur="detectCancelItem('coc', this.value, 'coc')"
                           class="w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                           style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.5rem 0.75rem;">
                    <div id="detect-coc-info" class="hidden rounded text-[11px] font-extrabold tracking-wide uppercase"
                         style="margin-top: 0.35rem; padding: 0.35rem 0.6rem;"></div>
                </div>

                <div style="margin-bottom: 0.9rem;">
                    <label class="block text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-bottom: 0.35rem;">
                        POLICY NUMBER <span style="color: #b91c1c;">*</span>
                    </label>
                    <input type="text"
                           id="cancel_policy_no"
                           name="policy_no"
                           value="{{ old('policy_no') }}"
                           required
                           placeholder="ENTER POLICY NUMBER..."
                           oninput="scheduleCancelDetect('policy', this.value, 'policy')"
                           onblur="detectCancelItem('policy', this.value, 'policy')"
                           class="w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                           style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.5rem 0.75rem;">
                    <div id="detect-policy-info" class="hidden rounded text-[11px] font-extrabold tracking-wide uppercase"
                         style="margin-top: 0.35rem; padding: 0.35rem 0.6rem;"></div>
                </div>

                <div style="margin-bottom: 0.9rem;">
                    <label class="block text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-bottom: 0.35rem;">
                        OR NUMBER (OPTIONAL)
                    </label>
                    <input type="text"
                           id="cancel_or_no"
                           name="or_no"
                           value="{{ old('or_no') }}"
                           placeholder="OPTIONAL — LEAVE BLANK IF NOT CANCELLING OR..."
                           oninput="scheduleCancelDetect('or', this.value, 'or')"
                           onblur="detectCancelItem('or', this.value, 'or')"
                           class="w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                           style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.5rem 0.75rem;">
                    <div id="detect-or-info" class="hidden rounded text-[11px] font-extrabold tracking-wide uppercase"
                         style="margin-top: 0.35rem; padding: 0.35rem 0.6rem;"></div>
                </div>

                <div id="cancel-agent-match-alert"
                     class="hidden rounded text-[11px] font-extrabold tracking-wide uppercase"
                     style="margin-bottom: 0.9rem; padding: 0.5rem 0.7rem;"></div>

                <div class="flex justify-end"
                     style="gap: 0.6rem; border-top: 2px solid #94a3b8; padding-top: 0.9rem; margin-top: 1.15rem;">
                    <button type="button"
                            @click="openCancelModal = false"
                            class="rounded text-xs font-extrabold tracking-wider uppercase transition cursor-pointer"
                            style="background-color: #f1f5f9; color: #0f172a; border: 1.5px solid #475569; padding: 0.5rem 0.95rem;">
                        CLOSE
                    </button>
                    <button type="submit"
                            id="confirm-cancel-btn"
                            class="rounded text-xs font-extrabold tracking-wider uppercase transition cursor-pointer"
                            style="background-color: #b91c1c; color: #ffffff; border: 1.5px solid #7f1d1d; padding: 0.5rem 0.95rem;">
                        CONFIRM CANCEL
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL COMPONENT (ADD SERIES) ================= -->
    <div
        x-show="openAddModal"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 uppercase"
        style="display: none; background-color: rgba(15, 23, 42, 0.55);"
    >
        <div class="absolute inset-0" @click="openAddModal = false"></div>

        <div class="relative w-full max-w-md rounded-md shadow-xl overflow-hidden z-10"
             style="background-color: #ffffff; border: 2px solid #475569; padding: 1.5rem; color: #0f172a;">

            <div class="flex justify-between items-center"
                 style="margin-bottom: 1.15rem; padding-bottom: 0.75rem; border-bottom: 2px solid #94a3b8;">
                <h3 class="text-sm font-extrabold tracking-wider uppercase" style="color: #14532d;">CREATE NEW {{ $cfg['label'] }} SERIES</h3>
                <button type="button"
                        @click="openAddModal = false"
                        style="color: #0f172a;"
                        class="text-xl font-extrabold leading-none">&times;</button>
            </div>

            <form action="{{ route('coc.store') }}" method="POST" id="addCocForm" onsubmit="return validateCocSeries(event)">
                @csrf
                <input type="hidden" name="tab" value="{{ $tab }}">

                @if ($cfg['has_type'])
                    <div style="margin-bottom: 0.9rem;">
                        <label class="block text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-bottom: 0.35rem;">VEHICLE TYPE</label>
                        <select name="vehicle_type" id="coc_type" required onchange="resetAvailability()"
                                class="w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.5rem 0.75rem;">
                            <option value="" disabled selected>SELECT VEHICLE TYPE...</option>
                            <option value="MC">MOTORCYCLE (MC)</option>
                            <option value="PC">PRIVATE CAR (PC)</option>
                            <option value="TC">TRICYCLE (TC)</option>
                            <option value="CV">COMMERCIAL VEHICLE (CV)</option>
                        </select>
                    </div>
                @endif

                @if ($cfg['has_class'])
                    <div style="margin-bottom: 1rem;">
                        <label class="block text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-bottom: 0.35rem;">CLASS</label>
                        <select name="class" id="coc_class" required onchange="resetAvailability()"
                                class="w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.5rem 0.75rem;">
                            <option value="" disabled selected>SELECT CLASS</option>
                            <option value="ISAP">ISAP</option>
                            <option value="OICP">OICP</option>
                        </select>
                    </div>
                @endif

                <div class="grid grid-cols-2" style="gap: 1rem; margin-bottom: 0.9rem;">
                    <div>
                        <label class="block text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-bottom: 0.35rem;">SERIES START</label>
                        <input
                            type="number"
                            name="start_no"
                            id="series_start"
                            required
                            placeholder="E.G. 1812400"
                            oninput="checkLiveSeriesRange(); resetAvailability();"
                            class="w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                            style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.5rem 0.75rem;"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-bottom: 0.35rem;">SERIES END</label>
                        <input
                            type="number"
                            name="end_no"
                            id="series_end"
                            required
                            placeholder="E.G. 1812499"
                            oninput="checkLiveSeriesRange(); resetAvailability();"
                            class="w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                            style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.5rem 0.75rem;"
                        >
                    </div>
                </div>

                <div id="validation-error"
                     class="hidden rounded text-xs font-extrabold tracking-wide uppercase"
                     style="margin-bottom: 1rem; padding: 0.65rem 0.85rem; background-color: #fee2e2; border: 1.5px solid #b91c1c; color: #7f1d1d;">
                    <span id="error-message">ANG SERIES START AY HINDI PWEDENG MAS MALAKI SA SERIES END.</span>
                </div>

                <div id="availability-success"
                     class="hidden rounded text-xs font-extrabold tracking-wide uppercase"
                     style="margin-bottom: 1rem; padding: 0.65rem 0.85rem; background-color: #dcfce7; border: 1.5px solid #15803d; color: #14532d;">
                    <span>HANDA NA ANG SERIES RANGE NA ITO PARA I-SAVE.</span>
                </div>

                <div class="flex justify-end"
                     style="gap: 0.6rem; border-top: 2px solid #94a3b8; padding-top: 0.9rem; margin-top: 1.15rem;">
                    <button type="button"
                            onclick="handleCheckAvailability()"
                            class="rounded text-xs font-extrabold tracking-wider uppercase transition"
                            style="background-color: #f1f5f9; color: #0f172a; border: 1.5px solid #475569; padding: 0.5rem 0.95rem;">
                        CHECK AVAILABILITY
                    </button>
                    <button type="submit"
                            id="submit-btn"
                            disabled
                            class="rounded text-xs font-extrabold tracking-wider uppercase transition opacity-50 cursor-not-allowed"
                            style="background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d; padding: 0.5rem 0.95rem;">
                        SAVE SERIES
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL COMPONENT (DELETE SERIES) ================= -->
    <div x-show="openDeleteModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 uppercase"
         style="background-color: rgba(15, 23, 42, 0.55);">
        <div class="relative w-full max-w-md rounded-md shadow-xl overflow-hidden z-10"
             style="background-color: #ffffff; border: 2px solid #475569; padding: 1.5rem; color: #0f172a;">

            <div class="flex justify-between items-center"
                 style="margin-bottom: 1.15rem; padding-bottom: 0.75rem; border-bottom: 2px solid #94a3b8;">
                <h3 class="text-sm font-extrabold tracking-wider uppercase flex items-center gap-1.5" style="color: #991b1b;">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    DELETE {{ $cfg['label'] }} SERIES
                </h3>
                <button type="button"
                        @click="openDeleteModal = false"
                        style="color: #0f172a;"
                        class="text-xl font-extrabold leading-none">&times;</button>
            </div>

            <form action="{{ route('coc.destroySeries') }}" method="POST" id="deleteCocForm" onsubmit="return validateDeleteRange(event)">
                @csrf
                @method('DELETE')
                <input type="hidden" name="tab" value="{{ $tab }}">

                <p class="text-[11px] font-extrabold tracking-wide uppercase rounded"
                   style="margin-bottom: 1rem; padding: 0.65rem 0.85rem; background-color: #fee2e2; border: 1.5px solid #b91c1c; color: #7f1d1d;">
                    <strong>PAALALA:</strong> ANG MGA {{ $cfg['label'] }} NA MAY STATUS NA <strong>AVAILABLE</strong> LAMANG SA LOOB NG IBIBIGAY MONG RANGE ANG PERMANENTENG MABUBURA.
                </p>

                <div class="grid grid-cols-2" style="gap: 1rem; margin-bottom: 0.9rem;">
                    <div>
                        <label class="block text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-bottom: 0.35rem;">SERIES START</label>
                        <input
                            type="number"
                            name="start_no"
                            id="delete_start"
                            required
                            placeholder="E.G. 18985001"
                            oninput="checkDeleteLiveRange()"
                            class="w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                            style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.5rem 0.75rem;"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-bottom: 0.35rem;">SERIES END</label>
                        <input
                            type="number"
                            name="end_no"
                            id="delete_end"
                            required
                            placeholder="E.G. 18985010"
                            oninput="checkDeleteLiveRange()"
                            class="w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                            style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.5rem 0.75rem;"
                        >
                    </div>
                </div>

                <div id="delete-validation-error"
                     class="hidden rounded text-xs font-extrabold tracking-wide uppercase"
                     style="margin-bottom: 1rem; padding: 0.65rem 0.85rem; background-color: #fee2e2; border: 1.5px solid #b91c1c; color: #7f1d1d;">
                    <span id="delete-error-message">ANG SERIES START AY HINDI PWEDENG MAS MALAKI SA SERIES END SA PAGBURA.</span>
                </div>

                <div class="flex justify-end"
                     style="gap: 0.6rem; border-top: 2px solid #94a3b8; padding-top: 0.9rem; margin-top: 1.15rem;">
                    <button type="button"
                            @click="openDeleteModal = false"
                            class="rounded text-xs font-extrabold tracking-wider uppercase transition"
                            style="background-color: #f1f5f9; color: #0f172a; border: 1.5px solid #475569; padding: 0.5rem 0.95rem;">
                        CANCEL
                    </button>
                    <button type="submit"
                            id="delete-submit-btn"
                            class="rounded text-xs font-extrabold tracking-wider uppercase transition"
                            style="background-color: #b91c1c; color: #ffffff; border: 1.5px solid #7f1d1d; padding: 0.5rem 0.95rem;">
                        CONFIRM DELETE
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript Logic at CSS Overrides -->
<script>
    let isCheckedAndAvailable = false;
    const cancelDetectTimers = {};
    const cancelDetectedState = {
        coc: null,
        policy: null,
        or: null,
    };

    function scheduleCancelDetect(type, val, key) {
        clearTimeout(cancelDetectTimers[key]);
        cancelDetectTimers[key] = setTimeout(() => {
            detectCancelItem(type, val, key);
        }, 300);
    }

    function updateCancelAgentMatchBanner() {
        const alertEl = document.getElementById('cancel-agent-match-alert');
        const submitBtn = document.getElementById('confirm-cancel-btn');
        if (!alertEl) return true;

        const coc = cancelDetectedState.coc;
        const policy = cancelDetectedState.policy;
        const orItem = cancelDetectedState.or;

        const presentItems = [
            coc ? { label: 'COC', ...coc } : null,
            policy ? { label: 'POLICY', ...policy } : null,
            orItem ? { label: 'OR', ...orItem } : null,
        ].filter(Boolean);

        const setSubmitEnabled = (enabled) => {
            if (!submitBtn) return;
            submitBtn.disabled = !enabled;
            if (enabled) {
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        };

        if (presentItems.length === 0) {
            alertEl.classList.add('hidden');
            alertEl.textContent = '';
            setSubmitEnabled(true);
            return true;
        }

        // 1. Check kung may record na hindi existing
        const missingItem = presentItems.find(it => it.exists === false);
        if (missingItem) {
            alertEl.classList.remove('hidden');
            alertEl.style.backgroundColor = '#fee2e2';
            alertEl.style.border = '1.5px solid #b91c1c';
            alertEl.style.color = '#7f1d1d';
            alertEl.textContent = `HINDI MA-CANCEL: WALANG ${missingItem.label} RECORD NA NAHANAP SA DATABASE.`;
            setSubmitEnabled(false);
            return false;
        }

        // 2. Check kung may record na hindi USED o ASSIGNED (e.g. AVAILABLE, CANCELLED)
        const invalidStatusItem = presentItems.find(it => !it.can_cancel);
        if (invalidStatusItem) {
            alertEl.classList.remove('hidden');
            alertEl.style.backgroundColor = '#fee2e2';
            alertEl.style.border = '1.5px solid #b91c1c';
            alertEl.style.color = '#7f1d1d';
            alertEl.textContent = `HINDI PWEDENG I-CANCEL ANG ${invalidStatusItem.label} (STATUS: ${invalidStatusItem.status}). USED O ASSIGNED LANG ANG PWEDE.`;
            setSubmitEnabled(false);
            return false;
        }

        // 3. Check kung pare-pareho ang agent_id kapag 2 o higit pang items ang nailagay
        if (presentItems.length >= 2) {
            const distinctAgents = [...new Set(presentItems.map(it => it.agent_id ?? 'NULL'))];
            if (distinctAgents.length > 1 || distinctAgents.includes('NULL')) {
                alertEl.classList.remove('hidden');
                alertEl.style.backgroundColor = '#fee2e2';
                alertEl.style.border = '1.5px solid #b91c1c';
                alertEl.style.color = '#7f1d1d';
                alertEl.textContent = 'AGENT MISMATCH: DAPAT PARE-PAREHO ANG AGENT ID NG COC, POLICY, AT OR.';
                setSubmitEnabled(false);
                return false;
            }

            alertEl.classList.remove('hidden');
            alertEl.style.backgroundColor = '#dcfce7';
            alertEl.style.border = '1.5px solid #15803d';
            alertEl.style.color = '#14532d';
            alertEl.textContent = `READY TO CANCEL — AGENT MATCHED: ${presentItems[0].agent_name}`;
            setSubmitEnabled(true);
            return true;
        }

        alertEl.classList.add('hidden');
        alertEl.textContent = '';
        setSubmitEnabled(true);
        return true;
    }

    function validateCancelAgentMatch(event) {
        if (!updateCancelAgentMatchBanner()) {
            event.preventDefault();
            return false;
        }
        return true;
    }

    function detectCancelItem(type, val, key) {
        const infoEl = document.getElementById(`detect-${key}-info`);
        if (!infoEl) return;

        const trimmed = String(val || '').trim();
        if (trimmed === '') {
            cancelDetectedState[key] = null;
            infoEl.classList.add('hidden');
            infoEl.textContent = '';
            updateCancelAgentMatchBanner();
            return;
        }

        infoEl.classList.remove('hidden');
        infoEl.style.backgroundColor = '#f1f5f9';
        infoEl.style.border = '1.5px solid #64748b';
        infoEl.style.color = '#0f172a';
        infoEl.textContent = 'CHECKING DATABASE...';

        const params = new URLSearchParams({ type: type, no: trimmed });

        fetch(`{{ route('coc.inspectCancelItem') }}?${params.toString()}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (!data.found) {
                cancelDetectedState[key] = null;
                infoEl.classList.add('hidden');
                updateCancelAgentMatchBanner();
                return;
            }

            cancelDetectedState[key] = data;

            if (!data.exists) {
                infoEl.style.backgroundColor = '#fee2e2';
                infoEl.style.border = '1.5px solid #b91c1c';
                infoEl.style.color = '#7f1d1d';
                infoEl.textContent = `NOT FOUND: ${trimmed}`;
                updateCancelAgentMatchBanner();
                return;
            }

            if (data.can_cancel) {
                infoEl.style.backgroundColor = '#dcfce7';
                infoEl.style.border = '1.5px solid #15803d';
                infoEl.style.color = '#14532d';
            } else {
                infoEl.style.backgroundColor = '#fef08a';
                infoEl.style.border = '1.5px solid #a16207';
                infoEl.style.color = '#713f12';
            }

            infoEl.textContent = data.message || `STATUS: ${data.status}`;
            updateCancelAgentMatchBanner();
        })
        .catch(() => {
            cancelDetectedState[key] = null;
            infoEl.style.backgroundColor = '#fee2e2';
            infoEl.style.border = '1.5px solid #b91c1c';
            infoEl.style.color = '#7f1d1d';
            infoEl.textContent = 'ERROR CHECKING DATABASE.';
            updateCancelAgentMatchBanner();
        });
    }

    function checkLiveSeriesRange() {
        const startInput = document.getElementById('series_start').value;
        const endInput = document.getElementById('series_end').value;
        const errorDiv = document.getElementById('validation-error');
        const errorMsg = document.getElementById('error-message');

        if (startInput && endInput) {
            const startVal = parseInt(startInput, 10);
            const endVal = parseInt(endInput, 10);

            if (startVal > endVal) {
                errorMsg.innerText = "WARNING: ANG SERIES START AY HINDI PWEDENG MAS MALAKI SA SERIES END.";
                errorDiv.classList.remove('hidden');
                return false;
            }
        }
        errorDiv.classList.add('hidden');
        return true;
    }

    function resetAvailability() {
        isCheckedAndAvailable = false;
        const successDiv = document.getElementById('availability-success');
        if (successDiv) successDiv.classList.add('hidden');

        const submitBtn = document.getElementById('submit-btn');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }

    function handleCheckAvailability() {
        const typeEl = document.getElementById('coc_type');
        const classEl = document.getElementById('coc_class');
        const typeInput = typeEl ? typeEl.value : 'NA';
        const classInput = classEl ? classEl.value : 'NA';
        const startInput = document.getElementById('series_start').value;
        const endInput = document.getElementById('series_end').value;
        const errorDiv = document.getElementById('validation-error');
        const errorMsg = document.getElementById('error-message');
        const successDiv = document.getElementById('availability-success');
        const submitBtn = document.getElementById('submit-btn');

        if (!typeInput || !classInput || !startInput || !endInput) {
            errorMsg.innerText = "MANGYARING PUNAN ANG LAHAT NG REQUIRED FIELDS BAGO MAG-CHECK.";
            errorDiv.classList.remove('hidden');
            return;
        }

        if (!checkLiveSeriesRange()) return;

        errorDiv.classList.add('hidden');
        successDiv.classList.add('hidden');

        const params = new URLSearchParams({
            tab: '{{ $tab }}',
            start: startInput,
            end: endInput,
            class: classInput,
            type: typeInput
        });

        fetch(`/check-coc-availability?${params.toString()}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.json();
        })
        .then(data => {
            if (!data.available) {
                errorMsg.innerHTML = `<strong>HINDI PWEDE:</strong> ${String(data.message || '').toUpperCase()}`;
                errorDiv.classList.remove('hidden');
                resetAvailability();
            } else {
                isCheckedAndAvailable = true;
                successDiv.classList.remove('hidden');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        })
        .catch(() => {
            isCheckedAndAvailable = true;
            successDiv.classList.remove('hidden');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        });
    }

    function validateCocSeries(event) {
        if (!isCheckedAndAvailable) {
            event.preventDefault();
            alert('KAILANGAN MO MUNANG I-CLICK ANG CHECK AVAILABILITY BUTTON.');
            return false;
        }
        return checkLiveSeriesRange();
    }

    function checkDeleteLiveRange() {
        const startInput = document.getElementById('delete_start').value;
        const endInput = document.getElementById('delete_end').value;
        const errorDiv = document.getElementById('delete-validation-error');
        const errorMsg = document.getElementById('delete-error-message');
        const submitBtn = document.getElementById('delete-submit-btn');

        if (startInput && endInput) {
            const startVal = parseInt(startInput, 10);
            const endVal = parseInt(endInput, 10);

            if (startVal > endVal) {
                errorMsg.innerText = "WARNING: ANG SERIES START AY HINDI PWEDENG MAS MALAKI SA SERIES END SA PAGBURA.";
                errorDiv.classList.remove('hidden');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                return false;
            }
        }
        errorDiv.classList.add('hidden');
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        return true;
    }

    function validateDeleteRange(event) {
        if (!checkDeleteLiveRange()) {
            event.preventDefault();
            return false;
        }
        return confirm('SIGURADO KA BA NA NAIS MONG BURAHIN ANG SERYE NG {{ $cfg['label'] }} NA ITO? HINDI NA ITO MABABAWI KAILANMAN.');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const successAlert = document.getElementById('flash-success-alert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                successAlert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => successAlert.remove(), 500);
            }, 5000);
        }
    });
</script>

<style>
    .coc-table-vivid input::placeholder {
        color: #334155 !important;
        opacity: 1 !important;
    }

    .custom-pagination-container nav > div:first-child,
    .custom-pagination-container nav > div:last-child > div:first-child {
        display: none !important;
    }

    .custom-pagination-container nav,
    .custom-pagination-container nav > div:last-child,
    .custom-pagination-container nav > div:last-child > div:last-child {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        flex-wrap: wrap !important;
        gap: 0 !important;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .custom-pagination-container nav a span,
    .custom-pagination-container nav button span,
    .custom-pagination-container nav span[aria-disabled="true"] span,
    .custom-pagination-container nav span[aria-current="page"] span {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: transparent !important;
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin: 0 !important;
        min-width: 0 !important;
        height: auto !important;
        color: inherit !important;
        font-weight: inherit !important;
        border-radius: 0 !important;
    }

    .custom-pagination-container nav a,
    .custom-pagination-container nav button,
    .custom-pagination-container nav span[aria-disabled="true"],
    .custom-pagination-container nav span[aria-current="page"] {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 30px !important;
        height: 30px !important;
        padding: 0 8px !important;
        margin-left: -1.5px !important;
        background-color: #ffffff !important;
        color: #0f172a !important;
        border: 1.5px solid #475569 !important;
        border-radius: 0 !important;
        font-size: 11px !important;
        font-weight: 800 !important;
        line-height: 1 !important;
        text-decoration: none !important;
        box-shadow: none !important;
        box-sizing: border-box !important;
        position: relative !important;
    }

    .custom-pagination-container nav > div:last-child > div:last-child > :first-child,
    .custom-pagination-container nav > div:last-child > div:last-child > a:first-child,
    .custom-pagination-container nav > div:last-child > div:last-child > span:first-child {
        margin-left: 0 !important;
        border-top-left-radius: 6px !important;
        border-bottom-left-radius: 6px !important;
    }

    .custom-pagination-container nav > div:last-child > div:last-child > :last-child,
    .custom-pagination-container nav > div:last-child > div:last-child > a:last-child,
    .custom-pagination-container nav > div:last-child > div:last-child > span:last-child {
        border-top-right-radius: 6px !important;
        border-bottom-right-radius: 6px !important;
    }

    .custom-pagination-container nav a:hover,
    .custom-pagination-container nav button:hover {
        background-color: #dcfce7 !important;
        border-color: #15803d !important;
        color: #14532d !important;
        z-index: 2 !important;
    }

    .custom-pagination-container nav span[aria-current="page"] {
        background-color: #15803d !important;
        color: #ffffff !important;
        border-color: #14532d !important;
        font-weight: 800 !important;
        z-index: 3 !important;
    }

    .custom-pagination-container nav svg {
        width: 13px !important;
        height: 13px !important;
        display: block !important;
    }

    html, body {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    html::-webkit-scrollbar,
    body::-webkit-scrollbar {
        display: none;
    }
    [x-cloak] {
        display: none !important;
    }
</style>