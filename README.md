# GameHub

Application web Symfony de gestion de jeux de société, de soirées ludiques et de réservations.

## Fonctionnalités

- Consultation du catalogue des jeux
- Consultation des prochaines soirées
- Inscription et connexion des utilisateurs
- Réservation d'une place à une soirée
- Consultation et annulation des réservations
- Interface d'administration avec EasyAdmin
- Gestion des jeux, catégories, soirées, utilisateurs et réservations


## Installation

1. Cloner le projet :

```bash
git clone https://github.com/Mael-Gvt/GameHub.git
cd GameHub
```

2. Installer les dépendances PHP :

```bash
composer install
```

3. Configurer l'environnement local dans `.env.local` :

Pour MySQL :

```dotenv
APP_SECRET=changez_cette_valeur
DATABASE_URL="mysql://utilisateur:mot_de_passe@127.0.0.1:3306/gamehub?serverVersion=8.0.32&charset=utf8mb4"
```

4. Créer la base de données et appliquer les migrations :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Le catalogue reste vide après l'installation : les jeux, catégories et soirées peuvent être ajoutés depuis l'espace d'administration.

## Lancement

Avec Symfony CLI :

```bash
symfony server:start
```

L'application est alors disponible sur `https://localhost:8000` ou sur l'adresse indiquée par Symfony CLI.

Puis ouvrir `http://127.0.0.1:8000`.

## Utilisation

Les principales pages sont :

Page | URL 
Soirées | `/soirees`
Jeux | `/jeux`
Connexion | `/login`
Inscription | `/enregistrement`
Mes réservations | `/reservation`
Administration | `/admin`

Pour accéder à l'administration, l'utilisateur doit avoir le rôle `ROLE_ADMIN`.

## Base de données

CREATE TABLE Utilisateur(
   id_utilisateur INT AUTO_INCREMENT,
   nom VARCHAR(50)  NOT NULL,
   prenom VARCHAR(50)  NOT NULL,
   email VARCHAR(100)  NOT NULL,
   roles JSON NOT NULL,
   mdp VARCHAR(255)  NOT NULL,
   PRIMARY KEY(id_utilisateur),
   UNIQUE(email),
   UNIQUE(mdp)
);

CREATE TABLE Jeu(
   id_jeu INT AUTO_INCREMENT,
   titre VARCHAR(100)  NOT NULL,
   description VARCHAR(255)  NOT NULL,
   nbJoueurs VARCHAR(50)  NOT NULL,
   dureeMoyenne VARCHAR(50)  NOT NULL,
   ageMinimum VARCHAR(50)  NOT NULL,
   PRIMARY KEY(id_jeu),
   UNIQUE(titre)
);

CREATE TABLE Soiree(
   id_soiree INT AUTO_INCREMENT,
   nom VARCHAR(50)  NOT NULL,
   date_ DATETIME NOT NULL,
   nbMaxParticipants INT NOT NULL,
   id_jeu INT NOT NULL,
   PRIMARY KEY(id_soiree),
   FOREIGN KEY(id_jeu) REFERENCES Jeu(id_jeu)
);

CREATE TABLE Categorie(
   id_categorie INT AUTO_INCREMENT,
   nom VARCHAR(50)  NOT NULL,
   PRIMARY KEY(id_categorie)
);

CREATE TABLE Reservation(
   id_reservation INT AUTO_INCREMENT,
   dateReservation DATETIME NOT NULL,
   id_soiree INT NOT NULL,
   id_utilisateur INT NOT NULL,
   PRIMARY KEY(id_reservation),
   FOREIGN KEY(id_soiree) REFERENCES Soiree(id_soiree),
   FOREIGN KEY(id_utilisateur) REFERENCES Utilisateur(id_utilisateur)
);
