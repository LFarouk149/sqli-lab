document.addEventListener('DOMContentLoaded', () => {
    // 1. Stagger entrance animation for grid cards or sections
    const items = document.querySelectorAll('.lab-item:not([data-reveal-item]), .card, .student-result, .product-result');
    items.forEach((el, i) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(12px)';
        el.style.transition = `opacity 0.35s ease ${i * 0.045}s, transform 0.35s cubic-bezier(0.22, 1, 0.36, 1) ${i * 0.045}s, border-color 0.2s ease`;
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            });
        });
    });

    // 2. Build the Cyber-Scan transition overlay
    const overlay = document.createElement('div');
    overlay.id = 'cyber-transition';
    overlay.innerHTML = '<div class="scan-beam"></div><div class="scan-label"></div>';
    document.body.appendChild(overlay);

    const beam = overlay.querySelector('.scan-beam');
    const label = overlay.querySelector('.scan-label');

    // Trigger exit scan on internal link clicks
    document.querySelectorAll('a[href]').forEach(link => {
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('http')) return;

        link.addEventListener('click', (e) => {
            if (e.ctrlKey || e.metaKey || e.shiftKey) return;
            e.preventDefault();

            const isVuln = href.includes('vuln') || link.classList.contains('link-vuln');
            const isSec = href.includes('secure') || href === 'student.php' || link.classList.contains('link-sec');

            overlay.className = 'active ' + (isVuln ? 'scan-vuln' : (isSec ? 'scan-sec' : 'scan-nav'));
            label.textContent = isVuln
                ? '[ LOADING UNPATCHED TARGET... ]'
                : (isSec ? '[ ENGAGING PDO SHIELD... ]' : '[ SWITCHING MODULE... ]');

            document.querySelector('.container')?.classList.add('page-exit');

            setTimeout(() => {
                window.location.href = href;
            }, 240);
        });
    });
});
