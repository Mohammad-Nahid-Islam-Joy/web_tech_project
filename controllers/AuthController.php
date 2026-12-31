
<?php

class AuthController
{
    private $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function signUp()
    {
        $error = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $name = trim($_POST["name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";
            $confirmPassword = $_POST["confirm_password"] ?? "";
            $role = $_POST["role"] ?? "student";

            if (
                $name == "" ||
                $email == "" ||
                $password == "" ||
                $confirmPassword == ""
            ) {
                $error = "Please fill out all fields!";
            }

            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email address!";
            }

            elseif (strlen($password) < 6) {
                $error = "Password must be at least 6 characters!";
            }

            elseif ($password != $confirmPassword) {
                $error = "Passwords do not match!";
            }

            elseif ($this->user->findByEmail($email)) {
                $error = "Email is already registered!";
            }

            else {

                if ($this->user->register($name, $email, $password, $role)) {

                    header("Location: index.php?page=login&registered=1");
                    exit;

                } else {
                    $error = "Could not create account!";
                }
            }
        }

        require "views/sign-up.php";
    }
    
    public function login()
    {
        $error = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";
            $selectedRole = $_POST["role"] ?? "";

            if ($email == "" || $password == "") {

                $error = "Please fill out all fields!";

            } else {

                // Find user in database
                $user = $this->user->findByEmail($email);

                // Check email, password AND selected role
                if (
                    $user &&
                    password_verify($password, $user["password"]) &&
                    $selectedRole == $user["role"]
                ) {

                    session_regenerate_id(true);

                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["name"] = $user["name"];
                    $_SESSION["role"] = $user["role"];

                    // Redirect according to role
                    if ($user["role"] == "student") {

                        header("Location: /web_tech_project/index.php?page=student-dashboard");

                    } elseif ($user["role"] == "teacher") {

                        header("Location: /web_tech_project/index.php?page=teacher-dashboard");

                    } elseif ($user["role"] == "admin") {

                        header("Location: /web_tech_project/index.php?page=admin-dashboard");

                    }

                    exit;

                } else {

                    $error = "Invalid email, password, or selected role!";
                }
            }
        }

        require "views/log-in.php";
    }

    public function logout()
    {
        $_SESSION = [];

        session_destroy();

        header("Location: index.php?page=login");
        exit;
    }

    public function studentDashboard()
    {
        // CHECK STUDENT AUTHENTICATION
        if (
            !isset($_SESSION["user_id"]) ||
            $_SESSION["role"] != "student"
        ) {
            header("Location: index.php?page=login");
            exit;
        }

        $student_id = $_SESSION["user_id"];

        // ENROLL IN COURSE
        if (isset($_POST["enroll"])) {

            $course_id = (int)($_POST["course_id"] ?? 0);

            if ($course_id > 0) {
                $this->user->enrollCourse($student_id, $course_id);
            }

            header("Location: index.php?page=student-dashboard");
            exit;
        }

        // REMOVE COURSE
        if (isset($_POST["remove"])) {

            $course_id = (int)($_POST["course_id"] ?? 0);

            if ($course_id > 0) {
                $this->user->removeCourse($student_id, $course_id);
            }

            header("Location: index.php?page=student-dashboard");
            exit;
        }

        // FETCH STUDENT INFORMATION
        $student = $this->user->getUserById($student_id);

        // FETCH ENROLLED COURSES
        $enrolled_courses = $this->user->getEnrolledCourses($student_id);

        // FETCH AVAILABLE COURSES
        $available_courses = $this->user->getAvailableCourses($student_id);

        require "views/student-dashboard.php";
    }

    public function teacherDashboard()
    {
        if (
            !isset($_SESSION["user_id"]) ||
            $_SESSION["role"] != "teacher"
        ) {
            header("Location: index.php?page=login");
            exit;
        }

        require "views/teacher-dashboard.php";
    }

}

?>
