
CREATE DATABASE car_rental;

USE car_rental;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('client','agence','admin'),
    permis_photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agence_id INT,
    marque VARCHAR(100),
    modele VARCHAR(100),
    prix_jour DECIMAL(10,2),
    image VARCHAR(255),
    disponible BOOLEAN DEFAULT 1,
    FOREIGN KEY (agence_id) REFERENCES users(id)
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    car_id INT,
    date_debut DATE,
    date_fin DATE,
    statut ENUM('en_attente','acceptee','refusee','annulee') DEFAULT 'en_attente',
    paiement ENUM('non_paye','paye') DEFAULT 'non_paye',
    FOREIGN KEY (client_id) REFERENCES users(id),
    FOREIGN KEY (car_id) REFERENCES cars(id)
);

-- =========================
-- EXAMPLE DATA
-- =========================
-- All example accounts use this password: password

INSERT INTO users (id, nom, email, password, role, permis_photo) VALUES
(1, 'Admin Principal', 'admin@carrental.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'admin', ''),
(2, 'Agence Tunis Cars', 'agence.tunis@carrental.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'agence', ''),
(3, 'Agence Auto Plus', 'agence.autoplus@carrental.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'agence', ''),
(4, 'Ahmed Ben Ali', 'ahmed.client@carrental.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'client', 'permis_ahmed.png'),
(5, 'Mayssa Trabelsi', 'mayssa.client@carrental.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'client', 'permis_mayssa.png'),
(6, 'Sami Mansour', 'sami.client@carrental.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'client', 'permis_sami.png');

INSERT INTO cars (id, agence_id, marque, modele, prix_jour, image, disponible) VALUES
(1, 2, 'Toyota', 'Yaris', 85.00, 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=900', 1),
(2, 2, 'Volkswagen', 'Golf 8', 130.00, 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=900', 0),
(3, 2, 'Hyundai', 'i20', 95.00, 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=900', 1),
(4, 3, 'Renault', 'Clio', 90.00, 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=900', 1),
(5, 3, 'BMW', 'Serie 3', 220.00, 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=900', 0),
(6, 3, 'Mercedes-Benz', 'Classe A', 200.00, 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=900', 1);

INSERT INTO reservations (id, client_id, car_id, date_debut, date_fin, statut, paiement) VALUES
(1, 4, 2, '2026-05-20', '2026-05-24', 'acceptee', 'paye'),
(2, 5, 5, '2026-05-22', '2026-05-26', 'en_attente', 'non_paye'),
(3, 6, 1, '2026-06-01', '2026-06-03', 'acceptee', 'paye'),
(4, 4, 4, '2026-06-10', '2026-06-12', 'refusee', 'non_paye'),
(5, 5, 3, '2026-06-15', '2026-06-18', 'annulee', 'non_paye');