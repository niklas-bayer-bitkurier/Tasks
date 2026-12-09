DROP TABLE IF EXISTS tasks_user;
DROP TABLE IF EXISTS tasks_auth_token;

CREATE TABLE tasks_user (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    role CHAR(1) NOT NULL DEFAULT 'u',
    hash VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE tasks_auth_token (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at INT NOT NULL,
    created_at INT NOT NULl,
    FOREIGN KEY (user_id) REFERENCES users(id)
);