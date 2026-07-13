CREATE DATABASE IF NOT EXISTS crud_db;
USE crud_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    position VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert some sample data
INSERT INTO users (name, email, phone, position) VALUES
('John Doe', 'john@example.com', '123-456-7890', 'Software Engineer'),
('Jane Smith', 'jane@example.com', '987-654-3210', 'Product Manager'),
('Alice Johnson', 'alice@example.com', '555-123-4567', 'UI/UX Designer'),
('Bob Brown', 'bob@example.com', '444-555-6666', 'DevOps Engineer'),
('Charlie Davis', 'charlie@example.com', '333-444-5555', 'Data Scientist');
