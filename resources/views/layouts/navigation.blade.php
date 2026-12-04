<nav x-data="{ open: false }"
     class="bg-white border-b border-gray-200 uppercase w-full sticky top-0 z-40 print:hidden"
     style="position: sticky; top: 0; z-index: 40; background-color: #ffffff; border-bottom: 1.5px solid #e5e7eb; width: 100%;">
    <!-- Primary Navigation Menu -->
    <div class="w-full" style="width: 100%; padding-left: 1.5rem; padding-right: 1.5rem;">
        <div class="flex justify-between items-center w-full" style="height: 4.5rem;">

            <!-- LEFT SIDE: LOGO + NAVIGATION LINKS -->
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center" style="padding-right: 0.75rem;">
                    <a href="{{ auth()->user()->can('admin') ? route('dashboard') : route('ctpl.issuance') }}" class="flex items-center">
                        <img src="{{ asset('logo.png') }}" alt="ALPHA Logo" class="h-9 w-auto">
                    </a>
                </div>

                <!-- Navigation Links (Desktop View) -->
                <div class="hidden sm:flex sm:items-center" style="gap: 1rem; margin-left: 2rem;">
                    @php
                        $isDashboard = request()->routeIs('dashboard');
                        $isCoc       = request()->routeIs('coc.index');
                        $isOrders    = request()->routeIs('orders.*');
                        $isIssuance  = request()->routeIs('ctpl.issuance');
                        $isLogs      = request()->routeIs('ctpl.logs') || request()->routeIs('ctpl.show') || request()->is('ctpl-issuance/*/result');
                    @endphp

                    @can('admin')
                        <a href="{{ route('dashboard') }}"
                           style="padding: 0.55rem 1.05rem; border-radius: 0.375rem; font-size: 0.75rem; letter-spacing: 0.06em; {{ $isDashboard ? 'background-color: #15803d; color: #ffffff; font-weight: 700;' : 'background-color: transparent; color: #166534; font-weight: 600;' }}"
                           class="transition duration-150 whitespace-nowrap">
                            {{ __('DASHBOARD') }}
                        </a>

                        <a href="{{ route('coc.index') }}"
                           style="padding: 0.55rem 1.05rem; border-radius: 0.375rem; font-size: 0.75rem; letter-spacing: 0.06em; {{ $isCoc ? 'background-color: #15803d; color: #ffffff; font-weight: 700;' : 'background-color: transparent; color: #166534; font-weight: 600;' }}"
                           class="transition duration-150 whitespace-nowrap">
                            {{ __('COC MANAGEMENT') }}
                        </a>

                        <a href="{{ route('orders.index') }}"
                           style="padding: 0.55rem 1.05rem; border-radius: 0.375rem; font-size: 0.75rem; letter-spacing: 0.06em; {{ $isOrders ? 'background-color: #15803d; color: #ffffff; font-weight: 700;' : 'background-color: transparent; color: #166534; font-weight: 600;' }}"
                           class="transition duration-150 whitespace-nowrap">
                            {{ __('ORDERS') }}
                        </a>
                    @endcan

                    <a href="{{ route('ctpl.issuance') }}"
                       style="padding: 0.55rem 1.05rem; border-radius: 0.375rem; font-size: 0.75rem; letter-spacing: 0.06em; {{ $isIssuance ? 'background-color: #15803d; color: #ffffff; font-weight: 700;' : 'background-color: transparent; color: #166534; font-weight: 600;' }}"
                       class="transition duration-150 whitespace-nowrap">
                        {{ __('CTPL ISSUANCE') }}
                    </a>

                    <a href="{{ route('ctpl.logs') }}"
                       style="padding: 0.55rem 1.05rem; border-radius: 0.375rem; font-size: 0.75rem; letter-spacing: 0.06em; {{ $isLogs ? 'background-color: #15803d; color: #ffffff; font-weight: 700;' : 'background-color: transparent; color: #166534; font-weight: 600;' }}"
                       class="transition duration-150 whitespace-nowrap">
                        {{ __('TRANSACTION LOGS') }}
                    </a>
                </div>
            </div>

            <!-- RIGHT SIDE: PROFILE DROPDOWN -->
            <div class="hidden sm:flex sm:items-center ml-auto">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button style="padding: 0.5rem 1rem; background-color: #f0fdf4; color: #15803d; border: 1.5px solid #86efac; border-radius: 0.375rem;"
                                class="inline-flex items-center gap-2 text-xs font-bold tracking-wider uppercase whitespace-nowrap focus:outline-none transition ease-in-out duration-150">
                            <div>{{ strtoupper(Auth::user()->name) }}</div>

                            <svg class="fill-current h-4 w-4" style="color: #15803d;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('PROFILE') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('LOG OUT') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Button (Mobile Toggle) -->
            <div class="flex items-center sm:hidden ml-auto">
                <button @click="open = ! open" style="color: #15803d;" class="inline-flex items-center justify-center p-2 rounded focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile View) -->
    <div :class="{'block': open, 'hidden': ! open}"
         class="hidden sm:hidden border-t border-gray-200 w-full"
         style="background-color: #ffffff;">

        <!-- Mobile View Navigation Links -->
        <div class="pt-3 pb-3 border-b border-gray-200 px-4" style="display: flex; flex-direction: column; gap: 0.5rem;">
            @can('admin')
                <a href="{{ route('dashboard') }}"
                   style="padding: 0.55rem 0.85rem; border-radius: 0.375rem; {{ $isDashboard ? 'background-color: #15803d; color: #ffffff; font-weight: 700;' : 'color: #166534; font-weight: 600;' }}"
                   class="block text-xs tracking-wider">
                    {{ __('DASHBOARD') }}
                </a>
                <a href="{{ route('coc.index') }}"
                   style="padding: 0.55rem 0.85rem; border-radius: 0.375rem; {{ $isCoc ? 'background-color: #15803d; color: #ffffff; font-weight: 700;' : 'color: #166534; font-weight: 600;' }}"
                   class="block text-xs tracking-wider">
                    {{ __('COC MANAGEMENT') }}
                </a>
                <a href="{{ route('orders.index') }}"
                   style="padding: 0.55rem 0.85rem; border-radius: 0.375rem; {{ $isOrders ? 'background-color: #15803d; color: #ffffff; font-weight: 700;' : 'color: #166534; font-weight: 600;' }}"
                   class="block text-xs tracking-wider">
                    {{ __('ORDERS') }}
                </a>
            @endcan

            <a href="{{ route('ctpl.issuance') }}"
               style="padding: 0.55rem 0.85rem; border-radius: 0.375rem; {{ $isIssuance ? 'background-color: #15803d; color: #ffffff; font-weight: 700;' : 'color: #166534; font-weight: 600;' }}"
               class="block text-xs tracking-wider">
                {{ __('CTPL ISSUANCE') }}
            </a>
            <a href="{{ route('ctpl.logs') }}"
               style="padding: 0.55rem 0.85rem; border-radius: 0.375rem; {{ $isLogs ? 'background-color: #15803d; color: #ffffff; font-weight: 700;' : 'color: #166534; font-weight: 600;' }}"
               class="block text-xs tracking-wider">
                {{ __('TRANSACTION LOGS') }}
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-4">
            <div class="px-4 mb-3">
                <div class="font-bold text-sm" style="color: #15803d;">{{ strtoupper(Auth::user()->name) }}</div>
                <div class="font-medium text-xs" style="color: #6b7280;">{{ strtoupper(Auth::user()->email) }}</div>
            </div>

            <div class="px-4" style="display: flex; flex-direction: column; gap: 0.35rem;">
                <a href="{{ route('profile.edit') }}"
                   style="color: #166534; padding: 0.45rem 0.75rem;"
                   class="block rounded text-xs font-semibold">
                    {{ __('PROFILE') }}
                </a>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); this.closest('form').submit();"
                       style="color: #166534; padding: 0.45rem 0.75rem;"
                       class="block rounded text-xs font-semibold">
                        {{ __('LOG OUT') }}
                    </a>
                </form>
            </div>
        </div>
    </div>
</nav>