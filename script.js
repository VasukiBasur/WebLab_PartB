$(document).ready(function () {
    $("#address").on("input", function () {
        $("#charCount").text($(this).val().length + " / 150 characters");
    });

    $("#resetBtn").click(function () {
        $("#errorBox").slideUp();
        $("#charCount").text("0 / 150 characters");
    });

    $("#regForm").submit(function (event) {
        let errors = [];

        let fullname    = $("#fullname").val().trim();
        let email       = $("#email").val().trim();
        let phone       = $("#phone").val().trim();
        let dob         = $("#dob").val();
        let gender      = $("input[name='gender']:checked").val();
        let course      = $("#course").val();
        let skillsCount = $("input[name='skills[]']:checked").length;
        let otherSkills = $("#other_skills").val().trim();

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let phonePattern = /^[0-9]{10}$/;

        if (fullname === "") errors.push("Full Name is required.");
        if (!emailPattern.test(email)) errors.push("Enter a valid Email Address.");
        if (!phonePattern.test(phone)) errors.push("Phone Number must be exactly 10 digits.");
        if (dob === "") errors.push("Please select your Date of Birth.");
        if (!gender) errors.push("Please select your Gender.");
        if (course === "") errors.push("Please select your Department.");
        if (skillsCount === 0 && otherSkills === "") {
            errors.push("Select at least one Technical Skill or type one in 'Other skills'.");
        }

        if (errors.length > 0) {
            event.preventDefault();
            $("#errorBox").html(errors.join("<br>")).hide().slideDown();
            $("html, body").animate({ scrollTop: 0 }, "fast");
        }
    });
});