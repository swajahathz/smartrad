import { useEffect, useRef } from 'react';

const MAX_BARS = 28;
const BAR_W = 10;
const GAP = 4;
const PRIMARY = 'rgba(0, 110, 172, 0.18)';
const PRIMARY_FADE = 'rgba(0, 110, 172, 0.03)';

/**
 * Background bars for Online Sessions — driven by parent API tick (same call as Total Online).
 * Revert: remove import/usage from Dashboard + delete this file + CSS `.sz-online-bg-graph`.
 */
export default function OnlineBgGraph({ onlineCount = 0, tick = 0 }) {
  const canvasRef = useRef(null);
  const maxSeenRef = useRef(Math.max(1, Number(onlineCount) || 1));
  const barsRef = useRef([]);
  const rafRef = useRef(0);
  const nextIdRef = useRef(1);
  const lastTickRef = useRef(-1);

  useEffect(() => {
    if (tick === lastTickRef.current) return;
    lastTickRef.current = tick;

    const n = Math.max(0, Math.round(Number(onlineCount) || 0));
    if (!Number.isFinite(n)) return;

    if (n > 0) maxSeenRef.current = Math.max(maxSeenRef.current * 0.995, n);
    const peak = Math.max(maxSeenRef.current, n, 1);
    const target = Math.min(0.5, Math.max(0.12, (n / peak) * 0.5));

    barsRef.current.push({
      id: nextIdRef.current,
      count: n,
      height: 0,
      target,
    });
    nextIdRef.current += 1;

    barsRef.current.forEach((b) => {
      b.target = Math.min(0.5, Math.max(0.12, (b.count / peak) * 0.5));
    });
    const last = barsRef.current[barsRef.current.length - 1];
    if (last) last.height = 0;

    const parent = canvasRef.current?.parentElement;
    if (parent) {
      const { width } = parent.getBoundingClientRect();
      const maxFit = Math.max(1, Math.floor((width - 16) / (BAR_W + GAP)));
      const limit = Math.min(MAX_BARS, maxFit);
      while (barsRef.current.length > limit) barsRef.current.shift();
    }
  }, [tick, onlineCount]);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return undefined;
    const parent = canvas.parentElement;
    if (!parent) return undefined;
    const ctx = canvas.getContext('2d');
    let running = true;

    const resize = () => {
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      const { width, height } = parent.getBoundingClientRect();
      if (width < 2 || height < 2) return;
      canvas.width = Math.floor(width * dpr);
      canvas.height = Math.floor(height * dpr);
      canvas.style.width = `${width}px`;
      canvas.style.height = `${height}px`;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    };

    resize();
    const ro = new ResizeObserver(resize);
    ro.observe(parent);

    const tickFrame = () => {
      if (!running) return;
      const { width, height } = parent.getBoundingClientRect();
      if (width < 2 || height < 2) {
        rafRef.current = requestAnimationFrame(tickFrame);
        return;
      }

      const bars = barsRef.current;
      bars.forEach((b) => {
        b.height += (b.target - b.height) * 0.16;
      });

      ctx.clearRect(0, 0, width, height);
      if (!bars.length) {
        rafRef.current = requestAnimationFrame(tickFrame);
        return;
      }

      const padX = 8;
      const padBottom = 6;
      const chartH = height;

      bars.forEach((b, i) => {
        const h = Math.max(b.height * chartH, 3);
        const fromRight = bars.length - 1 - i;
        const x = width - padX - BAR_W - fromRight * (BAR_W + GAP);
        const y = height - padBottom - h;

        const grad = ctx.createLinearGradient(x, y, x, height - padBottom);
        grad.addColorStop(0, PRIMARY);
        grad.addColorStop(1, PRIMARY_FADE);
        ctx.fillStyle = grad;
        roundRect(ctx, x, y, BAR_W, h, 3);
        ctx.fill();
      });

      rafRef.current = requestAnimationFrame(tickFrame);
    };

    rafRef.current = requestAnimationFrame(tickFrame);

    return () => {
      running = false;
      cancelAnimationFrame(rafRef.current);
      ro.disconnect();
    };
  }, []);

  return <canvas ref={canvasRef} className="sz-online-bg-graph" aria-hidden="true" />;
}

function roundRect(ctx, x, y, w, h, r) {
  const rr = Math.min(r, w / 2, h / 2);
  ctx.beginPath();
  ctx.moveTo(x + rr, y);
  ctx.arcTo(x + w, y, x + w, y + h, rr);
  ctx.arcTo(x + w, y + h, x, y + h, 0);
  ctx.arcTo(x, y + h, x, y, 0);
  ctx.arcTo(x, y, x + w, y, rr);
  ctx.closePath();
}
