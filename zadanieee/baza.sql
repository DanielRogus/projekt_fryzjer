CREATE DATABASE rezerwacje;

USE rezerwacje;

CREATE TABLE wizyty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    imie_nazwisko VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    data_wizyty DATE NOT NULL,
    godzina_wizyty TIME NOT NULL,
    usluga VARCHAR(100) NOT NULL
);