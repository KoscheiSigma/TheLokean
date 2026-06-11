DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS events;
CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100),
    email VARCHAR(100),
    phone INT(10),
    age INT(3),
    pronouns VARCHAR(50)
);

CREATE TABLE events(
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(100),
    sponser VARCHAR(100),
    description TEXT,
    event_date DATE,
    event_time TIME
);