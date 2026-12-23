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
        let matches = 0;
        for (const group of groups) {
            let count = 0;
            group.items.forEach(({article, terms}, i) => {
                const match = words.every(word => terms.includes(word));
                if (match) count++;
                article.hidden = !match || (!words.length && group.toggle && !group.expanded && i >= 4);
            });
            group.section.hidden = !count;
            if (group.toggle) group.toggle.hidden = words.length > 0;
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
