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

    const portrait = document.querySelector('.practice-hero__visual');
    if (portrait) {
        const note = portrait.querySelector('.practice-visit-note');
        const orbits = portrait.querySelector('.practice-orbits');
        const motion = matchMedia('(prefers-reduced-motion: no-preference) and (pointer: fine)');
        portrait.addEventListener('pointermove', event => {
            if (!motion.matches || event.pointerType !== 'mouse') return;
            const bounds = portrait.getBoundingClientRect();
            const x = (event.clientX - bounds.left) / bounds.width - .5;
            const y = (event.clientY - bounds.top) / bounds.height - .5;
            orbits.style.translate = x * 32 + 'px ' + y * 32 + 'px';
        });
        portrait.addEventListener('pointerleave', () => orbits.style.removeProperty('translate'));
        note.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || !note.open) return;
            note.open = false;
            note.querySelector('summary').focus();
        });
        document.addEventListener('click', event => {
            if (note.open && !note.contains(event.target)) note.open = false;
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
        button.addEventListener('click', event => {
            const open = button.getAttribute('aria-expanded') === 'true';
            show(open ? null : button);
            if (open) return;
            const panel = document.getElementById(button.getAttribute('aria-controls'));
            // Keyboard users should reach the opened guides before the other preview buttons.
            if (event.detail === 0) panel.querySelector('a')?.focus({preventScroll:true});
            requestAnimationFrame(() => {
                if (panel.hidden) return;
                const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
                panel.scrollIntoView({block:'nearest', behavior:reduce ? 'instant' : 'smooth'});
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

// The native cursor and touch gestures stay in control. Only the decoration follows the pointer.
(() => {
    const reduce = matchMedia('(prefers-reduced-motion: reduce)');
    const ring = document.createElement('span');
    ring.className = 'practice-pointer';
    ring.setAttribute('aria-hidden', 'true');
    const editable = 'input, textarea, select, [contenteditable], [role="textbox"], iframe, video';
    const interactive = 'a, button, summary, label, [role="button"]';
    let x = 0, y = 0, targetX = 0, targetY = 0, frame = 0;

    function hide() {
        cancelAnimationFrame(frame);
        frame = 0;
        ring.remove();
    }
    function follow() {
        x += (targetX - x) * .26;
        y += (targetY - y) * .26;
        ring.style.transform = 'translate3d(' + x + 'px,' + y + 'px,0)';
        frame = Math.abs(x - targetX) + Math.abs(y - targetY) > .3 ? requestAnimationFrame(follow) : 0;
    }
    document.addEventListener('pointermove', event => {
        if (reduce.matches || event.pointerType !== 'mouse' || event.buttons ||
            event.target.closest(editable) || event.target.closest('dialog')) {
            if (ring.isConnected) hide();
            return;
        }
        targetX = event.clientX;
        targetY = event.clientY;
        if (!ring.isConnected) {
            x = targetX;
            y = targetY;
            document.body.append(ring);
        }
        ring.classList.toggle('is-link', !!event.target.closest(interactive));
        if (!frame) follow();
    }, {passive:true});
    document.addEventListener('pointerdown', event => {
        if (event.pointerType !== 'mouse') hide();
        if (reduce.matches || !event.isPrimary || event.button !== 0 || event.target.closest(editable)) return;
        const wave = document.createElement('span');
        wave.className = 'practice-tap';
        wave.setAttribute('aria-hidden', 'true');
        wave.style.left = event.clientX + 'px';
        wave.style.top = event.clientY + 'px';
        document.body.append(wave);
        wave.addEventListener('animationend', () => wave.remove(), {once:true});
        setTimeout(() => wave.remove(), 750);
    }, {passive:true});
    document.addEventListener('pointerleave', hide);
    document.addEventListener('pointercancel', hide);
    document.addEventListener('keydown', hide);
    window.addEventListener('blur', hide);
    reduce.addEventListener('change', hide);
})();
