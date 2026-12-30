
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="asset/admin_style.css">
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
                <span>Administrator</span>
                <button>Logout</button>
            </div>

        </header>

        <!-- MAIN CONTENT -->
        <main>

            <div class="heading">

                <div>
                    <h2>User Management</h2>
                    <p>Manage registered Student and Teacher accounts.</p>
                </div>

                <a href="#addUserPopup" class="add-main">
                    Add User
                </a>

            </div>

            <!-- USER TABLE -->
            <table class="main-table">

                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>

                <tr>
                    <td>STU-2026-041</td>
                    <td>Nahid Islam</td>
                    <td>nahid@email.com</td>
                    <td>
                        <span class="student-role">Student</span>
                    </td>
                    <td>
                        <a href="#updateUserPopup" class="update">Update</a>
                        <a href="#removeUserPopup" class="remove">Remove</a>
                    </td>
                </tr>

                <tr>
                    <td>TCH-2026-012</td>
                    <td>Dr. Tariqul Islam</td>
                    <td>tariqul@email.com</td>
                    <td>
                        <span class="teacher-role">Teacher</span>
                    </td>
                    <td>
                        <a href="#updateUserPopup" class="update">Update</a>
                        <a href="#removeUserPopup" class="remove">Remove</a>
                    </td>
                </tr>

                <tr>
                    <td>STU-2026-042</td>
                    <td>Rahim Ahmed</td>
                    <td>rahim@email.com</td>
                    <td>
                        <span class="student-role">Student</span>
                    </td>
                    <td>
                        <a href="#updateUserPopup" class="update">Update</a>
                        <a href="#removeUserPopup" class="remove">Remove</a>
                    </td>
                </tr>

                <tr>
                    <td>TCH-2026-013</td>
                    <td>Prof. Nusrat Jahan</td>
                    <td>nusrat@email.com</td>
                    <td>
                        <span class="teacher-role">Teacher</span>
                    </td>
                    <td>
                        <a href="#updateUserPopup" class="update">Update</a>
                        <a href="#removeUserPopup" class="remove">Remove</a>
                    </td>
                </tr>

            </table>

        </main>

    </div>


    <!-- ADD USER POPUP -->
    <div id="addUserPopup" class="overlay">

        <div class="form-box">

            <a href="#" class="close">&times;</a>

            <h2>Add User</h2>

            <p>Create a new Student or Teacher account.</p>

            <hr>

            <form>

                <label>Name</label>
                <input type="text" placeholder="Full name" required>

                <label>Email</label>
                <input type="email" placeholder="user@university.edu" required>

                <label>Password</label>
                <input type="password" placeholder="Initial password" required>

                <label>Role</label>

                <select required>
                    <option value="Student">Student</option>
                    <option value="Teacher">Teacher</option>
                </select>

                <div class="popup-footer">
                    <a href="#" class="cancel-btn">Cancel</a>
                    <button type="submit" class="add-btn">Add User</button>
                </div>

            </form>

        </div>

    </div>


    <!-- UPDATE USER POPUP -->
    <div id="updateUserPopup" class="overlay">

        <div class="form-box">

            <a href="#" class="close">&times;</a>

            <h2>Update User</h2>

            <p>Modify user account details and role.</p>

            <hr>

            <form>

                <label>Name</label>
                <input type="text" value="Nahid Islam">

                <label>Email</label>
                <input type="email" value="nahid@email.com">

                <label>Role</label>

                <select>
                    <option value="Student">Student</option>
                    <option value="Teacher">Teacher</option>
                </select>

                <div class="popup-footer">
                    <a href="#" class="cancel-btn">Cancel</a>
                    <button type="submit" class="add-btn">Save Changes</button>
                </div>

            </form>

        </div>

    </div>


    <!-- REMOVE USER POPUP -->
    <div id="removeUserPopup" class="overlay">

        <div class="remove-box">

            <h2>Remove User</h2>

            <p>
                Are you sure you want to remove
                <strong>Nahid Islam</strong>?
                This account and its records will be deleted.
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
