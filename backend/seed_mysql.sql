SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

INSERT INTO ecole (nomEcole) VALUES
  ('Faculté des Sciences'),('École Polytechnique'),
  ('Faculté de Droit'),('Faculté de Médecine'),('Institut de Technologie');

INSERT INTO utilisateur (nom,tell,email,password,role) VALUES
  ('Administrateur','0340000000','admin@cite.mg','admin123','admin'),
  

INSERT INTO logement (placeDisponible,placeTotal,etatLogement) VALUES
  (0,6,'actif'),(0,6,'actif'),(4,8,'actif'),(6,6,'actif');

INSERT INTO chambre (placeDisponibleChambre,placeTotalChambre,etatChambre,numLogement) VALUES
  (0,3,'actif',1),(0,3,'actif',1),
  (0,3,'actif',2),(0,3,'actif',2),
  (2,4,'actif',3),(2,4,'actif',3),
  (3,3,'actif',4),(3,3,'actif',4);

SET FOREIGN_KEY_CHECKS = 1;
