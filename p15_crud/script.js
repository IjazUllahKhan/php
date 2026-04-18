function validateForm() {
    let name = document.forms["userForm"]["name"].value;
    let email = document.forms["userForm"]["email"].value;

    if (name === "" || email === "") {
        alert("Name and Email are required!");
        return false;
    }

    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
        alert("Invalid email format!");
        return false;
    }

    return true;
}