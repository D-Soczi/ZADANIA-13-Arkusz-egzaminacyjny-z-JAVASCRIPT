CREATE DATABASE wypozyczalniadb;
USE wypozyczalniadb;

CREATE TABLE ksiazka (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tytul VARCHAR(100),
    autor VARCHAR(100),
    rok INT,
    dostepnosc INT DEFAULT 1
);

INSERT INTO ksiazka VALUES
(NULL, 'Chlopi', 'Wladyslaw Reymont', 1904, 1),
(NULL, 'Quo Vadis', 'Henryk Sienkiewicz', 1896, 1),
(NULL, 'Ferdydurke', 'Witold Gombrowicz', 1937, 1),
(NULL, 'Solaris', 'Stanislaw Lem', 1961, 1),
(NULL, 'Kamienie na szaniec', 'Aleksander Kaminski', 1943, 1),
(NULL, 'Medaliony', 'Zofia Nalkowska', 1946, 1);

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50),
    haslo VARCHAR(50)
);

INSERT INTO admin VALUES (NULL, 'Admin', '1910');