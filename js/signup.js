import { API, apiPost, bindFooter, showToast } from "./common.js";

document.getElementById("signupForm").addEventListener("submit", async (event) => {
  event.preventDefault();
  const payload = Object.fromEntries(new FormData(event.currentTarget).entries());
  try {
    await apiPost(API.signup, payload);
    showToast("Account created successfully", "success");
    window.setTimeout(() => {
      window.location.href = "login.html";
    }, 700);
  } catch (error) {
    showToast(error.message, "error");
  }
});

bindFooter();
