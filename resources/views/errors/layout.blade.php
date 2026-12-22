<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code', 'Error') — @yield('title', 'Application Error') | {{ config('app.name', 'COC System') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background-color: #f8fafc;
            color: #0f172a;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }
        .err-card {
            width: 100%;
            max-width: 660px;
            background-color: #ffffff;
            border: 2px solid #475569;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        }
        .err-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 18px;
            background-color: #f1f5f9;
            border-bottom: 2px solid #475569;
        }
        .err-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #14532d;
        }
        .err-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background-color: #15803d;
            display: inline-block;
        }
        .err-pill {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            border-radius: 4px;
            padding: 2px 8px;
            border: 1.5px solid #dc2626;
            color: #991b1b;
            background-color: #fee2e2;
        }
        .err-pill--warn {
            border-color: #475569;
            color: #0f172a;
            background-color: #e2e8f0;
        }
        .err-pill--info {
            border-color: #15803d;
            color: #14532d;
            background-color: #dcfce7;
        }
        .err-body {
            padding: 26px 24px;
        }
        .err-code {
            font-size: 56px;
            font-weight: 900;
            line-height: 1;
            letter-spacing: -0.02em;
            color: #14532d;
            font-variant-numeric: tabular-nums;
        }
        .err-title {
            margin: 10px 0 6px;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #0f172a;
        }
        .err-desc {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            color: #475569;
        }
        .err-path-box {
            margin-top: 16px;
            padding: 10px 12px;
            background-color: #f8fafc;
            border: 1.5px solid #64748b;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 800;
            color: #0f172a;
            word-break: break-all;
        }
        .err-path-label {
            color: #14532d;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-right: 6px;
        }
        .err-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }
        .err-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 15px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            border: 1.5px solid #475569;
            background-color: #ffffff;
            color: #0f172a;
            transition: background-color 0.16s ease, border-color 0.16s ease;
        }
        .err-btn:hover {
            background-color: #f0fdf4;
            border-color: #15803d;
            color: #14532d;
        }
        .err-btn-primary {
            background-color: #15803d;
            border-color: #14532d;
            color: #ffffff;
        }
        .err-btn-primary:hover {
            background-color: #166534;
            border-color: #14532d;
            color: #ffffff;
        }
        .err-footer {
            padding: 10px 24px;
            background-color: #f1f5f9;
            border-top: 1.5px solid #cbd5e1;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #475569;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
    </style>
</head>
<body>
    <div class="err-card">
        <div class="err-header">
            <div class="err-brand">
                <span class="err-dot"></span>
                <span>{{ config('app.name', 'COC SYSTEM') }}</span>
            </div>
            <span class="err-pill @yield('pill_class', '')">HTTP @yield('code', 'ERROR')</span>
        </div>

        <div class="err-body">
            <div class="err-code">@yield('code', '500')</div>
            <h1 class="err-title">@yield('title', 'Application Error')</h1>
            <p class="err-desc">@yield('message', 'May nangyaring hindi inaasahang error.')</p>

            <div class="err-path-box">
                <span class="err-path-label">Requested URL:</span>
                <code>{{ request()->fullUrl() }}</code>
            </div>

            <div class="err-actions">
                @yield('actions')

                @if (Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}" class="err-btn err-btn-primary">Dashboard</a>
                @else
                    <a href="{{ url('/') }}" class="err-btn err-btn-primary">Home</a>
                @endif

                @if (Route::has('transaction-logs.index'))
                    <a href="{{ route('transaction-logs.index') }}" class="err-btn">Transaction Logs</a>
                @endif
            </div>
        </div>

        <div class="err-footer">
            <span>Error Code: @yield('slug', 'APP_ERROR')</span>
            <span>{{ now()->format('M d, Y · H:i') }}</span>
        </div>
    </div>
</body>
</html>