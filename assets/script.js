// Confirm delete action
function confirmDelete() {
    return confirm("Are you sure you want to delete this record?");
}

// Validate mood form submission
function validateMoodForm() {
    const mood = document.querySelector('select[name="mood"]').value;
    const note = document.querySelector('textarea[name="note"]').value;

    if (mood === "" || mood === null) {
        alert("Please select a mood first.");
        return false;
    }

    if (note.length > 200) {
        alert("Note is too long (maximum 200 characters).");
        return false;
    }

    return true;
}

// Success message after form submission (optional)
function successMessage(msg) {
    alert(msg);
}
