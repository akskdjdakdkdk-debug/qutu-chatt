CREATE TABLE messages (
id BIGINT AUTO_INCREMENT PRIMARY KEY,
room_id INT NOT NULL,
user_id INT NOT NULL,
body TEXT NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO messages (room_id, user_id, body)
VALUES (1, 1, 'Salam qutu-chat!');

SELECT * FROM messages;
CREATE TABLE private_messages (
id BIGINT AUTO_INCREMENT PRIMARY KEY,
sender_id INT NOT NULL,
receiver_id INT NOT NULL,
body TEXT NOT NULL,
is_read TINYINT(1) DEFAULT 0,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
INDEX idx_pair (sender_id, receiver_id, created_at)
);

INSERT INTO private_messages (sender_id, receiver_id, body)
VALUES (1, 1, 'Test şəxsi mesaj');

SELECT * FROM private_messages;
CREATE TABLE photo_contests (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
photo_url VARCHAR(255) NOT NULL,
caption VARCHAR(255) DEFAULT '',
votes INT DEFAULT 0,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO photo_contests (user_id, photo_url, caption, votes)
VALUES (1, '/uploads/test.jpg', 'İlk yarışma şəkli', 1);

SELECT * FROM photo_contests;
CREATE TABLE moderation_logs (
id BIGINT AUTO_INCREMENT PRIMARY KEY,
moderator_id INT NOT NULL,
target_user_id INT NOT NULL,
action_type VARCHAR(32) NOT NULL,
reason VARCHAR(255) DEFAULT '',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
INDEX idx_target (target_user_id, created_at)
);

INSERT INTO moderation_logs (moderator_id, target_user_id, action_type, reason)
VALUES (1, 1, 'warn', 'Test xəbərdarlığı');

SELECT * FROM moderation_logs;

