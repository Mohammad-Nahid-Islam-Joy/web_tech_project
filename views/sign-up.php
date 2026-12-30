
<!DOCTYPE html>
<html>

<head>
    <title>EduEnroll - Sign Up</title>
    <link rel="stylesheet" href="asset/style.css">
</head>

<body>
    <script src="asset/script.js"></script>

    <center>

        <table id="signupTable" width="450" cellpadding="10" cellspacing="0">

            <tr>
                <td align="center">
                    <div id="logo">
                        <span id="logoIcon">🎓</span>
                        <span>EduEnroll</span>
                    </div>
                    <h2 id="createTitle">Create Account</h2>
                    <p id="getStarted">Get started with EduEnroll</p>
                </td>
            </tr>

            <tr>
                <td>
                    <form id="signupForm" method="POST"
                        action="/web_tech_project/index.php?page=signup" onsubmit="return signUp()">

                        <div id="roleBox">
                            <h3 id="selectRole">Select Role</h3>
                            <div id="roleOptions">
                                <label>
                                    <input type="radio" name="role" value="student" checked>
                                    Student
                                </label>
                                <label>
                                    <input type="radio" name="role" value="teacher">
                                    Teacher
                                </label>
                            </div>
                        </div>

                        <label id="nameLabel">
                            <h3>Full Name</h3>
                        </label>
                        <input type="text" id="fullName" name="name"
                            placeholder="Elena Rostova" size="50" required>

                        <label id="emailAddressLabel">
                            <h3>Email Address</h3>
                        </label>
                        <input type="email" id="emailAddress" name="email"
                            placeholder="elena.rostova@example.com" size="50" required>

                        <div id="passwordBox">

                            <div>
                                <label id="passwordLabel">
                                    <h3>Password</h3>
                                </label>

                                <input type="password" id="newPassword" name="password"
                                    placeholder="Password" required>

                                <label class="show-password">
                                    <input type="checkbox" onchange="togglePassword('newPassword')">
                                    <span>Show Password</span>
                                </label>
                            </div>

                            <div>
                                <label id="confirmLabel">
                                    <h3>Confirm Password</h3>
                                </label>

                                <input type="password" id="confirmPassword" name="confirm_password"
                                    placeholder="Confirm Password" required>

                                <label class="show-password">
                                    <input type="checkbox" onchange="togglePassword('confirmPassword')">
                                    <span>Show Password</span>
                                </label>
                            </div>

                        </div>

                        <br><br>

                        <center>
                            <button type="submit" id="createAccount">
                                Create Account →
                            </button>
                        </center>

                        <center>
                            <hr id="loginLine">
                            <p id="signupLine">
                                Already have an account?
                                <a href="/web_tech_project/index.php?page=login">Sign In</a>
                            </p>
                        </center>

                    </form>
                </td>
            </tr>

        </table>

    </center>

</body>

</html>
