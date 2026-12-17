<x-app-layout>
    <style>
        html, body {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        html::-webkit-scrollbar, body::-webkit-scrollbar {
            display: none;
        }
        .result-btn-bold {
            font-family: inherit !important;
            font-weight: 700 !important;
        }
    </style>

    <div id="result-page-root" class="py-6 min-h-screen text-black print:p-0 print:m-0 print:bg-white" style="background-color: #f8fafc;">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 print:p-0 print:m-0 print:max-w-none">

            <!-- Main Light-Mode Card Container -->
            <div class="result-card rounded-md overflow-hidden"
                 style="background-color: #ffffff; border: 2px solid #64748b;">

                <!-- Card Header -->
                <div class="flex flex-wrap items-center justify-between gap-3 print:hidden"
                     style="padding: 1rem 1.5rem; background-color: #f1f5f9; border-bottom: 2px solid #64748b;">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #15803d;"></span>
                        <h1 class="text-sm font-extrabold tracking-wider uppercase" style="color: #15803d; line-height: 1.2;">
                            ISSUANCE DOCUMENT PREVIEW
                        </h1>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded uppercase tracking-wider font-mono"
                          style="background-color: #f0fdf4; color: #15803d; border: 1.5px solid #86efac;">
                        POLICY #{{ $policy->policy_no }}
                    </span>
                </div>

                <!-- Navigation Tabs & Print Button Bar -->
                <div class="p-4 flex flex-wrap justify-between items-center gap-3 print:hidden"
                     style="background-color: #ffffff; border-bottom: 1.5px solid #94a3b8;">
                    <!-- Tab Buttons sa Kaliwa -->
                    <div class="inline-flex rounded p-1 relative z-20"
                         style="background-color: #f1f5f9; border: 1.5px solid #64748b;">
                        <button type="button" onclick="switchTab('coc')" id="tab-coc-btn"
                                class="result-btn-bold px-4 py-2 text-xs font-extrabold tracking-wider uppercase rounded transition cursor-pointer"
                                style="background-color: #15803d; color: #ffffff;">
                            COC
                        </button>
                        <button type="button" onclick="switchTab('policy')" id="tab-policy-btn"
                                class="result-btn-bold px-4 py-2 text-xs font-bold tracking-wider uppercase rounded transition cursor-pointer"
                                style="background-color: transparent; color: #334155;">
                            POLICY
                        </button>
                        <button type="button" onclick="switchTab('invoice')" id="tab-invoice-btn"
                                class="result-btn-bold px-4 py-2 text-xs font-bold tracking-wider uppercase rounded transition cursor-pointer"
                                style="background-color: transparent; color: #334155;">
                            SERVICE INVOICE
                        </button>
                    </div>

                    <!-- Right Side Actions -->
                    <div class="flex items-center gap-2 relative z-20">
                        <button type="button" onclick="startSequentialPrint()"
                                class="result-btn-bold px-4 py-2 rounded text-xs font-extrabold tracking-wider uppercase transition cursor-pointer"
                                style="background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d;">
                            🖨️ Print Documents
                        </button>
                        <a href="/ctpl-issuance"
                           class="result-btn-bold px-4 py-2 rounded text-xs font-bold tracking-wider uppercase transition inline-block"
                           style="background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b;">
                            + New Issuance
                        </a>
                    </div>
                </div>

                <!-- Document Sheets Area -->
                <div class="result-sheets-area p-6 print:p-0 print:m-0 print:bg-white" style="background-color: #f8fafc;">

                    <!-- TAB 1 CONTAINER: COC -->
                    <div id="tab-coc-container" class="space-y-6 print:space-y-0 print:p-0 print:m-0">
                        <!-- Page 1: COC -->
                        <div id="page-coc" class="relative w-full max-w-[850px] mx-auto bg-white shadow-2xl overflow-hidden print:shadow-none print:w-full block">
                            <img src="{{ asset('images/coc_cv.png') }}" alt="COC Template" class="w-full h-auto block print:hidden">

                            <div class="absolute inset-0 text-[11px] font-bold uppercase tracking-tight data-container coc-data-container" style="font-family: 'Times New Roman', Times, serif !important;">
                                <div class="absolute" style="top: 135px; left: 630px;">{{ $policy->policy_no }}</div>
                                <div class="absolute" style="top: 200px; left: 630px;">{{ $policy->or_no }}</div>
                                <div class="absolute max-w-[350px] leading-tight" style="top: 175px; left: 15px;">{{ $policy->assured }}</div>
                                <div class="absolute max-w-[350px] leading-tight" style="top: 210px; left: 15px; line-height: 1;">
                                    {{ trim(implode(', ', array_filter([
                                        $policy->address ?? '',
                                        $policy->barangay ?? '',
                                        $policy->municipality ?? '',
                                        $policy->province ?? ''
                                    ]))) }}
                                </div>

                                <!-- Date Issued -->
                                <div class="absolute" style="top: 200px; left: 470px;">{{ strtoupper(\Carbon\Carbon::parse($policy->created_at)->format('M-d-y')) }}</div>
                                <!-- Validity Dates -->
                                <div class="absolute" style="top: 255px; left: 470px;">{{ strtoupper(\Carbon\Carbon::parse($policy->created_at)->format('M-d-y')) }}</div>
                                <div class="absolute" style="top: 255px; left: 620px;">{{ strtoupper(\Carbon\Carbon::parse($policy->created_at)->addYear()->format('M-d-y')) }}</div>

                                <div class="absolute" style="top: 305px; left: 15px;">{{ $policy->year_model ?? '' }}</div>
                                <div class="absolute" style="top: 305px; left: 125px;">{{ $policy->make }}</div>
                                <div class="absolute" style="top: 305px; left: 293px;">{{ $policy->denomination }}</div>

                                <!-- Color (May max-width at leading-tight para mag-wrap pababa kung mahaba) -->
                                <div class="absolute max-w-[130px] leading-tight" style="top: 305px; left: 453px; line-height: 1;">{{ $policy->color }}</div>
                                <div class="absolute" style="top: 305px; left: 576px;">{{ preg_replace('/^(\d{6})0+(\d+)/', '$1-$2', $policy->mv_file) }}</div>

                                <div class="absolute" style="top: 335px; left: 15px;">{{ $policy->plate_no }}</div>
                                <div class="absolute" style="top: 335px; left: 125px;">{{ $policy->chassis_no }}</div>
                                <div class="absolute" style="top: 335px; left: 313px;">{{ $policy->engine_no }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2 CONTAINER: POLICY (HIWALAY NA COORDINATES) -->
                    <div id="tab-policy-container" class="space-y-6 print:space-y-0 print:p-0 print:m-0" style="display: none;">
                        <!-- Page 2: Stand-Alone Commercial Vehicle Policy -->
                        <div id="page-policy" class="relative w-full max-w-[850px] mx-auto bg-white shadow-2xl overflow-hidden print:shadow-none print:w-full block">
                            <img src="{{ asset('images/cv_policy.jpg') }}" alt="Commercial Vehicle Policy Template" class="w-full h-auto block print:hidden">

                            <div class="absolute inset-0 text-[11px] font-bold uppercase tracking-tight data-container policy-data-container" style="font-family: 'Times New Roman', Times, serif !important;">
                                <div class="absolute" style="top: 170px; left: 585px;">{{ $policy->policy_no }}</div>
                                <div class="absolute" style="top: 220px; left: 585px;">{{ $policy->or_no }}</div>
                                <div class="absolute max-w-[350px] leading-tight" style="top: 205px; left: 48px;">{{ $policy->assured }}</div>
                                <div class="absolute max-w-[350px] leading-tight" style="top: 230px; left: 48px; line-height: 1;">
                                    {{ trim(implode(', ', array_filter([
                                        $policy->address ?? '',
                                        $policy->barangay ?? '',
                                        $policy->municipality ?? '',
                                        $policy->province ?? ''
                                    ]))) }}
                                </div>

                                <!-- Date Issued -->
                                <div class="absolute" style="top: 220px; left: 445px;">{{ strtoupper(\Carbon\Carbon::parse($policy->created_at)->format('M-d-y')) }}</div>
                                <!-- Validity Dates -->
                                <div class="absolute" style="top: 257px; left: 445px;">{{ strtoupper(\Carbon\Carbon::parse($policy->created_at)->format('M-d-y')) }}</div>
                                <div class="absolute" style="top: 257px; left: 583px;">{{ strtoupper(\Carbon\Carbon::parse($policy->created_at)->addYear()->format('M-d-y')) }}</div>

                                <div class="absolute" style="top: 300px; left: 48px;">{{ $policy->year_model ?? '' }}</div>
                                <div class="absolute" style="top: 300px; left: 165px;">{{ $policy->make }}</div>
                                <div class="absolute" style="top: 300px; left: 308px;">{{ $policy->denomination }}</div>

                                <!-- Color (May max-width at leading-tight para mag-wrap pababa kung mahaba) -->
                                <div class="absolute max-w-[130px] leading-tight" style="top: 300px; left: 443px; line-height: 1;">{{ $policy->color }}</div>
                                <div class="absolute" style="top: 300px; left: 572px;">{{ preg_replace('/^(\d{6})0+(\d+)/', '$1-$2', $policy->mv_file) }}</div>

                                <div class="absolute" style="top: 325px; left: 48px;">{{ $policy->plate_no }}</div>
                                <div class="absolute" style="top: 325px; left: 165px;">{{ $policy->chassis_no }}</div>
                                <div class="absolute" style="top: 325px; left: 320px;">{{ $policy->engine_no }}</div>
                                <div class="absolute" style="top: 565px; left: 620px;">{{ $policy->amount }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 3 CONTAINER: SERVICE INVOICE -->
                    <div id="tab-invoice-container" class="relative w-full max-w-[580px] mx-auto bg-white shadow-2xl overflow-hidden print:shadow-none print:w-full" style="display: none;">
                        <img src="{{ asset('images/invoice.jpg') }}" alt="Service Invoice Template" class="w-full h-auto block print:hidden">

                        <div class="absolute inset-0 text-[10px] font-bold uppercase tracking-tight data-container invoice-data-container" style="font-family: 'Times New Roman', Times, serif !important;">
                            <!-- Invoice Date -->
                            <div class="absolute" style="top: 127px; left: 195px;">{{ strtoupper(\Carbon\Carbon::parse($policy->created_at)->format('M-d')) }}</div>
                            <div class="absolute" style="top: 127px; left: 278px;">{{ strtoupper(\Carbon\Carbon::parse($policy->created_at)->format('y')) }}</div>

                            <!-- Assured Name -->
                            <div class="absolute left-0 right-60 max-w-[300px] leading-tight text-center" style="top: 152px;">
                                {!! preg_replace('/(&amp;|\/|-|:|,)/', '<br>$1', e($policy->assured)) !!}
                            </div>

                            <!-- Plate Number -->
                            <div class="absolute" style="top: 183px; left: 228px;">{{ $policy->plate_no }}</div>

                            <!-- Amount (Ibinalik ang number_format at inayos ang left position para hindi lumagpas sa 580px container) -->
                            <div class="absolute text-right" style="top: 200px; left: 55px;">{{ number_format($policy->amount, 2) }}</div>
                            <div class="absolute text-right" style="top: 620px; left: 230px;">{{ number_format($policy->amount, 2) }}</div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <style>
        @media print {
            @page { size: letter portrait; margin: 0; }
            body, html,
            #result-page-root,
            #result-page-root * {
                border: none !important;
                box-shadow: none !important;
                outline: none !important;
            }
            body, html {
                margin: 0 !important;
                padding: 0 !important;
                background: none !important;
                color: black !important;
                font-family: 'Times New Roman', Times, serif !important;
            }
            .result-card,
            .result-sheets-area,
            #tab-coc-container,
            #tab-policy-container {
                background: transparent !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            nav, header, footer, .no-print, .print\:hidden { display: none !important; }
            .shadow-2xl { box-shadow: none !important; }

            .data-container, .data-container div {
                font-size: 15px !important;
            }
            .address-sub {
                font-size: 14px !important;
            }

            body.printing-coc #tab-coc-container {
                display: block !important;
            }
            body.printing-coc #tab-policy-container,
            body.printing-coc #tab-invoice-container {
                display: none !important;
            }

            body.printing-policy #tab-policy-container {
                display: block !important;
            }
            body.printing-policy #tab-coc-container,
            body.printing-policy #tab-invoice-container {
                display: none !important;
            }

            body.printing-invoice #tab-coc-container,
            body.printing-invoice #tab-policy-container {
                display: none !important;
            }
            body.printing-invoice #tab-invoice-container {
                display: block !important;
                width: 8.5in !important;
                height: 10.5in !important;
                position: relative !important;
            }

            /* COC print alignment */
            #page-coc {
                background-image: none !important;
                box-shadow: none;
                width: 8.5in !important;
                height: 10.5in !important;
                position: relative !important;
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: 'Times New Roman', Times, serif !important;
                transform: translate(0px, 0px) !important;
            }

            /* Bukod na print alignment para sa POLICY (x = kaliwa/kanan, y = taas/ibaba) */
            #page-policy {
                background-image: none !important;
                box-shadow: none;
                width: 8.5in !important;
                height: 10.5in !important;
                position: relative !important;
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: 'Times New Roman', Times, serif !important;
                transform: translate(0px, 0px) !important;
            }

            /* Maaari mong i-adjust ang pwesto rito kung sakaling umangat o lumihis ang print (halimbawa: translate(0px, -2px)) */
            #tab-invoice-container {
                background-image: none !important;
                box-shadow: none;
                width: 8.5in !important;
                height: 10.5in !important;
                position: relative !important;
                display: block !important;
                font-family: 'Times New Roman', Times, serif !important;
                transform: translate(15px, -2px) !important;
            }

            #page-coc {
                page-break-after: always !important;
                break-after: page !important;
            }

            #page-coc img, #page-policy img, #tab-invoice-container img {
                display: none !important;
            }
        }
    </style>

    <script>
        let currentActiveTab = 'coc';
        let autoAdvanceSequence = false;
        let advancePrintTimer = null;

        function getVisibleTabFromDom() {
            const policyContainer = document.getElementById('tab-policy-container');
            const invoiceContainer = document.getElementById('tab-invoice-container');

            if (policyContainer && policyContainer.style.display !== 'none') {
                return 'policy';
            }
            if (invoiceContainer && invoiceContainer.style.display !== 'none') {
                return 'invoice';
            }
            return 'coc';
        }

        function setTabVisuals(type) {
            const cocContainer = document.getElementById('tab-coc-container');
            const policyContainer = document.getElementById('tab-policy-container');
            const invoiceContainer = document.getElementById('tab-invoice-container');

            const cocBtn = document.getElementById('tab-coc-btn');
            const policyBtn = document.getElementById('tab-policy-btn');
            const invoiceBtn = document.getElementById('tab-invoice-btn');

            const activeClass = 'result-btn-bold px-4 py-2 text-xs font-extrabold tracking-wider uppercase rounded transition cursor-pointer';
            const inactiveClass = 'result-btn-bold px-4 py-2 text-xs font-bold tracking-wider uppercase rounded transition cursor-pointer';

            [
                { btn: cocBtn, active: type === 'coc' },
                { btn: policyBtn, active: type === 'policy' },
                { btn: invoiceBtn, active: type === 'invoice' }
            ].forEach(({ btn, active }) => {
                if (!btn) return;
                btn.className = active ? activeClass : inactiveClass;
                btn.style.backgroundColor = active ? '#15803d' : 'transparent';
                btn.style.color = active ? '#ffffff' : '#334155';
            });

            if (cocContainer) cocContainer.style.display = type === 'coc' ? 'block' : 'none';
            if (policyContainer) policyContainer.style.display = type === 'policy' ? 'block' : 'none';
            if (invoiceContainer) invoiceContainer.style.display = type === 'invoice' ? 'block' : 'none';
        }

        function switchTab(type, keepSequence = false) {
            if (!keepSequence) {
                autoAdvanceSequence = false;
                clearTimeout(advancePrintTimer);
            }
            currentActiveTab = type;
            setTabVisuals(type);
            syncPrintBodyClass();
        }

        function syncPrintBodyClass() {
            document.body.classList.remove('printing-coc', 'printing-policy', 'printing-invoice');

            if (currentActiveTab === 'policy') {
                document.body.classList.add('printing-policy');
            } else if (currentActiveTab === 'invoice') {
                document.body.classList.add('printing-invoice');
            } else {
                document.body.classList.add('printing-coc');
            }
        }

        function triggerPrintForCurrentTab() {
            syncPrintBodyClass();
            void document.body.offsetHeight;
            window.print();
        }

        function startSequentialPrint() {
            clearTimeout(advancePrintTimer);
            autoAdvanceSequence = true;
            switchTab('coc', true);

            requestAnimationFrame(() => {
                triggerPrintForCurrentTab();
            });
        }

        window.addEventListener('beforeprint', function () {
            currentActiveTab = getVisibleTabFromDom();

            if (!autoAdvanceSequence && currentActiveTab === 'coc') {
                autoAdvanceSequence = true;
            }

            syncPrintBodyClass();
        });

        window.addEventListener('afterprint', function () {
            if (!autoAdvanceSequence) return;

            clearTimeout(advancePrintTimer);

            if (currentActiveTab === 'coc') {
                switchTab('policy', true);
                advancePrintTimer = setTimeout(() => {
                    if (autoAdvanceSequence && currentActiveTab === 'policy') {
                        triggerPrintForCurrentTab();
                    }
                }, 400);
            } else if (currentActiveTab === 'policy') {
                switchTab('invoice', true);
                advancePrintTimer = setTimeout(() => {
                    if (autoAdvanceSequence && currentActiveTab === 'invoice') {
                        triggerPrintForCurrentTab();
                    }
                }, 400);
            } else {
                autoAdvanceSequence = false;
            }
        });
    </script>
</x-app-layout>