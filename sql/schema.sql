CREATE DATABASE IF NOT EXISTS insperteinsights CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE insperteinsights;

CREATE TABLE IF NOT EXISTS experts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  linkedin VARCHAR(255) NOT NULL,
  email VARCHAR(160) NOT NULL,
  experience TEXT NOT NULL,
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS unsubscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS faq (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(255) NOT NULL,
  answer TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS site_content (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(80) UNIQUE NOT NULL,
  content MEDIUMTEXT NOT NULL
);

INSERT INTO admin_users (username, password)
SELECT 'admin', '$2y$12$lq79Cz.ubCJlUhwwsbFjk.CF/NUgNJJzXwp6qiKh0BXR7kjKjxdjS'
WHERE NOT EXISTS (SELECT 1 FROM admin_users WHERE username = 'admin');

INSERT INTO faq (question, answer)
SELECT 'How does InsperteInsights vet experts?', 'We review profile depth, relevant domain experience, and professional background before onboarding experts.'
WHERE NOT EXISTS (SELECT 1 FROM faq LIMIT 1);

INSERT INTO site_content (slug, content) VALUES
('privacy_policy', 'InsperteInsights processes personal data only for expert onboarding, client matching, and lawful operations. We implement access controls and retention safeguards to protect submitted data.'),
('terms_service', 'By accessing InsperteInsights, you agree to provide accurate information, maintain confidentiality, and use the platform in compliance with applicable laws and professional standards.'),
('cookies_policy', 'InsperteInsights uses essential and analytics cookies to improve platform performance, security, and user experience. You can manage cookie preferences in your browser settings.')
ON DUPLICATE KEY UPDATE content = VALUES(content);
