
<?php

class AdminController
{
    private $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function adminDashboard()
    {
        // CHECK ADMIN ACCESS
        if (
            !isset($_SESSION["user_id"]) ||
            $_SESSION["role"] != "admin"
        ) {
            header("Location: index.php?page=login");
            exit;
        }

        $error = "";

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

        // LOAD ADMIN DASHBOARD
        require "views/admin-dashboard.php";
    }
}

?>
