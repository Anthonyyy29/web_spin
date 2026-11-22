<x-layouts.public title="Login - STRFM Esa Unggul">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/pages/login.css') }}">
    @endpush

    <section class="login-page" aria-labelledby="login-title">
        <div class="container">
            <div class="login-card">
                <div class="login-card__logo">
                    <img src="{{ asset('assets/img/logo-strfm.jpg') }}" alt="Logo Spin The Radio FM" width="320" height="320">
                </div>
                <div class="login-card__form">
                    <x-public.sticker tag="h1" size="md" id="login-title">LOGIN</x-public.sticker>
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
                        <x-public.pill type="submit" class="login-form__submit">Login</x-public.pill>
                        <p class="login-form__home">Return Home <a href="{{ url('/') }}">Here</a></p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
