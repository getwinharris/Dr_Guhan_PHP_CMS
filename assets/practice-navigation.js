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

// Only the outer point tracks the cursor. Its child can expand without moving that point.
(() => {
    const quiet = matchMedia('(prefers-reduced-motion: reduce), (forced-colors: active)');
    const editable = 'input, textarea, select, [contenteditable], [role="textbox"], iframe, video, dialog';
    const interactive = 'a, button, summary, label, [role="button"]';
    const bubble = document.createElement('span');
    bubble.className = 'practice-pointer';
    bubble.setAttribute('aria-hidden', 'true');
    const film = document.createElement('span');
    bubble.append(film);
    const hide = () => bubble.remove();
    const position = (point, event) => {
        point.style.transform = 'translate3d(' + event.clientX + 'px,' + event.clientY + 'px,0)';
    };

    function follow(event) {
        if (quiet.matches || event.pointerType !== 'mouse' || event.target.closest(editable)) {
            hide();
            return;
        }
        position(bubble, event);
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

        // Leave the broken film at the press, even if the pointer moves during the burst.
        const pop = document.createElement('span');
        pop.className = 'practice-tap';
        pop.classList.toggle('is-link', bubble.isConnected && bubble.classList.contains('is-link'));
        pop.setAttribute('aria-hidden', 'true');
        position(pop, event);
        if (bubble.isConnected && film.animate) {
            film.getAnimations().forEach(animation => animation.cancel());
            film.animate([
                {opacity:0, transform:'scale(.36)'}, {opacity:1, transform:'scale(1)'}
            ], {delay:210, duration:440, easing:'cubic-bezier(.22,.72,.28,1)', fill:'backwards'});
        }
        const startAngle = Math.random() * Math.PI * 2;
        for (let i = 0; i < 7; i++) {
            const drop = document.createElement('i');
            const angle = startAngle + i * 2 * Math.PI / 7 + Math.random() * .25;
            const distance = 28 + Math.random() * 25;
            const x = Math.cos(angle), y = Math.sin(angle);
            const at = (radius, fall, size) =>
                'translate(' + x * radius + 'px,' + (y * radius + fall) + 'px) scale(' + size + ')';
            pop.append(drop);
            // Ease the initial spray outwards, then let the droplets fall as they fade.
            drop.animate?.([
                {transform:at(13,0,.3), opacity:0},
                {transform:at(distance * .56,1,1), opacity:1, offset:.2},
                {transform:at(distance * .9,6,.8), opacity:.8, offset:.53},
                {transform:at(distance,23,.15), opacity:0}
            ], {duration:370 + Math.random() * 160, delay:30, fill:'both'});
        }
        document.body.append(pop);
        setTimeout(() => pop.remove(), 600);
    }, {passive:true});
    document.addEventListener('pointerleave', hide);
    document.addEventListener('pointercancel', hide);
    document.addEventListener('keydown', hide);
    document.addEventListener('scroll', hide, {passive:true});
    window.addEventListener('blur', hide);
    window.addEventListener('pagehide', hide);
    quiet.addEventListener('change', hide);
})();
