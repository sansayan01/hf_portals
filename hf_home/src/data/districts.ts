export interface Member {
  name: string;
  block?: string;
}

export interface District {
  slug: string;
  name: string;
  short: string;
  blocks: number | null;
  status: 'active' | 'upcoming';
  summary: string;
  managers?: Member[];
  blockManagers?: Member[];
  hospitals?: string[];
  labs?: string[];
}

/**
 * Fallback snapshot — used when the dashboard API is unreachable at build
 * time, and as the master list (order, city names, summaries, partner
 * hospitals/labs) that live dashboard data is merged into.
 */
export const FALLBACK_DISTRICTS: District[] = [
  {
    slug: 'bankura',
    name: 'Bankura',
    short: 'Bankura',
    blocks: 2,
    status: 'active',
    summary:
      'We are currently making a significant impact across 2 blocks in the Bankura district through health awareness and community welfare programmes.',
  },
  {
    slug: 'birbhum',
    name: 'Birbhum',
    short: 'Birbhum',
    blocks: null,
    status: 'upcoming',
    summary:
      'Our team is preparing to expand health awareness and welfare services into Birbhum district. More updates will be shared soon.',
  },
  {
    slug: 'burdwan',
    name: 'Bardhaman (Purba Bardhaman)',
    short: 'Burdwan',
    blocks: 10,
    status: 'active',
    summary:
      'We are currently making a significant impact across ten blocks in the Purba Bardhaman district through health awareness and community welfare programmes.',
  },
  {
    slug: 'malda',
    name: 'Malda',
    short: 'Malda',
    blocks: null,
    status: 'active',
    summary:
      'Our district and block teams in Malda are working with local communities to deliver health awareness and welfare support.',
    managers: [{ name: 'Anjan Kumar Biswas' }],
    blockManagers: [
      { name: 'Prasanna Mandal', block: 'Kaliyachak-III Block' },
      { name: 'Bachan Mandal', block: 'Habiburpur Block' },
    ],
  },
  {
    slug: 'murshidabad',
    name: 'Murshidabad',
    short: 'Murshidabad',
    blocks: 2,
    status: 'active',
    summary:
      'We are currently making a significant impact across 2 blocks in the Murshidabad district.',
  },
  {
    slug: 'nadia',
    name: 'Nadia',
    short: 'Nadia',
    blocks: 4,
    status: 'active',
    summary:
      'We are currently making a significant impact across 4 blocks in the Nadia district.',
  },
  {
    slug: 'north-24-parganas',
    name: 'North 24 Parganas',
    short: 'North 24 Parganas',
    blocks: 9,
    status: 'active',
    summary:
      'Our district, block and relationship managers across North 24 Parganas are taking health awareness and welfare services to communities across nine blocks.',
    managers: [{ name: 'Lipika Roy Biswas' }],
    blockManagers: [
      { name: 'Monirul Islam Golder', block: 'Haroa Block' },
      { name: 'Arun Kumar Das', block: 'Minakhan Block' },
      { name: 'Akash Mondal', block: 'Gaighata Block' },
      { name: 'Surya Karmakar', block: 'Swarupnagar Block' },
      { name: 'Abusiddik Mondal', block: 'Bashirhat 1 Block' },
      { name: 'Abdulla Molla', block: 'Basirhat 2 Block' },
      { name: 'Anal Kumar Mondal', block: 'Sandeshkhali 2 Block' },
      { name: 'Kamirul Par', block: 'Hasnabad Block' },
      { name: 'Debashree Biswas', block: 'Bagdah Block' },
    ],
  },
  {
    slug: 'south-24-parganas',
    name: 'South 24 Parganas',
    short: 'South 24 Parganas',
    blocks: null,
    status: 'active',
    summary:
      'Through our district managers, partner hospitals and diagnostic labs, we are bringing affordable care and health awareness to communities across South 24 Parganas.',
    managers: [{ name: 'Rasida Kayal' }, { name: 'Amit Mondal' }],
    hospitals: [
      'Arati Nursing Home',
      'Bharat Sevashram Sangha Hospital',
      'Budge Budge Institution Home',
      'Ispat Cooperative Hospital',
      'Kalikapur Nursing Home Pvt. Ltd.',
      'Kasturi Nursing Home',
      'New Life Nursing Home',
      'Re-Life Nursing Home',
    ],
    labs: ['Sarkar Medical'],
  },
];

