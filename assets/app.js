/**
 * Nobuko Japan – Vehicle Search
 * app.js
 */
"use strict";

/* ── 1. Dynamic Model Dropdown ─────────────── */
const makerSelect = document.getElementById("maker");
const modelSelect = document.getElementById("model");

function populateModels(maker, current = "") {
    while (modelSelect.options.length > 1) modelSelect.remove(1);

    if (!maker || !modelsByMaker[maker]) {
        modelSelect.disabled = true;
        modelSelect.options[0].text = "All Models";
        return;
    }

    modelSelect.disabled = false;
    modelsByMaker[maker].forEach((model) => {
        const opt = document.createElement("option");
        opt.value = model;
        opt.textContent = model;
        if (model === current) opt.selected = true;
        modelSelect.appendChild(opt);
    });
}

(function init() {
    const initialMaker = makerSelect ? makerSelect.value : "";
    const initialModel = typeof selectedModel !== "undefined" ? selectedModel : "";
    populateModels(initialMaker, initialModel);
})();

if (makerSelect) {
    makerSelect.addEventListener("change", () => {
        populateModels(makerSelect.value, "");
        modelSelect.classList.add("select-loading");
        setTimeout(() => modelSelect.classList.remove("select-loading"), 300);
    });
}

/* ── 2. Quick-View Modal ───────────────────── */
const modal      = document.getElementById("detailModal");
const modalClose = document.getElementById("modalClose");

function showDetails(btn) {
    if (!modal) return;
    document.getElementById("modalMaker").textContent   = btn.dataset.maker;
    document.getElementById("modalTitle").textContent   = btn.dataset.model;
    document.getElementById("modalType").textContent    = btn.dataset.type;
    document.getElementById("modalYear").textContent    = btn.dataset.year;
    document.getElementById("modalMileage").textContent = btn.dataset.mileage;
    document.getElementById("modalColor").textContent   = btn.dataset.color;
    document.getElementById("modalPrice").textContent   = btn.dataset.price;
    modal.classList.add("open");
    document.body.style.overflow = "hidden";
    if (modalClose) modalClose.focus();
}

function closeModal() {
    if (!modal) return;
    modal.classList.remove("open");
    document.body.style.overflow = "";
}

if (modalClose) modalClose.addEventListener("click", closeModal);
if (modal) modal.addEventListener("click", (e) => { if (e.target === modal) closeModal(); });
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && modal && modal.classList.contains("open")) closeModal();
});

/* ── 3. Search Button Loading State ────────── */
const filterForm = document.getElementById("filterForm");
const searchBtn  = document.getElementById("searchBtn");
const btnText    = searchBtn ? searchBtn.querySelector(".btn-text") : null;

if (filterForm && searchBtn) {
    filterForm.addEventListener("submit", () => {
        if (btnText) btnText.textContent = "Searching…";
        searchBtn.disabled = true;
        searchBtn.style.opacity = "0.75";
    });
}

/* ── 4. Scroll reveal ──────────────────────── */
if ("IntersectionObserver" in window) {
    const cards = document.querySelectorAll(".vehicle-card");
    const observer = new IntersectionObserver(
        (entries) => { entries.forEach((e) => { if (e.isIntersecting) { e.target.style.animationPlayState = "running"; observer.unobserve(e.target); } }); },
        { threshold: 0.1 }
    );
    cards.forEach((card) => { card.style.animationPlayState = "paused"; observer.observe(card); });
}
