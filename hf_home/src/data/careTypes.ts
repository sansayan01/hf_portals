/**
 * HF Care Network — shared types & pure helpers.
 *
 * Kept free of top-level fetch/await so it can be imported by both
 * build-time code (careNetwork.ts) and client-side scripts.
 */

export type CareUnitType = 'hospital' | 'nursing_home' | 'diagnostic' | 'pharmacy';

export interface CareDoctor {
  id?: number | string;
  name: string;
  specialty?: string | null;
  qualification?: string | null;
  designation?: string | null;
  opdTimings?: string | null;
  regNo?: string | null;
  phone?: string | null;
  photo?: string | null;
}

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
  doctors?: CareDoctor[];
  doctorsCount?: number;
  timings?: string | null;
  isEmergency24x7?: boolean;
  website?: string | null;
  mapsUrl?: string | null;
  latitude?: number | null;
  longitude?: number | null;
  empanelledSince?: string | null;
  featured: boolean;
}

export interface ApiCareDoctor {
  id?: number;
  name?: string;
  specialty?: string | null;
  qualification?: string | null;
  designation?: string | null;
  opdTimings?: string | null;
  regNo?: string | null;
  phone?: string | null;
  photo?: string | null;
}

export interface ApiCareUnit {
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
  doctors?: ApiCareDoctor[];
  doctorsCount?: number;
  timings?: string | null;
  isEmergency24x7?: boolean;
  website?: string | null;
  mapsUrl?: string | null;
  latitude?: number | null;
  longitude?: number | null;
  empanelledSince?: string | null;
  featured: boolean;
}

export const CARE_NETWORK_API_URL = 'https://dashboard.hforg.in/api/public/care-network';
export const CARE_NETWORK_LEAD_API_URL = 'https://dashboard.hforg.in/api/public/care-network/lead';

/** Deterministic slug for links & deep links — matches the dashboard API slug. */
export function careUnitSlug(u: Pick<CareUnit, 'name' | 'id' | 'slug'>): string {
  if (u.slug) return u.slug;
  const base = (u.name || 'care-unit')
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '') || 'care-unit';
  return `${base}-${u.id ?? 0}`;
}

/** Initials for hospital monograms / doctor avatars. */
export function careInitials(name: string): string {
  const clean = String(name || 'HF').replace(/^dr\.?\s+/i, '').trim();
  const parts = clean.split(/\s+/).filter(Boolean);
  if (!parts.length) return 'HF';
  if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
  return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
}

export function normalizeDoctor(d: ApiCareDoctor): CareDoctor {
  return {
    id: d.id,
    name: String(d.name ?? '').trim(),
    specialty: d.specialty ?? null,
    qualification: d.qualification ?? null,
    designation: d.designation ?? null,
    opdTimings: d.opdTimings ?? null,
    regNo: d.regNo ?? null,
    phone: d.phone ?? null,
    photo: d.photo ?? null,
  };
}

/** Normalise a raw public API unit (camelCase from Laravel) to CareUnit. */
export function normalizeCareUnit(u: ApiCareUnit): CareUnit {
  const doctors = (Array.isArray(u.doctors) ? u.doctors : [])
    .map(normalizeDoctor)
    .filter((d) => d.name !== '');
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
    doctors,
    doctorsCount: typeof u.doctorsCount === 'number' ? u.doctorsCount : doctors.length,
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
