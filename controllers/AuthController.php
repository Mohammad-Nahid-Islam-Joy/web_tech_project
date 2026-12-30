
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
        if (
            !isset($_SESSION["user_id"]) ||
            $_SESSION["role"] != "student"
        ) {
            header("Location: index.php?page=login");
            exit;
        }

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

    
    public function adminDashboard()
    {
        if (
            !isset($_SESSION["user_id"]) ||
            $_SESSION["role"] != "admin"
        ) {
            header("Location: index.php?page=login");
            exit;
        }

        // ADD USER
        if (isset($_POST["add_user"])) {

            $name = trim($_POST["name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";
            $role = $_POST["role"] ?? "";

            if (
                $name !== "" &&
                filter_var($email, FILTER_VALIDATE_EMAIL) &&
                $password !== "" &&
                in_array($role, ["student", "teacher"], true)
            ) {
                try {

                    $this->user->register(
                        $name,
                        $email,
                        $password,
                        $role
                    );

                    header("Location: index.php?page=admin-dashboard");
                    exit;

                } catch (mysqli_sql_exception $e) {

                    $error = "This email is already registered.";

                }

            } else {

                $error = "Please enter valid user information.";

            }
        }

        // UPDATE USER
        if (isset($_POST["update_user"])) {

            $id = (int) ($_POST["id"] ?? 0);
            $name = trim($_POST["name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $role = $_POST["role"] ?? "";

            if (
                $id > 0 &&
                $name !== "" &&
                filter_var($email, FILTER_VALIDATE_EMAIL) &&
                in_array($role, ["student", "teacher"], true)
            ) {

                try {

                    $this->user->updateUser(
                        $id,
                        $name,
                        $email,
                        $role
                    );

                    echo "<script>
                        alert('User updated successfully!');
                        window.location.href = 'index.php?page=admin-dashboard';
                    </script>";
                    exit;

                } catch (mysqli_sql_exception $e) {

                    $error = "This email is already registered.";

                }

            } else {

                $error = "Please enter valid user information.";

            }
        }

        // REMOVE USER
        if (isset($_POST["delete_user"])) {

            $id = (int) ($_POST["id"] ?? 0);

            if ($id > 0) {

                if ($this->user->deleteUser($id)) {

                    echo "<script>
                        alert('User deleted successfully!');
                        window.location.href = 'index.php?page=admin-dashboard';
                    </script>";
                    exit;

                } else {

                    $error = "Could not delete user.";

                }

            } else {

                $error = "Invalid user ID.";

            }
        }

        // GET ALL USERS
        $users = $this->user->getAllUsers();

        require "views/admin-dashboard.php";
    }

}

?>
