(() => {
    const rails = document.querySelectorAll('[data-editorial-rail]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const reveal = 'IntersectionObserver' in window
        ? new IntersectionObserver(entries => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                entry.target.classList.add('rail-entered');
                reveal.unobserve(entry.target);
            }
        }, { threshold: .16, rootMargin: '0px 0px -40px 0px' })
        : null;

    for (const rail of rails) {
        const allCards = Array.from(rail.children);
        let cards = allCards;
        if (!cards.length) continue;
        const filters = document.querySelector(`[data-rail-filters="${rail.id}"]`);
        const controls = Array.from(document.querySelectorAll('[data-rail-prev], [data-rail-next]'));
        const previous = controls.find(button => button.dataset.railPrev === rail.id);
        const next = controls.find(button => button.dataset.railNext === rail.id);
        let selected = 0;
        let settling;
        let moving = false;

        function stops() {
            const max = Math.max(0, rail.scrollWidth - rail.clientWidth);
            const start = cards[0].offsetLeft;
            const positions = [];
            for (const [index, card] of cards.entries()) {
                const left = Math.min(card.offsetLeft - start, max);
                if (!positions.length || left - positions.at(-1).left > 1) positions.push({ index, left });
            }
            return positions;
        }

        function select(positions, position) {
            selected = position;
            cards.forEach((card, index) => card.classList.toggle('is-rail-current', index === positions[position].index));
            if (previous) previous.disabled = position === 0;
            if (next) next.disabled = position === positions.length - 1;
            if (rail.hasAttribute('data-overflow-controls')) {
                const overflow = positions.length > 1;
                if (!overflow && [previous, next, rail].includes(document.activeElement)) {
                    cards[0].querySelector('a[href]')?.focus();
                }
                if (previous) previous.hidden = !overflow;
                if (next) next.hidden = !overflow;
                if (overflow) rail.tabIndex = 0;
                else rail.removeAttribute('tabindex');
            }
        }

        function sync() {
            const positions = stops();
            const closest = positions.reduce((best, current, index) =>
                Math.abs(current.left - rail.scrollLeft) < Math.abs(positions[best].left - rail.scrollLeft) ? index : best, 0);
            select(positions, closest);
        }

        function revealFilter(button) {
            if (filters.scrollWidth <= filters.clientWidth) return;
            const stripBounds = filters.getBoundingClientRect();
            const buttonBounds = button.getBoundingClientRect();
            const padding = getComputedStyle(filters);
            const clipLeft = stripBounds.left + parseFloat(padding.paddingLeft);
            const clipRight = stripBounds.right - parseFloat(padding.paddingRight);
            const hiddenLeft = Math.min(0, buttonBounds.left - clipLeft);
            const hiddenRight = Math.max(0, buttonBounds.right - clipRight);
            filters.scrollLeft += hiddenLeft || hiddenRight;
        }

        function revealCurrentFilter() {
            const focused = filters?.querySelector('[data-rail-filter]:focus');
            const selectedFilter = focused || filters?.querySelector('[aria-pressed="true"]');
            if (selectedFilter) revealFilter(selectedFilter);
        }

        function resize() {
            sync();
            revealCurrentFilter();
        }

        function move(direction) {
            const positions = stops();
            const position = Math.min(selected, positions.length - 1) + direction;
            if (!positions[position]) return;
            moving = true;
            clearTimeout(settling);
            select(positions, position);
            rail.scrollTo({ left: positions[position].left, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
            settling = setTimeout(() => {
                moving = false;
                sync();
            }, 500);
        }

        previous?.addEventListener('click', () => move(-1));
        next?.addEventListener('click', () => move(1));
        if (filters) {
            const buttons = Array.from(filters.querySelectorAll('[data-rail-filter]'));
            const status = filters.querySelector('[data-rail-filter-status]');

            function applyFilter(button) {
                if (button.getAttribute('aria-pressed') === 'true') return;
                const area = button.dataset.railFilter;
                const matching = allCards.filter(card => area === 'all' || card.dataset.railArea === area);
                if (!matching.length) return;
                clearTimeout(settling);
                moving = false;
                cards = matching;
                for (const card of allCards) {
                    card.classList.remove('is-rail-current');
                    card.hidden = !cards.includes(card);
                }
                for (const filter of buttons) filter.setAttribute('aria-pressed', String(filter === button));
                rail.scrollTo({left: 0, behavior: 'instant'});
                sync();
                if (!reducedMotion.matches) {
                    cards.slice(0, 4).forEach((card, index) => {
                        const body = card.querySelector('.program-slide__body');
                        if (body && typeof body.animate === 'function') {
                            body.getAnimations().filter(animation => animation.id === 'program-filter').forEach(animation => animation.cancel());
                            const animation = body.animate([{opacity: .72, translate: '0 9px'}, {opacity: 1, translate: '0 0'}],
                                {duration: 360, delay: index * 35, easing: 'cubic-bezier(.22,1,.36,1)'});
                            animation.id = 'program-filter';
                        }
                    });
                }
                if (status) status.textContent = cards.length === 1 ? '1 program shown' : `${cards.length} programs shown`;
            }

            function filterFragment(button) {
                const area = button.dataset.railFilter;
                return area === 'all' ? '#programs' : `#programs-${area}`;
            }

            function restoreFilter() {
                const button = buttons.find(filter => filterFragment(filter) === location.hash)
                    || (location.hash.startsWith('#programs-') ? buttons.find(filter => filter.dataset.railFilter === 'all') : null);
                if (!button) return;
                applyFilter(button);
                revealCurrentFilter();
            }

            for (const button of buttons) {
                button.addEventListener('focus', () => revealFilter(button));
                button.addEventListener('click', () => {
                    applyFilter(button);
                    revealFilter(button);
                    if (buttons.some(filter => filterFragment(filter) === location.hash)) {
                        history.replaceState(history.state, '', filterFragment(button));
                    }
                });
            }
            window.addEventListener('hashchange', restoreFilter);
            window.addEventListener('pageshow', () => requestAnimationFrame(restoreFilter));
            document.fonts?.ready.then(restoreFilter);
            filters.hidden = false;
            restoreFilter();
        }
        rail.addEventListener('scroll', () => {
            if (moving) return;
            clearTimeout(settling);
            settling = setTimeout(sync, 60);
        }, { passive: true });
        rail.addEventListener('scrollend', () => {
            if (moving) return;
            clearTimeout(settling);
            sync();
        });
        if ('ResizeObserver' in window) new ResizeObserver(resize).observe(rail);
        else window.addEventListener('resize', resize);
        sync();
        if (reveal) reveal.observe(rail);
        else rail.classList.add('rail-entered');
    }
})();

// Keep each homepage row independent, with one link per published destination.
document.querySelectorAll('.practice-reading__viewport').forEach(viewport => {
    if (!('inert' in HTMLElement.prototype)) return;
    const rightward = viewport.dataset.motion === 'right';
    const section = viewport.closest('.practice-reading');
    const track = viewport.querySelector('.practice-reading__grid');
    const controls = section.querySelector('.practice-reading__controls');
    const status = section.querySelector('[data-guide-status]');
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const cards = track.children;
    if (cards.length < 2) return;
    let visible, timer, animation, touch;
    let onScreen = false, hovered = false, automatic = false;

    function schedule() {
        clearTimeout(timer);
        const hold = document.hidden || !onScreen || hovered || touch || viewport.contains(document.activeElement);
        if (animation && automatic && !motion.matches) {
            if (hold && animation.playState === 'running') animation.pause();
            else if (!hold && animation.playState === 'paused') animation.play();
        }
        if (hold || motion.matches || animation || controls.hidden) return;
        timer = setTimeout(() => advance(1, false), 2000);
    }

    function sync() {
        visible = Number(getComputedStyle(track).getPropertyValue('--visible'));
        controls.hidden = cards.length <= visible;
        Array.from(cards).forEach((card, index) => { card.inert = index >= visible; });
        schedule();
    }

    function advance(direction, manual = true) {
        if (manual && animation && automatic) {
            // A swipe or arrow immediately takes over an automatic step.
            animation.oncancel = null;
            animation.cancel();
            animation = null;
            sync();
        }
        if (controls.hidden || animation) return;
        clearTimeout(timer);
        // Start a backward step with the last link just outside the leading edge.
        if (direction < 0) track.prepend(track.lastElementChild);
        function finish() {
            if (direction > 0) track.append(track.firstElementChild);
            animation = null;
            if (manual) status.textContent = cards[0].querySelector('h3').textContent.trim();
            sync();
        }
        if (motion.matches || !track.animate) return finish();
        const step = cards[1].offsetLeft - cards[0].offsetLeft;
        const frames = [{transform:'translateX(0)'}, {transform:'translateX(' + (-step) + 'px)'}];
        automatic = !manual;
        // The incoming link can be under the pointer when an automatic step pauses.
        if (automatic) cards[visible].inert = false;
        animation = track.animate(direction > 0 ? frames : frames.reverse(), {
            duration:manual ? 340 : 560, easing:'cubic-bezier(.4,0,.2,1)'
        });
        animation.onfinish = finish;
        animation.oncancel = () => {
            if (direction < 0) track.append(track.firstElementChild);
            animation = null;
            sync();
        };
    }

    controls.querySelector('[data-guide-prev]').addEventListener('click', () => advance(-1));
    controls.querySelector('[data-guide-next]').addEventListener('click', () => advance(1));
    controls.addEventListener('keydown', event => {
        if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        advance(event.key === 'ArrowRight' ? 1 : -1);
    });
    function setHover(active) {
        hovered = active;
        viewport.classList.toggle('has-mouse', active);
        schedule();
    }
    viewport.addEventListener('pointerenter', event => setHover(event.pointerType === 'mouse'));
    viewport.addEventListener('pointerleave', () => setHover(false));
    viewport.addEventListener('focusin', event => {
        // Keep a newly focused link visible, including an incoming card.
        if (automatic && event.target === cards[visible]) animation?.finish();
        else animation?.cancel();
        schedule();
    });
    viewport.addEventListener('focusout', () => queueMicrotask(schedule));
    let pressed;
    function release() {
        pressed?.classList.remove('is-pressed');
        pressed = null;
    }
    viewport.addEventListener('touchstart', event => {
        release();
        touch = event.touches.length === 1 ? event.touches[0] : null;
        if (touch) {
            pressed = event.target.closest('a');
            pressed?.classList.add('is-pressed');
        }
        schedule();
    }, {passive:true});
    viewport.addEventListener('touchend', event => {
        release();
        if (!touch) return;
        const dx = event.changedTouches[0].clientX - touch.clientX;
        const dy = event.changedTouches[0].clientY - touch.clientY;
        touch = null;
        if (Math.abs(dx) > Math.max(45, Math.abs(dy) * 1.5)) {
            if (event.cancelable) event.preventDefault();
            advance((dx > 0) === rightward ? 1 : -1);
        }
        schedule();
    });
    viewport.addEventListener('touchcancel', () => { release(); touch = null; schedule(); });
    document.addEventListener('visibilitychange', schedule);
    motion.addEventListener('change', () => { animation?.finish(); sync(); });
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            onScreen = entry.isIntersecting;
            schedule();
        }).observe(viewport);
    } else onScreen = true;
    if ('ResizeObserver' in window) new ResizeObserver(sync).observe(viewport);
    else window.addEventListener('resize', sync);
    viewport.classList.add('is-loop');
    sync();
});
