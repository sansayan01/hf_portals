/* --------------------------------------------------------------------------
   HF homepage motion engine — zero-dependency scroll-driven interactions.
   Loaded only on the homepage (imported from src/pages/index.astro).

   Modules:
   1. Scrub text        — words light up as the heading scrolls through view
   2. About chapters    — sticky media badge follows the active copy block
   3. Section rail      — right-edge dot navigation active state
   4. Horizontal pin    — Stories vertical scroll -> horizontal rail (desktop)
   5. CTA scrub         — cinematic background drift
   6. Gallery marquee   — scroll-velocity reactive rows + lightbox trigger
   7. District sync     — map node <-> card highlight + live label
   -------------------------------------------------------------------------- */

const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const clamp = (v: number, min = 0, max = 1) => Math.min(max, Math.max(min, v));

const headerEl = document.getElementById('siteHeader');
const headerHeight = () => (headerEl ? headerEl.getBoundingClientRect().height : 0);

/* ---------- shared scroll scheduler ---------- */
const tasks: Array<() => void> = [];
let ticking = false;

const runTasks = () => {
  ticking = false;
  for (const task of tasks) task();
};

const requestTick = () => {
  if (ticking) return;
  ticking = true;
  requestAnimationFrame(runTasks);
};

window.addEventListener('scroll', requestTick, { passive: true });
window.addEventListener('resize', requestTick);

/* ==========================================================================
   1. Scrub text — wrap words, then light them sequentially with scroll
   ========================================================================== */
function splitIntoScrubWords(root: HTMLElement): HTMLElement[] {
  const words: HTMLElement[] = [];
  const walk = (node: Node) => {
    if (node.nodeType === Node.TEXT_NODE) {
      const text = node.textContent || '';
      if (!text.trim()) return;
      const frag = document.createDocumentFragment();
      text.split(/(\s+)/).forEach((chunk) => {
        if (!chunk) return;
        if (!chunk.trim()) {
          frag.appendChild(document.createTextNode(chunk));
          return;
        }
        const span = document.createElement('span');
        span.className = 'scrub-word';
        span.textContent = chunk;
        frag.appendChild(span);
        words.push(span);
      });
      node.parentNode?.replaceChild(frag, node);
    } else if (node.nodeType === Node.ELEMENT_NODE) {
      const el = node as HTMLElement;
      if (el.tagName === 'BR') return;
      Array.from(el.childNodes).forEach(walk);
    }
  };
  Array.from(root.childNodes).forEach(walk);
  return words;
}

function initScrubText() {
  const els = Array.from(document.querySelectorAll<HTMLElement>('[data-scrub-text]'));
  if (!els.length) return;

  const items = els.map((el) => ({ el, words: splitIntoScrubWords(el), lit: -1 }));

  if (reduce) {
    items.forEach((it) => {
      it.words.forEach((w) => w.classList.add('is-lit'));
      it.lit = it.words.length;
    });
    return;
  }

  const update = () => {
    const vh = window.innerHeight;
    const startY = vh * 0.86;
    const endY = vh * 0.38;
    for (const it of items) {
      const n = it.words.length;
      if (!n) continue;
      const r = it.el.getBoundingClientRect();
      if (r.bottom < -80 || r.top > vh + 80) continue;
      const span = Math.max(1, startY - endY + r.height);
      const p = clamp((startY - r.top) / span);
      const lit = Math.round(p * n);
      if (lit === it.lit) continue;
      if (lit > it.lit) {
        for (let i = Math.max(0, it.lit); i < lit; i++) it.words[i]?.classList.add('is-lit');
      } else {
        for (let i = lit; i < it.lit; i++) it.words[i]?.classList.remove('is-lit');
      }
      it.lit = lit;
    }
  };

  tasks.push(update);
}

/* ==========================================================================
   2. About chapters — highlight active copy block + sticky media badge
   ========================================================================== */
