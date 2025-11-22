$(document).ready(function() {

    // Smooth input highlight
    $("input, select").on("focus", function() {
        $(this).css("background", "rgba(255,255,255,0.25)");
    });

    $("input, select").on("blur", function() {
        $(this).css("background", "rgba(255,255,255,0.15)");
    });

    // Simple validation
    $("#regForm").submit(function(e) {
        let phone = $("input[name='phone']").val();

        if (phone.length !== 10 || isNaN(phone)) {
            alert("Phone number must be 10 digits.");
            e.preventDefault();
        }
    });
});
