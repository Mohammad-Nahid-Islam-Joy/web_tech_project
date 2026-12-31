<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>

    <link rel="stylesheet" href="asset/student_style.css">

</head>

<body>

<!-- MAIN DASHBOARD -->

<div class="dashboard">

    <header>

        <div class="logo">

            <span>CP</span>

            CoursePortal

        </div>

        <div class="user-info">

            <span>Rayma</span>

            <span>STU-2026-041</span>

            <button>Logout</button>

        </div>

    </header>

    <main>

        <div class="heading">

            <div>

                <h2>Enrolled Courses</h2>

                <p>Manage your active semester course registrations.</p>

            </div>

            <a href="#enrollPopup" class="enroll-main">

                Enroll in Course

            </a>

        </div>

        <!-- ENROLLED COURSES TABLE -->

        <table class="main-table">

            <tr>

                <th>Course ID</th>

                <th>Course Name</th>

                <th>Teacher Name</th>

                <th>Action</th>

            </tr>

            <tr>

                <td>CSE-301</td>

                <td>Web Technologies</td>

                <td>Dr. Tariqul Islam</td>

                <td>

                    <a href="#removePopup" class="remove">Remove</a>

                </td>

            </tr>

            <tr>

                <td>CSE-204</td>

                <td>Database Management Systems</td>

                <td>Prof. Nusrat Jahan</td>

                <td>

                    <a href="#removePopup" class="remove">Remove</a>

                </td>

            </tr>

            <tr>

                <td>CSE-310</td>

                <td>Object Oriented Programming</td>

                <td>Kamrul Hasan</td>

                <td>

                    <a href="#removePopup" class="remove">Remove</a>

                </td>

            </tr>

        </table>

    </main>

</div>

<!-- ENROLL COURSE OVERLAY -->

<div id="enrollPopup" class="overlay">

    <div class="enroll-box">

        <a href="#" class="close">&times;</a>

        <h2>Enroll in Course</h2>

        <p>Select an available course to add it to your schedule.</p>

        <hr>

        <table class="popup-table">

            <tr>

                <th>Course ID</th>

                <th>Course Name</th>

                <th>Teacher Name</th>

                <th>Action</th>

            </tr>

            <tr>

                <td>CSE-402</td>

                <td>Software Engineering</td>

                <td>Dr. Tariqul Islam</td>

                <td>

                    <a href="#" class="enroll-btn">Enroll</a>

                </td>

            </tr>

            <tr>

                <td>CSE-415</td>

                <td>Computer Networks</td>

                <td>Prof. Nusrat Jahan</td>

                <td>

                    <a href="#" class="enroll-btn">Enroll</a>

                </td>

            </tr>

            <tr>

                <td>MAT-205</td>

                <td>Discrete Mathematics</td>

                <td>Kamrul Hasan</td>

                <td>

                    <a href="#" class="enroll-btn">Enroll</a>

                </td>

            </tr>

        </table>

        <div class="popup-footer">

            <a href="#" class="close-btn">Close</a>

        </div>

    </div>

</div>

<!-- REMOVE COURSE OVERLAY -->

<div id="removePopup" class="overlay">

    <div class="remove-box">

        <h2>Remove Course</h2>

        <p>

            Are you sure you want to remove

            <strong>Web Technologies</strong>?

            This action cannot be undone.

        </p>

        <hr>

        <div class="remove-actions">

            <a href="#" class="cancel-btn">Cancel</a>

            <a href="#" class="confirm-btn">

                Confirm Remove

            </a>

        </div>

    </div>

</div>

</body>

</html>