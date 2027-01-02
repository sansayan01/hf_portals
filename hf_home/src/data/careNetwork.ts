
/**
 * HF Care Network — empanelled hospitals, nursing homes & care units.
 *
 * Managed from the dashboard admin panel (CareNetworkController).
 * The website fetches the live directory at build time from the
 * dashboard public API and falls back to a small curated snapshot
 * when the API is unreachable, so the section never renders blank.
 */

export type CareUnitType = 'hospital' | 'nursing_home' | 'diagnostic' | 'pharmacy';

export interface CareUnit {
  id?: number | string;
  name: string;
  type: CareUnitType;
  typeLabel: string;
  district: string | null;
  area: string | null;
  address: string | null;
  phone: string | null;
  phoneAlt: string | null;
  showPhone: boolean;
  image: string | null;
  description: string | null;
  benefits: string | null;
  featured: boolean;
}

/* Fallback snapshot — shown only if the dashboard API is unreachable
   at build time. Replace with the live feed once units are added in
   the dashboard panel. */
const FALLBACK_UNITS: CareUnit[] = [
  {
    name: 'HF Care Network Hospitals',
    type: 'hospital',
    typeLabel: 'Hospital',
    district: 'Kolkata',
    area: 'Dumdum',
    address: 'Nagerbazar, Dumdum, Kolkata 700028',
    phone: '+91 97355 63157',
    phoneAlt: null,
    showPhone: true,
    image: null,
    description:
      'Our empanelled hospital & nursing-home network is being onboarded. HF Premium Members will receive priority admission, OT assistance and special care at every care-network unit.',
    benefits: 'Priority admission · OT assistance · Member concession',
    featured: true,
  },
];

export const CARE_NETWORK_API_URL = 'https://dashboard.hforg.in/api/public/care-network';

interface ApiCareUnit {
  id: number;
  name: string;
  type: CareUnitType;
  typeLabel: string;
  district: string | null;
  area: string | null;
  address: string | null;
  phone: string | null;
  phoneAlt: string | null;
  showPhone: boolean;
  image: string | null;
  description: string | null;
  benefits: string | null;
  featured: boolean;
}

function toCareUnit(u: ApiCareUnit): CareUnit {
  return {
    id: u.id,
    name: String(u.name ?? '').trim(),
    type: u.type,
    typeLabel: u.typeLabel || 'Care Unit',
    district: u.district,
    area: u.area,
    address: u.address,
    phone: u.phone,
    phoneAlt: u.phoneAlt,
    showPhone: !!u.showPhone,
    image: u.image,
    description: u.description,
    benefits: u.benefits,
    featured: !!u.featured,
  };
}

async function loadCareNetwork(): Promise<{ units: CareUnit[]; districts: string[]; isLive: boolean }> {
  try {
    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 8000);
    const res = await fetch(CARE_NETWORK_API_URL, { signal: ctrl.signal });
    clearTimeout(timer);
    if (!res.ok) throw new Error(`Care network API ${res.status}`);

    const data = (await res.json()) as { units?: ApiCareUnit[]; districts?: string[] };
    const units = (Array.isArray(data.units) ? data.units : [])
      .map(toCareUnit)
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

/** Public empanelment form endpoint (creates a lead in the dashboard inbox). */
export const CARE_NETWORK_LEAD_API_URL = 'https://dashboard.hforg.in/api/public/care-network/lead';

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
