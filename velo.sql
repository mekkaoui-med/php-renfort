
-- Base d'entraînement : location de vélos à Nador
-- Recharge ce fichier au début de chaque atelier pour repartir des mêmes données.
-- Montants en centimes (8000 = 80 MAD).

-- Create the database separately if it doesn't exist:
-- CREATE DATABASE velo_nador;

-- Connect to velo_nador before executing the rest of this script.

DROP TABLE IF EXISTS paiements;
DROP TABLE IF EXISTS locations;
DROP TABLE IF EXISTS velos;

CREATE TABLE velos (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    modele VARCHAR(50) NOT NULL,
    reference VARCHAR(10) NOT NULL UNIQUE,
    prix_jour INTEGER NOT NULL
);

CREATE TABLE locations (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    velo_id INTEGER NOT NULL,
    client VARCHAR(50) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    prix_total INTEGER NOT NULL,
    FOREIGN KEY (velo_id) REFERENCES velos(id)
);

CREATE TABLE paiements (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    location_id INTEGER NOT NULL,
    montant INTEGER NOT NULL,
    date_paiement DATE NOT NULL,
    FOREIGN KEY (location_id) REFERENCES locations(id)
);

INSERT INTO velos (modele, reference, prix_jour) VALUES
('VTT Rockrider', 'VEL-001', 8000),
('Vélo de ville', 'VEL-002', 5000),
('Vélo électrique', 'VEL-003', 15000),
('Vélo enfant', 'VEL-004', 3000),
('VTT Trek', 'VEL-005', 12000);

INSERT INTO locations (velo_id, client, date_debut, date_fin, prix_total) VALUES
(1, 'Amine', '2026-12-20', '2026-12-22', 24000),
(3, 'Sara', '2026-12-26', '2026-12-27', 30000),
(1, 'Yassine', '2026-12-28', '2026-12-28', 8000),
(2, 'Salma', '2027-01-02', '2027-01-04', 15000);

INSERT INTO paiements (location_id, montant, date_paiement) VALUES
(1, 10000, '2026-12-20'),
(1, 14000, '2026-12-22'),
(2, 10000, '2026-12-26');
