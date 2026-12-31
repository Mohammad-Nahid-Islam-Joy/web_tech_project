<?php

session_start();

require "models/Database.php";
require "models/User.php";

require "controllers/AuthController.php";
require "controllers/AdminController.php";
require "controllers/StudentController.php";

$db = new Database();
$conn = $db->connect();

$user = new User($conn);
$auth = new AuthController($user);
$admin = new AdminController($user);
$student = new StudentController($conn);

$page = $_GET["page"] ?? "login";

switch ($page) {

    case "signup":
        $auth->signUp();
        break;

    case "login":
        $auth->login();
        break;

    case "student-dashboard":

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            if (isset($_POST["enroll"])) {
                $student->enroll();

            } elseif (isset($_POST["remove"])) {
                $student->remove();
            }

        } else {
            $student->dashboard();
        }

        break;

    case "teacher-dashboard":
        $auth->teacherDashboard();
        break;

    case "admin-dashboard":
        $admin->adminDashboard();
        break;

    case "logout":
        $auth->logout();
        break;

    default:
        $auth->login();
        break;
}

?>