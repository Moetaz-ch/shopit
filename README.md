# Shopit Store Template

**Template e-commerce prêt à personnaliser** – Laravel 11 + MySQL  
Conçu pour le marché tunisien : multilingue AR / FR / EN, paiement à la livraison (COD), panel admin complet, personnalisation logo + couleurs.

## Business Model

1. Tu construis **une seule fois**.
2. Pour chaque client :
   - Copie le projet
   - Change logo, couleurs, nom du magasin, produits
   - Déploie sur un hébergement PHP (compatible Tunisie)
   - Facture un **setup fee** + **abonnement mensuel** (hosting + backups + updates + support)
3. Temps moyen de customisation : 1–2 heures.

## Fonctionnalités

### Frontend
- Multilingue complet (arabe RTL + français + anglais)
- Catalogue produits avec catégories, images, variantes (taille/couleur)
- Panier + Checkout COD (nom, téléphone, gouvernorat, ville, adresse)
- Suivi de commande par numéro + téléphone
- Design responsive, couleurs dynamiques depuis la DB

### Admin Panel (`/admin`)
- Dashboard (commandes du jour, CA, stock bas)
- Produits (CRUD + images + stock + variantes)
- Catégories
- Commandes (statut : pending → confirmed → shipped → delivered / cancelled)
- Paramètres de personnalisation :
  - Logo
  - Couleurs (primary, accent, navbar)
  - Nom du magasin (AR/FR/EN)
  - Téléphone / WhatsApp / Email
  - Adresse
  - Frais de livraison par gouvernorat
- Gestion des administrateurs

### Sécurité
- CSRF protection (Laravel natif)
- Rate limiting (login, création de commande)
- Prix **toujours** lus depuis la base de données (jamais du client)
- Validation stricte des uploads (images seulement, taille max, redimensionnement)
- Mots de passe hashés (bcrypt)
- Headers de sécurité de base

## Mise à jour d’une installation existante

Sauvegardez la base, copiez les fichiers, puis lancez uniquement `php artisan migrate` et `php artisan view:clear`.
Ne lancez pas `db:seed` chez un client : il ajoute des données de démonstration. Le compte admin existant ne change pas.

Ne livrez jamais votre fichier `.env` à un client : chaque installation a le sien (`php artisan key:generate`).

Admin : marques, carrousel, pages et avis clients (les avis sont publiés après validation).

## Installation rapide

```bash
# 1. Copier le projet
cp -r shopit-store-template mon-client-store
cd mon-client-store

# 2. Installer les dépendances
composer install

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# Éditer .env : DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_URL

# 4. Base de données
php artisan migrate --seed

# 5. Lien de stockage
php artisan storage:link

# 6. Lancer
php artisan serve
```

Compte admin par défaut (après seed) :
- Email : `admin@shopit.local`
- Mot de passe : `password`

**Changez-le immédiatement en production.**

## Personnalisation pour un client (checklist 30 min)

1. **Logo** → Admin → Paramètres → Upload logo
2. **Couleurs** → Admin → Paramètres → Primary / Accent
3. **Noms** → Nom du magasin AR / FR / EN
4. **Contact** → Téléphone, WhatsApp, Email, Adresse
5. **Gouvernorats** → Frais de livraison (déjà pré-remplis pour la Tunisie)
6. **Catégories + Produits** → Ajouter le catalogue du client
7. **Email / SMTP** → Configurer dans `.env`
8. **Domaine** → Pointer le domaine + activer HTTPS

## Structure importante

```
app/
  Models/          → Product, Category, Order, OrderItem, Setting, Governorate...
  Http/Controllers/
    Admin/         → Dashboard, Product, Category, Order, Setting
    Frontend/      → Home, Product, Cart, Checkout, OrderTracking
  Services/        → CartService, OrderService, ImageService
database/
  migrations/      → Schéma complet
  seeders/         → Admin + gouvernorats Tunisie + données démo
resources/
  lang/{ar,fr,en}/ → Traductions
  views/           → Blade (frontend + admin)
```

## Déploiement (hébergement Tunisie)

La plupart des hébergeurs tunisiens acceptent PHP 8.2+ et MySQL.

1. Uploader les fichiers (sauf `vendor` si possible, sinon `composer install --no-dev` sur le serveur)
2. Créer la base MySQL
3. Configurer `.env` (APP_ENV=production, APP_DEBUG=false)
4. `php artisan migrate --force --seed`
5. `php artisan storage:link`
6. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
7. Configurer le DocumentRoot sur `/public`
8. Forcer HTTPS + headers de sécurité via `.htaccess` ou le panel

## Support & Vente

Ce template est conçu pour être **revendu**.  
Tu peux offrir :
- Setup unique : 300–800 TND
- Abonnement mensuel : 50–150 TND (hosting + maintenance + support)

Bonne vente !
