-- ============================================================
--  SCHOLIA - Base de données Bachelor CDA
--  Moteur : MySQL / MariaDB
-- ============================================================

CREATE DATABASE IF NOT EXISTS scholia
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE scholia;

-- ------------------------------------------------------------
--  TABLE : promotions
--  Une promotion = une année scolaire (ex: 2024-2025)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS promotions (
    id          INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100)    NOT NULL,               -- ex: "Promo 2024-2025"
    annee_debut YEAR            NOT NULL,
    annee_fin   YEAR            NOT NULL,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  TABLE : etudiants
--  Un étudiant appartient à une promotion (N..1)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS etudiants (
    id           INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    prenom       VARCHAR(100)    NOT NULL,
    nom          VARCHAR(100)    NOT NULL,
    email        VARCHAR(150)    NOT NULL UNIQUE,
    specialite   VARCHAR(150)    NOT NULL DEFAULT 'Développeur Web',
    statut       ENUM('Actif','En alternance','Diplômé','Abandonné')
                                 NOT NULL DEFAULT 'Actif',
    photo        VARCHAR(255)    DEFAULT NULL,          -- chemin relatif vers Assets/eleves/
    linkedin     VARCHAR(255)    DEFAULT NULL,
    github       VARCHAR(255)    DEFAULT NULL,
    promotion_id INT UNSIGNED    NOT NULL,
    created_at   TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
                                 ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_etudiant_promotion
        FOREIGN KEY (promotion_id)
        REFERENCES promotions(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  TABLE : messages
--  Messages reçus via le formulaire de contact
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS messages (
    id         INT UNSIGNED    AUTO_INCREMENT PRIMARY KEY,
    prenom     VARCHAR(100)    NOT NULL,
    nom        VARCHAR(100)    NOT NULL,
    email      VARCHAR(150)    NOT NULL,
    sujet      ENUM('inscription','partenariat','info','autre')
                               NOT NULL DEFAULT 'autre',
    contenu    TEXT            NOT NULL,
    lu         TINYINT(1)      NOT NULL DEFAULT 0,      -- 0 = non lu, 1 = lu
    created_at TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  DONNÉES DE TEST
-- ------------------------------------------------------------

INSERT INTO promotions (nom, annee_debut, annee_fin)
VALUES ('Promo 2024-2025', 2024, 2025);

INSERT INTO etudiants (prenom, nom, email, specialite, statut, photo, promotion_id) VALUES
('Alice',   'Martin',   'alice.martin@scholia.fr',   'Développeur Web',       'Actif',          'eleve1.jpg',  1),
('Baptiste','Dupont',   'baptiste.dupont@scholia.fr','Développeur Mobile',    'En alternance',  'eleve2.jpg',  1),
('Clara',   'Bernard',  'clara.bernard@scholia.fr',  'UX/UI Designer',        'Actif',          'eleve3.jpg',  1),
('David',   'Leroy',    'david.leroy@scholia.fr',    'Chef de projet',        'Actif',          'eleve4.jpg',  1),
('Emma',    'Moreau',   'emma.moreau@scholia.fr',    'Développeur Full-Stack','En alternance',  'eleve5.jpg',  1),
('Florian', 'Simon',    'florian.simon@scholia.fr',  'Data Analyst',          'Actif',          'eleve6.jpg',  1),
('Gaëlle',  'Laurent',  'gaelle.laurent@scholia.fr', 'Développeur Back-End',  'Actif',          'eleve7.jpg',  1),
('Hugo',    'Michel',   'hugo.michel@scholia.fr',    'Développeur Web',       'Actif',          'eleve8.jpg',  1),
('Inès',    'Garcia',   'ines.garcia@scholia.fr',    'Commerce Digital',      'En alternance',  'eleve9.jpg',  1),
('Jules',   'Roux',     'jules.roux@scholia.fr',     'Développeur Full-Stack','Actif',          'eleve10.jpg', 1),
('Léa',     'Fontaine', 'lea.fontaine@scholia.fr',   'Marketing & Dev',       'Actif',          'eleve11.jpg', 1),
('Maxime',  'Girard',   'maxime.girard@scholia.fr',  'Développeur Web',       'Actif',          'eleve12.jpg', 1);

INSERT INTO messages (prenom, nom, email, sujet, contenu) VALUES
('Jean',  'Dupont', 'jean.dupont@email.fr',   'inscription', 'Bonjour, je souhaite des informations sur les inscriptions pour la prochaine rentrée.'),
('Marie', 'Martin', 'marie.martin@email.fr',  'partenariat', 'Notre entreprise souhaite proposer des alternances à vos étudiants CDA.');
