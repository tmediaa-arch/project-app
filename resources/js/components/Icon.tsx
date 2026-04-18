/** مجموعهٔ آیکونِ خطیِ مشترک — هم‌سبکِ پروتوتایپ‌ها (viewBox 16، خطِ ۱.۴). */
const PATHS: Record<string, string> = {
  dashboard: '<rect x="2" y="2" width="5" height="5"/><rect x="9" y="2" width="5" height="5"/><rect x="2" y="9" width="5" height="5"/><rect x="9" y="9" width="5" height="5"/>',
  chat: '<path d="M2 4h12v7H6l-3 3v-3H2z"/>',
  projects: '<rect x="2" y="3" width="12" height="3"/><rect x="2" y="7" width="12" height="3"/><rect x="2" y="11" width="12" height="3"/>',
  tasks: '<rect x="2" y="2" width="12" height="12"/><path d="M5 8l2 2 4-4" stroke-width="1.6"/>',
  letters: '<rect x="2" y="3" width="12" height="10"/><path d="M2 4l6 4 6-4"/>',
  meetings: '<rect x="3" y="2" width="10" height="12"/><path d="M5 5h6M5 8h6M5 11h4"/>',
  notes: '<rect x="2" y="2" width="12" height="12"/><path d="M5 6h6M5 9h4"/>',
  crm: '<circle cx="8" cy="6" r="3"/><path d="M2 14c0-3 3-5 6-5s6 2 6 5"/>',
  monitor: '<rect x="2" y="10" width="3" height="4"/><rect x="6.5" y="6" width="3" height="8"/><rect x="11" y="3" width="3" height="11"/>',
  settings: '<circle cx="8" cy="8" r="2"/><path d="M8 2v2M8 12v2M14 8h-2M4 8H2M12.5 3.5l-1.5 1.5M5 11l-1.5 1.5M12.5 12.5L11 11M5 5L3.5 3.5"/>',
  bell: '<path d="M4 10V7a4 4 0 018 0v3l1 2H3z"/><path d="M6.5 13.5a1.5 1.5 0 003 0"/>',
  search: '<circle cx="7" cy="7" r="5"/><path d="M11 11l3 3"/>',
  menu: '<path d="M2 4h12M2 8h12M2 12h12"/>',
  close: '<path d="M3 3l10 10M13 3L3 13"/>',
  plus: '<path d="M8 3v10M3 8h10"/>',
  caret: '<path d="M4 6l4 4 4-4"/>',
  logout: '<path d="M6 2H2v12h4M10 11l3-3-3-3M13 8H6"/>',
  star: '<path d="M8 2l1.8 3.8L14 6.3l-3 3 .7 4.2L8 11.6 4.3 13.5 5 9.3 2 6.3l4.2-.5z"/>',
  flag: '<path d="M4 14V2M4 2h8l-2 3 2 3H4"/>',
  clock: '<circle cx="8" cy="8" r="6"/><path d="M8 4.5V8l2.5 1.5"/>',
  workspace: '<rect x="2" y="3" width="12" height="10"/><path d="M2 6h12"/>',
  archive: '<rect x="3" y="5" width="10" height="9"/><path d="M2 5h12M6 5V3h4v2M6 8h4"/>',
  trash: '<path d="M3 5h10M6 5V3h4v2M5 5l1 9h4l1-9"/>',
  restore: '<path d="M3 8a5 5 0 119 3"/><path d="M3 4v4h4"/>',
  copy: '<rect x="5" y="5" width="9" height="9"/><path d="M11 5V2H2v9h3"/>',
  edit: '<path d="M11 2l3 3-8 8H3v-3z"/>',
  check: '<path d="M3 8.5l3.5 3.5L13 4"/>',
  reply: '<path d="M7 4L3 8l4 4M3 8h6a4 4 0 014 4v1"/>',
  forward: '<path d="M9 4l4 4-4 4M13 8H7a4 4 0 00-4 4v1"/>',
  import: '<path d="M8 10V2M5 6l3 3 3-3"/><path d="M2 11v2h12v-2"/>',
  phone: '<path d="M3 3h3l1.5 4-2 1.5a9 9 0 004 4l1.5-2 4 1.5v3a1 1 0 01-1 1A12 12 0 012 4a1 1 0 011-1z"/>',
  mic: '<rect x="6" y="2" width="4" height="8" rx="2"/><path d="M4 8a4 4 0 008 0M8 12v2"/>',
  stop: '<rect x="4" y="4" width="8" height="8"/>',
  pin: '<path d="M9.5 2l4.5 4.5-2 .5-3 3-.5 3-1.5-1.5-4 4 4-4-1.5-1.5 3-.5 3-3 .5-2z"/>',
};

interface IconProps {
  name: keyof typeof PATHS | string;
  size?: number;
  fill?: boolean;
}

export function Icon({ name, size = 16, fill = false }: IconProps) {
  const path = PATHS[name] ?? '';
  return (
    <svg
      width={size}
      height={size}
      viewBox="0 0 16 16"
      fill={fill ? 'currentColor' : 'none'}
      stroke={fill ? 'none' : 'currentColor'}
      strokeWidth={1.4}
      strokeLinecap="round"
      strokeLinejoin="round"
      dangerouslySetInnerHTML={{ __html: path }}
    />
  );
}
