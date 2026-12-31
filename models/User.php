
<?php

class User
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findByEmail($email)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT * FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_assoc($result);
    }

    public function getUserById($id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT id, name, email, role FROM users WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_assoc($result);
    }

    public function getAllUsers()
    {
        $sql = "SELECT id, name, email, role
                FROM users
                WHERE role IN ('student', 'teacher')
                ORDER BY id DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function register($name, $email, $password, $role)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO users (name, email, password, role)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $name,
            $email,
            $hash,
            $role
        );

        return mysqli_stmt_execute($stmt);
    }

    public function updateUser($id, $name, $email, $role)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE users
            SET name = ?, email = ?, role = ?
            WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $name,
            $email,
            $role,
            $id
        );

        return mysqli_stmt_execute($stmt);
    }

    public function deleteUser($id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "DELETE FROM users
            WHERE id = ?
            AND role IN ('student', 'teacher')"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);

        return mysqli_stmt_execute($stmt);
    }

    // GET ENROLLED COURSES
    public function getEnrolledCourses($student_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT
                courses.id,
                courses.course_name,
                users.name AS teacher_name
            FROM enrollments
            JOIN courses
                ON enrollments.course_id = courses.id
            LEFT JOIN users
                ON courses.teacher_id = users.id
            WHERE enrollments.student_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $student_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // GET AVAILABLE COURSES
    public function getAvailableCourses($student_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT
                courses.id,
                courses.course_name,
                users.name AS teacher_name
            FROM courses
            LEFT JOIN users
                ON courses.teacher_id = users.id
            WHERE NOT EXISTS (
                SELECT 1
                FROM enrollments
                WHERE enrollments.course_id = courses.id
                AND enrollments.student_id = ?
            )"
        );

        mysqli_stmt_bind_param($stmt, "i", $student_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // ENROLL IN COURSE
    public function enrollCourse($student_id, $course_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT IGNORE INTO enrollments
                (student_id, course_id)
            SELECT ?, id
            FROM courses
            WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $student_id,
            $course_id
        );

        mysqli_stmt_execute($stmt);

        return mysqli_stmt_affected_rows($stmt) > 0;
    }

    // REMOVE ENROLLED COURSE
    public function removeCourse($student_id, $course_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "DELETE FROM enrollments
            WHERE student_id = ?
            AND course_id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $student_id,
            $course_id
        );

        return mysqli_stmt_execute($stmt);
    }

}
?>
