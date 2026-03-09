CREATE DATABASE Quiz_System;

USE Quiz_System;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL
);

CREATE TABLE quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    description TEXT,
    time_limit INT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT,
    question_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id)
);

CREATE TABLE answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT,
    answer_text VARCHAR(255),
    is_correct BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (question_id) REFERENCES questions(id)
);

CREATE TABLE attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    quiz_id INT,
    score INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id)
);

CREATE TABLE attempt_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attempt_id INT,
    question_id INT,
    answer_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (attempt_id) REFERENCES attempts(id),
    FOREIGN KEY (question_id) REFERENCES questions(id),
    FOREIGN KEY (answer_id) REFERENCES answers(id)
);

INSERT INTO users (name,email,password,role) VALUES
('Admin','admin@gmail.com','123456','admin'),
('Nguyen Van Nhan','nhan10diem@gmail.com','123456','user'),
('Tran Van Quan','quanne@gmail.com','123456','user');

INSERT INTO quizzes (title,description,time_limit,created_by) VALUES
('PHP Basic Quiz','Quiz về kiến thức PHP cơ bản',15,1),
('Laravel Basic Quiz','Quiz về Laravel framework',15,1);

INSERT INTO questions (quiz_id,question_text) VALUES
(1,'PHP là gì?'),
(1,'PHP viết tắt của từ gì?'),
(2,'Laravel là gì?'),
(2,'Blade trong Laravel dùng để làm gì?');

INSERT INTO answers (question_id,answer_text,is_correct) VALUES
(1,'Ngôn ngữ lập trình server-side',1),
(1,'Database',0),
(1,'Hệ điều hành',0),
(1,'Trình duyệt web',0),
(2,'Personal Home Page',1),
(2,'Private Home Page',0),
(2,'Public Hypertext Processor',0),
(2,'Programming HTML Page',0),
(3,'Framework PHP',1),
(3,'Database',0),
(3,'IDE',0),
(3,'Server',0),
(4,'Template Engine',1),
(4,'Database tool',0),
(4,'API tool',0),
(4,'Debug tool',0);

INSERT INTO attempts (user_id,quiz_id,score) VALUES
(2,1,2),
(3,1,1);

INSERT INTO attempt_answers (attempt_id,question_id,answer_id) VALUES
(1,1,1),
(1,2,5),
(2,1,2),
(2,2,5);