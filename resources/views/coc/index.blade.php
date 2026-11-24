<x-app-layout>
    <div class="min-h-screen w-full uppercase"
         style="background-color: #ffffff; padding-top: 2rem; padding-bottom: 2.5rem; padding-left: 1.5rem; padding-right: 1.5rem; width: 100%;">
        <div class="w-full" style="width: 100%;">

            <!-- MAIN SINGLE-CARD CONTAINER (FULL WIDTH) -->
            <div class="rounded-md shadow-sm w-full"
                 style="background-color: #ffffff; border: 2px solid #94a3b8; width: 100%;">

                <!-- MAIN CARD HEADER -->
                <div class="flex items-center justify-between gap-4"
                     style="padding: 1.1rem 1.65rem; background-color: #f8fafc; border-bottom: 2px solid #94a3b8;">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #15803d;"></span>
                        <h1 class="text-sm font-extrabold tracking-wider uppercase" style="color: #14532d; line-height: 1.2;">
                            COC MANAGEMENT
                        </h1>
                    </div>
                </div>

                <!-- MAIN CARD BODY -->
                <div style="padding: 1.65rem;">
                    <x-coc-table :cocs="$cocs" :search="$search" />
                </div>

            </div>

        </div>
    </div>

    <!-- Live Search Debounce Implementation sa Vanilla JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.querySelector('input[name="search_input"]');
            if (searchInput) {
                // Ibalik ang focus at ilagay ang cursor sa dulo ng text pagkatapos mag-refresh ng page
                searchInput.focus();
                const val = searchInput.value;
                searchInput.value = '';
                searchInput.value = val;

                let timeout = null;
                searchInput.addEventListener('input', function () {
                    clearTimeout(timeout);
                    // Maghihintay ng 400ms matapos mag-type ang user bago i-submit ang request para walang lag
                    timeout = setTimeout(() => {
                        const url = new URL(window.location.href);
                        url.searchParams.set('search', this.value);
                        url.searchParams.delete('page'); // I-reset pabalik sa Page 1 tuwing may bagong hinahanap
                        window.location.href = url.toString();
                    }, 400);
                });
            }
        });
    </script>
</x-app-layout>