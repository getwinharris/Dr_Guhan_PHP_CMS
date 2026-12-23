(() => {
    const finder = document.getElementById('practice-finder');
    const trigger = document.getElementById('practice-find');
    if (trigger && finder?.showModal) {
        const query = finder.querySelector('input');
        const results = finder.querySelector('nav');
        const status = finder.querySelector('[role="status"]');
        const links = [...results.querySelectorAll('a')];
        const normalize = text => text.toLowerCase().replace(/[^\p{L}\p{N}]+/gu, ' ').trim();
        const labels = links.map(link => normalize(link.textContent + ' ' + link.dataset.alias));
        function filter() {
            const search = normalize(query.value);
            const terms = search.split(' ');
            let count = 0;
            links.forEach((link, i) => {
                link.hidden = search ? !terms.every(term => labels[i].includes(term)) : i >= 5;
                if (!link.hidden) count++;
            });
            status.textContent = !search ? 'Quick links' : count ? count + (count === 1 ? ' result' : ' results')
                : 'No matches. Try a shorter word or clear your search.';
            results.scrollTop = 0;
        }
        trigger.hidden = false;
        trigger.addEventListener('click', () => {
            filter();
            finder.showModal();
        });
        finder.addEventListener('close', () => { query.value = ''; });
        finder.addEventListener('click', event => {
            if (event.target === finder || event.target.closest('button, a')) finder.close();
        });
        query.addEventListener('input', filter);
        query.addEventListener('keydown', event => {
            if (event.isComposing) return;
            const first = results.querySelector('a:not([hidden])');
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                first?.focus();
            }
            if (event.key === 'Enter' && normalize(query.value) && first) {
                event.preventDefault();
                first.click();
            }
        });
        results.addEventListener('keydown', event => {
            if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp') return;
            event.preventDefault();
            const visible = links.filter(link => !link.hidden);
            const index = visible.indexOf(event.target) + (event.key === 'ArrowUp' ? -1 : 1);
            (visible[index] ?? query).focus();
        });
    }

    const paths = document.querySelector('.care-paths');
    if (!paths) return;
    const previews = [...paths.querySelectorAll('.care-path button')];
    function show(selected) {
        previews.forEach(button => {
            button.setAttribute('aria-expanded', String(selected === button));
            document.getElementById(button.getAttribute('aria-controls')).hidden = selected !== button;
        });
    }
    previews.forEach(button => {
        button.hidden = false;
        button.addEventListener('click', () => {
            const open = button.getAttribute('aria-expanded') === 'true';
            show(open ? null : button);
            if (open) return;
            const panel = document.getElementById(button.getAttribute('aria-controls'));
            // Let focus scrolling and grid layout settle before measuring the open panel.
            requestAnimationFrame(() => {
                if (panel.hidden || panel.getBoundingClientRect().bottom <= innerHeight) return;
                const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
                paths.scrollIntoView({block:'start', behavior:reduce ? 'instant' : 'smooth'});
            });
        });
    });
    paths.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        const open = paths.querySelector('[aria-expanded="true"]');
        if (open) {
            show(null);
            open.focus();
        }
    });
})();
