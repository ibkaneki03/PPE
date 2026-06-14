DROP DATABASE IF EXISTS fc_gotham;
CREATE DATABASE fc_gotham;
USE fc_gotham;

CREATE TABLE equipe (
    idEquipe INT(5) NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50),
    categorie VARCHAR(50),
    PRIMARY KEY (idEquipe)
);

CREATE TABLE joueur (
    idJoueur INT(5) NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    poste VARCHAR(50),
    numero INT(5),
    idEquipe INT(5),
    PRIMARY KEY (idJoueur),
    FOREIGN KEY (idEquipe) REFERENCES equipe(idEquipe) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE personnel (
    idPersonnel INT(5) NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    fonction VARCHAR(50),
    tel VARCHAR(50),
    PRIMARY KEY (idPersonnel)
);

CREATE TABLE entrainement (
    idEntrainement INT(5) NOT NULL AUTO_INCREMENT,
    dateheure DATETIME,
    duree INT(5),
    lieu VARCHAR(50),
    idEquipe INT(5),
    idPersonnel INT(5),
    PRIMARY KEY (idEntrainement),
    FOREIGN KEY (idEquipe) REFERENCES equipe(idEquipe) ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (idPersonnel) REFERENCES personnel(idPersonnel) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Table de liaison N-N : presence des joueurs aux entrainements
CREATE TABLE participer (
    idJoueur INT(5) NOT NULL,
    idEntrainement INT(5) NOT NULL,
    PRIMARY KEY (idJoueur, idEntrainement),
    FOREIGN KEY (idJoueur) REFERENCES joueur(idJoueur) ON DELETE CASCADE,
    FOREIGN KEY (idEntrainement) REFERENCES entrainement(idEntrainement) ON DELETE CASCADE
);

CREATE TABLE utilisateur (
    idutilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50),
    email VARCHAR(100) UNIQUE,
    mdp VARCHAR(255),
    role VARCHAR(20) DEFAULT 'entraineur'
);

-- Comptes (mots de passe haches avec password_hash / bcrypt)
INSERT INTO utilisateur (nom, email, mdp, role) VALUES
  ('Administrateur', 'admin@fcgotham.com', '$2y$10$voyj7gw7zyRDlRVwPZcM8.IHWgmQd2j9z8XavSofBFTyUbN4sOx5q', 'admin'),
  ('Entraineur',     'coach@fcgotham.com', '$2y$10$VJL9Q52HncdVSbGWXCDki.KkOMRoVvt6xZ6/JbiMzejd6k75AZCrC', 'entraineur');

-- Jeux d'essai
INSERT INTO equipe (nom, categorie) VALUES ('Seniors A','Seniors'), ('U17','Jeunes');
INSERT INTO personnel (nom, prenom, fonction, tel) VALUES ('Wayne','Bruce','Entraineur principal','0600000000');
INSERT INTO joueur (nom, prenom, poste, numero, idEquipe) VALUES
  ('Kent','Clark','Attaquant',9,1),
  ('Gordon','James','Defenseur',4,1),
  ('Prince','Diana','Milieu',6,2);
INSERT INTO entrainement (dateheure, duree, lieu, idEquipe, idPersonnel)
VALUES ('2026-06-20 18:00:00',90,'Stade municipal',1,1),
       ('2026-06-27 18:00:00',90,'Gymnase',1,1);
INSERT INTO participer (idJoueur, idEntrainement) VALUES (1,1),(2,1);
