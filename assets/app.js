"use strict";

// Part 3: PHP and MySQL now save all data, so this file only adds two small helpers.
// PHP checks everything again on the server, so the site still works without JavaScript.

// 1. Ask "Are you sure?" before sending forms that have a data-confirm attribute
//    (for example the Cancel booking button on my-bookings.php).
document.querySelectorAll("form[data-confirm]").forEach(function (form) {
  form.addEventListener("submit", function (event) {
    if (!confirm(form.dataset.confirm)) {
      event.preventDefault();
    }
  });
});

// 2. Check that both passwords match before the form is sent
//    (register.php and reset-password.php).
const confirmPassword = document.getElementById("confirm_password");

if (confirmPassword) {
  confirmPassword.form.addEventListener("submit", function (event) {
    const password = document.getElementById("password");

    if (password.value !== confirmPassword.value) {
      event.preventDefault();
      alert("Passwords do not match. Please re-enter them.");
    }
  });
}
