"use strict";

// Campus Events · small browser helpers.
// PHP checks everything again on the server, so every page still works without JavaScript.
// Each numbered part only runs when the page has the elements it needs.

// 1. Light / dark theme button (saved in localStorage so it stays the same on every page).
document.querySelectorAll(".theme-toggle").forEach(function (button) {
  button.addEventListener("click", function () {
    const root = document.documentElement;
    const isDark = root.dataset.theme === "dark" ||
      (!root.dataset.theme && window.matchMedia("(prefers-color-scheme: dark)").matches);
    root.dataset.theme = isDark ? "light" : "dark";
    try { localStorage.setItem("theme", root.dataset.theme); } catch (error) { /* private mode */ }
  });
});

// 2. Mobile menu button.
const navToggle = document.querySelector(".nav-toggle");
const siteNav = document.getElementById("site-nav");
if (navToggle && siteNav) {
  navToggle.addEventListener("click", function () {
    const open = navToggle.getAttribute("aria-expanded") !== "true";
    navToggle.setAttribute("aria-expanded", open);
    siteNav.classList.toggle("open", open);
  });
}

// Close the account menu when clicking anywhere else.
document.addEventListener("click", function (event) {
  document.querySelectorAll(".account-menu[open]").forEach(function (menu) {
    if (!menu.contains(event.target)) menu.removeAttribute("open");
  });
});

// 3. "Are you sure?" before sending forms that have a data-confirm attribute
//    (cancel booking, delete event, ...). Uses the <dialog> in the footer when the browser supports it.
const dialog = document.getElementById("confirm-dialog");
document.querySelectorAll("form[data-confirm]").forEach(function (form) {
  form.addEventListener("submit", function (event) {
    if (form.dataset.confirmed === "yes") return;      // already confirmed: send it
    event.preventDefault();

    if (!dialog || typeof dialog.showModal !== "function") {
      if (confirm(form.dataset.confirm)) { form.dataset.confirmed = "yes"; form.submit(); }
      return;
    }
    document.getElementById("confirm-title").textContent = form.dataset.confirmTitle || "Are you sure?";
    document.getElementById("confirm-text").textContent = form.dataset.confirm;
    dialog.returnValue = "";
    dialog.showModal();
    dialog.addEventListener("close", function onClose() {
      dialog.removeEventListener("close", onClose);
      if (dialog.returnValue === "yes") { form.dataset.confirmed = "yes"; form.submit(); }
    });
  });
});

// 4. Check that both passwords match before the form is sent (register.php and reset-password.php).
const confirmPassword = document.getElementById("confirm_password");
if (confirmPassword) {
  const password = document.getElementById("password");
  const check = function () {
    confirmPassword.setCustomValidity(
      confirmPassword.value && password.value !== confirmPassword.value ? "Passwords do not match. Please re-enter them." : ""
    );
  };
  password.addEventListener("input", check);
  confirmPassword.addEventListener("input", check);
}

// 5. Show / hide password buttons.
document.querySelectorAll(".password-field .reveal").forEach(function (button) {
  button.hidden = false;
  button.addEventListener("click", function () {
    const input = button.parentElement.querySelector("input");
    const show = input.type === "password";
    input.type = show ? "text" : "password";
    button.setAttribute("aria-pressed", show);
    button.setAttribute("aria-label", show ? "Hide password" : "Show password");
  });
});

