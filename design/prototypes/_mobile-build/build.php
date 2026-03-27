<?php
/* Mizito mobile prototypes — faithful ports of the desktop screens.
   Shared sharp-style shell (dense, hairline borders, mono metadata) + per-page
   content. Each output file is standalone. Pages live in pages/*.php. */

$OUT = __DIR__ . '/../mobile';
@mkdir($OUT, 0755, true);

/* ───────────────────────── icons ───────────────────────── */
function ic($n, $w = 16){
  $p = [
    'dashboard'=>'<rect x="2" y="2" width="5" height="5"/><rect x="9" y="2" width="5" height="5"/><rect x="2" y="9" width="5" height="5"/><rect x="9" y="9" width="5" height="5"/>',
    'chat'=>'<path d="M2 4h12v7H6l-3 3v-3H2z"/>',
    'projects'=>'<rect x="2" y="3" width="12" height="3"/><rect x="2" y="7" width="12" height="3"/><rect x="2" y="11" width="12" height="3"/>',
    'tasks'=>'<rect x="2" y="2" width="12" height="12"/><path d="M5 8l2 2 4-4" stroke-width="1.5"/>',
    'letters'=>'<rect x="2" y="3" width="12" height="10"/><path d="M2 4l6 4 6-4"/>',
    'meetings'=>'<rect x="3" y="2" width="10" height="12"/><path d="M5 5h6M5 8h6M5 11h4"/>',
    'notes'=>'<rect x="2" y="2" width="12" height="12"/><path d="M5 6h6M5 9h4"/>',
    'crm'=>'<circle cx="8" cy="6" r="3"/><path d="M2 14c0-3 3-5 6-5s6 2 6 5"/>',
    'monitor'=>'<rect x="2" y="10" width="3" height="4"/><rect x="6.5" y="6" width="3" height="8"/><rect x="11" y="3" width="3" height="11"/>',
    'settings'=>'<circle cx="8" cy="8" r="2"/><path d="M8 2v2M8 12v2M14 8h-2M4 8H2M12.5 3.5l-1.5 1.5M5 11l-1.5 1.5M12.5 12.5L11 11M5 5L3.5 3.5"/>',
    'search'=>'<circle cx="7" cy="7" r="5"/><path d="M11 11l3 3"/>',
    'bell'=>'<path d="M4 10V7a4 4 0 018 0v3l1 2H3z"/><path d="M6.5 13.5a1.5 1.5 0 003 0"/>',
    'help'=>'<circle cx="8" cy="8" r="6"/><path d="M6.5 6.5a1.5 1.5 0 113 0c0 1-1.5 1-1.5 2.5"/><circle cx="8" cy="12" r=".5" fill="currentColor"/>',
    'plus'=>'<path d="M8 3v10M3 8h10"/>',
    'back'=>'<path d="M10 3L5 8l5 5"/>',
    'fwd'=>'<path d="M6 3l5 5-5 5"/>',
    'more'=>'<circle cx="4" cy="8" r="1.2" fill="currentColor"/><circle cx="8" cy="8" r="1.2" fill="currentColor"/><circle cx="12" cy="8" r="1.2" fill="currentColor"/>',
    'close'=>'<path d="M3 3l10 10M13 3L3 13"/>',
    'check'=>'<path d="M2 8.5l4 4 8-9"/>',
    'calendar'=>'<rect x="2" y="3" width="12" height="11"/><path d="M2 6h12M5 2v3M11 2v3"/>',
    'board'=>'<rect x="2" y="2" width="3" height="12"/><rect x="6" y="2" width="3" height="9"/><rect x="10" y="2" width="3" height="6"/>',
    'gantt'=>'<path d="M2 4h6v3H2zM5 8h7v3H5zM3 12h4v2H3z"/>',
    'filter'=>'<path d="M2 4h12l-4 5v5l-4-2V9z"/>',
    'sort'=>'<path d="M3 4h10M5 8h6M7 12h2"/>',
    'pin'=>'<path d="M8 1v6l3 3v2H5v-2l3-3M8 10v5"/>',
    'attach'=>'<path d="M11 4l-6 6a2 2 0 003 3l7-7a3 3 0 00-4-4L4 9a4 4 0 005 5"/>',
    'clock'=>'<circle cx="8" cy="8" r="6"/><path d="M8 4.5V8l2.5 1.5"/>',
    'flag'=>'<path d="M4 14V2M4 2h8l-2 3 2 3H4"/>',
    'person'=>'<circle cx="8" cy="5.5" r="2.8"/><path d="M3 14a5 5 0 0110 0"/>',
    'users'=>'<circle cx="6" cy="6" r="2.6"/><path d="M2 13a4 4 0 018 0"/><path d="M10.5 4.2A2.6 2.6 0 0113 7M11 13a4 4 0 00-2-3.4"/>',
    'video'=>'<rect x="2" y="4" width="8" height="8"/><path d="M10 7l4-2v6l-4-2z"/>',
    'mic'=>'<rect x="6" y="2" width="4" height="7" rx="2"/><path d="M4 8a4 4 0 008 0M8 12v2"/>',
    'emoji'=>'<circle cx="8" cy="8" r="6"/><circle cx="6" cy="6.5" r=".6" fill="currentColor"/><circle cx="10" cy="6.5" r=".6" fill="currentColor"/><path d="M5.5 9.5c1 1.5 4 1.5 5 0"/>',
    'at'=>'<circle cx="8" cy="8" r="3"/><path d="M11 8v1.5a2 2 0 003 0V8a6 6 0 10-2.5 4.9"/>',
    'poll'=>'<rect x="2" y="10" width="3" height="4"/><rect x="6.5" y="6" width="3" height="8"/><rect x="11" y="2" width="3" height="12"/>',
    'send'=>'<path d="M14 8L2 2l3 6-3 6z"/>',
    'download'=>'<path d="M8 2v9M5 8l3 3 3-3M3 14h10"/>',
    'print'=>'<path d="M4 6V2h8v4M4 11H2V6h12v5h-2M4 9h8v5H4z"/>',
    'archive'=>'<rect x="3" y="5" width="10" height="9"/><path d="M2 5h12M6 5V3h4v2"/>',
    'trash'=>'<path d="M3 5h10M6 5V3h4v2M5 5l1 9h4l1-9"/>',
    'eye'=>'<path d="M1 8s2.5-5 7-5 7 5 7 5-2.5 5-7 5-7-5-7-5z"/><circle cx="8" cy="8" r="2"/>',
    'edit'=>'<path d="M11 2l3 3-8 8-3.5.5L3 10z"/>',
    'reply'=>'<path d="M9 4l-5 4 5 4M4 8h7a3 3 0 010 6"/>',
    'target'=>'<circle cx="8" cy="8" r="6"/><circle cx="8" cy="8" r="2" fill="currentColor"/>',
    'mute'=>'<path d="M3 6v4l3 1v-6zM6 5l4-3v12l-4-3M12 6l2 4M14 6l-2 4"/>',
    'star'=>'<path d="M8 2l1.8 3.8L14 6.3l-3 3 .7 4.2L8 11.6 4.3 13.5 5 9.3 2 6.3l4.2-.5z"/>',
    'grid'=>'<rect x="2" y="2" width="5" height="5"/><rect x="9" y="2" width="5" height="5"/><rect x="2" y="9" width="5" height="5"/><rect x="9" y="9" width="5" height="5"/>',
    'rows'=>'<path d="M2 4h12M2 8h12M2 12h12"/>',
    'caret'=>'<path d="M4 6l4 4 4-4"/>',
    'workspace'=>'<rect x="2" y="3" width="12" height="10"/><path d="M2 6h12"/>',
    'invite'=>'<circle cx="6" cy="6" r="3"/><path d="M1 14c0-3 2.5-5 5-5s5 2 5 5"/><path d="M12.5 4v4M14.5 6h-4"/>',
    'logout'=>'<path d="M6 2H2v12h4M10 11l3-3-3-3M13 8H6"/>',
    'tri'=>'<path d="M8 2l6 11H2z"/><path d="M8 7v3M8 11.5v.01" stroke-width="1.4"/>',
    'doc'=>'<path d="M4 2h6l3 3v9H4z"/><path d="M10 2v3h3"/>',
    'link'=>'<path d="M7 9a3 3 0 004 0l2-2a3 3 0 00-4-4l-1 1M9 7a3 3 0 00-4 0L3 9a3 3 0 004 4l1-1"/>',
    'excel'=>'<path d="M4 2h6l3 3v9H4z"/><path d="M6.5 7.5l3 4M9.5 7.5l-3 4"/>',
    'dep'=>'<path d="M2 5h5v6h5M9 9l3 2-3 2"/>',
    'crit'=>'<circle cx="8" cy="8" r="6"/><path d="M5 8h6"/>',
    'expand'=>'<path d="M6 4l4 4-4 4"/>',
    'today'=>'<circle cx="8" cy="8" r="6"/><circle cx="8" cy="8" r="2.4" fill="currentColor"/>',
    'copy'=>'<rect x="5" y="5" width="9" height="9"/><path d="M11 5V2H2v9h3"/>',
    'reassign'=>'<circle cx="6" cy="5.5" r="2.5"/><path d="M2 13a4 4 0 018 0"/><path d="M10 6l2 2 2-2"/>',
    'jump'=>'<rect x="2" y="3" width="12" height="11"/><path d="M2 6h12M5 2v3M11 2v3M8 9l2 2-2 2M6 11h4"/>',
    'upload'=>'<path d="M8 13V4M5 7l3-3 3 3M3 14h10"/>',
    'tag'=>'<path d="M2 8V3h5l7 7-5 5z"/><circle cx="5" cy="6" r="1" fill="currentColor"/>',
    'shield'=>'<path d="M8 1l5 2v5c0 4-3 6-5 7-2-1-5-3-5-7V3z"/><path d="M5.5 8l2 2 3-4"/>',
    'mail'=>'<rect x="2" y="3" width="12" height="10"/><path d="M2 4l6 4 6-4"/>',
    'money'=>'<rect x="2" y="4" width="12" height="8"/><circle cx="8" cy="8" r="2"/>',
    'ticket'=>'<path d="M2 5a1 1 0 011-1h10a1 1 0 011 1 1.5 1.5 0 000 3 1 1 0 01-1 1H3a1 1 0 01-1-1 1.5 1.5 0 000-3z"/>',
    'building'=>'<rect x="3" y="2" width="10" height="12"/><path d="M6 5h1M9 5h1M6 8h1M9 8h1M6 11h4"/>',
    'sparkle'=>'<path d="M8 2l1.4 3.6L13 7l-3.6 1.4L8 12l-1.4-3.6L3 7l3.6-1.4z"/>',
    'image'=>'<rect x="2" y="3" width="12" height="10"/><circle cx="6" cy="7" r="1.4"/><path d="M3 12l3-3 2 2 3-3 2 2"/>',
    'restore'=>'<path d="M3 8a5 5 0 115 5"/><path d="M3 5v3h3"/>',
    'micoff'=>'<rect x="6" y="2" width="4" height="6" rx="2"/><path d="M4 8a4 4 0 007 2.6M8 12v2M2 2l12 12"/>',
    'videooff'=>'<path d="M2 4h6v8H2zM10 7l4-2v6M2 2l12 12"/>',
    'screen'=>'<rect x="2" y="3" width="12" height="8"/><path d="M8 9V5M6 7l2-2 2 2M6 14h4"/>',
    'endcall'=>'<path d="M2 9a8 8 0 0112 0l-2 1.5-2-1-.5-2a6 6 0 00-3 0l-.5 2-2 1z"/>',
  ];
  $d = $p[$n] ?? '';
  return '<svg class="i" width="'.$w.'" height="'.$w.'" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">'.$d.'</svg>';
}

require __DIR__ . '/shell.php';

/* ───────────────────────── load pages ───────────────────────── */
$P = [];
foreach (['index','chat','chat-conversation','projects','kanban','calendar','gantt','tasks','letters','secretariat','notes','meetings','crm','crm-customer','monitoring','settings','profile','auth','onboarding','import','admin','project-settings','chat-extras','tasks-extras'] as $name){
  require __DIR__ . '/pages/' . $name . '.php';
}

/* ───────────────────────── render ───────────────────────── */
$count = 0;
foreach ($P as $id => $cfg){
  file_put_contents("$OUT/$id.html", doc($id, $cfg));
  echo "  mobile/$id.html\n";
  $count++;
}
echo "done: $count files\n";
