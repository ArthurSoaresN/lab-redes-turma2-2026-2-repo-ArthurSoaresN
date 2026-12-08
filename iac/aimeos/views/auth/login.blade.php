<x-guest-layout>
    <h1 class="td-card-title">Entrar no Portal</h1>
    <p class="td-card-desc">Acesse sua conta para baixar mapas digitais, acompanhar pedidos ou gerenciar o acervo.</p>

    @if (session('status'))
        <div class="td-status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="td-alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ airoute('login') }}">
        @csrf

        <div class="td-field">
            <label class="td-label" for="email">E-mail</label>
            <input
                id="email"
                class="td-input"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nome@terradrop.local"
                autocomplete="email"
                required
                autofocus
            >
        </div>

        <div class="td-field">
            <label class="td-label" for="password">Senha</label>
            <input
                id="password"
                class="td-input"
                type="password"
                name="password"
                placeholder="••••••••"
                autocomplete="current-password"
                required
            >
        </div>

        <label class="td-remember" for="remember_me">
            <input id="remember_me" type="checkbox" name="remember">
            <span>Manter conectado</span>
        </label>

        <div class="td-actions">
            <a class="td-back-link" href="/">&larr; Voltar ao catálogo</a>
            <button type="submit" class="td-submit">Entrar</button>
        </div>
    </form>
</x-guest-layout>
