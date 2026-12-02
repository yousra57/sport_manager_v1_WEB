/*
CREATE TABLE IF NOT EXISTS coach_session (
    jeton_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
    id_coach INT NOT NULL,
    expire_a BIGINT UNSIGNED NOT NULL,
    INDEX (id_coach, expire_a),
    FOREIGN KEY (id_coach) REFERENCES coach(id_coach) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS coach_connexion_limite (
    source_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
    fenetre BIGINT UNSIGNED NOT NULL,
    tentatives TINYINT UNSIGNED NOT NULL
) ENGINE=InnoDB;
*/
