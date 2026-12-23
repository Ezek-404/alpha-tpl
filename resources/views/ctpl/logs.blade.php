@php
    $logsPage = (int) request()->input('page', 1);
    $logsTitle = 'Transaction Logs' . ($logsPage > 1 ? " (Page {$logsPage})" : '') . ' | ' . config('app.name', 'COC Portal');
@endphp

@section('title', $logsTitle)
@section('meta_description', 'Review and edit issued CTPL transaction logs, vehicle specifications, and policy records.')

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
            color: #334155 !important;
            opacity: 1 !important;
        }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #ffffff inset !important;
            -webkit-text-fill-color: #000000 !important;
            caret-color: #000000 !important;
            font-family: inherit !important;
            font-weight: 800 !important;
        }
        .logs-field-bold,
        .logs-field-bold option,
        .logs-field-bold optgroup {
            font-family: inherit !important;
            font-weight: 800 !important;
            color: #000000;
        }
    </style>

    <div class="min-h-screen w-full uppercase"
         style="background-color: #ffffff; padding-top: 2rem; padding-bottom: 2.5rem; padding-left: 1.5rem; padding-right: 1.5rem; width: 100%; color: #0f172a;">
        <div class="w-full" style="width: 100%;">

            <!-- MAIN SINGLE-CARD CONTAINER (FULL WIDTH) -->
            <div class="rounded-md shadow-xs w-full"
                 style="background-color: #ffffff; border: 2px solid #475569; width: 100%;">

                <!-- MAIN CARD HEADER -->
                <div class="flex items-center justify-between gap-4"
                     style="padding: 1.05rem 1.65rem; background-color: #f1f5f9; border-bottom: 2px solid #475569;">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #14532d;"></span>
                        <h1 class="text-sm font-extrabold tracking-wider uppercase" style="color: #14532d; line-height: 1.2;">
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