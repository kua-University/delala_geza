import { API, apiGet, apiPost, bindFooter, loadSession, propertyCard, renderUserSlot, showToast } from "./common.js";

const form = document.getElementById("propertyForm");
const propertyGrid = document.getElementById("my-properties");
const bookingGrid = document.getElementById("seller-notifications");

async function renderSellerData() {
  const [properties, notifications] = await Promise.all([
    apiGet(API.userProperties).catch(() => ({ properties: [] })),
    apiGet(API.notifications).catch(() => ({ notifications: [] }))
  ]);

  propertyGrid.innerHTML = properties.properties.length
    ? properties.properties.map((property) => propertyCard(property, {
        actions: `
          <a class="btn btn-secondary" href="update-property.html?id=${property.id}">Edit</a>
          <button class="btn btn-danger" data-delete="${property.id}">Delete</button>
        `
      })).join("")
    : `<div class="empty-state">You have not listed any properties yet.</div>`;

  bookingGrid.innerHTML = notifications.notifications.length
    ? notifications.notifications.map((item) => `
        <article class="timeline-card">
          <h4>${item.title}</h4>
          <p class="support-text">${item.message}</p>
          <p class="meta">${item.created_at}</p>
        </article>
      `).join("")
    : `<div class="empty-state">No notifications yet.</div>`;

  propertyGrid.querySelectorAll("[data-delete]").forEach((button) => {
    button.addEventListener("click", async () => {
      if (!window.confirm("Delete this property?")) return;
      await apiPost(API.deleteProperty, { id: button.dataset.delete });
      showToast("Property deleted", "success");
      await renderSellerData();
    });
  });
}

async function init() {
  bindFooter();
  const user = await loadSession().catch(() => null);
  if (!user) {
    window.location.href = "login.html";
    return;
  }
  if (user.role !== "seller") {
    window.location.href = "browse.html";
    return;
  }

  renderUserSlot(document.getElementById("user-profile-container"), user);
  document.getElementById("seller-name").textContent = user.name;
  await renderSellerData();
}

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const formData = new FormData(form);
  try {
    await apiPost(API.listProperty, formData);
    showToast("Property listed successfully", "success");
    form.reset();
    await renderSellerData();
  } catch (error) {
    showToast(error.message, "error");
  }
});

init();
