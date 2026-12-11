CREATE DATABASE IF NOT EXISTS tp_crud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp_crud;

DROP TABLE IF EXISTS etudiants;
CREATE TABLE etudiants (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nom        VARCHAR(60)  NOT NULL,
    prenom     VARCHAR(60)  NOT NULL,
    email      VARCHAR(120) NOT NULL UNIQUE,
    telephone  VARCHAR(20)  DEFAULT NULL,
    filiere    VARCHAR(80)  NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO etudiants (nom, prenom, email, telephone, filiere) VALUES
('Alaoui',  'Sara',   'sara.alaoui@example.com',   '0612345678', 'Génie Informatique'),
('Bennani', 'Youssef','youssef.bennani@example.com','0623456789', 'Génie Industriel'),
('Cherkaoui','Imane', 'imane.cherkaoui@example.com','0634567890', 'Génie Civil'),
('Darif',   'Omar',   'omar.darif@example.com',     NULL,         'Génie Électrique');
