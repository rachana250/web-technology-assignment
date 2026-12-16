$(document).ready(function () {

    // Set today's date as the maximum date of birth
    let today = new Date().toISOString().split("T")[0];
    $("#dob").attr("max", today);

    // Allow only numbers in mobile number field
    $("#phone").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "");
    });

    // Form validation
    $("#registrationForm").on("submit", function (event) {

        let phone = $("#phone").val();

        if (phone.length !== 10) {
            alert("Please enter a valid 10-digit mobile number.");
            event.preventDefault();
            return;
        }

        if (!$("#agree").is(":checked")) {
            alert("Please accept the declaration.");
            event.preventDefault();
            return;
        }

    });

});