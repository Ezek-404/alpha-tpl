@php
    $classes = ['MC', 'PC', 'TC', 'CV'];
    $todayLabel = \Carbon\Carbon::today()->format('M d, Y');
    $dashboardMetaTitle = 'Dashboard Overview (' . $todayLabel . ') | ' . config('app.name', 'COC Portal');

    $totalAllAvailable = 0;
    $totalAllUsed = 0;
    foreach ($classes as $cls) {
        $totalAllAvailable += (int) ($data[$cls]['available'] ?? 0);
        $totalAllUsed      += (int) ($data[$cls]['used'] ?? 0);
    }
    $totalAllCoc = $totalAllAvailable + $totalAllUsed;

    $isapTotalAll = 0;
    $isapTotalUsed = 0;
    $oicpTotalAll = 0;
    $oicpTotalUsed = 0;

    foreach ($classes as $cls) {
        $isapAvail = (int) ($breakdown['ISAP'][$cls]['available'] ?? 0);
        $isapUsed  = (int) ($breakdown['ISAP'][$cls]['used'] ?? 0);
        $isapTotalAll  += $isapAvail + $isapUsed;
        $isapTotalUsed += $isapUsed;

        $oicpAvail = (int) ($breakdown['OICP'][$cls]['available'] ?? 0);
        $oicpUsed  = (int) ($breakdown['OICP'][$cls]['used'] ?? 0);
        $oicpTotalAll  += $oicpAvail + $oicpUsed;
        $oicpTotalUsed += $oicpUsed;
    }

    $isapAvailTotal = (int) ($isapAvailableTotal ?? max(0, $isapTotalAll - $isapTotalUsed));
    $oicpAvailTotal = (int) ($oicpAvailableTotal ?? max(0, $oicpTotalAll - $oicpTotalUsed));
    $todayTxCount   = (int) ($todayTransactionsCount ?? 0);

    $summaryCards = [
        [
            'key'       => 'total',
            'title'     => 'TOTAL COC',
            'subtitle'  => 'ALL INVENTORY',
            'value'     => $totalAllCoc,
            'available' => $totalAllAvailable,
            'used'      => $totalAllUsed,
            'accent'    => '#15803d',
        ],
        [
            'key'       => 'isap',
            'title'     => 'ISAP',
            'subtitle'  => 'CLASS BREAKDOWN',
            'value'     => $isapTotalAll,
            'available' => $isapAvailTotal,
            'used'      => $isapTotalUsed,
            'accent'    => '#16a34a',
        ],
        [
            'key'       => 'oicp',
            'title'     => 'OICP',
            'subtitle'  => 'CLASS BREAKDOWN',
            'value'     => $oicpTotalAll,
            'available' => $oicpAvailTotal,
            'used'      => $oicpTotalUsed,
            'accent'    => '#14532d',
        ],
        [
            'key'       => 'today',
            'title'     => "TODAY'S TRANSACTIONS",
            'subtitle'  => strtoupper($todayLabel),
            'value'     => $todayTxCount,
            'available' => $totalAllAvailable,
            'used'      => $totalAllUsed,
            'accent'    => '#15803d',
        ],
    ];

    $groups = [
        ['title' => 'TOTAL COC', 'subtitle' => 'COMBINED MC · PC · TC · CV', 'map' => $data ?? []],
        ['title' => 'ISAP',      'subtitle' => 'ISAP SERIES BREAKDOWN',     'map' => $breakdown['ISAP'] ?? []],
        ['title' => 'OICP',      'subtitle' => 'OICP SERIES BREAKDOWN',     'map' => $breakdown['OICP'] ?? []],
    ];
@endphp

@section('title', $dashboardMetaTitle)
@section('meta_description', 'Dashboard overview of COC inventory, ISAP and OICP breakdowns, and today\'s transactions.')

