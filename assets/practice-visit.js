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
    if (compact && catalogue) {
        compact.hidden = false;
        compact.addEventListener('click', () => {
            compact.setAttribute('aria-pressed', String(catalogue.classList.toggle('is-compact')));
        });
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
