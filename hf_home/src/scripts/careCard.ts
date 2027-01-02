/**
 * Shared "HF Care Passport" card renderer.
 *
 * Used at build time by CareUnitCard.astro and at runtime by the live
 * refresh scripts on the homepage & directory page — one markup source
 * so cards never drift apart.
 */

import { careInitials, careUnitSlug, type CareDoctor, type CareUnit } from '../data/careTypes';

export interface CareCardOptions {
  href: string;
  /** Flagship (2-column bento) treatment on the homepage. */
  flagship?: boolean;
  delayMs?: number;
  variant?: 'home' | 'directory';
}

const ICONS: Record<string, string> = {
  pin: '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
  arrow: '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
  phone:
    '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
  cross:
    '<path d="M10 3h4a1 1 0 0 1 1 1v5h5a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-5v5a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1v-5H4a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h5V4a1 1 0 0 1 1-1z"/>',
};

function svg(name: string, size = 14): string {
  return (
    `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" ` +
    `stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${ICONS[name] || ''}</svg>`
  );
}

export function escapeHtml(value: unknown): string {
  return String(value == null ? '' : value).replace(/[&<>"']/g, (c) => {
    switch (c) {
      case '&': return '&amp;';
      case '<': return '&lt;';
      case '>': return '&gt;';
      case '"': return '&quot;';
      default: return '&#39;';
    }
  });
}

/** Resolve the best available link for a unit (SEO page when built, hash otherwise). */
export function resolveCareHref(u: CareUnit, seoSlugs: string[]): string {
  const slug = careUnitSlug(u);
  return seoSlugs.includes(slug)
    ? `/care-network/${encodeURIComponent(slug)}/`
    : `/care-network/#unit/${encodeURIComponent(slug)}`;
}

function doctorStack(docs: CareDoctor[]): string {
  if (!docs.length) return '';
  const avatars = docs
    .slice(0, 3)
    .map((d) =>
      d.photo
        ? `<img class="cnp-doc-av cnp-doc-av--img" src="${escapeHtml(d.photo)}" alt="" loading="lazy">`
        : `<span class="cnp-doc-av">${escapeHtml(careInitials(d.name))}</span>`,
    )
    .join('');
  const names = docs.slice(0, 2).map((d) => d.name).join(', ');
  const more = docs.length > 2 ? ` +${docs.length - 2} more` : '';
  return (
    `<div class="cnp-docs">` +
    `<span class="cnp-doc-stack">${avatars}</span>` +
    `<span class="cnp-doc-text">${escapeHtml(names)}${escapeHtml(more)}</span>` +
    `</div>`
  );
}

