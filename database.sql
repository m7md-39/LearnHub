-- LearnHub database with sample data
CREATE DATABASE IF NOT EXISTS learnhub_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE learnhub_db;

DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  content TEXT NOT NULL,
  category_id INT NOT NULL,
  status ENUM('published','draft') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories (name, description) VALUES
('Math', 'Numbers, shapes and problem solving.'),
('Science', 'Explore how the world around us works.'),
('Programming', 'Learn to give instructions to computers.');

INSERT INTO posts (title, content, category_id, status, created_at) VALUES
('Adding Fractions', 'To add fractions with the same bottom number, add the top numbers only. For example, 1/5 + 2/5 = 3/5. Always simplify your answer if you can.', 1, 'published', '2026-10-05 09:00:00'),
('What Is a Prime Number?', 'A prime number can only be divided by 1 and by itself. The numbers 2, 3, 5 and 7 are prime. The number 1 is not prime.', 1, 'published', '2026-10-12 09:00:00'),
('The Water Cycle', 'Water evaporates from the sea when the sun heats it. It rises, cools and becomes clouds. Then it falls back to Earth as rain.', 2, 'published', '2026-10-19 09:00:00'),
('Why Do We Have Day and Night?', 'The Earth spins like a top once every 24 hours. The side facing the sun has day. The other side has night.', 2, 'published', '2026-10-26 09:00:00'),
('What Is a Variable?', 'A variable is a named box that stores a value. In PHP a variable starts with a dollar sign, like $name. You can change its value at any time.', 3, 'published', '2026-11-02 09:00:00'),
('Loops Made Easy', 'A loop repeats the same code many times. This saves you from writing the same line again and again. Try a for loop to count from 1 to 10.', 3, 'draft', '2026-11-09 09:00:00');
