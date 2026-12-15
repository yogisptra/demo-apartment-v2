import { useEffect, useState } from 'react';

/**
 * Scrubs vertical parallax + cinema zoom transforms on { container, media, content, scrim }
 * refs in sync with page scroll (Patek-style continuous seamless image glide).
 */
export function useScrollParallaxItems(getItems, deps = []) {
  useEffect(() => {
    const prefersReduced =
      typeof window !== 'undefined' &&
      window.matchMedia &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return undefined;

    let rafId = null;

    const update = () => {
      rafId = null;
      const vh = window.innerHeight || 800;
      const items = getItems();

      items.forEach(
        ({
          container,
          media,
          content,
          scrim,
          mediaRange = 34,
          scaleFrom = 1.15,
          scaleTo = 1.02,
          contentRange = 42,
        }) => {
          if (!container) return;
          const rect = container.getBoundingClientRect();
          const total = vh + rect.height;
          const raw = total > 0 ? (vh - rect.top) / total : 0.5;
          const progress = Math.max(0, Math.min(1, raw));

          if (media) {
            const yPct = (progress - 0.5) * mediaRange;
            const scale = scaleFrom + (scaleTo - scaleFrom) * progress;
            media.style.transform = `translate3d(0, ${yPct.toFixed(3)}%, 0) scale(${scale.toFixed(4)})`;
          }

          if (content) {
            const yPx = (progress - 0.5) * -contentRange;
            content.style.transform = `translate3d(0, ${yPx.toFixed(2)}px, 0)`;
          }

          if (scrim) {
            // Subtle cinematic focus: brighter at center, deeper vignette at edges
            const distFromCenter = Math.abs(progress - 0.5) * 2; // 0 at center, 1 at edge
            const opacity = 0.78 + distFromCenter * 0.22;
            scrim.style.opacity = opacity.toFixed(3);
          }
        }
      );
    };

    const schedule = () => {
      if (rafId !== null) return;
      rafId = window.requestAnimationFrame(update);
    };

    update();
    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule, { passive: true });

    return () => {
      if (rafId !== null) window.cancelAnimationFrame(rafId);
      window.removeEventListener('scroll', schedule);
      window.removeEventListener('resize', schedule);
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, deps);
}

/**
 * Triggers a one-time reveal class when an element scrolls into view.
 */
export function useInViewReveal(ref, threshold = 0.14) {
  const [inView, setInView] = useState(false);

  useEffect(() => {
    const el = ref?.current;
    if (!el || inView) return undefined;

    if (typeof IntersectionObserver === 'undefined') {
      setInView(true);
      return undefined;
    }

    const observer = new IntersectionObserver(
      (entries) => {
        if (entries.some((entry) => entry.isIntersecting)) {
          setInView(true);
          observer.disconnect();
        }
      },
      { threshold }
    );

    observer.observe(el);
    return () => observer.disconnect();
  }, [ref, threshold, inView]);

  return inView;
}
