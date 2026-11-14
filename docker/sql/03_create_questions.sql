CREATE TABLE IF NOT EXISTS questions (
    question_id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    question_text VARCHAR(250) NOT NULL,
    answer_a VARCHAR(50) NOT NULL,
    answer_b VARCHAR(50) NOT NULL,
    answer_c VARCHAR(50) NOT NULL,
    answer_d VARCHAR(50) NOT NULL,
    correct_answer CHAR(1) NOT NULL
);