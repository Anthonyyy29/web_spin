<x-layouts.public title="Login - STRFM Esa Unggul" :standalone="true" body-class="login-body">
    @push('styles')
        <link rel="stylesheet" href="@versionedAsset('assets/css/pages/login.css')">
    @endpush

    <section class="login-page" aria-labelledby="login-title">
        <div class="login-card">
            <div class="login-card__logo logo-crop">
                <img src="{{ asset('assets/img/logo-strfm.jpg') }}" alt="Logo Spin The Radio FM" width="320" height="320">
            </div>
            <div class="login-card__heading">
                <h1 id="login-title" class="login-card__title">Login</h1>
                <p class="login-card__subtitle">Masuk untuk mengelola Spin The Radio FM</p>
            </div>
            <form action="{{ url('/login/checklogin') }}" method="post">
                @csrf
                <input type="hidden" name="id" value="1">
                <div class="login-form__group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Your Username" autocomplete="username" autocapitalize="none" spellcheck="false">
                </div>
                <div class="login-form__group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Your Password" autocomplete="current-password">
                </div>
                <x-public.pill type="submit" size="l" class="login-form__submit">Login</x-public.pill>
            </form>
            <p class="login-form__home">Return Home <a href="{{ url('/') }}">Here</a></p>
        </div>
        <p class="login-copy">&copy; {{ now()->year }} Spin The Radio FM</p>
    </section>
</x-layouts.public>
