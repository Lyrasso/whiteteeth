USE dentacare_db;
ALTER TABLE appointments MODIFY status ENUM('pending','confirmed','rejected','completed','cancelled') NOT NULL DEFAULT 'pending';
ALTER TABLE doctor_profiles ADD COLUMN photo VARCHAR(255) NULL, ADD COLUMN bio TEXT NULL, ADD COLUMN schedule_text TEXT NULL, ADD COLUMN consultation_price DECIMAL(10,2) NULL;

CREATE TABLE doctor_availability (
 id INT AUTO_INCREMENT PRIMARY KEY, doctor_id INT NOT NULL, weekday TINYINT UNSIGNED NOT NULL,
 start_time TIME NOT NULL, end_time TIME NOT NULL, slot_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 30, is_active TINYINT(1) NOT NULL DEFAULT 1,
 UNIQUE KEY uq_doctor_weekday (doctor_id,weekday), FOREIGN KEY(doctor_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
