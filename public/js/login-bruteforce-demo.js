document.querySelectorAll('[data-login-demo]').forEach((demo) => {
    const button = demo.querySelector('[data-demo-run]');
    const results = demo.querySelector('[data-demo-results]');
    const progress = demo.querySelector('[data-demo-progress]');
    const counter = demo.querySelector('[data-demo-count]');
    const status = demo.querySelector('[data-demo-status]');

    button.addEventListener('click', async () => {
        button.disabled = true;
        results.replaceChildren();

        const username = demo.dataset.demoUser;
        const passwords = JSON.parse(demo.dataset.demoPasswords);
        let attempted = 0;
        let finished = 'Liste terminée : aucun mot de passe trouvé.';
        progress.value = 0;
        status.textContent = `Envoi de ${passwords.length} essais locaux pour « ${username} »…`;

        for (const [index, password] of passwords.entries()) {
            const item = document.createElement('li');
            item.className = 'demo-attempt-pending';
            item.textContent = `#${index + 1}  ${password} — envoi…`;
            results.append(item);
            const startedAt = performance.now();

            try {
                const body = new URLSearchParams({ username, password });
                const response = await fetch(window.location.pathname, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body,
                    credentials: 'same-origin',
                });
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const message = page.querySelector('.message');
                const duration = Math.round(performance.now() - startedAt);
                attempted++;
                progress.value = attempted;
                counter.textContent = `${attempted} / ${passwords.length} essais`;

                if (message?.classList.contains('success')) {
                    item.textContent = `#${index + 1}  ${password} — accès accepté (${duration} ms)`;
                    item.className = 'demo-attempt-success';
                    finished = `Mot de passe trouvé après ${attempted} essai(s).`;
                    break;
                }
                if (message?.textContent.includes('Trop de tentatives')) {
                    item.textContent = `#${index + 1}  ${password} — échec; limite atteinte (${duration} ms)`;
                    item.className = 'demo-attempt-blocked';
                    finished = 'Limite atteinte; le compte est bloqué pendant 60 secondes.';
                    break;
                }
                item.textContent = `#${index + 1}  ${password} — refusé (${duration} ms)`;
                item.className = 'demo-attempt-failed';
            } catch {
                item.textContent = `#${index + 1}  ${password} — erreur lors de la requête locale`;
                item.className = 'demo-attempt-error';
                finished = 'La démonstration a rencontré une erreur réseau.';
                break;
            }
        }

        status.textContent = finished;
        button.disabled = false;
    });
});
