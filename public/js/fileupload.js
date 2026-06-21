const fileUpload = document.querySelector("#file-upload");
const fileUploadTxt = document.querySelector(".file-upload-txt");

fileUpload.addEventListener('change', function() {
    const fileName = this.files[0].name;
    fileUploadTxt.textContent = fileName;
});