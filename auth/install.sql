CREATE DATABASE IF NOT EXISTS auth_licenses DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE auth_licenses;

CREATE TABLE IF NOT EXISTS licenses (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  license_key VARCHAR(128) NOT NULL,
  hwid VARCHAR(128) NOT NULL DEFAULT '',
  expires INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_license_key (license_key)
) ENGINE=InnoDB;
