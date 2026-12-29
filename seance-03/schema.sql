DROP TABLE IF EXISTS prets;
DROP TABLE IF EXISTS equipements;

CREATE TABLE IF NOT EXISTS equipements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reference TEXT NOT NULL,
    designation TEXT NOT NULL,
    etat TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS prets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    equipement_id INTEGER NOT NULL,
    emprunteur TEXT NOT NULL,
    email TEXT NOT NULL,
    date_emprunt TEXT NOT NULL,
    date_retour_prevue TEXT NOT NULL,
    date_retour_effective TEXT,
    remarques TEXT,
    FOREIGN KEY (equipement_id) REFERENCES equipements(id)
);

INSERT INTO equipements (reference, designation, etat) VALUES
('VP-001', 'Videoprojecteur', 'Disponible'),
('PC-014', 'Ordinateur portable', 'Prêté'),
('RP-003', 'Raspberry Pi 4', 'Disponible'),
('CA-007', 'Camera', 'En panne');

INSERT INTO prets (equipement_id, emprunteur, email, date_emprunt, date_retour_prevue, remarques) VALUES
(2, 'MR Ranaivo', 'test1@gmail.com', '2026-12-10', '2026-12-25', 'Aifdsofjds'),
(1, 'MR Ranaivo 2', 'test2@gmail.com', '2026-12-01', '2026-12-05', 'reamrques be'),
(3, 'Farany', 'test3@gmail.com', '2026-12-12', '2026-12-20', 'farany');