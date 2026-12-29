DROP TABLE IF EXISTS accessoires;

CREATE TABLE accessoires (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prix_jour INTEGER NOT NULL,
    stock INTEGER NOT null
);

INSERT INTO accessoires (nom, prix_jour,stock) VALUES 
('Casque', 1000, 10),
('Antivol', 500, 8),
('Siège enfant', 2000, 0.);