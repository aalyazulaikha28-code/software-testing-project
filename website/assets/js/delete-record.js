document.addEventListener("DOMContentLoaded", () => {
    const deleteForms = document.querySelectorAll("form.delete-record-form");

    deleteForms.forEach((form) => {
        form.addEventListener("submit", (event) => {
            const recordName = (form.dataset.recordName || "").trim();
            const label = recordName !== "" ? recordName : "this record";
            const confirmed = window.confirm(
                `Are you sure you want to delete ${label}?`
            );

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
});