<x-app-layout>
    <style>
        .dash-shell {
            font-family: inherit;
            background-color: #ffffff;
            color: #0f172a;
            min-height: 100vh;
            padding: 12px;
        }
        @media (min-width: 640px) {
            .dash-shell { padding: 18px 22px 28px; }
        }
        .dash-wrap {
            max-width: 1280px;
            margin: 0 auto;
        }
        .dash-topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background-color: #f1f5f9;
            border: 2px solid #475569;
            border-radius: 6px;
            padding: 11px 16px;
            margin-bottom: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .dash-topbar:hover {
            border-color: #15803d;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }
        .dash-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .dash-btn {
            font-family: inherit;
            background-color: #ffffff;
            color: #14532d;
            border: 1.5px solid #475569;
            border-radius: 4px;
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease;
        }
        .dash-btn:hover {
            background-color: #f0fdf4;
            border-color: #15803d;
            box-shadow: 0 3px 8px rgba(20, 83, 45, 0.12);
        }
        .dash-btn:focus-visible {
            outline: 2px solid #15803d;
            outline-offset: 2px;
        }
        .dash-btn-primary {
            background-color: #15803d;
            color: #ffffff;
            border-color: #14532d;
            box-shadow: 0 3px 10px rgba(20, 83, 45, 0.18);
        }
        .dash-btn-primary:hover {
            background-color: #166534;
            border-color: #14532d;
            color: #ffffff;
        }
        .dash-date-pill {
            background-color: #bbf7d0;
            color: #14532d;
            border: 1.5px solid #15803d;
            cursor: default;
        }
        .dash-date-pill:hover {
            background-color: #86efac;
            box-shadow: none;
        }
        .dash-card {
            background-color: #ffffff;
            border: 2px solid #475569;
            border-radius: 6px;
            padding: 14px 16px;
            min-width: 0;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }
        .dash-card:hover {
            background-color: #f8fafc;
            border-color: #15803d;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }
        .dash-grid-2 {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
        }
        @media (min-width: 768px) {
            .dash-grid-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
            }
        }
        .dash-grid-3 {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
            margin-top: 14px;
        }
        @media (min-width: 1024px) {
            .dash-grid-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 14px;
            }
        }
        .dash-kpi-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }
        .dash-kpi-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            margin-top: 4px;
            flex-shrink: 0;
            transition: box-shadow 0.2s ease, filter 0.2s ease;
        }
        .dash-card:hover .dash-kpi-dot {
            filter: brightness(1.12);
            box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.18);
        }
        .dash-kpi-val {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 0.01em;
            color: #14532d;
            font-variant-numeric: tabular-nums;
            margin-top: 12px;
            line-height: 1.05;
            transition: color 0.18s ease;
        }
        .dash-card:hover .dash-kpi-val {
            color: #15803d;
        }
        .dash-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 4px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            font-variant-numeric: tabular-nums;
            transition: filter 0.16s ease, box-shadow 0.16s ease;
        }
        .dash-badge:hover {
            filter: brightness(0.97);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }
        .dash-badge-avail {
            background-color: #dcfce7;
            color: #14532d;
            border: 1.5px solid #16a34a;
        }
        .dash-badge-used {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1.5px solid #dc2626;
        }
        .dash-lane {
            background-color: #f8fafc;
            border: 1.5px solid #64748b;
            border-radius: 4px;
            padding: 10px 12px;
            transition: background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .dash-lane:hover {
            background-color: #f0fdf4;
            border-color: #15803d;
            box-shadow: 0 6px 16px rgba(20, 83, 45, 0.14), 0 0 0 1px rgba(21, 128, 61, 0.25);
        }
        .dash-bar-track {
            height: 6px;
            width: 100%;
            background-color: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin-top: 7px;
        }
        .dash-bar-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.35s ease, filter 0.2s ease;
        }
        .dash-lane:hover .dash-bar-fill {
            filter: brightness(1.08);
        }

        /* Loading overlay */
        .dash-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(2px);
            opacity: 1;
            visibility: visible;
            transition: opacity 0.28s ease, visibility 0.28s ease;
        }
        .dash-loader.is-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .dash-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #dcfce7;
            border-top-color: #15803d;
            border-radius: 9999px;
            animation: dashSpin 0.75s linear infinite;
        }
        @keyframes dashSpin { to { transform: rotate(360deg); } }
    </style>

    <div id="dashboardLoader" class="dash-loader" aria-live="polite">
        <div style="display:flex;flex-direction:column;align-items:center;gap:9px;">
            <div class="dash-spinner"></div>
            <span style="font-size:11px;font-weight:800;letter-spacing:0.1em;color:#14532d;text-transform:uppercase;">
                LOADING DASHBOARD...
            </span>
        </div>
    </div>

    <div class="dash-shell uppercase">
        <div class="dash-wrap">
            <!-- HEADER (CLEAR CTA ABOVE THE FOLD) -->
            <div class="dash-topbar">
                <div style="display:flex;align-items:center;gap:8px;">
                    <span style="width:10px;height:10px;border-radius:999px;background:#14532d;display:inline-block;"></span>
                    <h1 style="font-size:14px;font-weight:800;letter-spacing:0.06em;color:#14532d;margin:0;">
                        DASHBOARD OVERVIEW
                    </h1>
                </div>
                <div class="dash-actions">
                    <span class="dash-btn dash-date-pill">
                        {{ strtoupper($todayLabel) }}
                    </span>
                    <button type="button" id="refreshDashboardBtn" class="dash-btn">
                        REFRESH
                    </button>
                    <button type="button" id="exportDashboardCsvBtn" class="dash-btn dash-btn-primary">
                        EXPORT CSV
                    </button>
                </div>
            </div>

            <!-- TOP 2x2 KPI CARDS -->
            <div class="dash-grid-2">
                @foreach ($summaryCards as $card)
                    @php
                        $denom = max(1, $card['available'] + $card['used']);
                        $availPct = round(($card['available'] / $denom) * 100, 1);
                    @endphp
                    <div class="dash-card">
                        <div class="dash-kpi-top">
                            <div>
                                <div style="font-size:13px;font-weight:800;letter-spacing:0.05em;color:#14532d;">
                                    {{ $card['title'] }}
                                </div>
                                <div style="font-size:10px;font-weight:800;letter-spacing:0.08em;color:#475569;margin-top:2px;">
                                    {{ $card['subtitle'] }}
                                </div>
                            </div>
                            <span class="dash-kpi-dot" style="background:{{ $card['accent'] }};"></span>
                        </div>

                        <div class="dash-kpi-val">{{ number_format($card['value']) }}</div>

                        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:12px;">
                            @if ($card['key'] === 'today')
                                <span class="dash-badge dash-badge-avail">
                                    {{ $availPct }}% AVAILABLE
                                </span>
                                <span style="font-size:11px;font-weight:800;color:#0f172a;">
                                    {{ number_format($totalAllCoc) }} TOTAL COC
                                </span>
                            @else
                                <span class="dash-badge dash-badge-avail">
                                    {{ number_format($card['available']) }} AVAILABLE
                                </span>
                                <span class="dash-badge dash-badge-used">
                                    {{ number_format($card['used']) }} USED
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- BOTTOM 3 GROUPED LANE CARDS -->
            <div class="dash-grid-3">
                @foreach ($groups as $grp)
                    <div class="dash-card">
                        <div style="margin-bottom:10px;padding-bottom:8px;border-bottom:1.5px solid #cbd5e1;">
                            <div style="font-size:13px;font-weight:800;letter-spacing:0.05em;color:#14532d;">
                                {{ $grp['title'] }}
                            </div>
                            <div style="font-size:10px;font-weight:800;letter-spacing:0.07em;color:#475569;margin-top:2px;">
                                {{ $grp['subtitle'] }}
                            </div>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:8px;">
                            @foreach ($classes as $cls)
                                @php
                                    $avail = (int) ($grp['map'][$cls]['available'] ?? 0);
                                    $used  = (int) ($grp['map'][$cls]['used'] ?? 0);
                                    $tot   = $avail + $used;
                                    $pct   = $tot > 0 ? round(($avail / $tot) * 100) : 0;
                                @endphp
                                <div class="dash-lane">
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                        <span style="font-size:12px;font-weight:800;letter-spacing:0.04em;color:#14532d;">
                                            <span style="color:#16a34a;margin-right:4px;">●</span>{{ $cls }}
                                        </span>
                                        <span style="font-size:13px;font-weight:800;color:#0f172a;font-variant-numeric:tabular-nums;">
                                            {{ number_format($tot) }}
                                        </span>
                                    </div>
                                    <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:800;margin-top:4px;font-variant-numeric:tabular-nums;">
                                        <span style="color:#14532d;">AVAILABLE: {{ number_format($avail) }}</span>
                                        <span style="color:#991b1b;">USED: {{ number_format($used) }}</span>
                                    </div>
                                    <div class="dash-bar-track">
                                        <div class="dash-bar-fill" style="width:{{ $pct }}%;background:{{ $pct >= 30 ? '#16a34a' : '#dc2626' }};"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        (function () {
            const loader = document.getElementById('dashboardLoader');
            const startedAt = performance.now();
            const minVisibleMs = 350;
            let hideTimer = null;

            const showLoader = () => {
                if (!loader) return;
                clearTimeout(hideTimer);
                loader.classList.remove('is-hidden');
            };

            const hideLoader = () => {
                if (!loader) return;
                const elapsed = performance.now() - startedAt;
                const remaining = Math.max(0, minVisibleMs - elapsed);
                clearTimeout(hideTimer);
                hideTimer = setTimeout(() => {
                    loader.classList.add('is-hidden');
                }, remaining);
            };

            if (document.readyState === 'complete') {
                hideLoader();
            } else {
                window.addEventListener('load', hideLoader, { once: true });
                document.addEventListener('DOMContentLoaded', () => {
                    hideTimer = setTimeout(hideLoader, 900);
                }, { once: true });
            }

            setTimeout(() => loader && loader.classList.add('is-hidden'), 4000);

            window.addEventListener('pageshow', () => {
                if (loader) loader.classList.add('is-hidden');
            });
            window.addEventListener('beforeunload', showLoader);

            document.getElementById('refreshDashboardBtn')?.addEventListener('click', () => {
                showLoader();
                window.location.reload();
            });

            document.getElementById('exportDashboardCsvBtn')?.addEventListener('click', () => {
                const rows = [
                    ['Section', 'Class', 'Available', 'Used', 'Total'],
                    @foreach ($groups as $grp)
                        @foreach ($classes as $cls)
                            @php
                                $a = (int) ($grp['map'][$cls]['available'] ?? 0);
                                $u = (int) ($grp['map'][$cls]['used'] ?? 0);
                            @endphp
                            ['{{ $grp['title'] }}', '{{ $cls }}', '{{ $a }}', '{{ $u }}', '{{ $a + $u }}'],
                        @endforeach
                    @endforeach
                    ['Today', 'Transactions', '{{ $todayTxCount }}', '', '{{ $todayTxCount }}'],
                ];
                const csv = rows.map(r => r.map(v => `"${String(v).replaceAll('"', '""')}"`).join(',')).join('\n');
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'coc-dashboard-{{ now()->format("Y-m-d") }}.csv';
                a.click();
                URL.revokeObjectURL(url);
            });
        })();
    </script>
</x-app-layout>