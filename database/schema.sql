-- Tables used by PetTrace, written from the queries in application/models.
CREATE DATABASE IF NOT EXISTS pettrace CHARACTER SET utf8 COLLATE utf8_general_ci;
USE pettrace;

CREATE TABLE IF NOT EXISTS category (
  category_id   INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(100) NOT NULL
);

-- role_id: 1 = admin, 2 = user
CREATE TABLE IF NOT EXISTS users (
  user_id   INT NOT NULL PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email     VARCHAR(150) NOT NULL,
  mobile    VARCHAR(20),
  role_id   INT NOT NULL,
  img_url   VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS user_roles_mapping (
  user_id  INT NOT NULL,
  role_id  INT NOT NULL,
  password VARCHAR(255) NOT NULL, -- password_hash() output
  PRIMARY KEY (user_id, role_id)
);

CREATE TABLE IF NOT EXISTS poster (
  poster_id   INT NOT NULL PRIMARY KEY,
  user_id     INT NOT NULL,
  pet_name    VARCHAR(100) NOT NULL,
  category_id INT NOT NULL,
  breed       VARCHAR(100),
  color       VARCHAR(100),
  lost_date   VARCHAR(50),
  description TEXT,
  img_url     VARCHAR(255),
  status      VARCHAR(20) NOT NULL DEFAULT 'NOT APPROVED', -- or 'APPROVED'
  timestamp   DATE
);

INSERT INTO category (category_id, category_name) VALUES
  (1, 'Dogs'), (2, 'Cats'), (3, 'Rabbits'), (4, 'Other')
ON DUPLICATE KEY UPDATE category_name = VALUES(category_name);
