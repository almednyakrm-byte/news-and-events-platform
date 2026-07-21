CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE news (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE events (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  date DATE NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE comments (
  id INT AUTO_INCREMENT,
  content TEXT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE votes (
  id INT AUTO_INCREMENT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE news_comments (
  id INT AUTO_INCREMENT,
  news_id INT NOT NULL,
  comment_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (news_id),
  KEY (comment_id),
  FOREIGN KEY (news_id) REFERENCES news(id),
  FOREIGN KEY (comment_id) REFERENCES comments(id)
);

CREATE TABLE events_comments (
  id INT AUTO_INCREMENT,
  events_id INT NOT NULL,
  comment_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (events_id),
  KEY (comment_id),
  FOREIGN KEY (events_id) REFERENCES events(id),
  FOREIGN KEY (comment_id) REFERENCES comments(id)
);

CREATE TABLE news_votes (
  id INT AUTO_INCREMENT,
  news_id INT NOT NULL,
  vote_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (news_id),
  KEY (vote_id),
  FOREIGN KEY (news_id) REFERENCES news(id),
  FOREIGN KEY (vote_id) REFERENCES votes(id)
);

CREATE TABLE events_votes (
  id INT AUTO_INCREMENT,
  events_id INT NOT NULL,
  vote_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (events_id),
  KEY (vote_id),
  FOREIGN KEY (events_id) REFERENCES events(id),
  FOREIGN KEY (vote_id) REFERENCES votes(id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO news (title, content) VALUES
('News 1', 'This is the content of news 1'),
('News 2', 'This is the content of news 2');

INSERT INTO events (title, content, date) VALUES
('Event 1', 'This is the content of event 1', '2024-01-01'),
('Event 2', 'This is the content of event 2', '2024-01-02');

INSERT INTO comments (content) VALUES
('Comment 1'),
('Comment 2');

INSERT INTO votes (created_at) VALUES
(CURRENT_TIMESTAMP);

INSERT INTO news_comments (news_id, comment_id) VALUES
(1, 1),
(2, 2);

INSERT INTO events_comments (events_id, comment_id) VALUES
(1, 1),
(2, 2);

INSERT INTO news_votes (news_id, vote_id) VALUES
(1, 1),
(2, 2);

INSERT INTO events_votes (events_id, vote_id) VALUES
(1, 1),
(2, 2);