<div x-data="logsData()" class="rounded-md relative"
     style="background-color: #ffffff; border: 2px solid #475569; color: #0f172a;">

    <!-- Tab Navigation Header Section -->
    <div style="padding: 0.65rem 1.35rem; background-color: #f1f5f9; border-bottom: 2px solid #475569;">
        <nav class="flex items-center" style="gap: 0.75rem;" aria-label="Tabs">
            <a href="{{ request()->fullUrlWithQuery(['tab' => 'all', 'page' => 1]) }}"
               class="rounded text-xs font-extrabold tracking-wider uppercase whitespace-nowrap transition"
               style="padding: 0.5rem 0.9rem; {{ request('tab', 'all') === 'all'
                   ? 'background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d;'
                   : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #475569;' }}">
                ALL TRANSACTIONS
            </a>
            <a href="{{ request()->fullUrlWithQuery(['tab' => 'isap', 'page' => 1]) }}"
               class="rounded text-xs font-extrabold tracking-wider uppercase whitespace-nowrap transition"
               style="padding: 0.5rem 0.9rem; {{ request('tab') === 'isap'
                   ? 'background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d;'
                   : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #475569;' }}">
                ISAP
            </a>
            <a href="{{ request()->fullUrlWithQuery(['tab' => 'oicp', 'page' => 1]) }}"
               class="rounded text-xs font-extrabold tracking-wider uppercase whitespace-nowrap transition"
               style="padding: 0.5rem 0.9rem; {{ request('tab') === 'oicp'
                   ? 'background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d;'
                   : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #475569;' }}">
                OICP
            </a>
        </nav>
    </div>

    <!-- Search, Limiter & Filter Header Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center relative"
         style="gap: 0.85rem; padding: 0.95rem 1.35rem; background-color: #ffffff; border-bottom: 1.5px solid #475569;">

        <!-- Left Side: Dynamic Batch Button & Limiter -->
        <div class="flex flex-wrap items-center" style="gap: 0.85rem;">

            <!-- Lalabas lamang kung nasa 'isap' tab -->
            @if(request('tab') === 'isap')
                <button type="button"
                        @click="batchAction('Batch ISAP')"
                        :disabled="selectedLogs.length === 0"
                        class="batch-auth-btn rounded text-xs font-extrabold tracking-wider uppercase transition flex items-center whitespace-nowrap"
                        :style="selectedLogs.length === 0
                            ? 'background-color: #e2e8f0 !important; color: #0f172a !important; border: 1.5px solid #475569 !important; padding: 0.45rem 0.9rem !important; opacity: 1 !important; cursor: not-allowed !important;'
                            : 'background-color: #15803d !important; color: #ffffff !important; border: 1.5px solid #14532d !important; padding: 0.45rem 0.9rem !important; opacity: 1 !important; cursor: pointer !important;'">
                    <span>BATCH AUTHENTICATE</span>
                    <span x-show="selectedLogs.length > 0"
                          class="rounded text-[10px] font-extrabold"
                          style="background-color: #ffffff; color: #14532d; padding: 0.1rem 0.45rem; margin-left: 0.45rem;"
                          x-text="selectedLogs.length"></span>
                </button>
            @endif

            <!-- Lalabas lamang kung nasa 'oicp' tab -->
            @if(request('tab') === 'oicp')
                <button type="button"
                        @click="batchAction('Batch OICP')"
                        :disabled="selectedLogs.length === 0"
                        class="batch-auth-btn rounded text-xs font-extrabold tracking-wider uppercase transition flex items-center whitespace-nowrap"
                        :style="selectedLogs.length === 0
                            ? 'background-color: #e2e8f0 !important; color: #0f172a !important; border: 1.5px solid #475569 !important; padding: 0.45rem 0.9rem !important; opacity: 1 !important; cursor: not-allowed !important;'
                            : 'background-color: #15803d !important; color: #ffffff !important; border: 1.5px solid #14532d !important; padding: 0.45rem 0.9rem !important; opacity: 1 !important; cursor: pointer !important;'">
                    <span>BATCH AUTHENTICATE</span>
                    <span x-show="selectedLogs.length > 0"
                          class="rounded text-[10px] font-extrabold"
                          style="background-color: #ffffff; color: #14532d; padding: 0.1rem 0.45rem; margin-left: 0.45rem;"
                          x-text="selectedLogs.length"></span>
                </button>
            @endif

            <!-- Limiter -->
            <div class="flex items-center text-xs font-extrabold tracking-wider uppercase whitespace-nowrap"
                 style="gap: 0.5rem; color: #0f172a;">
                <span>SHOW:</span>
                <select x-model="perPage" @change="performSearch()"
                        class="logs-field-bold rounded text-xs font-extrabold uppercase focus:outline-none cursor-pointer"
                        style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; height: 34px; padding: 0 0.6rem;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span>ENTRIES</span>
            </div>
        </div>

        <!-- Right Side: Search & Filter Group -->
        <div class="flex justify-end items-center relative w-full sm:w-auto">
            <div class="flex items-stretch rounded overflow-hidden w-full sm:w-auto"
                 style="background-color: #ffffff; border: 1.5px solid #475569; height: 34px;">
                <input type="text"
                       x-model="search"
                       @input.debounce.500ms="performSearch()"
                       placeholder="SEARCH..."
                       class="logs-field-bold bg-transparent text-xs font-extrabold tracking-wider uppercase focus:outline-none w-full sm:w-64"
                       style="color: #000000; padding: 0 0.8rem; height: 100%;">

                <button type="button"
                        @click="performSearch()"
                        class="transition flex items-center justify-center shrink-0 cursor-pointer"
                        style="color: #0f172a; border-left: 1.5px solid #475569; width: 34px; height: 100%; background-color: #f1f5f9;">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>

                <button type="button"
                        @click="showFilter = !showFilter"
                        class="text-xs font-extrabold tracking-wider uppercase flex items-center justify-center shrink-0 transition cursor-pointer"
                        style="gap: 0.4rem; color: #0f172a; border-left: 1.5px solid #475569; padding: 0 0.85rem; height: 100%; background-color: #e2e8f0;">
                    <svg class="w-3.5 h-3.5" style="color: #14532d;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span>FILTER</span>
                </button>
            </div>

            <!-- Filter Dropdown Box -->
            <div x-show="showFilter"
                 x-cloak
                 @click.away="showFilter = false"
                 @keydown.escape.window="showFilter = false"
                 x-transition
                 class="absolute right-0 top-11 z-50 w-80 rounded-md shadow-xl text-xs"
                 style="display: none; background-color: #ffffff; border: 2px solid #475569; padding: 1.1rem;">
                <div class="flex justify-between items-center"
                     style="margin-bottom: 0.85rem; padding-bottom: 0.55rem; border-bottom: 1.5px solid #475569;">
                    <span class="font-extrabold tracking-wider uppercase" style="color: #14532d;">TRANSACTIONS FILTER</span>
                    <button type="button"
                            @click="from = '{{ \Carbon\Carbon::today()->format('Y-m-d') }}'; to = '{{ \Carbon\Carbon::today()->format('Y-m-d') }}'; search = ''; performSearch(); showFilter = false;"
                            class="text-[11px] font-extrabold tracking-wider uppercase transition cursor-pointer"
                            style="color: #0f172a;">
                        RESET FILTER
                    </button>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <div>
                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                               style="color: #0f172a; margin-bottom: 0.3rem;">FROM DATE</label>
                        <input type="date" x-model="from"
                               class="logs-field-bold w-full rounded text-xs font-extrabold uppercase focus:outline-none"
                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.45rem 0.7rem;">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                               style="color: #0f172a; margin-bottom: 0.3rem;">TO DATE</label>
                        <input type="date" x-model="to"
                               class="logs-field-bold w-full rounded text-xs font-extrabold uppercase focus:outline-none"
                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.45rem 0.7rem;">
                    </div>
                    <button type="button"
                            @click="performSearch(); showFilter = false"
                            class="w-full rounded text-xs font-extrabold tracking-wider uppercase transition cursor-pointer"
                            style="margin-top: 0.25rem; background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d; padding: 0.55rem 0.9rem;">
                        APPLY FILTER
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div id="logs-table-content" class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[760px]">
            <thead>
                <tr style="background-color: #e2e8f0; border-bottom: 2px solid #475569;">
                    @if(request('tab') === 'isap' || request('tab') === 'oicp')
                        <th class="w-11 text-center whitespace-nowrap"
                            style="padding: 0.7rem 0.75rem; border-right: 1.5px solid #64748b;">
                            <input type="checkbox" @click="toggleSelectAll()" class="rounded cursor-pointer" style="border: 1.5px solid #475569;">
                        </th>
                    @endif
                    <th class="text-[11px] font-extrabold uppercase tracking-wider whitespace-nowrap"
                        style="color: #14532d; padding: 0.7rem 1rem;">ASSURED NAME</th>
                    <th class="text-[11px] font-extrabold uppercase tracking-wider whitespace-nowrap w-32"
                        style="color: #14532d; padding: 0.7rem 1rem;">COC NUMBER</th>
                    <th class="text-[11px] font-extrabold uppercase tracking-wider whitespace-nowrap w-36"
                        style="color: #14532d; padding: 0.7rem 1rem;">PLATE NUMBER</th>
                    <th class="text-[11px] font-extrabold uppercase tracking-wider whitespace-nowrap w-48"
                        style="color: #14532d; padding: 0.7rem 1rem;">AGENT</th>
                    <th class="text-[11px] font-extrabold uppercase tracking-wider whitespace-nowrap w-44"
                        style="color: #14532d; padding: 0.7rem 1rem;">DATE ISSUED</th>
                    <th class="text-[11px] font-extrabold uppercase tracking-wider whitespace-nowrap w-28"
                        style="color: #14532d; padding: 0.7rem 1rem;">OPTION</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $isAdmin = strtolower((string) auth()->user()?->role) === 'administrator';
                    $currentUserId = (int) auth()->id();
                @endphp

                @forelse($logs as $log)
                @php
                    $canManageRow = $isAdmin || ((int) ($log->created_by ?? 0) === $currentUserId);
                @endphp
                <tr class="transition duration-150 hover:bg-[#f1f5f9]"
                    style="border-bottom: 1.5px solid #94a3b8; background-color: #ffffff;"
                    data-coc="{{ $log->coc_no ?? '' }}"
                    data-policy="{{ $log->policy_no ?? '' }}"
                    data-plate="{{ $log->plate_no ?? 'None' }}"
                    data-assured="{{ $log->assured ?? 'None' }}"
                    data-address="{{ $log->address ?? '' }}"
                    data-barangay="{{ $log->barangay ?? '' }}"
                    data-municipality="{{ $log->municipality ?? '' }}"
                    data-province="{{ $log->province ?? '' }}"
                    data-or="{{ $log->or_no ?? '' }}"
                    data-mvtype="{{ $log->denomination ?? 'HB' }}"
                    data-mvfile="{{ $log->mv_file ?? 'None' }}"
                    data-motor="{{ $log->engine_no ?? 'None' }}"
                    data-chassis="{{ $log->chassis_no ?? 'None' }}"
                    data-color="{{ $log->color ?? '' }}"
                    data-series="{{ $log->series ?? '' }}"
                    data-make="{{ $log->make ?? '' }}"
                    data-year="{{ $log->year_model ?? '' }}"
                    data-created="{{ $log->created_at }}">

                    @if(request('tab') === 'isap' || request('tab') === 'oicp')
                        <td class="text-center whitespace-nowrap"
                            style="padding: 0.65rem 0.75rem; border-right: 1.5px solid #cbd5e1;">
                            <input type="checkbox"
                                   value="{{ $log->id }}"
                                   x-model="selectedLogs"
                                   class="log-checkbox rounded cursor-pointer"
                                   style="border: 1.5px solid #475569;">
                        </td>
                    @endif

                    <td class="text-xs font-extrabold uppercase align-middle"
                        style="color: #000000; padding: 0.65rem 1rem;">
                        <div class="max-w-[280px] sm:max-w-[360px] truncate" title="{{ $log->assured }}">
                            {{ $log->assured }}
                        </div>
                    </td>

                    <td class="text-xs font-extrabold font-mono uppercase whitespace-nowrap align-middle"
                        style="color: #0f172a; padding: 0.65rem 1rem;">{{ $log->coc_no }}</td>

                    <td class="text-xs font-extrabold uppercase whitespace-nowrap align-middle"
                        style="color: #14532d; padding: 0.65rem 1rem;">{{ $log->plate_no }}</td>

                    <td class="text-xs font-extrabold uppercase align-middle"
                        style="color: #0f172a; padding: 0.65rem 1rem;">
                        <span class="inline-block max-w-[175px] truncate align-middle rounded text-[10px] font-extrabold font-mono uppercase"
                              style="background-color: #e2e8f0; color: #0f172a; border: 1.5px solid #475569; padding: 0.2rem 0.55rem;"
                              title="{{ $log->agent }}">
                            {{ $log->agent }}
                        </span>
                    </td>

                    <td class="text-xs font-extrabold font-mono uppercase whitespace-nowrap align-middle"
                        style="color: #0f172a; padding: 0.65rem 1rem;">
                        {{ \Carbon\Carbon::parse($log->created_at)->format('Y-m-d H:i') }}
                    </td>

                    <td class="text-xs font-extrabold uppercase whitespace-nowrap align-middle"
                        style="padding: 0.65rem 1rem;"
                        x-data="editModalData('{{ $log->province ?? '' }}', '{{ $log->municipality ?? '' }}', '{{ $log->barangay ?? '' }}')">
                        <div class="flex items-center" style="gap: 0.65rem;">
                            <a href="{{ route('ctpl.show', $log->transaction_id) }}"
                               class="hover:underline font-extrabold"
                               style="color: #14532d;">VIEW</a>

                            @if($canManageRow)
                                <!-- Trigger Button -->
                                <button @click="openModal()" type="button"
                                        class="hover:underline bg-transparent border-0 p-0 cursor-pointer font-extrabold uppercase"
                                        style="color: #000000;">
                                    EDIT
                                </button>
                            @endif
                        </div>

                        @if($canManageRow)
                            <!-- Modal Overlay -->
                            <div x-show="openEditModal"
                                x-cloak
                                @keydown.escape.window="openEditModal = false"
                                class="fixed inset-0 flex items-center justify-center overflow-y-auto"
                                style="display: none; z-index: 9999; background-color: rgba(15, 23, 42, 0.45); backdrop-filter: blur(3px); -webkit-backdrop-filter: blur(3px); padding: 1.5rem;">

                                <!-- Modal Box -->
                                <div @click.away="openEditModal = false"
                                     class="rounded-md shadow-2xl w-full max-w-[1440px] text-left relative my-auto overflow-hidden"
                                     style="background-color: #ffffff; border: 2px solid #475569; color: #0f172a; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);">

                                    <!-- Header -->
                                    <div class="flex justify-between items-center"
                                         style="padding: 1rem 1.5rem; background-color: #f1f5f9; border-bottom: 2px solid #475569;">
                                        <div class="flex items-center" style="gap: 0.6rem;">
                                            <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #14532d;"></span>
                                            <h3 class="text-xs font-extrabold tracking-wider uppercase" style="color: #14532d;">
                                                EDIT TRANSACTION LOG (ID: {{ $log->transaction_id }})
                                            </h3>
                                        </div>
                                        <button @click="openEditModal = false"
                                                type="button"
                                                class="text-xs font-extrabold rounded cursor-pointer flex items-center justify-center transition"
                                                style="width: 28px; height: 28px; color: #0f172a; background-color: #ffffff; border: 1.5px solid #475569;">
                                            ✕
                                        </button>
                                    </div>

                                    <!-- Form na may 3 Columns -->
                                    <form action="{{ route('transaction-logs.update', $log->transaction_id) }}"
                                          method="POST"
                                          style="padding: 1.5rem; background-color: #f8fafc;">
                                        @csrf
                                        @method('PUT')

                                        <div class="grid grid-cols-1 lg:grid-cols-3 text-xs items-stretch" style="gap: 1.25rem;">

                                            <!-- 1. Assured Details -->
                                            <div class="rounded-md flex flex-col"
                                                 style="background-color: #ffffff; border: 2px solid #475569; padding: 1.35rem; gap: 0.95rem;">
                                                <h4 class="text-xs font-extrabold tracking-wider uppercase"
                                                    style="color: #14532d; border-bottom: 1.5px solid #475569; padding-bottom: 0.65rem;">
                                                    1. ASSURED DETAILS
                                                </h4>

                                                <div>
                                                    <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                           style="color: #0f172a; margin-bottom: 0.35rem;">ASSURED NAME</label>
                                                    <input name="assured"
                                                           type="text"
                                                           value="{{ $log->assured }}"
                                                           class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                           style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;"
                                                           required />
                                                </div>

                                                <div>
                                                    <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                           style="color: #0f172a; margin-bottom: 0.35rem;">HOUSE NO. / STREET / SUBDV</label>
                                                    <input name="address"
                                                           type="text"
                                                           value="{{ $log->address }}"
                                                           class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                           style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;"
                                                           required />
                                                </div>

                                                <!-- Province Dropdown -->
                                                <div>
                                                    <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                           style="color: #0f172a; margin-bottom: 0.35rem;">PROVINCE</label>
                                                    <select x-model="selectedProvinceId"
                                                            @change="handleProvinceChange()"
                                                            class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none cursor-pointer"
                                                            style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;"
                                                            required>
                                                        <option value="">SELECT PROVINCE...</option>
                                                        <template x-for="prov in provinces" :key="prov.id">
                                                            <option :value="prov.id" x-text="(prov.province_name || '').toUpperCase()"></option>
                                                        </template>
                                                    </select>
                                                    <input type="hidden" name="province" x-model="province">
                                                </div>

                                                <!-- Municipality / City Dropdown -->
                                                <div>
                                                    <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                           style="color: #0f172a; margin-bottom: 0.35rem;">MUNICIPALITY / CITY</label>
                                                    <select x-model="selectedMunicipalityId"
                                                            @change="handleMunicipalityChange()"
                                                            :disabled="!selectedProvinceId"
                                                            class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none cursor-pointer disabled:opacity-60"
                                                            style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;"
                                                            required>
                                                        <option value="">SELECT MUNICIPALITY...</option>
                                                        <template x-for="mun in municipalities" :key="mun.id">
                                                            <option :value="mun.id" x-text="(mun.municipality_name || '').toUpperCase()"></option>
                                                        </template>
                                                    </select>
                                                    <input type="hidden" name="municipality" x-model="municipality">
                                                </div>

                                                <!-- Barangay Dropdown -->
                                                <div>
                                                    <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                           style="color: #0f172a; margin-bottom: 0.35rem;">BARANGAY</label>
                                                    <select x-model="selectedBarangayId"
                                                            @change="handleBarangayChange()"
                                                            :disabled="!selectedMunicipalityId"
                                                            class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none cursor-pointer disabled:opacity-60"
                                                            style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;"
                                                            required>
                                                        <option value="">SELECT BARANGAY...</option>
                                                        <option value="-">-</option>
                                                        <template x-for="brgy in barangays" :key="brgy.id">
                                                            <option :value="brgy.id" x-text="(brgy.barangay_name || '').toUpperCase()"></option>
                                                        </template>
                                                    </select>
                                                    <input type="hidden" name="barangay" x-model="barangay">
                                                </div>
                                            </div>

                                            <!-- 2. Vehicle Specification -->
                                            <div class="rounded-md flex flex-col"
                                                 style="background-color: #ffffff; border: 2px solid #475569; padding: 1.35rem; gap: 0.95rem;">
                                                <h4 class="text-xs font-extrabold tracking-wider uppercase"
                                                    style="color: #14532d; border-bottom: 1.5px solid #475569; padding-bottom: 0.65rem;">
                                                    2. VEHICLE SPECIFICATION
                                                </h4>

                                                <div class="grid grid-cols-2" style="gap: 0.9rem;">
                                                    <div>
                                                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                               style="color: #0f172a; margin-bottom: 0.35rem;">YEAR MODEL</label>
                                                        <input name="year_model"
                                                               type="text"
                                                               value="{{ $log->year_model ?? '' }}"
                                                               class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                    </div>
                                                    <div>
                                                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                               style="color: #0f172a; margin-bottom: 0.35rem;">MAKE</label>
                                                        <input name="make"
                                                               type="text"
                                                               value="{{ $log->make ?? '' }}"
                                                               class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-2" style="gap: 0.9rem;">
                                                    <div>
                                                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                               style="color: #0f172a; margin-bottom: 0.35rem;">SERIES</label>
                                                        <input name="series"
                                                               type="text"
                                                               value="{{ $log->series ?? '' }}"
                                                               class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                    </div>
                                                    <div>
                                                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                               style="color: #0f172a; margin-bottom: 0.35rem;">COLOR</label>
                                                        <input name="color"
                                                               type="text"
                                                               value="{{ $log->color ?? '' }}"
                                                               class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-2" style="gap: 0.9rem;">
                                                    <div>
                                                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                               style="color: #0f172a; margin-bottom: 0.35rem;">MV FILE NO.</label>
                                                        <input name="file_no"
                                                               type="text"
                                                               value="{{ $log->mv_file ?? '' }}"
                                                               class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                    </div>
                                                    <div>
                                                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                               style="color: #0f172a; margin-bottom: 0.35rem;">PLATE NUMBER</label>
                                                        <input name="plate_no"
                                                               type="text"
                                                               value="{{ $log->plate_no ?? '' }}"
                                                               class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-2" style="gap: 0.9rem;">
                                                    <div>
                                                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                               style="color: #0f172a; margin-bottom: 0.35rem;">CHASSIS NUMBER</label>
                                                        <input name="chassis_no"
                                                               type="text"
                                                               value="{{ $log->chassis_no ?? '' }}"
                                                               class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                    </div>
                                                    <div>
                                                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                               style="color: #0f172a; margin-bottom: 0.35rem;">ENGINE NUMBER</label>
                                                        <input name="engine_no"
                                                               type="text"
                                                               value="{{ $log->engine_no ?? '' }}"
                                                               class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                           style="color: #0f172a; margin-bottom: 0.35rem;">DENOMINATION</label>
                                                    <input name="denomination"
                                                           type="text"
                                                           value="{{ $log->denomination ?? '' }}"
                                                           class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                           style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                </div>
                                            </div>

                                            <!-- 3. Allocation and Payment -->
                                            <div class="rounded-md flex flex-col justify-between"
                                                 style="background-color: #ffffff; border: 2px solid #475569; padding: 1.35rem; gap: 1.25rem;">
                                                <div style="display: flex; flex-direction: column; gap: 0.95rem;">
                                                    <h4 class="text-xs font-extrabold tracking-wider uppercase"
                                                        style="color: #14532d; border-bottom: 1.5px solid #475569; padding-bottom: 0.65rem;">
                                                        3. ALLOCATION AND PAYMENT
                                                    </h4>

                                                    <div>
                                                        <span class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                              style="color: #0f172a; margin-bottom: 0.35rem;">COC NUMBER</span>
                                                        <div class="logs-field-bold w-full rounded text-xs font-extrabold font-mono uppercase"
                                                             style="background-color: #e2e8f0; color: #0f172a; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;">
                                                            {{ $log->coc_no ?? 'N/A' }}
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <span class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                              style="color: #0f172a; margin-bottom: 0.35rem;">POLICY NUMBER</span>
                                                        <div class="logs-field-bold w-full rounded text-xs font-extrabold font-mono uppercase"
                                                             style="background-color: #e2e8f0; color: #0f172a; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;">
                                                            {{ $log->policy_no }}
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                               style="color: #0f172a; margin-bottom: 0.35rem;">AGENT NAME</label>
                                                        <input name="agent"
                                                               type="text"
                                                               value="{{ $log->agent ?? '' }}"
                                                               class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                    </div>

                                                    <div>
                                                        <label class="block text-[11px] font-extrabold tracking-wider uppercase"
                                                               style="color: #0f172a; margin-bottom: 0.35rem;">AMOUNT PAID (PREMIUM)</label>
                                                        <input name="amount"
                                                               type="text"
                                                               value="{{ $log->amount ?? '' }}"
                                                               class="logs-field-bold w-full rounded text-xs font-extrabold tracking-wider uppercase focus:outline-none"
                                                               style="background-color: #ffffff; color: #000000; border: 1.5px solid #475569; padding: 0.55rem 0.75rem;" />
                                                    </div>
                                                </div>

                                                <div class="flex items-center justify-between"
                                                     style="padding-top: 1rem; gap: 0.6rem; border-top: 1.5px solid #475569;">
                                                    <form action="{{ route('transaction-logs.cancel', $log->transaction_id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Sigurado ka bang gusto mong i-cancel ang policy na ito?');"
                                                          class="m-0">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit"
                                                                class="rounded font-extrabold text-xs tracking-wider uppercase transition cursor-pointer whitespace-nowrap"
                                                                style="background-color: #b91c1c; color: #ffffff; border: 1.5px solid #7f1d1d; padding: 0.55rem 0.9rem;">
                                                            CANCEL POLICY
                                                        </button>
                                                    </form>

                                                    <div class="flex items-center" style="gap: 0.55rem;">
                                                        <button @click="openEditModal = false"
                                                                type="button"
                                                                class="rounded font-extrabold text-xs tracking-wider uppercase transition cursor-pointer whitespace-nowrap"
                                                                style="background-color: #e2e8f0; color: #0f172a; border: 1.5px solid #475569; padding: 0.55rem 0.9rem;">
                                                            CLOSE
                                                        </button>
                                                        <button type="submit"
                                                                class="rounded font-extrabold text-xs tracking-wider uppercase transition cursor-pointer whitespace-nowrap"
                                                                style="background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d; padding: 0.55rem 1.05rem;">
                                                            SAVE CHANGES
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </form>

                                </div>
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ request('tab') === 'isap' || request('tab') === 'oicp' ? 7 : 6 }}"
                        class="text-center text-xs font-extrabold uppercase"
                        style="color: #0f172a; background-color: #ffffff; padding: 1.5rem 1rem;">
                        NO RECORDS FOUND WITHIN THIS DATE RANGE.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination & Summary Footer -->
    <div id="logs-pagination"
         class="flex flex-col sm:flex-row justify-between items-center text-xs font-extrabold uppercase custom-pagination-container"
         style="gap: 0.75rem; padding: 0.8rem 1.35rem; background-color: #f1f5f9; border-top: 2px solid #475569; color: #0f172a;">
        <div>
            SHOWING
            <span class="font-extrabold" style="color: #000000;">{{ $logs->firstItem() ?? 0 }}</span>
            TO
            <span class="font-extrabold" style="color: #000000;">{{ $logs->lastItem() ?? 0 }}</span>
            OF
            <span class="font-extrabold" style="color: #000000;">{{ $logs->total() }}</span>
            RESULTS
        </div>
        <div class="flex items-center justify-end">
            {{ $logs->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }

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
        border-color: #14532d !important;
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
</style>

<script>
function editModalData(initialProvince, initialMunicipality, initialBarangay) {
    return {
        openEditModal: false,
        provinces: window.dbProvinces || [],
        municipalities: [],
        barangays: [],

        province: initialProvince,
        municipality: initialMunicipality,
        barangay: initialBarangay,

        selectedProvinceId: '',
        selectedMunicipalityId: '',
        selectedBarangayId: '',

        init() {},

        async openModal() {
            this.openEditModal = true;

            if (!this.province) return;

            const prov = this.provinces.find(p => p.province_name.toUpperCase().trim() === this.province.toUpperCase().trim());
            if (prov) {
                this.selectedProvinceId = prov.id;

                try {
                    let res = await fetch(`/api/municipalities/${prov.id}`);
                    this.municipalities = await res.json();

                    if (this.municipality) {
                        const mun = this.municipalities.find(m => m.municipality_name.toUpperCase().trim() === this.municipality.toUpperCase().trim());
                        if (mun) {
                            this.selectedMunicipalityId = mun.id;

                            let resMun = await fetch(`/api/barangays/${mun.id}`);
                            this.barangays = await resMun.json();

                            if (this.barangay === '-') {
                                this.selectedBarangayId = '-';
                            } else if (this.barangay) {
                                const brgy = this.barangays.find(b => b.barangay_name.toUpperCase().trim() === this.barangay.toUpperCase().trim());
                                if (brgy) {
                                    this.selectedBarangayId = brgy.id;
                                }
                            }
                        }
                    }
                } catch (err) {
                    console.error('Error loading locations on open:', err);
                }
            }
        },

        async handleProvinceChange() {
            this.selectedMunicipalityId = '';
            this.selectedBarangayId = '';
            this.municipality = '';
            this.barangay = '';
            this.municipalities = [];
            this.barangays = [];

            const prov = this.provinces.find(p => p.id == this.selectedProvinceId);
            this.province = prov ? prov.province_name : '';

            if (!this.selectedProvinceId) return;

            try {
                let res = await fetch(`/api/municipalities/${this.selectedProvinceId}`);
                this.municipalities = await res.json();
            } catch (err) {
                console.error('Error fetching municipalities:', err);
            }
        },

        async handleMunicipalityChange() {
            this.selectedBarangayId = '';
            this.barangay = '';
            this.barangays = [];

            const mun = this.municipalities.find(m => m.id == this.selectedMunicipalityId);
            this.municipality = mun ? mun.municipality_name : '';

            if (!this.selectedMunicipalityId) return;

            try {
                let res = await fetch(`/api/barangays/${this.selectedMunicipalityId}`);
                this.barangays = await res.json();
            } catch (err) {
                console.error('Error fetching barangays:', err);
            }
        },

        handleBarangayChange() {
            if (this.selectedBarangayId === '-') {
                this.barangay = '-';
            } else {
                const brgy = this.barangays.find(b => b.id == this.selectedBarangayId);
                this.barangay = brgy ? brgy.barangay_name : '';
            }
        }
    }
}

function logsData() {
    return {
        search: '{{ request('search') }}',
        from: '{{ request('from', \Carbon\Carbon::today()->format('Y-m-d')) }}',
        to: '{{ request('to', \Carbon\Carbon::today()->format('Y-m-d')) }}',
        perPage: '{{ request('per_page', 10) }}',
        showFilter: false,
        selectedLogs: [],

        toggleSelectAll() {
            const checkboxes = document.querySelectorAll('.log-checkbox');
            if (this.selectedLogs.length === checkboxes.length) {
                this.selectedLogs = [];
            } else {
                this.selectedLogs = Array.from(checkboxes).map(cb => cb.value);
            }
        },

        async performSearch() {
            this.showFilter = false;
            const urlParams = new URLSearchParams(window.location.search);
            const currentTab = urlParams.get('tab') || 'all';

            const response = await fetch(`/transaction-logs?tab=${currentTab}&search=${encodeURIComponent(this.search)}&from=${this.from}&to=${this.to}&per_page=${this.perPage}`);
            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const tableContent = document.getElementById('logs-table-content');
            const paginationContent = document.getElementById('logs-pagination');

            tableContent.innerHTML = doc.getElementById('logs-table-content').innerHTML;
            paginationContent.innerHTML = doc.getElementById('logs-pagination').innerHTML;

            if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                window.Alpine.initTree(tableContent);
                window.Alpine.initTree(paginationContent);
            }

            const newUrl = `/transaction-logs?tab=${currentTab}&search=${encodeURIComponent(this.search)}&from=${this.from}&to=${this.to}&per_page=${this.perPage}`;
            window.history.pushState({}, '', newUrl);

            this.selectedLogs = [];
        },

        batchAction(type) {
            if (this.selectedLogs.length === 0) {
                alert('Please select at least one transaction.');
                return;
            }

            const rows = document.querySelectorAll('tbody tr');

            if (type === 'Batch ISAP') {
                let csvContent = 'ISAP\n';
                csvContent += 'COC_NO,PLATE_NO,MVFILE_NO,MOTOR_NO,CHASSIS_NO,INCE_DATE,EXPI_DATE,PREM_TYPE,REG_TYPE,TAX_TYPE,ASSURED_NAME,ASSURED_TIN,MV_TYPE\n';

                rows.forEach(row => {
                    const checkbox = row.querySelector('.log-checkbox');
                    if (checkbox && this.selectedLogs.includes(checkbox.value)) {
                        const rawCoc = row.getAttribute('data-coc') || '';
                        const cocNo = '010' + rawCoc;
                        const plateNo = row.getAttribute('data-plate') || 'None';
                        const mvFileNo = row.getAttribute('data-mvfile') || 'None';
                        const motorNo = row.getAttribute('data-motor') || 'None';
                        const chassisNo = row.getAttribute('data-chassis') || 'None';

                        let rawAssuredName = row.getAttribute('data-assured') || 'None';
                        const assuredName = rawAssuredName.replace(/[^a-zA-Z0-9\s]/g, '').trim();

                        const createdAtStr = row.getAttribute('data-created') || '';
                        const createdDate = new Date(createdAtStr);
                        const validDate = isNaN(createdDate.getTime()) ? new Date() : createdDate;

                        const inceDate = (validDate.getMonth() + 1) + '/' + validDate.getDate() + '/' + validDate.getFullYear();

                        const expDateObj = new Date(validDate);
                        expDateObj.setFullYear(expDateObj.getFullYear() + 1);
                        const expiDate = (expDateObj.getMonth() + 1) + '/' + expDateObj.getDate() + '/' + expDateObj.getFullYear();

                        const regType = 'R';
                        const taxType = '0';
                        const assuredTin = '111-111-111-11111';

                        const rawMvType = (row.getAttribute('data-mvtype') || '').trim().toUpperCase();
                        let mvType = 'HB';
                        switch (rawMvType) {
                            case 'MC': mvType = 'M'; break;
                            case 'MTC': mvType = 'MS'; break;
                            case 'CAR':
                            case 'PASSENGER CAR':
                            case 'COUPE':
                            case 'HATCHBACK':
                            case 'SEDAN': mvType = 'C'; break;
                            case 'SUV': mvType = 'SV'; break;
                            case 'UTILITY VEHICLE': mvType = 'UV'; break;
                            case 'TRICYCLE': mvType = 'TC'; break;
                            case 'TRUCK': mvType = 'TK'; break;
                            case 'TRAILER': mvType = 'TL'; break;
                            default: mvType = rawMvType || 'HB';
                        }

                        let premType = '10';
                        switch (mvType) {
                            case 'C':
                            case 'SV':
                            case 'UV':
                                premType = '1';
                                break;
                            case 'M':
                            case 'MS':
                            case 'TC':
                            case 'TL':
                                premType = '7';
                                break;
                            case 'TK':
                                premType = '3';
                                break;
                        }

                        const rowData = [
                            cocNo, plateNo, mvFileNo, motorNo, chassisNo,
                            inceDate, expiDate, premType, regType, taxType,
                            assuredName, assuredTin, mvType
                        ];

                        csvContent += rowData.join(',') + '\n';
                    }
                });

                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.setAttribute('href', url);
                link.setAttribute('download', 'ISAPBatchAuthenticate.csv');
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

            } else if (type === 'Batch OICP') {
                if (typeof XLSX === 'undefined') {
                    alert('SheetJS (xlsx) library is not loaded.');
                    return;
                }

                const cleanPart = (val) => {
                    const v = (val || '').trim();
                    return (!v || v === '-' || v.toUpperCase() === 'NONE' || v.toUpperCase() === 'N/A') ? '' : v;
                };

                const oicpHeaders = [
                    'COC Number  *', 'Plate No  *', 'MV file Number *', 'Serial/Chassis No  *',
                    'Motor No./Engine No.  *', 'Assured Name *', 'Assured Address *',
                    'Inception Date  *', 'Expiration Date *', 'Vehicle Type  *', 'LTO MV Type  *',
                    'Mobile Number', 'Email Address', 'O.R Number', 'Policy Number',
                    'Series/Model', 'Vehicle Make', 'Year', 'Body Type', 'Color'
                ];

                const buildWorkbook = (templateBuffer = null) => {
                    let workbook;
                    let sheetName = 'Issuance';

                    if (templateBuffer) {
                        workbook = XLSX.read(templateBuffer, { type: 'array' });
                        sheetName = workbook.SheetNames.includes('Issuance')
                            ? 'Issuance'
                            : workbook.SheetNames[0];
                    } else {
                        workbook = XLSX.utils.book_new();
                        const ws = XLSX.utils.aoa_to_sheet([oicpHeaders]);
                        XLSX.utils.book_append_sheet(workbook, ws, sheetName);
                    }

                    const worksheet = workbook.Sheets[sheetName];
                    let rowIndex = 2;

                    rows.forEach(row => {
                        const checkbox = row.querySelector('.log-checkbox');
                        if (checkbox && this.selectedLogs.includes(checkbox.value)) {
                            const denom = (row.getAttribute('data-mvtype') || '').trim().toUpperCase();

                            let oicpVehicleType = 'Private Car';
                            if (['CAR', 'UTILITY VEHICLE', 'SEDAN', 'SUV', 'HATCHBACK', 'COUPE', 'PASSENGER CAR'].includes(denom)) {
                                oicpVehicleType = 'Private Car';
                            } else if (denom.includes('TRUCK')) {
                                oicpVehicleType = 'Heavy Trucks';
                            } else if (['MC', 'MTC', 'TRICYCLE'].includes(denom)) {
                                oicpVehicleType = 'Motorcycles/Tricycles, Trailers';
                            }

                            let ltoMvType = '';
                            if (denom === 'SUV') {
                                ltoMvType = 'SV';
                            } else if (denom === 'UTILITY VEHICLE') {
                                ltoMvType = 'UV';
                            } else if (['CAR', 'SEDAN', 'HATCHBACK', 'COUPE', 'PASSENGER'].some(t => denom.includes(t))) {
                                ltoMvType = 'C';
                            } else if (denom.includes('TRUCK')) {
                                ltoMvType = 'TK';
                            } else if (denom === 'MC') {
                                ltoMvType = 'M';
                            } else if (denom === 'MTC') {
                                ltoMvType = 'MS';
                            } else if (denom === 'TRICYCLE') {
                                ltoMvType = 'TC';
                            } else {
                                ltoMvType = denom;
                            }

                            const rawDateStr = (row.getAttribute('data-created') || '').trim();
                            const formattedDateStr = rawDateStr.includes(' ') ? rawDateStr.replace(' ', 'T') : rawDateStr;
                            const inceDateObj = new Date(formattedDateStr);
                            const validInceDate = isNaN(inceDateObj.getTime()) ? new Date() : inceDateObj;

                            const expiDateObj = new Date(validInceDate.getTime());
                            expiDateObj.setFullYear(expiDateObj.getFullYear() + 1);

                            const rawCoc = cleanPart(row.getAttribute('data-coc'));
                            const cocNumberWithTS = rawCoc === ''
                                ? ''
                                : (rawCoc.toUpperCase().startsWith('TS') ? rawCoc : 'TS' + rawCoc);

                            const fullAddress = [
                                cleanPart(row.getAttribute('data-address')),
                                cleanPart(row.getAttribute('data-barangay')),
                                cleanPart(row.getAttribute('data-municipality')),
                                cleanPart(row.getAttribute('data-province')),
                            ].filter(Boolean).join(', ') || 'N/A';

                            const orNumber = cleanPart(row.getAttribute('data-or'));

                            const rowData = [
                                cocNumberWithTS,                                        // A: COC Number *
                                row.getAttribute('data-plate') || '',                   // B: Plate No *
                                row.getAttribute('data-mvfile') || '',                  // C: MV file Number *
                                row.getAttribute('data-chassis') || '',                 // D: Serial/Chassis No *
                                row.getAttribute('data-motor') || '',                   // E: Motor No./Engine No. *
                                row.getAttribute('data-assured') || '',                 // F: Assured Name *
                                fullAddress,                                            // G: Assured Address *
                                { v: validInceDate, t: 'd', z: 'mm/dd/yyyy' },          // H: Inception Date *
                                { v: expiDateObj, t: 'd', z: 'mm/dd/yyyy' },            // I: Expiration Date *
                                oicpVehicleType,                                        // J: Vehicle Type *
                                ltoMvType,                                              // K: LTO MV Type *
                                '09209167801',                                          // L: Mobile Number
                                'TESS_ALPHA1@GMAIL.COM',                                // M: Email Address
                                orNumber,                                               // N: O.R Number
                                row.getAttribute('data-policy') || '',                  // O: Policy Number
                                row.getAttribute('data-series') || '',                  // P: Series/Model
                                row.getAttribute('data-make') || '',                    // Q: Vehicle Make
                                row.getAttribute('data-year') || '',                    // R: Year
                                denom,                                                  // S: Body Type
                                row.getAttribute('data-color') || ''                    // T: Color
                            ];

                            XLSX.utils.sheet_add_aoa(worksheet, [rowData], { origin: `A${rowIndex}` });
                            rowIndex++;
                        }
                    });

                    XLSX.writeFile(workbook, 'OICPBatchAuthenticate' + new Date().getTime() + '.xlsx');
                };

                fetch('/batch_template_renewal.xlsx')
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Template not found');
                        }
                        return response.arrayBuffer();
                    })
                    .then(buffer => buildWorkbook(buffer))
                    .catch(error => {
                        console.warn('Fallback workbook used because template failed to load:', error);
                        buildWorkbook(null);
                    });
            }
        }
    }
}
</script>