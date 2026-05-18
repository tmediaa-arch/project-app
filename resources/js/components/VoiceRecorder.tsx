import { useEffect, useRef, useState } from 'react';
import WaveSurfer from 'wavesurfer.js';
import RecordPlugin from 'wavesurfer.js/dist/plugins/record.esm.js';
import { Icon } from '@/components/Icon';

interface Props {
  onSend: (blob: Blob, seconds: number) => void | Promise<void>;
  onCancel: () => void;
  variant?: 'desktop' | 'mobile';
}

/**
 * نوارِ ضبطِ صدا با نمایشِ زندهٔ شکل‌موج (wavesurfer.js + Record plugin).
 * — کلیدِ توقف ضبط را پایان می‌دهد و فایل را به onSend می‌سپارد.
 * — کلیدِ انصراف، استریم را آزاد و ضبط را دور می‌ریزد.
 */
export function VoiceRecorder({ onSend, onCancel, variant = 'desktop' }: Props) {
  const containerRef = useRef<HTMLDivElement | null>(null);
  const wsRef = useRef<WaveSurfer | null>(null);
  const recordRef = useRef<ReturnType<typeof RecordPlugin.create> | null>(null);
  const lastMsRef = useRef<number>(0);
  const cancelledRef = useRef<boolean>(false);
  const onSendRef = useRef(onSend);
  const onCancelRef = useRef(onCancel);
  const [seconds, setSeconds] = useState(0);
  const [busy, setBusy] = useState(false);

  useEffect(() => { onSendRef.current = onSend; }, [onSend]);
  useEffect(() => { onCancelRef.current = onCancel; }, [onCancel]);

  useEffect(() => {
    const el = containerRef.current;
    if (!el) return;

    const styles = getComputedStyle(document.documentElement);
    const accent = styles.getPropertyValue('--accent')?.trim() || '#2563eb';
    const ink = styles.getPropertyValue('--ink-3')?.trim() || '#94a3b8';

    const ws = WaveSurfer.create({
      container: el,
      waveColor: ink,
      progressColor: accent,
      cursorWidth: 0,
      barWidth: 2,
      barGap: 2,
      barRadius: 1,
      height: variant === 'mobile' ? 30 : 36,
      normalize: true,
      interact: false,
    });
    wsRef.current = ws;

    const record = ws.registerPlugin(RecordPlugin.create({
      renderRecordedAudio: false,
      scrollingWaveform: true,
      continuousWaveform: false,
    }));
    recordRef.current = record;

    record.on('record-progress', (ms: number) => {
      lastMsRef.current = ms;
      setSeconds(Math.floor(ms / 1000));
    });

    record.on('record-end', (blob: Blob) => {
      if (cancelledRef.current) return;
      const dur = Math.max(1, Math.round(lastMsRef.current / 1000));
      void onSendRef.current(blob, dur);
    });

    record.startRecording().catch(() => {
      onCancelRef.current();
    });

    return () => {
      try {
        if (record.isRecording()) {
          cancelledRef.current = true;
          record.stopRecording();
        }
      } catch { /* ignore */ }
      ws.destroy();
      wsRef.current = null;
      recordRef.current = null;
    };
  }, [variant]);

  function stop(): void {
    if (busy) return;
    setBusy(true);
    const r = recordRef.current;
    if (r && r.isRecording()) r.stopRecording();
    else onCancel();
  }

  function cancel(): void {
    cancelledRef.current = true;
    const r = recordRef.current;
    if (r && r.isRecording()) r.stopRecording();
    onCancel();
  }

  const mm = String(Math.floor(seconds / 60)).padStart(2, '0');
  const ss = String(seconds % 60).padStart(2, '0');

  if (variant === 'mobile') {
    return (
      <div style={{
        display: 'flex', alignItems: 'center', gap: 8, padding: 10, borderTop: '1px solid var(--rule)',
        background: 'var(--paper)', paddingBottom: 'calc(10px + env(safe-area-inset-bottom))',
      }}>
        <button type="button" className="m-icon-btn" onClick={cancel} aria-label="انصراف">
          <Icon name="trash" size={14} />
        </button>
        <span style={{
          width: 9, height: 9, borderRadius: '50%', background: 'var(--warn)',
          animation: 'm-pulse 1.1s ease-in-out infinite', flex: '0 0 auto',
        }} />
        <span style={{ fontFamily: 'var(--mono)', fontSize: 12, color: 'var(--ink-2)', flex: '0 0 auto' }}>
          {mm}:{ss}
        </span>
        <div ref={containerRef} style={{ flex: 1, minWidth: 0 }} />
        <button type="button" className="m-icon-btn" onClick={stop} disabled={busy} aria-label="ارسال"
          style={{ background: 'var(--ink)', color: '#fff', borderColor: 'var(--ink)' }}>
          <Icon name="send" size={14} />
        </button>
      </div>
    );
  }

  return (
    <div style={{
      display: 'flex', alignItems: 'center', gap: 10, padding: '8px 12px',
      background: 'var(--paper-2)', border: '1px solid var(--rule)',
    }}>
      <button type="button" className="btn-sm" onClick={cancel} title="انصراف">
        <Icon name="trash" size={12} />
      </button>
      <span style={{
        width: 10, height: 10, borderRadius: '50%', background: 'var(--warn)',
        animation: 'recpulse 1.1s ease-in-out infinite', flex: '0 0 auto',
      }} />
      <span style={{ fontFamily: 'var(--mono)', fontSize: 12.5, color: 'var(--ink-2)', flex: '0 0 auto' }}>
        {mm}:{ss}
      </span>
      <div ref={containerRef} style={{ flex: 1, minWidth: 0, height: 36 }} />
      <button type="button" className="btn-sm primary" onClick={stop} disabled={busy} title="ارسال">
        <Icon name="send" size={12} />
      </button>
    </div>
  );
}
