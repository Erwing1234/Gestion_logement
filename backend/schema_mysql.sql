SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS realiser;
DROP TABLE IF EXISTS gerer;
DROP TABLE IF EXISTS habiter;
DROP TABLE IF EXISTS demande;
DROP TABLE IF EXISTS chambre;
DROP TABLE IF EXISTS logement;
DROP TABLE IF EXISTS etudiant;
DROP TABLE IF EXISTS ecole;
DROP TABLE IF EXISTS utilisateur;

CREATE TABLE ecole (
    numEcole INT AUTO_INCREMENT PRIMARY KEY,
    nomEcole VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE utilisateur (
    numUtilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom   VARCHAR(100) NOT NULL,
    tell  VARCHAR(20),
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role  VARCHAR(50) NOT NULL DEFAULT 'agent'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE etudiant (
    numEtudiant    INT AUTO_INCREMENT PRIMARY KEY,
    nomEtudiant    VARCHAR(100) NOT NULL,
    prenoms        VARCHAR(150) NOT NULL,
    anneeNaissance DATE NOT NULL,
    numCin         VARCHAR(12),
    villeOriginaire VARCHAR(100),
    estExclus      TINYINT(1) NOT NULL DEFAULT 0,
    niveau         VARCHAR(5) NOT NULL,
    situation      VARCHAR(20),
    sexe           CHAR(1) NOT NULL,
    email          VARCHAR(150),
    numEcole       INT NOT NULL,
    FOREIGN KEY (numEcole) REFERENCES ecole(numEcole)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE logement (
    numLogement     INT AUTO_INCREMENT PRIMARY KEY,
    placeDisponible INT NOT NULL DEFAULT 0,
    placeTotal      INT NOT NULL DEFAULT 0,
    etatLogement    VARCHAR(20) NOT NULL DEFAULT 'actif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE chambre (
    numChambre             INT AUTO_INCREMENT PRIMARY KEY,
    placeDisponibleChambre INT NOT NULL DEFAULT 0,
    placeTotalChambre      INT NOT NULL DEFAULT 0,
    etatChambre            VARCHAR(20) NOT NULL DEFAULT 'actif',
    numLogement            INT NOT NULL,
    FOREIGN KEY (numLogement) REFERENCES logement(numLogement)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE demande (
    numDemande  INT AUTO_INCREMENT PRIMARY KEY,
    dateDemande DATE NOT NULL DEFAULT (CURRENT_DATE),
    etatDemande VARCHAR(20) NOT NULL DEFAULT 'attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE habiter (
    numEtudiant         INT NOT NULL PRIMARY KEY,
    numLogement         INT NOT NULL,
    numChambre          INT NOT NULL,
    debutInscription    DATE NOT NULL DEFAULT (CURRENT_DATE),
    debutRenouvellement DATE,
    FOREIGN KEY (numEtudiant) REFERENCES etudiant(numEtudiant),
    FOREIGN KEY (numLogement) REFERENCES logement(numLogement),
    FOREIGN KEY (numChambre)  REFERENCES chambre(numChambre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE realiser (
    numEtudiant INT NOT NULL,
    numDemande  INT NOT NULL,
    PRIMARY KEY (numEtudiant, numDemande),
    FOREIGN KEY (numEtudiant) REFERENCES etudiant(numEtudiant),
    FOREIGN KEY (numDemande)  REFERENCES demande(numDemande)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE gerer (
    numUtilisateur INT NOT NULL,
    numDemande     INT NOT NULL,
    dateGestion    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (numUtilisateur, numDemande),
    FOREIGN KEY (numUtilisateur) REFERENCES utilisateur(numUtilisateur),
    FOREIGN KEY (numDemande)     REFERENCES demande(numDemande)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE INDEX idx_etudiant_exclus  ON etudiant(estExclus);
CREATE INDEX idx_demande_etat     ON demande(etatDemande);
CREATE INDEX idx_demande_date     ON demande(dateDemande);
CREATE INDEX idx_chambre_logement ON chambre(numLogement);
CREATE INDEX idx_habiter_logement ON habiter(numLogement);
CREATE INDEX idx_habiter_chambre  ON habiter(numChambre);

SET FOREIGN_KEY_CHECKS = 1;
