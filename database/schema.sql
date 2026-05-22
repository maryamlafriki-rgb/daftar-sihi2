-- ============================================================
--  DAFTAR SIHI — Digital Child Health Record System
--  Base de données complète v3.0 — CORRIGÉE
--  Corrections : rôle 'school', status pending/approved/rejected,
--                colonnes school_*, table school_child
--  Compatible MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+01:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- CRÉER ET UTILISER LA BASE DE DONNÉES
-- ============================================================
CREATE DATABASE IF NOT EXISTS `daftar_sihi`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `daftar_sihi`;

-- ============================================================
-- TABLE 1 : users
-- ✅ CORRIGÉ : ajout role 'school', colonnes status, rejected_reason,
--              approved_by, approved_at, school_name, school_address, school_city
-- ============================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`              INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `full_name`       VARCHAR(100)     NOT NULL,
  `email`           VARCHAR(150)     NOT NULL,
  `password`        VARCHAR(255)     NOT NULL COMMENT 'bcrypt hash',

  -- ✅ CORRIGÉ : 'school' ajouté dans l'ENUM
  `role`            ENUM('admin','hospital_staff','doctor','parent','school') NOT NULL DEFAULT 'parent',

  `phone`           VARCHAR(20)      DEFAULT NULL,
  `specialty`       VARCHAR(100)     DEFAULT NULL COMMENT 'Pour les médecins',

  -- ✅ NOUVEAU : Workflow de validation des comptes
  `status`          ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'
                    COMMENT 'pending = en attente, approved = validé, rejected = refusé',
  `rejected_reason` VARCHAR(500)     DEFAULT NULL COMMENT 'Raison du refus par admin',
  `approved_by`     INT UNSIGNED     DEFAULT NULL COMMENT 'ID de l''admin qui a approuvé',
  `approved_at`     TIMESTAMP        NULL DEFAULT NULL,

  -- ✅ NOUVEAU : Informations école (remplies si role = school)
  `school_name`     VARCHAR(150)     DEFAULT NULL,
  `school_address`  VARCHAR(200)     DEFAULT NULL,
  `school_city`     VARCHAR(100)     DEFAULT NULL,

  `is_active`       TINYINT(1)       NOT NULL DEFAULT 1,
  `created_at`      TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_email` (`email`),
  KEY `idx_role`   (`role`),
  KEY `idx_status` (`status`),
  KEY `idx_active` (`is_active`),
  CONSTRAINT `fk_users_approved_by`
    FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 2 : children
