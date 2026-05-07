import { API, apiPost, bindFooter, showToast } from "./common.js";

const form = document.getElementById("loginForm");
const guestButton = document.getElementById("guestButton");
const roleCards = Array.from(document.querySelectorAll(".role-card"));
const roleInput = document.getElementById("role");

roleCards.forEach((card) => {
  card.addEventListener("click", () => {
    roleCards.forEach((item) => item.classList.remove("active"));
    card.classList.add("active");
    roleInput.value = card.dataset.role;
  });
});

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const payload = Object.fromEntries(new FormData(form).entries());

  if (payload.role === "guest") {
    guestButton.click();
    return;
  }

  try {
    await apiPost(API.login, payload);
    showToast("Login successful", "success");
    window.setTimeout(() => {
      window.location.href = payload.role === "seller" ? "list-property.html" : "index.html";
    }, 700);
  } catch (error) {
    showToast(error.message, "error");
  }
});

guestButton.addEventListener("click", async () => {
  try {
    await apiPost(API.login, { mode: "guest", guest_name: "Guest Explorer" });
    showToast("Guest mode activated", "success");
    window.setTimeout(() => {
      window.location.href = "browse.html";
    }, 700);
  } catch (error) {
    showToast(error.message, "error");
  }
});

bindFooter();
