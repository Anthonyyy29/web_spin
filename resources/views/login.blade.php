<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login — Spin The Radio FM</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/ui/logo-spin.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}" />
</head>

<body>
    <div class="login-ribbon" aria-hidden="true"></div>

    @if (session('success') || session('error'))
        <div class="login-toast-stack">
            @if (session('success'))
                <div data-login-toast role="status" class="login-toast login-toast--success">
                    <span class="login-toast__icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                    </span>
                    <span>{{ session('success') }}</span>
                    <button type="button" data-login-toast-close aria-label="Tutup notifikasi" class="login-toast__close">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div data-login-toast role="alert" class="login-toast login-toast--error">
                    <span class="login-toast__icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </span>
                    <span>{{ session('error') }}</span>
                    <button type="button" data-login-toast-close aria-label="Tutup notifikasi" class="login-toast__close">&times;</button>
                </div>
            @endif
        </div>
    @endif

    <main class="login-wrap">
        <section class="login-card">
            <div class="login-logo">
                <img src="{{ asset('assets/ui/logo-spin.png') }}" alt="Spin The Radio FM" />
            </div>

            <div class="login-header">
                <h1 class="login-title">Login</h1>
                <p class="login-subtitle">Masuk untuk mengelola Spin The Radio FM</p>
            </div>

            <form action="{{ url('/login/checklogin') }}" method="post" class="login-form">
                @csrf
                <input type="hidden" name="id" value="1" />

                <div class="login-field">
                    <label for="username" class="login-label">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}" placeholder="Your Username" autocomplete="username" class="login-input" />
                </div>

                <div class="login-field">
                    <label for="password" class="login-label">Password</label>
                    <input type="password" name="password" id="password" placeholder="Your Password" autocomplete="current-password" class="login-input" />
                </div>

                <button type="submit" class="login-submit">Login</button>
            </form>

            <p class="login-return">
                Return Home <a href="{{ url('/') }}">Here</a>
            </p>
        </section>

        <p class="login-copy">&copy; {{ date('Y') }} Spin The Radio FM</p>
    </main>

    @if (session('success') || session('error'))
        <script>
            (function () {
                const flash = {
                    success: @json(session('success')),
                    error: @json(session('error')),
                };
                if (!flash.success && !flash.error) return;
                document.querySelectorAll('[data-login-toast]').forEach((toast) => {
                    const dismiss = () => {
                        toast.classList.add('is-dismissed');
                        setTimeout(() => toast.remove(), 250);
                    };
                    toast.querySelector('[data-login-toast-close]')?.addEventListener('click', dismiss);
                    setTimeout(dismiss, 4500);
                });
            })();
        </script>
    @endif
</body>

</html>
