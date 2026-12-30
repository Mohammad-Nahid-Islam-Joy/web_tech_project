
<!DOCTYPE html>
<html>

<head>
    <title>EduEnroll - Sign In</title>
    <link rel="stylesheet" href="asset/style.css">
</head>

<body>
    <script src="asset/script.js"></script>

    <div id="mainBox">

        <center>
            <div id="logo">
                <span id="logoIcon">🎓</span>
                <span>EduEnroll</span>
            </div>
            <h2 id="welcome">Welcome Back</h2>
            <p>Sign in to access your academic dashboard</p>

            <?php if (!empty($error)): ?>
                <p style="color: red;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <form id="loginForm" method="POST"
                action="/web_tech_project/index.php?page=login" onsubmit="return login()">

                <div id="role">
                    <input type="radio" name="role" value="student" checked> Student
                    <input type="radio" name="role" value="teacher"> Teacher
                    <input type="radio" name="role" value="admin"> Admin
                </div>

                <br><br>

                <label id="emailLabel">Institutional Email</label><br>
                <input type="email" placeholder="student@edu.com"
                    id="email" name="email" required>

                <br><br>

                <div id="passwordLine">
                    <label>Password</label>
                </div>
                <input type="password" id="password"
                    name="password" placeholder="Enter password" required>

                <br><br>

                <label class="show-password">
                    <input type="checkbox" onchange="togglePassword('password')">
                    <span>Show Password</span>
                </label>

                <br><br>

                <button type="submit" id="signIn">Sign In→</button>
                <hr id="loginLine">
                <br>

                <p id="signupLine">
                    Don't have an account?
                    <a href="/web_tech_project/index.php?page=signup">Sign Up</a>
                </p>

            </form>

        </center>
    </div>
</body>

</html>
