//! Copy To Clipboard
function copyToClipboard() {
    var tempInput = document.createElement("input");
    tempInput.value = window.location.href;
    document.body.appendChild(tempInput);
    tempInput.select();
    document.execCommand("copy");
    document.body.removeChild(tempInput);
    alert("Copied the URL: " + tempInput.value);
}
//! Jquery
$(function () {
    //! Arabic Direction To The News Bar
    $("#newsTicker2").breakingNews({
        direction: "rtl",
    });
});
