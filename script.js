function signUp() {

    alert("Account created successfully!");

    window.location.href = "log-in.html";

    return false;
}

function login() {

    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    let role = document.querySelector(
        'input[name="role"]:checked'
    ).value;

    if (email == "" || password == "") {

        alert("Please fill out all fields!");

        return false;
    }

    if (role == "student") {

        window.location.href = "student-dashboard.html";

    }

    else if (role == "teacher") {

        window.location.href = "teacher-dashboard.html";

    }

    else if (role == "admin") {

        window.location.href = "admin-dashboard.html";

    }

    return false;
}
