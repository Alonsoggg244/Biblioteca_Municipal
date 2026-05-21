CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca;

CREATE TABLE Socis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    telefon VARCHAR(15),
    email VARCHAR(100) UNIQUE,
    data_alta DATE NOT NULL,
    actiu TINYINT(1) DEFAULT 1
);

CREATE TABLE Llibres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titol VARCHAR(200) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    any_publicacio YEAR,
    num_exemplars INT NOT NULL DEFAULT 1
);

CREATE TABLE Prestecs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data_prestec DATE NOT NULL,
    data_retorn_prevista DATE NOT NULL,
    data_retorn_real DATE NULL,
    id_soci INT NOT NULL,
    id_llibre INT NOT NULL,
    FOREIGN KEY (id_soci) REFERENCES Socis(id),
    FOREIGN KEY (id_llibre) REFERENCES Llibres(id)
);

-- Datos de prueba: Socios
INSERT INTO Socis (nom, telefon, email, data_alta, actiu) VALUES
('Ana García López', '612345678', 'ana.garcia@email.com', '2023-01-15', 1),
('Carlos Martínez Ruiz', '623456789', 'carlos.martinez@email.com', '2023-03-22', 1),
('María Fernández Gómez', '634567890', 'maria.fernandez@email.com', '2023-05-10', 1),
('José Sánchez Pérez', '645678901', 'jose.sanchez@email.com', '2023-07-08', 0),
('Laura Torres Díaz', '656789012', 'laura.torres@email.com', '2024-01-20', 1),
('Pedro Ramírez Vega', '667890123', 'pedro.ramirez@email.com', '2024-03-14', 1),
('Sofía Jiménez Castro', '678901234', 'sofia.jimenez@email.com', '2024-06-01', 1);

-- Datos de prueba: Libros
INSERT INTO Llibres (titol, autor, isbn, any_publicacio, num_exemplars) VALUES
('Don Quijote de la Mancha', 'Miguel de Cervantes', '978-84-376-0494-7', 1605, 3),
('Cien años de soledad', 'Gabriel García Márquez', '978-84-397-0208-5', 1967, 2),
('El nombre de la rosa', 'Umberto Eco', '978-84-350-1530-7', 1980, 2),
('1984', 'George Orwell', '978-84-233-0799-2', 1949, 3),
('Harry Potter y la piedra filosofal', 'J.K. Rowling', '978-84-9838-568-8', 1997, 4),
('El Principito', 'Antoine de Saint-Exupéry', '978-84-261-3673-4', 1943, 3),
('Sapiens: De animales a dioses', 'Yuval Noah Harari', '978-84-9992-303-1', 2011, 2),
('La sombra del viento', 'Carlos Ruiz Zafón', '978-84-08-04113-1', 2001, 3),
('Orgullo y prejuicio', 'Jane Austen', '978-84-376-0272-1', 1813, 2),
('El código Da Vinci', 'Dan Brown', '978-84-08-04977-9', 2003, 2);

-- Datos de prueba: Préstamos (algunos devueltos, algunos activos)
INSERT INTO Prestecs (data_prestec, data_retorn_prevista, data_retorn_real, id_soci, id_llibre) VALUES
('2025-01-10', '2025-01-25', '2025-01-23', 1, 1),
('2025-02-05', '2025-02-20', '2025-02-18', 2, 3),
('2025-03-01', '2025-03-16', '2025-03-20', 3, 5),
('2025-04-10', '2025-04-25', '2025-04-24', 1, 7),
('2025-05-01', '2025-05-16', NULL, 5, 2),
('2025-05-03', '2025-05-18', NULL, 6, 4),
('2025-05-05', '2025-05-20', NULL, 7, 8),
('2025-05-06', '2025-05-21', NULL, 3, 10);
