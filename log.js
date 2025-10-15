document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.querySelector("#login-form");

    loginForm.addEventListener("submit", function (e) {
        const email = document.querySelector("#email").value.trim();
        const password = document.querySelector("#password").value.trim();

        if (email === "" || password === "") {
            e.preventDefault();
            alert("Please fill in both email and password.");
        }
    });
});
