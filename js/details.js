import { API, apiGet, apiPost, bindFooter, loadSession, renderUserSlot, showToast, formatPrice, escapeHtml } from "./common.js";

const params = new URLSearchParams(window.location.search);
const propertyId = params.get("id");

async function renderProperty() {
  if (!propertyId) {
    document.getElementById("property-details").innerHTML = `<div class="empty-state">No property selected.</div>`;
    return;
  }

  const data = await apiGet(`${API.browse}?id=${propertyId}`);
  const property = data.properties?.[0];
  if (!property) {
    document.getElementById("property-details").innerHTML = `<div class="empty-state">Property not found.</div>`;
    return;
  }

  const imagePath = property.image ? `images/properties/${escapeHtml(property.image)}` : "images/background.jpg";

  document.getElementById("property-details").innerHTML = `
    <div class="two-col">
      <div class="panel">
        <img src="${imagePath}" alt="${escapeHtml(property.property_type)}" style="width:100%; border-radius:18px; margin-bottom:1rem;">
        <span class="tag">${escapeHtml(property.transaction_type)}</span>
        <h2>${escapeHtml(property.property_type)} in ${escapeHtml(property.location)}</h2>
        <p class="price">${formatPrice(property.price, property.transaction_type)}</p>
        <div class="meta-list">
          <div class="meta-item"><strong>Rooms</strong><span>${escapeHtml(property.rooms)}</span></div>
          <div class="meta-item"><strong>Size</strong><span>${escapeHtml(property.size)} sqm</span></div>
          <div class="meta-item"><strong>Move-in</strong><span>${escapeHtml(property.movein_date)}</span></div>
          <div class="meta-item"><strong>Owner</strong><span>${escapeHtml(property.owner_name || "Private owner")}</span></div>
        </div>
      </div>
      <div class="panel">
        <p class="eyebrow">Reserve this property</p>
        <h3>Prototype booking and payment flow</h3>
        <p class="support-text">This demonstrates idempotent booking, strategy-based payment selection, and event-driven notification logging.</p>
        <form id="reserveForm" class="form-grid">
          <input type="hidden" name="property_id" value="${property.id}">
          <div class="field full">
            <span>Payment gateway</span>
            <select name="payment_provider">
              <option value="telebirr">Telebirr</option>
              <option value="chapa">Chapa</option>
            </select>
          </div>
          <div class="field full">
            <span>Idempotency key</span>
            <input name="idempotency_key" value="booking-${property.id}-${Date.now()}" readonly>
          </div>
          <div class="field full">
            <button class="btn btn-primary" type="submit">Reserve safely</button>
          </div>
        </form>
        <div class="panel" id="reservationResult" style="margin-top:1rem;"></div>
        <button class="btn btn-secondary" id="contactOwnerBtn" style="margin-top:1rem;">Reveal owner contact</button>
        <div id="ownerContactBox" class="panel hide" style="margin-top:1rem;"></div>
      </div>
    </div>
  `;

  document.getElementById("reserveForm").addEventListener("submit", reserveProperty);
  document.getElementById("contactOwnerBtn").addEventListener("click", revealOwner);
}

async function reserveProperty(event) {
  event.preventDefault();
  const payload = Object.fromEntries(new FormData(event.currentTarget).entries());

  try {
    const data = await apiPost(API.reserve, payload);
    document.getElementById("reservationResult").innerHTML = `
      <h4>${data.message}</h4>
      <p class="support-text">Provider: ${data.reservation.payment.provider}</p>
      <p class="support-text">Status: ${data.reservation.payment.status}</p>
      <p class="support-text">Reference: ${data.reservation.payment.reference}</p>
    `;
    showToast("Reservation flow completed", "success");
  } catch (error) {
    showToast(error.message, "error");
  }
}

async function revealOwner() {
  try {
    const owner = await apiGet(`${API.owner}?property_id=${propertyId}`);
    const box = document.getElementById("ownerContactBox");
    box.classList.remove("hide");
    box.innerHTML = `
      <h4>Owner contact</h4>
      <p class="support-text">${owner.name}</p>
      <p class="support-text">${owner.phone}</p>
      <p class="support-text">${owner.email}</p>
    `;
  } catch (error) {
    showToast(error.message, "error");
  }
}

async function init() {
  bindFooter();
  const user = await loadSession().catch(() => null);
  renderUserSlot(document.getElementById("nav-user"), user);
  await renderProperty();
}

init();
