<x-app-layout>
    @php
        $totalAllCoc = 0;
        $totalAllAvailable = 0;
        $totalAllUsed = 0;
        foreach (['MC', 'PC', 'TC', 'CV'] as $cls) {
            $avail = $data[$cls]['available'] ?? 0;
            $used  = $data[$cls]['used'] ?? 0;
            $totalAllAvailable += $avail;
            $totalAllUsed += $used;
            $totalAllCoc += ($avail + $used);
        }

        $isapTotalAll = 0;
        $isapTotalUsed = 0;
        foreach (['MC', 'PC', 'TC', 'CV'] as $cls) {
            $isapTotalAll  += ($breakdown['ISAP'][$cls]['available'] ?? 0) + ($breakdown['ISAP'][$cls]['used'] ?? 0);
            $isapTotalUsed += ($breakdown['ISAP'][$cls]['used'] ?? 0);
        }

        $oicpTotalAll = 0;
        $oicpTotalUsed = 0;
        foreach (['MC', 'PC', 'TC', 'CV'] as $cls) {
            $oicpTotalAll  += ($breakdown['OICP'][$cls]['available'] ?? 0) + ($breakdown['OICP'][$cls]['used'] ?? 0);
            $oicpTotalUsed += ($breakdown['OICP'][$cls]['used'] ?? 0);
        }
    @endphp

    <div class="min-h-screen w-full uppercase"
         style="background-color: #ffffff; padding-top: 2rem; padding-bottom: 2.5rem; padding-left: 1.5rem; padding-right: 1.5rem; width: 100%; color: #0f172a;">
        <div class="w-full" style="width: 100%;">

            <!-- MAIN SINGLE-CARD CONTAINER (FULL WIDTH) -->
            <div class="rounded-md shadow-sm w-full" style="background-color: #ffffff; border: 2px solid #475569; width: 100%;">

                <!-- MAIN CARD HEADER -->
                <div class="flex items-center justify-between gap-4"
                     style="padding: 1.1rem 1.65rem; background-color: #f1f5f9; border-bottom: 2px solid #475569;">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #14532d;"></span>
                        <h2 class="text-sm font-extrabold tracking-wider uppercase" style="color: #14532d; line-height: 1.2;">
                            DASHBOARD OVERVIEW
                        </h2>
                    </div>
                </div>

                <!-- MAIN CARD BODY -->
                <div style="padding: 1.65rem;">

                    <!-- 3 COLUMNS: TOTAL COC, ISAP, AT OICP -->
                    <div class="grid grid-cols-1 lg:grid-cols-3" style="gap: 1.5rem;">

                        <!-- COLUMN 1: TOTAL COC -->
                        <div class="rounded-md" style="background-color: #ffffff; border: 2px solid #475569; padding: 1.35rem;">
                            <div class="flex items-start justify-between gap-3"
                                 style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 2px solid #94a3b8;">
                                <div>
                                    <h3 class="text-base font-extrabold tracking-wider uppercase" style="color: #14532d; line-height: 1.2;">
                                        TOTAL COC
                                    </h3>
                                    <p class="text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-top: 0.45rem; line-height: 1.4;">
                                        <span class="font-extrabold" style="color: #14532d;">{{ number_format($totalAllAvailable) }}</span>
                                        <span style="color: #14532d;">AVAILABLE</span>
                                        <span style="margin: 0 0.35rem; color: #0f172a;">·</span>
                                        <span class="font-extrabold" style="color: #991b1b;">{{ number_format($totalAllUsed) }}</span>
                                        <span style="color: #991b1b;">USED</span>
                                    </p>
                                </div>
                                <span class="text-xs font-extrabold px-3 py-1 rounded whitespace-nowrap tracking-wider uppercase"
                                      style="background-color: #bbf7d0; color: #14532d; border: 1.5px solid #15803d;">
                                    {{ number_format($totalAllCoc) }} TOTAL
                                </span>
                            </div>

                            <div class="grid grid-cols-2" style="gap: 1rem;">
                                @foreach(['MC', 'PC', 'TC', 'CV'] as $cls)
                                    <div class="rounded" style="background-color: #ffffff; border: 1.5px solid #64748b; padding: 0.95rem;">
                                        <div class="flex items-center justify-between"
                                             style="margin-bottom: 0.75rem; padding-bottom: 0.5rem; border-bottom: 1.5px solid #cbd5e1;">
                                            <span class="text-xs font-extrabold tracking-wider uppercase" style="color: #14532d;">{{ $cls }}</span>
                                            <span class="text-xs font-extrabold tracking-wider" style="color: #0f172a;">
                                                {{ number_format(($data[$cls]['available'] ?? 0) + ($data[$cls]['used'] ?? 0)) }}
                                            </span>
                                        </div>

                                        <div class="rounded" style="background-color: #dcfce7; border: 1.5px solid #16a34a; padding: 0.55rem 0.7rem; margin-bottom: 0.6rem;">
                                            <div class="text-[10px] font-extrabold tracking-widest uppercase" style="color: #14532d; line-height: 1.2;">AVAILABLE</div>
                                            <div class="text-base font-extrabold tracking-wide" style="color: #14532d; margin-top: 0.2rem; line-height: 1.25;">
                                                {{ number_format($data[$cls]['available'] ?? 0) }}
                                            </div>
                                        </div>

                                        <div class="rounded" style="background-color: #fee2e2; border: 1.5px solid #dc2626; padding: 0.55rem 0.7rem;">
                                            <div class="text-[10px] font-extrabold tracking-widest uppercase" style="color: #991b1b; line-height: 1.2;">USED</div>
                                            <div class="text-base font-extrabold tracking-wide" style="color: #991b1b; margin-top: 0.2rem; line-height: 1.25;">
                                                {{ number_format($data[$cls]['used'] ?? 0) }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- COLUMN 2: ISAP -->
                        <div class="rounded-md" style="background-color: #ffffff; border: 2px solid #475569; padding: 1.35rem;">
                            <div class="flex items-start justify-between gap-3"
                                 style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 2px solid #94a3b8;">
                                <div>
                                    <h3 class="text-base font-extrabold tracking-wider uppercase" style="color: #14532d; line-height: 1.2;">
                                        ISAP
                                    </h3>
                                    <p class="text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-top: 0.45rem; line-height: 1.4;">
                                        <span class="font-extrabold" style="color: #14532d;">{{ number_format($isapAvailableTotal ?? 0) }}</span>
                                        <span style="color: #14532d;">AVAILABLE</span>
                                        <span style="margin: 0 0.35rem; color: #0f172a;">·</span>
                                        <span class="font-extrabold" style="color: #991b1b;">{{ number_format($isapTotalUsed) }}</span>
                                        <span style="color: #991b1b;">USED</span>
                                    </p>
                                </div>
                                <span class="text-xs font-extrabold px-3 py-1 rounded whitespace-nowrap tracking-wider uppercase"
                                      style="background-color: #bbf7d0; color: #14532d; border: 1.5px solid #15803d;">
                                    {{ number_format($isapTotalAll) }} TOTAL
                                </span>
                            </div>

                            <div class="grid grid-cols-2" style="gap: 1rem;">
                                @foreach(['MC', 'PC', 'TC', 'CV'] as $cls)
                                    @php
                                        $isapClassAvail = $breakdown['ISAP'][$cls]['available'] ?? 0;
                                        $isapClassUsed  = $breakdown['ISAP'][$cls]['used'] ?? 0;
                                    @endphp
                                    <div class="rounded" style="background-color: #ffffff; border: 1.5px solid #64748b; padding: 0.95rem;">
                                        <div class="flex items-center justify-between"
                                             style="margin-bottom: 0.75rem; padding-bottom: 0.5rem; border-bottom: 1.5px solid #cbd5e1;">
                                            <span class="text-xs font-extrabold tracking-wider uppercase" style="color: #14532d;">{{ $cls }}</span>
                                            <span class="text-xs font-extrabold tracking-wider" style="color: #0f172a;">
                                                {{ number_format($isapClassAvail + $isapClassUsed) }}
                                            </span>
                                        </div>

                                        <div class="rounded" style="background-color: #dcfce7; border: 1.5px solid #16a34a; padding: 0.55rem 0.7rem; margin-bottom: 0.6rem;">
                                            <div class="text-[10px] font-extrabold tracking-widest uppercase" style="color: #14532d; line-height: 1.2;">AVAILABLE</div>
                                            <div class="text-base font-extrabold tracking-wide" style="color: #14532d; margin-top: 0.2rem; line-height: 1.25;">
                                                {{ number_format($isapClassAvail) }}
                                            </div>
                                        </div>

                                        <div class="rounded" style="background-color: #fee2e2; border: 1.5px solid #dc2626; padding: 0.55rem 0.7rem;">
                                            <div class="text-[10px] font-extrabold tracking-widest uppercase" style="color: #991b1b; line-height: 1.2;">USED</div>
                                            <div class="text-base font-extrabold tracking-wide" style="color: #991b1b; margin-top: 0.2rem; line-height: 1.25;">
                                                {{ number_format($isapClassUsed) }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- COLUMN 3: OICP -->
                        <div class="rounded-md" style="background-color: #ffffff; border: 2px solid #475569; padding: 1.35rem;">
                            <div class="flex items-start justify-between gap-3"
                                 style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 2px solid #94a3b8;">
                                <div>
                                    <h3 class="text-base font-extrabold tracking-wider uppercase" style="color: #14532d; line-height: 1.2;">
                                        OICP
                                    </h3>
                                    <p class="text-xs font-extrabold tracking-wider uppercase" style="color: #0f172a; margin-top: 0.45rem; line-height: 1.4;">
                                        <span class="font-extrabold" style="color: #14532d;">{{ number_format($oicpAvailableTotal ?? 0) }}</span>
                                        <span style="color: #14532d;">AVAILABLE</span>
                                        <span style="margin: 0 0.35rem; color: #0f172a;">·</span>
                                        <span class="font-extrabold" style="color: #991b1b;">{{ number_format($oicpTotalUsed) }}</span>
                                        <span style="color: #991b1b;">USED</span>
                                    </p>
                                </div>
                                <span class="text-xs font-extrabold px-3 py-1 rounded whitespace-nowrap tracking-wider uppercase"
                                      style="background-color: #bbf7d0; color: #14532d; border: 1.5px solid #15803d;">
                                    {{ number_format($oicpTotalAll) }} TOTAL
                                </span>
                            </div>

                            <div class="grid grid-cols-2" style="gap: 1rem;">
                                @foreach(['MC', 'PC', 'TC', 'CV'] as $cls)
                                    @php
                                        $oicpClassAvail = $breakdown['OICP'][$cls]['available'] ?? 0;
                                        $oicpClassUsed  = $breakdown['OICP'][$cls]['used'] ?? 0;
                                    @endphp
                                    <div class="rounded" style="background-color: #ffffff; border: 1.5px solid #64748b; padding: 0.95rem;">
                                        <div class="flex items-center justify-between"
                                             style="margin-bottom: 0.75rem; padding-bottom: 0.5rem; border-bottom: 1.5px solid #cbd5e1;">
                                            <span class="text-xs font-extrabold tracking-wider uppercase" style="color: #14532d;">{{ $cls }}</span>
                                            <span class="text-xs font-extrabold tracking-wider" style="color: #0f172a;">
                                                {{ number_format($oicpClassAvail + $oicpClassUsed) }}
                                            </span>
                                        </div>

                                        <div class="rounded" style="background-color: #dcfce7; border: 1.5px solid #16a34a; padding: 0.55rem 0.7rem; margin-bottom: 0.6rem;">
                                            <div class="text-[10px] font-extrabold tracking-widest uppercase" style="color: #14532d; line-height: 1.2;">AVAILABLE</div>
                                            <div class="text-base font-extrabold tracking-wide" style="color: #14532d; margin-top: 0.2rem; line-height: 1.25;">
                                                {{ number_format($oicpClassAvail) }}
                                            </div>
                                        </div>

                                        <div class="rounded" style="background-color: #fee2e2; border: 1.5px solid #dc2626; padding: 0.55rem 0.7rem;">
                                            <div class="text-[10px] font-extrabold tracking-widest uppercase" style="color: #991b1b; line-height: 1.2;">USED</div>
                                            <div class="text-base font-extrabold tracking-wide" style="color: #991b1b; margin-top: 0.2rem; line-height: 1.25;">
                                                {{ number_format($oicpClassUsed) }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>

                    <!-- TODAY'S TRANSACTIONS SECTION -->
                    <div class="rounded-md"
                         style="margin-top: 1.65rem; padding: 1.25rem 1.4rem; background-color: #f8fafc; border: 2px solid #475569;">
                        <div class="flex items-center justify-between gap-4" style="margin-bottom: 0.45rem;">
                            <h3 class="text-xs font-extrabold tracking-wider uppercase" style="color: #14532d; line-height: 1.2;">
                                TODAY'S TRANSACTIONS
                            </h3>
                            <span class="text-xs font-extrabold px-3 py-1 rounded uppercase tracking-wider"
                                  style="background-color: #bbf7d0; color: #14532d; border: 1.5px solid #15803d;">
                                {{ strtoupper(\Carbon\Carbon::today()->format('M d, Y')) }}
                            </span>
                        </div>
                        <p class="text-3xl font-extrabold tracking-wide uppercase" style="color: #14532d; line-height: 1.15;">
                            {{ number_format($todayTransactionsCount ?? 0) }}
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>