// Create user Form validator
function validateform() {
    let x = document.forms["newuserform"]["name"].value;
    if (x == "") {
        alert("Name field cannot be left empty");
        return false;  // Prevents redirection
    }

    let y = document.forms["newuserform"]["gender"].value;
    if (y == "") {
        alert("Please select some gender");
        return false;
    }

    let z = document.forms["newuserform"]["phoneno"].value;
    if (z == "") {
        alert("Phone number field cannot be left empty");
        return false;
    }

    let a = document.forms["newuserform"]["email"].value;
    if (a == "") {
        alert("Email field cannot be left empty");
        return false;
    }

    let b = document.forms["newuserform"]["city"].value;
    if (b == "") {
        alert("Enter the name of the city you reside in");
        return false;
    }

    let c = document.forms["newuserform"]["username"].value;
    if (c == "") {
        alert("Username field cannot be left empty");
        return false;
    }

    let d = document.forms["newuserform"]["password"].value;
    if (d == "") {
        alert("Password field cannot be left empty");
        return false;
    }

    let e = document.forms["newuserform"]["confirmpassword"].value;
    if (e == "") {
        alert("Confirm Password field cannot be left empty");
        return false;
    }

    let k = 0;
    for (let i = 0; i < x.length; i++) {
        if ((x[i] >= "A" && x[i] <= "Z") || (x[i] >= "a" && x[i] <= "z") || x[i] == " " || k != 0) continue;
        else {
            alert("Name cannot have any special characters");
            return false;
        }
    }

    let l = 0;
    for (let i = 0; i < z.length; i++) {
        if ((z[i] >= "0" && z[i] <= "9" && z.length == 10) || l != 0) continue;
        else {
            alert("Please enter a valid phone number");
            return false;
        }
    }

    let m = 0;
    for (let i = 0; i < c.length; i++) {
        if ((c[i] >= "A" && c[i] <= "Z") || (c[i] >= "a" && c[i] <= "z") || c[i] == " " || m != 0 || c[i] == "_" || ((c[i] >= "0" && c[i] <= "9"))) continue;
        else {
            alert("Username can contain only letters, numbers or an underscore");
            return false;
        }
    }

    let checker = 0;
    let aa = 0, bb = 0, cc = 0;
    for (let i = 0; i < d.length; i++) {
        if (d[i] >= "a" && d[i] <= "z" && aa == 0) {
            checker++;
            aa = 1;
            continue;
        }
        if (d[i] >= "A" && d[i] <= "Z" && bb == 0) {
            checker++;
            bb = 1;
            continue;
        }
        if (d[i] >= "0" && d[i] <= "9" && cc == 0) {
            checker++;
            cc = 1;
            continue;
        }
    }

    if (checker < 3 || d.length < 5) {
        alert("Password is not strong enough. Ensure that your password is at least 5 characters long, has at least one lowercase, one uppercase character, and a digit.");
        return false;
    }

    if (d.length > 20) {
        alert("Your Password is too long");
        return false;
    }

    if (d != e) {
        alert("The Passwords don't match");
        return false;
    }

    return true;  // Only return true if all validations pass
}

function executeAndRedirect() {
    if (validateform()) {  // Redirect only if the form is valid
        window.location.href = "http://localhost/Movie-Booking-Website-main/Movie-Booking-Website-main/2020115013_Project/login.php";
    }
}