function initAboutSteps() {
  const about = document.querySelector<HTMLElement>('[data-about]');
  if (!about) return;
  const steps = Array.from(about.querySelectorAll<HTMLElement>('[data-about-step]'));
  if (!steps.length) return;

  const badge = about.querySelector<HTMLElement>('[data-about-chapter]');
  const numEl = about.querySelector<HTMLElement>('[data-about-num]');
  const labelEl = about.querySelector<HTMLElement>('[data-about-label]');

  let current = -1;

  const setCurrent = (i: number) => {
    if (i === current) return;
    current = i;
    steps.forEach((s, j) => s.classList.toggle('is-current', j === i));
    const s = steps[i];
    if (!s) return;
    if (numEl) numEl.textContent = s.dataset.aboutNum || '';
    if (labelEl) labelEl.textContent = s.dataset.aboutLabel || '';
    if (badge && !reduce) {
      badge.classList.remove('is-pop');
      void badge.offsetWidth;
      badge.classList.add('is-pop');
    }
  };

  setCurrent(0);

  const update = () => {
    const vh = window.innerHeight;
    const center = vh * 0.5;
    let best = -1;
    let bestD = Infinity;
    steps.forEach((s, i) => {
      const r = s.getBoundingClientRect();
      if (r.bottom < 0 || r.top > vh) return;
      const d = Math.abs(r.top + r.height / 2 - center);
      if (d < bestD) {
        bestD = d;
        best = i;
      }
    });
    if (best >= 0) setCurrent(best);
  };

  tasks.push(update);
}

/* ==========================================================================
   3. Section rail — right-edge dot nav active state
   ========================================================================== */
function initSectionRail() {
  const rail = document.querySelector<HTMLElement>('[data-sec-rail]');
  if (!rail) return;
  const links = Array.from(rail.querySelectorAll<HTMLAnchorElement>('[data-rail-link]'));

  const entries: Array<{ link: HTMLAnchorElement; el: HTMLElement; id: string }> = [];
  for (const link of links) {
    const id = link.dataset.railLink || '';
    const el = document.getElementById(id);
    if (el) entries.push({ link, el, id });
  }
  if (!entries.length) return;

  let current = '';
  const setActive = (id: string) => {
    if (id === current) return;
    current = id;
    links.forEach((a) => {
      const on = a.dataset.railLink === id;
      a.classList.toggle('is-active', on);
      if (on) a.setAttribute('aria-current', 'location');
      else a.removeAttribute('aria-current');
    });
  };

  const update = () => {
    const vh = window.innerHeight;
    const probe = vh * 0.42;
    let best = entries[0]!;
    for (const entry of entries) {
      const r = entry.el.getBoundingClientRect();
      if (r.top <= probe) best = entry;
      else break;
    }
    if (window.scrollY + vh >= document.documentElement.scrollHeight - 4) {
      best = entries[entries.length - 1]!;
    }
    setActive(best.id);
  };

  tasks.push(update);
}

/* ==========================================================================
   4. Horizontal pin — Stories rail driven by vertical scroll (desktop only)
   ========================================================================== */
function initHorizontalPin() {
  const section = document.querySelector<HTMLElement>('[data-hpin]');
  if (!section) return;
  const wrap = section.querySelector<HTMLElement>('[data-hpin-wrap]');
  const pin = section.querySelector<HTMLElement>('[data-hpin-stage]');
  const track = section.querySelector<HTMLElement>('[data-hpin-track]');
  if (!wrap || !pin || !track) return;

  const cards = Array.from(section.querySelectorAll<HTMLElement>('[data-st-card]'));
  const dots = Array.from(section.querySelectorAll<HTMLElement>('[data-st-dot]'));
  const mq = window.matchMedia('(min-width: 961px) and (prefers-reduced-motion: no-preference)');

  let active = false;
  let distance = 0;
  let cardCenters: number[] = [];
  let activeDot = -1;

  const resetInline = () => {
    wrap.style.removeProperty('height');
    section.style.removeProperty('--hp');
    section.style.removeProperty('--hp-dist');
    cards.forEach((c) => {
      c.style.removeProperty('--rot');
      c.style.removeProperty('--dim');
    });
    dots.forEach((d) => d.classList.remove('is-active'));
    activeDot = -1;
    active = false;
  };

  const disable = () => {
    resetInline();
    section.classList.remove('is-hpinned');
  };

  const update = () => {
    if (!active) return;
    const hh = headerHeight();
    const r = wrap.getBoundingClientRect();
    const p = clamp((hh - r.top) / distance);
    section.style.setProperty('--hp', p.toFixed(4));

    const vw = window.innerWidth;
    const x = p * distance;
    let best = 0;
    let bestOff = Infinity;

    cards.forEach((card, i) => {
      const center = (cardCenters[i] ?? 0) - x;
      const off = (center - vw / 2) / vw;
      const c = clamp(off * 1.6, -1, 1);
      card.style.setProperty('--rot', c.toFixed(3));
      card.style.setProperty('--dim', Math.min(0.85, Math.abs(c)).toFixed(3));
      if (Math.abs(off) < bestOff) {
        bestOff = Math.abs(off);
        best = i;
      }
    });

    if (best !== activeDot) {
      activeDot = best;
      dots.forEach((d, i) => d.classList.toggle('is-active', i === best));
    }
  };

  const measure = () => {
    if (!active) return;

    // Measure with progress at zero so every card sits at its layout position.
    section.style.setProperty('--hp', '0');
    distance = Math.max(0, Math.ceil(track.getBoundingClientRect().width - window.innerWidth + 24));
    if (distance < 80) {
      disable();
      return;
    }
    section.style.setProperty('--hp-dist', `${distance}px`);

    cardCenters = cards.map((card) => {
      const r = card.getBoundingClientRect();
      return r.left + r.width / 2;
    });

    const pinH = pin.offsetHeight || Math.max(0, window.innerHeight - headerHeight());
    wrap.style.height = `${pinH + distance}px`;
    update();
  };

  const enable = () => {
    if (active) return;
    active = true;
    section.classList.add('is-hpinned');
    measure();
  };

  const sync = () => {
    if (mq.matches) enable();
    else disable();
  };

  window.addEventListener('resize', () => {
    if (active) measure();
  });
  window.addEventListener('load', () => {
    if (active) measure();
  });
  if (typeof mq.addEventListener === 'function') mq.addEventListener('change', sync);

  tasks.push(update);
  sync();
}

