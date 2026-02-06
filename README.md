
# 🚗 Application de Location de Voitures - Symfony 8

## 📋 Description du projet

Développer une application web de location de voitures permettant aux utilisateurs de consulter, réserver et gérer leurs locations de véhicules. L'application dispose de trois niveaux d'accès : visiteurs, utilisateurs authentifiés et administrateurs.

## 🎯 Objectifs pédagogiques

- Maîtriser Symfony 8 et ses composants (Security, Form, Validator, Doctrine)
- Implémenter un système d'authentification et d'autorisation
- Gérer des relations entre entités avec Doctrine
- Créer des fixtures réalistes avec Faker
- **(Bonus)** Écrire des tests fonctionnels et unitaires

## 🔧 Prérequis

- PHP 8.2 ou supérieur
- Composer
- Symfony CLI
- MySQL/PostgreSQL
- Node.js et npm (pour les assets)

## 🚀 Installation

```bash
# Cloner le projet
git clone [url-du-projet]
cd car-rental-app

# Installer les dépendances
composer install

# Configurer la base de données dans .env.local
DATABASE_URL="mysql://user:password@127.0.0.1:3306/car_rental"

# Créer la base de données
php bin/console doctrine:database:create

# Exécuter les migrations
php bin/console doctrine:migrations:migrate

# Charger les fixtures
php bin/console doctrine:fixtures:load

# Lancer le serveur
symfony server:start
```

## 👥 Fonctionnalités par rôle

### 🌐 En tant que VISITEUR (non authentifié)

#### Consultation des véhicules
- **En tant que visiteur**, je dois pouvoir **voir la liste de tous les véhicules disponibles** avec leurs caractéristiques principales (marque, modèle, prix journalier, photo)
- **En tant que visiteur**, je dois pouvoir **voir les détails complets d'un véhicule** (description, équipements, disponibilité, photos)
- **En tant que visiteur**, je dois pouvoir **filtrer les véhicules** par catégorie (citadine, SUV, berline, sport)
- **En tant que visiteur**, je dois pouvoir **rechercher un véhicule** par marque ou modèle

#### Authentification
- **En tant que visiteur**, je dois pouvoir **créer un compte utilisateur** avec email, mot de passe, nom et prénom
- **En tant que visiteur**, je dois pouvoir **me connecter** avec mes identifiants

### 👤 En tant que USER (utilisateur authentifié)

#### Gestion du profil
- **En tant que user**, je dois pouvoir **consulter mes informations personnelles** (profil)
- **En tant que user**, je dois pouvoir **modifier mes informations personnelles** (nom, prénom, email, téléphone)
- **En tant que user**, je dois pouvoir **modifier mon mot de passe**

#### Gestion des réservations
- **En tant que user**, je dois pouvoir **créer une nouvelle réservation** en sélectionnant un véhicule, une date de début et une date de fin
- **En tant que user**, je dois pouvoir **voir la liste de toutes mes réservations** (en cours, passées, à venir)
- **En tant que user**, je dois pouvoir **voir les détails d'une de mes réservations** (véhicule, dates, prix total, statut)
- **En tant que user**, je dois pouvoir **modifier une réservation** uniquement si elle n'est pas encore validée (changement de dates)
- **En tant que user**, je dois pouvoir **annuler une de mes réservations** si elle n'est pas déjà en cours ou terminée

#### Avis et commentaires
- **En tant que user**, je dois pouvoir **créer un avis** sur un véhicule que j'ai loué (note et commentaire)
- **En tant que user**, je dois pouvoir **modifier mon avis** sur un véhicule
- **En tant que user**, je dois pouvoir **supprimer mon avis** sur un véhicule

### 🔐 En tant qu'ADMINISTRATEUR

