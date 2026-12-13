# Portfolio personnel

Application web du portfolio d'Adam Mahamat, développée avec Laravel 12, PHP 8.2, Blade, CSS, JavaScript et Vite.

## Fonctionnalités

- Présentation, parcours scolaire, expériences et projets.
- Formulaire de contact avec envoi d'e-mail.
- Espace d'administration privé pour modifier la présentation et les coordonnées de contact.
- Liens de contact e-mail, WhatsApp et téléphone affichés sur le portfolio.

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

Les coordonnées et le texte « Qui suis-je ? » se modifient depuis `/admin`. Pour activer l'envoi réel d'e-mails, configurer les paramètres SMTP dans le `.env` privé de l'hébergement. Ne jamais publier `.env`, les mots de passe SMTP ou d'autres secrets.

## Tests

```bash
php artisan test
```

## Déploiement

Le workflow `.github/workflows/deploy.yml` construit l'application et la déploie sur Alwaysdata à chaque push vers `main`. Il utilise PHP 8.3 et Node.js 22 pour construire les dépendances et les fichiers Vite, puis transfère l'application en SSH.

Dans Alwaysdata, le site doit utiliser PHP 8.3 et le répertoire racine `/home/adamazarackbachir/www/Mon-portfolio/public`. Le premier déploiement crée un `.env` privé, génère `APP_KEY`, initialise la base SQLite et ajoute les données du portfolio. Les déploiements suivants exécutent uniquement les migrations; ils ne réinitialisent pas les données.

Pour autoriser le workflow, ajouter dans GitHub > Settings > Secrets and variables > Actions :

- `ALWAYSDATA_SSH_KEY` : la clé privée correspondant à la clé publique installée dans Alwaysdata.
- `PORTFOLIO_ADMIN_PASSWORD` : un mot de passe d'au moins 12 caractères pour l'espace privé `/admin`.

Le compte utilise l'adresse `adamazarackbachir0@gmail.com` par défaut. Le workflow conserve uniquement le hachage du mot de passe dans la base de données. Pour choisir ou changer le mot de passe, modifier ce secret puis relancer le déploiement. Ne jamais publier ces secrets ni le fichier `.env`.

Les nouveaux changements sont publiés en les poussant sur la branche `main`. L'envoi du formulaire de contact restera désactivé jusqu'à la configuration SMTP privée dans le `.env` du serveur. L'adresse e-mail destinataire et les numéros se modifient ensuite depuis l'espace d'administration; les valeurs locales ne sont pas déployées.
