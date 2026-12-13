document.addEventListener("DOMContentLoaded", () => {
    const track = document.querySelector("[data-carousel-track]");
    const slides = [...document.querySelectorAll("[data-carousel-slide]")];
    const dots = [...document.querySelectorAll("[data-carousel-dot]")];
    const counter = document.querySelector("[data-carousel-count]");
    const previous = document.querySelector("[data-carousel-prev]");
    const next = document.querySelector("[data-carousel-next]");

    if (!track || slides.length < 2) return;

    let currentIndex = 0;
    let timer;
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    const updateControls = index => {
        if (index === currentIndex && counter?.textContent) return;
        currentIndex = index;
        dots.forEach((dot, dotIndex) => {
            const active = dotIndex === currentIndex;
            dot.classList.toggle("is-active", active);
            dot.setAttribute("aria-current", active ? "true" : "false");
        });
        if (counter) counter.textContent = `${String(currentIndex + 1).padStart(2, "0")} / ${String(slides.length).padStart(2, "0")}`;
    };

    const goTo = index => {
        const targetIndex = (index + slides.length) % slides.length;
        track.scrollTo({ left: track.clientWidth * targetIndex, behavior: reducedMotion ? "auto" : "smooth" });
        updateControls(targetIndex);
    };

    const startTimer = () => {
        window.clearInterval(timer);
        if (!reducedMotion && document.visibilityState === "visible") {
            timer = window.setInterval(() => goTo(currentIndex + 1), 7000);
        }
    };

    previous?.addEventListener("click", () => { goTo(currentIndex - 1); startTimer(); });
    next?.addEventListener("click", () => { goTo(currentIndex + 1); startTimer(); });
    dots.forEach((dot, index) => dot.addEventListener("click", () => { goTo(index); startTimer(); }));

    track.addEventListener("scroll", () => {
        const nearestIndex = Math.min(slides.length - 1, Math.round(track.scrollLeft / track.clientWidth));
        updateControls(nearestIndex);
    }, { passive: true });

    const showcase = track.closest("[data-carousel]");
    showcase?.addEventListener("mouseenter", () => window.clearInterval(timer));
    showcase?.addEventListener("mouseleave", startTimer);
    showcase?.addEventListener("focusin", () => window.clearInterval(timer));
    showcase?.addEventListener("focusout", event => {
        if (!showcase.contains(event.relatedTarget)) startTimer();
    });
    document.addEventListener("visibilitychange", startTimer);

    updateControls(0);
    startTimer();
});
