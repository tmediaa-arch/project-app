import { useEffect, useRef, useState } from 'react';
import WaveSurfer from 'wavesurfer.js';
import { Icon } from '@/components/Icon';

interface Props {
  src: string;
  variant?: 'desktop' | 'mobile';
}

/**
 * پخش‌کنندهٔ پیامِ صوتی با waveform — مبتنی بر wavesurfer.js.
 * هر مرتبه که src عوض شود، نمونهٔ تازه ساخته می‌شود.
 */
export function VoicePlayer({ src, variant = 'desktop' }: Props) {
  const containerRef = useRef<HTMLDivElement | null>(null);
  const wsRef = useRef<WaveSurfer | null>(null);
  const [playing, setPlaying] = useState(false);
  const [ready, setReady] = useState(false);
  const [pos, setPos] = useState(0);
  const [dur, setDur] = useState(0);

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
      cursorWidth: 1,
      cursorColor: accent,
      barWidth: 2,
      barGap: 2,
      barRadius: 1,
      height: variant === 'mobile' ? 28 : 34,
      normalize: true,
      url: src,
    });
    wsRef.current = ws;

    ws.on('ready', () => { setReady(true); setDur(ws.getDuration()); });
    ws.on('play', () => setPlaying(true));
    ws.on('pause', () => setPlaying(false));
    ws.on('finish', () => setPlaying(false));
    ws.on('audioprocess', () => setPos(ws.getCurrentTime()));
    ws.on('seeking', () => setPos(ws.getCurrentTime()));

    return () => { ws.destroy(); wsRef.current = null; };
  }, [src, variant]);

  function toggle(): void {
    const ws = wsRef.current;
    if (!ws || !ready) return;
    if (ws.isPlaying()) ws.pause();
    else void ws.play();
  }

  function fmt(s: number): string {
    if (!isFinite(s) || s < 0) s = 0;
    const m = Math.floor(s / 60);
    const r = Math.floor(s % 60);
    return `${String(m).padStart(2, '0')}:${String(r).padStart(2, '0')}`;
  }

  const remaining = playing || pos > 0 ? dur - pos : dur;
  const iconSize = variant === 'mobile' ? 12 : 13;

  return (
    <div style={{
      display: 'flex', alignItems: 'center', gap: 9,
      minWidth: variant === 'mobile' ? 200 : 240,
      maxWidth: variant === 'mobile' ? 240 : 320,
    }}>
      <button
        type="button"
        onClick={toggle}
        disabled={!ready}
        aria-label={playing ? 'مکث' : 'پخش'}
        style={{
          width: variant === 'mobile' ? 30 : 34, height: variant === 'mobile' ? 30 : 34,
          borderRadius: '50%', border: '1px solid var(--rule)',
          background: 'var(--ink)', color: '#fff', cursor: ready ? 'pointer' : 'default',
          display: 'inline-flex', alignItems: 'center', justifyContent: 'center', flex: '0 0 auto',
        }}>
        {playing ? <Icon name="stop" size={iconSize} /> : <Icon name="caret" size={iconSize} />}
      </button>
      <div ref={containerRef} style={{ flex: 1, minWidth: 0, height: variant === 'mobile' ? 28 : 34 }} />
      <span style={{ fontFamily: 'var(--mono)', fontSize: variant === 'mobile' ? 9.5 : 10.5, color: 'var(--ink-3)', flex: '0 0 auto' }}>
        {fmt(remaining)}
      </span>
    </div>
  );
}
