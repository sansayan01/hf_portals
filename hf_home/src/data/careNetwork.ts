
/**
 * HF Care Network — empanelled hospitals, nursing homes & care units.
 *
 * Managed from the dashboard admin panel (CareNetworkController).
 * The website fetches the live directory from the dashboard public API
 * and falls back to a curated snapshot when the API is unreachable,
 * so the section never renders blank.
 */

export type CareUnitType = 'hospital' | 'nursing_home' | 'diagnostic' | 'pharmacy';

export interface CareUnit {
  id?: number | string;
  slug?: string;
  name: string;
  type: CareUnitType;
  typeLabel: string;
  district: string | null;
  area: string | null;
  address: string | null;
  phone: string | null;
  phoneAlt: string | null;
  whatsapp?: string | null;
  showPhone: boolean;
  image: string | null;
  logo?: string | null;
  description: string | null;
  benefits: string | null;
  concession?: string | null;
  specialties?: string[];
  facilities?: string[];
  timings?: string | null;
  isEmergency24x7?: boolean;
  website?: string | null;
  mapsUrl?: string | null;
  latitude?: number | null;
  longitude?: number | null;
  empanelledSince?: string | null;
  featured: boolean;
}

/** Deterministic slug for links & deep links — matches the dashboard API slug. */
export function careUnitSlug(u: Pick<CareUnit, 'name' | 'id' | 'slug'>): string {
  if (u.slug) return u.slug;
  const base = (u.name || 'care-unit')
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '') || 'care-unit';
  return `${base}-${u.id ?? 0}`;
}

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
    timings: 'Mon–Sat · 10:00 AM – 6:00 PM (HF Office)',
    featured: true,
  },
];

export const CARE_NETWORK_API_URL = 'https://dashboard.hforg.in/api/public/care-network';
export const CARE_NETWORK_LEAD_API_URL = 'https://dashboard.hforg.in/api/public/care-network/lead';

interface ApiCareUnit {
  id: number;
  slug?: string;
  name: string;
  type: CareUnitType;
  typeLabel: string;
  district: string | null;
  area: string | null;
  address: string | null;
  phone: string | null;
  phoneAlt: string | null;
  whatsapp?: string | null;
  showPhone: boolean;
  image: string | null;
  logo?: string | null;
  description: string | null;
  benefits: string | null;
  concession?: string | null;
  specialties?: string[];
  facilities?: string[];
  timings?: string | null;
  isEmergency24x7?: boolean;
  website?: string | null;
  mapsUrl?: string | null;
  latitude?: number | null;
  longitude?: number | null;
  empanelledSince?: string | null;
  featured: boolean;
}

function toCareUnit(u: ApiCareUnit): CareUnit {
  return {
    id: u.id,
    slug: u.slug || careUnitSlug({ name: u.name, id: u.id }),
    name: String(u.name ?? '').trim(),
    type: u.type,
    typeLabel: u.typeLabel || 'Care Unit',
    district: u.district,
    area: u.area,
    address: u.address,
    phone: u.phone,
    phoneAlt: u.phoneAlt,
    whatsapp: u.whatsapp,
    showPhone: !!u.showPhone,
    image: u.image,
    logo: u.logo,
    description: u.description,
    benefits: u.benefits,
    concession: u.concession,
    specialties: Array.isArray(u.specialties) ? u.specialties : [],
    facilities: Array.isArray(u.facilities) ? u.facilities : [],
    timings: u.timings,
    isEmergency24x7: !!u.isEmergency24x7,
    website: u.website,
    mapsUrl: u.mapsUrl,
    latitude: u.latitude,
    longitude: u.longitude,
    empanelledSince: u.empanelledSince,
    featured: !!u.featured,
  };
}

async function loadCareNetwork(): Promise<{ units: CareUnit[]; districts: string[]; isLive: boolean }> {
  try {
    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 8000);
    const res = await fetch(CARE_NETWORK_API_URL + '?cb=' + Date.now(), { signal: ctrl.signal });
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
