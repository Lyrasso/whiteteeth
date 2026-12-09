CREATE DATABASE IF NOT EXISTS dentacare_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dentacare_db;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, role ENUM('patient','doctor','admin') NOT NULL,
 first_name VARCHAR(80) NOT NULL,last_name VARCHAR(80) NOT NULL,middle_name VARCHAR(80) NULL,
 email VARCHAR(190) NOT NULL UNIQUE,phone VARCHAR(30) NOT NULL,birth_date DATE NULL,gender VARCHAR(20) NULL,address VARCHAR(255) NULL,
 password_hash VARCHAR(255) NOT NULL,is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(role)
) ENGINE=InnoDB;
CREATE TABLE patient_cards (
 id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL UNIQUE,
 allergies TEXT NULL,conditions_text TEXT NULL,medications TEXT NULL,patient_notes TEXT NULL,
 updated_at TIMESTAMP NULL DEFAULT NULL,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE doctor_profiles (
 id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL UNIQUE,specialty VARCHAR(120) NOT NULL,
 experience TINYINT UNSIGNED DEFAULT 0,education TEXT NULL,photo VARCHAR(255) NULL,bio TEXT NULL,schedule_text TEXT NULL,consultation_price DECIMAL(10,2) NULL,approval_status ENUM('pending','approved','rejected') DEFAULT 'approved',
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE appointments (
 id INT AUTO_INCREMENT PRIMARY KEY,patient_id INT NOT NULL,doctor_id INT NOT NULL,
 appointment_at DATETIME NOT NULL,reason VARCHAR(500) NULL,status ENUM('pending','confirmed','rejected','completed','cancelled') DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(patient_id) REFERENCES users(id),FOREIGN KEY(doctor_id) REFERENCES users(id),
 INDEX(doctor_id,appointment_at),INDEX(patient_id,appointment_at)
) ENGINE=InnoDB;
CREATE TABLE medical_records (
 id INT AUTO_INCREMENT PRIMARY KEY,patient_id INT NOT NULL,doctor_id INT NOT NULL,
 diagnosis TEXT NOT NULL,treatment TEXT NULL,recommendations TEXT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(patient_id) REFERENCES users(id),FOREIGN KEY(doctor_id) REFERENCES users(id)
) ENGINE=InnoDB;
-- Создайте администратора после импорта, подставив хеш пароля из password_hash('ВАШ_ПАРОЛЬ', PASSWORD_DEFAULT).
-- INSERT INTO users(role,first_name,last_name,email,phone,password_hash,is_active)
-- VALUES('admin','Администратор','Клиники','admin@dentacare.local','', 'ВСТАВЬТЕ_HASH',1);

CREATE TABLE doctor_availability (
 id INT AUTO_INCREMENT PRIMARY KEY, doctor_id INT NOT NULL, weekday TINYINT UNSIGNED NOT NULL,
 start_time TIME NOT NULL, end_time TIME NOT NULL, slot_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 30, is_active TINYINT(1) NOT NULL DEFAULT 1,
 UNIQUE KEY uq_doctor_weekday (doctor_id,weekday), FOREIGN KEY(doctor_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
