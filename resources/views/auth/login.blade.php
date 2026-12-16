<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#147d73">
    <title>Masuk - BPM Mutiara Bunda</title>
    <link rel="stylesheet" href="{{ asset('css/adminlte-custom.css') }}">
    <style>
        html body.login-surface {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            background: #f4f6f9;
            color: #212529;
            font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        html body.login-surface::before {
            content: "";
            position: fixed;
            inset: 0 0 auto;
            height: 4px;
            background: var(--mb-primary);
        }

        html body [hidden] {
            display: none !important;
        }

        .login-shell {
            width: 100%;
            max-width: 27rem;
            padding: 2rem 1rem;
        }

        .login-card {
            overflow: hidden;
            background: var(--mb-surface, #ffffff);
            border: 1px solid var(--mb-border, #e5e7eb);
            border-radius: 1.25rem;
            box-shadow: 0 24px 60px rgba(15, 102, 94, 0.1);
        }

        .login-header {
            padding: 2rem 2rem 1.5rem;
            border-bottom: 1px solid var(--mb-border, #e5e7eb);
        }

        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            color: var(--mb-gray-600, #4b5563);
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-decoration: none;
            text-transform: uppercase;
        }

        .login-brand-mark {
            display: inline-flex;
            width: 1.5rem;
            height: 1.5rem;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            background: var(--mb-primary-soft);
            color: var(--mb-primary-ink);
        }

        .login-brand b {
            color: var(--mb-primary-dark);
        }

        .login-header h1 {
            margin: 0 0 0.5rem;
            color: var(--mb-gray-900, #212529);
            font-size: 1.375rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.25;
        }

        .login-header p {
            max-width: 36ch;
            margin: 0;
            color: var(--mb-gray-600, #4b5563);
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .login-card-body {
            padding: 1.75rem 2rem 2rem;
        }

        .login-alert {
            display: flex;
            gap: 0.625rem;
            align-items: flex-start;
            margin-bottom: 1.25rem;
            padding: 0.75rem 0.875rem;
            border: 1px solid transparent;
            border-radius: 0.75rem;
            font-size: 0.8125rem;
            line-height: 1.45;
        }

        .login-alert svg {
            flex: 0 0 auto;
            width: 1rem;
            height: 1rem;
            margin-top: 0.1rem;
        }

        .login-alert ul {
            padding-left: 1.1rem;
        }

        .login-alert a {
            color: inherit;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .login-alert-success {
            background: var(--mb-primary-soft);
            border-color: var(--mb-primary-border-soft);
            color: var(--mb-primary-ink);
        }

        .login-alert-danger {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .login-field + .login-field {
            margin-top: 1rem;
        }

        html body .login-label {
            display: block;
            margin-bottom: 0.375rem;
            color: var(--mb-gray-900, #212529);
            font-size: 0.8125rem;
            font-weight: 700;
        }

        .login-input-wrap {
            display: flex;
            align-items: center;
            border: 1px solid var(--mb-border, #e5e7eb);
            border-radius: 0.75rem;
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .login-input-wrap:focus-within {
            border-color: var(--mb-primary);
            box-shadow: 0 0 0 3px var(--mb-focus);
        }

        .login-input-wrap.is-invalid {
            border-color: #dc2626;
        }

        .login-input-wrap > svg {
            flex: 0 0 auto;
            width: 1rem;
            height: 1rem;
            margin-left: 0.875rem;
            color: var(--mb-gray-600, #4b5563);
        }

        html body .login-input {
            flex: 1 1 auto;
            min-width: 0;
            border: 0;
            border-radius: 0.75rem;
            background: transparent;
            padding: 0.8125rem 0.75rem;
            color: var(--mb-gray-900, #212529);
            font-size: 0.9375rem;
            outline: 0;
            box-shadow: none;
        }

        html body .login-input::placeholder {
            color: #9ca3af;
        }

        .login-toggle {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.375rem;
            padding: 0.5rem;
            border: 0;
            border-radius: 0.5rem;
            background: transparent;
            color: var(--mb-gray-600, #4b5563);
            cursor: pointer;
        }

        .login-toggle svg {
            width: 1rem;
            height: 1rem;
        }

        .login-toggle:hover,
        .login-toggle:focus-visible,
        .login-toggle[aria-pressed="true"] {
            background: var(--mb-primary-soft, #e6f4f2);
            color: var(--mb-primary-dark, #0f665e);
        }

        .login-toggle:focus-visible,
        .login-submit:focus-visible {
            outline: 3px solid var(--mb-focus, rgba(20, 125, 115, 0.18));
            outline-offset: 2px;
        }

        .login-error {
            margin: 0.375rem 0 0;
            color: #dc2626;
            font-size: 0.75rem;
        }

        .login-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .login-remember {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--mb-gray-600, #4b5563);
            font-size: 0.8125rem;
            cursor: pointer;
        }

        .login-remember input {
            width: 0.9rem;
            height: 0.9rem;
            margin: 0;
            accent-color: var(--mb-primary);
        }

        .login-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border: 0;
            border-radius: 0.75rem;
            background: var(--mb-primary);
            color: #ffffff;
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
        }

        .login-submit:hover:not(:disabled),
        .login-submit:focus-visible:not(:disabled) {
            background: var(--mb-primary-dark);
        }

        .login-submit svg {
            width: 1rem;
            height: 1rem;
        }

        .login-submit:disabled {
            opacity: 0.72;
            cursor: wait;
        }

        .login-footnote {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--mb-border, #e5e7eb);
            color: var(--mb-gray-600, #4b5563);
            font-size: 0.8125rem;
        }

        .login-footnote svg {
            width: 0.875rem;
            height: 0.875rem;
        }

        .login-footnote a {
            color: var(--mb-primary-ink);
            font-weight: 700;
            text-decoration: none;
        }

        .login-footnote a:hover {
            color: var(--mb-primary-dark);
            text-decoration: underline;
        }

        @media (max-width: 420px) {
            .login-shell {
                padding: 1rem 0.75rem;
            }

            .login-header {
                padding: 1.5rem 1.25rem 1.25rem;
            }

            .login-card-body {
                padding: 1.5rem 1.25rem;
            }

            .login-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .login-submit {
                width: 100%;
            }
        }
    </style>
</head>
<body class="login-surface">
    <main class="login-shell">
        <section class="login-card">
            <header class="login-header">
                <a class="login-brand" href="{{ route('home') }}">
                    <span class="login-brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3c-2.5 2.8-4 5.4-4 7.8a4 4 0 0 0 8 0c0-2.4-1.5-5-4-7.8Z" />
                            <path d="M12 21c3.2-2.2 5-4.6 5-7.2a5 5 0 0 0-10 0c0 2.6 1.8 5 5 7.2Z" />
                        </svg>
                    </span>
                    <span><b>Mutiara</b>Bunda</span>
                </a>
                <h1>Masuk ke panel administrasi</h1>
                <p>Gunakan akun BPM Mutiara Bunda untuk mengelola data layanan.</p>
            </header>

            <div class="login-card-body">
                @if (session('status'))
                    <div class="login-alert login-alert-success" role="status">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 13 4 4L19 7" />
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="login-alert login-alert-danger" role="alert" aria-labelledby="login-error-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v5" />
                            <path d="M12 16h.01" />
                        </svg>
                        <div>
                            <strong id="login-error-title" class="d-block mb-1">Masuk gagal. Periksa kolom berikut:</strong>
                            <ul class="mb-0 pl-3">
                                @error('username')
                                    <li><a href="#username">{{ $message }}</a></li>
                                @enderror
                                @error('password')
                                    <li><a href="#password">{{ $message }}</a></li>
                                @enderror
                                @if (!$errors->has('username') && !$errors->has('password'))
                                    <li>{{ $errors->first() }}</li>
                                @endif
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" data-loading>
                    @csrf

                    <div class="login-field">
                        <label class="login-label" for="username">Username</label>
                        <div class="login-input-wrap @error('username') is-invalid @enderror">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="3.5" />
                                <path d="M5 20c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5" />
                            </svg>
                            <input id="username"
                                   name="username"
                                   type="text"
                                   class="login-input"
                                   placeholder="nama pengguna"
                                   value="{{ old('username') }}"
                                   autocomplete="username"
                                   @error('username') aria-invalid="true" aria-describedby="username-error" @enderror
                                   required
                                   autofocus>
                        </div>
                        @error('username')
                            <p class="login-error" id="username-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="login-field">
                        <label class="login-label" for="password">Kata sandi</label>
                        <div class="login-input-wrap @error('password') is-invalid @enderror">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="5" y="10" width="14" height="10" rx="2" />
                                <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                            </svg>
                            <input id="password"
                                   name="password"
                                   type="password"
                                   class="login-input"
                                   placeholder="kata sandi"
                                   autocomplete="current-password"
                                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                   required>
                            <button type="button"
                                    class="login-toggle"
                                    data-password-toggle
                                    aria-label="Tampilkan kata sandi"
                                    aria-pressed="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" data-password-icon="show" aria-hidden="true">
                                    <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6-10-6-10-6Z" />
                                    <circle cx="12" cy="12" r="2.5" />
                                </svg>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" data-password-icon="hide" hidden aria-hidden="true">
                                    <path d="M3 3l18 18" />
                                    <path d="M10.6 6.2A9.8 9.8 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.6" />
                                    <path d="M6.3 7.7A17 17 0 0 0 2 12s3.6 6 10 6a9.6 9.6 0 0 0 3.7-.7" />
                                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="login-error" id="password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="login-actions">
                        <label class="login-remember" for="remember">
                            <input type="checkbox" name="remember" id="remember">
                            <span>Ingat saya</span>
                        </label>
                        <button type="submit" class="login-submit">
                            <span>Masuk</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="m13 6 6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </form>

                <div class="login-footnote">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5" />
                        <path d="m11 18-6-6 6-6" />
                    </svg>
                    <a href="{{ route('home') }}">Kembali ke halaman utama</a>
                </div>
            </div>
        </section>
    </main>

    <script src="{{ asset('js/admin-ui.js') }}"></script>
</body>
</html>
