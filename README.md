# 🍽️ Gourmet Master — Système de Gestion de Restaurant & POS

<p align="center">
  <img src="https://img.shields.io/badge/React-19-61DAFB?style=for-the-badge&logo=react&logoColor=black" alt="React 19" />
  <img src="https://img.shields.io/badge/Vite-8-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite" />
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8" />
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5" />
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License MIT" />
</p>

---

## 📌 Présentation du Projet

**Gourmet Master** est une solution complète de gestion pour restaurants, cafés et brasseries. Conçue pour simplifier le flux de travail quotidien, elle combine une **interface utilisateur moderne et ultra-rapide (React SPA)** avec une **API Backend RESTful (PHP & MySQL)** robuste et sécurisée.

Le système gère l'ensemble du cycle de vie opérationnel : de la réservation d'une table et la prise de commande en salle (POS), jusqu'à l'encaissement, le suivi en cuisine et l'analyse statistique des performances financières.

---

## ✨ Fonctionnalités Principales

### 📊 1. Tableau de Bord & Statistiques en Direct
- Chiffre d'affaires en temps réel, commandes actives, tables occupées et réservations du jour.
- Graphiques d'évolution des ventes et répartition des catégories (Recharts).
- Alertes d'activité et alertes de stock/tables.

### 🖥️ 2. Prise de Commande & Point de Vente (POS)
- Sélection rapide des plats avec filtrage par catégorie et recherche dynamique.
- Gestion du panier, sélection du type de commande (*Sur place*, *À emporter*, *Livraison*).
- Attribution instantanée à une table et calcul automatique des totaux / taxes.

### 🪑 3. Plan Interactif des Tables
- Visualisation en temps réel de l'état des tables (*Libre*, *Occupée*, *Réservée*, *En nettoyage*).
- Gestion des capacités, numérotation et zones (Salle principale, Terrasse, VIP).
- Changement de statut et assignation rapide de commandes.

### 📖 4. Gestion du Menu & de la Carte
- Catalogue complet des plats, boissons et desserts.
- Gestion des catégories, prix, descriptions, images et disponibilité.

### 📋 5. Suivi des Commandes (Live Kitchen / Waiter)
- Tableau Kanban / liste en temps réel des commandes : *En attente*, *En préparation*, *Prête*, *Servie*, *Payée*, *Annulée*.
- Changement de statut en un clic pour une synchronisation fluide entre salle et cuisine.

### 💳 6. Caisse & Règlements
- Encaissement multi-moyens de paiement (*Espèces*, *Carte bancaire*, *Virement*).
- Historique complet des transactions, reçus et statut de facturation.

### 📅 7. Réservations de Tables
- Planning des réservations clients avec statut (*Confirmée*, *En attente*, *Annulée*, *Terminée*).
- Fiche client avec nom, téléphone, nombre de convives, date et heure.

### 🔒 8. Sécurité & Gestion des Rôles (RBAC)
- Authentification sécurisée par Token.
- Contrôle d'accès basé sur les rôles : **Administrateur**, **Caissier**, **Serveur**, **Cuisinier**.

---

## 🛠️ Stack Technique

