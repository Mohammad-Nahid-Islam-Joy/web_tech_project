function signUp() {

    let name = document.getElementById("fullName").value.trim();
    let email = document.getElementById("emailAddress").value.trim();
    let password = document.getElementById("newPassword").value;
    let confirmPassword = document.getElementById("confirmPassword").value;

    if (name === "" || email === "" || password === "" || confirmPassword === "") {
        alert("Please fill out all fields!");
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address!");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters!");
        return false;
    }

    if (password !== confirmPassword) {
        alert("Passwords do not match!");
        return false;
    }

    return true;
}


function login() {

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;

    if (email === "" || password === "") {
        alert("Please fill out all fields!");
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address!");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters!");
        return false;
    }

    return true;
}


function toggleAddPassword() {

    const password = document.getElementById("addUserPassword");
    const checkbox = document.getElementById("showAddPassword");

    if (checkbox.checked) {
        password.type = "text";
    } else {
        password.type = "password";
    }

}

// SHOW / HIDE PASSWORD

function togglePassword(passwordId) {

    const password = document.getElementById(passwordId);

    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }

}