/** Backwards-compatible aliases (static fallback values). */
export const districts = FALLBACK_DISTRICTS;
export const totalBlocks = FALLBACK_DISTRICTS.reduce((sum, d) => sum + (d.blocks ?? 0), 0);

/* ------------------------------------------------------------------ */
/* Live data from the dashboard (build-time fetch, merged over fallback) */
/* ------------------------------------------------------------------ */

const DISTRICTS_API_URL = 'https://dashboard.hforg.in/api/public/districts';

interface ApiDistrict {
  name: string;
  blocks: number;
  managers?: Member[];
  blockManagers?: Member[];
}

const KEY_ALIASES: Record<string, string> = {
  bardhaman: 'burdwan',
  'purba bardhaman': 'burdwan',
  burdwan: 'burdwan',
  'purba burdwan': 'burdwan',
};

function normalizeKey(name: string): string {
  const base = name.toLowerCase().replace(/\(.*?\)/g, '').replace(/\s+/g, ' ').trim();
  return KEY_ALIASES[base] ?? base;
}

function slugify(name: string): string {
  return name
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');
}

function cleanMembers(list?: Member[] | null): Member[] | undefined {
  if (!Array.isArray(list) || !list.length) return undefined;
  const cleaned = list
    .filter((m) => m && typeof m.name === 'string' && m.name.trim() !== '')
    .map((m) => ({ name: String(m.name).trim(), ...(m.block ? { block: String(m.block).trim() } : {}) }));
  return cleaned.length ? cleaned : undefined;
}

async function loadDistricts(): Promise<District[]> {
  try {
    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), 8000);
    const res = await fetch(DISTRICTS_API_URL, {
      signal: ctrl.signal,
      headers: { Accept: 'application/json' },
    });
    clearTimeout(timer);
    if (!res.ok) throw new Error(`Districts API ${res.status}`);

    const data = (await res.json()) as { districts?: ApiDistrict[] };
    const apiList = Array.isArray(data?.districts) ? data.districts : [];
    if (!apiList.length) return FALLBACK_DISTRICTS;

    const byKey = new Map<string, ApiDistrict>();
    for (const d of apiList) {
      if (d && typeof d.name === 'string' && d.name.trim()) byKey.set(normalizeKey(d.name), d);
    }

    const usedKeys = new Set<string>();
    const merged: District[] = FALLBACK_DISTRICTS.map((master) => {
      const key = normalizeKey(master.name);
      const api = byKey.get(key);
      if (!api) return master;
      usedKeys.add(key);

      const managers = cleanMembers(api.managers);
      const blockManagers = cleanMembers(api.blockManagers);
      const hasTeam = Boolean(managers || blockManagers);

      return {
        ...master,
        status: hasTeam ? 'active' : master.status,
        blocks: typeof api.blocks === 'number' && api.blocks > 0 ? api.blocks : master.blocks,
        managers: managers ?? master.managers,
        blockManagers: blockManagers ?? master.blockManagers,
      };
    });

    /* Districts present in the dashboard but not in the master list
       (e.g. a newly-launched district team) appear automatically. */
    for (const api of apiList) {
      const key = normalizeKey(api.name);
      if (usedKeys.has(key) || !api.name?.trim()) continue;
      merged.push({
        slug: slugify(api.name),
        name: api.name,
        short: api.name,
        blocks: typeof api.blocks === 'number' && api.blocks > 0 ? api.blocks : null,
        status: 'active',
        summary: `Our teams are bringing health awareness and welfare services to communities in ${api.name} district.`,
        managers: cleanMembers(api.managers),
        blockManagers: cleanMembers(api.blockManagers),
      });
    }

    return merged;
  } catch {
    return FALLBACK_DISTRICTS;
  }
}

let districtsPromise: Promise<District[]> | null = null;

/** Live districts (memoized per build). Falls back to the snapshot. */
export function getDistricts(): Promise<District[]> {
  if (!districtsPromise) districtsPromise = loadDistricts();
  return districtsPromise;
}

export async function getTotalBlocks(): Promise<number> {
  const list = await getDistricts();
  return list.reduce((sum, d) => sum + (d.blocks ?? 0), 0);
}
