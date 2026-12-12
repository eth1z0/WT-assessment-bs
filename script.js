
$(document).ready(function() {

    $("#regForm").submit(function(event) {

        let name = $("#name").val().trim();
        let usn = $("#usn").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();
        let gender = $("#gender").val();
        let topic = $("#topic").val().trim();
        let message = $("#message").val().trim();

        // Check empty fields
        if (!name || !usn || !email || !phone ||
            !gender || !topic || !message) {

            alert("Please fill all fields!");
            event.preventDefault();
            return;
        }

        // Validate email
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            alert("Enter a valid email!");
            event.preventDefault();
            return;
        }

        // Validate phone number
        let phonePattern = /^[0-9]{10}$/;

        if (!phonePattern.test(phone)) {
            alert("Enter a valid 10-digit phone number!");
            event.preventDefault();
            return;
        }

        alert("Form submitted successfully!");

    });

});
