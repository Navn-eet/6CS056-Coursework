import 'lenis/dist/lenis.css';
import ria from './ria.js';
import device from './device-apis.js';
import { initPublic } from './public.js';

window.NRN = { ria, device };

// Smooth wheel scrolling on public pages only. Skipped under reduced motion; the libraries are fetched
// after load, when the browser is idle.
async function startSmoothScroll() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    if (!document.querySelector('.site-header')) {
        return;
    }

    const [{ default: Lenis }, { default: gsap }, { ScrollTrigger }] = await Promise.all([
        import('lenis'),
        import('gsap'),
        import('gsap/ScrollTrigger'),
    ]);

    // ScrollTrigger.update is a no-op until a page script registers the plugin and creates triggers.
    const lenis = new Lenis({ duration: 1.1 });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
}

function scheduleSmoothScroll() {
    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(startSmoothScroll);
    } else {
        setTimeout(startSmoothScroll, 150);
    }
}

if (document.readyState === 'complete') {
    scheduleSmoothScroll();
} else {
    window.addEventListener('load', scheduleSmoothScroll, { once: true });
}

device.theme.init();
device.sidebar.init();

document.querySelectorAll('form[data-draft-key]').forEach((form) => {
    device.drafts.bind(form);
});

initPublic();

document.addEventListener('click', (event) => {
    const target = event.target;

    if (!(target instanceof Element)) {
        return;
    }

    const themeControl = target.closest('[data-theme-toggle]');

    if (themeControl) {
        device.theme.toggle();

        return;
    }

    const sidebarControl = target.closest('[data-sidebar-mode]');

    if (sidebarControl) {
        device.sidebar.setMode(sidebarControl.dataset.sidebarMode, sidebarControl);

        return;
    }

    const opener = target.closest('[data-modal-open]');

    if (opener) {
        if (opener.tagName === 'A') {
            event.preventDefault();
        }

        const dialog = document.getElementById(opener.dataset.modalOpen);

        if (dialog instanceof HTMLDialogElement && !dialog.open) {
            dialog.showModal();
        }

        return;
    }

    const closer = target.closest('[data-modal-close]');

    if (closer) {
        if (closer.tagName === 'A') {
            event.preventDefault();
        }

        const dialog = closer.closest('dialog');

        if (dialog && dialog.open) {
            dialog.close();
        }
    }
});
