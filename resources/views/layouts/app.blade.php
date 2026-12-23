<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="@yield('meta_description', 'COC inventory, class breakdown, and daily transaction overview.')">

        <title>@yield('title', (isset($title) && trim($title) !== '' ? $title . ' | ' : '') . config('app.name', 'Laravel'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body, button, input, select, textarea, th, td, label, span, p, h1, h2, h3, h4 {
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
                text-rendering: optimizeLegibility;
            }

            @keyframes portalSpin {
                to { transform: rotate(360deg); }
            }

            @keyframes portalCardLoad {
                0% {
                    opacity: 0;
                    transform: translateY(20px) scale(0.985);
                }
                100% {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }

            .portal-card-animate {
                opacity: 0;
                animation: portalCardLoad 1.15s cubic-bezier(0.16, 1, 0.3, 1) forwards;
                will-change: transform, opacity;
            }
        </style>
    </head>
    <body class="font-sans antialiased" style="background-color: #f8fafc; color: #0f172a;">
        <!-- Portal Loading Overlay (Light-Mode Card Style) -->
        <div id="portal-loading-overlay"
             class="fixed inset-0 flex items-center justify-center uppercase print:hidden"
             style="display: none; z-index: 9998; background-color: rgba(248, 250, 252, 0.78); backdrop-filter: blur(2px);">
            <div class="rounded-md flex flex-col items-center gap-3"
                 style="background-color: #ffffff; border: 2px solid #64748b; padding: 1.25rem 1.75rem; min-width: 240px; box-shadow: 0 12px 28px -8px rgba(15, 23, 42, 0.18);">
                <div class="w-7 h-7 rounded-full"
                     style="border: 3px solid #dcfce7; border-top-color: #15803d; animation: portalSpin 0.85s linear infinite;">
                </div>
                <span id="portal-loading-text"
                      class="text-xs font-extrabold tracking-wider"
                      style="color: #15803d;">
                    LOADING DATA...
                </span>
            </div>
        </div>

        <div class="min-h-screen" style="background-color: #f8fafc;">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="border-b" style="background-color: #ffffff; border-color: #cbd5e1;">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main id="portal-main-content">
                {{ $slot }}
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
        <script>
            window.setPortalLoading = function (isLoading, message = 'LOADING DATA...') {
                const overlay = document.getElementById('portal-loading-overlay');
                const textEl = document.getElementById('portal-loading-text');
                if (!overlay) return;

                if (textEl && message) {
                    textEl.textContent = String(message).toUpperCase();
                }
                overlay.style.display = isLoading ? 'flex' : 'none';
            };

            window.runWithPortalLoading = async function (asyncFn, message = 'LOADING DATA...') {
                window.setPortalLoading(true, message);
                try {
                    return await asyncFn();
                } finally {
                    window.setPortalLoading(false);
                }
            };

            function isInsideExcludedContainer(el) {
                if (!el) return true;
                if (
                    el.closest('#portal-loading-overlay') ||
                    el.closest('#logs-pagination') ||
                    el.closest('.custom-pagination-container') ||
                    el.closest('[role="dialog"]') ||
                    el.closest('[aria-modal="true"]') ||
                    el.closest('.modal')
                ) {
                    return true;
                }

                // I-exclude ang anumang fixed/z-50 modal overlay at mga elements sa loob nito
                let curr = el;
                while (curr && curr.nodeType === 1) {
                    const cls = typeof curr.className === 'string' ? curr.className : '';
                    const st = window.getComputedStyle ? window.getComputedStyle(curr) : null;
                    const isFixedOverlay =
                        st && st.position === 'fixed' && parseInt(st.zIndex || '0', 10) >= 20;
                    const hasModalClass =
                        /\b(fixed|z-50|z-40)\b/.test(cls) &&
                        (curr.hasAttribute('x-show') || /modal/i.test(cls) || /modal/i.test(curr.id || ''));

                    if (isFixedOverlay || hasModalClass) {
                        return true;
                    }
                    curr = curr.parentElement;
                }

                return false;
            }

            window.animatePortalCards = function () {
                const mainEl = document.getElementById('portal-main-content');
                if (!mainEl) return;

                const allRounded = Array.from(
                    mainEl.querySelectorAll('[data-portal-card], .portal-stagger > *, .rounded-md, .rounded-lg')
                ).filter(el => !isInsideExcludedContainer(el));

                // Hanapin ang mga leaf/inner cards (walang ibang card sa loob nila) para isa-isa ang pasok ng bawat inner card
                const leafCards = allRounded.filter(el => {
                    return !allRounded.some(other => other !== el && el.contains(other));
                });

                // Ilagay sa huli ang card na may "TODAY'S TRANSACTIONS" o "TODAY TRANSACTION"
                const regularCards = [];
                const todayCards = [];

                leafCards.forEach(card => {
                    const txt = (card.textContent || '').toUpperCase();
                    if (txt.includes("TODAY'S TRANSACTIONS") || txt.includes("TODAY TRANSACTIONS") || txt.includes("TODAY TRANSACTION")) {
                        todayCards.push(card);
                    } else {
                        regularCards.push(card);
                    }
                });

                const orderedCards = [...regularCards, ...todayCards];

                orderedCards.forEach((card, index) => {
                    card.classList.remove('portal-card-animate');
                    card.style.animationDelay = '0s';
                    void card.offsetWidth;
                    card.style.animationDelay = (index * 0.14) + 's';
                    card.classList.add('portal-card-animate');
                });
            };

            document.addEventListener('DOMContentLoaded', function () {
                window.animatePortalCards();
            });

            window.addEventListener('pageshow', function () {
                window.setPortalLoading(false);
                window.animatePortalCards();
            });
        </script>
    </body>
</html>