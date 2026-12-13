<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1412">
    <title>Modifier le portfolio · Adam Mahamat</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
    <main class="admin-page">
        <header class="admin-header">
            <div>
                <p class="admin-kicker">Espace privé</p>
                <h1>Modifier mon portfolio</h1>
                <p class="admin-description">Les changements sont publiés immédiatement sur la page d’accueil.</p>
            </div>
            <div class="admin-header-actions">
                <a class="admin-secondary-button" href="{{ route('portfolio') }}" target="_blank" rel="noopener noreferrer">Voir le site ↗</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="admin-secondary-button" type="submit">Déconnexion</button>
                </form>
            </div>
        </header>

        @if (session('success'))
            <div class="admin-notice admin-notice-success" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="admin-notice admin-notice-error" role="alert">Vérifiez les champs signalés puis réessayez.</div>
        @endif

        <form class="admin-form" action="{{ route('admin.update') }}" method="POST">
            @csrf
            @method('PUT')

            <section class="admin-card">
                <div class="admin-section-heading">
                    <span class="admin-section-number">01</span>
                    <div>
                        <h2>Qui suis-je ?</h2>
                        <p>Présentez votre parcours et ce que vous aimez faire.</p>
                    </div>
                </div>

                <label class="admin-field">
                    <span>Phrase de présentation</span>
                    <textarea name="about_intro" rows="2" maxlength="500" required>{{ old('about_intro', $settings->about_intro) }}</textarea>
                    @error('about_intro')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <label class="admin-field">
                    <span>Description</span>
                    <textarea name="about_body" rows="5" maxlength="5000" required>{{ old('about_body', $settings->about_body) }}</textarea>
                    @error('about_body')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
            </section>

            <section class="admin-card">
                <div class="admin-section-heading">
                    <span class="admin-section-number">02</span>
                    <div>
                        <h2>Mes coordonnées</h2>
                        <p>Ces informations alimentent les liens visibles dans la section Contact.</p>
                    </div>
                </div>

                <label class="admin-field">
                    <span>E-mail de contact</span>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings->contact_email) }}" maxlength="150">
                    @error('contact_email')<small class="admin-field-error">{{ $message }}</small>@enderror
                </label>
                <div class="admin-field-grid">
                    <label class="admin-field">
                        <span>Téléphone</span>
                        <input type="tel" name="contact_phone" value="{{ old('contact_phone', $settings->contact_phone) }}" maxlength="40" placeholder="+212 6 00 00 00 00">
                        @error('contact_phone')<small class="admin-field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="admin-field">
                        <span>WhatsApp</span>
                        <input type="tel" name="contact_whatsapp" value="{{ old('contact_whatsapp', $settings->contact_whatsapp) }}" maxlength="40" placeholder="+212 6 00 00 00 00">
                        @error('contact_whatsapp')<small class="admin-field-error">{{ $message }}</small>@enderror
                    </label>
                </div>
                <p class="admin-help">L’envoi réel des e-mails nécessite aussi une configuration SMTP privée sur l’hébergement. Ne saisissez aucun mot de passe SMTP ici.</p>
            </section>

            <button class="admin-button admin-save-button" type="submit">Enregistrer les modifications <span aria-hidden="true">↗</span></button>
        </form>
    </main>
</body>
</html>
