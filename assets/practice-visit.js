(() => {
    'use strict';

    const checklist = document.querySelector('.visit-prep');
    if (checklist) {
        const boxes = [...checklist.querySelectorAll('input[type="checkbox"]')];
        const count = checklist.querySelector('.visit-prep__count');
        const update = () => {
            const done = boxes.filter(box => box.checked).length;
            count.textContent = done + ' of ' + boxes.length;
            checklist.classList.toggle('is-ready', done === boxes.length);
        };
        update();
        count.hidden = false;
        checklist.addEventListener('change', update);
        window.addEventListener('pageshow', update);
    }

    const compact = document.querySelector('.visit-compact');
    const catalogue = document.querySelector('.practice-catalogue .therapy-grid');
    const selector = document.querySelector('.visit-selector');
    if (compact && catalogue && selector) {
        const choices = [...selector.querySelectorAll('button')];
        const cards = [...catalogue.querySelectorAll('a.therapy-product, a.therapy-feature')];
        // Keep every published link visible if the markup ever falls out of sync.
        if (choices.length && choices.length === cards.length) {
            const select = index => {
                choices.forEach((button, i) => {
                    button.setAttribute('aria-pressed', String(i === index));
                    cards[i].classList.toggle('visit-selected', i === index);
                });
            };
            choices.forEach((button, i) => {
                button.addEventListener('click', () => select(i));
                button.addEventListener('keydown', event => {
                    const step = {ArrowLeft: -1, ArrowRight: 1}[event.key];
                    if (!step) return;
                    event.preventDefault();
                    const next = (i + step + choices.length) % choices.length;
                    choices[next].focus();
                    select(next);
                });
            });
            select(0);
            catalogue.classList.add('visit-showcase');
            catalogue.setAttribute('aria-live', 'polite');
            compact.hidden = selector.hidden = false;
            compact.addEventListener('click', () => {
                selector.hidden = catalogue.classList.toggle('is-compact');
                compact.setAttribute('aria-pressed', String(selector.hidden));
            });
        }
    }

    const timeline = document.querySelector('#bio-training');
    if (timeline && timeline.children.length > 1) {
        const stage = timeline.parentElement;
        const years = document.querySelector('#bio-years');
        const options = document.querySelector('.bio-options');
        const order = options.querySelector('.bio-chronology');
        const mode = options.querySelector('.bio-mode');
        const step = stage.querySelector('.bio-step');
        const art = stage.querySelector('.bio-engraving');
        const size = years.children.length;
        let current = 0;
        let all = false;
        let oldest = false;

        function select(index, focus = false) {
            current = (index + size) % size;
            [...years.children].forEach((button, i) => {
                button.setAttribute('aria-pressed', String(i === current));
                timeline.children[i].setAttribute('aria-hidden', String(!all && i !== current));
            });
            const item = timeline.children[current];
            step.querySelector('span').textContent = (current + 1) + ' / ' + size;
            step.querySelector('[role="status"]').textContent =
                item.querySelector('time').textContent + ' · ' + item.querySelector('h3').textContent;
            if (focus) years.children[current].focus();
        }

        function display() {
            stage.classList.toggle('is-featured', !all);
            years.hidden = step.hidden = art.hidden = all;
            mode.textContent = all ? 'By year' : 'View all';
            select(current);
        }

        options.hidden = false;
        display();
        mode.addEventListener('click', () => {
            all = !all;
            display();
        });
        order.addEventListener('click', () => {
            oldest = !oldest;
            years.append(...[...years.children].reverse());
            timeline.append(...[...timeline.children].reverse());
            order.textContent = oldest ? 'Newest first' : 'Oldest first';
            select(size - 1 - current);
        });
        years.addEventListener('click', event => {
            const i = [...years.children].indexOf(event.target);
            if (i >= 0) select(i);
        });
        years.addEventListener('keydown', event => {
            const i = [...years.children].indexOf(event.target);
            const move = {ArrowLeft:i - 1, ArrowRight:i + 1, Home:0, End:size - 1};
            if (!Object.hasOwn(move, event.key)) return;
            event.preventDefault();
            select(move[event.key], true);
        });
        const [prev, next] = step.querySelectorAll('button');
        prev.addEventListener('click', () => select(current - 1));
        next.addEventListener('click', () => select(current + 1));

        let start;
        stage.addEventListener('touchstart', event => {
            start = !all && event.touches.length === 1 && !event.target.closest('button') ? event.touches[0] : null;
        }, {passive:true});
        stage.addEventListener('touchcancel', () => { start = null; });
        stage.addEventListener('touchend', event => {
            if (!start || all || event.touches.length) return;
            const dx = event.changedTouches[0].clientX - start.clientX;
            const dy = event.changedTouches[0].clientY - start.clientY;
            start = null;
            if (Math.abs(dx) > Math.max(44, Math.abs(dy) * 1.5)) select(current + (dx < 0 ? 1 : -1));
        }, {passive:true});
    }

    const filter = document.querySelector('.bio-filter');
    if (filter) {
        const list = document.querySelector('.bio-papers');
        const award = document.querySelector('.bio-award');
        const papers = [...list.children];
        const stagger = () => papers.filter(paper => !paper.hidden).forEach((paper, index) => {
            paper.style.setProperty('--paper-delay', (index * 35) + 'ms');
        });
        for (const icon of document.querySelectorAll('.bio-favicon img')) {
            if (icon.complete && !icon.naturalWidth) icon.remove();
            else icon.addEventListener('error', () => icon.remove(), {once:true});
        }

        // The content is readable even if entry animations never run.
        if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
            stagger();
            const reveal = new IntersectionObserver(entries => {
                for (const entry of entries) {
                    if (!entry.isIntersecting) continue;
                    reveal.unobserve(entry.target);
                    entry.target.classList.add('is-revealed');
                }
            });
            reveal.observe(list);
            if (award) {
                reveal.observe(award);
                award.addEventListener('animationend', () => award.classList.remove('is-revealed'));
            }
        }

        filter.hidden = filter.children.length <= 2;
        filter.addEventListener('click', event => {
            const choice = event.target.closest('button');
            if (!choice || choice.getAttribute('aria-pressed') === 'true') return;
            for (const button of filter.children) button.setAttribute('aria-pressed', String(button === choice));
            for (const paper of papers) {
                paper.hidden = !!choice.dataset.year && paper.dataset.year !== choice.dataset.year;
            }
            stagger();
        });
    }

    const form = document.querySelector('.practice-enquiries .contact-form');
    const meter = document.querySelector('.visit-progress');
    if (form && meter) {
        // Report draft completeness only. Codes are verified on the server.
        const fields = [...form.querySelectorAll('[required]:not([name="email_otp"])')];
        const bar = meter.querySelector('progress');
        const status = meter.querySelector('span');
        const update = () => {
            const done = fields.filter(field => field.value.trim() && field.validity.valid).length;
            if (bar.value === done && status.textContent) return;
            bar.max = fields.length;
            bar.value = done;
            status.textContent = done + ' of ' + fields.length + ' details filled';
        };
        update();
        meter.hidden = false;
        form.addEventListener('input', update);
        form.addEventListener('change', update);
        window.addEventListener('pageshow', update);
    }

    const draft = document.querySelector('[data-visit-draft]');
    const subject = document.querySelector('#contact-subject');
    const message = document.querySelector('#contact-message');
    if (draft && subject && message) {
        const suggestions = {
            appointment: 'I would like to request a consultation with Dr. Guhan. Which dates are available?',
            hernia: 'Could you let me know when I can come in for a hernia evaluation?',
            laparoscopy: 'I would like to discuss laparoscopic surgery. When can I meet Dr. Guhan?',
            digestive: 'I would like to arrange a visit to discuss digestive health. Which dates are available?',
            'follow-up': 'I would like to arrange a follow-up visit. Which dates are available?',
            general: 'Could you tell me about your consultation fees and opening hours?'
        };
        // A restored, prefilled or edited message must survive every subject change.
        const sync = () => {
            draft.hidden = !!message.value || !Object.hasOwn(suggestions, subject.value);
        };
        draft.addEventListener('click', () => {
            sync();
            if (draft.hidden) return;
            message.value = suggestions[subject.value];
            message.dispatchEvent(new Event('input', {bubbles: true}));
            message.focus();
        });
        subject.addEventListener('change', sync);
        message.addEventListener('input', sync);
        window.addEventListener('pageshow', sync);
        sync();
    }
})();

(() => {
    const profile = document.querySelector('.practice-bio');
    if (!profile) return;
    const chapters = profile.querySelectorAll('.bio-index a');
    function updateChapter() {
        for (const link of chapters) {
            if (link.hash === location.hash) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        }
    }
    updateChapter();
    window.addEventListener('hashchange', updateChapter);

    const subjects = profile.querySelectorAll('#bio-specialties details');
    const toggle = profile.querySelector('.bio-expand');
    if (!toggle || subjects.length < 2) return;
    const allOpen = () => [...subjects].every(subject => subject.open);
    const updateToggle = () => {
        toggle.textContent = allOpen() ? 'Collapse all' : 'Expand all';
    };
    for (const subject of subjects) subject.addEventListener('toggle', updateToggle);
    toggle.addEventListener('click', () => {
        const expand = !allOpen();
        for (const subject of subjects) subject.open = expand;
        updateToggle();
    });
    updateToggle();
    toggle.hidden = false;
})();
