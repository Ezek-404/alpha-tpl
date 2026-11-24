<x-app-layout>
    <div class="py-8 sm:py-12" style="padding-top: 2.5rem; padding-bottom: 2.5rem;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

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

            <!-- 3 COLUMNS: TOTAL COC, ISAP, AT OICP -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" style="gap: 1.5rem;">

                <!-- COLUMN 1: TOTAL COC -->
                <div class="bg-[#161b22] border border-[#30363d] rounded-xl p-6 shadow-lg transition duration-200 hover:border-[#484f58]" style="padding: 1.5rem;">
                    <div class="flex items-start justify-between gap-3 pb-4 border-b border-[#30363d]" style="margin-bottom: 1.25rem; padding-bottom: 1rem;">
                        <div>
                            <h3 class="text-lg font-bold text-[#f0f6fc] tracking-tight">Total COC</h3>
                            <p class="text-xs font-medium text-[#8b949e] mt-1">
                                <span class="text-[#3fb950] font-semibold">{{ number_format($totalAllAvailable) }}</span> Available
                                <span class="mx-1 text-[#484f58]">·</span>
                                <span class="text-[#f85149] font-semibold">{{ number_format($totalAllUsed) }}</span> Used
                            </p>
                        </div>
                        <span class="text-xs font-semibold px-3 py-1 rounded-md bg-[#21262d] text-[#f0f6fc] border border-[#30363d] whitespace-nowrap">
                            {{ number_format($totalAllCoc) }} Total
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4" style="gap: 1rem;">
                        @foreach(['MC', 'PC', 'TC', 'CV'] as $cls)
                            <div class="bg-[#0d1117] border border-[#30363d] rounded-lg p-4" style="padding: 1rem;">
                                <div class="flex items-center justify-between" style="margin-bottom: 0.75rem;">
                                    <span class="text-sm font-bold text-[#f0f6fc]">{{ $cls }}</span>
                                    <span class="text-xs font-semibold text-[#8b949e]">
                                        {{ number_format(($data[$cls]['available'] ?? 0) + ($data[$cls]['used'] ?? 0)) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between bg-[#238636]/10 px-3 py-2 rounded-md border border-[#238636]/30" style="margin-bottom: 0.625rem;">
                                    <span class="text-xs font-medium text-[#8b949e]">Avail</span>
                                    <span class="text-sm font-extrabold text-[#3fb950]">
                                        {{ number_format($data[$cls]['available'] ?? 0) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between bg-[#da3633]/10 px-3 py-2 rounded-md border border-[#da3633]/30">
                                    <span class="text-xs font-medium text-[#8b949e]">Used</span>
                                    <span class="text-sm font-extrabold text-[#f85149]">
                                        {{ number_format($data[$cls]['used'] ?? 0) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- COLUMN 2: ISAP (GAYA NG TOTAL COC) -->
                <div class="bg-[#161b22] border border-[#30363d] rounded-xl p-6 shadow-lg transition duration-200 hover:border-[#484f58]" style="padding: 1.5rem;">
                    <div class="flex items-start justify-between gap-3 pb-4 border-b border-[#30363d]" style="margin-bottom: 1.25rem; padding-bottom: 1rem;">
                        <div>
                            <h3 class="text-lg font-bold text-[#f0f6fc] tracking-tight">ISAP</h3>
                            <p class="text-xs font-medium text-[#8b949e] mt-1">
                                <span class="text-[#3fb950] font-semibold">{{ number_format($isapAvailableTotal ?? 0) }}</span> Available
                                <span class="mx-1 text-[#484f58]">·</span>
                                <span class="text-[#f85149] font-semibold">{{ number_format($isapTotalUsed) }}</span> Used
                            </p>
                        </div>
                        <span class="text-xs font-semibold px-3 py-1 rounded-md bg-[#21262d] text-[#f0f6fc] border border-[#30363d] whitespace-nowrap">
                            {{ number_format($isapTotalAll) }} Total
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4" style="gap: 1rem;">
                        @foreach(['MC', 'PC', 'TC', 'CV'] as $cls)
                            @php
                                $isapClassAvail = $breakdown['ISAP'][$cls]['available'] ?? 0;
                                $isapClassUsed  = $breakdown['ISAP'][$cls]['used'] ?? 0;
                            @endphp
                            <div class="bg-[#0d1117] border border-[#30363d] rounded-lg p-4" style="padding: 1rem;">
                                <div class="flex items-center justify-between" style="margin-bottom: 0.75rem;">
                                    <span class="text-sm font-bold text-[#f0f6fc]">{{ $cls }}</span>
                                    <span class="text-xs font-semibold text-[#8b949e]">
                                        {{ number_format($isapClassAvail + $isapClassUsed) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between bg-[#238636]/10 px-3 py-2 rounded-md border border-[#238636]/30" style="margin-bottom: 0.625rem;">
                                    <span class="text-xs font-medium text-[#8b949e]">Avail</span>
                                    <span class="text-sm font-extrabold text-[#3fb950]">
                                        {{ number_format($isapClassAvail) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between bg-[#da3633]/10 px-3 py-2 rounded-md border border-[#da3633]/30">
                                    <span class="text-xs font-medium text-[#8b949e]">Used</span>
                                    <span class="text-sm font-extrabold text-[#f85149]">
                                        {{ number_format($isapClassUsed) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- COLUMN 3: OICP (GAYA NG TOTAL COC) -->
                <div class="bg-[#161b22] border border-[#30363d] rounded-xl p-6 shadow-lg transition duration-200 hover:border-[#484f58]" style="padding: 1.5rem;">
                    <div class="flex items-start justify-between gap-3 pb-4 border-b border-[#30363d]" style="margin-bottom: 1.25rem; padding-bottom: 1rem;">
                        <div>
                            <h3 class="text-lg font-bold text-[#f0f6fc] tracking-tight">OICP</h3>
                            <p class="text-xs font-medium text-[#8b949e] mt-1">
                                <span class="text-[#3fb950] font-semibold">{{ number_format($oicpAvailableTotal ?? 0) }}</span> Available
                                <span class="mx-1 text-[#484f58]">·</span>
                                <span class="text-[#f85149] font-semibold">{{ number_format($oicpTotalUsed) }}</span> Used
                            </p>
                        </div>
                        <span class="text-xs font-semibold px-3 py-1 rounded-md bg-[#21262d] text-[#f0f6fc] border border-[#30363d] whitespace-nowrap">
                            {{ number_format($oicpTotalAll) }} Total
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4" style="gap: 1rem;">
                        @foreach(['MC', 'PC', 'TC', 'CV'] as $cls)
                            @php
                                $oicpClassAvail = $breakdown['OICP'][$cls]['available'] ?? 0;
                                $oicpClassUsed  = $breakdown['OICP'][$cls]['used'] ?? 0;
                            @endphp
                            <div class="bg-[#0d1117] border border-[#30363d] rounded-lg p-4" style="padding: 1rem;">
                                <div class="flex items-center justify-between" style="margin-bottom: 0.75rem;">
                                    <span class="text-sm font-bold text-[#f0f6fc]">{{ $cls }}</span>
                                    <span class="text-xs font-semibold text-[#8b949e]">
                                        {{ number_format($oicpClassAvail + $oicpClassUsed) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between bg-[#238636]/10 px-3 py-2 rounded-md border border-[#238636]/30" style="margin-bottom: 0.625rem;">
                                    <span class="text-xs font-medium text-[#8b949e]">Avail</span>
                                    <span class="text-sm font-extrabold text-[#3fb950]">
                                        {{ number_format($oicpClassAvail) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between bg-[#da3633]/10 px-3 py-2 rounded-md border border-[#da3633]/30">
                                    <span class="text-xs font-medium text-[#8b949e]">Used</span>
                                    <span class="text-sm font-extrabold text-[#f85149]">
                                        {{ number_format($oicpClassUsed) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- TODAY'S TRANSACTIONS CARD -->
            <div class="bg-[#161b22] border border-[#30363d] rounded-xl p-6 shadow-lg transition duration-200 hover:border-[#484f58]" style="margin-top: 1.5rem; padding: 1.5rem;">
                <div class="flex items-center justify-between gap-4" style="margin-bottom: 0.5rem;">
                    <h3 class="text-lg font-bold text-[#f0f6fc] tracking-tight">Today's Transactions</h3>
                    <span class="text-xs font-semibold px-3 py-1 rounded-md bg-[#21262d] text-[#f0f6fc] border border-[#30363d]">
                        {{ \Carbon\Carbon::today()->format('M d, Y') }}
                    </span>
                </div>
                <p class="text-3xl font-extrabold text-[#3fb950] tracking-tight">
                    {{ number_format($todayTransactionsCount ?? 0) }}
                </p>
            </div>

        </div>
    </div>
</x-app-layout>