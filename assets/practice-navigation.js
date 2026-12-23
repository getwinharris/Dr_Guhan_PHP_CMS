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
})();

// A decorative bubble follows the native cursor without taking over hit testing.
(() => {
    const quiet = matchMedia('(prefers-reduced-motion: reduce), (forced-colors: active)');
    const bubble = document.createElement('span');
    bubble.className = 'practice-pointer';
    bubble.setAttribute('aria-hidden', 'true');
    const editable = 'input, textarea, select, [contenteditable], [role="textbox"], iframe, video, dialog';
    const interactive = 'a, button, summary, label, [role="button"]';
    const hide = () => bubble.remove();

    function follow(event) {
        if (quiet.matches || event.pointerType !== 'mouse' || event.target.closest(editable)) {
            hide();
            return;
        }
        bubble.style.transform = 'translate3d(' + event.clientX + 'px,' + event.clientY + 'px,0)';
        bubble.classList.toggle('is-link', !!event.target.closest(interactive));
        if (!bubble.isConnected) document.body.append(bubble);
    }

    document.addEventListener('pointermove', event => {
        if (event.buttons) hide();
        else follow(event);
    }, {passive:true});
    document.addEventListener('pointerdown', event => {
        if (!event.isPrimary || event.button !== 0) return;
        follow(event);
        if (quiet.matches || event.target.closest(editable)) return;
        if (bubble.isConnected && bubble.animate) {
            bubble.getAnimations().forEach(animation => animation.cancel());
            bubble.animate([
                {scale:'1'}, {scale:'1.18', offset:.13}, {scale:'0', offset:.2},
                {scale:'0', offset:.52}, {scale:'1.08', offset:.9}, {scale:'1'}
            ], {duration:410, easing:'ease-out'});
        }
        const pop = document.createElement('span');
        pop.className = 'practice-tap';
        pop.setAttribute('aria-hidden', 'true');
        pop.style.left = event.clientX + 'px';
        pop.style.top = event.clientY + 'px';
        for (let i = 0; i < 7; i++) {
            const drop = document.createElement('i');
            drop.style.setProperty('--angle', (i * 360 / 7 + 12) + 'deg');
            pop.append(drop);
        }
        document.body.append(pop);
        setTimeout(() => pop.remove(), 580);
    }, {passive:true});
    document.addEventListener('pointerleave', hide);
    document.addEventListener('pointercancel', hide);
    document.addEventListener('keydown', hide);
    document.addEventListener('scroll', hide, {passive:true});
    window.addEventListener('blur', hide);
    window.addEventListener('pagehide', hide);
    quiet.addEventListener('change', hide);
})();
