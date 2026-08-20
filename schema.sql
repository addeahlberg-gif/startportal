CREATE DATABASE IF NOT EXISTS startportal CHARACTER SET utf8mb4 COLLATE utf8mb4_swedish_ci;
USE startportal;
CREATE TABLE categories (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, color CHAR(7) NOT NULL DEFAULT '#2f6f4e', sort_order INT NOT NULL DEFAULT 0);
CREATE TABLE bookmarks (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, category_id INT UNSIGNED NULL, title VARCHAR(160) NOT NULL, url VARCHAR(2048) NOT NULL, description VARCHAR(255) NULL, sort_order INT NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, CONSTRAINT fk_bookmark_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL);
CREATE TABLE rss_feeds (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(160) NOT NULL, feed_url VARCHAR(2048) NOT NULL, max_items TINYINT UNSIGNED NOT NULL DEFAULT 5, active BOOLEAN NOT NULL DEFAULT TRUE, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE settings (`key` VARCHAR(100) PRIMARY KEY, `value` TEXT NOT NULL);
INSERT INTO categories(name,color,sort_order) VALUES ('Biometria','#2f6f4e',1),('Infrastruktur','#2563eb',2),('Nyheter','#d97706',3);
INSERT INTO bookmarks(category_id,title,url,description,sort_order) VALUES
(1,'Grogu','https://grogu.biometria.se/','Intern portal',1),
(2,'Azure Portal','https://portal.azure.com/','Microsoft Azure',1),
(2,'Meraki Dashboard','https://dashboard.meraki.com/','Nätverk',2),
(3,'SMHI','https://www.smhi.se/','Väder',1);
INSERT INTO settings(`key`,`value`) VALUES ('weather_place','Härnösand'),('weather_lat','62.6323'),('weather_lon','17.9404');
