document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("add-record-form");
    if (!form) return;

    const nameInput = document.getElementById("plant-name");
    const intervalInput = document.getElementById("watering-interval");
    const notesInput = document.getElementById("care-notes");
    const counter = document.getElementById("notes-counter");

    const setFieldError = (id, message) => {
        const el = document.querySelector(`[data-error-for="${id}"]`);
        const input = document.getElementById(id);
        if (el) el.textContent = message;
        if (input) input.classList.toggle("input-invalid", Boolean(message));
    };

    const updateCounter = () => {
        if (notesInput && counter) {
            counter.textContent = `${notesInput.value.length} / 500`;
        }
    };

    updateCounter();
    notesInput?.addEventListener("input", updateCounter);

    form.addEventListener("submit", (e) => {
        let valid = true;

        const nameVal = (nameInput?.value || "").trim();
        if (nameVal.length < 2 || nameVal.length > 100) {
            setFieldError("plant-name", "Plant name must be 2–100 characters.");
            valid = false;
        } else {
            setFieldError("plant-name", "");
        }

        const intervalVal = Number(intervalInput?.value);
        if (!Number.isInteger(intervalVal) || intervalVal < 1 || intervalVal > 365) {
            setFieldError("watering-interval", "Enter a number between 1 and 365.");
            valid = false;
        } else {
            setFieldError("watering-interval", "");
        }

        if (!valid) {
            e.preventDefault();
        }
    });
});
