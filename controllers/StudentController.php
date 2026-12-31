<?php

class StudentController
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // DISPLAY STUDENT DASHBOARD
    public function dashboard()
    {
        // CHECK LOGIN
        if (
            !isset($_SESSION["user_id"]) ||
            ($_SESSION["role"] ?? "") !== "student"
        ) {
            header("Location: index.php");
            exit;
        }

        $student_id = $_SESSION["user_id"];

        // FETCH ENROLLED COURSES
        $sql = "SELECT
                    courses.id,
                    courses.course_name,
                    users.name AS teacher_name
                FROM enrollments
                JOIN courses
                    ON enrollments.course_id = courses.id
                LEFT JOIN users
                    ON courses.teacher_id = users.id
                WHERE enrollments.student_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $student_id);
        $stmt->execute();

        $enrolled_courses = $stmt->get_result();

        // FETCH AVAILABLE COURSES
        $sql = "SELECT
                    courses.id,
                    courses.course_name,
                    users.name AS teacher_name
                FROM courses
                LEFT JOIN users
                    ON courses.teacher_id = users.id
                WHERE courses.id NOT IN (
                    SELECT course_id
                    FROM enrollments
                    WHERE student_id = ?
                )";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $student_id);
        $stmt->execute();

        $available_courses = $stmt->get_result();

        // LOAD VIEW
        $student = [
            "id" => $_SESSION["user_id"],
            "name" => $_SESSION["name"]
        ];

        require "views/student-dashboard.php";
    }


    // ENROLL IN COURSE
    public function enroll()
    {
        // CHECK LOGIN
        if (
            !isset($_SESSION["user_id"]) ||
            ($_SESSION["role"] ?? "") !== "student"
        ) {
            header("Location: index.php");
            exit;
        }

        $student_id = $_SESSION["user_id"];
        $course_id = (int)($_POST["course_id"] ?? 0);

        if ($course_id <= 0) {
            header("Location: index.php?page=student-dashboard");
            exit;
        }

        $sql = "INSERT IGNORE INTO enrollments
                (student_id, course_id)
                SELECT ?, id
                FROM courses
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $student_id, $course_id);
        $stmt->execute();

        header("Location: index.php?page=student-dashboard");
        exit;
    }


    // REMOVE ENROLLED COURSE
    public function remove()
    {
        // CHECK LOGIN
        if (
            !isset($_SESSION["user_id"]) ||
            ($_SESSION["role"] ?? "") !== "student"
        ) {
            header("Location: index.php");
            exit;
        }

        $student_id = $_SESSION["user_id"];
        $course_id = (int)($_POST["course_id"] ?? 0);

        $sql = "DELETE FROM enrollments
                WHERE student_id = ?
                AND course_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $student_id, $course_id);
        $stmt->execute();

        header("Location: index.php?page=student-dashboard");
        exit;
    }
}

?>