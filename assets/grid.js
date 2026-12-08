/* global wp */
(function () {
    'use strict';
    const domain = 'kitmage-scheduled-children';
    const { __, _n, sprintf } = wp.i18n;
    const lastPoll = new WeakMap();
    const pending = new WeakSet();

    function countdown(release, prefix, now) {
        const seconds = release - now;
        if (seconds <= 0) return __('Awaiting publication', domain);
        let duration;
        if (seconds < 3600) {
            duration = __('less than an hour', domain);
        } else if (seconds < 86400) {
            const count = Math.ceil(seconds / 3600);
            duration = sprintf(_n('%d hour', '%d hours', count, domain), count);
        } else {
            const count = Math.ceil(seconds / 86400);
            duration = sprintf(_n('%d day', '%d days', count, domain), count);
        }
        return (prefix + ' ' + duration).trim();
    }

    function unlock(card, url) {
        let target;
        try {
            target = new URL(url, window.location.href);
        } catch (error) { return; }
        if (!['http:', 'https:'].includes(target.protocol)) return;
        const title = card.querySelector('.kmsc-title-link');
        for (const node of card.querySelectorAll('span.kmsc-image, span.kmsc-title-link')) {
            const link = document.createElement('a');
            link.className = node.className;
            link.href = target.href;
            if (node.classList.contains('kmsc-image') && title) link.setAttribute('aria-label', title.textContent);
            while (node.firstChild) link.appendChild(node.firstChild);
            node.replaceWith(link);
        }
        card.classList.remove('scheduled-child');
        card.querySelectorAll('.scheduled-child').forEach(node => node.classList.remove('scheduled-child'));
        card.removeAttribute('data-release');
        const label = card.querySelector('.kmsc-countdown');
        if (label) label.remove();
    }

    async function check(grid, cards) {
        if (pending.has(grid)) return;
        pending.add(grid);
        try {
            for (let offset = 0; offset < cards.length; offset += 100) {
                const batch = cards.slice(offset, offset + 100);
                const body = new URLSearchParams({
                    action: 'kmsc_check_release',
                    parent: grid.dataset.parent,
                    ids: batch.map(card => card.dataset.child).join(',')
                });
                const response = await fetch(grid.dataset.endpoint, {
                    method: 'POST', credentials: 'same-origin', cache: 'no-store', body
                });
                if (!response.ok) continue;
                const payload = await response.json();
                if (!payload.success || !payload.data) continue;
                for (const card of batch) {
                    const url = payload.data[card.dataset.child];
                    if (typeof url === 'string' && url) unlock(card, url);
                }
            }
        } catch (error) {
            // A network failure must never make a scheduled post clickable.
        } finally {
            pending.delete(grid);
        }
    }

    function tick() {
        const now = Date.now();
        for (const grid of document.querySelectorAll('.kmsc-grid[data-endpoint]')) {
            const cards = Array.from(grid.querySelectorAll('.kmsc-card.scheduled-child[data-release]'));
            if (!cards.length) continue;
            for (const card of cards) {
                const label = card.querySelector('.kmsc-countdown');
                const release = Number(card.dataset.release);
                if (label && Number.isFinite(release)) {
                    const value = countdown(release, grid.dataset.prefix || '', Math.floor(now / 1000));
                    if (label.textContent !== value) label.textContent = value;
                }
            }
            if (!lastPoll.has(grid) || now - lastPoll.get(grid) >= 60000) {
                lastPoll.set(grid, now);
                check(grid, cards);
            }
        }
    }

    function start() {
        tick();
        window.setInterval(tick, 15000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) tick();
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
    else start();
})();
