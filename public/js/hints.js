document.addEventListener("DOMContentLoaded", () => {
    const hintButtons = document.querySelectorAll(".hint-button");
    const explainButtons = document.querySelectorAll(".explain-button");

    if (hintButtons.length === 0 && explainButtons.length === 0) return;

    const overlay = document.createElement("div");
    overlay.className = "hint-overlay";

    overlay.innerHTML = `
        <div class="hint-popup" role="dialog" aria-modal="true" aria-labelledby="hint-title">
            <button class="hint-close" type="button" aria-label="Fermer">&times;</button>
            <h2 id="hint-title">Informations</h2>
            <p class="hint-content"></p>
            <div class="hint-payloads" hidden>
                <div class="hint-payloads-title">Payloads à copier ou tester</div>
                <div class="hint-payload-list"></div>
            </div>
            <div class="explain-sections" hidden>
                <div class="explain-sections-title">Détail technique</div>
                <div class="explain-list"></div>
            </div>
            <button class="hint-ok" type="button">J'ai compris</button>
        </div>
    `;

    document.body.appendChild(overlay);

    const popup = overlay.querySelector(".hint-popup");
    const title = overlay.querySelector("#hint-title");
    const content = overlay.querySelector(".hint-content");
    const payloadsSection = overlay.querySelector(".hint-payloads");
    const payloadList = overlay.querySelector(".hint-payload-list");
    const explainSection = overlay.querySelector(".explain-sections");
    const explainTitle = overlay.querySelector(".explain-sections-title");
    const explainList = overlay.querySelector(".explain-list");

    let activeTargetSelector = "";

    function closeModal() {
        overlay.classList.remove("active");
    }

    async function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            try {
                await navigator.clipboard.writeText(text);
                return true;
            } catch (_) {
                // Fallback below
            }
        }
        const textarea = document.createElement("textarea");
        textarea.value = text;
        textarea.setAttribute("readonly", "");
        textarea.style.position = "fixed";
        textarea.style.opacity = "0";
        document.body.appendChild(textarea);
        textarea.select();
        let copied = false;
        try {
            copied = document.execCommand("copy");
        } catch (_) {
            copied = false;
        }
        textarea.remove();
        return copied;
    }

    function flashButton(btn, label, tempLabel) {
        btn.textContent = tempLabel;
        btn.classList.add("copied");
        window.setTimeout(() => {
            btn.textContent = label;
            btn.classList.remove("copied");
        }, 1400);
    }

    function fillPayload(item) {
        const selector = item.target || activeTargetSelector;
        const input = selector
            ? document.querySelector(selector)
            : document.querySelector("main form input[type='text'], main form input:not([type='hidden']), main form textarea");

        if (input) {
            if (input instanceof HTMLSelectElement && !Array.from(input.options).some((option) => option.value === item.value)) {
                input.add(new Option(item.label || "Payload de test", item.value, true, true));
            }
            input.value = item.value;
            input.dispatchEvent(new Event("input", { bubbles: true }));
            input.dispatchEvent(new Event("change", { bubbles: true }));
        }

        if (item.extra && typeof item.extra === "object") {
            Object.entries(item.extra).forEach(([sel, val]) => {
                const extraInput = document.querySelector(sel);
                if (extraInput) {
                    if (extraInput instanceof HTMLSelectElement && !Array.from(extraInput.options).some((option) => option.value === val)) {
                        extraInput.add(new Option(String(val), val, true, true));
                    }
                    extraInput.value = val;
                    extraInput.dispatchEvent(new Event("input", { bubbles: true }));
                    extraInput.dispatchEvent(new Event("change", { bubbles: true }));
                }
            });
        }

        closeModal();
        if (input) {
            input.focus();
        }
    }

    function renderPayloads(rawPayloads) {
        payloadList.innerHTML = "";
        if (!rawPayloads) {
            payloadsSection.hidden = true;
            return;
        }

        let payloads = [];
        try {
            payloads = JSON.parse(rawPayloads);
        } catch (_) {
            payloads = [];
        }

        if (!Array.isArray(payloads) || payloads.length === 0) {
            payloadsSection.hidden = true;
            return;
        }

        payloadsSection.hidden = false;

        payloads.forEach((rawItem) => {
            const item = typeof rawItem === "string" ? { value: rawItem } : rawItem;
            if (!item || typeof item.value !== "string") return;

            const card = document.createElement("div");
            card.className = "hint-payload-item";

            if (item.label) {
                const label = document.createElement("div");
                label.className = "hint-payload-label";
                label.textContent = item.label;
                card.appendChild(label);
            }

            const row = document.createElement("div");
            row.className = "hint-payload-row";

            const code = document.createElement("code");
            code.className = "hint-payload-code";
            code.textContent = item.value;
            row.appendChild(code);

            const actions = document.createElement("div");
            actions.className = "hint-payload-actions";

            const copyBtn = document.createElement("button");
            copyBtn.type = "button";
            copyBtn.className = "hint-action-btn";
            copyBtn.textContent = "Copier";
            copyBtn.addEventListener("click", async () => {
                const ok = await copyText(item.value);
                flashButton(copyBtn, "Copier", ok ? "Copié ✓" : "Erreur");
            });
            actions.appendChild(copyBtn);

            const fillBtn = document.createElement("button");
            fillBtn.type = "button";
            fillBtn.className = "hint-action-btn hint-action-fill";
            fillBtn.textContent = "Remplir";
            fillBtn.addEventListener("click", () => fillPayload(item));
            actions.appendChild(fillBtn);

            row.appendChild(actions);
            card.appendChild(row);
            payloadList.appendChild(card);
        });
    }

    function renderExplainItems(rawItems, sectionHeading) {
        explainList.innerHTML = "";
        if (!rawItems) {
            explainSection.hidden = true;
            return;
        }

        let items = [];
        try {
            items = JSON.parse(rawItems);
        } catch (_) {
            items = [];
        }

        if (!Array.isArray(items) || items.length === 0) {
            explainSection.hidden = true;
            return;
        }

        explainTitle.textContent = sectionHeading || "Détail technique";
        explainSection.hidden = false;

        items.forEach((item) => {
            if (!item) return;

            const block = document.createElement("div");
            block.className = "explain-item";

            if (item.title) {
                const itemTitle = document.createElement("div");
                itemTitle.className = "explain-item-title";
                itemTitle.textContent = item.title;
                block.appendChild(itemTitle);
            }

            if (item.code) {
                const code = document.createElement("pre");
                code.className = "explain-item-code";
                code.textContent = item.code;
                block.appendChild(code);
            }

            if (item.detail) {
                const detail = document.createElement("p");
                detail.className = "explain-item-detail";
                detail.textContent = item.detail;
                block.appendChild(detail);
            }

            explainList.appendChild(block);
        });
    }

    hintButtons.forEach((button) => {
        button.addEventListener("click", () => {
            popup.classList.remove("mode-explain", "mode-explain-sec");
            activeTargetSelector = button.dataset.hintTarget || "";
            title.textContent = button.dataset.hintTitle || "Petit indice";
            content.textContent = button.dataset.hint || "Aucun indice disponible.";
            explainSection.hidden = true;
            renderPayloads(button.dataset.hintPayloads || "");
            overlay.classList.add("active");
        });
    });

    explainButtons.forEach((button) => {
        button.addEventListener("click", () => {
            popup.classList.add("mode-explain");
            popup.classList.toggle("mode-explain-sec", button.dataset.explainMode === "sec");
            payloadsSection.hidden = true;
            title.textContent = button.dataset.explainTitle || "Explication";
            content.textContent = button.dataset.explainSummary || "";
            renderExplainItems(
                button.dataset.explainItems || "",
                button.dataset.explainHeading || "Détail des commandes et mécanismes"
            );
            overlay.classList.add("active");
        });
    });

    overlay.querySelector(".hint-close").addEventListener("click", closeModal);
    overlay.querySelector(".hint-ok").addEventListener("click", closeModal);

    overlay.addEventListener("click", (event) => {
        if (event.target === overlay) closeModal();
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") closeModal();
    });
});