// 6. Password strength meter: one point each for length, mixed case, a number and a symbol.
document.querySelectorAll("[data-strength-for]").forEach(function (meter) {
  const input = document.getElementById(meter.dataset.strengthFor);
  const label = document.getElementById(meter.dataset.strengthLabel);
  const words = ["", "Weak", "Fair", "Good", "Strong"];
  meter.hidden = false;
  input.addEventListener("input", function () {
    const value = input.value;
    let score = 0;
    if (value.length >= 8) score++;
    if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
    if (/\d/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;
    if (value.length > 0 && score === 0) score = 1;
    meter.dataset.score = score;
    if (label) label.textContent = value ? "Password strength: " + words[score] : "";
  });
});

// 7. Countdown to the next event on the home page, e.g. data-countdown="2026-12-25T18:00:00".
document.querySelectorAll("[data-countdown]").forEach(function (box) {
  const target = new Date(box.dataset.countdown).getTime();
  const parts = box.querySelectorAll("b");
  const tick = function () {
    let left = Math.max(0, Math.floor((target - Date.now()) / 1000));
    const values = [Math.floor(left / 86400), Math.floor(left / 3600) % 24, Math.floor(left / 60) % 60, left % 60];
    values.forEach(function (value, i) { if (parts[i]) parts[i].textContent = String(value).padStart(2, "0"); });
  };
  tick();
  box.hidden = false;
  setInterval(tick, 1000);
});

// 8. Instant filtering on the events page (and admin tables): typing or choosing a category
//    hides the items that do not match. The search form still works on the server without JavaScript.
document.querySelectorAll("[data-filter-list]").forEach(function (list) {
  const search = document.getElementById(list.dataset.filterSearch);
  const chips = document.querySelectorAll("[data-filter-chip][data-for='" + list.id + "']");
  const counter = document.getElementById(list.dataset.filterCount);
  const items = list.querySelectorAll("[data-filter-text]");
  let category = list.dataset.filterCategory || "";

  const apply = function () {
    const words = search ? search.value.trim().toLowerCase() : "";
    let shown = 0;
    items.forEach(function (item) {
      const ok = item.dataset.filterText.indexOf(words) !== -1 &&
        (category === "" || item.dataset.filterCategory === category);
      item.hidden = !ok;
      if (ok) shown++;
    });
    // Hide a section heading when none of its events are shown.
    list.querySelectorAll("[data-filter-section]").forEach(function (section) {
      const any = section.querySelector("[data-filter-text]:not([hidden])");
      const empty = section.querySelector("[data-filter-empty]");
      if (empty) empty.hidden = !!any || section.querySelectorAll("[data-filter-text]").length === 0;
    });
    if (counter) counter.textContent = shown + (shown === 1 ? " event" : " events");
  };

  if (search) search.addEventListener("input", apply);
  chips.forEach(function (chip) {
    chip.addEventListener("click", function (event) {
      event.preventDefault();
      category = chip.dataset.filterChip;
      chips.forEach(function (other) { other.removeAttribute("aria-current"); });
      chip.setAttribute("aria-current", "page");
      const url = new URL(chip.href);
      history.replaceState(null, "", url.pathname + url.search);
      apply();
    });
  });
});

// 9. Places stepper on the booking page (+ and − buttons) and the live booking summary.
document.querySelectorAll(".stepper").forEach(function (stepper) {
  const input = stepper.querySelector("input");
  stepper.querySelectorAll("[data-step]").forEach(function (button) {
    button.hidden = false;
    button.addEventListener("click", function () {
      const min = Number(input.min) || 1;
      const max = Number(input.max) || 10;
      const next = Math.min(max, Math.max(min, (Number(input.value) || min) + Number(button.dataset.step)));
      input.value = next;
      input.dispatchEvent(new Event("input", { bubbles: true }));
    });
  });
});

const bookForm = document.getElementById("book-form");
if (bookForm) {
  const select = document.getElementById("event_id");
  const tickets = document.getElementById("tickets");
  const update = function () {
    const option = select.options[select.selectedIndex];
    if (!option) return;
    const summary = document.getElementById("summary");
    summary.className = "summary band-" + option.dataset.ink;
    document.getElementById("sum-title").textContent = option.dataset.title;
    document.getElementById("sum-date").textContent = option.dataset.date;
    document.getElementById("sum-venue").textContent = option.dataset.venue;
    document.getElementById("sum-left").textContent = option.dataset.left;
    document.getElementById("sum-places").textContent = tickets.value;
    const left = Number(option.dataset.leftNumber);
    tickets.max = Math.min(Number(tickets.dataset.limit), left);
    if (Number(tickets.value) > Number(tickets.max)) tickets.value = tickets.max;
    document.getElementById("sum-places").textContent = tickets.value;
  };
  select.addEventListener("change", update);
  tickets.addEventListener("input", update);
  update();
}

// 10. Preview a chosen event photo before uploading it (create-event.php and edit-event.php).
document.querySelectorAll("input[type='file'][data-preview]").forEach(function (input) {
  const preview = document.getElementById(input.dataset.preview);
  input.addEventListener("change", function () {
    const file = input.files && input.files[0];
    if (!file || !preview) return;
    preview.src = URL.createObjectURL(file);
    preview.parentElement.classList.add("has-image");
  });
});

// 11. Copy the page link (event details "Copy link" button) and show a short message.
function toast(text) {
  const old = document.querySelector(".toast");
  if (old) old.remove();
  const box = document.createElement("div");
  box.className = "toast";
  box.setAttribute("role", "status");
  box.textContent = text;
  document.body.appendChild(box);
  setTimeout(function () { box.remove(); }, 2600);
}
document.querySelectorAll("[data-copy-link]").forEach(function (button) {
  button.hidden = false;
  button.addEventListener("click", function () {
    const link = button.dataset.copyLink || location.href;
    if (navigator.clipboard) {
      navigator.clipboard.writeText(link).then(function () { toast("Link copied"); });
    } else {
      prompt("Copy this link:", link);
    }
  });
});

// 12. Print button on the ticket page.
document.querySelectorAll("[data-print-page]").forEach(function (button) {
  button.hidden = false;
  button.addEventListener("click", function () { window.print(); });
});
