/**
 * HF Care Network — empanelled hospitals, nursing homes & care units.
 *
 * Managed from the dashboard admin panel (CareNetworkController).
 * The website fetches the live directory from the dashboard public API
 * and falls back to a curated snapshot when the API is unreachable,
 * so the section never renders blank.
 */

import {
  CARE_NETWORK_API_URL,
  CARE_NETWORK_LEAD_API_URL,
  careUnitSlug,
  normalizeCareUnit,
  type ApiCareUnit,
  type CareDoctor,
  type CareUnit,
  type CareUnitType,
} from './careTypes';

export {
  CARE_NETWORK_API_URL,
  CARE_NETWORK_LEAD_API_URL,
  careUnitSlug,
  careInitials,
  normalizeCareUnit,
  normalizeDoctor,
  type CareDoctor,
  type CareUnit,
  type CareUnitType,
} from './careTypes';

const FALLBACK_UNITS: CareUnit[] = [
  {
    id: 0,
    slug: 'hf-care-network-hospitals-0',
    name: 'HF Care Network Hospitals',
    type: 'hospital',
    typeLabel: 'Hospital',
    district: 'Kolkata',
    area: 'Dumdum',
    address: 'Nagerbazar, Dumdum, Kolkata 700028',
    phone: '033 4640 6586',
    phoneAlt: null,
    showPhone: true,
    image: null,
    description:
      'Our empanelled hospital & nursing-home network is being onboarded. HF Premium Members receive priority admission, OT assistance and special care at every care-network unit.',
    benefits: 'Priority admission · OT assistance · Member concession',
    concession: 'Special HF member concession as applicable at each unit',
    specialties: ['General Medicine', 'Emergency & Trauma'],
    facilities: ['24×7 Emergency', 'In-house Pharmacy'],
    doctors: [],
    doctorsCount: 0,
    timings: 'Mon–Sat · 10:00 AM – 6:00 PM (HF Office)',
    featured: true,
  },
];

async function loadCareNetwork(): Promise<{ units: CareUnit[]; districts: string[]; isLive: boolean }> {
  try {
    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 8000);
    const res = await fetch(CARE_NETWORK_API_URL + '?cb=' + Date.now(), { signal: ctrl.signal });
    clearTimeout(timer);
    if (!res.ok) throw new Error(`Care network API ${res.status}`);

    const data = (await res.json()) as { units?: ApiCareUnit[]; districts?: string[] };
    const units = (Array.isArray(data.units) ? data.units : [])
      .map(normalizeCareUnit)
      .filter((u) => u.name !== '');

    if (!units.length) {
      return { units: FALLBACK_UNITS, districts: ['Kolkata'], isLive: false };
    }

    const districts = Array.from(new Set(units.map((u) => u.district).filter(Boolean) as string[])).sort();
    return { units, districts, isLive: true };
  } catch {
    return { units: FALLBACK_UNITS, districts: ['Kolkata'], isLive: false };
  }
}

const loaded = await loadCareNetwork();

/** All live care-network units (active only, featured first). */
export const careUnits: CareUnit[] = loaded.units;

/** Featured units for the homepage highlighted section (max 6). */
export const featuredCareUnits: CareUnit[] = loaded.units.filter((u) => u.featured).slice(0, 6);

/** Distinct districts for filter chips. */
export const careDistricts: string[] = loaded.districts;

/** True when data came from the live dashboard feed. */
export const careNetworkIsLive: boolean = loaded.isLive;

export interface CarePartnerLead {
  hospital_name: string;
  contact_person?: string;
  phone: string;
  email?: string;
  type: CareUnitType;
  district?: string;
  area?: string;
  message?: string;
}

/**
 * Submit a "Become a Care Partner" application.
 * Uses form-urlencoded so no CORS preflight is needed.
 */
export async function submitCarePartnerLead(lead: CarePartnerLead): Promise<{ ok: boolean; message: string }> {
  const res = await fetch(CARE_NETWORK_LEAD_API_URL, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
      Accept: 'application/json',
    },
    body: new URLSearchParams(
      Object.entries(lead).filter(([, v]) => v !== undefined && v !== '') as Record<string, string>,
    ).toString(),
  });
  const data = (await res.json().catch(() => ({}))) as { ok?: boolean; message?: string; errors?: Record<string, string[]> };
  if (!res.ok || !data.ok) {
    const firstError = data.errors ? Object.values(data.errors).flat()[0] : null;
    throw new Error(firstError || data.message || 'Could not submit your request. Please try again.');
  }
  return { ok: true, message: data.message || 'Thank you! Our team will contact you shortly.' };
}
