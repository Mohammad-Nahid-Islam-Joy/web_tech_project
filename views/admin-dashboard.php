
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
                <a href="index.php?page=logout" class="logout-btn">
                    Logout
                </a>
            </div>

        </header>

        <!-- MAIN CONTENT -->
        <main>

            <div class="heading">

                <div>
                    <h2>User Management</h2>
                    <p>Manage registered Student and Teacher accounts.</p>

                    <?php if (!empty($error)): ?>
                        <p class="error-message">
                            <?= htmlspecialchars($error) ?>
                        </p>
                    <?php endif; ?>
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

                <?php foreach ($users as $row): ?>

                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>

                    <td><?= htmlspecialchars($row['name']) ?></td>

                    <td><?= htmlspecialchars($row['email']) ?></td>

                    <td>
                        <?php if ($row['role'] == 'student'): ?>
                            <span class="student-role">Student</span>
                        <?php else: ?>
                            <span class="teacher-role">Teacher</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <a href="#updateUserPopup<?= $row['id'] ?>" class="update">
                            Update
                        </a>

                        <a href="#removeUserPopup<?= $row['id'] ?>" class="remove">
                            Remove
                        </a>
                    </td>
                </tr>

                <?php endforeach; ?>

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

            
            <form method="POST" action="index.php?page=admin-dashboard">

                <label>Name</label>
                <input
                    type="text"
                    name="name"
                    placeholder="Full name"
                    required
                >

                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="user@university.edu"
                    required
                >

                <div class="password-field">

                    <label for="addUserPassword">Password</label>

                    <input
                        type="password"
                        id="addUserPassword"
                        name="password"
                        placeholder="Initial password"
                        required
                    >

                    <label class="show-password">
                        <input
                            type="checkbox"
                            id="showAddPassword"
                            onchange="toggleAddPassword()"
                        >
                        <span>Show Password</span>
                    </label>

                </div>

                <label>Role</label>

                <select name="role" required>
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                </select>

                <div class="popup-footer">

                    <a href="#" class="cancel-btn">Cancel</a>

                    <button
                        type="submit"
                        name="add_user"
                        class="add-btn"
                    >
                        Add User
                    </button>

                </div>

            </form>


        </div>

    </div>


    <!-- UPDATE USER POPUP -->

    <?php foreach ($users as $row): ?>

        <div id="updateUserPopup<?= $row['id'] ?>" class="overlay">

            <div class="form-box">

                <a href="#" class="close">&times;</a>

                <h2>Update User</h2>

                <p>Modify user account details and role.</p>

                <hr>

                <form method="POST" action="index.php?page=admin-dashboard">

                    <input
                        type="hidden"
                        name="id"
                        value="<?= htmlspecialchars($row['id']) ?>"
                    >

                    <label>Name</label>

                    <input
                        type="text"
                        name="name"
                        value="<?= htmlspecialchars($row['name']) ?>"
                        required
                    >

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($row['email']) ?>"
                        required
                    >

                    <label>Role</label>

                    <select name="role" required>

                        <option value="student"
                            <?= $row['role'] == 'student' ? 'selected' : '' ?>>
                            Student
                        </option>

                        <option value="teacher"
                            <?= $row['role'] == 'teacher' ? 'selected' : '' ?>>
                            Teacher
                        </option>

                    </select>

                    <div class="popup-footer">

                        <a href="#" class="cancel-btn">Cancel</a>

                        <button
                            type="submit"
                            name="update_user"
                            class="add-btn"
                        >
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>

        </div>

    <?php endforeach; ?>


    <!-- REMOVE USER POPUP -->
    <?php foreach ($users as $row): ?>

        <div id="removeUserPopup<?= $row['id'] ?>" class="overlay">

            <div class="remove-box">

                <a href="#" class="close">&times;</a>

                <h2>Remove User</h2>

                <p>
                    Are you sure you want to remove
                    <strong><?= htmlspecialchars($row['name']) ?></strong>?
                    This account and its related enrollment records will be deleted.
                </p>

                <hr>

                <form method="POST" action="index.php?page=admin-dashboard">

                    <input
                        type="hidden"
                        name="id"
                        value="<?= htmlspecialchars($row['id']) ?>"
                    >

                    <div class="remove-actions">

                        <a href="#" class="cancel-btn">Cancel</a>

                        <button
                            type="submit"
                            name="delete_user"
                            class="confirm-btn"
                        >
                            Confirm Remove
                        </button>

                    </div>

                </form>

            </div>

        </div>

    <?php endforeach; ?>

    <script src="asset/script.js"></script>
</body>
</html>
