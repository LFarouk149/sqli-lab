document.addEventListener('DOMContentLoaded', () => {
    const triggers = [...document.querySelectorAll('[data-menu-trigger]')];
    const panels = [...document.querySelectorAll('[data-menu-panel]')];
    let activeId = null;

    const closePanel = (id, returnFocus = false) => {
        const panel = panels.find(item => item.dataset.menuPanel === id);
        const trigger = triggers.find(item => item.dataset.menuTrigger === id);
        if (!panel || !trigger) return;

        trigger.setAttribute('aria-expanded', 'false');
        panel.classList.remove('is-open');
        window.setTimeout(() => {
            if (!panel.classList.contains('is-open')) panel.hidden = true;
        }, 340);
        if (returnFocus) trigger.focus();
        if (activeId === id) activeId = null;
    };

    const openPanel = id => {
        if (activeId && activeId !== id) closePanel(activeId);
        const panel = panels.find(item => item.dataset.menuPanel === id);
        const trigger = triggers.find(item => item.dataset.menuTrigger === id);
        if (!panel || !trigger) return;

        activeId = id;
        panel.hidden = false;
        triggers.forEach(item => {
            const expanded = item.dataset.menuTrigger === id;
            item.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
        requestAnimationFrame(() => panel.classList.add('is-open'));
    };

    triggers.forEach(trigger => {
        trigger.addEventListener('click', () => {
            const id = trigger.dataset.menuTrigger;
            if (activeId === id) closePanel(id);
            else openPanel(id);
        });
    });

    document.addEventListener('click', event => {
        if (activeId && !event.target.closest('.navbar')) closePanel(activeId);
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && activeId) closePanel(activeId, true);
    });

    document.querySelectorAll('[data-menu-panel] a').forEach(link => {
        link.addEventListener('click', () => {
            if (activeId) closePanel(activeId);
        });
    });
});
