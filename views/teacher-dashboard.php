<?php if (isset($_SESSION["success"])): ?>

    <script>
        alert("<?= htmlspecialchars($_SESSION["success"], ENT_QUOTES) ?>");
    </script>

    <?php unset($_SESSION["success"]); ?>

<?php endif; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teacher Dashboard</title>

    <link rel="stylesheet" href="asset/teacher_style.css">
</head>

<body>

    <!-- MAIN DASHBOARD -->

    <div class="dashboard">

        <!-- HEADER -->

        <header>

            <div class="logo">
                <span>🎓</span>
                EduEnroll
            </div>

            <div class="user-info">

                <span>
                    <?= htmlspecialchars($teacher["name"]) ?>
                </span>

                <span>
                    Teacher ID: <?= htmlspecialchars($teacher["id"]) ?>
                </span>

                <form action="index.php" method="GET">
                    <input type="hidden" name="page" value="logout">
                    <button type="submit">Logout</button>
                </form>

            </div>

        </header>

        <main>

            <!-- DASHBOARD HEADING -->

            <div class="heading">

                <div>
                    <h2>My Courses</h2>
                    <p>Edit course titles or add new courses for student enrollment.</p>
                </div>

                <a href="#addPopup" class="add-main">
                    Add Course
                </a>

            </div>


        
            <!-- COURSE TABLE -->

            <table class="main-table">

                <tr>
                    <th>Course ID</th>
                    <th>Course Name</th>
                    <th>Number of Enrolled Students</th>
                    <th>Action</th>
                </tr>

                <?php if ($teacher_courses->num_rows > 0): ?>

                    <?php while ($course = $teacher_courses->fetch_assoc()): ?>

                        
                        <tr>

                            <td>
                                <?= htmlspecialchars($course["id"]) ?>
                            </td>

                            <td>
                                <form
                                    id="updateCourse<?= $course["id"] ?>"
                                    action="index.php?page=teacher-dashboard"
                                    method="POST"
                                >

                                    <input
                                        type="hidden"
                                        name="course_id"
                                        value="<?= $course["id"] ?>"
                                    >

                                    <input
                                        type="text"
                                        name="course_name"
                                        value="<?= htmlspecialchars($course["course_name"]) ?>"
                                        required
                                    >

                                </form>
                            </td>

                            <td>
                                <?= htmlspecialchars($course["total_students"]) ?>
                            </td>

                            <td>
                                <button
                                    type="submit"
                                    form="updateCourse<?= $course["id"] ?>"
                                    name="update_course"
                                    class="update-btn"
                                >
                                    Save
                                </button>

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


                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">
                            No courses have been added yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </table>


        </main>

    </div>

    
    <!-- ADD COURSE OVERLAY -->

    <div id="addPopup" class="overlay">

        <form action="index.php?page=teacher-dashboard" method="POST" class="add-box">

            <a href="#" class="close">&times;</a>

            <h2>Add Course</h2>

            <p>Create a new course for students to enroll in.</p>

            <hr>

            <div class="course-form">

                <label for="courseName">Course Name</label>

                <input
                    type="text"
                    id="courseName"
                    name="course_name"
                    placeholder="e.g. Operating Systems"
                    required
                >

            </div>

            <div class="popup-footer">

                <a href="#" class="close-btn">
                    Cancel
                </a>

                <button type="submit" name="add_course" class="add-btn">
                    Add Course
                </button>

            </div>

        </form>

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

                <a href="#" class="cancel-btn">
                    Cancel
                </a>

                <form action="index.php?page=teacher-dashboard" method="POST">

                    <input
                        type="hidden"
                        name="course_id"
                        id="removeCourseId"
                    >

                    <button type="submit" name="remove_course" class="confirm-btn">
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