-- ============================================================
DROP TABLE IF EXISTS `children`;
CREATE TABLE `children` (
  `id`           INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `medical_id`   VARCHAR(20)      NOT NULL COMMENT 'Format: DS-YYYY-NNNNN',
  `full_name`    VARCHAR(100)     NOT NULL,
  `birth_date`   DATE             NOT NULL,
  `gender`       ENUM('male','female') NOT NULL DEFAULT 'male',
  `blood_group`  ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-','unknown') NOT NULL DEFAULT 'unknown',
  `birth_weight` DECIMAL(5,2)     DEFAULT NULL COMMENT 'kg',
  `birth_height` DECIMAL(5,2)     DEFAULT NULL COMMENT 'cm',
  `birth_place`  VARCHAR(150)     DEFAULT NULL,
  `parent_name`  VARCHAR(100)     DEFAULT NULL,
  `parent_phone` VARCHAR(20)      DEFAULT NULL,
  `parent_email` VARCHAR(150)     DEFAULT NULL,
  `address`      TEXT             DEFAULT NULL,
  `access_code`  VARCHAR(10)      NOT NULL COMMENT 'Code 8 chars pour lier le parent',
  `qr_token`     VARCHAR(64)      NOT NULL COMMENT 'Token QR code unique',
  `created_by`   INT UNSIGNED     NOT NULL COMMENT 'ID du hospital_staff créateur',
  `notes`        TEXT             DEFAULT NULL,
  `created_at`   TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_medical_id`  (`medical_id`),
  UNIQUE KEY `uq_access_code` (`access_code`),
  UNIQUE KEY `uq_qr_token`    (`qr_token`),
  KEY `idx_birth_date` (`birth_date`),
  KEY `idx_created_by` (`created_by`),
  CONSTRAINT `fk_children_created_by`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 3 : parent_child
-- ============================================================
DROP TABLE IF EXISTS `parent_child`;
CREATE TABLE `parent_child` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id`  INT UNSIGNED NOT NULL,
  `child_id`   INT UNSIGNED NOT NULL,
  `linked_via` ENUM('access_code','qr_code','admin') NOT NULL DEFAULT 'access_code',
  `linked_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_parent_child` (`parent_id`, `child_id`),
  KEY `idx_child` (`child_id`),
  CONSTRAINT `fk_pc_parent`
    FOREIGN KEY (`parent_id`) REFERENCES `users`     (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pc_child`
    FOREIGN KEY (`child_id`)  REFERENCES `children`  (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 4 : school_child  ✅ NOUVELLE TABLE
-- Association école ↔ enfant (gérée par admin)
-- L'école a accès en lecture seule aux enfants associés
-- ============================================================
DROP TABLE IF EXISTS `school_child`;
CREATE TABLE `school_child` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `school_id`   INT UNSIGNED NOT NULL COMMENT 'ID de l''utilisateur avec role=school',
  `child_id`    INT UNSIGNED NOT NULL,
  `assigned_by` INT UNSIGNED NOT NULL COMMENT 'ID de l''admin qui a fait l''association',
  `notes`       VARCHAR(300) DEFAULT NULL,
  `assigned_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_school_child` (`school_id`, `child_id`),
  KEY `idx_child`      (`child_id`),
  KEY `idx_school`     (`school_id`),
  KEY `idx_assigned_by`(`assigned_by`),
  CONSTRAINT `fk_sc_school`
    FOREIGN KEY (`school_id`)   REFERENCES `users`    (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sc_child`
    FOREIGN KEY (`child_id`)    REFERENCES `children` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sc_assigned_by`
    FOREIGN KEY (`assigned_by`) REFERENCES `users`    (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 5 : vaccinations
-- ============================================================
DROP TABLE IF EXISTS `vaccinations`;
CREATE TABLE `vaccinations` (
  `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `child_id`       INT UNSIGNED  NOT NULL,
  `doctor_id`      INT UNSIGNED  DEFAULT NULL,
  `vaccine_name`   VARCHAR(150)  NOT NULL,
  `vaccine_type`   ENUM('obligatoire','recommande','autre') NOT NULL DEFAULT 'obligatoire',
  `scheduled_date` DATE          NOT NULL COMMENT 'Date prévue',
  `done_date`      DATE          DEFAULT NULL COMMENT 'Date réelle si réalisé',
  `status`         ENUM('a_faire','realise','retarde') NOT NULL DEFAULT 'a_faire',
  `dose_number`    TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `lot_number`     VARCHAR(50)   DEFAULT NULL,
  `administrator`  VARCHAR(100)  DEFAULT NULL,
  `certificate`    VARCHAR(255)  DEFAULT NULL,
  `notes`          TEXT          DEFAULT NULL,
  `created_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_child_status`  (`child_id`, `status`),
  KEY `idx_scheduled`     (`scheduled_date`),
  KEY `idx_doctor`        (`doctor_id`),
  CONSTRAINT `fk_vac_child`
    FOREIGN KEY (`child_id`)  REFERENCES `children` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_vac_doctor`
    FOREIGN KEY (`doctor_id`) REFERENCES `users`    (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 6 : consultations
-- ============================================================
DROP TABLE IF EXISTS `consultations`;
CREATE TABLE `consultations` (
  `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `child_id`       INT UNSIGNED  NOT NULL,
  `doctor_id`      INT UNSIGNED  NOT NULL,
  `consult_date`   DATE          NOT NULL,
  `consult_type`   ENUM('generaliste','specialiste','urgence','suivi') NOT NULL DEFAULT 'generaliste',
  `symptoms`       TEXT          DEFAULT NULL,
  `diagnosis`      TEXT          NOT NULL,
  `treatment`      TEXT          DEFAULT NULL,
  `prescription`   VARCHAR(255)  DEFAULT NULL,
  `follow_up_date` DATE          DEFAULT NULL,
  `weight`         DECIMAL(5,2)  DEFAULT NULL COMMENT 'kg lors de la visite',
  `height`         DECIMAL(5,2)  DEFAULT NULL COMMENT 'cm lors de la visite',
  `temperature`    DECIMAL(4,1)  DEFAULT NULL COMMENT 'Celsius',
  `notes`          TEXT          DEFAULT NULL,
  `created_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_child_date` (`child_id`, `consult_date`),
  KEY `idx_doctor`     (`doctor_id`),
  KEY `idx_type`       (`consult_type`),
  CONSTRAINT `fk_con_child`
    FOREIGN KEY (`child_id`)  REFERENCES `children` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_con_doctor`
    FOREIGN KEY (`doctor_id`) REFERENCES `users`    (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 7 : growth_records
-- ============================================================
DROP TABLE IF EXISTS `growth_records`;
CREATE TABLE `growth_records` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `child_id`    INT UNSIGNED  NOT NULL,
  `doctor_id`   INT UNSIGNED  DEFAULT NULL,
  `record_date` DATE          NOT NULL,
  `weight`      DECIMAL(5,2)  NOT NULL COMMENT 'kg',
  `height`      DECIMAL(5,2)  NOT NULL COMMENT 'cm',
  `head_circ`   DECIMAL(5,2)  DEFAULT NULL COMMENT 'Tour de tête cm',
  `bmi`         DECIMAL(5,2)  DEFAULT NULL COMMENT 'Calculé automatiquement par trigger',
  `notes`       TEXT          DEFAULT NULL,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_child_date` (`child_id`, `record_date`),
  CONSTRAINT `fk_gr_child`
    FOREIGN KEY (`child_id`)  REFERENCES `children` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_gr_doctor`
    FOREIGN KEY (`doctor_id`) REFERENCES `users`    (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 8 : allergies
-- ============================================================
DROP TABLE IF EXISTS `allergies`;
CREATE TABLE `allergies` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `child_id`      INT UNSIGNED  NOT NULL,
  `doctor_id`     INT UNSIGNED  DEFAULT NULL,
  `allergen`      VARCHAR(150)  NOT NULL,
  `reaction`      TEXT          DEFAULT NULL,
  `severity`      ENUM('legere','moderee','severe') NOT NULL DEFAULT 'moderee',
  `status`        ENUM('active','inactive')         NOT NULL DEFAULT 'active',
  `detected_date` DATE          DEFAULT NULL,
  `notes`         TEXT          DEFAULT NULL,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_child_status` (`child_id`, `status`),
  CONSTRAINT `fk_al_child`
    FOREIGN KEY (`child_id`)  REFERENCES `children` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_al_doctor`
    FOREIGN KEY (`doctor_id`) REFERENCES `users`    (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 9 : medical_history
-- ============================================================
DROP TABLE IF EXISTS `medical_history`;
CREATE TABLE `medical_history` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `child_id`      INT UNSIGNED  NOT NULL,
  `doctor_id`     INT UNSIGNED  DEFAULT NULL,
  `type`          ENUM('chirurgie','maladie_chronique','hospitalisation','autre') NOT NULL DEFAULT 'autre',
  `title`         VARCHAR(200)  NOT NULL,
  `description`   TEXT          DEFAULT NULL,
  `date_occurred` DATE          DEFAULT NULL,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_child` (`child_id`),
  CONSTRAINT `fk_mh_child`
    FOREIGN KEY (`child_id`)  REFERENCES `children` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_mh_doctor`
    FOREIGN KEY (`doctor_id`) REFERENCES `users`    (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 10 : documents
-- ============================================================
DROP TABLE IF EXISTS `documents`;
CREATE TABLE `documents` (
  `id`              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `child_id`        INT UNSIGNED  NOT NULL,
  `uploaded_by`     INT UNSIGNED  NOT NULL,
  `consultation_id` INT UNSIGNED  DEFAULT NULL,
  `doc_type`        ENUM('ordonnance','radio','analyse','certificat','autre') NOT NULL DEFAULT 'autre',
  `title`           VARCHAR(200)  NOT NULL,
  `file_path`       VARCHAR(255)  NOT NULL,
  `file_size`       INT UNSIGNED  DEFAULT NULL,
  `uploaded_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_child`        (`child_id`),
  KEY `idx_consultation` (`consultation_id`),
  CONSTRAINT `fk_doc_child`
    FOREIGN KEY (`child_id`)        REFERENCES `children`      (`id`) ON DELETE CASCADE   ON UPDATE CASCADE,
  CONSTRAINT `fk_doc_uploader`
    FOREIGN KEY (`uploaded_by`)     REFERENCES `users`         (`id`) ON DELETE RESTRICT  ON UPDATE CASCADE,
  CONSTRAINT `fk_doc_consultation`
    FOREIGN KEY (`consultation_id`) REFERENCES `consultations` (`id`) ON DELETE SET NULL  ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 11 : notifications
-- ✅ CORRIGÉ : ajout du type 'account' pour les notifications admin
-- ============================================================
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `user_id`    INT UNSIGNED  NOT NULL,
  `child_id`   INT UNSIGNED  DEFAULT NULL,
  -- ✅ ajout 'account' pour les notifications de validation de compte
  `type`       ENUM('vaccine_reminder','appointment','alert','info','account') NOT NULL DEFAULT 'info',
  `title`      VARCHAR(200)  NOT NULL,
  `message`    TEXT          NOT NULL,
  `is_read`    TINYINT(1)    NOT NULL DEFAULT 0,
  `due_date`   DATE          DEFAULT NULL,
  `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_read` (`user_id`, `is_read`),
  KEY `idx_child`     (`child_id`),
  CONSTRAINT `fk_notif_user`
    FOREIGN KEY (`user_id`)  REFERENCES `users`    (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_notif_child`
    FOREIGN KEY (`child_id`) REFERENCES `children` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE 12 : shared_access
-- ============================================================
DROP TABLE IF EXISTS `shared_access`;
CREATE TABLE `shared_access` (
  `id`               INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `child_id`         INT UNSIGNED  NOT NULL,
  `created_by`       INT UNSIGNED  NOT NULL,
  `token`            VARCHAR(64)   NOT NULL,
  `allowed_sections` SET('vaccinations','consultations','growth','allergies','documents') NOT NULL,
  `expires_at`       TIMESTAMP     NOT NULL,
  `accessed_count`   INT UNSIGNED  NOT NULL DEFAULT 0,
  `max_access`       INT UNSIGNED  DEFAULT 5,
  `created_at`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_token` (`token`),
  KEY `idx_child` (`child_id`),
  CONSTRAINT `fk_sa_child`
    FOREIGN KEY (`child_id`)   REFERENCES `children` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sa_creator`
    FOREIGN KEY (`created_by`) REFERENCES `users`    (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TRIGGERS : Calcul automatique de l'IMC
-- ============================================================
DROP TRIGGER IF EXISTS `trg_bmi_insert`;
DELIMITER //
CREATE TRIGGER `trg_bmi_insert`
BEFORE INSERT ON `growth_records`
FOR EACH ROW
BEGIN
  IF NEW.height > 0 THEN
    SET NEW.bmi = ROUND(NEW.weight / POW(NEW.height / 100, 2), 2);
  END IF;
END //
DELIMITER ;

DROP TRIGGER IF EXISTS `trg_bmi_update`;
DELIMITER //
CREATE TRIGGER `trg_bmi_update`
BEFORE UPDATE ON `growth_records`
FOR EACH ROW
BEGIN
  IF NEW.height > 0 THEN
    SET NEW.bmi = ROUND(NEW.weight / POW(NEW.height / 100, 2), 2);
  END IF;
END //
DELIMITER ;

-- ============================================================
-- VUE 1 : Résumé complet par enfant
-- ============================================================
DROP VIEW IF EXISTS `v_child_summary`;
CREATE VIEW `v_child_summary` AS
SELECT
  c.id,
  c.medical_id,
  c.full_name,
  c.birth_date,
  c.gender,
  c.blood_group,
  c.access_code,
  TIMESTAMPDIFF(MONTH, c.birth_date, CURDATE()) AS age_months,
  u.full_name   AS created_by_name,
  g.weight      AS last_weight,
  g.height      AS last_height,
  g.bmi         AS last_bmi,
  g.record_date AS last_measure_date,
  (SELECT COUNT(*) FROM vaccinations v  WHERE v.child_id  = c.id AND v.status = 'realise')  AS vaccines_done,
  (SELECT COUNT(*) FROM vaccinations v  WHERE v.child_id  = c.id AND v.status = 'a_faire')  AS vaccines_todo,
  (SELECT COUNT(*) FROM vaccinations v  WHERE v.child_id  = c.id AND v.status = 'retarde')  AS vaccines_late,
  (SELECT COUNT(*) FROM consultations co WHERE co.child_id = c.id)                           AS total_consults,
  (SELECT COUNT(*) FROM allergies al    WHERE al.child_id  = c.id AND al.status = 'active')  AS active_allergies
FROM `children` c
LEFT JOIN `users` u ON c.created_by = u.id
LEFT JOIN `growth_records` g ON g.id = (
  SELECT id FROM growth_records WHERE child_id = c.id ORDER BY record_date DESC LIMIT 1
);

-- ============================================================
-- VUE 2 : Vaccinations urgentes (retard ou à venir 30j)
-- ============================================================
DROP VIEW IF EXISTS `v_upcoming_vaccines`;
CREATE VIEW `v_upcoming_vaccines` AS
SELECT
  v.id,
  v.vaccine_name,
  v.vaccine_type,
  v.scheduled_date,
  v.status,
  c.id         AS child_id,
  c.full_name  AS child_name,
  c.medical_id,
  DATEDIFF(v.scheduled_date, CURDATE()) AS days_until
FROM `vaccinations` v
JOIN `children` c ON v.child_id = c.id
WHERE v.status IN ('a_faire','retarde')
  AND v.scheduled_date BETWEEN DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                           AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
ORDER BY v.scheduled_date ASC;

-- ============================================================
-- DONNÉES DE DÉMONSTRATION
-- ============================================================
-- MOTS DE PASSE :
--   admin@daftarsihi.ma      => Admin@1234
--   staff@daftarsihi.ma      => Demo@1234
--   doctor@daftarsihi.ma     => Demo@1234
--   parent@daftarsihi.ma     => Demo@1234
--   ecole@daftarsihi.ma      => Demo@1234   ← NOUVEAU compte école
--   pending@daftarsihi.ma    => Demo@1234   ← NOUVEAU compte en attente
-- ============================================================

-- ✅ Admin et staff : status = 'approved' directement
INSERT INTO `users` (`full_name`,`email`,`password`,`role`,`status`,`phone`,`specialty`) VALUES
('Administrateur Systeme',   'admin@daftarsihi.ma',   '$2y$12$dRA2eeSNHV1tYzFbdwujOu2yX.B/S8gmftKFxzN.rowLLnqAzPWb2','admin',          'approved','0522000001', NULL),
('Ahmed Benali',             'staff@daftarsihi.ma',   '$2y$12$H9YZMU.IDYthQDdLtjqFN.qOoYxlVzHiGjrUikcWx7hUjLsSMxIBe','hospital_staff', 'approved','0522000002', NULL),
('Dr. Fatima Zahra Idrissi', 'doctor@daftarsihi.ma',  '$2y$12$H9YZMU.IDYthQDdLtjqFN.qOoYxlVzHiGjrUikcWx7hUjLsSMxIBe','doctor',         'approved','0622000003', 'Pédiatre'),
('Dr. Youssef Amrani',       'doctor2@daftarsihi.ma', '$2y$12$H9YZMU.IDYthQDdLtjqFN.qOoYxlVzHiGjrUikcWx7hUjLsSMxIBe','doctor',         'approved','0622000004', 'Généraliste'),
('Karim El Mansouri',        'parent@daftarsihi.ma',  '$2y$12$H9YZMU.IDYthQDdLtjqFN.qOoYxlVzHiGjrUikcWx7hUjLsSMxIBe','parent',         'approved','0611000005', NULL),
('Sara Bennani',             'parent2@daftarsihi.ma', '$2y$12$H9YZMU.IDYthQDdLtjqFN.qOoYxlVzHiGjrUikcWx7hUjLsSMxIBe','parent',         'approved','0611000006', NULL);

-- ✅ NOUVEAU : Compte école approuvé
INSERT INTO `users` (`full_name`,`email`,`password`,`role`,`status`,`phone`,`school_name`,`school_address`,`school_city`) VALUES
('École Al Andalus',   'ecole@daftarsihi.ma',   '$2y$12$H9YZMU.IDYthQDdLtjqFN.qOoYxlVzHiGjrUikcWx7hUjLsSMxIBe','school','approved','0522111111','École Primaire Al Andalus','Rue Ibn Khaldoun 12','Casablanca');

-- ✅ NOUVEAU : Compte parent en attente (pour tester le workflow)
INSERT INTO `users` (`full_name`,`email`,`password`,`role`,`status`,`phone`) VALUES
('Youssef Tazi',  'pending@daftarsihi.ma', '$2y$12$H9YZMU.IDYthQDdLtjqFN.qOoYxlVzHiGjrUikcWx7hUjLsSMxIBe','parent','pending','0611999888');

-- Enfants
INSERT INTO `children` (`medical_id`,`full_name`,`birth_date`,`gender`,`blood_group`,`birth_weight`,`birth_height`,`birth_place`,`parent_name`,`parent_phone`,`parent_email`,`access_code`,`qr_token`,`created_by`) VALUES
('DS-2024-00001','Adam El Mansouri','2023-03-15','male',  'O+',3.40,51.0,'CHU Ibn Rochd Casablanca','Karim El Mansouri','0611000005','parent@daftarsihi.ma', 'ADAM1234','qrtoken_adam_daftarsihi_2024_secure_001',2),
('DS-2024-00002','Nour Bennani',    '2022-07-22','female','A+',3.10,49.5,'Clinique Al Farabi',       'Sara Bennani',     '0611000006','parent2@daftarsihi.ma','NOUR5678','qrtoken_nour_daftarsihi_2024_secure_002',2),
('DS-2024-00003','Hamza Alaoui',    '2024-01-10','male',  'B+',3.80,52.0,'Maternité Ain Borja',      'Mohammed Alaoui',  '0622111111','m.alaoui@email.ma',    'HAMZ9012','qrtoken_hamza_daftarsihi_2024_secure_003',2);

-- Liaisons parent ↔ enfant
INSERT INTO `parent_child` (`parent_id`,`child_id`,`linked_via`) VALUES
(5,1,'access_code'),
(6,2,'access_code');

-- ✅ NOUVEAU : Association école ↔ enfant (admin = id 1 a fait l'association)
INSERT INTO `school_child` (`school_id`,`child_id`,`assigned_by`,`notes`) VALUES
(7,1,1,'Élève inscrit en CP'),
(7,2,1,'Élève inscrit en CE1');

-- Vaccinations
INSERT INTO `vaccinations` (`child_id`,`vaccine_name`,`vaccine_type`,`scheduled_date`,`done_date`,`status`,`dose_number`,`lot_number`,`administrator`,`doctor_id`) VALUES
(1,'BCG',                    'obligatoire','2023-03-15','2023-03-15','realise',1,'BCG-2023-001','Inf. Houda Lahlou',3),
(1,'Hepatite B (1ere dose)', 'obligatoire','2023-03-15','2023-03-15','realise',1,'HEP-2023-001','Inf. Houda Lahlou',3),
(1,'Polio VPO 0',            'obligatoire','2023-03-15','2023-03-15','realise',1,'VPO-2023-001','Inf. Houda Lahlou',3),
(1,'Pentavalent + VPO 1ere', 'obligatoire','2023-04-26','2023-04-27','realise',1,'PENT-2023-012','Dr. Fatima Zahra Idrissi',3),
(1,'Pentavalent + VPO 2eme', 'obligatoire','2023-05-24','2023-05-25','realise',2,'PENT-2023-034','Dr. Fatima Zahra Idrissi',3),
(1,'Pentavalent + VPO 3eme', 'obligatoire','2023-06-21','2023-06-22','realise',3,'PENT-2023-056','Dr. Fatima Zahra Idrissi',3),
(1,'ROR (1ere dose)',         'obligatoire','2023-12-15','2023-12-18','realise',1,'ROR-2023-011','Dr. Youssef Amrani',4),
(1,'ROR (2eme dose)',         'obligatoire','2024-09-15',NULL,        'a_faire',2,NULL,NULL,NULL),
(1,'Meningite A+C',          'recommande', '2024-03-15',NULL,        'a_faire',1,NULL,NULL,NULL),
(2,'BCG',                    'obligatoire','2022-07-22','2022-07-22','realise',1,'BCG-2022-055','Inf. Khadija Amiri',3),
(2,'Hepatite B (1ere dose)', 'obligatoire','2022-07-22','2022-07-22','realise',1,'HEP-2022-055','Inf. Khadija Amiri',3),
(2,'Polio VPO 0',            'obligatoire','2022-07-22','2022-07-22','realise',1,'VPO-2022-055','Inf. Khadija Amiri',3),
(2,'Pentavalent + VPO 1ere', 'obligatoire','2022-09-02','2022-09-03','realise',1,'PENT-2022-078','Dr. Fatima Zahra Idrissi',3),
(2,'Pentavalent + VPO 2eme', 'obligatoire','2022-09-30','2022-10-01','realise',2,'PENT-2022-090','Dr. Fatima Zahra Idrissi',3),
(2,'Pentavalent + VPO 3eme', 'obligatoire','2022-10-28','2022-10-29','realise',3,'PENT-2022-102','Dr. Fatima Zahra Idrissi',3),
(2,'ROR (1ere dose)',         'obligatoire','2023-04-22','2023-04-25','realise',1,'ROR-2023-044','Dr. Youssef Amrani',4),
(2,'ROR (2eme dose)',         'obligatoire','2024-01-22','2024-01-24','realise',2,'ROR-2024-005','Dr. Youssef Amrani',4),
(2,'Varicelle',              'recommande', '2023-07-22',NULL,        'retarde',1,NULL,NULL,NULL),
(3,'BCG',                    'obligatoire','2024-01-10','2024-01-10','realise',1,'BCG-2024-001','Inf. Houda Lahlou',3),
(3,'Hepatite B (1ere dose)', 'obligatoire','2024-01-10','2024-01-10','realise',1,'HEP-2024-001','Inf. Houda Lahlou',3),
(3,'Pentavalent + VPO 1ere', 'obligatoire','2024-02-21',NULL,        'retarde',1,NULL,NULL,NULL),
(3,'Pentavalent + VPO 2eme', 'obligatoire','2024-03-20',NULL,        'retarde',2,NULL,NULL,NULL),
(3,'Pentavalent + VPO 3eme', 'obligatoire','2024-04-17',NULL,        'a_faire',3,NULL,NULL,NULL),
(3,'ROR (1ere dose)',         'obligatoire','2024-10-10',NULL,        'a_faire',1,NULL,NULL,NULL);

-- Consultations
INSERT INTO `consultations` (`child_id`,`doctor_id`,`consult_date`,`consult_type`,`symptoms`,`diagnosis`,`treatment`,`follow_up_date`,`weight`,`height`,`temperature`) VALUES
(1,3,'2023-06-15','suivi',      'Légère toux sèche depuis 3 jours','Rhinopharyngite virale bénigne','Sérum physiologique nasal 3x/j. Paracétamol si fièvre > 38.5C.','2023-06-22',6.2,63.0,37.8),
(1,3,'2023-09-20','generaliste','Irritabilité, pleurs inhabituels','Poussée dentaire premières incisives','Anneau de dentition réfrigéré.',NULL,7.8,68.0,37.2),
(1,4,'2023-12-10','urgence',    'Fièvre 39.2C depuis 24h, toux productive','Bronchite aiguë fébrile','Amoxicilline 125mg/5ml 2x/j pendant 7 jours.','2023-12-17',8.9,72.0,39.2),
(1,3,'2024-03-18','suivi',      NULL,'Bilan de santé 12 mois - développement normal','Vaccin ROR administré.','2024-09-15',9.8,75.0,36.9),
(2,3,'2023-02-14','specialiste','Éruption cutanée depuis 48h, démangeaisons','Dermatite atopique modérée','Crème hydratante 2x/j. Éviter savons parfumés.','2023-03-14',11.2,82.0,36.8),
(2,4,'2023-08-05','generaliste','Douleurs abdominales légères, nausées','Gastro-entérite légère','Réhydratation orale. Régime BRAT.','2023-08-08',12.0,84.5,37.6),
(2,3,'2024-02-20','suivi',      NULL,'Bilan 18 mois - développement psychomoteur satisfaisant','Vaccination ROR 2 effectuée.','2024-07-22',12.5,87.0,36.7),
(3,3,'2024-01-15','suivi',      NULL,'Bilan nouveau-né J5 tout est normal','Allaitement exclusif recommandé. Vitamine D.','2024-01-28',3.6,52.0,36.5);

-- Mesures de croissance
INSERT INTO `growth_records` (`child_id`,`doctor_id`,`record_date`,`weight`,`height`,`head_circ`) VALUES
(1,3,'2023-03-15',3.40,51.0,34.5),(1,3,'2023-04-26',4.80,56.0,36.0),(1,3,'2023-06-15',6.20,63.0,40.0),
(1,3,'2023-09-20',7.80,68.0,43.5),(1,4,'2023-12-10',8.90,72.0,45.0),(1,3,'2024-03-18',9.80,75.0,46.5),
(2,3,'2022-07-22',3.10,49.5,33.5),(2,3,'2022-09-02',4.50,55.0,36.0),(2,3,'2023-02-14',9.20,75.0,45.0),
(2,4,'2023-08-05',12.00,84.5,47.5),(2,3,'2024-02-20',12.50,87.0,48.0),
(3,3,'2024-01-10',3.80,52.0,35.0),(3,3,'2024-01-15',3.60,52.0,35.0);

-- Allergies
INSERT INTO `allergies` (`child_id`,`doctor_id`,`allergen`,`reaction`,`severity`,`detected_date`) VALUES
(2,3,'Arachides',     'Urticaire généralisée, gonflement des lèvres','severe',  '2023-05-10'),
(2,3,'Lait de vache', 'Eczéma, douleurs abdominales',                'moderee', '2022-09-15'),
(1,4,'Amoxicilline',  'Légère éruption cutanée',                     'legere',  '2023-12-10');

-- Historique médical
INSERT INTO `medical_history` (`child_id`,`doctor_id`,`type`,`title`,`description`,`date_occurred`) VALUES
(2,3,'hospitalisation',    'Hospitalisation gastro-entérite','Hospitalisation 2 nuits pour déshydratation modérée.','2023-08-05'),
(1,4,'maladie_chronique',  'Surveillance bronchite récurrente','Deux épisodes de bronchite en 6 mois.','2023-12-10');

-- Notifications
INSERT INTO `notifications` (`user_id`,`child_id`,`type`,`title`,`message`,`due_date`) VALUES
(5,1,'vaccine_reminder','Rappel vaccination ROR','La 2ème dose du vaccin ROR pour Adam est prévue le 15/09/2024.','2024-09-15'),
(5,1,'vaccine_reminder','Vaccin Méningite recommandé','Le vaccin Méningite A+C est recommandé pour Adam à partir de mars 2024.','2024-03-15'),
(6,2,'vaccine_reminder','Vaccin Varicelle en retard','Le vaccin Varicelle de Nour est en retard depuis juillet 2023.',NULL),
(5,1,'appointment','Prochain bilan 18 mois','Le bilan de santé 18 mois pour Adam est prévu en septembre 2024.','2024-09-15'),
-- ✅ NOUVEAU : notification admin pour le compte pending
(1,NULL,'account','Nouveau compte en attente','Youssef Tazi (parent) vient de s\'inscrire et attend votre validation.',NULL);

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- VÉRIFICATION FINALE
-- ============================================================
SELECT 'Base de données Daftar Sihi v3.0 créée avec succès !' AS statut;

SELECT
  t.table_name    AS `Table`,
  t.table_rows    AS `Lignes (approx)`
FROM information_schema.tables t
WHERE t.table_schema = 'daftar_sihi'
  AND t.table_type = 'BASE TABLE'
ORDER BY t.table_name;
