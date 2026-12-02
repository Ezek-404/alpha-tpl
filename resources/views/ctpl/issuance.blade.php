<x-app-layout>
    <style>
        html, body {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        html::-webkit-scrollbar, body::-webkit-scrollbar {
            display: none;
        }
        input::placeholder {
            color: #94a3b8;
            opacity: 1;
        }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #ffffff inset !important;
            -webkit-text-fill-color: #0f172a !important;
            caret-color: #0f172a !important;
            font-family: inherit !important;
            font-weight: 700 !important;
        }
        .ctpl-field-bold,
        .ctpl-field-bold option,
        .ctpl-field-bold optgroup {
            font-family: inherit !important;
            font-weight: 700 !important;
        }
        .ctpl-field-bold::placeholder {
            font-family: inherit !important;
            font-weight: 600 !important;
            color: #94a3b8 !important;
        }
    </style>

    <div class="min-h-screen w-full uppercase"
         style="background-color: #f8fafc; padding-top: 2rem; padding-bottom: 2.5rem; padding-left: 1.5rem; padding-right: 1.5rem; width: 100%;"
         x-data="issuanceData()">
        <div class="w-full" style="width: 100%;">

            <!-- SUCCESS / CONFIRMATION BANNER -->
            @if (session('success') || session('status'))
                <div id="ctpl-success-banner"
                     class="rounded-md w-full flex items-center justify-between gap-4"
                     style="background-color: #f0fdf4; border: 2px solid #15803d; color: #15803d; padding: 0.95rem 1.35rem; margin-bottom: 1.25rem;">
                    <div class="flex items-center gap-2.5 text-xs font-extrabold tracking-wider uppercase">
                        <span class="inline-block w-2.5 h-2.5 rounded-full shrink-0" style="background-color: #15803d;"></span>
                        <span>{{ session('success') ?? session('status') }}</span>
                    </div>
                    <button type="button"
                            onclick="document.getElementById('ctpl-success-banner').remove()"
                            class="text-xs font-extrabold uppercase px-2.5 py-1 rounded cursor-pointer"
                            style="background-color: #ffffff; color: #15803d; border: 1.5px solid #86efac;">
                        CLOSE
                    </button>
                </div>
            @endif

            <!-- ERROR / VALIDATION BANNER -->
            @if (session('error') || $errors->any())
                <div id="ctpl-error-banner"
                     class="rounded-md w-full flex items-start justify-between gap-4"
                     style="background-color: #fef2f2; border: 2px solid #dc2626; color: #991b1b; padding: 0.95rem 1.35rem; margin-bottom: 1.25rem;">
                    <div class="text-xs font-bold tracking-wider uppercase space-y-1">
                        @if (session('error'))
                            <div>{{ session('error') }}</div>
                        @endif
                        @foreach ($errors->all() as $error)
                            <div>• {{ $error }}</div>
                        @endforeach
                    </div>
                    <button type="button"
                            onclick="document.getElementById('ctpl-error-banner').remove()"
                            class="text-xs font-extrabold uppercase px-2.5 py-1 rounded cursor-pointer shrink-0"
                            style="background-color: #ffffff; color: #991b1b; border: 1.5px solid #fca5a5;">
                        CLOSE
                    </button>
                </div>
            @endif

            <!-- MAIN SINGLE-CARD CONTAINER (FULL WIDTH) -->
            <div class="rounded-md shadow-xs w-full"
                 style="background-color: #ffffff; border: 2px solid #cbd5e1; width: 100%;">

                <!-- MAIN CARD HEADER -->
                <div class="flex items-center justify-between gap-4"
                     style="padding: 1.05rem 1.65rem; background-color: #f1f5f9; border-bottom: 2px solid #cbd5e1;">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #15803d;"></span>
                        <h1 class="text-sm font-extrabold tracking-wider uppercase" style="color: #15803d; line-height: 1.2;">
                            CTPL ISSUANCE
                        </h1>
                    </div>
                </div>

                <!-- MAIN CARD BODY -->
                <div style="padding: 1.65rem;">

                    <!-- Quick Vehicle Search Card -->
                    <div class="rounded-md"
                         style="background-color: #ffffff; border: 2px solid #64748b; padding: 1.25rem; margin-bottom: 1.5rem;">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider"
                            style="color: #15803d; margin-bottom: 0.85rem; line-height: 1.2;">
                            QUICK VEHICLE SEARCH & AUTOFILL
                        </h3>

                        <div class="flex flex-col sm:flex-row" style="gap: 0.75rem;">
                            <select x-model="searchType"
                                    class="ctpl-field-bold rounded text-xs font-bold tracking-wider uppercase focus:outline-none sm:w-1/4"
                                    style="background-color: #ffffff; color: #1e293b; border: 1.5px solid #64748b; padding: 0.55rem 0.75rem;">
                                <option value="plate_no">PLATE NUMBER</option>
                                <option value="file_no">MV FILE NUMBER</option>
                                <option value="chassis_no">CHASSIS NUMBER</option>
                                <option value="engine_no">ENGINE NUMBER</option>
                            </select>

                            <div class="flex-grow">
                                <input type="text"
                                       x-model="searchValue"
                                       autofocus
                                       @keydown.enter.prevent="executeSearch()"
                                       placeholder="ENTER VALUE AND PRESS ENTER..."
                                       class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none"
                                       style="background-color: #ffffff; color: #1e293b; border: 1.5px solid #64748b; padding: 0.55rem 0.85rem;">
                            </div>

                            <button type="button"
                                    @click="executeSearch()"
                                    :disabled="isSearching"
                                    class="rounded text-xs font-bold tracking-wider uppercase whitespace-nowrap transition disabled:opacity-50"
                                    style="background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d; padding: 0.55rem 1.25rem;">
                                <span x-text="isSearching ? 'SEARCHING...' : 'SEARCH'"></span>
                            </button>
                        </div>

                        <p x-show="isSearching" class="text-xs font-semibold tracking-wider uppercase" style="color: #b45309; margin-top: 0.6rem;">
                            SEARCHING VEHICLE...
                        </p>
                        <p x-show="searchError" x-text="searchError.toUpperCase()" class="text-xs font-bold tracking-wider uppercase" style="color: #b91c1c; margin-top: 0.6rem;"></p>

                        <div x-show="searchResults.length > 0"
                             style="margin-top: 0.9rem; border-top: 1.5px solid #94a3b8; padding-top: 0.9rem;">
                            <p class="text-xs font-semibold tracking-wider uppercase" style="color: #475569; margin-bottom: 0.6rem;">
                                SELECT A VEHICLE TO AUTOFILL THE FORM:
                            </p>
                            <div class="max-h-48 overflow-y-auto" style="display: flex; flex-direction: column; gap: 0.5rem;">
                                <template x-for="item in searchResults" :key="item.vehicle_id || item.plate_no">
                                    <div @click="selectVehicle(item)"
                                         class="rounded cursor-pointer flex justify-between items-center transition"
                                         style="background-color: #f8fafc; border: 1.5px solid #64748b; padding: 0.65rem 0.9rem;">
                                        <div>
                                            <div>
                                                <span class="text-xs font-bold tracking-wider uppercase"
                                                      style="color: #15803d;"
                                                      x-text="(item.plate_no || item.file_no || '').toUpperCase()"></span>
                                                <span class="text-xs font-bold tracking-wider uppercase"
                                                      style="color: #1e293b; margin-left: 0.5rem;"
                                                      x-text="((item.year_model ? item.year_model + ' - ' : '') + (item.make || '') + ' ' + (item.series || '')).toUpperCase()"></span>
                                            </div>
                                            <span class="text-[11px] font-medium tracking-wide block uppercase"
                                                  style="color: #475569; margin-top: 0.15rem;"
                                                  x-text="('ASSURED: ' + (item.assured || 'N/A') + (item.address ? ' | ADDRESS: ' + item.address : '')).toUpperCase()"></span>
                                        </div>
                                        <span class="text-[11px] font-bold tracking-wider uppercase rounded whitespace-nowrap"
                                              style="background-color: #f0fdf4; color: #15803d; border: 1.5px solid #86efac; padding: 0.25rem 0.65rem;">
                                            SELECT
                                        </span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Form Submission -->
                    <form x-ref="issuanceForm"
                        action="/ctpl-issuance"
                        method="POST"
                        @submit.prevent="openConfirmModal()"
                        class="grid grid-cols-1 lg:grid-cols-12 items-start"
                        style="gap: 1.5rem;">
                        @csrf

                        <!-- COLUMN 1: Assured Details -->
                        <div class="lg:col-span-4 rounded-md min-h-[460px]"
                             style="background-color: #ffffff; border: 2px solid #64748b; padding: 1.35rem; display: flex; flex-direction: column; gap: 1rem;">
                            <h3 class="text-xs font-extrabold tracking-wider uppercase"
                                style="color: #15803d; border-bottom: 1.5px solid #94a3b8; padding-bottom: 0.65rem; line-height: 1.2;">
                                1. ASSURED DETAILS
                            </h3>

                            <div>
                                <label class="block text-[11px] font-semibold tracking-wider uppercase" style="color: #475569; margin-bottom: 0.35rem;">ASSURED NAME</label>
                                <input type="text" name="assured" x-model="assured_name" maxlength="100" required placeholder="JUANA DELA CRUZ"
                                       class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none"
                                       style="background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;">
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold tracking-wider uppercase" style="color: #475569; margin-bottom: 0.35rem;">HOUSE NO. / STREET / SUBDV</label>
                                <input type="text" name="address" x-model="address" maxlength="250" required placeholder="HOUSE NO. / STREET"
                                       class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none"
                                       style="background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;">
                            </div>

                            <!-- Province Dropdown -->
                            <div>
                                <label class="block text-[11px] font-semibold tracking-wider uppercase" style="color: #475569; margin-bottom: 0.35rem;">PROVINCE</label>
                                <select x-model="selectedProvinceId" @change="handleProvinceChange()"
                                        class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none cursor-pointer"
                                        style="background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;" required>
                                    <option value="">SELECT PROVINCE...</option>
                                    <template x-for="prov in provinces" :key="prov.id">
                                        <option :value="prov.id" x-text="(prov.province_name || '').toUpperCase()"></option>
                                    </template>
                                </select>
                                <input type="hidden" name="province" x-model="province">
                            </div>

                            <!-- Municipality / City Dropdown -->
                            <div>
                                <label class="block text-[11px] font-semibold tracking-wider uppercase" style="color: #475569; margin-bottom: 0.35rem;">
                                    MUNICIPALITY / CITY
                                    <span x-show="loadingMunicipalities" class="text-[10px] font-bold uppercase" style="color: #b45309; margin-left: 0.25rem;">(LOADING...)</span>
                                </label>
                                <select x-model="selectedMunicipalityId" @change="handleMunicipalityChange()" :disabled="!selectedProvinceId || loadingMunicipalities"
                                        class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none cursor-pointer disabled:opacity-50"
                                        style="background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;" required>
                                    <option value="" x-text="loadingMunicipalities ? 'LOADING MUNICIPALITIES...' : 'SELECT MUNICIPALITY...'"></option>
                                    <template x-for="mun in municipalities" :key="mun.id">
                                        <option :value="mun.id" x-text="(mun.municipality_name || '').toUpperCase()"></option>
                                    </template>
                                </select>
                                <input type="hidden" name="municipality" x-model="municipality">
                            </div>

                            <!-- Barangay Dropdown -->
                            <div>
                                <label class="block text-[11px] font-semibold tracking-wider uppercase" style="color: #475569; margin-bottom: 0.35rem;">
                                    BARANGAY
                                    <span x-show="loadingBarangays" class="text-[10px] font-bold uppercase" style="color: #b45309; margin-left: 0.25rem;">(LOADING...)</span>
                                </label>
                                <select x-model="selectedBarangayId" @change="handleBarangayChange()" :disabled="!selectedMunicipalityId || loadingBarangays"
                                        class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none cursor-pointer disabled:opacity-50"
                                        style="background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;" required>
                                    <option value="" x-text="loadingBarangays ? 'LOADING BARANGAYS...' : 'SELECT BARANGAY...'"></option>
                                    <option value="-">-</option>
                                    <template x-for="brgy in barangays" :key="brgy.id">
                                        <option :value="brgy.id" x-text="(brgy.barangay_name || '').toUpperCase()"></option>
                                    </template>
                                </select>
                                <input type="hidden" name="barangay" x-model="barangay">
                            </div>
                        </div>

                        <!-- COLUMN 2: Vehicle Specification -->
                        <div class="lg:col-span-5 rounded-md min-h-[460px] transition-all duration-200"
                             :style="!isSection1Valid()
                                 ? 'background-color: #f1f5f9; border: 2px solid #64748b; padding: 1.35rem; display: flex; flex-direction: column; gap: 1rem; cursor: not-allowed;'
                                 : 'background-color: #ffffff; border: 2px solid #64748b; padding: 1.35rem; display: flex; flex-direction: column; gap: 1rem;'">
                            <div class="flex items-center justify-between"
                                 style="border-bottom: 1.5px solid #94a3b8; padding-bottom: 0.65rem;">
                                <h3 class="text-xs font-extrabold tracking-wider uppercase"
                                    style="color: #15803d; line-height: 1.2;">
                                    2. VEHICLE SPECIFICATION
                                </h3>
                                <span x-show="!isSection1Valid()"
                                      class="text-[10px] font-extrabold tracking-wider uppercase rounded"
                                      style="background-color: #e2e8f0; color: #475569; padding: 0.2rem 0.5rem;">
                                    COMPLETE SECTION 1 FIRST
                                </span>
                            </div>

                            <div class="grid grid-cols-2" style="gap: 1rem;">
                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">YEAR MODEL</label>
                                    <input type="number" name="year_model" x-model="year_model" min="1900" max="2100"
                                           :disabled="!isSection1Valid()" required placeholder="E.G. 2026"
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">MAKE</label>
                                    <input type="text" name="make" x-model="make" maxlength="50"
                                           :disabled="!isSection1Valid()" required placeholder="TOYOTA"
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">SERIES</label>
                                    <input type="text" name="series" x-model="series" maxlength="50"
                                           :disabled="!isSection1Valid()" required placeholder="VIOS"
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">COLOR</label>
                                    <input type="text" name="color" x-model="color" maxlength="50"
                                           :disabled="!isSection1Valid()" required placeholder="BLACK"
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'">
                                </div>
                            </div>

                            <div class="grid grid-cols-2" style="gap: 1rem;">
                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">MV FILE</label>
                                    <input type="text" autocomplete="off" name="mv_file" x-model="mv_file" maxlength="15"
                                           :disabled="!isSection1Valid()" required placeholder="MV FILE NO."
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">PLATE NUMBER</label>
                                    <input type="text" autocomplete="off" name="plate_no" x-model="plate_no" maxlength="7"
                                           :disabled="!isSection1Valid()" required placeholder="PLATE NO."
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">CHASSIS NUMBER</label>
                                    <input type="text" autocomplete="off" name="chassis_no" x-model="chassis_no" maxlength="30"
                                           :disabled="!isSection1Valid()" required placeholder="CHASSIS NO."
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">ENGINE NUMBER</label>
                                    <input type="text" autocomplete="off" name="engine_no" x-model="engine_no" maxlength="30"
                                           :disabled="!isSection1Valid()" required placeholder="ENGINE NO."
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                       :style="!isSection1Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">DENOMINATION</label>
                                <select name="denomination" x-model="denomination" @change="updateClassification()"
                                        :disabled="!isSection1Valid()" required
                                        class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                        :style="!isSection1Valid()
                                            ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                            : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'">
                                    <option value="" disabled selected>SELECT DENOMINATION...</option>
                                    <optgroup label="MOTORCYCLE">
                                        <option value="MC">MC</option>
                                        <option value="MTC">MTC</option>
                                    </optgroup>
                                    <optgroup label="PRIVATE CAR">
                                        <option value="CAR">CAR</option>
                                        <option value="PASSENGER CAR">PASSENGER CAR</option>
                                        <option value="SEDAN">SEDAN</option>
                                        <option value="HATCHBACK">HATCHBACK</option>
                                        <option value="UTILITY VEHICLE">UTILITY VEHICLE</option>
                                        <option value="COUPE">COUPE</option>
                                        <option value="SUV">SUV</option>
                                    </optgroup>
                                    <optgroup label="TRICYCLE">
                                        <option value="TRICYCLE">TRICYCLE</option>
                                    </optgroup>
                                    <optgroup label="COMMERCIAL VEHICLE">
                                        <option value="TRUCK">TRUCK</option>
                                        <option value="TRAILER">TRAILER</option>
                                    </optgroup>
                                </select>
                                <input type="hidden" name="vehicle_type" x-model="vehicleType">
                            </div>
                        </div>

                        <!-- COLUMN 3: Allocation and Payment -->
                        <div class="lg:col-span-3 rounded-md min-h-[460px] flex flex-col justify-between transition-all duration-200"
                             :style="!isSection1And2Valid()
                                 ? 'background-color: #f1f5f9; border: 2px solid #64748b; padding: 1.35rem; cursor: not-allowed;'
                                 : 'background-color: #ffffff; border: 2px solid #64748b; padding: 1.35rem;'">
                            <div style="display: flex; flex-direction: column; gap: 1rem;">
                                <div style="border-bottom: 1.5px solid #94a3b8; padding-bottom: 0.65rem;">
                                    <h3 class="text-xs font-extrabold tracking-wider uppercase flex items-center gap-1.5"
                                        style="color: #15803d; line-height: 1.2;">
                                        <svg class="w-4 h-4 shrink-0" style="color: #15803d;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                        3. ALLOCATION AND PAYMENT
                                    </h3>
                                </div>

                                <template x-if="last_transaction_date">
                                    <span class="text-[11px] font-semibold tracking-wider uppercase rounded flex items-center gap-1.5"
                                          style="color: #475569; background-color: #ffffff; border: 1.5px solid #64748b; padding: 0.45rem 0.7rem;">
                                        <span>LAST TRANSACTION:</span>
                                        <span class="font-bold" style="color: #15803d;" x-text="(last_transaction_date || '').toUpperCase()"></span>
                                    </span>
                                </template>

                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1And2Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">
                                        COC NUMBER
                                    </label>
                                    <input type="text" autocomplete="off"
                                           id="coc_number_input"
                                           name="coc_no"
                                           x-model="coc_no"
                                           @input="filterNumbers('coc_no')"
                                           maxlength="8"
                                           :disabled="!isSection1And2Valid()"
                                           required
                                           placeholder="E.G. 12345678"
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1And2Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : (cocError ? 'background-color: #ffffff; color: #b91c1c; border: 1.5px solid #fca5a5; padding: 0.5rem 0.75rem;' : (isCocVerified ? 'background-color: #ffffff; color: #15803d; border: 1.5px solid #86efac; padding: 0.5rem 0.75rem;' : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'))">

                                    <p x-show="cocValidating" class="text-[10px] font-semibold tracking-wider uppercase" style="color: #b45309; margin-top: 0.3rem;">
                                        VERIFYING AVAILABILITY...
                                    </p>
                                    <p x-show="cocError" x-text="(cocError || '').toUpperCase()" class="text-[10px] font-bold tracking-wider uppercase" style="color: #b91c1c; margin-top: 0.3rem;"></p>
                                    <p x-show="isCocVerified" class="text-[10px] font-bold tracking-wider uppercase" style="color: #15803d; margin-top: 0.3rem;">
                                        ✓ COC IS VALID AND AVAILABLE FOR THIS VEHICLE TYPE.
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1And2Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">
                                        POLICY NUMBER
                                    </label>
                                    <input type="text" autocomplete="off" name="policy_no" x-model="policy_no" @input="filterNumbers('policy_no')" maxlength="8" :disabled="!isSection1And2Valid()" required placeholder="E.G. 976503"
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1And2Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : (policyError ? 'background-color: #ffffff; color: #b91c1c; border: 1.5px solid #fca5a5; padding: 0.5rem 0.75rem;' : (isPolicyVerified ? 'background-color: #ffffff; color: #15803d; border: 1.5px solid #86efac; padding: 0.5rem 0.75rem;' : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'))">

                                    <p x-show="policyValidating" class="text-[10px] font-semibold tracking-wider uppercase" style="color: #b45309; margin-top: 0.3rem;">
                                        CHECKING POLICY AVAILABILITY...
                                    </p>
                                    <p x-show="policyError" x-text="(policyError || '').toUpperCase()" class="text-[10px] font-bold tracking-wider uppercase" style="color: #b91c1c; margin-top: 0.3rem;"></p>
                                    <p x-show="isPolicyVerified" class="text-[10px] font-bold tracking-wider uppercase" style="color: #15803d; margin-top: 0.3rem;">
                                        ✓ POLICY NUMBER IS AVAILABLE AND UNIQUE.
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1And2Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">
                                        OR / INVOICE NUMBER
                                    </label>
                                    <input type="text" autocomplete="off" name="or_no" x-model="or_no" @input="filterNumbers('or_no')" maxlength="20" :disabled="!isSection1And2Valid()" required placeholder="E.G. 3219251"
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1And2Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : (orError ? 'background-color: #ffffff; color: #b91c1c; border: 1.5px solid #fca5a5; padding: 0.5rem 0.75rem;' : (isOrVerified ? 'background-color: #ffffff; color: #15803d; border: 1.5px solid #86efac; padding: 0.5rem 0.75rem;' : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'))">

                                    <p x-show="orValidating" class="text-[10px] font-semibold tracking-wider uppercase" style="color: #b45309; margin-top: 0.3rem;">
                                        CHECKING OR AVAILABILITY...
                                    </p>
                                    <p x-show="orError" x-text="(orError || '').toUpperCase()" class="text-[10px] font-bold tracking-wider uppercase" style="color: #b91c1c; margin-top: 0.3rem;"></p>
                                    <p x-show="isOrVerified" class="text-[10px] font-bold tracking-wider uppercase" style="color: #15803d; margin-top: 0.3rem;">
                                        ✓ OR / INVOICE NUMBER IS AVAILABLE.
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1And2Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">
                                        AGENT NAME
                                    </label>
                                    <input type="text" name="agent" x-model="agent" :disabled="!isSection1And2Valid()" required placeholder="E.G. TS NA"
                                           class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                           :style="!isSection1And2Valid()
                                               ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem;'
                                               : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem;'">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold tracking-wider uppercase"
                                           :style="!isSection1And2Valid() ? 'color: #64748b; margin-bottom: 0.35rem;' : 'color: #475569; margin-bottom: 0.35rem;'">
                                        AMOUNT PAID (PREMIUM)
                                    </label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 flex items-center text-xs font-bold"
                                              :style="!isSection1And2Valid() ? 'color: #64748b; padding-left: 0.75rem;' : 'color: #475569; padding-left: 0.75rem;'">₱</span>
                                        <input type="number" autocomplete="off" step="0.01" name="amount" x-model="amount" :disabled="!isSection1And2Valid()" required placeholder="1,050.00"
                                               class="ctpl-field-bold w-full rounded text-xs font-bold tracking-wider uppercase focus:outline-none disabled:cursor-not-allowed"
                                               :style="!isSection1And2Valid()
                                                   ? 'background-color: #e2e8f0; color: #64748b; border: 1.5px solid #94a3b8; padding: 0.5rem 0.75rem 0.5rem 1.75rem;'
                                                   : 'background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; padding: 0.5rem 0.75rem 0.5rem 1.75rem;'">
                                    </div>
                                </div>

                                <div style="padding-top: 0.25rem;">
                                    <button type="submit" :disabled="!isFormValid() || isSubmitting"
                                            class="w-full rounded text-xs font-extrabold tracking-wider uppercase transition disabled:cursor-not-allowed cursor-pointer"
                                            :style="(!isFormValid() || isSubmitting)
                                                ? 'background-color: #cbd5e1; color: #64748b; border: 1.5px solid #64748b; padding: 0.65rem 1rem;'
                                                : 'background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d; padding: 0.65rem 1rem;'">
                                        <span x-text="isSubmitting ? 'ISSUING POLICY...' : 'ISSUE CTPL POLICY'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>

            </div>

        </div>

        <!-- CONFIRMATION MODAL BAGO I-SAVE ANG POLICY -->
        <div x-show="showConfirmModal"
             x-cloak
             @keydown.escape.window="if (showConfirmModal && !isSubmitting) { $event.preventDefault(); showConfirmModal = false; }"
             @keydown.enter.window="if (showConfirmModal && !isSubmitting) { $event.preventDefault(); $event.stopPropagation(); confirmAndSubmit(); }"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 uppercase"
             style="display: none; background-color: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px);">

            <div class="absolute inset-0" @click="if (!isSubmitting) showConfirmModal = false"></div>

            <div class="relative w-full max-w-md rounded-md overflow-hidden z-10"
                 style="background-color: #ffffff; border: 2px solid #64748b; box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.25);">

                <div class="flex items-center justify-between"
                     style="padding: 0.95rem 1.35rem; background-color: #f1f5f9; border-bottom: 2px solid #64748b;">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #15803d;"></span>
                        <h3 class="text-xs font-extrabold tracking-wider uppercase" style="color: #14532d;">
                            CONFIRM CTPL POLICY ISSUANCE
                        </h3>
                    </div>
                    <button type="button"
                            @click="if (!isSubmitting) showConfirmModal = false"
                            class="text-base font-extrabold leading-none cursor-pointer"
                            style="color: #334155;">&times;</button>
                </div>

                <div style="padding: 1.25rem 1.35rem;">
                    <p class="text-xs font-bold tracking-wider uppercase rounded"
                       style="background-color: #f0fdf4; color: #14532d; border: 1.5px solid #86efac; padding: 0.65rem 0.85rem; margin-bottom: 1rem;">
                        PLEASE VERIFY THE DETAILS BELOW BEFORE ISSUING THIS CTPL POLICY:
                    </p>

                    <div class="rounded overflow-hidden" style="border: 1.5px solid #94a3b8;">
                        <div class="flex justify-between items-center text-xs"
                             style="padding: 0.55rem 0.85rem; background-color: #ffffff; border-bottom: 1px solid #e2e8f0;">
                            <span class="font-bold" style="color: #475569;">ASSURED NAME:</span>
                            <span class="font-extrabold text-right" style="color: #0f172a;" x-text="(assured_name || '').toUpperCase()"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs"
                             style="padding: 0.55rem 0.85rem; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <span class="font-bold" style="color: #475569;">VEHICLE / PLATE:</span>
                            <span class="font-extrabold text-right" style="color: #0f172a;" x-text="((make || '') + ' ' + (series || '') + ' (' + (plate_no || '') + ')').toUpperCase()"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs"
                             style="padding: 0.55rem 0.85rem; background-color: #ffffff; border-bottom: 1px solid #e2e8f0;">
                            <span class="font-bold" style="color: #475569;">COC NUMBER:</span>
                            <span class="font-extrabold" style="color: #14532d;" x-text="coc_no"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs"
                             style="padding: 0.55rem 0.85rem; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <span class="font-bold" style="color: #475569;">POLICY NUMBER:</span>
                            <span class="font-extrabold" style="color: #14532d;" x-text="policy_no"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs"
                             style="padding: 0.55rem 0.85rem; background-color: #ffffff; border-bottom: 1px solid #e2e8f0;">
                            <span class="font-bold" style="color: #475569;">OR NUMBER:</span>
                            <span class="font-extrabold" style="color: #14532d;" x-text="or_no"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs"
                             style="padding: 0.55rem 0.85rem; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <span class="font-bold" style="color: #475569;">AGENT:</span>
                            <span class="font-extrabold" style="color: #0f172a;" x-text="(agent || '').toUpperCase()"></span>
                        </div>
                        <div class="flex justify-between items-center text-xs"
                             style="padding: 0.55rem 0.85rem; background-color: #ffffff;">
                            <span class="font-bold" style="color: #475569;">AMOUNT PAID:</span>
                            <span class="font-extrabold" style="color: #14532d;" x-text="'₱ ' + Number(amount || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span>
                        </div>
                    </div>

                    <div class="flex justify-end items-center"
                         style="gap: 0.65rem; margin-top: 1.25rem; padding-top: 0.95rem; border-top: 2px solid #cbd5e1;">
                        <button type="button"
                                @click="showConfirmModal = false"
                                :disabled="isSubmitting"
                                class="rounded text-xs font-extrabold tracking-wider uppercase cursor-pointer disabled:opacity-50"
                                style="background-color: #f8fafc; color: #334155; border: 1.5px solid #64748b; padding: 0.55rem 1rem;">
                            CANCEL
                        </button>
                        <button type="button"
                                @click="confirmAndSubmit()"
                                :disabled="isSubmitting"
                                class="rounded text-xs font-extrabold tracking-wider uppercase cursor-pointer disabled:opacity-50"
                                style="background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d; padding: 0.55rem 1.15rem;">
                            <span x-text="isSubmitting ? 'SAVING POLICY...' : 'CONFIRM & ISSUE'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    window.dbProvinces = @json($provinces ?? []);

    function issuanceData() {
        return {
            isSubmitting: false,
            showConfirmModal: false,
            assured_name: '',
            address: '',

            provinces: window.dbProvinces,
            municipalities: [],
            barangays: [],

            munCache: {},
            brgyCache: {},
            loadingMunicipalities: false,
            loadingBarangays: false,

            province: '',
            municipality: '',
            barangay: '',

            selectedProvinceId: '',
            selectedMunicipalityId: '',
            selectedBarangayId: '',

            searchController: null,
            cocController: null,
            policyController: null,
            orController: null,

            async fetchMunicipalities(provinceId) {
                if (!provinceId) return [];
                if (this.munCache[provinceId]) return this.munCache[provinceId];

                this.loadingMunicipalities = true;
                try {
                    const res = await fetch(`/api/municipalities/${encodeURIComponent(provinceId)}`);
                    const data = await res.json();
                    this.munCache[provinceId] = data;
                    return data;
                } catch (err) {
                    console.error('Error fetching municipalities:', err);
                    return [];
                } finally {
                    this.loadingMunicipalities = false;
                }
            },

            async fetchBarangays(municipalityId) {
                if (!municipalityId) return [];
                if (this.brgyCache[municipalityId]) return this.brgyCache[municipalityId];

                this.loadingBarangays = true;
                try {
                    const res = await fetch(`/api/barangays/${encodeURIComponent(municipalityId)}`);
                    const data = await res.json();
                    this.brgyCache[municipalityId] = data;
                    return data;
                } catch (err) {
                    console.error('Error fetching barangays:', err);
                    return [];
                } finally {
                    this.loadingBarangays = false;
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
                this.municipalities = await this.fetchMunicipalities(this.selectedProvinceId);
            },

            async handleMunicipalityChange() {
                this.selectedBarangayId = '';
                this.barangay = '';
                this.barangays = [];

                const mun = this.municipalities.find(m => m.id == this.selectedMunicipalityId);
                this.municipality = mun ? mun.municipality_name : '';

                if (!this.selectedMunicipalityId) return;
                this.barangays = await this.fetchBarangays(this.selectedMunicipalityId);
            },

            handleBarangayChange() {
                if (this.selectedBarangayId === '-') {
                    this.barangay = '-';
                } else {
                    const brgy = this.barangays.find(b => b.id == this.selectedBarangayId);
                    this.barangay = brgy ? brgy.barangay_name : '';
                }
            },

            vehicleType: '',
            denomination: '',
            year_model: '',
            make: '',
            series: '',
            color: '',
            mv_file: '',
            plate_no: '',
            chassis_no: '',
            engine_no: '',

            coc_no: '',
            policy_no: '',
            or_no: '',
            policy_expiry_date: '',
            last_transaction_date: '',
            agent: '',
            amount: '',

            searchType: 'plate_no',
            searchValue: '',
            isSearching: false,
            searchResults: [],
            searchError: '',

            cocError: '',
            cocValidating: false,
            isCocVerified: false,

            policyError: '',
            policyValidating: false,
            isPolicyVerified: false,
            policyTimeout: null,

            orError: '',
            orValidating: false,
            isOrVerified: false,
            orTimeout: null,

            denominations: {
                'MC': ['MC', 'MTC'],
                'PC': ['CAR', 'PASSENGER CAR', 'SEDAN', 'HATCHBACK', 'UTILITY VEHICLE', 'COUPE', 'SUV'],
                'TC': ['TRICYCLE'],
                'CV': ['TRUCK', 'TRAILER']
            },

            updateClassification() {
                if (!this.denomination) {
                    this.vehicleType = '';
                    return;
                }

                let denomUpper = this.denomination.toUpperCase();
                let matchedKey = '';

                for (let classKey in this.denominations) {
                    if (this.denominations[classKey].includes(denomUpper)) {
                        matchedKey = classKey;
                        break;
                    }
                }

                this.vehicleType = matchedKey || 'PC';

                this.isCocVerified = false;
                if (this.coc_no.length === 8) {
                    this.checkCocAvailability();
                }
            },

            openConfirmModal() {
                if (!this.isFormValid() || this.isSubmitting) return;
                this.showConfirmModal = true;
            },

            confirmAndSubmit() {
                if (!this.isFormValid() || this.isSubmitting) return;
                this.showConfirmModal = false;
                this.isSubmitting = true;

                if (typeof window.setPortalLoading === 'function') {
                    window.setPortalLoading(true, 'ISSUING CTPL POLICY...');
                }

                this.$nextTick(() => {
                    const form = this.$refs.issuanceForm || document.querySelector('form[action="/ctpl-issuance"]');
                    if (!form) return;

                    const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    if (metaToken) {
                        let tokenInput = form.querySelector('input[name="_token"]');
                        if (!tokenInput) {
                            tokenInput = document.createElement('input');
                            tokenInput.type = 'hidden';
                            tokenInput.name = '_token';
                            form.prepend(tokenInput);
                        }
                        tokenInput.value = metaToken;
                    }

                    form.submit();
                });
            },

            resetForm() {
                this.isSubmitting = false;
                this.showConfirmModal = false;
                this.assured_name = '';
                this.address = '';
                this.province = '';
                this.municipality = '';
                this.barangay = '';
                this.selectedProvinceId = '';
                this.selectedMunicipalityId = '';
                this.selectedBarangayId = '';
                this.municipalities = [];
                this.barangays = [];
                this.vehicleType = '';
                this.denomination = '';
                this.year_model = '';
                this.make = '';
                this.series = '';
                this.color = '';
                this.mv_file = '';
                this.plate_no = '';
                this.chassis_no = '';
                this.engine_no = '';
                this.coc_no = '';
                this.policy_no = '';
                this.or_no = '';
                this.policy_expiry_date = '';
                this.last_transaction_date = '';
                this.agent = '';
                this.amount = '';
                this.isCocVerified = false;
                this.isPolicyVerified = false;
                this.isOrVerified = false;
                this.cocError = '';
                this.policyError = '';
                this.orError = '';
                this.searchResults = [];
                this.searchValue = '';
                this.searchError = '';
            },

            hasUnsavedChanges() {
                if (this.isSubmitting) return false;
                return this.assured_name.trim() !== '' ||
                       this.address.trim() !== '' ||
                       this.province !== '' ||
                       this.municipality !== '' ||
                       this.barangay !== '' ||
                       this.vehicleType !== '' ||
                       this.plate_no.trim() !== '' ||
                       this.coc_no.trim() !== '' ||
                       this.or_no.trim() !== '' ||
                       this.last_transaction_date.trim() !== '';
            },

            init() {
                this.isSubmitting = false;
                this.showConfirmModal = false;

                this.$watch('searchValue', value => {
                    if (!value || value.trim() === '') {
                        this.searchResults = [];
                        this.searchError = '';
                    }
                });

                window.addEventListener('beforeunload', (event) => {
                    if (this.hasUnsavedChanges()) {
                        event.preventDefault();
                        event.returnValue = '';
                    }
                });

                window.addEventListener('pageshow', (event) => {
                    if (typeof window.setPortalLoading === 'function') {
                        window.setPortalLoading(false);
                    }
                    if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                        this.resetForm();
                    }
                });
            },

            filterNumbers(field) {
                this[field] = this[field].replace(/[^0-9]/g, '');

                if (field === 'coc_no') {
                    this.isCocVerified = false;
                    this.cocError = '';
                    if (this.coc_no.length === 8) {
                        this.checkCocAvailability();
                    }
                }

                if (field === 'policy_no') {
                    this.isPolicyVerified = false;
                    this.policyError = '';

                    clearTimeout(this.policyTimeout);
                    if (this.policy_no.trim() !== '') {
                        this.policyTimeout = setTimeout(() => {
                            this.checkPolicyUniqueness();
                        }, 400);
                    }
                }

                if (field === 'or_no') {
                    this.isOrVerified = false;
                    this.orError = '';

                    clearTimeout(this.orTimeout);
                    if (this.or_no.trim() !== '') {
                        this.orTimeout = setTimeout(() => {
                            this.checkOrAvailability();
                        }, 400);
                    }
                }
            },

            checkCocAvailability() {
                if (this.coc_no.length !== 8 || !this.vehicleType) return;

                if (this.cocController) this.cocController.abort();
                this.cocController = new AbortController();

                this.cocValidating = true;
                this.cocError = '';

                fetch(`/api/validate-coc?coc_no=${encodeURIComponent(this.coc_no)}&classification=${encodeURIComponent(this.vehicleType)}`, {
                    signal: this.cocController.signal
                })
                    .then(res => res.json())
                    .then(data => {
                        this.cocValidating = false;
                        if (data.valid) {
                            this.isCocVerified = true;
                            this.cocError = '';
                        } else {
                            this.isCocVerified = false;
                            this.cocError = data.message;
                        }
                    })
                    .catch(err => {
                        if (err.name === 'AbortError') return;
                        this.cocValidating = false;
                        this.cocError = 'Error connecting to validation server.';
                    });
            },

            checkPolicyUniqueness() {
                if (this.policy_no.trim() === '') return;

                if (this.policyController) this.policyController.abort();
                this.policyController = new AbortController();

                this.policyValidating = true;
                this.policyError = '';

                fetch(`/api/validate-policy?policy_no=${encodeURIComponent(this.policy_no)}`, {
                    signal: this.policyController.signal
                })
                    .then(res => res.json())
                    .then(data => {
                        this.policyValidating = false;
                        if (data.valid) {
                            this.isPolicyVerified = true;
                            this.policyError = '';
                        } else {
                            this.isPolicyVerified = false;
                            this.policyError = data.message;
                        }
                    })
                    .catch(err => {
                        if (err.name === 'AbortError') return;
                        this.policyValidating = false;
                        this.policyError = 'Error connecting to validation server.';
                    });
            },

            checkOrAvailability() {
                if (this.or_no.trim() === '') return;

                if (this.orController) this.orController.abort();
                this.orController = new AbortController();

                this.orValidating = true;
                this.orError = '';

                fetch(`/api/validate-or?or_no=${encodeURIComponent(this.or_no)}`, {
                    signal: this.orController.signal
                })
                    .then(res => res.json())
                    .then(data => {
                        this.orValidating = false;
                        if (data.valid) {
                            this.isOrVerified = true;
                            this.orError = '';
                        } else {
                            this.isOrVerified = false;
                            this.orError = data.message;
                        }
                    })
                    .catch(err => {
                        if (err.name === 'AbortError') return;
                        this.orValidating = false;
                        this.orError = 'Error connecting to validation server.';
                    });
            },

            executeSearch() {
                let val = this.searchValue.trim();
                if (!val) {
                    this.searchError = 'Please enter a value to search.';
                    return;
                }

                if (this.searchController) this.searchController.abort();
                this.searchController = new AbortController();

                this.isSearching = true;
                this.searchError = '';
                this.searchResults = [];

                fetch(`/api/search-vehicle?type=${encodeURIComponent(this.searchType)}&value=${encodeURIComponent(val)}`, {
                    signal: this.searchController.signal
                })
                    .then(res => res.json())
                    .then(res => {
                        this.isSearching = false;
                        if (res.success && Array.isArray(res.data)) {
                            if (res.data.length === 0) {
                                this.searchError = 'No vehicle found.';
                            } else {
                                this.searchResults = res.data;
                            }
                        } else {
                            this.searchError = 'No vehicle found.';
                        }
                    })
                    .catch(err => {
                        if (err.name === 'AbortError') return;
                        this.isSearching = false;
                        this.searchError = 'Error connecting to search server.';
                    });
            },

            hasEmptyAutofillFields() {
                return !this.isSection1And2Valid() ||
                       this.agent.trim() === '' ||
                       String(this.amount ?? '').trim() === '';
            },

            async selectVehicle(d) {
                this.assured_name  = d.assured || '';
                this.address       = d.address || '';
                this.denomination  = d.denomination ? d.denomination.toUpperCase() : '';
                this.year_model    = d.year_model || '';
                this.make          = d.make || '';
                this.series        = d.series || '';
                this.color         = d.color || '';
                this.mv_file       = d.file_no || d.mv_file || '';
                this.plate_no      = d.plate_no || '';
                this.chassis_no    = d.chassis_no || '';
                this.engine_no     = d.engine_no || '';

                this.last_transaction_date = (d.last_transaction_date && d.last_transaction_date !== '0000-00-00 00:00:00')
                    ? d.last_transaction_date
                    : (d.created_at || '');

                this.agent         = d.agent || '';
                this.amount        = d.amount || '';

                this.updateClassification();

                this.searchResults = [];
                this.searchValue = '';

                this.selectedProvinceId = '';
                this.selectedMunicipalityId = '';
                this.selectedBarangayId = '';
                this.province = '';
                this.municipality = '';
                this.barangay = '';
                this.municipalities = [];
                this.barangays = [];

                if (d.province || d.province_id) {
                    let prov = d.province_id
                        ? this.provinces.find(p => p.id == d.province_id)
                        : this.provinces.find(p => p.province_name.toUpperCase() === d.province.trim().toUpperCase());

                    if (prov) {
                        this.selectedProvinceId = prov.id;
                        this.province = prov.province_name;
                        this.municipalities = await this.fetchMunicipalities(prov.id);

                        if (d.municipality || d.municipality_id) {
                            let mun = d.municipality_id
                                ? this.municipalities.find(m => m.id == d.municipality_id)
                                : this.municipalities.find(m => m.municipality_name.toUpperCase() === d.municipality.trim().toUpperCase());

                            if (mun) {
                                this.selectedMunicipalityId = mun.id;
                                this.municipality = mun.municipality_name;

                                let targetBarangay = (d.barangay || '').trim();
                                if (targetBarangay === '-') {
                                    this.selectedBarangayId = '-';
                                    this.barangay = '-';
                                } else {
                                    this.barangays = await this.fetchBarangays(mun.id);
                                    if (d.barangay_id) {
                                        const brgy = this.barangays.find(b => b.id == d.barangay_id);
                                        if (brgy) {
                                            this.selectedBarangayId = brgy.id;
                                            this.barangay = brgy.barangay_name;
                                        }
                                    } else if (targetBarangay) {
                                        const brgy = this.barangays.find(b => b.barangay_name.toUpperCase() === targetBarangay.toUpperCase());
                                        if (brgy) {
                                            this.selectedBarangayId = brgy.id;
                                            this.barangay = brgy.barangay_name;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                if (this.hasEmptyAutofillFields()) {
                    return;
                }

                setTimeout(() => {
                    const cocField = document.getElementById('coc_number_input');
                    if (cocField && !cocField.disabled) {
                        cocField.focus();
                    }
                }, 50);
            },

            isSection1Valid() {
                return this.assured_name.trim() !== '' &&
                       this.address.trim() !== '' &&
                       this.province !== '' &&
                       this.municipality !== '' &&
                       this.barangay !== '';
            },

            isSection1And2Valid() {
                return this.isSection1Valid() &&
                       this.vehicleType !== '' &&
                       this.denomination !== '' &&
                       this.year_model >= 1900 && this.year_model <= 2100 &&
                       this.make.trim() !== '' &&
                       this.series.trim() !== '' &&
                       this.color.trim() !== '' &&
                       this.mv_file.trim() !== '' &&
                       this.plate_no.trim() !== '' &&
                       this.chassis_no.trim() !== '' &&
                       this.engine_no.trim() !== '';
            },

            isFormValid() {
                return this.isSection1And2Valid() &&
                   this.isCocVerified &&
                   this.isPolicyVerified &&
                   this.isOrVerified &&
                   this.agent.trim() !== '' &&
                   this.amount !== '';
            }
        }
    }
</script>
</x-app-layout>