export function carePassportCardHtml(u: CareUnit, opts: CareCardOptions): string {
  const docs = Array.isArray(u.doctors) ? u.doctors.filter((d) => d && d.name) : [];
  const specialties = Array.isArray(u.specialties) ? u.specialties.filter(Boolean) : [];
  const facilities = Array.isArray(u.facilities) ? u.facilities.filter(Boolean) : [];
  const docCount = docs.length || u.doctorsCount || 0;
  const monogram = careInitials(u.name || 'HF');
  const location = [u.area, u.district].filter(Boolean).join(' · ') || 'West Bengal';
  const benefit = u.benefits || u.concession || 'Priority admission · OT assistance · Member concession';
  const serial = u.id ? `No. HF-CN-${String(u.id).padStart(4, '0')}` : 'WEST BENGAL · INDIA';
  const typeLabel = u.typeLabel || 'Care Unit';

  let tagsHtml = '';
  if (specialties.length) {
    const extra = specialties.length > 3 ? `<span class="cnp-tag cnp-tag--more">+${specialties.length - 3}</span>` : '';
    tagsHtml = specialties.slice(0, 3).map((t) => `<span class="cnp-tag">${escapeHtml(t)}</span>`).join('') + extra;
  } else if (facilities.length) {
    const extra = facilities.length > 3 ? `<span class="cnp-tag cnp-tag--more">+${facilities.length - 3}</span>` : '';
    tagsHtml = facilities.slice(0, 3).map((t) => `<span class="cnp-tag">${escapeHtml(t)}</span>`).join('') + extra;
  } else if (u.isEmergency24x7) {
    tagsHtml = `<span class="cnp-tag">24×7 Emergency</span>`;
  }

  const cover = u.image
    ? `<img class="cnp-cover-img" src="${escapeHtml(u.image)}" alt="${escapeHtml(u.name)} photo" width="640" height="320" loading="lazy">`
    : `<span class="cnp-cover-pattern" aria-hidden="true"></span><span class="cnp-mono" aria-hidden="true">${escapeHtml(monogram)}</span>`;

  const medallion = u.logo
    ? `<img class="cnp-medallion cnp-medallion--logo" src="${escapeHtml(u.logo)}" alt="" loading="lazy">`
    : `<span class="cnp-medallion cnp-medallion--icon" aria-hidden="true">${svg('cross', 20)}</span>`;

  const call = u.showPhone && u.phone
    ? `<span class="cnp-call" aria-hidden="true">${svg('phone', 13)}</span>`
    : `<span class="cnp-foot-tag">HF Network</span>`;

  const searchText = [
    u.name,
    u.area || '',
    u.district || '',
    u.typeLabel || '',
    specialties.join(' '),
    facilities.join(' '),
    docs.map((d) => `${d.name} ${d.specialty || ''}`).join(' '),
  ]
    .join(' ')
    .toLowerCase();

  const classes = ['cnp-card'];
  if (opts.flagship) classes.push('cnp-card--flagship');
  if (opts.variant === 'directory') classes.push('cnp-card--dir');

  return (
    `<a href="${escapeHtml(opts.href)}" class="${classes.join(' ')}" ` +
    `style="--d:${Number(opts.delayMs || 0)}ms" ` +
    `data-care-unit="${escapeHtml(JSON.stringify(u))}" data-care-unit-trigger ` +
    `data-name="${escapeHtml(searchText)}" data-district="${escapeHtml((u.district || '').toLowerCase())}">` +
    `<span class="cnp-frame" aria-hidden="true"></span>` +
    `<span class="cnp-sheen" aria-hidden="true"></span>` +
    `<div class="cnp-cover">` +
    cover +
    `<span class="cnp-cover-shade" aria-hidden="true"></span>` +
    `<span class="cnp-type">${escapeHtml(typeLabel)}</span>` +
    `<span class="cnp-seal">✦ HF EMPANELLED</span>` +
    `<span class="cnp-serial">${escapeHtml(serial)}</span>` +
    `</div>` +
    medallion +
    `<div class="cnp-body">` +
    `<span class="cnp-loc">${svg('pin', 12)} ${escapeHtml(location)}</span>` +
    `<h3 class="cnp-name">${escapeHtml(u.name || 'Care Unit')}</h3>` +
    `<div class="cnp-divider" aria-hidden="true"><span></span><i>◆</i><span></span></div>` +
    `<div class="cnp-priv"><small>MEMBER PRIVILEGE</small><p>${escapeHtml(benefit)}</p></div>` +
    `<div class="cnp-facts">` +
    `<div><small>Doctors</small><strong>${docCount > 0 ? docCount : '—'}</strong></div>` +
    `<div><small>Specialties</small><strong>${specialties.length > 0 ? specialties.length : '—'}</strong></div>` +
    `<div><small>Access</small><strong>${u.isEmergency24x7 ? '24×7' : 'OPD'}</strong></div>` +
    `</div>` +
    doctorStack(docs) +
    (tagsHtml ? `<div class="cnp-tags">${tagsHtml}</div>` : '') +
    `<span class="cnp-spacer" aria-hidden="true"></span>` +
    `<div class="cnp-foot">` +
    `<span class="cnp-foot-cta">Open care dossier ${svg('arrow', 13)}</span>` +
    call +
    `</div>` +
    `</div>` +
    `</a>`
  );
}

export type JoinMode = 'single' | 'wide' | null;

/**
 * Homepage bento join-card strategy for N showcased units (flagship takes
 * 2 of the 3 columns). Keeps the grid visually complete for any count.
 */
export function homeBentoJoinMode(count: number): JoinMode {
  if (count === 1) return 'single';
  if (count === 3) return 'wide';
  if (count === 4) return 'single';
  return null;
}

export function careJoinCardHtml(mode: 'single' | 'wide' = 'single'): string {
  return (
    `<a href="/care-network#partner" class="cnp-join${mode === 'wide' ? ' cnp-join--wide' : ''}">` +
    `<span class="cnp-join-icon" aria-hidden="true">${svg('cross', 20)}</span>` +
    `<div class="cnp-join-copy">` +
    `<h4>More hospitals joining soon</h4>` +
    `<p>Run a hospital or nursing home? Join the HF Care Network and serve HF members in your district.</p>` +
    `</div>` +
    `<span class="cnp-join-link">Empanel your hospital ${svg('arrow', 14)}</span>` +
    `</a>`
  );
}
