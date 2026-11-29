CREATE DATABASE IF NOT EXISTS activity_registration_db;
USE activity_registration_db;

DROP TABLE IF EXISTS registrations;

CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_number VARCHAR(30) NOT NULL,
    participant_name VARCHAR(100) NOT NULL,
    activity_name VARCHAR(100) NOT NULL,
    event_period VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
);

INSERT INTO registrations (registration_number, participant_name, activity_name, event_period, status) VALUES
    ('REG-001', 'Julie Reyes', 'Pageant', 'November 2026', 'Registered'),
    ('REG-002', 'Katie Santos', 'Singing Contest', 'December 2026', 'Registered'),
    ('REG-003', 'Sanya Reyes', 'Beginner Yoga', 'November 2026', 'Withdrawn');
