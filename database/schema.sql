CREATE DATABASE IF NOT EXISTS school_fee_management_system
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE school_fee_management_system;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_code VARCHAR(50) NOT NULL UNIQUE,
  first_name VARCHAR(120) NOT NULL,
  last_name VARCHAR(120) NOT NULL,
  classroom VARCHAR(50) NOT NULL,
  guardian_phone VARCHAR(50) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fee_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  term_name VARCHAR(80) NOT NULL,
  amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS invoices (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  invoice_no VARCHAR(50) NOT NULL UNIQUE,
  student_id INT UNSIGNED NOT NULL,
  fee_item_id INT UNSIGNED NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  due_date DATE NOT NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_invoices_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  CONSTRAINT fk_invoices_fee FOREIGN KEY (fee_item_id) REFERENCES fee_items(id) ON DELETE CASCADE,
  CONSTRAINT fk_invoices_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  invoice_id INT UNSIGNED NOT NULL,
  payment_date DATE NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  payment_method VARCHAR(50) NOT NULL,
  receipt_no VARCHAR(50) NOT NULL UNIQUE,
  recorded_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payments_invoice FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
  CONSTRAINT fk_payments_user FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO users (name, email, password_hash)
VALUES ('ผู้ดูแลระบบ', 'admin@example.com', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9')
ON DUPLICATE KEY UPDATE email = email;

INSERT INTO students (student_code, first_name, last_name, classroom, guardian_phone) VALUES
('S001', 'กิตติ', 'ใจดี', 'ม.6/1', '0800000001'),
('S002', 'มณีรัตน์', 'สุขใจ', 'ม.6/1', '0800000002'),
('S003', 'ธนากร', 'ตั้งใจ', 'ม.6/2', '0800000003')
ON DUPLICATE KEY UPDATE student_code = student_code;

INSERT INTO fee_items (name, term_name, amount) VALUES
('ค่าเทอม', '1/2569', 8500.00),
('ค่ากิจกรรม', '1/2569', 1200.00),
('ค่าหนังสือเรียน', '1/2569', 2500.00);

INSERT INTO invoices (invoice_no, student_id, fee_item_id, total_amount, due_date, created_by) VALUES
('INV202606100001', 1, 1, 8500.00, '2026-06-30', 1),
('INV202606100002', 2, 1, 8500.00, '2026-06-30', 1),
('INV202606100003', 3, 2, 1200.00, '2026-06-30', 1)
ON DUPLICATE KEY UPDATE invoice_no = invoice_no;

INSERT INTO payments (invoice_id, payment_date, amount, payment_method, receipt_no, recorded_by) VALUES
(1, '2026-06-10', 8500.00, 'cash', 'RCPT202606100001', 1),
(2, '2026-06-10', 3000.00, 'transfer', 'RCPT202606100002', 1)
ON DUPLICATE KEY UPDATE receipt_no = receipt_no;
