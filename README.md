# Portfolio personnel

Application web du portfolio d'Adam Mahamat, développée avec Laravel 12, PHP 8.2, Blade, CSS, JavaScript et Vite.

## Fonctionnalités

- Présentation, parcours scolaire, expériences et projets.
- Formulaire de contact avec envoi d'e-mail.
- Liens de contact WhatsApp et téléphone, configurés par variables d'environnement.

## Installation locale

Prérequis : PHP 8.2+, Composer, Node.js et npm.

```bash
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

Le site sera disponible sur `http://127.0.0.1:8000`.

Pour activer l'envoi d'e-mails, configurer `CONTACT_EMAIL` et les paramètres SMTP dans le fichier local `.env`. Les boutons WhatsApp et Appeler s'affichent lorsque `CONTACT_WHATSAPP` et `CONTACT_PHONE` sont renseignés. Ne jamais publier `.env`, les mots de passe SMTP ou d'autres secrets.

## Tests

```bash
php artisan test
```

## Déploiement

Le site est destiné à être publié depuis un dépôt GitHub public. Les paramètres propres à l'hébergement, notamment `APP_KEY`, `APP_DEBUG=false`, la connexion MySQL et les identifiants SMTP, doivent rester configurés dans l'environnement privé de l'hébergeur et ne jamais être ajoutés au dépôt.
