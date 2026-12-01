-- 04_comptes_clients.sql — espace client (comptes + jetons + tentatives)
-- À exécuter UNE fois dans phpMyAdmin, avec le compte propriétaire de la base.

CREATE TABLE IF NOT EXISTS users (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  email          VARCHAR(254) NOT NULL UNIQUE,
  password_hash  VARCHAR(255) NOT NULL,              -- Argon2id / bcrypt
  prenom         VARCHAR(80)  NULL,
  nom            VARCHAR(80)  NULL,
  telephone      VARCHAR(20)  NULL,
  email_verified TINYINT(1)   NOT NULL DEFAULT 0,
  is_active      TINYINT(1)   NOT NULL DEFAULT 1,
  created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login     DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Jetons à usage unique : vérification d'adresse et réinitialisation de mot de passe.
-- Seul le HASH du jeton est stocké ; le jeton en clair ne circule que dans l'e-mail.
CREATE TABLE IF NOT EXISTS client_tokens (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NOT NULL,
  purpose    ENUM('verify','reset') NOT NULL,
  token_hash CHAR(64)  NOT NULL,
  expires_at DATETIME  NOT NULL,
  used_at    DATETIME  NULL,
  created_at DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_token (token_hash),
  INDEX idx_user (user_id, purpose)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tentatives de connexion client : verrouillage temporaire en cas de force brute.
CREATE TABLE IF NOT EXISTS client_attempts (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  email        VARCHAR(254) NOT NULL,
  ip           VARCHAR(45)  NOT NULL,
  success      TINYINT(1)   NOT NULL,
  attempted_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_lookup (success, attempted_at, email, ip)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Droits du compte « client » (à adapter au nom réel de la base et de l'utilisateur) :
--   GRANT SELECT, INSERT, UPDATE ON `armoniXXXX`.users           TO 'armoni_client'@'%';
--   GRANT SELECT, INSERT, UPDATE ON `armoniXXXX`.client_tokens   TO 'armoni_client'@'%';
--   GRANT SELECT, INSERT         ON `armoniXXXX`.client_attempts TO 'armoni_client'@'%';
--   GRANT SELECT                 ON `armoniXXXX`.contacts, demandes_production,
--                                  demandes_service, staff_management, staff_pizzaiolo
--                                TO 'armoni_client'@'%';
--   FLUSH PRIVILEGES;
