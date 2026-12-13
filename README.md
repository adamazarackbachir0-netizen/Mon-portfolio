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

Le workflow `.github/workflows/deploy.yml` construit l'application et la déploie sur Alwaysdata à chaque push vers `main`. Il utilise PHP 8.3 et Node.js 22 pour construire les dépendances et les fichiers Vite, puis transfère l'application en SSH.

Dans Alwaysdata, le site doit utiliser PHP 8.3 et le répertoire racine `/home/adamazarackbachir/www/Mon-portfolio/public`. Le premier déploiement crée un `.env` privé, génère `APP_KEY`, initialise la base SQLite et ajoute les données du portfolio. Les déploiements suivants exécutent uniquement les migrations; ils ne réinitialisent pas les données.

Pour autoriser le workflow, ajouter dans GitHub > Settings > Secrets and variables > Actions le secret `ALWAYSDATA_SSH_KEY`, avec la clé privée correspondant à la clé publique installée dans Alwaysdata. Ne jamais publier cette clé privée ni le fichier `.env`.

Les nouveaux changements sont publiés en les poussant sur la branche `main`. L'envoi du formulaire de contact restera désactivé jusqu'à la configuration privée de `CONTACT_EMAIL` et des paramètres SMTP dans le `.env` du serveur; les valeurs locales ne sont pas déployées.