| Domaine | Technologies Utilisées |
|---|---|
| **Frontend** | React 19, Vite, React Router DOM v7, Bootstrap 5.3, Bootstrap Icons, Recharts, Axios |
| **Backend** | PHP 8.x (Architecture REST MVC, PDO, Middlewares d'authentification & CORS) |
| **Base de Données** | MySQL 8.x / MariaDB (Clés étrangères, triggers, vues et contraintes d'intégrité) |
| **Styling & UI** | CSS3 moderne (Variables, Glassmorphism, Dark/Light palettes, Animations) |

---

## 📁 Structure du Projet

```plaintext
restaurant-app/
├── backend/                  # API RESTful en PHP
│   ├── config/               # Configuration DB, constantes & variables d'environnement
│   ├── controllers/          # Contrôleurs métiers (Auth, Order, Menu, Table, etc.)
│   ├── helpers/              # Utilitaires (Upload, Response, Validator, Auth)
│   ├── middleware/           # Middlewares (AuthMiddleware, RoleMiddleware)
│   ├── models/               # Modèles de données (PDO CRUD)
│   ├── routes/               # Fichier de routage de l'API (api.php)
│   ├── uploads/              # Stockage des images de menu
│   └── index.php             # Point d'entrée de l'API
├── database/                 # Scripts SQL
│   └── restaurant.sql        # Schéma complet de la base de données & données démo
├── frontend/                 # Application Frontend React (Vite)
│   ├── public/               # Fichiers statiques et icônes
│   └── src/
│       ├── components/       # Composants réutilisables & Layout (Navbar, Sidebar)
│       ├── context/          # Contextes globaux (AuthContext, AppContext)
│       ├── pages/            # Vues (Dashboard, POS, Tables, Menu, Orders, etc.)
│       ├── services/         # Client HTTP Axios & appels API
│       ├── App.jsx           # Définition des routes
│       └── main.jsx          # Point d'entrée React
└── README.md                 # Documentation du projet
```

---

## 🚀 Installation & Démarrage Rapide

### 1. Cloner le projet
```bash
git clone https://github.com/mohammmeeed/restaurant-app.git
cd restaurant-app
```

---

### 2. Configuration de la Base de Données
1. Lancez votre serveur MySQL (ex: via **XAMPP**, **Laragon**, **WampServer** ou **Docker**).
2. Ouvrez **phpMyAdmin** ou votre client MySQL favori (DBeaver, MySQL Workbench).
3. Importez le fichier SQL situé dans :
   ```plaintext
   database/restaurant.sql
   ```
   *(Ce script crée la base `restaurant_management` et insère toutes les tables, catégories, menus et utilisateurs démo).*

---

### 3. Configuration du Backend (PHP)
1. Vérifiez le fichier de configuration [backend/config/config.php](backend/config/config.php) ou configurez vos variables `.env` :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'restaurant_management');
   define('DB_USER', 'root');
   define('DB_PASSWORD', '');
   define('APP_URL', 'http://localhost/restaurant-app/backend');
   ```
2. Assurez-vous que le serveur Apache/Nginx pointe correctement vers le dossier ou utilisez le serveur intégré PHP :
   ```bash
   cd backend
   php -S localhost:8000
   ```

---

### 4. Démarrage du Frontend (React + Vite)
1. Ouvrez un terminal dans le dossier `frontend` :
   ```bash
   cd frontend
   ```
2. Installez les dépendances :
   ```bash
   npm install
   ```
3. Lancez le serveur de développement :
   ```bash
   npm run dev
   ```
4. Ouvrez votre navigateur sur `http://localhost:5173`.

---

## 🔑 Comptes & Identifiants Démo

| Rôle | Nom d'utilisateur | Mot de passe | Accès & Permissions |
|---|---|---|---|
| **Administrateur** | `admin` | `password` | Accès total (Dashboard, Paramètres, Rapports, Menus, Employés) |
| **Caissier** | `cashier` | `password` | Prise de commande POS, Caisse, Règlements, Facturation |
| **Serveur** | `waiter` | `password` | Plan des tables, Prise de commande, Statut des commandes |
| **Cuisinier** | `chef` | `password` | Vue écran cuisine (KDS), Suivi des préparations en direct |

---

## 📡 Principaux Endpoints de l'API

- `POST /api/auth/login` — Authentification utilisateur & génération de token
- `GET /api/dashboard/stats` — Récupération des indicateurs clés
- `GET /api/menu` — Liste des plats & catégories
- `GET /api/tables` — Statut des tables en temps réel
- `POST /api/orders` — Création d'une nouvelle commande (POS)
- `PUT /api/orders/{id}/status` — Mise à jour de l'état d'une commande
- `POST /api/payments` — Enregistrement d'un règlement
- `GET /api/reports/sales` — Statistiques des ventes et graphiques

---

## 📄 Licence
Ce projet est sous licence libre **MIT**. Vous êtes libre de l'utiliser, le modifier et l'adapter pour vos besoins commerciaux ou éducatifs.
