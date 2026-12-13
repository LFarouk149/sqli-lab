document.addEventListener("DOMContentLoaded", () => {
    const trigger = document.querySelector("[data-settings-trigger]");
    const panel = document.querySelector("[data-settings-panel]");
    if (!trigger || !panel) return;

    const close = () => {
        panel.hidden = true;
        trigger.setAttribute("aria-expanded", "false");
    };

    trigger.addEventListener("click", () => {
        const open = panel.hidden;
        panel.hidden = !open;
        trigger.setAttribute("aria-expanded", open ? "true" : "false");
    });

    document.addEventListener("click", event => {
        if (!event.target.closest(".settings-wrap")) close();
    });

    document.addEventListener("keydown", event => {
        if (event.key === "Escape") close();
    });

    const applyTheme = theme => {
        const value = theme === "light" ? "light" : "dark";
        document.documentElement.dataset.theme = value;
        localStorage.setItem("sqli-theme", value);
        document.querySelectorAll("[data-theme-choice]").forEach(button => {
            button.classList.toggle("selected", button.dataset.themeChoice === value);
        });
    };

    const applyLanguage = language => {
        const value = language === "en" ? "en" : "fr";
        document.documentElement.lang = value;
        localStorage.setItem("sqli-language", value);
        window.sqliI18n?.apply(value);
        document.querySelectorAll("[data-language-choice]").forEach(button => {
            button.classList.toggle("selected", button.dataset.languageChoice === value);
        });
    };

    document.querySelectorAll("[data-theme-choice]").forEach(button => {
        button.addEventListener("click", () => applyTheme(button.dataset.themeChoice));
    });
    document.querySelectorAll("[data-language-choice]").forEach(button => {
        button.addEventListener("click", () => applyLanguage(button.dataset.languageChoice));
    });

    applyTheme(localStorage.getItem("sqli-theme") || "dark");
    applyLanguage(localStorage.getItem("sqli-language") || "fr");
});
