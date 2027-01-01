
<?php

class TeacherController
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // DISPLAY TEACHER DASHBOARD
    public function dashboard()
    {
        // CHECK LOGIN
        if (
            !isset($_SESSION["user_id"]) ||
            ($_SESSION["role"] ?? "") !== "teacher"
        ) {
            header("Location: index.php");
            exit;
        }

        $teacher_id = $_SESSION["user_id"];

        // FETCH TEACHER COURSES
        $sql = "SELECT
                    courses.id,
                    courses.course_name,
                    COUNT(enrollments.student_id) AS total_students
                FROM courses
                LEFT JOIN enrollments
                    ON courses.id = enrollments.course_id
                WHERE courses.teacher_id = ?
                GROUP BY courses.id, courses.course_name";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $teacher_id);
        $stmt->execute();

        $teacher_courses = $stmt->get_result();

        // LOAD VIEW
        $teacher = [
            "id" => $_SESSION["user_id"],
            "name" => $_SESSION["name"]
        ];

        require "views/teacher-dashboard.php";
    }

    // ADD NEW COURSE
    public function addCourse()
    {
        // CHECK LOGIN
        if (
            !isset($_SESSION["user_id"]) ||
            ($_SESSION["role"] ?? "") !== "teacher"
        ) {
            header("Location: index.php");
            exit;
        }

        $teacher_id = $_SESSION["user_id"];
        $course_name = trim($_POST["course_name"] ?? "");

        // CHECK COURSE NAME
        if ($course_name === "") {
            header("Location: index.php?page=teacher-dashboard");
            exit;
        }

        // INSERT COURSE
        $sql = "INSERT INTO courses (course_name, teacher_id)
                VALUES (?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $course_name, $teacher_id);
        $stmt->execute();

        // SUCCESS MESSAGE
        $_SESSION["success"] = "Course added successfully!";

        // REDIRECT TO DASHBOARD
        header("Location: index.php?page=teacher-dashboard");
        exit;
    }


    // UPDATE COURSE NAME
    public function updateCourse()
    {
        // CHECK LOGIN
        if (
            !isset($_SESSION["user_id"]) ||
            ($_SESSION["role"] ?? "") !== "teacher"
        ) {
            header("Location: index.php");
            exit;
        }

        $teacher_id = $_SESSION["user_id"];
        $course_id = (int)($_POST["course_id"] ?? 0);
        $course_name = trim($_POST["course_name"] ?? "");

        // CHECK INPUT
        if ($course_id <= 0 || $course_name === "") {
            header("Location: index.php?page=teacher-dashboard");
            exit;
        }

        // UPDATE COURSE
        $sql = "UPDATE courses
                SET course_name = ?
                WHERE id = ?
                AND teacher_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $course_name, $course_id, $teacher_id);
        $stmt->execute();

        // SUCCESS MESSAGE
        if ($stmt->affected_rows >= 0) {
            $_SESSION["success"] = "Course updated successfully!";
        }

        // REDIRECT TO DASHBOARD
        header("Location: index.php?page=teacher-dashboard");
        exit;
    }

    // REMOVE COURSE
    public function removeCourse()
    {
        // CHECK LOGIN
        if (
            !isset($_SESSION["user_id"]) ||
            ($_SESSION["role"] ?? "") !== "teacher"
        ) {
            header("Location: index.php");
            exit;
        }

        $teacher_id = $_SESSION["user_id"];
        $course_id = (int)($_POST["course_id"] ?? 0);

        // CHECK COURSE ID
        if ($course_id <= 0) {
            header("Location: index.php?page=teacher-dashboard");
            exit;
        }

        // REMOVE COURSE
        $sql = "DELETE FROM courses
                WHERE id = ?
                AND teacher_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $course_id, $teacher_id);
        $stmt->execute();

        // SUCCESS MESSAGE
        if ($stmt->affected_rows > 0) {
            $_SESSION["success"] = "Course removed successfully!";
        }

        // REDIRECT TO DASHBOARD
        header("Location: index.php?page=teacher-dashboard");
        exit;
    }

}

?>
