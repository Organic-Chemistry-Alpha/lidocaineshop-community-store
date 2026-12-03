(() => {
    const selector = '#place_order, .wc-block-components-checkout-place-order-button, a[href*="coinpayportal.com/escrow/create"]';
    const title = document.querySelector('#lido-vacation-notice')?.textContent || 'Tryb wakacyjny';
    function disable(control) {
        if (control.matches('a')) {
            const url = new URL(control.href, location.href);
            if (!['coinpayportal.com', 'www.coinpayportal.com'].includes(url.hostname) ||
                !/^\/escrow\/create\/?$/.test(url.pathname)) return;
            control.removeAttribute('href');
        } else {
            control.disabled = true;
        }
        control.setAttribute('aria-disabled', 'true');
        control.title = title;
    }
    function scan(root) {
        if (!(root instanceof Element)) return;
        if (root.matches(selector)) disable(root);
        root.querySelectorAll(selector).forEach(disable);
    }
    scan(document.body);
    new MutationObserver(records => {
        for (const record of records) {
            if (record.type === 'attributes') {
                if (record.target.matches(selector) && !record.target.disabled) disable(record.target);
            } else {
                record.addedNodes.forEach(scan);
            }
        }
    }).observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['href', 'disabled'] });
})();
