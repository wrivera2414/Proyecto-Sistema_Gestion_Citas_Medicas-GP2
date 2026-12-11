CREATE TABLE IF NOT EXISTS bitacora_citas (
    id_bitacora BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_cita INT NOT NULL,
    id_usuario INT NOT NULL,
    accion VARCHAR(16) NOT NULL,
    estado_anterior VARCHAR(16) NULL,
    estado_nuevo VARCHAR(16) NOT NULL,
    registrado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_bitacora),
    KEY idx_bitacora_cita (id_cita, registrado_en)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