#### Gestion des véhicules
- **En tant qu'admin**, je dois pouvoir **voir la liste de tous les véhicules** avec des options de tri et filtrage avancées
- **En tant qu'admin**, je dois pouvoir **voir les détails complets d'un véhicule** incluant l'historique des locations
- **En tant qu'admin**, je dois pouvoir **ajouter un nouveau véhicule** avec toutes ses caractéristiques (marque, modèle, année, catégorie, prix, immatriculation, kilométrage, photos)
- **En tant qu'admin**, je dois pouvoir **modifier les informations d'un véhicule** existant
- **En tant qu'admin**, je dois pouvoir **supprimer un véhicule** (soft delete si des réservations existent)
- **En tant qu'admin**, je dois pouvoir **marquer un véhicule comme indisponible** (maintenance, accident)

#### Gestion des catégories
- **En tant qu'admin**, je dois pouvoir **voir la liste de toutes les catégories** de véhicules
- **En tant qu'admin**, je dois pouvoir **créer une nouvelle catégorie** (nom, description, icône)
- **En tant qu'admin**, je dois pouvoir **modifier une catégorie** existante
- **En tant qu'admin**, je dois pouvoir **supprimer une catégorie** (si elle ne contient aucun véhicule)

#### Gestion des utilisateurs
- **En tant qu'admin**, je dois pouvoir **voir la liste de tous les utilisateurs** inscrits
- **En tant qu'admin**, je dois pouvoir **voir les détails d'un utilisateur** et son historique de réservations
- **En tant qu'admin**, je dois pouvoir **modifier le rôle d'un utilisateur** (user/admin)
- **En tant qu'admin**, je dois pouvoir **désactiver un compte utilisateur** (en cas d'abus)

#### Gestion des réservations
- **En tant qu'admin**, je dois pouvoir **voir la liste de toutes les réservations** de tous les utilisateurs
- **En tant qu'admin**, je dois pouvoir **voir les détails de n'importe quelle réservation**
- **En tant qu'admin**, je dois pouvoir **modifier le statut d'une réservation** (en attente, confirmée, en cours, terminée, annulée)
- **En tant qu'admin**, je dois pouvoir **modifier une réservation** (dates, véhicule)
- **En tant qu'admin**, je dois pouvoir **supprimer une réservation**

#### Gestion des avis
- **En tant qu'admin**, je dois pouvoir **voir tous les avis** laissés par les utilisateurs
- **En tant qu'admin**, je dois pouvoir **modérer un avis** (le valider ou le rejeter)
- **En tant qu'admin**, je dois pouvoir **supprimer un avis** inapproprié

#### Tableau de bord
- **En tant qu'admin**, je dois pouvoir **voir un dashboard** avec les statistiques clés :
    - Nombre total de véhicules
    - Nombre total d'utilisateurs
    - Nombre de réservations en cours
    - Chiffre d'affaires du mois
    - Véhicules les plus loués
    - Taux d'occupation moyen

## Entités principales

### User
- id
- email (unique)
- password (hashé)
- firstName
- lastName
- phone
- roles (array)
- isActive (boolean)
- createdAt
- Relations : OneToMany avec Reservation et Review

### Vehicle
- id
- brand (marque)
- model
- year
- registrationNumber (immatriculation)
- mileage (kilométrage)
- pricePerDay
- description
- fuelType (essence, diesel, électrique, hybride)
- transmission (manuelle, automatique)
- seats (nombre de places)
- isAvailable (boolean)
- images (array ou relation avec VehicleImage)
- createdAt
- updatedAt
- Relations : ManyToOne avec Category, OneToMany avec Reservation et Review

### Category
- id
- name (citadine, SUV, berline, sport, utilitaire)
- description
- slug
- icon
- Relations : OneToMany avec Vehicle

### Reservation
- id
- startDate
- endDate
- totalPrice (calculé automatiquement)
- status (pending, confirmed, ongoing, completed, cancelled)
- createdAt
- Relations : ManyToOne avec User et Vehicle

### Review
- id
- rating (note sur 5)
- comment
- isModerated (boolean)
- createdAt
- Relations : ManyToOne avec User et Vehicle

## 🎲 Fixtures avec Faker

Créer des fixtures réalistes
