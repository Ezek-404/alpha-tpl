@php
    $activeTab = $tab ?? 'coc';
    $tabLabel = strtoupper((string) ($config['label'] ?? $activeTab));
    $trimmedSearch = trim((string) ($search ?? ''));
    $currentPage = (int) request()->input('page', 1);
    $appName = config('app.name', 'COC Portal');

    $titleParts = ["{$tabLabel} Management"];
    if ($trimmedSearch !== '') {
        $titleParts[] = "Search: \"{$trimmedSearch}\"";
    }
    if ($currentPage > 1) {
        $titleParts[] = "Page {$currentPage}";
    }
    $titleParts[] = $appName;

    $cocPageTitle = implode(' | ', $titleParts);
    $cocPageDescription = "Manage {$tabLabel} series inventory, availability checks, and policy cancellations.";
@endphp

@section('title', $cocPageTitle)
@section('meta_description', $cocPageDescription)

<x-app-layout>
    <style>
        .coc-vivid,
        .coc-vivid h1,
        .coc-vivid h2,
        .coc-vivid h3,
        .coc-vivid p,
        .coc-vivid span,
        .coc-vivid label,
        .coc-vivid th,
        .coc-vivid td {
            color: #0f172a;
        }
        .coc-vivid input,
        .coc-vivid select,
        .coc-vivid textarea {
            color: #000000 !important;
            background-color: #ffffff !important;
            border-color: #475569 !important;
            font-weight: 700 !important;
        }
        .coc-vivid input::placeholder {
            color: #334155 !important;
            opacity: 1 !important;
        }
    </style>

    <div class="min-h-screen w-full uppercase coc-vivid"
         style="background-color: #ffffff; padding-top: 2rem; padding-bottom: 2.5rem; padding-left: 1.5rem; padding-right: 1.5rem; width: 100%; color: #0f172a;">
        <div class="w-full" style="width: 100%;">

            <!-- MAIN SINGLE-CARD CONTAINER (FULL WIDTH) -->
            <div class="rounded-md shadow-sm w-full"
                 style="background-color: #ffffff; border: 2px solid #475569; width: 100%;">

                <!-- MAIN CARD HEADER -->
                <div class="flex items-center justify-between gap-4"
                     style="padding: 1.1rem 1.65rem; background-color: #f1f5f9; border-bottom: 2px solid #475569;">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #14532d;"></span>
                        <h1 class="text-sm font-extrabold tracking-wider uppercase" style="color: #14532d; line-height: 1.2;">
                            COC MANAGEMENT — {{ $tabLabel }}
                        </h1>
                    </div>
                </div>

                <!-- MAIN CARD BODY -->
                <div style="padding: 1.65rem;">
                    <!-- 3 TABS: COC | POLICY | INVOICE -->
                    <div class="flex flex-wrap items-center gap-2" style="margin-bottom: 1.25rem;">
                        @foreach (['coc' => 'COC', 'policy' => 'POLICY', 'invoice' => 'INVOICE'] as $tabKey => $tabName)
                            @php $isActive = $activeTab === $tabKey; @endphp
                            <a href="{{ route('coc.index', ['tab' => $tabKey]) }}"
                               class="rounded text-xs font-extrabold tracking-wider uppercase transition duration-150"
                               style="{{ $isActive
                                   ? 'background-color: #15803d; color: #ffffff !important; border: 1.5px solid #14532d; padding: 0.45rem 1.1rem;'
                                   : 'background-color: #ffffff; color: #14532d !important; border: 1.5px solid #475569; padding: 0.45rem 1.1rem;' }}">
                                {{ $tabName }}
                            </a>
                        @endforeach
                    </div>

                    <x-coc-table
                        :items="$items"
                        :search="$search"
                        :tab="$activeTab"
                        :config="$config"
                    />
                </div>

            </div>

        </div>
    </div>

    <!-- Live Search Debounce Implementation sa Vanilla JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.querySelector('input[name="search_input"]');
            if (searchInput) {
                searchInput.focus();
                const val = searchInput.value;
                searchInput.value = '';
                searchInput.value = val;

                let timeout = null;
                searchInput.addEventListener('input', function () {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        const url = new URL(window.location.href);
                        url.searchParams.set('tab', '{{ $activeTab }}');
                        if (this.value.trim() !== '') {
                            url.searchParams.set('search', this.value.trim());
                        } else {
                            url.searchParams.delete('search');
                        }
                        url.searchParams.delete('page');
                        window.location.href = url.toString();
                    }, 400);
                });
            }
        });
    </script>
</x-app-layout>