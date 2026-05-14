-- ============================================
-- Healthcare Mini System - Database Setup
-- ============================================

CREATE DATABASE IF NOT EXISTS healthcare;
USE healthcare;

-- ============================================
-- TABLE: patients
-- ============================================
CREATE TABLE IF NOT EXISTS patients (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    dob        DATE NOT NULL,
    join_date  DATE NOT NULL,
    phone      VARCHAR(15),
    address    TEXT
);

-- ============================================
-- TABLE: visits
-- ============================================
CREATE TABLE IF NOT EXISTS visits (
    visit_id         INT AUTO_INCREMENT PRIMARY KEY,
    patient_id       INT NOT NULL,
    visit_date       DATE NOT NULL,
    consultation_fee DECIMAL(8,2) DEFAULT 0,
    lab_fee          DECIMAL(8,2) DEFAULT 0,
    follow_up_due    DATE,   -- SQL will auto-calculate: visit_date + 7 days
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id)
);

-- ============================================
-- SAMPLE DATA: 8 Patients
-- ============================================
INSERT INTO patients (name, dob, join_date, phone, address) VALUES
('Ravi Kumar',     '1985-03-15', '2023-01-10', '9876543210', 'Chennai'),
('Priya Sharma',   '1990-07-22', '2023-02-14', '9876543211', 'Coimbatore'),
('Arjun Raj',      '1978-11-05', '2023-03-20', '9876543212', 'Madurai'),
('Divya Nair',     '2000-04-10', '2023-06-01', '9876543213', 'Trichy'),
('Suresh Babu',    '1965-12-25', '2022-08-15', '9876543214', 'Salem'),
('Meena Devi',     '1995-08-30', '2024-01-05', '9876543215', 'Tirunelveli'),
('Karthik Selvan', '1988-02-14', '2024-03-10', '9876543216', 'Chennai'),
('Lakshmi Priya',  '1972-06-18', '2022-11-20', '9876543217', 'Erode');

-- ============================================
-- SAMPLE DATA: 15+ Visits (mix of old, recent, future follow-ups)
-- ============================================
INSERT INTO visits (patient_id, visit_date, consultation_fee, lab_fee, follow_up_due) VALUES
-- Old visits (last year)
(1, '2024-02-10', 500, 300, DATE_ADD('2024-02-10', INTERVAL 7 DAY)),
(2, '2024-03-15', 400, 200, DATE_ADD('2024-03-15', INTERVAL 7 DAY)),
(3, '2024-05-20', 600, 500, DATE_ADD('2024-05-20', INTERVAL 7 DAY)),
(5, '2024-06-10', 700, 0,   DATE_ADD('2024-06-10', INTERVAL 7 DAY)),
(8, '2024-07-25', 450, 150, DATE_ADD('2024-07-25', INTERVAL 7 DAY)),

-- Recent visits
(1, '2025-03-01', 500, 300, DATE_ADD('2025-03-01', INTERVAL 7 DAY)),
(2, '2025-03-20', 400, 200, DATE_ADD('2025-03-20', INTERVAL 7 DAY)),
(4, '2025-04-05', 350, 100, DATE_ADD('2025-04-05', INTERVAL 7 DAY)),
(6, '2025-04-18', 550, 250, DATE_ADD('2025-04-18', INTERVAL 7 DAY)),
(7, '2025-04-25', 600, 400, DATE_ADD('2025-04-25', INTERVAL 7 DAY)),
(3, '2025-05-01', 500, 0,   DATE_ADD('2025-05-01', INTERVAL 7 DAY)),

-- Very recent (follow-ups upcoming)
(1, '2025-05-06', 500, 200, DATE_ADD('2025-05-06', INTERVAL 7 DAY)),
(4, '2025-05-08', 400, 100, DATE_ADD('2025-05-08', INTERVAL 7 DAY)),
(6, '2025-05-09', 600, 300, DATE_ADD('2025-05-09', INTERVAL 7 DAY)),
(2, '2025-05-10', 450, 0,   DATE_ADD('2025-05-10', INTERVAL 7 DAY));
