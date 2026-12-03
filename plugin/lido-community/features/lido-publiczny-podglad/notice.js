(() => {
    const info = document.getElementById('lido-vacation-info');
    if (!info) return;
    const toggle = info.querySelector('summary');
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && info.open) {
            info.open = false;
            toggle.focus({preventScroll: true});
        }
    });
    document.addEventListener('click', event => {
        if (info.open && !info.contains(event.target)) info.open = false;
    });

    const arrow = document.getElementById('oca-gold-back-to-top');
    if (!arrow) return;
    function align() {
        const rect = arrow.getBoundingClientRect();
        if (!rect.width || !rect.height) {
            info.style.removeProperty('--lido-info-x');
            info.style.removeProperty('--lido-info-bottom');
            info.style.removeProperty('--lido-info-size');
            return;
        }
        info.style.setProperty('--lido-info-x', (rect.left + rect.width / 2) + 'px');
        info.style.setProperty('--lido-info-bottom', (document.documentElement.clientHeight - rect.top + 2) + 'px');
        info.style.setProperty('--lido-info-size', Math.max(19, Math.min(34, rect.width * .58)) + 'px');
    }
    const observer = new MutationObserver(align);
    observer.observe(arrow, {attributes: true, attributeFilter: ['hidden', 'class', 'style']});
    observer.observe(document.documentElement, {attributes: true, attributeFilter: ['data-oca-view', 'class']});
    window.addEventListener('resize', align);
    window.addEventListener('pageshow', align);
    if (window.ResizeObserver) new ResizeObserver(align).observe(arrow);
    align();
})();
