// jQuery is used for simple client-side form validation.
$(document).ready(function () {
    $("#applicationForm").on("submit", function (event) {
        let phone = $("#phone").val().trim();

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            $("#phone").focus();
            event.preventDefault();
            return;
        }

        // Ask the user to confirm before sending the form to PHP.
        if (!confirm("Are you sure you want to submit your application?")) {
            event.preventDefault();
        }
    });

    // Allow only digits in the phone number field.
    $("#phone").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
    });
});
