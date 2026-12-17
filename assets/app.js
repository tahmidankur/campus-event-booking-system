// Small browser-side helpers, loaded on every page by includes/header.php.
"use strict";

// Part 3: PHP and MySQL now save all data, so this file only adds two small helpers.
// PHP checks everything again on the server, so the site still works without JavaScript.

// 1. Ask "Are you sure?" before sending forms that have a data-confirm attribute
//    (for example the Cancel booking button on my-bookings.php).
// Find every matching form and attach a "submit" listener to it.
document.querySelectorAll("form[data-confirm]").forEach(function (form) {
  form.addEventListener("submit", function (event) {
    // confirm() shows an OK / Cancel box and returns false for Cancel.
    if (!confirm(form.dataset.confirm)) {
      // Stop the form from being sent.
      event.preventDefault();
    }
  });
});

// 2. Check that both passwords match before the form is sent
//    (register.php and reset-password.php).
// null on pages that have no "confirm password" box.
const confirmPassword = document.getElementById("confirm_password");

// Only add the check where the box exists.
if (confirmPassword) {
  confirmPassword.form.addEventListener("submit", function (event) {
    // The first password box, to compare with the second.
    const password = document.getElementById("password");

    if (password.value !== confirmPassword.value) {
      // Keep the user on the page so they can fix the passwords.
      event.preventDefault();
      alert("Passwords do not match. Please re-enter them.");
    }
  });
}
