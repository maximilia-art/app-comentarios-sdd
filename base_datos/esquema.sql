CREATE TABLE comentarios (
    id INT NOT NULL AUTO_INCREMENT,
    autor VARCHAR(50) NOT NULL,
    contenido VARCHAR(500) NOT NULL,
    fechaCreacion DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARACTER SET=utf8mb4;

CREATE TABLE respuestas (
    id INT NOT NULL AUTO_INCREMENT,
    comentarioPadre INT NOT NULL,
    autor VARCHAR(50) NOT NULL,
    contenido VARCHAR(500) NOT NULL,
    fechaCreacion DATETIME NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_respuestas_comentarios
        FOREIGN KEY (comentarioPadre) REFERENCES comentarios (id)
) ENGINE=InnoDB DEFAULT CHARACTER SET=utf8mb4;
