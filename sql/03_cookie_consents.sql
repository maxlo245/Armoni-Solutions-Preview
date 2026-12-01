-- 03_cookie_consents.sql — preuve du choix cookies (RGPD art. 7.1)
-- À exécuter UNE fois dans phpMyAdmin, avec le compte propriétaire de la base.
-- Aucune donnée personnelle en clair : l'IP est hachée avec un sel, l'agent
-- utilisateur est tronqué et sert uniquement à distinguer les navigateurs.

CREATE TABLE IF NOT EXISTS cookie_consents (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  choice         ENUM('accept','refuse') NOT NULL,
  policy_version VARCHAR(20)  NOT NULL,
  ip_hash        CHAR(64)     NOT NULL,
  user_agent     VARCHAR(180) NULL,
  consented_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_choice_date (choice, consented_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
