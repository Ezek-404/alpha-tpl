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
        .logs-field-bold,
        .logs-field-bold option,
        .logs-field-bold optgroup {
            font-family: inherit !important;
            font-weight: 700 !important;
        }
    </style>

    <div class="min-h-screen w-full uppercase"
         style="background-color: #f8fafc; padding-top: 2rem; padding-bottom: 2.5rem; padding-left: 1.5rem; padding-right: 1.5rem; width: 100%;">
        <div class="w-full" style="width: 100%;">

            <!-- MAIN SINGLE-CARD CONTAINER (FULL WIDTH) -->
            <div class="rounded-md shadow-xs w-full"
                 style="background-color: #ffffff; border: 2px solid #64748b; width: 100%;">

                <!-- MAIN CARD HEADER -->
                <div class="flex items-center justify-between gap-4"
                     style="padding: 1.05rem 1.65rem; background-color: #f1f5f9; border-bottom: 2px solid #64748b;">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #15803d;"></span>
                        <h1 class="text-sm font-extrabold tracking-wider uppercase" style="color: #15803d; line-height: 1.2;">
                            TRANSACTION LOGS
                        </h1>
                    </div>
                </div>

                <!-- MAIN CARD BODY -->
                <div style="padding: 1.5rem;">
                    <x-logs-table :logs="$logs" />
                </div>

            </div>

        </div>
    </div>

    <!-- I-injected natin ang dbProvinces dito para magamit ng Edit Modals sa logs-table component -->
    <script>
        window.dbProvinces = @json(\Illuminate\Support\Facades\DB::table('provinces')->orderBy('province_name', 'asc')->get());
    </script>
</x-app-layout>