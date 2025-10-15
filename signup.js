document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("#signup-form");
    const passwordInput = document.querySelector("#password");
    const strengthDisplay = document.querySelector("#password-strength");

    // Password Strength & Length Feedback
    passwordInput.addEventListener("input", function () {
        const password = passwordInput.value;
        const length = password.length;

        let strength = "";
        let color = "";

        if (length === 0) {
            strength = "";
        } else if (length < 8) {
            strength = `Too short (${length}/8 characters)`;
            color = "red";
        } else if (length >= 8 && length < 12) {
            strength = `Good (${length} characters)`;
            color = "orange";
        } else {
            strength = `Strong (${length} characters)`;
            color = "green";
        }

        strengthDisplay.textContent = strength;
        strengthDisplay.style.color = color;
    });

    // Form Submit Validation
    form.addEventListener("submit", function (e) {
        const name = document.querySelector("#name").value.trim();
        const email = document.querySelector("#email").value.trim();
        const phone = document.querySelector("#phone").value.trim();
        const password = passwordInput.value.trim();
        const role = document.querySelector("#role").value;

        let errors = [];

        if (name === "") errors.push("Name is required.");
        if (!email.match(/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/)) errors.push("Invalid email format.");
        if (phone.length < 10) errors.push("Phone must be at least 10 digits.");
        if (password.length < 8) errors.push("Password must be at least 8 characters.");
        if (role === "") errors.push("Please select a role.");

        if (errors.length > 0) {
            e.preventDefault();
            alert(errors.join("\n"));
        }
    });
});
