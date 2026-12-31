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

            <span>🎓</span>

            EduEnroll

        </div>

        <div class="user-info">

            <span><?= htmlspecialchars($student["name"]) ?></span>

            <span>Student ID: <?= $student["id"] ?></span>

            <form action="index.php" method="GET">
                <input type="hidden" name="page" value="logout">
                <button type="submit">Logout</button>
            </form>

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

            <?php foreach ($enrolled_courses as $course): ?>

            <tr>
                <td><?= $course["id"] ?></td>

                <td><?= htmlspecialchars($course["course_name"]) ?></td>

                <td><?= htmlspecialchars($course["teacher_name"] ?? "Not Assigned") ?></td>

                <td>
                    <a
                        href="#removePopup"
                        class="remove"
                        data-course-id="<?= $course["id"] ?>"
                        data-course-name="<?= htmlspecialchars($course["course_name"], ENT_QUOTES) ?>"
                    >
                        Remove
                    </a>
                </td>
            </tr>

            <?php endforeach; ?>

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

            <?php foreach ($available_courses as $course): ?>

            <tr>
                <td><?= $course["id"] ?></td>

                <td><?= htmlspecialchars($course["course_name"]) ?></td>

                <td><?= htmlspecialchars($course["teacher_name"] ?? "Not Assigned") ?></td>

                <td>
                    <form action="index.php?page=student-dashboard" method="POST">

                        <input type="hidden" name="course_id"
                            value="<?= $course["id"] ?>">

                        <button type="submit" name="enroll" class="enroll-btn">
                            Enroll
                        </button>

                    </form>
                </td>
            </tr>

            <?php endforeach; ?>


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

            <strong id="removeCourseName"></strong>?

            This action cannot be undone.

        </p>

        <hr>

        <div class="remove-actions">

            <a href="#" class="cancel-btn">Cancel</a>

            <form action="index.php?page=student-dashboard" method="POST">

                <input type="hidden" name="course_id" id="removeCourseId">

                <button type="submit" name="remove" class="confirm-btn">
                    Confirm Remove
                </button>

            </form>

        </div>

    </div>

</div>

<script>

    const removeButtons = document.querySelectorAll(".remove");

    const removeCourseId = document.getElementById("removeCourseId");

    const removeCourseName = document.getElementById("removeCourseName");

    removeButtons.forEach(button => {

        button.addEventListener("click", function () {

            removeCourseId.value = this.dataset.courseId;

            removeCourseName.textContent = this.dataset.courseName;

        });

    });

</script>

</body>

</html>