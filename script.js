function validateForm() {

    let name = document.getElementById("name").value.trim();
    let course = document.getElementById("course").value.trim();

    if (name === "" || course === "") {

        alert("Please complete all fields.");

        return false;
    }

    return true;
}