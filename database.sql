CREATE DATABASE IF NOT EXISTS student_course_management;

USE student_course_management;

CREATE TABLE IF NOT EXISTS users (

    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     ENUM('admin', 'teacher', 'student')
             NOT NULL DEFAULT 'student'
);

CREATE TABLE IF NOT EXISTS courses (

    id          INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL,
    teacher_id  INT,                           
    FOREIGN KEY (teacher_id)
        REFERENCES users(id)
        ON DELETE SET NULL 
);

CREATE TABLE IF NOT EXISTS enrollments (

    id         INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id  INT NOT NULL,

    FOREIGN KEY (student_id)
        REFERENCES users(id)
        ON DELETE CASCADE,      

    FOREIGN KEY (course_id)
        REFERENCES courses(id)
        ON DELETE CASCADE,           

    UNIQUE (student_id, course_id)           
);
