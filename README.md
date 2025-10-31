# Mini Stock v2 (PHP + MySQL) — Exécutable garanti

Deux façons de lancer le projet :

## Option 1 — **Docker (recommandé, zéro config)**
1. Prérequis : Docker + Docker Compose
2. Dans ce dossier, lance :
   ```bash
   docker compose up -d
   ```
3. Ouvre **http://localhost:8080**
4. Identifiants MySQL (déjà prêts) :
   - host: `mysql`
   - db: `mini_stock`
   - user: `stock_user`
   - pass: `stock_pass`

Le script d'init crée la base, les tables et quelques données.

## Option 2 — **Local (sans Docker)**
1. Assure-toi d'avoir PHP (>=8.0) et MySQL/MariaDB.
2. Lance l'installeur :
   ```bash
   php -S localhost:8000
   ```
   Puis ouvre **http://localhost:8000/install.php**
3. Renseigne **host / db / user / pass** (par ex. crée au préalable l'utilisateur et la base).
4. L'installeur va :
   - Tester la connexion
   - Créer les tables (et optionnellement des données de test)
   - Écrire `config.local.php` automatiquement
5. Recharge la page d'accueil (**http://localhost:8000**) pour utiliser l'app.

## Fonctionnalités
- CRUD produits (nom, SKU, prix, quantité, seuil mini)
- Entrées/Sorties de stock (historique + mise à jour automatique des quantités)
- Dashboard (stats + alertes stock bas)
- Interface CSS légère, responsive
- PDO + requêtes préparées
- **Installeur** intégré (écrit la config et crée les tables)
- **Docker** prêt à l'emploi

## Arbo
```
mini-stock-php-v2/
├─ docker-compose.yml
├─ docker/
│  └─ mysql/
│     └─ init.sql
├─ inc/
│  ├─ config.sample.php
│  └─ db.php
├─ install.php
├─ index.php
├─ products.php
├─ product_form.php
├─ product_save.php
├─ product_delete.php
├─ movements.php
├─ movement_form.php
├─ movement_save.php
├─ header.php
├─ footer.php
├─ style.css
```

## Notes
- Ne pas exposer en production sans auth/CSRF/validation avancée.
- Si tu changes les identifiants, ré-exécute `install.php` pour réécrire `config.local.php`.
