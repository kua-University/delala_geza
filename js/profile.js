import { API, apiGet, apiPost, bindFooter, loadSession, renderUserSlot, showToast } from "./common.js";

async function init() {
  bindFooter();
  const user = await loadSession().catch(() => null);
  if (!user) {
    window.location.href = "login.html";
    return;
  }

  renderUserSlot(document.getElementById("user-profile-container"), user);

  document.getElementById("profile-name").textContent = user.name;
  document.getElementById("profile-email").textContent = user.email || "Guest session";
  document.getElementById("profile-role").textContent = user.role;
  document.getElementById("profile-mode").textContent = user.mode;
  document.getElementById("profile-initial").textContent = user.name.charAt(0).toUpperCase();

  const status = await apiGet(API.status).catch(() => ({ metrics: {} }));
  document.getElementById("profile-properties").textContent = status.metrics?.property_count ?? 0;
  document.getElementById("profile-bookings").textContent = status.metrics?.recent_bookings ?? 0;
}

document.getElementById("logoutBtn").addEventListener("click", async () => {
  await apiGet(API.logout).catch(() => apiPost(API.logout, {}));
  showToast("Logged out", "success");
  window.setTimeout(() => {
    window.location.href = "login.html";
  }, 500);
});

init();
