
CREATE DATABASE IF NOT EXISTS agenda_osis
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE agenda_osis;

CREATE TABLE IF NOT EXISTS agenda (
    id              INT(11) NOT NULL AUTO_INCREMENT,
    nama_kegiatan   VARCHAR(150) NOT NULL,
    tanggal         DATE NOT NULL,
    tempat          VARCHAR(200) NOT NULL,
    penanggung_jawab VARCHAR(100) NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

