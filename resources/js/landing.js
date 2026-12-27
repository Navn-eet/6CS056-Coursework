// Home page only. Squircle outline, ticker, dashboard scaling and FLIP,
// features, and the 3D keychain scene (three and rapier load after first paint).

import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

(function () {
  const pathEl = document.getElementById('squircle-path');
  if (!pathEl) return;
  const n = 4.2;
  const steps = 160;
  const pts = [];
  for (let i = 0; i <= steps; i++) {
    const a = (i / steps) * Math.PI * 2;
    const ca = Math.cos(a);
    const sa = Math.sin(a);
    const x = 0.5 + 0.5 * Math.sign(ca) * Math.pow(Math.abs(ca), 2 / n);
    const y = 0.5 + 0.5 * Math.sign(sa) * Math.pow(Math.abs(sa), 2 / n);
    pts.push(`${i === 0 ? 'M' : 'L'} ${x.toFixed(4)} ${y.toFixed(4)}`);
  }
  pts.push('Z');
  pathEl.setAttribute('d', pts.join(' '));
})();

(function () {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  // MacBook Pro live V5 dashboard scaling & 6-feature interactive animation
  const macScreen = document.getElementById('macbook-screen');
  const macIframe = document.getElementById('macbook-iframe');
  const macFocusText = document.getElementById('macbook-focus-text');
  const featureItems = Array.from(document.querySelectorAll('.feature-item'));

  function scaleMacIframe() {
    if (!macScreen || !macIframe) return;
    const w = macScreen.clientWidth;
    const h = macScreen.clientHeight;
    if (w > 0 && h > 0) {
      const sx = w / 1280;
      const sy = h / 824;
      const s = Math.max(sx, sy);
      macIframe.style.transform = `scale(${s.toFixed(4)})`;
    }
  }
  scaleMacIframe();
  window.addEventListener('resize', scaleMacIframe);

  if (macIframe) {
    const syncIframeTheme = () => {
      try {
        const isDark = document.documentElement.classList.contains('dark');
        macIframe.contentDocument?.documentElement?.classList.toggle('dark', isDark);
      } catch (_) {}
    };
    macIframe.addEventListener('load', syncIframeTheme);
    new MutationObserver(syncIframeTheme).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
  }

  function setActiveFeature(idx) {
    featureItems.forEach((el, i) => {
      el.classList.toggle('is-active', i === idx);
      el.setAttribute('aria-pressed', String(i === idx));
    });
    const target = featureItems[idx];
    if (target && macFocusText) {
      macFocusText.textContent = target.dataset.focus || '';
    }
  }

  if (featureItems.length) {
    featureItems.forEach((el, idx) => {
      el.addEventListener('click', () => {
        setActiveFeature(idx);
      });
      el.addEventListener('mouseenter', () => setActiveFeature(idx));
      if (el.tagName !== 'BUTTON') {
        el.addEventListener('keydown', e => {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            el.click();
          }
        });
      }
    });
  }

  // Ticker clone & drift
  const track = document.getElementById('ticker-track');
  const baseList = document.getElementById('ticker-list');
  const clone = baseList.cloneNode(true);
  clone.removeAttribute('id');
  clone.setAttribute('aria-hidden', 'true');
  track.appendChild(clone);

  const tickerSection = document.getElementById('tickers');
  let tickerVisible = true;
  let tickerPaused = false;
  let tickerX = 0;
  let tickerBoost = 0;
  let lastScrollY = window.scrollY;
  let lastTickerTime = performance.now();

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(entries => {
      tickerVisible = entries[0].isIntersecting;
    }).observe(tickerSection);
  }

  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    tickerBoost += Math.abs(y - lastScrollY) * 2.2;
    lastScrollY = y;
  }, { passive: true });

  function tickTicker(now) {
    const dt = Math.min(0.1, (now - lastTickerTime) / 1000);
    lastTickerTime = now;
    if (!reducedMotion && tickerVisible && !tickerPaused) {
      const w = document.documentElement.clientWidth;
      const mult = w <= 820 ? 2.4 : 1;
      const listW = baseList.offsetWidth;
      if (listW > 0) {
        tickerX -= (70 + tickerBoost) * dt * (w / 1536) * mult;
        if (-tickerX >= listW) tickerX += listW;
        track.style.transform = `translate3d(${tickerX.toFixed(2)}px, 0, 0)`;
      }
      tickerBoost *= Math.pow(0.04, dt);
    }
    requestAnimationFrame(tickTicker);
  }
  if (!reducedMotion) requestAnimationFrame(tickTicker);

  // Ticker pause control. Under reduced motion the ticker never moves, so the control is hidden.
  const tickerPauseBtn = document.getElementById('ticker-pause');
  if (tickerPauseBtn) {
    if (reducedMotion) tickerPauseBtn.hidden = true;
    tickerPauseBtn.addEventListener('click', () => {
      tickerPaused = !tickerPaused;
      tickerPauseBtn.setAttribute('aria-pressed', String(tickerPaused));
      tickerPauseBtn.textContent = tickerPaused ? 'Play ticker' : 'Pause ticker';
    });
  }

  // Scale native 1280x880 V5 Dark-Mode Dashboard inside MacBook Pro screen & clone exact cards 1:1 for FLIP
  (function () {
    const embed = document.getElementById('v5-embed');
    const screenEl = document.getElementById('hero-mac-screen');
    const boxEl = document.getElementById('timeline-box');
    const featHost = document.getElementById('v5-features-host');
    const featScreenEl = document.getElementById('macbook-screen');
    if (!embed || !screenEl) return;

    if (featHost && !featHost.firstElementChild) {
      const featClone = embed.cloneNode(true);
      featClone.querySelectorAll('[id]').forEach(el => el.removeAttribute('id'));
      featClone.querySelectorAll('[aria-controls]').forEach(el => el.removeAttribute('aria-controls'));
      featClone.id = 'v5-embed-features';
      featClone.setAttribute('inert', '');
      featClone.querySelectorAll('[data-dash-card]').forEach(el => el.removeAttribute('data-dash-card'));
      featHost.appendChild(featClone);
    }

    for (let i = 0; i < 5; i++) {
      const orig = embed.querySelector('[data-dash-card="' + i + '"]');
      const host = document.getElementById('tl-clone-' + i);
      if (orig && host && !host.firstElementChild) {
        const clone = orig.cloneNode(true);
        clone.removeAttribute('data-dash-card');
        clone.setAttribute('inert', '');
        clone.style.margin = '0';
        clone.style.width = '100%';
        clone.style.height = '100%';
        host.appendChild(clone);
      }
    }

    // Preview views: the pill tabs switch the static panels. Inactive panels only lose visibility, so their boxes stay measurable.
    const viewTabs = Array.from(embed.querySelectorAll('.v5-pill-tab'));
    const viewRow = document.getElementById('v5-view-row');
    const viewRowTabs = viewRow ? Array.from(viewRow.querySelectorAll('.v5-view-btn')) : [];
    const allViewTabs = viewTabs.concat(viewRowTabs);
    const embedNav = embed.querySelector('.v5-pill-nav');
    function setView(panelId) {
      allViewTabs.forEach(tab => {
        const active = tab.getAttribute('aria-controls') === panelId;
        tab.classList.toggle('is-active', active);
        tab.setAttribute('aria-pressed', String(active));
      });
      embed.querySelectorAll('.v5-panel').forEach(panel => {
        panel.classList.toggle('is-active', panel.id === panelId);
      });
    }
    allViewTabs.forEach(tab => {
      tab.addEventListener('click', () => setView(tab.getAttribute('aria-controls')));
    });

    // Below 24px the scaled pill tabs are too small to tap, so the full-size row outside the preview takes over.
    function syncViewRow(scale) {
      if (!viewRow || !embedNav) return;
      const small = 40 * scale < 24;
      viewRow.hidden = !small;
      if (small) {
        embedNav.setAttribute('inert', '');
        embedNav.setAttribute('aria-hidden', 'true');
      } else {
        embedNav.removeAttribute('inert');
        embedNav.removeAttribute('aria-hidden');
      }
    }

    function syncScale() {
      const w = screenEl.clientWidth;
      const embedScale = w > 0 ? (w / 1280) : 1;
      if (w > 0) embed.style.transform = 'scale(' + embedScale + ')';
      syncViewRow(embedScale);
      if (featHost && featScreenEl) {
        const fw = featScreenEl.clientWidth;
        const featEmbed = document.getElementById('v5-embed-features');
        if (fw > 0 && featEmbed) featEmbed.style.transform = 'scale(' + (fw / 1280) + ')';
      }
      if (boxEl) {
        const boxRect = boxEl.getBoundingClientRect();
        for (let i = 0; i < 5; i++) {
          const card = embed.querySelector('[data-dash-card="' + i + '"]');
          const slot = document.getElementById('tl-slot-' + i);
          const host = document.getElementById('tl-clone-' + i);
          if (card && slot && host) {
            const cr = card.getBoundingClientRect();
            const ow = card.offsetWidth || (cr.width / embedScale);
            const oh = card.offsetHeight || (cr.height / embedScale);
            slot.style.width = cr.width + 'px';
            slot.style.height = cr.height + 'px';
            slot.style.left = (cr.left - boxRect.left) + 'px';
            slot.style.top = (cr.top - boxRect.top) + 'px';
            host.style.width = ow + 'px';
            host.style.height = oh + 'px';
            host.style.transform = 'scale(' + embedScale + ')';
          }
        }
      }
    }
    syncScale();
    window.addEventListener('load', syncScale);
    if (typeof ResizeObserver !== 'undefined') {
      const ro = new ResizeObserver(syncScale);
      ro.observe(screenEl);
      if (featScreenEl) ro.observe(featScreenEl);
    } else {
      window.addEventListener('resize', syncScale);
    }
  })();

  // Dashboard live-sync toggle
  const pauseBtn = document.getElementById('tl-pause');
  const pauseIcon = document.getElementById('tl-pause-icon');
  let tlPaused = false;

  if (pauseBtn && pauseIcon) {
    pauseBtn.addEventListener('click', () => {
      tlPaused = !tlPaused;
      pauseBtn.setAttribute('aria-pressed', String(tlPaused));
      pauseBtn.setAttribute('aria-label', tlPaused ? 'Resume live sync' : 'Pause live sync');
      if (tlPaused) {
        pauseIcon.innerHTML = '<polygon points="1,0 11,6 1,12"/>';
      } else {
        pauseIcon.innerHTML = '<rect x="0" y="0" width="3.5" height="12" rx="1"/><rect x="7.5" y="0" width="3.5" height="12" rx="1"/>';
      }
    });
  }

  {
    // Dashboard <-> Statement FLIP
    const blocks = [0, 1, 2, 3, 4].map(i => document.getElementById('tl-block-' + i));
    const tlSlots = [0, 1, 2, 3, 4].map(i => document.getElementById('tl-slot-' + i));
    const inSlots = [0, 1, 2, 3, 4].map(i => document.getElementById('in-slot-' + i));
    const statementEl = document.getElementById('statement');
    const timelineBox = document.getElementById('timeline-box');

    let inSentence = false;
    let flipTl = null;
    let prevFlipScroll = window.scrollY;
    let lastWidth = document.documentElement.clientWidth;

    function getTargetTransform(i) {
      const sRect = inSlots[i].getBoundingClientRect();
      const tRect = tlSlots[i].getBoundingClientRect();
      if (!tRect.width || !tRect.height) return { x: 0, y: 0, scale: 1 };
      const scale = Math.min(sRect.width / tRect.width, sRect.height / tRect.height);
      return {
        scale,
        x: sRect.left - tRect.left + (sRect.width - tRect.width) / 2,
        y: sRect.top - tRect.top + (sRect.height - tRect.height) / 2
      };
    }

    function snapBlocks() {
      if (flipTl) flipTl.kill();
      if (timelineBox) timelineBox.classList.toggle('is-flying', inSentence);
      blocks.forEach((b, i) => {
        if (inSentence) {
          const t = getTargetTransform(i);
          gsap.set(b, { x: t.x, y: t.y, scale: t.scale, rotation: 0 });
        } else {
          gsap.set(b, { x: 0, y: 0, scale: 1, rotation: 0 });
        }
      });
    }

    function flyTo(toSentence) {
      if (inSentence === toSentence) return;
      inSentence = toSentence;

      if (reducedMotion) {
        snapBlocks();
        return;
      }

      if (timelineBox) timelineBox.classList.add('is-flying');

      if (flipTl) flipTl.kill();
      flipTl = gsap.timeline({
        onComplete: () => {
          if (!inSentence && timelineBox) {
            timelineBox.classList.remove('is-flying');
          }
        }
      });

      blocks.forEach((b, i) => {
        const delay = i * (toSentence ? 0.1 : 0.05);
        const target = toSentence ? getTargetTransform(i) : { x: 0, y: 0, scale: 1 };
        const wobble = (Math.random() * 30 - 15);

        flipTl.to(b, {
          x: target.x,
          y: target.y,
          scale: target.scale,
          duration: 1.5,
          ease: 'power2.inOut'
        }, delay);

        flipTl.to(b, {
          rotation: wobble,
          duration: 0.75,
          ease: 'power2.in'
        }, delay);

        flipTl.to(b, {
          rotation: 0,
          duration: 0.75,
          ease: 'power2.out'
        }, delay + 0.75);
      });
    }

    function checkFlipAndReveal() {
      const vh = window.innerHeight;
      const curY = window.scrollY;
      const down = curY > prevFlipScroll;
      const up = curY < prevFlipScroll;
      prevFlipScroll = curY;

      const stRect = statementEl.getBoundingClientRect();
      const stOnScreen = stRect.top < vh && stRect.bottom > 0;
      if (stOnScreen && down && !inSentence) {
        flyTo(true);
      } else if (up && inSentence && (stOnScreen || stRect.top >= vh)) {
        flyTo(false);
      }
    }

    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(snapBlocks);
    } else {
      snapBlocks();
    }

    window.addEventListener('resize', () => {
      const w = document.documentElement.clientWidth;
      if (w !== lastWidth) {
        lastWidth = w;
        snapBlocks();
      }
    });

    window.addEventListener('scroll', checkFlipAndReveal, { passive: true });

  }
})();

