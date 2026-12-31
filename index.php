<?php

session_start();

require "models/Database.php";
require "models/User.php";

require "controllers/AuthController.php";
require "controllers/AdminController.php";

$db = new Database();
$conn = $db->connect();

$user = new User($conn);
$auth = new AuthController($user);
$admin = new AdminController($user);

$page = $_GET["page"] ?? "login";

switch ($page) {

    case "signup":
        $auth->signUp();
        break;

    case "login":
        $auth->login();
        break;

    case "student-dashboard":
        $auth->studentDashboard();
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