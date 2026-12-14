$(function () {
  // jQuery: focus styling and a small entrance effect.
  $(".form-card").hide().fadeIn(450);
  $("input, select, textarea").on("focus", function () {
    $(this).closest(".field").addClass("focused");
  }).on("blur", function () {
    $(this).closest(".field").removeClass("focused");
  });

  // JavaScript client-side validation; PHP validates again on the server.
  $("#registrationForm").on("submit", function (event) {
    const form = this;
    if (!form.checkValidity()) {
      event.preventDefault();
      form.reportValidity();
      return false;
    }
    const phone = $("#phone").val().trim();
    if (!/^[0-9+() -]{10,20}$/.test(phone)) {
      event.preventDefault();
      alert("Please enter a valid phone number.");
      $("#phone").focus();
      return false;
    }
  });
});