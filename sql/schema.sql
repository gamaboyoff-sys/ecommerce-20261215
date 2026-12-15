-- sql/schema.sql : création des tables et données de test

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER NOT NULL DEFAULT 5,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

-- Men's (categorie 1)
INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'Veste légère pour le printemps, coupe classique et tissu respirant.', 5, 'men-01.jpg', 1),
('Air Force 1 X',   90.00, 'Baskets montantes confortables, semelle épaisse pour tous les jours.', 4, 'men-02.jpg', 1),
('Love Nana ''20', 150.00, 'Pièce de la collection 2020, finitions soignées et matière premium.', 5, 'men-03.jpg', 1);

-- Women's (categorie 2)
INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('New Green Jacket',  75.00, 'Veste verte tendance, idéale pour les journées fraîches.', 5, 'women-01.jpg', 2),
('Classic Dress',     45.00, 'Robe simple et élégante, facile à associer.', 4, 'women-02.jpg', 2),
('Spring Collection', 130.00, 'Ensemble de la collection de printemps, tissu fluide.', 3, 'women-03.jpg', 2);

-- Kid's (categorie 3)
INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('School Collection', 80.00, 'Tenue résistante pour l''école, lavable en machine.', 4, 'kid-01.jpg', 3),
('Summer Cap',        12.00, 'Casquette légère pour protéger du soleil.', 5, 'kid-02.jpg', 3),
('Classic Kid',       30.00, 'Haut confortable en coton doux pour les enfants.', 4, 'kid-03.jpg', 3);
