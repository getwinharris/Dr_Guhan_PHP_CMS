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

    const order = document.querySelector('.bio-chronology');
    const timeline = document.querySelector('#bio-training');
    if (order && timeline && timeline.children.length > 1) {
        order.hidden = false;
        order.addEventListener('click', () => {
            timeline.append(...[...timeline.children].reverse());
            const oldest = timeline.classList.toggle('is-chronological');
            order.textContent = oldest ? 'Show newest first' : 'Show oldest first';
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
