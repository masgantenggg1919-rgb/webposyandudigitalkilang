CREATE DATABASE IF NOT EXISTS posyandu_digital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE posyandu_digital;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, username VARCHAR(60) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL, role ENUM('admin','kader','masyarakat') NOT NULL DEFAULT 'masyarakat',
 phone VARCHAR(25), address TEXT, active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE participants (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NULL, category ENUM('balita','ibu_hamil','lansia') NOT NULL,
 nik VARCHAR(20), name VARCHAR(120) NOT NULL, gender ENUM('L','P') NULL, birth_date DATE NULL,
 parent_name VARCHAR(120), phone VARCHAR(25), address TEXT, dusun VARCHAR(100),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(category), INDEX(nik), INDEX(user_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE schedules (
 id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160) NOT NULL, event_date DATE NOT NULL,
 event_time TIME NULL, location VARCHAR(180), description TEXT, created_by INT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE examinations (
 id INT AUTO_INCREMENT PRIMARY KEY, participant_id INT NOT NULL, exam_date DATE NOT NULL,
 weight DECIMAL(5,2) NULL, height DECIMAL(5,2) NULL, head_circumference DECIMAL(5,2) NULL,
 blood_pressure VARCHAR(30), temperature DECIMAL(4,1), notes TEXT, recorded_by INT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(participant_id) REFERENCES participants(id) ON DELETE CASCADE,
 FOREIGN KEY(recorded_by) REFERENCES users(id) ON DELETE SET NULL, INDEX(exam_date)
);
CREATE TABLE services (
 id INT AUTO_INCREMENT PRIMARY KEY, participant_id INT NOT NULL, service_date DATE NOT NULL,
 service_type VARCHAR(100) NOT NULL, detail TEXT, officer VARCHAR(120),
 FOREIGN KEY(participant_id) REFERENCES participants(id) ON DELETE CASCADE
);
CREATE TABLE announcements (
 id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(180) NOT NULL, body TEXT NOT NULL,
 published_at DATE NOT NULL, created_by INT NULL,
 FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE attendance (
 id INT AUTO_INCREMENT PRIMARY KEY, schedule_id INT NOT NULL, participant_id INT NOT NULL,
 status ENUM('hadir','tidak_hadir') DEFAULT 'hadir', UNIQUE KEY uniq_attendance(schedule_id,participant_id),
 FOREIGN KEY(schedule_id) REFERENCES schedules(id) ON DELETE CASCADE,
 FOREIGN KEY(participant_id) REFERENCES participants(id) ON DELETE CASCADE
);
CREATE TABLE activity_logs (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NULL, activity VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Akun awal: admin / admin123
-- Ganti kata sandi segera setelah login pertama.
INSERT INTO users(name,username,password,role,phone,address) VALUES
('Administrator Desa','admin','$2y$12$W136JQOrLblVY21ezeQ39eUdVWAVbzOKYEKTDXALT8iXq7/NTWI.e','admin','-','Kantor Desa'),
('Kader Posyandu','kader','$2y$12$W136JQOrLblVY21ezeQ39eUdVWAVbzOKYEKTDXALT8iXq7/NTWI.e','kader','-','-'),
('Masyarakat Demo','warga','$2y$12$W136JQOrLblVY21ezeQ39eUdVWAVbzOKYEKTDXALT8iXq7/NTWI.e','masyarakat','-','-');
