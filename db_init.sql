CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    program VARCHAR(255),
    gpa VARCHAR(20),
    statement TEXT,
    status VARCHAR(20) DEFAULT 'Pending',
    submitted_at DATETIME,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Insert default admin (username: admin, password: admin123)
INSERT INTO admins (username, password) VALUES (
    'admin',
    '$2y$10$QJkD1q2Dk3J0eLdX5F/1meT0mkF5p1u6Z5HHRN.GV4AcBvFvS9K1i'
);
