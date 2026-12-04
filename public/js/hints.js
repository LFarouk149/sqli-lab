document.addEventListener("DOMContentLoaded", () => {
    const hintButtons = document.querySelectorAll(".hint-button");

    if (hintButtons.length === 0) return;

    const overlay = document.createElement("div");
    overlay.className = "hint-overlay";

    overlay.innerHTML = `
        <div class="hint-popup" role="dialog" aria-modal="true" aria-labelledby="hint-title">
            <button class="hint-close" type="button" aria-label="Fermer">&times;</button>
            <div class="hint-icon">💡</div>
            <h2 id="hint-title">Petit indice</h2>
            <p class="hint-content"></p>
            <button class="hint-ok" type="button">J'ai compris</button>
        </div>
    `;

    document.body.appendChild(overlay);

    const title = overlay.querySelector("#hint-title");
    const content = overlay.querySelector(".hint-content");

    function closeHint() {
        overlay.classList.remove("active");
    }

    hintButtons.forEach((button) => {
        button.addEventListener("click", () => {
            title.textContent = button.dataset.hintTitle || "Petit indice";
            content.textContent = button.dataset.hint || "Aucun indice disponible.";
            overlay.classList.add("active");
        });
    });

    overlay.querySelector(".hint-close").addEventListener("click", closeHint);
    overlay.querySelector(".hint-ok").addEventListener("click", closeHint);

    overlay.addEventListener("click", (event) => {
        if (event.target === overlay) closeHint();
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") closeHint();
    });
});