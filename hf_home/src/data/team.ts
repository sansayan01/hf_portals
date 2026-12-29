export interface TeamMember {
  name: string;
  role: string;
  image?: string;
  phone?: string;
  monogram?: string;
}

export const team: TeamMember[] = [
  { name: 'Umakanta Jana', role: 'President', image: '/images/team-umakanta.webp', monogram: 'UJ' },
  { name: 'Suman Adhikary', role: 'Vice President', image: '/images/team-suman.webp', monogram: 'SA' },
  { name: 'Sk Alamgir', role: 'Secretary', image: '/images/team-alamgir.webp', monogram: 'SA' },
  { name: 'Anita Kayal', role: 'General Secretary', image: '/images/team-anita.webp', monogram: 'AK' },
  { name: 'Suban Kujur', role: 'Member Secretary', image: '/images/team-suban.webp', monogram: 'SJ' },
  { name: 'Sayan Mondal', role: 'Joint Secretary', image: '/images/team-sayan.webp', monogram: 'SM' },
    { name: 'Samrat Adhikary', role: 'Treasurer', image: '/images/team-samrat.webp', monogram: 'SR' },
    ];
