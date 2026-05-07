import { API, apiGet, apiPost, bindFooter, loadSession, renderUserSlot, showToast } from "./common.js";

const params = new URLSearchParams(window.location.search);
const propertyId = params.get("id");
const form = document.getElementById("updateForm");

async function init() {
  bindFooter();
  const user = await loadSession().catch(() => null);
  if (!user || user.role !== "seller") {
    window.location.href = "login.html";
    return;
  }

  renderUserSlot(document.getElementById("user-profile-container"), user);

  if (!propertyId) {
    showToast("Invalid property ID", "error");
    window.location.href = "list-property.html";
    return;
  }

  const data = await apiGet(`${API.updateProperty}?id=${propertyId}`);
  const property = data.property;

  document.getElementById("propertyId").value = property.id;
  document.getElementById("property_type").value = property.property_type;
  document.getElementById("transaction_type").value = property.transaction_type;
  document.getElementById("price").value = property.price;
  document.getElementById("location").value = property.location;
  document.getElementById("size").value = property.size;
  document.getElementById("rooms").value = property.rooms;
  document.getElementById("movein").value = property.movein_date;
  document.getElementById("currentImage").src = `images/properties/${property.image}`;
}

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const formData = new FormData(form);
  try {
    await apiPost(API.updateProperty, formData);
    showToast("Property updated", "success");
    window.setTimeout(() => {
      window.location.href = "list-property.html";
    }, 700);
  } catch (error) {
    showToast(error.message, "error");
  }
});

init();
