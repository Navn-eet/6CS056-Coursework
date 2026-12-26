import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import ria from './ria.js';
import device from './device-apis.js';
import { initPublic } from './public.js';

window.NRN = { ria, device };

// Smooth wheel scrolling on public pages only. Skipped under reduced motion; started when the browser is idle.
function startSmoothScroll() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    if (!document.querySelector('.site-header')) {
        return;
    }

    const lenis = new Lenis({ duration: 1.1 });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
}

if ('requestIdleCallback' in window) {
    window.requestIdleCallback(startSmoothScroll);
} else {
    setTimeout(startSmoothScroll, 150);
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
