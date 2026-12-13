<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1412">
    <title>Administration · Adam Mahamat</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
    <main class="admin-page admin-login-page">
        <a class="admin-back-link" href="{{ route('portfolio') }}">← Retour au portfolio</a>
        <section class="admin-card admin-login-card">
            <p class="admin-kicker">Espace privé</p>
            <h1>Administration</h1>
            <p class="admin-description">Connectez-vous pour modifier votre présentation et vos coordonnées.</p>

            @unless ($adminConfigured)
                <div class="admin-notice admin-notice-error" role="status">
                    L’accès administrateur n’est pas encore activé. Configurez le secret PORTFOLIO_ADMIN_PASSWORD dans GitHub Actions, puis relancez le déploiement.
                </div>
            @endunless

            @if ($errors->any())
                <div class="admin-notice admin-notice-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.authenticate') }}" method="POST">
                @csrf
                <label class="admin-field">
                    <span>Adresse e-mail</span>
                    <input type="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="username">
                </label>
                <label class="admin-field">
                    <span>Mot de passe</span>
                    <input type="password" name="password" required maxlength="200" autocomplete="current-password">
                </label>
                <button class="admin-button" type="submit">Se connecter <span aria-hidden="true">↗</span></button>
            </form>
        </section>
    </main>
</body>
</html>
