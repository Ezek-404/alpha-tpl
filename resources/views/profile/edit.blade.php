@section('title', 'Account Profile | ' . config('app.name', 'COC Portal'))
@section('meta_description', 'Manage your account profile information, password, and account deletion settings.')

<x-app-layout>
    <style>
        html, body {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        html::-webkit-scrollbar, body::-webkit-scrollbar {
            display: none;
        }

        /* Light-mode overrides para sa Breeze profile partials */
        #profile-page-root header h2 {
            color: #15803d !important;
            font-size: 0.85rem !important;
            font-weight: 800 !important;
            letter-spacing: 0.06em !important;
            text-transform: uppercase !important;
            line-height: 1.3 !important;
        }

        #profile-page-root header p,
        #profile-page-root p {
            color: #475569 !important;
            font-size: 0.72rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.03em !important;
            text-transform: uppercase !important;
        }

        #profile-page-root label {
            color: #334155 !important;
            font-size: 0.6875rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.05em !important;
            text-transform: uppercase !important;
            margin-bottom: 0.35rem !important;
        }

        #profile-page-root input[type="text"],
        #profile-page-root input[type="email"],
        #profile-page-root input[type="password"] {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border: 1.5px solid #64748b !important;
            border-radius: 0.375rem !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.04em !important;
            padding: 0.55rem 0.75rem !important;
            box-shadow: none !important;
        }

        #profile-page-root input[type="text"]:focus,
        #profile-page-root input[type="email"]:focus,
        #profile-page-root input[type="password"]:focus {
            border-color: #15803d !important;
            outline: none !important;
            box-shadow: 0 0 0 2px rgba(21, 128, 61, 0.15) !important;
        }

        #profile-page-root form button[type="submit"] {
            background-color: #15803d !important;
            color: #ffffff !important;
            border: 1.5px solid #14532d !important;
            border-radius: 0.375rem !important;
            font-size: 0.75rem !important;
            font-weight: 800 !important;
            letter-spacing: 0.06em !important;
            text-transform: uppercase !important;
            padding: 0.55rem 1.25rem !important;
            box-shadow: none !important;
        }

        #profile-page-root form button[type="submit"]:hover {
            background-color: #166534 !important;
        }

        /* Danger button override sa Delete Account card */
        #profile-delete-card header h2 {
            color: #b91c1c !important;
        }
        #profile-delete-card button[type="submit"],
        #profile-delete-card [x-data] > button {
            background-color: #dc2626 !important;
            border-color: #991b1b !important;
            color: #ffffff !important;
        }
        #profile-delete-card button[type="submit"]:hover,
        #profile-delete-card [x-data] > button:hover {
            background-color: #b91c1c !important;
        }
    </style>

    <div id="profile-page-root"
         class="min-h-screen w-full uppercase"
         style="background-color: #f8fafc; padding-top: 2rem; padding-bottom: 2.5rem; padding-left: 1.5rem; padding-right: 1.5rem; width: 100%;">
        <div class="w-full" style="width: 100%;">

            <!-- MAIN SINGLE-CARD CONTAINER -->
            <div class="rounded-md w-full overflow-hidden"
                 style="background-color: #ffffff; border: 2px solid #cbd5e1; width: 100%;">

                <!-- MAIN CARD HEADER -->
                <div class="flex flex-wrap items-center justify-between gap-4"
                     style="padding: 1.05rem 1.65rem; background-color: #f1f5f9; border-bottom: 2px solid #cbd5e1;">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background-color: #15803d;"></span>
                        <h1 class="text-sm font-extrabold tracking-wider uppercase" style="color: #15803d; line-height: 1.2;">
                            ACCOUNT PROFILE SETTINGS
                        </h1>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded uppercase tracking-wider"
                          style="background-color: #f0fdf4; color: #15803d; border: 1.5px solid #86efac;">
                        USER: {{ strtoupper(Auth::user()?->name ?? 'USER') }}
                    </span>
                </div>

                <!-- MAIN CARD BODY -->
                <div style="padding: 1.65rem; display: flex; flex-direction: column; gap: 1.5rem;">

                    <!-- Profile Information Card -->
                    @if(view()->exists('profile.partials.update-profile-information-form'))
                        <div class="rounded-md"
                             style="background-color: #ffffff; border: 2px solid #64748b; padding: 1.5rem;">
                            <div class="max-w-xl">
                                @include('profile.partials.update-profile-information-form')
                            </div>
                        </div>
                    @endif

                    <!-- Update Password Card -->
                    @if(view()->exists('profile.partials.update-password-form'))
                        <div class="rounded-md"
                             style="background-color: #ffffff; border: 2px solid #64748b; padding: 1.5rem;">
                            <div class="max-w-xl">
                                @include('profile.partials.update-password-form')
                            </div>
                        </div>
                    @endif

                    <!-- Delete User Card -->
                    @if(view()->exists('profile.partials.delete-user-form'))
                        <div id="profile-delete-card"
                             class="rounded-md"
                             style="background-color: #ffffff; border: 2px solid #64748b; padding: 1.5rem;">
                            <div class="max-w-xl">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                    @endif

                </div>

            </div>

        </div>
    </div>
</x-app-layout>