/* ==========================================================================
   5. CTA scrub — slow background drift (CSS consumes --cta-p)
   ========================================================================== */
function initCtaScrub() {
  const cta = document.querySelector<HTMLElement>('[data-cta]');
  if (!cta || reduce) return;

  const update = () => {
    const vh = window.innerHeight;
    const r = cta.getBoundingClientRect();
    if (r.bottom < 0 || r.top > vh) return;
    const p = clamp((vh - r.top) / (vh + r.height));
    cta.style.setProperty('--cta-p', p.toFixed(4));
  };

  tasks.push(update);
}

/* ==========================================================================
   6. Gallery — scroll-velocity reactive marquee + homepage lightbox trigger
   ========================================================================== */
function initGalleryMarquee() {
  const section = document.querySelector<HTMLElement>('[data-gallery]');
  if (!section) return;

  // Click any marquee photo -> open the existing hero photo lightbox at that photo.
  section.addEventListener('click', (e) => {
    const item = (e.target as HTMLElement).closest<HTMLElement>('.gm-item');
    if (!item) return;
    const heroEl = document.querySelector<HTMLElement>('[data-hero]');
    if (!heroEl) return;
    const idx = Number(item.dataset.galleryIndex ?? 0);
    e.preventDefault();
    heroEl.dispatchEvent(
      new CustomEvent('hf:open-gallery', { detail: { index: Number.isFinite(idx) ? idx : 0 } })
    );
  });

  if (reduce) return;

  const tracks = Array.from(section.querySelectorAll<HTMLElement>('[data-gm-track]'));
  if (!tracks.length) return;

  section.classList.add('is-marquee-js');

  type TrackState = {
    el: HTMLElement;
    row: HTMLElement;
    dir: number; // -1 = leftwards (normal), +1 = rightwards (reverse)
    dur: number;
    speed: number; // px per second
    pos: number;
    groupW: number;
    paused: boolean;
  };

  const states: TrackState[] = tracks.map((el) => {
    const row = el.closest<HTMLElement>('[data-gm-row]') ?? section;
    const dir = el.classList.contains('gm-track--rev') ? 1 : -1;
    const dur = parseFloat(el.style.getPropertyValue('--dur')) || 64;
    return { el, row, dir, dur, speed: 0, pos: 0, groupW: 0, paused: false };
  });

  const measure = () => {
    for (const st of states) {
      const group = st.el.querySelector<HTMLElement>('.gm-group');
      st.groupW = group ? group.offsetWidth : 0;
      st.speed = st.groupW > 0 ? st.groupW / st.dur : 0;
    }
  };

  for (const st of states) {
    st.row.addEventListener('pointerenter', () => {
      st.paused = true;
    });
    st.row.addEventListener('pointerleave', () => {
      st.paused = false;
    });
    st.row.addEventListener('pointerdown', () => {
      st.paused = true;
    });
    st.row.addEventListener('pointerup', () => {
      st.paused = false;
    });
    st.row.addEventListener('pointercancel', () => {
      st.paused = false;
    });
  }

  /* Scroll velocity: faster scrolling briefly accelerates the rows */
  let targetVel = 0;
  let vel = 0;
  let lastY = window.scrollY;
  let lastT = performance.now();
  window.addEventListener(
    'scroll',
    () => {
      const now = performance.now();
      const y = window.scrollY;
      const dt = Math.max(8, now - lastT);
      targetVel = (y - lastY) / dt;
      lastY = y;
      lastT = now;
    },
    { passive: true }
  );

  let inView = true;
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(
      (entries) => {
        inView = entries[0]?.isIntersecting ?? true;
      },
      { rootMargin: '140px 0px' }
    );
    io.observe(section);
  }

  let lastFrame = performance.now();
  const frame = (now: number) => {
    requestAnimationFrame(frame);
    const dt = Math.min(48, Math.max(0, now - lastFrame));
    lastFrame = now;

    targetVel *= 0.9;
    vel += (targetVel - vel) * 0.12;
    if (!inView || document.hidden) return;

    const boost = 1 + Math.min(2.4, Math.abs(vel) * 0.5);
    for (const st of states) {
      if (st.paused || st.groupW <= 0) continue;
      st.pos += st.speed * boost * (dt / 1000);
      if (st.pos >= st.groupW) st.pos %= st.groupW;
      const x = st.dir === -1 ? -st.pos : -st.groupW + st.pos;
      st.el.style.transform = `translate3d(${x.toFixed(2)}px, 0, 0)`;
    }
  };

  measure();
  window.addEventListener('resize', measure);
  window.addEventListener('load', measure);
  requestAnimationFrame(frame);
}

