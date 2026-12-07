
CREATE TABLE IF NOT EXISTS users (
                                     id INT AUTO_INCREMENT PRIMARY KEY,
                                     username VARCHAR(100) NOT NULL UNIQUE,
    passwordHash VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS workouts (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        userId INT NOT NULL,
                                        name VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    duration INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    INDEX idx_workouts_userId (userId),
    CONSTRAINT fk_workouts_users
    FOREIGN KEY (userId)
    REFERENCES users(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS exercises (
                                         id INT AUTO_INCREMENT PRIMARY KEY,
                                         workoutId INT NOT NULL,
                                         name VARCHAR(100) NOT NULL,
    setCount INT NOT NULL,
    reps INT NOT NULL,
    weight DECIMAL(7,2) NOT NULL DEFAULT 0.00,
    INDEX idx_exercises_workoutId (workoutId),
    CONSTRAINT fk_exercises_workouts
    FOREIGN KEY (workoutId)
    REFERENCES workouts(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO users (username, passwordHash, role)
VALUES (
    'healthmate',
    '$2y$12$ZLf/V6QEbWiHABZfjxzqhOnmfi4.x.cdZbnttEVa2CC/Yf8JTyIS2',
    'user'
);
