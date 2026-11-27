<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - SIGN IN</title>

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html, body {
            scrollbar-width: none;
            -ms-overflow-style: none;
            background-color: #f8fafc;
        }
        html::-webkit-scrollbar, body::-webkit-scrollbar {
            display: none;
        }
        input::placeholder {
            color: #94a3b8;
            opacity: 1;
        }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #ffffff inset !important;
            -webkit-text-fill-color: #0f172a !important;
            caret-color: #0f172a !important;
            font-weight: 700 !important;
        }
        .login-field-bold {
            font-weight: 700 !important;
        }
    </style>
</head>
<body class="antialiased uppercase overflow-hidden" style="background-color: #f8fafc; color: #0f172a; margin: 0;">
    <!-- Main wrapper -->
    <div style="height: 100vh; width: 100vw; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 0 1rem; box-sizing: border-box;">

        <!-- LOGO -->
        <div style="margin-bottom: 0.65rem;">
            <img src="{{ asset('logo.png') }}" alt="ALPHA Logo" style="height: 3.5rem; width: auto; display: block;">
        </div>

        <!-- TITLE -->
        <h1 style="color: #15803d; font-size: 0.9rem; font-weight: 800; letter-spacing: 0.06em; line-height: 1.2; margin: 0 0 1rem 0; text-align: center;">
            SIGN IN TO ALPHA CTPL
        </h1>

        <!-- Compact Login Card Container -->
        <div style="width: 100%; max-width: 350px; background-color: #ffffff; border: 2px solid #64748b; border-radius: 0.375rem; overflow: hidden; box-sizing: border-box;">

            <!-- Card Header -->
            <div style="padding: 0.65rem 1rem; background-color: #f1f5f9; border-bottom: 2px solid #64748b; display: flex; align-items: center; gap: 0.5rem;">
                <span style="display: inline-block; width: 0.5rem; height: 0.5rem; border-radius: 9999px; background-color: #15803d;"></span>
                <span style="color: #15803d; font-size: 0.7rem; font-weight: 800; letter-spacing: 0.06em;">
                    ACCOUNT AUTHENTICATION
                </span>
            </div>

            <!-- Card Body -->
            <div style="padding: 1.15rem;">

                <!-- Session Status Errors -->
                @if (session('status'))
                    <div style="background-color: #f0fdf4; color: #15803d; border: 1.5px solid #86efac; border-radius: 0.25rem; padding: 0.5rem 0.7rem; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.04em; margin-bottom: 0.85rem;">
                        {{ strtoupper(session('status')) }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" style="display: flex; flex-direction: column; gap: 0.85rem; margin: 0;">
                    @csrf

                    <!-- Username or Email Address -->
                    <div>
                        <label for="email" style="display: block; color: #475569; font-size: 0.65rem; font-weight: 700; letter-spacing: 0.05em; margin-bottom: 0.3rem;">
                            USERNAME OR EMAIL ADDRESS
                        </label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="ENTER EMAIL ADDRESS..."
                               class="login-field-bold"
                               style="display: block; width: 100%; background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; border-radius: 0.25rem; padding: 0.45rem 0.65rem; font-size: 0.72rem; letter-spacing: 0.03em; outline: none; box-sizing: border-box;" />
                        @if ($errors->get('email'))
                            <div style="margin-top: 0.3rem; font-size: 0.65rem; font-weight: 700; color: #b91c1c;">
                                @foreach ($errors->get('email') as $message)
                                    <div>• {{ $message }}</div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" style="display: block; color: #475569; font-size: 0.65rem; font-weight: 700; letter-spacing: 0.05em; margin-bottom: 0.3rem;">
                            PASSWORD
                        </label>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="ENTER PASSWORD..."
                               class="login-field-bold"
                               style="display: block; width: 100%; background-color: #ffffff; color: #0f172a; border: 1.5px solid #64748b; border-radius: 0.25rem; padding: 0.45rem 0.65rem; font-size: 0.72rem; letter-spacing: 0.03em; outline: none; box-sizing: border-box;" />
                        @if ($errors->get('password'))
                            <div style="margin-top: 0.3rem; font-size: 0.65rem; font-weight: 700; color: #b91c1c;">
                                @foreach ($errors->get('password') as $message)
                                    <div>• {{ $message }}</div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div style="padding-top: 0.15rem;">
                        <button type="submit"
                                style="width: 100%; display: flex; justify-content: center; align-items: center; background-color: #15803d; color: #ffffff; border: 1.5px solid #14532d; border-radius: 0.25rem; padding: 0.55rem 0.85rem; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.06em; cursor: pointer; box-sizing: border-box;">
                            SIGN IN
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Compact Create Account Box -->
        <div style="width: 100%; max-width: 350px; margin-top: 0.75rem; background-color: #ffffff; border: 2px solid #64748b; border-radius: 0.375rem; color: #334155; padding: 0.7rem 0.85rem; text-align: center; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.04em; box-sizing: border-box;">
            NEW TO ALPHA CTPL?
            <a href="{{ route('register') }}" style="color: #15803d; font-weight: 800; text-decoration: none;">
                CREATE AN ACCOUNT
            </a>.
        </div>
    </div>
</body>
</html>