<?php
class Database
{
    public $message = "";

    public function connect()
    {
        mysqli_report(MYSQLI_REPORT_OFF);

        $conn = mysqli_connect("localhost", "root", "", "student_course_management");

        if (!$conn) {
            die("Database connection failed: " . mysqli_connect_error());
        }

        $this->message = "Database connected successfully!";
        return $conn;
    }
}
