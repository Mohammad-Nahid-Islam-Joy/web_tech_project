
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
                <span>Dr. Tariqul Islam</span>
                <span>TCH-104</span>
                <button>Logout</button>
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

                <tr>
                    <td>CSE-301</td>

                    <td>
                        <input type="text" value="Web Technologies">
                    </td>

                    <td>42</td>

                    <td>
                        <a href="#removePopup" class="remove">
                            Remove
                        </a>
                    </td>
                </tr>

                <tr>
                    <td>CSE-402</td>

                    <td>
                        <input type="text" value="Software Engineering">
                    </td>

                    <td>36</td>

                    <td>
                        <a href="#removePopup" class="remove">
                            Remove
                        </a>
                    </td>
                </tr>

                <tr>
                    <td>CSE-420</td>

                    <td>
                        <input type="text" value="Compiler Design">
                    </td>

                    <td>28</td>

                    <td>
                        <a href="#removePopup" class="remove">
                            Remove
                        </a>
                    </td>
                </tr>

            </table>

        </main>

    </div>


    <!-- ADD COURSE OVERLAY -->

    <div id="addPopup" class="overlay">

        <div class="add-box">

            <a href="#" class="close">&times;</a>

            <h2>Add Course</h2>

            <p>Create a new course for students to enroll in.</p>

            <hr>

            <div class="course-form">

                <label for="courseName">Course Name</label>

                <input
                    type="text"
                    id="courseName"
                    placeholder="e.g. Operating Systems"
                >

            </div>

            <div class="popup-footer">

                <a href="#" class="close-btn">
                    Cancel
                </a>

                <a href="#" class="add-btn">
                    Add Course
                </a>

            </div>

        </div>

    </div>


    <!-- REMOVE COURSE OVERLAY -->

    <div id="removePopup" class="overlay">

        <div class="remove-box">

            <h2>Remove Course</h2>

            <p>
                Are you sure you want to remove this course?
                This action cannot be undone.
            </p>

            <hr>

            <div class="remove-actions">

                <a href="#" class="cancel-btn">
                    Cancel
                </a>

                <a href="#" class="confirm-btn">
                    Confirm Remove
                </a>

            </div>

        </div>

    </div>

</body>

</html>