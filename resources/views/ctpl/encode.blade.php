@section('title', 'MC CTPL Encode | ' . config('app.name', 'COC Portal'))
@section('meta_description', 'Encode MC CTPL issuance directly on the COC sheet template with live COC, policy, OR, and MV file checks.')

<x-app-layout>
    <style>
        .mc-fit-wrapper {
            width: 100%;
            height: calc(100vh - 5.5rem);
            min-height: 420px;
            padding: 0.5rem 0.75rem;
            background-color: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            overflow: hidden;
            box-sizing: border-box;
        }
        .mc-sheet {
            position: relative;
            aspect-ratio: 1.414 / 1;
            width: auto;
            height: calc(100% - 2.6rem);
            max-width: 100%;
            max-height: calc(100% - 2.6rem);
            background-image: url('{{ asset('images/coc_mc.png') }}');
            background-repeat: no-repeat;
            background-position: center center;
            background-size: 100% 100%;
            border: 2px solid #0f172a;
            font-family: Arial, Helvetica, sans-serif;
            box-sizing: border-box;
        }
        @media (max-aspect-ratio: 1.414/1) {
            .mc-sheet {
                width: 100%;
                height: auto;
            }
        }
        .mc-input {
            position: absolute;
            background-color: rgba(255, 255, 255, 0.84);
            border: 1px dashed rgba(21, 128, 61, 0.8);
            color: #000000;
            font-weight: 800;
            text-transform: uppercase;
            font-size: clamp(9.5px, 0.95vw, 13px);
            line-height: 1.1;
            padding: 0 5px;
            outline: none;
            box-sizing: border-box;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            transition: background-color 0.12s ease, border-color 0.12s ease, box-shadow 0.12s ease;
        }
        .mc-input-split {
            font-size: clamp(7.5px, 0.72vw, 10px);
            line-height: 1;
            padding: 0 4px;
        }
        .mc-input-split::placeholder {
            font-size: clamp(7px, 0.68vw, 9.5px);
        }
        .mc-input-mv {
            text-overflow: clip;
            font-size: clamp(8px, 0.78vw, 11px);
            padding: 0 3px;
            letter-spacing: -0.02em;
        }
        .mc-input-mv::placeholder {
            font-size: clamp(8.5px, 0.82vw, 11.5px);
            letter-spacing: 0.01em;
        }
        .mc-input::placeholder {
            color: #1e293b;
            font-weight: 700;
            letter-spacing: 0.02em;
            opacity: 1;
        }
        .mc-input-done {
            background-color: rgba(220, 252, 231, 0.92);
            border: 1.5px solid #15803d;
            color: #052e16;
        }
        .mc-input:focus {
            background-color: rgba(209, 250, 229, 0.98);
            border: 2px solid #16a34a;
            box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.28);
            color: #000000;
            z-index: 10;
        }
        .mc-input:focus::placeholder {
            color: #475569;
        }
        .mc-input-invalid {
            background-color: rgba(254, 226, 226, 0.94);
            border: 1.5px solid #b91c1c !important;
            color: #7f1d1d;
        }
        .mc-input-invalid:focus {
            background-color: rgba(254, 226, 226, 0.98);
            border: 2px solid #dc2626 !important;
            box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.22) !important;
        }
        .mc-input-assigned {
            background-color: rgba(254, 243, 199, 0.95);
            border: 1.5px solid #d97706 !important;
            color: #78350f;
        }
        .mc-input-assigned:focus {
            background-color: rgba(254, 243, 199, 0.98);
            border: 2px solid #b45309 !important;
            box-shadow: 0 0 0 2px rgba(217, 119, 6, 0.25) !important;
        }
        select.mc-input {
            cursor: pointer;
            padding: 0 4px;
        }
        .mc-input-locked {
            background-color: rgba(241, 245, 249, 0.88);
            border: 1px solid rgba(71, 85, 105, 0.65);
            color: #0f172a;
            cursor: default;
        }
        .mc-input-locked:focus {
            background-color: rgba(241, 245, 249, 0.88);
            border: 1px solid rgba(71, 85, 105, 0.65);
            box-shadow: none;
        }
        .mc-doc-badge {
            position: absolute;
            font-size: clamp(7.5px, 0.68vw, 9.5px);
            font-weight: 800;
            text-align: right;
            line-height: 1;
            pointer-events: none;
            z-index: 15;
            text-shadow: 0 0 3px #ffffff;
        }
        .mc-mv-badge {
            position: absolute;
            top: 60.2%;
            left: 79.5%;
            width: 16.7%;
            font-size: clamp(8px, 0.72vw, 10px);
            font-weight: 800;
            text-align: right;
            line-height: 1.05;
            pointer-events: none;
            z-index: 15;
            text-shadow: 0 0 3px #ffffff;
        }
        .mc-action-bar {
            width: 100%;
            max-width: 1180px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0 0.25rem;
            flex-shrink: 0;
        }
        .mc-alert {
            font-size: 0.8rem;
            font-weight: 700;
            padding: 0.25rem 0.65rem;
            border-radius: 0.375rem;
        }
        .mc-alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        .mc-alert-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        .mc-save-btn {
            margin-left: auto;
            background-color: #15803d;
            color: #ffffff;
            font-weight: 800;
            font-size: 0.82rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 0.45rem 1.35rem;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
            transition: background-color 0.15s ease, transform 0.08s ease;
        }
        .mc-save-btn:hover:not(:disabled) {
            background-color: #166534;
        }
        .mc-save-btn:active:not(:disabled) {
            transform: scale(0.98);
        }
        .mc-save-btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }
        .mc-modal-backdrop {
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            z-index: 9999;
        }
        .mc-modal-backdrop.is-open {
            display: flex;
        }
        .mc-modal-card {
            width: 100%;
            max-width: 640px;
            background-color: #ffffff;
            border-radius: 0.6rem;
            border: 1px solid #cbd5e1;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            font-family: Arial, Helvetica, sans-serif;
        }
        .mc-modal-header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 0.85rem 1.15rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .mc-modal-title {
            font-size: 0.95rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }
        .mc-modal-body {
            padding: 1rem 1.15rem;
            max-height: 70vh;
            overflow-y: auto;
        }
        .mc-summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.55rem 0.9rem;
        }
        @media (max-width: 560px) {
            .mc-summary-grid {
                grid-template-columns: 1fr;
            }
        }
        .mc-summary-item {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.375rem;
            padding: 0.45rem 0.65rem;
        }
        .mc-summary-item.is-wide {
            grid-column: 1 / -1;
        }
        .mc-summary-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.04em;
        }
        .mc-summary-value {
            font-size: 0.84rem;
            font-weight: 800;
            color: #0f172a;
            margin-top: 0.1rem;
            word-break: break-word;
        }
        .mc-modal-footer {
            padding: 0.75rem 1.15rem;
            background-color: #f1f5f9;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.6rem;
        }
        .mc-btn-cancel {
            background-color: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            padding: 0.45rem 1rem;
            border-radius: 0.375rem;
            cursor: pointer;
        }
        .mc-btn-cancel:hover {
            background-color: #e2e8f0;
        }
        .mc-btn-confirm {
            background-color: #15803d;
            color: #ffffff;
            border: none;
            font-weight: 800;
            font-size: 0.8rem;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            padding: 0.45rem 1.15rem;
            border-radius: 0.375rem;
            cursor: pointer;
        }
        .mc-btn-confirm:hover:not(:disabled) {
            background-color: #166534;
        }
        .mc-btn-confirm:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }
    </style>

    <form id="mc_encode_form"
          action="{{ url('/ctpl-issuance/encode') }}"
          method="POST"
          class="mc-fit-wrapper">
        @csrf
        <div class="mc-sheet">
            <!-- Top Right: No. (COC NO.) -->
            <span id="mc_coc_status" class="mc-doc-badge" style="top: 21.1%; left: 76%; width: 20.2%; color: #475569;"></span>
            <input type="text"
                   id="mc_coc_no"
                   name="coc_no"
                   value="{{ old('coc_no') }}"
                   autofocus
                   autocomplete="off"
                   placeholder="COC NO."
                   title="COC Number (No.)"
                   aria-label="COC Number"
                   class="mc-input mc-tab-field mc-doc-field"
                   data-doc-type="coc"
                   data-status-id="mc_coc_status"
                   style="top: 22.8%; left: 76%; width: 20.2%; height: 5.1%;">

            <!-- POLICY NO. -->
            <span id="mc_policy_status" class="mc-doc-badge" style="top: 28.8%; left: 76%; width: 20.2%; color: #475569;"></span>
            <input type="text"
                   id="mc_policy_no"
                   name="policy_no"
                   value="{{ old('policy_no') }}"
                   autocomplete="off"
                   placeholder="POLICY NO."
                   title="Policy Number"
                   aria-label="Policy Number"
                   class="mc-input mc-tab-field mc-doc-field"
                   data-doc-type="policy"
                   data-status-id="mc_policy_status"
                   style="top: 30.4%; left: 76%; width: 20.2%; height: 5.1%;">

            <!-- NAME AND ADDRESS OF INSURED -->
            <input type="text"
                   id="mc_assured_name"
                   name="assured_name"
                   value="{{ old('assured_name') }}"
                   placeholder="NAME OF INSURED"
                   title="Name of Insured"
                   aria-label="Name of Insured"
                   class="mc-input mc-tab-field"
                   style="top: 37.8%; left: 4.8%; width: 49%; height: 5%;">

            <input type="text"
                   id="mc_insured_address"
                   name="insured_address"
                   value="{{ old('insured_address') }}"
                   placeholder="ADDRESS OF INSURED"
                   title="Address of Insured"
                   aria-label="Address of Insured"
                   class="mc-input mc-tab-field"
                   style="top: 45.9%; left: 4.8%; width: 49%; height: 10%;">

            <!-- DATE ISSUED (LOCKED) -->
            <input type="text"
                   id="mc_date_issued"
                   name="date_issued"
                   readonly
                   tabindex="-1"
                   placeholder="DATE ISSUED"
                   title="Date Issued (Locked)"
                   aria-label="Date Issued"
                   class="mc-input mc-input-locked"
                   style="top: 42%; left: 54%; width: 21.8%; height: 5.8%;">

            <!-- OFFICIAL RECEIPT NO. -->
            <span id="mc_or_status" class="mc-doc-badge" style="top: 40.5%; left: 76%; width: 20.4%; color: #475569;"></span>
            <input type="text"
                   id="mc_or_no"
                   name="or_no"
                   value="{{ old('or_no') }}"
                   autocomplete="off"
                   placeholder="OFFICIAL RECEIPT NO."
                   title="Official Receipt Number"
                   aria-label="Official Receipt Number"
                   class="mc-input mc-tab-field mc-doc-field"
                   data-doc-type="or"
                   data-status-id="mc_or_status"
                   style="top: 42.2%; left: 76%; width: 20.4%; height: 5.6%;">

            <!-- PERIOD OF INSURANCE (LOCKED) -->
            <input type="text"
                   id="mc_period_from"
                   name="period_from"
                   readonly
                   tabindex="-1"
                   placeholder="FROM (12:00 NOON)"
                   title="Period From - 12:00 Noon (Locked)"
                   aria-label="Period From"
                   class="mc-input mc-input-locked"
                   style="top: 53%; left: 54%; width: 22%; height: 5%;">

            <input type="text"
                   id="mc_period_to"
                   name="period_to"
                   readonly
                   tabindex="-1"
                   placeholder="TO (12:00 NOON)"
                   title="Period To - 12:00 Noon (Locked)"
                   aria-label="Period To"
                   class="mc-input mc-input-locked"
                   style="top: 53%; left: 76.1%; width: 20.2%; height: 5%;">

            <!-- SCHEDULED VEHICLE: ROW 1 -->
            <input type="text"
                   id="mc_model"
                   name="model"
                   value="{{ old('model') }}"
                   placeholder="MODEL"
                   title="Model"
                   aria-label="Model"
                   class="mc-input mc-tab-field"
                   style="top: 63%; left: 4.8%; width: 15.5%; height: 5.5%;">

            <!-- MAKE (TOP HALF) & SERIES (BOTTOM HALF) -->
            <input type="text"
                   id="mc_make"
                   name="make"
                   value="{{ old('make') }}"
                   placeholder="MAKE"
                   title="Make"
                   aria-label="Make"
                   class="mc-input mc-input-split mc-tab-field"
                   style="top: 63%; left: 20.5%; width: 20.8%; height: 2.85%;">

            <input type="text"
                   id="mc_series"
                   name="series"
                   value="{{ old('series') }}"
                   placeholder="SERIES"
                   title="Series"
                   aria-label="Series"
                   class="mc-input mc-input-split mc-tab-field"
                   style="top: 65.85%; left: 20.5%; width: 20.8%; height: 2.85%;">

            <!-- TYPE OF BODY (DROPDOWN) -->
            <select id="mc_type_of_body"
                    name="type_of_body"
                    data-old-value="{{ old('type_of_body') }}"
                    title="Type of Body"
                    aria-label="Type of Body"
                    class="mc-input mc-tab-field"
                    style="top: 63.3%; left: 41.5%; width: 20.2%; height: 5.6%;">
                <option value="" disabled selected>SELECT DENOMINATION</option>
                <optgroup data-category="MC" label="MOTORCYCLE">
                    <option value="MC" data-category="MC">MC</option>
                    <option value="MTC" data-category="MC">MTC</option>
                </optgroup>
                <optgroup data-category="PC" label="PRIVATE CAR">
                    <option value="CAR" data-category="PC">CAR</option>
                    <option value="PASSENGER CAR" data-category="PC">PASSENGER CAR</option>
                    <option value="SEDAN" data-category="PC">SEDAN</option>
                    <option value="HATCHBACK" data-category="PC">HATCHBACK</option>
                    <option value="UTILITY VEHICLE" data-category="PC">UTILITY VEHICLE</option>
                    <option value="COUPE" data-category="PC">COUPE</option>
                    <option value="SUV" data-category="PC">SUV</option>
                </optgroup>
                <optgroup data-category="TC" label="TRICYCLE">
                    <option value="TRICYCLE" data-category="TC">TRICYCLE</option>
                </optgroup>
                <optgroup data-category="CV" label="COMMERCIAL VEHICLE">
                    <option value="TRUCK" data-category="CV">TRUCK</option>
                    <option value="TRAILER" data-category="CV">TRAILER</option>
                </optgroup>
            </select>

            <input type="text"
                   id="mc_color"
                   name="color"
                   value="{{ old('color') }}"
                   placeholder="COLOR"
                   title="Color"
                   aria-label="Color"
                   class="mc-input mc-tab-field"
                   style="top: 63.3%; left: 61.9%; width: 17.3%; height: 5.5%;">

            <!-- M.V. FILE NO. (EXACT 15 DIGITS) -->
            <span id="mc_mv_status" class="mc-mv-badge" style="color: #92400e;">0/15 DIGITS</span>
            <input type="text"
                   id="mc_mv_file_no"
                   name="mv_file_no"
                   value="{{ old('mv_file_no') }}"
                   inputmode="numeric"
                   pattern="\d{15}"
                   minlength="15"
                   maxlength="15"
                   autocomplete="off"
                   placeholder="MV FILE NO. (15 DIGITS)"
                   title="MV File Number - Exact 15 Digits Required"
                   aria-label="MV File Number"
                   class="mc-input mc-input-mv mc-tab-field"
                   style="top: 63.3%; left: 79.5%; width: 16.7%; height: 5.5%;">

            <!-- SCHEDULED VEHICLE: ROW 2 -->
            <input type="text"
                   id="mc_plate_no"
                   name="plate_no"
                   value="{{ old('plate_no') }}"
                   placeholder="PLATE NO."
                   title="Plate Number"
                   aria-label="Plate Number"
                   class="mc-input mc-tab-field"
                   style="top: 68.9%; left: 4.8%; width: 15.5%; height: 5.5%;">

            <input type="text"
                   id="mc_serial_chassis_no"
                   name="serial_chassis_no"
                   value="{{ old('serial_chassis_no') }}"
                   placeholder="SERIAL / CHASSIS NO."
                   title="Serial / Chassis Number"
                   aria-label="Serial or Chassis Number"
                   class="mc-input mc-tab-field"
                   style="top: 68.9%; left: 20.5%; width: 20.8%; height: 5.5%;">

            <input type="text"
                   id="mc_motor_no"
                   name="motor_no"
                   value="{{ old('motor_no') }}"
                   placeholder="MOTOR NO."
                   title="Motor Number"
                   aria-label="Motor Number"
                   class="mc-input mc-tab-field"
                   style="top: 69%; left: 41.4%; width: 20.3%; height: 5.6%;">

            <!-- PREMIUM PAID -->
            <input type="text"
                   id="mc_premium_paid"
                   name="premium_paid"
                   value="{{ old('premium_paid') }}"
                   placeholder="PREMIUM PAID"
                   title="Premium Paid (Inclusive of Taxes)"
                   aria-label="Premium Paid"
                   class="mc-input mc-tab-field"
                   style="top: 81.5%; left: 81.6%; width: 14.5%; height: 5.2%;">
        </div>

        <div class="mc-action-bar">
            @if (session('error'))
                <div class="mc-alert mc-alert-error">{{ session('error') }}</div>
            @elseif ($errors->any())
                <div class="mc-alert mc-alert-error">{{ $errors->first() }}</div>
            @elseif (session('success'))
                <div class="mc-alert mc-alert-success">{{ session('success') }}</div>
            @else
                <span></span>
            @endif

            <button type="submit"
                    id="mc_save_btn"
                    class="mc-save-btn">
                Save
            </button>
        </div>
    </form>

    <!-- CONFIRMATION SUMMARY MODAL -->
    <div id="mc_confirm_modal" class="mc-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="mc_modal_title">
        <div class="mc-modal-card">
            <div class="mc-modal-header">
                <span id="mc_modal_title" class="mc-modal-title">Confirm CTPL Issuance Summary</span>
                <button type="button" id="mc_modal_close_x" style="color: #cbd5e1; font-weight: 800; font-size: 1.1rem; line-height: 1; background: none; border: none; cursor: pointer;" aria-label="Close Modal">&times;</button>
            </div>
            <div class="mc-modal-body">
                <div class="mc-summary-grid" id="mc_summary_container"></div>
            </div>
            <div class="mc-modal-footer">
                <button type="button" id="mc_modal_cancel_btn" class="mc-btn-cancel">Cancel</button>
                <button type="button" id="mc_modal_confirm_btn" class="mc-btn-confirm">Confirm &amp; Save</button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const MV_LENGTH = 15;
            const ENDPOINTS = {
                coc: '{{ url('/api/validate-coc') }}',
                policy: '{{ url('/api/validate-policy') }}',
                or: '{{ url('/api/validate-or') }}',
                category: '{{ url('/api/coc-policy-category') }}',
                vehicle: '{{ url('/api/search-vehicle') }}'
            };

            let mvController = null;
            let lastLookedUpMv = '';
            const docControllers = {};
            const lastCheckedDoc = {};
            const docCategories = { coc: '', policy: '' };
            let lockedCategory = '';
            let allOptgroups = [];
            let placeholderOption = null;
            let isSubmittingForm = false;

            function formatDateMMDDYYYY(date) {
                const mm = String(date.getMonth() + 1).padStart(2, '0');
                const dd = String(date.getDate()).padStart(2, '0');
                const yyyy = date.getFullYear();
                return `${mm}/${dd}/${yyyy}`;
            }

            function getNextYearDate(date) {
                const nextYear = date.getFullYear() + 1;
                const month = date.getMonth();
                const day = date.getDate();
                const result = new Date(nextYear, month, day);

                if (result.getMonth() !== month) {
                    return new Date(nextYear, month + 1, 0);
                }
                return result;
            }

            function normalizeCategory(raw) {
                const s = String(raw || '').trim().toUpperCase();
                if (!s) return '';
                if (s === 'MC' || s === 'MTC' || s.includes('MOTORCYCLE')) return 'MC';
                if (s === 'PC' || s === 'PRIVATE CAR' || s === 'CAR' || s.includes('SEDAN') || s.includes('HATCHBACK') || s.includes('UTILITY') || s.includes('SUV') || s.includes('COUPE') || s.includes('PASSENGER')) return 'PC';
                if (s === 'TC' || s.includes('TRICYCLE')) return 'TC';
                if (s === 'CV' || s.includes('COMMERCIAL') || s.includes('TRUCK') || s.includes('TRAILER')) return 'CV';
                return '';
            }

            function getSelectedOptionCategory(selectEl) {
                if (!selectEl) return '';
                const opt = selectEl.selectedOptions && selectEl.selectedOptions[0];
                if (opt && opt.value) {
                    return opt.dataset.category || normalizeCategory(opt.value) || normalizeCategory(selectEl.value);
                }
                return normalizeCategory(selectEl.value);
            }

            function initTypeOfBodyCache() {
                const selectEl = document.getElementById('mc_type_of_body');
                if (!selectEl) return;
                placeholderOption = selectEl.querySelector('option[value=""]');
                if (placeholderOption) {
                    placeholderOption.textContent = 'SELECT DENOMINATION';
                }
                allOptgroups = Array.from(selectEl.querySelectorAll('optgroup'));
            }

            function getActiveAllowedCategory() {
                if (docCategories.coc) return docCategories.coc;
                if (docCategories.policy) return docCategories.policy;
                return lockedCategory || '';
            }

            function renderFilteredTypeOfBody(categoryToShow) {
                const selectEl = document.getElementById('mc_type_of_body');
                if (!selectEl || !allOptgroups.length) return;

                const previousValue = String(selectEl.value || selectEl.dataset.oldValue || '').trim();
                selectEl.dataset.oldValue = '';
                selectEl.innerHTML = '';

                if (placeholderOption) {
                    placeholderOption.textContent = 'SELECT DENOMINATION';
                    placeholderOption.disabled = true;
                    selectEl.appendChild(placeholderOption);
                }

                const matchingGroups = categoryToShow
                    ? allOptgroups.filter(function (g) { return g.dataset.category === categoryToShow; })
                    : allOptgroups;

                matchingGroups.forEach(function (group) {
                    selectEl.appendChild(group);
                });

                const matchingOption = Array.from(selectEl.options).find(function (opt) {
                    return opt.value && String(opt.value).trim().toUpperCase() === previousValue.toUpperCase();
                });

                if (matchingOption) {
                    selectEl.value = matchingOption.value;
                    selectEl.setCustomValidity('');
                } else {
                    selectEl.value = '';
                    if (placeholderOption) {
                        placeholderOption.selected = true;
                    }
                }

                syncFieldHighlight(selectEl);
            }

            function syncTypeOfBodyByDocType(docType, categoryFromDoc) {
                if (docType === 'coc' || docType === 'policy') {
                    docCategories[docType] = categoryFromDoc || '';
                    if (!docCategories.coc && !docCategories.policy) {
                        lockedCategory = '';
                    } else if (categoryFromDoc) {
                        lockedCategory = categoryFromDoc;
                    }
                }
                renderFilteredTypeOfBody(getActiveAllowedCategory());
            }

            async function fetchDocCategoryFromServer(docType, docVal, signal) {
                if (!docVal || (docType !== 'coc' && docType !== 'policy')) {
                    return '';
                }

                try {
                    const paramName = docType === 'coc' ? 'coc_no' : 'policy_no';
                    const url = `${ENDPOINTS.category}?${paramName}=${encodeURIComponent(docVal)}`;
                    const res = await fetch(url, {
                        signal: signal,
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    });
                    if (!res.ok) return '';
                    const data = await res.json();
                    return normalizeCategory(data.category || data.raw_type || '');
                } catch (err) {
                    return '';
                }
            }

            function getTabOrderFields() {
                return Array.from(document.querySelectorAll('.mc-tab-field')).filter(function (el) {
                    return !el.disabled && !el.readOnly && el.tabIndex !== -1;
                });
            }

            function focusNextField(currentEl) {
                const fields = getTabOrderFields();
                const idx = fields.indexOf(currentEl);
                if (idx !== -1 && idx + 1 < fields.length) {
                    fields[idx + 1].focus();
                }
            }

            function arePlateChassisMotorFilled() {
                const ids = ['mc_plate_no', 'mc_serial_chassis_no', 'mc_motor_no'];
                return ids.every(function (id) {
                    const el = document.getElementById(id);
                    return Boolean(el && String(el.value || '').trim().length > 0);
                });
            }

            function focusAmountField() {
                const amountEl = document.getElementById('mc_premium_paid');
                if (amountEl && !amountEl.disabled && !amountEl.readOnly) {
                    amountEl.focus();
                }
            }

            function isFieldValid(el) {
                if (!el) return false;
                if (el.dataset.docBlocked === 'true') return false;
                if (el.id === 'mc_mv_file_no') {
                    return el.value.replace(/\D/g, '').length === MV_LENGTH;
                }
                if (el.id === 'mc_type_of_body') {
                    const val = String(el.value || '').trim();
                    if (!val) return false;
                    const allowedCat = getActiveAllowedCategory();
                    if (allowedCat) {
                        const chosenCat = getSelectedOptionCategory(el);
                        return chosenCat === allowedCat;
                    }
                    return true;
                }
                if (el.tagName === 'SELECT') {
                    return String(el.value || '').trim().length > 0;
                }
                return String(el.value || '').trim().length > 0;
            }

            function syncFieldHighlight(el) {
                if (!el || el.classList.contains('mc-input-locked')) return;
                if (el.dataset.docBlocked === 'true') return;

                if (el.id === 'mc_mv_file_no') {
                    const digitsLen = el.value.replace(/\D/g, '').length;
                    if (digitsLen === MV_LENGTH) {
                        el.classList.add('mc-input-done');
                        el.classList.remove('mc-input-invalid');
                    } else if (digitsLen > 0) {
                        el.classList.remove('mc-input-done');
                        el.classList.add('mc-input-invalid');
                    } else {
                        el.classList.remove('mc-input-done', 'mc-input-invalid');
                    }
                    return;
                }

                if (isFieldValid(el)) {
                    el.classList.add('mc-input-done');
                    el.classList.remove('mc-input-invalid', 'mc-input-assigned');
                } else {
                    el.classList.remove('mc-input-done');
                }
            }

            function setDocStatus(inputEl, statusEl, text, color, mode, titleMsg) {
                if (statusEl) {
                    statusEl.textContent = text;
                    statusEl.style.color = color;
                }
                if (!inputEl) return;

                inputEl.classList.remove('mc-input-done', 'mc-input-invalid', 'mc-input-assigned');
                inputEl.dataset.docBlocked = 'false';
                inputEl.setCustomValidity('');
                if (titleMsg) {
                    inputEl.title = titleMsg;
                }

                if (mode === 'available') {
                    inputEl.classList.add('mc-input-done');
                } else if (mode === 'used' || mode === 'existing' || mode === 'not_found') {
                    inputEl.classList.add('mc-input-invalid');
                    inputEl.dataset.docBlocked = 'true';
                    inputEl.setCustomValidity(titleMsg || `${text}.`);
                } else if (mode === 'assigned') {
                    inputEl.classList.add('mc-input-assigned');
                    inputEl.dataset.docBlocked = 'true';
                    inputEl.setCustomValidity(titleMsg || `${text}.`);
                }
            }

            function normalizeDocResponse(payload) {
                if (!payload || typeof payload !== 'object') {
                    return { state: 'unknown', label: '', message: '', category: '' };
                }

                const dataObj = (payload.data && typeof payload.data === 'object' && !Array.isArray(payload.data))
                    ? payload.data
                    : payload;

                const rawStatus = String(
                    dataObj.coc_status ??
                    dataObj.policy_status ??
                    dataObj.status ??
                    dataObj.state ??
                    payload.status ??
                    ''
                ).trim().toUpperCase();

                const rawCat =
                    dataObj.coc_type ??
                    dataObj.class ??
                    dataObj.classification ??
                    dataObj.category ??
                    dataObj.denomination ??
                    payload.coc_type ??
                    payload.class ??
                    payload.classification ??
                    payload.category ??
                    payload.denomination ??
                    '';

                const category = normalizeCategory(rawCat);
                const msg = String(payload.message || dataObj.message || '').trim();
                const lowerMsg = msg.toLowerCase();

                if (rawStatus === 'USED' || lowerMsg.includes('already used') || lowerMsg.includes('used/issued')) {
                    return { state: 'used', label: 'USED', message: msg || 'Already used.', category };
                }
                if (rawStatus === 'ASSIGNED' || lowerMsg.includes('assigned')) {
                    return { state: 'assigned', label: 'ASSIGNED', message: msg || 'Already assigned.', category };
                }
                if (rawStatus === 'EXISTING' || lowerMsg.includes('already exists') || lowerMsg.includes('already in an issuance') || lowerMsg.includes('duplicate')) {
                    return { state: 'existing', label: 'EXISTING', message: msg || 'Already exists / used.', category };
                }
                if (rawStatus === 'NOT_FOUND' || rawStatus === 'NOT FOUND' || lowerMsg.includes('does not exist') || lowerMsg.includes('not found')) {
                    return { state: 'not_found', label: 'NOT FOUND', message: msg || 'Does not exist in database.', category };
                }
                if (rawStatus === 'AVAILABLE' || rawStatus === 'UNUSED' || rawStatus === 'OPEN' || rawStatus === 'FREE' || payload.valid === true) {
                    return { state: 'available', label: 'AVAILABLE', message: msg || 'Available.', category };
                }

                return { state: 'unknown', label: rawStatus || 'CHECKED', message: msg, category };
            }

            async function checkDocumentNumber(inputEl, shouldAdvance) {
                if (!inputEl) return false;

                const docType = inputEl.dataset.docType;
                const statusEl = document.getElementById(inputEl.dataset.statusId || '');
                const val = String(inputEl.value || '').trim().toUpperCase();
                inputEl.value = val;

                if (!val) {
                    lastCheckedDoc[docType] = '';
                    syncTypeOfBodyByDocType(docType, '');
                    setDocStatus(inputEl, statusEl, '', '#475569', null, '');
                    syncFieldHighlight(inputEl);
                    return false;
                }

                const classificationEl = document.getElementById('mc_type_of_body');
                const selectedCat = classificationEl && classificationEl.selectedOptions[0]
                    ? (classificationEl.selectedOptions[0].dataset.category || normalizeCategory(classificationEl.value) || '')
                    : '';
                const classificationVal = docCategories[docType] || selectedCat || 'MC';

                const cacheKey = `${docType}:${val}:${classificationVal}`;
                if (lastCheckedDoc[docType] === cacheKey) {
                    const ok = inputEl.dataset.docBlocked !== 'true';
                    if (ok && shouldAdvance) focusNextField(inputEl);
                    return ok;
                }

                if (docControllers[docType]) {
                    docControllers[docType].abort();
                }
                docControllers[docType] = new AbortController();

                if (statusEl) {
                    statusEl.textContent = 'CHECKING...';
                    statusEl.style.color = '#15803d';
                }

                try {
                    let url = '';
                    if (docType === 'coc') {
                        url = `${ENDPOINTS.coc}?coc_no=${encodeURIComponent(val)}&classification=${encodeURIComponent(classificationVal)}`;
                    } else if (docType === 'policy') {
                        url = `${ENDPOINTS.policy}?policy_no=${encodeURIComponent(val)}`;
                    } else if (docType === 'or') {
                        url = `${ENDPOINTS.or}?or_no=${encodeURIComponent(val)}`;
                    }

                    const res = await fetch(url, {
                        signal: docControllers[docType].signal,
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    });

                    const payload = await res.json();
                    const parsed = normalizeDocResponse(payload);
                    lastCheckedDoc[docType] = cacheKey;

                    let resolvedCategory = parsed.category;
                    if (!resolvedCategory && (docType === 'coc' || docType === 'policy')) {
                        resolvedCategory = await fetchDocCategoryFromServer(docType, val, docControllers[docType].signal);
                    }

                    if (docType === 'coc' || docType === 'policy') {
                        syncTypeOfBodyByDocType(docType, resolvedCategory);
                    }

                    if (parsed.state === 'used') {
                        setDocStatus(inputEl, statusEl, 'USED', '#b91c1c', 'used', parsed.message);
                        return false;
                    }
                    if (parsed.state === 'assigned') {
                        setDocStatus(inputEl, statusEl, 'ASSIGNED', '#b45309', 'assigned', parsed.message);
                        return false;
                    }
                    if (parsed.state === 'existing') {
                        setDocStatus(inputEl, statusEl, 'EXISTING', '#b91c1c', 'existing', parsed.message);
                        return false;
                    }
                    if (parsed.state === 'not_found') {
                        setDocStatus(inputEl, statusEl, 'NOT FOUND', '#b91c1c', 'not_found', parsed.message);
                        return false;
                    }
                    if (parsed.state === 'available') {
                        const badgeLabel = resolvedCategory ? `AVAILABLE (${resolvedCategory})` : 'AVAILABLE';
                        setDocStatus(inputEl, statusEl, badgeLabel, '#15803d', 'available', parsed.message);
                        if (shouldAdvance) focusNextField(inputEl);
                        return true;
                    }

                    setDocStatus(inputEl, statusEl, parsed.label, '#15803d', 'available', parsed.message);
                    if (shouldAdvance) focusNextField(inputEl);
                    return true;
                } catch (err) {
                    if (err.name === 'AbortError') return false;
                    lastCheckedDoc[docType] = cacheKey;
                    setDocStatus(inputEl, statusEl, 'READY', '#15803d', 'available', '');
                    if (shouldAdvance) focusNextField(inputEl);
                    return true;
                }
            }

            function setMvStatus(text, color, isComplete) {
                const mvInput = document.getElementById('mc_mv_file_no');
                const statusEl = document.getElementById('mc_mv_status');

                if (statusEl) {
                    statusEl.textContent = text;
                    statusEl.style.color = color;
                }

                if (mvInput) {
                    mvInput.classList.remove('mc-input-done', 'mc-input-invalid');
                    if (isComplete === true) {
                        mvInput.classList.add('mc-input-done');
                    } else if (isComplete === false) {
                        mvInput.classList.add('mc-input-invalid');
                    }
                }
            }

            function clearAutofilledVehicleFields() {
                ['mc_plate_no', 'mc_serial_chassis_no', 'mc_motor_no'].forEach(function (id) {
                    const el = document.getElementById(id);
                    if (el) {
                        el.value = '';
                        syncFieldHighlight(el);
                    }
                });
            }

            async function lookupMvFile(mvDigits) {
                if (mvDigits.length !== MV_LENGTH) return;
                if (mvDigits === lastLookedUpMv) return;

                if (mvController) {
                    mvController.abort();
                }
                mvController = new AbortController();
                lastLookedUpMv = mvDigits;

                setMvStatus('CHECKING MV...', '#15803d', true);

                try {
                    const url = `${ENDPOINTS.vehicle}?type=file_no&value=${encodeURIComponent(mvDigits)}`;
                    const res = await fetch(url, {
                        signal: mvController.signal,
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    });
                    const payload = await res.json();
                    const record = Array.isArray(payload.data) && payload.data.length > 0 ? payload.data[0] : null;

                    if (record) {
                        const plateEl = document.getElementById('mc_plate_no');
                        const chassisEl = document.getElementById('mc_serial_chassis_no');
                        const motorEl = document.getElementById('mc_motor_no');

                        if (plateEl && record.plate_no) {
                            plateEl.value = String(record.plate_no).toUpperCase();
                            syncFieldHighlight(plateEl);
                        }
                        if (chassisEl && record.chassis_no) {
                            chassisEl.value = String(record.chassis_no).toUpperCase();
                            syncFieldHighlight(chassisEl);
                        }
                        if (motorEl && record.engine_no) {
                            motorEl.value = String(record.engine_no).toUpperCase();
                            syncFieldHighlight(motorEl);
                        }

                        setMvStatus('15/15 FOUND', '#15803d', true);
                        if (arePlateChassisMotorFilled()) {
                            focusAmountField();
                        }
                    } else {
                        setMvStatus('15/15 NO RECORD', '#15803d', true);
                        if (arePlateChassisMotorFilled()) {
                            focusAmountField();
                        }
                    }
                } catch (err) {
                    if (err.name === 'AbortError') return;
                    setMvStatus('15/15 READY', '#15803d', true);
                    if (arePlateChassisMotorFilled()) {
                        focusAmountField();
                    }
                }
            }

            function handleMvInput(e) {
                const input = e.target;
                const cleaned = input.value.replace(/\D/g, '').slice(0, MV_LENGTH);
                if (input.value !== cleaned) {
                    input.value = cleaned;
                }

                const len = cleaned.length;
                if (len === 0) {
                    lastLookedUpMv = '';
                    clearAutofilledVehicleFields();
                    input.setCustomValidity('MV File No. must be exactly 15 digits.');
                    setMvStatus('0/15 DIGITS', '#92400e', null);
                    return;
                }

                if (len < MV_LENGTH) {
                    lastLookedUpMv = '';
                    input.setCustomValidity(`MV File No. must be exactly 15 digits (${len}/15 entered).`);
                    setMvStatus(`${len}/${MV_LENGTH}`, '#b91c1c', false);
                    return;
                }

                input.setCustomValidity('');
                setMvStatus('15/15', '#15803d', true);
                lookupMvFile(cleaned);
                if (arePlateChassisMotorFilled()) {
                    focusAmountField();
                }
            }

            function isSummaryModalOpen() {
                const modalEl = document.getElementById('mc_confirm_modal');
                return Boolean(modalEl && modalEl.classList.contains('is-open'));
            }

            function openSummaryModal() {
                const modalEl = document.getElementById('mc_confirm_modal');
                const containerEl = document.getElementById('mc_summary_container');
                const confirmBtn = document.getElementById('mc_modal_confirm_btn');
                if (!modalEl || !containerEl) return;

                const getVal = function (id) {
                    const el = document.getElementById(id);
                    return String((el && el.value) || '').trim().toUpperCase() || '-';
                };

                const rows = [
                    { label: 'COC Number', value: getVal('mc_coc_no') },
                    { label: 'Policy Number', value: getVal('mc_policy_no') },
                    { label: 'Official Receipt No.', value: getVal('mc_or_no') },
                    { label: 'Premium Paid', value: getVal('mc_premium_paid') },
                    { label: 'Name of Insured', value: getVal('mc_assured_name'), wide: true },
                    { label: 'Address of Insured', value: getVal('mc_insured_address'), wide: true },
                    { label: 'Date Issued', value: getVal('mc_date_issued') },
                    { label: 'Period of Insurance', value: `${getVal('mc_period_from')} - ${getVal('mc_period_to')}` },
                    { label: 'Model', value: getVal('mc_model') },
                    { label: 'Make', value: getVal('mc_make') },
                    { label: 'Series', value: getVal('mc_series') },
                    { label: 'Type of Body', value: getVal('mc_type_of_body') },
                    { label: 'Color', value: getVal('mc_color') },
                    { label: 'MV File No.', value: getVal('mc_mv_file_no') },
                    { label: 'Plate No.', value: getVal('mc_plate_no') },
                    { label: 'Serial / Chassis No.', value: getVal('mc_serial_chassis_no') },
                    { label: 'Motor No.', value: getVal('mc_motor_no') },
                ];

                containerEl.innerHTML = rows.map(function (r) {
                    const escapedLabel = r.label.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                    const escapedVal = r.value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                    return `
                        <div class="mc-summary-item ${r.wide ? 'is-wide' : ''}">
                            <div class="mc-summary-label">${escapedLabel}</div>
                            <div class="mc-summary-value">${escapedVal}</div>
                        </div>
                    `;
                }).join('');

                modalEl.classList.add('is-open');
                if (confirmBtn && !confirmBtn.disabled) {
                    setTimeout(function () {
                        confirmBtn.focus();
                    }, 0);
                }
            }

            function closeSummaryModal() {
                const modalEl = document.getElementById('mc_confirm_modal');
                const amountEl = document.getElementById('mc_premium_paid');
                if (modalEl) {
                    modalEl.classList.remove('is-open');
                }
                if (amountEl && !amountEl.disabled && !amountEl.readOnly) {
                    setTimeout(function () {
                        amountEl.focus();
                    }, 0);
                }
            }

            function submitConfirmedForm() {
                const formEl = document.getElementById('mc_encode_form');
                const saveBtn = document.getElementById('mc_save_btn');
                const modalEl = document.getElementById('mc_confirm_modal');
                const confirmModalBtn = document.getElementById('mc_modal_confirm_btn');
                if (isSubmittingForm || !formEl) return;

                isSubmittingForm = true;
                if (confirmModalBtn) {
                    confirmModalBtn.disabled = true;
                    confirmModalBtn.textContent = 'SAVING...';
                }
                if (saveBtn) {
                    saveBtn.disabled = true;
                    saveBtn.textContent = 'SAVING...';
                }
                if (modalEl) {
                    modalEl.classList.remove('is-open');
                }
                formEl.submit();
            }

            document.addEventListener('DOMContentLoaded', function () {
                const today = new Date();
                const todayStr = formatDateMMDDYYYY(today);
                const nextYearStr = formatDateMMDDYYYY(getNextYearDate(today));

                const dateIssuedEl = document.getElementById('mc_date_issued');
                const periodFromEl = document.getElementById('mc_period_from');
                const periodToEl = document.getElementById('mc_period_to');
                const cocNoEl = document.getElementById('mc_coc_no');
                const policyNoEl = document.getElementById('mc_policy_no');
                const mvFileEl = document.getElementById('mc_mv_file_no');
                const formEl = document.getElementById('mc_encode_form');
                const modalEl = document.getElementById('mc_confirm_modal');
                const cancelModalBtn = document.getElementById('mc_modal_cancel_btn');
                const closeModalX = document.getElementById('mc_modal_close_x');
                const confirmModalBtn = document.getElementById('mc_modal_confirm_btn');

                if (dateIssuedEl) dateIssuedEl.value = todayStr;
                if (periodFromEl) periodFromEl.value = todayStr;
                if (periodToEl) periodToEl.value = nextYearStr;

                initTypeOfBodyCache();
                renderFilteredTypeOfBody('');

                getTabOrderFields().forEach(function (field) {
                    syncFieldHighlight(field);

                    if (field.id === 'mc_mv_file_no') {
                        field.setCustomValidity('MV File No. must be exactly 15 digits.');
                        field.addEventListener('input', handleMvInput);
                        field.addEventListener('paste', function (e) {
                            e.preventDefault();
                            const pasted = (e.clipboardData || window.clipboardData).getData('text') || '';
                            field.value = pasted.replace(/\D/g, '').slice(0, MV_LENGTH);
                            field.dispatchEvent(new Event('input', { bubbles: true }));
                        });
                    } else if (field.classList.contains('mc-doc-field')) {
                        field.addEventListener('input', function () {
                            const docType = field.dataset.docType;
                            const statusEl = document.getElementById(field.dataset.statusId || '');
                            lastCheckedDoc[docType] = '';
                            syncTypeOfBodyByDocType(docType, '');
                            field.dataset.docBlocked = 'false';
                            field.setCustomValidity('');
                            if (statusEl) statusEl.textContent = '';
                            syncFieldHighlight(field);
                        });
                        field.addEventListener('blur', function () {
                            checkDocumentNumber(field, false);
                        });
                        field.addEventListener('keydown', function (e) {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                if (String(field.value || '').trim().length > 0) {
                                    checkDocumentNumber(field, true);
                                }
                            }
                        });
                    } else if (field.tagName === 'SELECT') {
                        const refreshBeforeOpen = function () {
                            const cat = getActiveAllowedCategory();
                            renderFilteredTypeOfBody(cat);
                        };
                        field.addEventListener('mousedown', refreshBeforeOpen);
                        field.addEventListener('focus', refreshBeforeOpen);

                        field.addEventListener('change', function () {
                            field.setCustomValidity('');
                            const chosenCat = getSelectedOptionCategory(field);
                            if (!docCategories.coc && !docCategories.policy && chosenCat) {
                                lockedCategory = chosenCat;
                                renderFilteredTypeOfBody(lockedCategory);
                            }
                            syncFieldHighlight(field);
                            if (cocNoEl && String(cocNoEl.value || '').trim().length > 0) {
                                lastCheckedDoc['coc'] = '';
                                checkDocumentNumber(cocNoEl, false);
                            }
                        });
                    } else {
                        field.addEventListener('input', function () {
                            syncFieldHighlight(field);
                        });
                        field.addEventListener('blur', function () {
                            syncFieldHighlight(field);
                        });
                        field.addEventListener('keydown', function (e) {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                syncFieldHighlight(field);
                                if (field.id === 'mc_premium_paid') {
                                    if (formEl) {
                                        formEl.requestSubmit();
                                    }
                                    return;
                                }
                                if (isFieldValid(field)) {
                                    focusNextField(field);
                                }
                            }
                        });
                    }
                });

                if (cancelModalBtn) {
                    cancelModalBtn.addEventListener('click', closeSummaryModal);
                }
                if (closeModalX) {
                    closeModalX.addEventListener('click', closeSummaryModal);
                }
                if (modalEl) {
                    modalEl.addEventListener('click', function (e) {
                        if (e.target === modalEl) {
                            closeSummaryModal();
                        }
                    });
                }
                if (confirmModalBtn) {
                    confirmModalBtn.addEventListener('click', function () {
                        submitConfirmedForm();
                    });
                }

                document.addEventListener('keydown', function (e) {
                    if (!isSummaryModalOpen()) return;

                    if (e.key === 'Escape') {
                        e.preventDefault();
                        closeSummaryModal();
                    } else if (e.key === 'Enter') {
                        const activeEl = document.activeElement;
                        if (activeEl && (activeEl.id === 'mc_modal_cancel_btn' || activeEl.id === 'mc_modal_close_x')) {
                            return;
                        }
                        e.preventDefault();
                        submitConfirmedForm();
                    }
                });

                if (cocNoEl && String(cocNoEl.value || '').trim().length > 0) {
                    checkDocumentNumber(cocNoEl, false);
                }
                if (policyNoEl && String(policyNoEl.value || '').trim().length > 0) {
                    checkDocumentNumber(policyNoEl, false);
                }

                if (formEl) {
                    formEl.addEventListener('submit', async function (e) {
                        if (isSubmittingForm) return;
                        e.preventDefault();

                        const docFields = Array.from(document.querySelectorAll('.mc-doc-field'));
                        for (const df of docFields) {
                            if (String(df.value || '').trim().length > 0) {
                                const allowed = await checkDocumentNumber(df, false);
                                if (!allowed || df.dataset.docBlocked === 'true') {
                                    df.focus();
                                    df.reportValidity();
                                    return;
                                }
                            }
                        }

                        const typeOfBodyEl = document.getElementById('mc_type_of_body');
                        if (typeOfBodyEl) {
                            typeOfBodyEl.setCustomValidity('');
                            if (!isFieldValid(typeOfBodyEl)) {
                                typeOfBodyEl.setCustomValidity('Please select a valid Type of Body for this COC/Policy.');
                                typeOfBodyEl.focus();
                                typeOfBodyEl.reportValidity();
                                return;
                            }
                        }

                        if (mvFileEl) {
                            const digitsOnly = mvFileEl.value.replace(/\D/g, '');
                            mvFileEl.value = digitsOnly;
                            if (digitsOnly.length !== MV_LENGTH) {
                                mvFileEl.setCustomValidity(`MV File No. must be exactly 15 digits (${digitsOnly.length}/15).`);
                                setMvStatus(`${digitsOnly.length}/${MV_LENGTH}`, '#b91c1c', false);
                                mvFileEl.focus();
                                mvFileEl.reportValidity();
                                return;
                            } else {
                                mvFileEl.setCustomValidity('');
                            }
                        }

                        if (!formEl.reportValidity()) {
                            return;
                        }

                        openSummaryModal();
                    });
                }

                if (cocNoEl) cocNoEl.focus();
            });
        })();
    </script>
</x-app-layout>