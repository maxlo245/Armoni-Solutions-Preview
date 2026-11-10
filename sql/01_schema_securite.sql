-- 01_schema_securite.sql — tables nécessaires à la sécurisation (MySQL 5.7+ / MariaDB 10.3+)
-- À exécuter UNE fois dans phpMyAdmin (compte propriétaire de la base).

CREATE TABLE IF NOT EXISTS admin_users (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username       VARCHAR(50)  NOT NULL UNIQUE,
  password_hash  VARCHAR(255) NOT NULL,              -- Argon2id / bcrypt, jamais le mot de passe
  totp_secret    VARCHAR(64)  NOT NULL,              -- secret 2FA (cf. note de sécurité du rapport)
  last_totp_step BIGINT       NULL,                  -- anti-rejeu du code à 6 chiffres
  is_active      TINYINT(1)   NOT NULL DEFAULT 1,
  last_login     DATETIME     NULL,
  created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS login_attempts (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username     VARCHAR(50)  NOT NULL,
  ip           VARCHAR(45)  NOT NULL,
  success      TINYINT(1)   NOT NULL,
  attempted_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_lookup (success, attempted_at, username, ip)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Journal d'audit des actions admin (remplace Admins/admin_access.log)
CREATE TABLE IF NOT EXISTS admin_audit (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  admin_id   INT UNSIGNED NOT NULL,
  action     VARCHAR(40)  NOT NULL,
  table_name VARCHAR(40)  NULL,
  record_id  INT UNSIGNED NULL,
  ip         VARCHAR(45)  NOT NULL,
  created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Preuve du consentement (RGPD art. 7.1) sans collecter de donnée personnelle supplémentaire
CREATE TABLE IF NOT EXISTS consent_log (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  form_name      VARCHAR(40)  NOT NULL,              -- ex. 'contact', 'staff_management'
  record_id      INT UNSIGNED NULL,                  -- id de la demande concernée
  policy_version VARCHAR(20)  NOT NULL,              -- version de la politique acceptée
  consented_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_form (form_name, consented_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Les colonnes csrf_token des tables staff_* sont inutiles (un jeton CSRF est lié à la session,
-- pas à la donnée) : à supprimer après sauvegarde, p. ex. :
--   ALTER TABLE staff_pizzaiolo DROP COLUMN csrf_token;
--   ALTER TABLE demandes_production DROP COLUMN csrf_token;
