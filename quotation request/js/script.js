const fileInput = document.getElementById("fileInput");
const fileName = document.getElementById("fileName");

fileInput.addEventListener("change", function () {

    if (this.files.length > 0) {
        fileName.innerHTML = "Selected File : " + this.files[0].name;
    } else {
        fileName.innerHTML = "No file selected";
    }

});