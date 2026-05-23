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
  settings: '<circle cx="8" cy="8" r="2.4"/><path d="M13.6 9.4a5.6 5.6 0 000-2.8l1.4-1-1.4-2.4-1.6.6a5.6 5.6 0 00-2.4-1.4L9.2 1H6.8l-.4 1.6a5.6 5.6 0 00-2.4 1.4L2.4 3.4 1 5.8l1.4 1a5.6 5.6 0 000 2.8L1 10.6l1.4 2.4 1.6-.6a5.6 5.6 0 002.4 1.4L6.8 15h2.4l.4-1.6a5.6 5.6 0 002.4-1.4l1.6.6 1.4-2.4z"/>',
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
  pin: '<path d="M11 2l3 3-1.4 1.4-.6-.6-3.5 3.5.7 3.4-1.4 1.4-3.2-3.2L2 14l3.1-3.1-3.2-3.2 1.4-1.4 3.4.7L10.2 3.4l-.6-.6z"/>',
  'arrow-back': '<path d="M10 4l-4 4 4 4M6 8h8"/>',
  image: '<rect x="2" y="3" width="12" height="10"/><circle cx="6" cy="7" r="1.4"/><path d="M3 12l3-3 2 2 3-3 2 2"/>',
  refresh: '<path d="M3 8a5 5 0 115 5"/><path d="M3 5v3h3"/>',
  info: '<circle cx="8" cy="8" r="6"/><path d="M8 5v.01M8 8v3"/>',
  paperclip: '<path d="M11 6.5L6.5 11a2.5 2.5 0 01-3.5-3.5l5-5a4 4 0 015.5 5.5L8 13"/>',
  smile: '<circle cx="8" cy="8" r="6"/><path d="M5.5 7v.01M10.5 7v.01M5.5 10a3 3 0 005 0"/>',
  upload: '<path d="M8 2v9M5 5l3-3 3 3"/><path d="M2 11v2h12v-2"/>',
  download: '<path d="M8 2v9M5 8l3 3 3-3"/><path d="M2 13v1h12v-1"/>',
  send: '<path d="M14.5 1.5L1.5 7l5.5 1.7M14.5 1.5L9 14.5l-2-5.8M14.5 1.5L7 9"/>',
  gear: '<circle cx="8" cy="8" r="2"/><path d="M13.5 8a5.5 5.5 0 00-.1-1.1l1.4-1.1-1.3-2.3-1.7.5a5.5 5.5 0 00-1.9-1.1L9.5 1h-3l-.4 1.9a5.5 5.5 0 00-1.9 1.1l-1.7-.5L1.2 5.8l1.4 1.1A5.5 5.5 0 002.5 8c0 .4 0 .7.1 1.1L1.2 10.2l1.3 2.3 1.7-.5a5.5 5.5 0 001.9 1.1L6.5 15h3l.4-1.9a5.5 5.5 0 001.9-1.1l1.7.5 1.3-2.3-1.4-1.1c.1-.4.1-.7.1-1.1z"/>',
  at: '<circle cx="8" cy="8" r="3"/><path d="M11 5v4a2 2 0 003 0V8a6 6 0 10-2.5 4.5"/>',
  printer: '<path d="M4 5V2h8v3M4 11H2V6h12v5h-2"/><rect x="4" y="9" width="8" height="5"/>',
  external: '<path d="M9 2h5v5M14 2L7 9"/><path d="M12 9v4H3V4h4"/>',
  film: '<rect x="2" y="3" width="12" height="10"/><path d="M2 6h12M2 10h12M5 3v10M11 3v10"/>',
  poll: '<path d="M3 13V8M7 13V3M11 13V6"/>',
  user: '<circle cx="8" cy="6" r="3"/><path d="M2 14c0-3 3-5 6-5s6 2 6 5"/>',
  signal: '<path d="M2 12h2v2H2zM6 8h2v6H6zM10 4h2v10h-2z"/>',
  calendar: '<rect x="2" y="3" width="12" height="11"/><path d="M2 6h12M5 1v3M11 1v3"/>',
  filter: '<path d="M2 3h12l-4 6v5l-4-1V9z"/>',
  list: '<path d="M5 4h9M5 8h9M5 12h9M2 4h.01M2 8h.01M2 12h.01"/>',
  grid: '<rect x="2" y="2" width="5" height="5"/><rect x="9" y="2" width="5" height="5"/><rect x="2" y="9" width="5" height="5"/><rect x="9" y="9" width="5" height="5"/>',
  more: '<circle cx="4" cy="8" r="1"/><circle cx="8" cy="8" r="1"/><circle cx="12" cy="8" r="1"/>',
  alert: '<path d="M8 2l6 11H2z"/><path d="M8 6v3M8 11v.01"/>',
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
