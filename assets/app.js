"use strict";

// PHP does the real work (login, bookings, validation). JavaScript only helps the user.

// 1. Ask before a risky action: forms with data-confirm="question".
document.querySelectorAll("form[data-confirm]").forEach(function (form) {
  form.addEventListener("submit", function (event) {
    if (!window.confirm(form.dataset.confirm)) {
      event.preventDefault();
    }
  });
});

// 2. Seat page: refresh availability without reloading the whole page.
const seatForm = document.getElementById("seat-form");
if (seatForm) {
  const grid = document.getElementById("seat-grid");
  const status = document.getElementById("seat-status");
  const button = document.getElementById("refresh-seats");

  async function refreshSeats() {
    status.textContent = "Checking seats…";
    try {
      const response = await fetch("seats.php?event_id=" + encodeURIComponent(seatForm.dataset.event));
      if (!response.ok) {
        throw new Error("bad response");
      }
      const data = await response.json();
      let free = 0;

      data.seats.forEach(function (seat) {
        const input = grid.querySelector('input[value="' + seat.id + '"]');
        if (!input) {
          return;
        }
        const label = input.closest("label");
        // if the seat the user ticked was taken meanwhile, untick it
        if (seat.taken && input.checked) {
          input.checked = false;
        }
        input.disabled = seat.taken;
        label.classList.toggle("taken", seat.taken);
        label.querySelector("small").textContent = seat.taken ? "Taken" : "Free";
        if (!seat.taken) {
          free++;
        }
      });
      status.textContent = free + " seats are free right now.";
    } catch (error) {
      status.textContent = "Could not refresh. Reload the page to see current seats.";
    }
  }

  button.addEventListener("click", refreshSeats);
}
