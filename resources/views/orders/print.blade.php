<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Printable transmittal sheet for Order #{{ $order->order_id }} — {{ strtoupper($order->agent_name) }}.">
    <title>Transmittal — Order #{{ $order->order_id }} ({{ strtoupper($order->agent_name) }}) | {{ config('app.name', 'COC Portal') }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 14px;
            background: #f1f5f9;
            font-family: "Times New Roman", Times, serif;
            color: #000000;
            font-size: 12.5px;
        }
        .toolbar {
            max-width: 820px;
            margin: 0 auto 12px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-family: Arial, sans-serif;
        }
        .btn {
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid #334155;
        }
        .btn-back { background: #ffffff; color: #1e293b; }
        .btn-print { background: #15803d; color: #ffffff; border-color: #14532d; }
        .sheet {
            max-width: 820px;
            margin: 0 auto 14px auto;
            background: #ffffff;
            border: 1.5px solid #000000;
        }
        table.form-grid {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        table.form-grid td, table.form-grid th {
            border: 1px solid #9ca3af;
            padding: 1.5px 5px;
            vertical-align: middle;
        }
        .company-hdr {
            text-align: center;
            font-weight: 700;
            line-height: 1.25;
            padding: 3px 6px !important;
            border-bottom: 1.5px solid #000000 !important;
        }
        .company-hdr .title-main { font-size: 14.5px; text-decoration: underline; }
        .company-hdr .title-sub { font-size: 12px; }
        .doc-title {
            text-align: center;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.12em;
            text-decoration: underline;
            padding: 2.5px 6px !important;
            border-bottom: 1px solid #000000 !important;
        }
        .note-bar {
            background-color: #000000 !important;
            color: #ffffff !important;
            text-align: center;
            font-weight: 700;
            font-size: 10.5px;
            line-height: 1.2;
            padding: 2.5px 6px !important;
            text-decoration: underline;
            border-bottom: 1.5px solid #000000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .meta-row td {
            font-weight: 700;
            font-size: 13px;
            border-bottom: 1.5px solid #000000 !important;
            padding: 3.5px 7px !important;
        }
        .col-hdr th {
            font-weight: 700;
            font-size: 12px;
            text-align: center;
            padding: 2px 5px !important;
            border-bottom: 1.5px solid #000000 !important;
        }
        .bold-val { font-weight: 700; font-size: 12px; line-height: 1.12; }
        .range-line { font-size: 12px; line-height: 1.12; }
        .blank-entry-row td {
            height: 12px;
            padding: 0 !important;
        }
        .footer-row td {
            font-weight: 700;
            font-size: 12px;
            border-top: 1.5px solid #000000 !important;
            padding: 3.5px 7px !important;
        }
        .spacer-row td {
            height: 14px;
            padding: 0 !important;
            border-left: 1px solid #9ca3af;
            border-right: 1px solid #9ca3af;
            border-top: none !important;
            border-bottom: none !important;
        }

        @page {
            size: letter portrait;
            margin: 0.3in;
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            body {
                background: #ffffff;
                padding: 0;
                font-size: 11.5px;
            }
            .toolbar { display: none !important; }
            .sheet {
                border: 1.5px solid #000000;
                max-width: 100%;
                margin: 0;
            }
            .sheet-next-page {
                page-break-before: always !important;
                break-before: page !important;
            }
            table.form-grid td, table.form-grid th {
                padding: 1px 4px;
            }
            .bold-val, .range-line {
                font-size: 11.5px;
                line-height: 1.1;
            }
            .note-bar {
                background-color: #000000 !important;
                color: #ffffff !important;
            }
        }
    </style>
</head>
<body>
    @php
        $branchLabel = strtoupper($order->agent_branch ?: $order->agent_name);
        $formattedDate = \Carbon\Carbon::parse($order->order_date)->format('F d, Y');
        $padSize = 50;
        $policyBoxSize = 500;
        $singlePageRowLimit = 44;
        $mainRows = [];
        $extraRows = [];

        $blankRow = [
            'coc_total'    => '',
            'coc_range'    => '',
            'policy_total' => '',
            'policy_range' => '',
            'is_blank'     => true,
        ];

        $splitRangeByStep = function ($startRaw, $endRaw, $step) {
            $startStr = trim((string) $startRaw);
            $endStr   = trim((string) $endRaw);
            $startNum = (int) $startStr;
            $endNum   = (int) $endStr;

            if ($startNum <= 0 || $endNum < $startNum) {
                return [$startStr . ($endStr !== '' ? ' - ' . $endStr : '')];
            }

            $padWidth = strlen($startStr);
            $chunks = [];

            for ($curStart = $startNum; $curStart <= $endNum; $curStart += $step) {
                $curEnd = min($curStart + $step - 1, $endNum);
                $fmtStart = $padWidth > 1 ? str_pad((string) $curStart, $padWidth, '0', STR_PAD_LEFT) : (string) $curStart;
                $fmtEnd   = $padWidth > 1 ? str_pad((string) $curEnd, $padWidth, '0', STR_PAD_LEFT) : (string) $curEnd;
                $chunks[] = $fmtStart . ' - ' . $fmtEnd;
            }

            return $chunks;
        };

        $splitIntoTwoColumns = function (array $lines) {
            $total = count($lines);
            if ($total === 0) {
                return [[], []];
            }
            $half = (int) ceil($total / 2);
            return [
                array_slice($lines, 0, $half),
                array_slice($lines, $half),
            ];
        };

        $formatPolicyItems = function (array $items) use ($policyBoxSize, $padSize, $splitRangeByStep) {
            $normalized = [];
            foreach ($items as $it) {
                $sStr = trim((string) ($it->start_no ?? ''));
                $eStr = trim((string) ($it->end_no ?? ''));
                $s = (int) $sStr;
                $e = (int) $eStr;
                $w = strlen($sStr);
                if ($s > 0 && $e >= $s) {
                    $normalized[] = ['start' => $s, 'end' => $e, 'width' => $w];
                }
            }

            if (empty($normalized)) {
                return [];
            }

            usort($normalized, fn($a, $b) => $a['start'] <=> $b['start']);

            $merged = [$normalized[0]];
            for ($i = 1; $i < count($normalized); $i++) {
                $prevIdx = count($merged) - 1;
                $curr = $normalized[$i];
                if ($curr['start'] <= $merged[$prevIdx]['end'] + 1) {
                    $merged[$prevIdx]['end'] = max($merged[$prevIdx]['end'], $curr['end']);
                    $merged[$prevIdx]['width'] = max($merged[$prevIdx]['width'], $curr['width']);
                } else {
                    $merged[] = $curr;
                }
            }

            $lines = [];
            foreach ($merged as $m) {
                $fmtStart = $m['width'] > 1 ? str_pad((string) $m['start'], $m['width'], '0', STR_PAD_LEFT) : (string) $m['start'];
                $fmtEnd   = $m['width'] > 1 ? str_pad((string) $m['end'], $m['width'], '0', STR_PAD_LEFT) : (string) $m['end'];
                $qty = $m['end'] - $m['start'] + 1;

                if ($qty >= $policyBoxSize) {
                    foreach ($splitRangeByStep($fmtStart, $fmtEnd, $policyBoxSize) as $boxChunk) {
                        $lines[] = $boxChunk;
                    }
                } else {
                    foreach ($splitRangeByStep($fmtStart, $fmtEnd, $padSize) as $chunk) {
                        $lines[] = $chunk;
                    }
                }
            }

            return $lines;
        };

        foreach ($vehicleGroups as $grp) {
            $cocLines = [];
            foreach (($grp['coc_items'] ?? []) as $cItem) {
                foreach ($splitRangeByStep($cItem->start_no, $cItem->end_no, $padSize) as $chunkStr) {
                    $cocLines[] = $chunkStr;
                }
            }

            $polLines = $formatPolicyItems($grp['policy_items'] ?? []);
            $maxLines = max(count($cocLines), count($polLines), 1);

            for ($i = 0; $i < $maxLines; $i++) {
                $mainRows[] = [
                    'coc_total'    => ($i === 0 && $grp['coc_total'] > 0)
                        ? $grp['coc_total'] . ' ' . $grp['vehicle_type'] . ($grp['class'] ? ' (' . $grp['class'] . ')' : '')
                        : '',
                    'coc_range'    => $cocLines[$i] ?? '',
                    'policy_total' => ($i === 0 && $grp['policy_total'] > 0)
                        ? $grp['policy_total'] . ' ' . $grp['vehicle_type'] . ($grp['class'] ? ' (' . $grp['class'] . ')' : '')
                        : '',
                    'policy_range' => $polLines[$i] ?? '',
                    'is_blank'     => false,
                ];
            }

            $mainRows[] = $blankRow;
        }

        $hasOr = ($orTotal > 0 || count($orItems ?? []) > 0);
        if ($hasOr) {
            $orLines = [];
            foreach (($orItems ?? []) as $orItem) {
                foreach ($splitRangeByStep($orItem->start_no, $orItem->end_no, $padSize) as $chunkStr) {
                    $orLines[] = $chunkStr;
                }
            }

            [$orLeft, $orRight] = $splitIntoTwoColumns($orLines);
            $orRowCount = max(count($orLeft), count($orRight), 1);

            for ($idx = 0; $idx < $orRowCount; $idx++) {
                $extraRows[] = [
                    'coc_total'    => $idx === 0 ? ($orTotal . ' OR') : '',
                    'coc_range'    => $orLeft[$idx] ?? '',
                    'policy_total' => '',
                    'policy_range' => $orRight[$idx] ?? '',
                    'is_blank'     => false,
                ];
            }

            $extraRows[] = $blankRow;
        }

        $hasPlastic = ((int) $order->plastic_qty > 0);
        if ($hasPlastic) {
            $extraRows[] = [
                'coc_total'    => ((int) $order->plastic_qty) . ' PLASTIC',
                'coc_range'    => '',
                'policy_total' => '',
                'policy_range' => '',
                'is_blank'     => false,
            ];
            $extraRows[] = $blankRow;
        }

        $hasExtra = count($extraRows) > 0;
        $moveExtraToNextPage = $hasExtra && ((count($mainRows) + count($extraRows)) > $singlePageRowLimit);

        if ($hasExtra && !$moveExtraToNextPage) {
            foreach ($extraRows as $er) {
                $mainRows[] = $er;
            }
        }
    @endphp

    <div class="toolbar">
        <a href="{{ route('orders.index') }}" class="btn btn-back">&larr; BACK TO ORDERS</a>
        <button type="button" onclick="window.print()" class="btn btn-print">PRINT TRANSMITTAL</button>
    </div>

    <div class="sheet">
        <table class="form-grid">
            <colgroup>
                <col style="width: 16%;">
                <col style="width: 36%;">
                <col style="width: 16%;">
                <col style="width: 32%;">
            </colgroup>
            <tr>
                <td colspan="4" class="company-hdr">
                    <div class="title-main">ALPHA INSURANCE &amp; SURETY CO., INC.</div>
                    <div class="title-sub">Alpha Insurance Centre</div>
                    <div class="title-sub">1025 San Marcelino Street, Ermita, Manila</div>
                    <div class="title-sub">Tel No. 525-1301 Fax No. 522-6131 / 404-0320</div>
                </td>
            </tr>
            <tr>
                <td colspan="4" class="doc-title">Transmittal of Office Forms &amp; Supplies</td>
            </tr>
            <tr>
                <td colspan="4" class="note-bar">
                    NOTE: Please Double check the Series Quantity and Description of the Transmittal versus to the<br>
                    received item and Fax to H.O.
                </td>
            </tr>
            <tr class="meta-row">
                <td colspan="2">BRANCH: {{ $branchLabel }}</td>
                <td colspan="2" style="text-align: right;">DATE: {{ $formattedDate }}</td>
            </tr>
            <tr class="col-hdr">
                <th>TOTAL</th>
                <th>COC</th>
                <th>TOTAL</th>
                <th>POLICY</th>
            </tr>

            @foreach ($mainRows as $r)
                <tr class="{{ !empty($r['is_blank']) ? 'blank-entry-row' : '' }}">
                    <td class="bold-val" style="text-align: center;">{{ $r['coc_total'] }}</td>
                    <td class="range-line" style="text-align: center;">{{ $r['coc_range'] }}</td>
                    <td class="bold-val" style="text-align: center;">{{ $r['policy_total'] }}</td>
                    <td class="range-line" style="text-align: center;">{{ $r['policy_range'] }}</td>
                </tr>
            @endforeach

            @if (!$moveExtraToNextPage)
                <tr class="spacer-row">
                    <td colspan="4"></td>
                </tr>
                <tr class="footer-row">
                    <td colspan="2">RECEIVED BY: {{ strtoupper($order->agent_name) }}</td>
                    <td colspan="2"></td>
                </tr>
                <tr class="footer-row">
                    <td colspan="2">COUNTER CHECK BY:</td>
                    <td colspan="2">RELEASED BY: TERESITA E. SARREAL</td>
                </tr>
            @endif
        </table>
    </div>

    @if ($moveExtraToNextPage)
        <div class="sheet sheet-next-page">
            <table class="form-grid">
                <colgroup>
                    <col style="width: 16%;">
                    <col style="width: 36%;">
                    <col style="width: 16%;">
                    <col style="width: 32%;">
                </colgroup>

                @foreach ($extraRows as $r)
                    <tr class="{{ !empty($r['is_blank']) ? 'blank-entry-row' : '' }}">
                        <td class="bold-val" style="text-align: center;">{{ $r['coc_total'] }}</td>
                        <td class="range-line" style="text-align: center;">{{ $r['coc_range'] }}</td>
                        <td class="bold-val" style="text-align: center;">{{ $r['policy_total'] }}</td>
                        <td class="range-line" style="text-align: center;">{{ $r['policy_range'] }}</td>
                    </tr>
                @endforeach

                <tr class="spacer-row">
                    <td colspan="4"></td>
                </tr>

                <tr class="footer-row">
                    <td colspan="2">RECEIVED BY: {{ strtoupper($order->agent_name) }}</td>
                    <td colspan="2"></td>
                </tr>
                <tr class="footer-row">
                    <td colspan="2">COUNTER CHECK BY:</td>
                    <td colspan="2">RELEASED BY: TERESITA E. SARREAL</td>
                </tr>
            </table>
        </div>
    @endif
</body>
</html>