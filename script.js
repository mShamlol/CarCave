function generatePassword() {

    let length = Math.floor(Math.random() * 9) + 8;

    let lowercase = "abcdefghijklmnopqrstuvwxyz";
    let uppercase = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    let numbers = "0123456789";
    let special = "!@#$%^&*()_+-=";

    let allChars = lowercase + uppercase + numbers + special;

    let password = "";

    password += lowercase[Math.floor(Math.random() * lowercase.length)];
    password += uppercase[Math.floor(Math.random() * uppercase.length)];
    password += numbers[Math.floor(Math.random() * numbers.length)];
    password += special[Math.floor(Math.random() * special.length)];

    for (let i = 4; i < length; i++) {
        let randomIndex = Math.floor(Math.random() * allChars.length);
        password += allChars[randomIndex];
    }

    document.getElementById("password").value = password;
}

function togglePassword(id) {

    let passwordInput = document.getElementById(id);

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }
}

let password = document.getElementById("password");
let strength = document.getElementById("strength");

password.addEventListener("input", function() {
    let value = password.value;
    let score = 0;

    if (value.length >= 8) score++;
    if (/[A-Z]/.test(value)) score++;
    if (/[a-z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[!@#$%^&*(),.?":{}|<>]/.test(value)) score++;

    if (value.length === 0) {
        strength.textContent = "";
    } 
    else if (score <= 2) {
        strength.textContent = "Weak password";
        strength.style.color = "red";
    } 
    else if (score <= 4) {
        strength.textContent = "Medium password";
        strength.style.color = "orange";
    } 
    else {
        strength.textContent = "Strong password";
        strength.style.color = "green";
    }
});