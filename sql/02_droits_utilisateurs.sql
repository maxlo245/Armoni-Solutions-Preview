-- 02_droits_utilisateurs.sql — principe du moindre privilège
-- Remplacer `armonits` par le nom de la base et CHANGER_ME_* par des mots de passe longs et uniques.
-- ATTENTION : l'hébergement mutualisé OVH n'autorise généralement PAS CREATE USER (un seul
-- utilisateur par base). Dans ce cas : voir le rapport, section « Droits utilisateurs ».

-- 1) Compte des formulaires publics : il ne sait QU'AJOUTER des lignes.
--    Une faille d'injection sur un formulaire ne permet donc ni lecture, ni modification, ni suppression.
CREATE USER IF NOT EXISTS 'armoni_web'@'%' IDENTIFIED BY 'CHANGER_ME_WEB';
GRANT INSERT ON armonits.contacts            TO 'armoni_web'@'%';
GRANT INSERT ON armonits.demandes_service    TO 'armoni_web'@'%';
GRANT INSERT ON armonits.demandes_production TO 'armoni_web'@'%';
GRANT INSERT ON armonits.staff_management    TO 'armoni_web'@'%';
GRANT INSERT ON armonits.staff_pizzaiolo     TO 'armoni_web'@'%';
GRANT INSERT ON armonits.logs_formulaires    TO 'armoni_web'@'%';
GRANT INSERT ON armonits.consent_log         TO 'armoni_web'@'%';

-- 2) Compte du dashboard : gère les demandes + son propre journal, rien d'autre (aucun DDL).
CREATE USER IF NOT EXISTS 'armoni_admin'@'%' IDENTIFIED BY 'CHANGER_ME_ADMIN';
GRANT SELECT, UPDATE, DELETE ON armonits.contacts            TO 'armoni_admin'@'%';
GRANT SELECT, UPDATE, DELETE ON armonits.demandes_service    TO 'armoni_admin'@'%';
GRANT SELECT, UPDATE, DELETE ON armonits.demandes_production TO 'armoni_admin'@'%';
GRANT SELECT, UPDATE, DELETE ON armonits.staff_management    TO 'armoni_admin'@'%';
GRANT SELECT, UPDATE, DELETE ON armonits.staff_pizzaiolo     TO 'armoni_admin'@'%';
GRANT SELECT, DELETE         ON armonits.logs_formulaires    TO 'armoni_admin'@'%';
GRANT SELECT, UPDATE (last_totp_step, last_login) ON armonits.admin_users TO 'armoni_admin'@'%';
GRANT SELECT, INSERT, DELETE ON armonits.login_attempts      TO 'armoni_admin'@'%';
GRANT SELECT, INSERT, DELETE ON armonits.admin_audit         TO 'armoni_admin'@'%';
GRANT SELECT, DELETE         ON armonits.consent_log         TO 'armoni_admin'@'%';

-- Le compte propriétaire (celui d'OVH / phpMyAdmin) ne doit plus servir à l'application :
-- il reste réservé à l'administration (création de tables, sauvegardes).
FLUSH PRIVILEGES;

-- Vérification : SHOW GRANTS FOR 'armoni_web'@'%';
