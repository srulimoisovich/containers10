CREATE TABLE IF NOT EXISTS page (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    content TEXT
);

INSERT INTO page (title, content) VALUES
('Secret based config', 'Database credentials are loaded from /run/secrets.'),
('Docker Compose', 'The application uses frontend, backend and database services.');
