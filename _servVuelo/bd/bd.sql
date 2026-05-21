CREATE DATABASE IF NOT EXISTS vuelos;
USE vuelos;

CREATE TABLE aeropuerto (
    codaeropuerto VARCHAR(10) PRIMARY KEY,
    nombre VARCHAR(20),
    ciudad VARCHAR(20),
    pais VARCHAR(20),
    tasa INT(11)
);

CREATE TABLE vuelo (
    identificador VARCHAR(10) PRIMARY KEY,
    aeropuertoorigen VARCHAR(10),
    aeropuertodestino VARCHAR(10),
    tipovuelo VARCHAR(15),
    fechavuelo DATE,
    descuento INT(11),
    FOREIGN KEY (aeropuertoorigen) REFERENCES aeropuerto(codaeropuerto),
    FOREIGN KEY (aeropuertodestino) REFERENCES aeropuerto(codaeropuerto)
);

CREATE TABLE pasajero (
    pasajerocod INT(11) AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30),
    tlf VARCHAR(10),
    direccion VARCHAR(40),
    pais VARCHAR(15)
);

CREATE TABLE pasaje (
    idpasaje INT(11) AUTO_INCREMENT PRIMARY KEY,
    pasajerocod INT(11),
    identificador VARCHAR(10),
    numasiento INT(11),
    clase VARCHAR(10),
    pvp FLOAT,
    FOREIGN KEY (pasajerocod) REFERENCES pasajero(pasajerocod),
    FOREIGN KEY (identificador) REFERENCES vuelo(identificador),
    -- Un pasajero no puede estar dos veces en el mismo vuelo
    UNIQUE (pasajerocod, identificador)
);

INSERT INTO aeropuerto VALUES ('MAD', 'Barajas', 'Madrid', 'España', 20), ('JFK', 'John F. Kennedy', 'NY', 'USA', 50);
INSERT INTO vuelo VALUES ('IBE01', 'MAD', 'JFK', 'Internacional', '2024-05-20', 0);
INSERT INTO pasajero VALUES (1, 'JUAN PEREZ', '600111222', 'Calle Falsa 123', 'España');