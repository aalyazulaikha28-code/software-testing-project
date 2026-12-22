document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("add-record-form");
    if (!form) return;

    const nameInput = document.getElementById("record-name");
    const phoneInput = document.getElementById("record-phone");
    const emailInput = document.getElementById("record-email");
    const stateInput = document.getElementById("record-state");
    const genderInput = document.getElementById("record-gender");
    const plantTypeInput = document.getElementById("plant-type");
    const locationInput = document.getElementById("record-location");

    const setFieldError = (id, message) => {
        const el = document.querySelector(`[data-error-for="${id}"]`);
        const input = document.getElementById(id);
        if (el) el.textContent = message;
        if (input) input.classList.toggle("input-invalid", Boolean(message));
    };

    form.addEventListener("submit", (e) => {
        let valid = true;

        const nameVal = (nameInput?.value || "").trim();
        if (nameVal.length < 2 || nameVal.length > 20) {
            setFieldError("record-name", "Name must be between 2 and 20 characters.");
            valid = false;
        } else {
            setFieldError("record-name", "");
        }

        const phoneVal = (phoneInput?.value || "").trim();
        if (!/^[0-9+\-\s()]{7,20}$/.test(phoneVal)) {
            setFieldError("record-phone", "Phone number must be valid (7 to 20 characters).");
            valid = false;
        } else {
            setFieldError("record-phone", "");
        }

        const emailVal = (emailInput?.value || "").trim();
        if (emailVal === "" || emailVal.length > 50 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
            setFieldError("record-email", "Please enter a valid email address (max 50 characters).");
            valid = false;
        } else {
            setFieldError("record-email", "");
        }

        const stateVal = (stateInput?.value || "").trim();
        if (stateVal === "" || stateVal.length > 50) {
            setFieldError("record-state", "State is required and must not exceed 50 characters.");
            valid = false;
        } else {
            setFieldError("record-state", "");
        }

        const genderVal = (genderInput?.value || "").trim();
        if (!["Male", "Female", "Other"].includes(genderVal)) {
            setFieldError("record-gender", "Please select a valid gender option.");
            valid = false;
        } else {
            setFieldError("record-gender", "");
        }

        const plantTypeVal = (plantTypeInput?.value || "").trim();
        if (plantTypeVal.length > 50) {
            setFieldError("plant-type", "Plant type must not exceed 50 characters.");
            valid = false;
        } else {
            setFieldError("plant-type", "");
        }

        const locationVal = (locationInput?.value || "").trim();
        if (locationVal.length > 100) {
            setFieldError("record-location", "Location must not exceed 100 characters.");
            valid = false;
        } else {
            setFieldError("record-location", "");
        }

        if (!valid) {
            e.preventDefault();
        }
    });
});