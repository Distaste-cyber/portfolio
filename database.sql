-- Portfolio database: import via phpMyAdmin or: mysql -u root < database.sql
CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

DROP TABLE IF EXISTS messages, projects, education, skills, profile, admins;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE profile (
  k VARCHAR(50) PRIMARY KEY,
  v TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  category VARCHAR(40) NOT NULL,
  level TINYINT UNSIGNED NOT NULL CHECK (level BETWEEN 0 AND 100)
) ENGINE=InnoDB;

CREATE TABLE education (
  id INT AUTO_INCREMENT PRIMARY KEY,
  institution VARCHAR(120) NOT NULL,
  degree VARCHAR(120) NOT NULL,
  start_year YEAR NOT NULL,
  end_year YEAR NULL,
  details VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  category VARCHAR(40) NOT NULL,
  tech_stack VARCHAR(150) NOT NULL,
  image_url VARCHAR(255) NULL,
  project_url VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL,
  subject VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample admin: username "admin", password "Admin@12345" (change before submission)
INSERT INTO admins (username, password_hash) VALUES
('admin', '$2y$10$8eCE5Mqu5Y941zpMhOrxo.EwgF8XMFkc2HonEgAnYT3GPbB1mk486');

INSERT INTO profile (k, v) VALUES
('name', 'Muhammad Azan'),
('tagline', 'Full-stack and systems developer'),
('bio', 'I am a software developer who enjoys building things from the ground up, from network protocols and shells in C++ and Go to web and mobile apps in TypeScript and Python. I like understanding how things work underneath, then wrapping them in clean interfaces.'),
('email', 'azan@example.com'),
('github', 'https://github.com/Distaste-cyber'),
('career_start', '2021-09-01');

INSERT INTO skills (name, category, level) VALUES
('C++', 'Languages', 80), ('Go', 'Languages', 75), ('Python', 'Languages', 85),
('TypeScript / JavaScript', 'Languages', 80), ('PHP', 'Languages', 60),
('FastAPI', 'Frameworks', 75), ('Fastify', 'Frameworks', 70), ('React Native / Expo', 'Frameworks', 70),
('MySQL / SQLite', 'Databases', 75), ('Prisma + Supabase', 'Databases', 65),
('Networking (DHCP, NAT, VLSM)', 'Systems', 70), ('Git & GitHub', 'Tools', 80);

INSERT INTO education (institution, degree, start_year, end_year, details) VALUES
('Your University Name', 'BS Computer Science / Software Engineering', 2022, NULL, 'Replace with your real degree, or add rows in phpMyAdmin.'),
('Your College Name', 'Intermediate (Pre-Engineering / ICS)', 2020, 2022, 'Replace with your real details.');

INSERT INTO projects (title, description, category, tech_stack, project_url) VALUES
('BitTorrent Client', 'A BitTorrent client written in Python: bencode parsing, tracker communication, peer handshakes and piece downloading.', 'Systems', 'Python, Sockets', NULL),
('Go Shell Interpreter', 'A POSIX-style shell in Go with builtins, quoting, pipelines and redirection.', 'Systems', 'Go', NULL),
('Inventory Manager', 'Inventory app with SQLite via peewee, bcrypt-protected users, moving from a terminal menu to a customtkinter GUI.', 'Desktop', 'Python, peewee, SQLite, customtkinter', NULL),
('Online Queue Management', 'Hackathon project for managing queues online, with a Prisma and Supabase backend.', 'Web', 'TypeScript, Prisma, Supabase', NULL),
('Pond Ecosystem Simulation', 'A p5.js simulation of organisms with finite-state-machine behaviours and species interactions.', 'Creative', 'JavaScript, p5.js', NULL),
('DHCP Exhaustion Predictor', 'Three-subnet DHCP and NAT lab in Packet Tracer/GNS3, with a Python linear regression that predicts IP pool exhaustion and alerts above 90%.', 'Networking', 'Python, scikit-learn, GNS3', NULL);