/* ==========================================================================
   7. District map <-> card hover / focus sync + live label
   ========================================================================== */
function initDistricts() {
  const root = document.querySelector<HTMLElement>('[data-districts]');
  if (!root) return;

  const cards = Array.from(root.querySelectorAll<HTMLElement>('[data-dh-card]'));
  const nodes = Array.from(root.querySelectorAll<HTMLElement>('[data-dh-node]'));
  const live = root.querySelector<HTMLElement>('[data-dh-live]');
  if (!cards.length || !nodes.length) return;

  const defaultLive = live?.textContent ?? '';

  const setHot = (slug: string | null) => {
    cards.forEach((c) => c.classList.toggle('is-hot', c.dataset.dhCard === slug));
    nodes.forEach((n) => n.classList.toggle('is-hot', n.dataset.dhNode === slug));

    if (!live) return;
    live.classList.toggle('is-live', !!slug);
    if (!slug) {
      live.textContent = defaultLive;
      return;
    }
    const card = cards.find((c) => c.dataset.dhCard === slug);
    if (!card) return;
    const name = card.querySelector('h3')?.textContent?.trim() ?? '';
    const blocks = card.querySelector('[data-dh-blocks]')?.textContent?.trim();
    const tag = card.querySelector('.dh-tag')?.textContent?.trim();
    live.textContent = blocks ? `${name} · ${blocks} blocks` : `${name} · ${tag ?? ''}`;
  };

  const bind = (el: HTMLElement, slug: string) => {
    if (!slug) return;
    const on = () => setHot(slug);
    const off = () => setHot(null);
    el.addEventListener('pointerenter', on);
    el.addEventListener('pointerleave', off);
    el.addEventListener('focus', on);
    el.addEventListener('blur', off);
  };

  cards.forEach((c) => bind(c, c.dataset.dhCard ?? ''));
  nodes.forEach((n) => bind(n, n.dataset.dhNode ?? ''));
}

/* ==========================================================================
   8. Ticker — subtle skew that reacts to scroll velocity
   ========================================================================== */
function initTicker() {
  const tickers = Array.from(document.querySelectorAll<HTMLElement>('[data-ticker]'));
  if (!tickers.length || reduce) return;

  let targetVel = 0;
  let vel = 0;
  let lastY = window.scrollY;
  let lastT = performance.now();
  window.addEventListener(
    'scroll',
    () => {
      const now = performance.now();
      const dt = Math.max(8, now - lastT);
      targetVel = clamp((window.scrollY - lastY) / dt, -3, 3);
      lastY = window.scrollY;
      lastT = now;
    },
    { passive: true }
  );

  let lastFrame = performance.now();
  const frame = (now: number) => {
    requestAnimationFrame(frame);
    const dt = Math.min(48, now - lastFrame);
    lastFrame = now;
    if (document.hidden) return;
    targetVel *= Math.pow(0.0015, dt / 1000); // decay ~ per-second
    vel += (targetVel - vel) * (1 - Math.pow(0.001, dt / 1000));
    const skew = clamp(-vel * 0.9, -2.2, 2.2);
    for (const t of tickers) t.style.setProperty('--tv', skew.toFixed(3));
  };
  requestAnimationFrame(frame);
}

/* ---------- boot ---------- */
initScrubText();
initAboutSteps();
initSectionRail();
initHorizontalPin();
initCtaScrub();
initGalleryMarquee();
initDistricts();
initTicker();

requestTick();
