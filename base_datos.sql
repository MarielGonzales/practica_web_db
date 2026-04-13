CREATE TABLE equipos_laboratorio (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero_serie VARCHAR(50) UNIQUE,
    nombre_equipo VARCHAR(100),
    tipo ENUM('Computadora', 'Proyector', 'Servidor', 'Redes'),
    fecha_adquisicion DATE,
    estado_operativo TINYINT(1)
)

CREATE TABLE eventos_academicos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo_evento VARCHAR(150),
    descripcion TEXT,
    fecha_evento DATETIME,
    modalidad ENUM('Presencial', 'Virtual', 'Híbrido'),
    cupo_maximo INT
)