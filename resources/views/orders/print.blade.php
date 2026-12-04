<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRANSMITTAL - ORDER #{{ $order->order_id }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 16px;
            background: #f1f5f9;
            font-family: "Times New Roman", Times, serif;
            color: #000000;
            font-size: 13px;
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
            margin: 0 auto;
            background: #ffffff;
            border: 1.5px solid #000000;
        }
        table.form-grid {
            width: 100%;
            border-collapse: collapse;
        }
        table.form-grid td, table.form-grid th {
            border: 1px solid #9ca3af;
            padding: 3px 6px;
            vertical-align: middle;
        }
        .company-hdr {
            text-align: center;
            font-weight: 700;
            line-height: 1.35;
            border-bottom: 1.5px solid #000000 !important;
        }
        .company-hdr .title-main { font-size: 15px; text-decoration: underline; }
        .company-hdr .title-sub { font-size: 13px; }
        .doc-title {
            text-align: center;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.14em;
            text-decoration: underline;
            border-bottom: 1px solid #000000 !important;
        }
        .note-bar {
            background-color: #000000 !important;
            color: #ffffff !important;
            text-align: center;
            font-weight: 700;
            font-size: 11px;
            text-decoration: underline;
            border-bottom: 1.5px solid #000000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .meta-row td {
            font-weight: 700;
            font-size: 14px;
            border-bottom: 1.5px solid #000000 !important;
            padding: 5px 8px;
        }
        .col-hdr th {
            font-weight: 700;
            font-size: 13px;
            text-align: center;
            border-bottom: 1.5px solid #000000 !important;
        }
        .bold-val { font-weight: 700; }
        .range-line { font-size: 13px; line-height: 1.25; }
        .blank-entry-row td {
            height: 22px;
        }
        .footer-row td {
            font-weight: 700;
            font-size: 13px;
            border-top: 1.5px solid #000000 !important;
            padding: 5px 8px;
        }
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            body { background: #ffffff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { border: 1.5px solid #000000; max-width: 100%; }
            .note-bar {
                background-color: #000000 !important;
                color: #ffffff !important;
            }
        }
        .spacer-row td {
            height: 28px;
            border-left: 1px solid #9ca3af;
            border-right: 1px solid #9ca3af;
            border-top: none !important;
            border-bottom: none !important;
        }
    </style>
</head>
<body>
    @php
        $branchLabel = strtoupper($order->agent_branch ?: $order->agent_name);
        $formattedDate = \Carbon\Carbon::parse($order->order_date)->format('F d, Y');
        $padSize = 50;
        $dataRows = [];

        $blankRow = [
            'coc_total'    => '',
            'coc_range'    => '',
            'policy_total' => '',
            'policy_range' => '',
            'is_blank'     => true,
        ];

        $splitRangeByPad = function ($startRaw, $endRaw) use ($padSize) {
            $startStr = trim((string) $startRaw);
            $endStr   = trim((string) $endRaw);
            $startNum = (int) $startStr;
            $endNum   = (int) $endStr;

            if ($startNum <= 0 || $endNum < $startNum) {
                return [$startStr . ($endStr !== '' ? ' - ' . $endStr : '')];
            }

            $padWidth = strlen($startStr);
            $chunks = [];

            for ($curStart = $startNum; $curStart <= $endNum; $curStart += $padSize) {
                $curEnd = min($curStart + $padSize - 1, $endNum);
                $fmtStart = $padWidth > 1 ? str_pad((string) $curStart, $padWidth, '0', STR_PAD_LEFT) : (string) $curStart;
                $fmtEnd   = $padWidth > 1 ? str_pad((string) $curEnd, $padWidth, '0', STR_PAD_LEFT) : (string) $curEnd;
                $chunks[] = $fmtStart . ' - ' . $fmtEnd;
            }

            return $chunks;
        };

        foreach ($vehicleGroups as $grp) {
            $cocLines = [];
            foreach (($grp['coc_items'] ?? []) as $cItem) {
                foreach ($splitRangeByPad($cItem->start_no, $cItem->end_no) as $chunkStr) {
                    $cocLines[] = $chunkStr;
                }
            }

            $polLines = [];
            foreach (($grp['policy_items'] ?? []) as $pItem) {
                foreach ($splitRangeByPad($pItem->start_no, $pItem->end_no) as $chunkStr) {
                    $polLines[] = $chunkStr;
                }
            }

            $maxLines = max(count($cocLines), count($polLines), 1);

            for ($i = 0; $i < $maxLines; $i++) {
                $dataRows[] = [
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

            $dataRows[] = $blankRow;
        }

        if ($orTotal > 0 || count($orItems) > 0) {
            $orLines = [];
            foreach (($orItems ?? []) as $orItem) {
                foreach ($splitRangeByPad($orItem->start_no, $orItem->end_no) as $chunkStr) {
                    $orLines[] = $chunkStr;
                }
            }

            $orRowCount = max(count($orLines), 1);
            for ($idx = 0; $idx < $orRowCount; $idx++) {
                $dataRows[] = [
                    'coc_total'    => $idx === 0 ? ($orTotal . ' OR') : '',
                    'coc_range'    => $orLines[$idx] ?? '',
                    'policy_total' => '',
                    'policy_range' => '',
                    'is_blank'     => false,
                ];
            }

            $dataRows[] = $blankRow;
        }

        if ((int) $order->plastic_qty > 0) {
            $dataRows[] = [
                'coc_total'    => ((int) $order->plastic_qty) . ' PLASTIC',
                'coc_range'    => '',
                'policy_total' => '',
                'policy_range' => '',
                'is_blank'     => false,
            ];

            $dataRows[] = $blankRow;
        }
    @endphp

    <div class="toolbar">
        <a href="{{ route('orders.index') }}" class="btn btn-back">&larr; BACK TO ORDERS</a>
        <button type="button" onclick="window.print()" class="btn btn-print">PRINT TRANSMITTAL</button>
    </div>

    <div class="sheet">
        <table class="form-grid">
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
                <td colspan="2" style="width: 52%;">BRANCH: {{ $branchLabel }}</td>
                <td colspan="2" style="width: 48%; text-align: right;">DATE: {{ $formattedDate }}</td>
            </tr>
            <tr class="col-hdr">
                <th style="width: 16%;">TOTAL</th>
                <th style="width: 36%;">COC</th>
                <th style="width: 16%;">TOTAL</th>
                <th style="width: 32%;">POLICY</th>
            </tr>

            @foreach ($dataRows as $r)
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
</body>
</html>