// Keychain scene: runs in a module worker on an OffscreenCanvas where supported, else on the
// main thread (see hero-worker.js). The worker is built before the canvas is transferred. If
// building it, the transfer, the init message, loading or starting fails, the scene runs on the
// main thread on a fresh canvas. If that fails too, the page stops feeding the scene.
const heroCanvas = document.getElementById('hero-canvas');

async function startKeychain() {
  if (!heroCanvas) return;
  // The live canvas: a transferred canvas cannot be drawn on again, so a fallback replaces it.
  let canvas = heroCanvas;
  // Canvas height above the fitted box (see #hero-canvas in landing.css).
  const headroom = () => parseFloat(getComputedStyle(canvas).getPropertyValue('--hero-canvas-head')) || 0;
  const initState = () => ({
    width: canvas.clientWidth,
    height: canvas.clientHeight,
    head: headroom(),
    dpr: window.devicePixelRatio || 1,
    isDark: document.documentElement.classList.contains('dark'),
    reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches
  });

  // Messages that arrive before the scene exists are held and replayed once it is built.
  const pending = [];
  let handle = msg => pending.push(msg);
  // Everything that feeds the scene, so that it can all be removed if no scene can be built.
  const listeners = new AbortController();
  const { signal } = listeners;
  const observers = [];

  window.addEventListener('pointermove', e => {
    const rect = canvas.getBoundingClientRect();
    const inside = e.clientY >= rect.top && e.clientY <= rect.bottom && rect.width > 0 && rect.height > 0;
    handle({ type: 'pointer', inside, x: e.clientX - rect.left, y: e.clientY - rect.top, w: rect.width, h: rect.height });
  }, { passive: true, signal });

  const themeObserver = new MutationObserver(() => {
    handle({ type: 'theme', isDark: document.documentElement.classList.contains('dark') });
  });
  themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
  observers.push(themeObserver);

  const sendSize = () => handle({ type: 'resize', width: canvas.clientWidth, height: canvas.clientHeight, head: headroom() });
  let sizeObserver = null;
  if (typeof ResizeObserver !== 'undefined') {
    sizeObserver = new ResizeObserver(sendSize);
    sizeObserver.observe(canvas);
    observers.push(sizeObserver);
  } else {
    window.addEventListener('resize', sendSize, { signal });
  }

  let inView = true;
  const sendVisibility = () => handle({ type: 'visibility', visible: inView && !document.hidden });
  if ('IntersectionObserver' in window) {
    const viewObserver = new IntersectionObserver(entries => {
      inView = entries[0].isIntersecting;
      sendVisibility();
    });
    viewObserver.observe(document.getElementById('top'));
    observers.push(viewObserver);
  } else {
    sendVisibility();
  }
  document.addEventListener('visibilitychange', sendVisibility, { signal });

  async function startOnMainThread() {
    const { createScene } = await import('./hero-worker.js');
    const scene = await createScene(canvas, {
      ...initState(),
      frames: {
        request: cb => window.requestAnimationFrame(cb),
        cancel: id => window.cancelAnimationFrame(id)
      }
    });
    handle = msg => scene.handle(msg);
    pending.splice(0).forEach(msg => handle(msg));
    // Size, theme and visibility may have changed, or gone to the failed worker, while the scene was built.
    sendSize();
    handle({ type: 'theme', isDark: document.documentElement.classList.contains('dark') });
    sendVisibility();
  }

  function stopScene() {
    listeners.abort();
    observers.forEach(observer => observer.disconnect());
    handle = () => {};
    pending.length = 0;
  }

  const runOnMainThread = () => startOnMainThread().catch(err => {
    stopScene();
    console.warn('Keychain scene unavailable.', err);
  });

  if (!heroCanvas.transferControlToOffscreen || typeof Worker === 'undefined') {
    await runOnMainThread();
    return;
  }

  let worker = null;
  let fellBack = false;
  function fallBack(reason) {
    if (fellBack) return;
    fellBack = true;
    console.warn('Keychain worker unavailable, drawing on the main thread.', reason);
    if (worker) worker.terminate();
    handle = msg => pending.push(msg);
    const fresh = canvas.cloneNode(false);
    canvas.replaceWith(fresh);
    sizeObserver?.unobserve(canvas);
    canvas = fresh;
    sizeObserver?.observe(canvas);
    runOnMainThread();
  }

  try {
    worker = new Worker(new URL('./hero-worker.js', import.meta.url), { type: 'module' });
    worker.onmessage = ({ data }) => { if (data.type === 'error') fallBack(data.message); };
    worker.onerror = event => { event.preventDefault(); fallBack(event.message || 'load error'); };
    const offscreen = canvas.transferControlToOffscreen();
    worker.postMessage({ type: 'init', canvas: offscreen, ...initState() }, [offscreen]);
    handle = msg => worker.postMessage(msg);
  } catch (err) {
    fallBack(err);
  }
}

// Module scripts run after parsing, so the scene starts as soon as the canvas exists.
startKeychain().catch(err => {
  console.warn('Keychain scene unavailable.', err);
});
