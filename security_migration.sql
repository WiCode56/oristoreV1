-- Run once against an existing OriStore database before deploying password_hash() support.
ALTER TABLE user MODIFY password VARCHAR(255) NOT NULL;

CREATE TABLE IF NOT EXISTS auth_attempts (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    ip_hash CHAR(64) NOT NULL,
    attempted_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_auth_attempts_ip_time (ip_hash, attempted_at),
    KEY idx_auth_attempts_time (attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;