(() => {
    const feature = document.querySelector('.guide-feature');
    const paging = feature?.querySelector('.guide-paging');
    if (!paging) return;
    const slides = feature.querySelectorAll('.guide-slide');
    let active = 0;
    function turn(direction) {
        slides[active].hidden = true;
        active = (active + direction + slides.length) % slides.length;
        slides[active].hidden = false;
        paging.querySelector('b').textContent = String(active + 1).padStart(2, '0');
    }
    paging.querySelectorAll('button').forEach(button => {
        button.addEventListener('click', () => turn(Number(button.dataset.turn)));
    });
    paging.addEventListener('keydown', event => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            turn(event.key === 'ArrowLeft' ? -1 : 1);
        }
    });
    // Keep a tap as a native link and leave vertical scrolling and pinch zoom alone.
    let start;
    feature.addEventListener('touchstart', event => {
        start = event.touches.length === 1 ? event.touches[0] : null;
    }, {passive:true});
    feature.addEventListener('touchend', event => {
        if (!start) return;
        const dx = event.changedTouches[0].clientX - start.clientX;
        const dy = event.changedTouches[0].clientY - start.clientY;
        start = null;
        if (Math.abs(dx) > Math.max(48, Math.abs(dy) * 2)) {
            if (event.cancelable) event.preventDefault();
            turn(dx < 0 ? 1 : -1);
        }
    });
    paging.hidden = false;
})();

(() => {
    const viewer = document.querySelector('.guide-viewer');
    if (typeof viewer?.showModal !== 'function') return;
    const plates = Array.from(document.querySelectorAll('.guide-atlas > h2 + p > img:only-child'));
    if (!plates.length) return;
    let current = 0;
    const show = index => {
        current = (index + plates.length) % plates.length;
        const source = plates[current];
        const image = viewer.querySelector('img');
        image.src = source.currentSrc || source.src;
        image.alt = source.alt;
        viewer.querySelector('h2').textContent = source.closest('p').previousElementSibling.textContent;
        viewer.querySelector('[role="status"]').textContent = (current + 1) + ' of ' + plates.length;
    };
    plates.forEach((image, index) => {
        const open = document.createElement('button');
        open.className = 'guide-enlarge';
        open.type = 'button';
        open.setAttribute('aria-label', 'Enlarge ' + image.alt);
        open.setAttribute('aria-haspopup', 'dialog');
        image.replaceWith(open);
        open.append(image);
        open.addEventListener('click', () => {
            show(index);
            viewer.showModal();
        });
    });
    viewer.querySelector('[data-close]').addEventListener('click', () => viewer.close());
    viewer.querySelectorAll('[data-step]').forEach(button => {
        button.hidden = plates.length < 2;
        button.addEventListener('click', () => show(current + Number(button.dataset.step)));
    });
    viewer.addEventListener('keydown', event => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            show(current + (event.key === 'ArrowRight' ? 1 : -1));
        }
    });
})();

(() => {
    const library = document.querySelector('.guide-library');
    const search = library?.querySelector('.guide-search');
    if (!search) return;
    const input = search.querySelector('input');
    const reset = search.querySelector('button');
    const status = search.querySelector('[role="status"]');
    const empty = library.querySelector('.guide-no-match');
    const topics = library.querySelector('.guide-topics');
    const mode = library.querySelector('.guide-mode');
    if (topics) {
        topics.hidden = false;
        topics.addEventListener('click', () => {
            topics.setAttribute('aria-expanded', String(topics.getAttribute('aria-expanded') !== 'true'));
        });
        topics.parentElement.addEventListener('keydown', event => {
            if (event.key === 'Escape' && topics.offsetWidth && topics.getAttribute('aria-expanded') === 'true') {
                topics.setAttribute('aria-expanded', 'false');
                topics.focus();
            }
        });
    }
    if (mode) {
        mode.hidden = false;
        mode.addEventListener('click', () => {
            mode.setAttribute('aria-pressed', String(library.classList.toggle('guide-library--list')));
            filter();
        });
    }
    const normalise = value => value.toLowerCase().replace(/[-–—]/g, ' ');
    const groups = Array.from(library.querySelectorAll('.guide-group'), section => {
        const toggle = section.querySelector('.guide-more');
        const topic = section.getAttribute('aria-label');
        const items = Array.from(section.querySelectorAll('[data-guide]'), article => ({
            article, terms: normalise([topic, article.dataset.guide, article.querySelector('h2,h3').textContent].join(' '))
        }));
        const group = { section, toggle, items, expanded: false };
        if (toggle) {
            const initial = toggle.textContent;
            toggle.addEventListener('click', () => {
                group.expanded = !group.expanded;
                toggle.setAttribute('aria-expanded', String(group.expanded));
                toggle.textContent = group.expanded ? 'Show fewer guides' : initial;
                filter();
                if (!group.expanded) toggle.scrollIntoView({block:'nearest'});
            });
        }
        return group;
    });
    // Keep health-related search terms in this tab. Nothing is sent or stored.
    function filter() {
        const words = normalise(input.value).trim().split(/\s+/).filter(Boolean);
        const list = library.classList.contains('guide-library--list');
        library.classList.toggle('guide-library--filtered', !!words.length);
        let matches = 0;
        for (const group of groups) {
            let count = 0;
            group.items.forEach(({article, terms}, i) => {
                const match = words.every(word => terms.includes(word));
                if (match) count++;
                article.hidden = !match || (!list && !words.length && group.toggle && !group.expanded && i >= 4);
            });
            group.section.hidden = !count;
            if (group.toggle) group.toggle.hidden = list || words.length > 0;
            matches += count;
        }
        reset.hidden = !input.value;
        empty.hidden = matches !== 0;
        status.textContent = !words.length ? '' : matches === 0 ? 'No guides found.' :
            matches === 1 ? '1 guide found.' : matches + ' guides found.';
    }
    input.addEventListener('input', filter);
    reset.addEventListener('click', () => {
        input.value = '';
        filter();
        input.focus();
    });
    window.addEventListener('pageshow', filter);
    filter();
    search.hidden = false;
})();

(() => {
    const tools = document.querySelector('.guide-tools');
    if (!tools) return;
    const size = tools.querySelector('[data-enlarge-text]');
    const text = document.getElementById('guide-text');
    size.addEventListener('click', () => {
        size.setAttribute('aria-pressed', String(text.classList.toggle('guide-large')));
    });
    tools.querySelector('[data-print-guide]').addEventListener('click', () => window.print());
    tools.querySelector('[data-copy-guide]').addEventListener('click', async () => {
        // Avoid forwarding search parameters, fragments or other browsing context.
        const url = location.origin + location.pathname;
        const manual = tools.querySelector('input');
        const status = tools.querySelector('[role=status]');
        try {
            await navigator.clipboard.writeText(url);
            manual.hidden = true;
            status.textContent = 'Guide link copied.';
        } catch {
            status.textContent = 'Select and copy this link.';
            manual.value = url;
            manual.hidden = false;
            manual.focus();
            manual.select();
        }
    });
    tools.hidden = false;
})();
