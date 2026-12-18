import React, { useState, useEffect, useRef } from 'react';
import { ArrowRight } from 'lucide-react';
import { useCms } from '../context/CmsContext';
import { useScrollParallaxItems, useInViewReveal } from '../utils/scrollParallax';

const SLIDE_META = [
  {
    kicker: 'PRIVATE RESIDENCES · SUDIRMAN CBD',
    desc: 'An architectural sanctuary crafted with Japanese precision and timeless tropical serenity.',
    ctaLabel: 'EXPLORE RESIDENCES',
    ctaTarget: '#page-3',
  },
  {
    kicker: 'ELEVATED SKYLINE LIVING',
    desc: 'Expansive private residences overlooking Jakarta’s Golden Triangle from dusk until dawn.',
    ctaLabel: 'DISCOVER LOCATION',
    ctaTarget: '#page-2',
  },
  {
    kicker: '3.3 HA URBAN SANCTUARY',
    desc: 'Botanical podium gardens, 50-meter horizon pool, and dual iconic towers at Kav. 2.',
    ctaLabel: 'EXPLORE FACILITIES',
    ctaTarget: '#page-4',
  },
];

export function TriptychBand({ onNavigate }) {
  const { triptychItems } = useCms();
  const bandRef = useRef(null);
  const imgRefs = useRef([]);
  const isInView = useInViewReveal(bandRef, 0.16);

  useScrollParallaxItems(
    () =>
      (triptychItems || []).map((_, idx) => ({
        container: bandRef.current,
        media: imgRefs.current[idx],
        mediaRange: 14,
        scaleFrom: 1.12,
        scaleTo: 1.02,
      })),
    [triptychItems?.length]
  );

  const jumpTo = (e, targetHref) => {
    if (targetHref && targetHref.startsWith('#') && onNavigate) {
      e.preventDefault();
      onNavigate(targetHref);
    }
  };

  if (!triptychItems || !triptychItems.length) return null;

  return (
    <div ref={bandRef} className={`patek-triptych-band ${isInView ? 'is-in-view' : ''}`}>
      <div className="colossus-container patek-triptych-grid">
        {triptychItems.map((tile, idx) => (
          <a
            key={tile.id}
            href={tile.target}
            onClick={(e) => jumpTo(e, tile.target)}
            className="patek-triptych-card"
            style={{ transitionDelay: `${idx * 90}ms` }}
          >
            <div className="patek-triptych-media-mask">
              <img
                ref={(el) => {
                  imgRefs.current[idx] = el;
                }}
                src={tile.image}
                alt={tile.title}
                className="uniform-graded-media"
                loading="lazy"
              />
            </div>
            <div className="patek-triptych-scrim" />
            <div className="patek-triptych-content">
              <span className="triptych-kicker">{tile.chapter}</span>
              <h3>{tile.title}</h3>
              <p>{tile.subtitle}</p>
            </div>
          </a>
        ))}
      </div>
    </div>
  );
}

export default function Hero({ onNavigate }) {
  const { heroSlides, sections } = useCms();
  const heroSec = sections?.hero || {};
  const slides = heroSlides && heroSlides.length ? heroSlides : [];

  const [activeSlide, setActiveSlide] = useState(0);
  const [revealedMap, setRevealedMap] = useState({ 0: true });

  const slideRefs = useRef([]);
  const mediaRefs = useRef([]);
  const contentRefs = useRef([]);
  const scrimRefs = useRef([]);

  useScrollParallaxItems(
    () =>
      slides.map((_, idx) => ({
        container: slideRefs.current[idx],
        media: mediaRefs.current[idx],
        content: contentRefs.current[idx],
        scrim: scrimRefs.current[idx],
        mediaRange: 34,
        scaleFrom: 1.15,
        scaleTo: 1.02,
        contentRange: 44,
      })),
    [slides.length]
  );

  // Track active vertical slide for right-side sticky dots & reveal animation
  useEffect(() => {
    if (!slides.length) return undefined;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          const idx = Number(entry.target.getAttribute('data-slide-idx'));
          if (Number.isNaN(idx)) return;
          if (entry.isIntersecting) {
            setRevealedMap((prev) => (prev[idx] ? prev : { ...prev, [idx]: true }));
            if (entry.intersectionRatio >= 0.45) {
              setActiveSlide(idx);
            }
          }
        });
      },
      { threshold: [0.18, 0.45, 0.7] }
    );

    slideRefs.current.forEach((el) => {
      if (el) observer.observe(el);
    });

    return () => observer.disconnect();
  }, [slides.length]);

  const scrollToSlide = (idx) => {
    const target = slideRefs.current[idx];
    if (target) {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  };

  const jumpTo = (e, targetHref) => {
    if (targetHref && targetHref.startsWith('#') && onNavigate) {
      e.preventDefault();
      onNavigate(targetHref);
    }
  };

  return (
    <section
      className="book-page patek-hero-carousel"
      id="page-1"
      aria-label="Two Sudirman Vertical Architectural Showcase"
    >
      {slides.map((slide, idx) => {
        const fallbackMeta = SLIDE_META[idx] || SLIDE_META[SLIDE_META.length - 1];
        const kicker = slide.kicker || fallbackMeta.kicker;
        const desc = slide.description || fallbackMeta.desc;
        const ctaLabel = slide.ctaLabel || fallbackMeta.ctaLabel;
        const ctaTarget = slide.ctaTarget || fallbackMeta.ctaTarget;
        const isFirst = idx === 0;
        const isRevealed = Boolean(revealedMap[idx]);

        return (
          <article
            key={slide.id || idx}
            ref={(el) => {
              slideRefs.current[idx] = el;
            }}
            data-slide-idx={idx}
            className={`patek-hero-slide ${isFirst ? 'is-cover-slide' : ''} ${isRevealed ? 'is-revealed' : ''}`}
          >
            <div
              ref={(el) => {
                mediaRefs.current[idx] = el;
              }}
              className="patek-slide-media-wrap"
            >
              <img
                src={slide.image}
                alt={slide.label}
                className="uniform-graded-media"
                style={{ objectPosition: slide.position || 'center center' }}
                loading={isFirst ? 'eager' : 'lazy'}
              />
            </div>

            <div
              ref={(el) => {
                scrimRefs.current[idx] = el;
              }}
              className="uniform-editorial-scrim"
            />

            <div
              className={`colossus-container patek-slide-container ${
                isFirst ? 'patek-slide-container--center' : 'patek-slide-container--left'
              }`}
            >
              <div
                ref={(el) => {
                  contentRefs.current[idx] = el;
                }}
                className="patek-slide-content"
              >
                {isFirst ? (
                  <>
                    <p className="patek-cover-eyebrow">
                      <span>{heroSec.eyebrow || 'SUDIRMAN KAV. 2 · JAKARTA CBD'}</span>
                    </p>
                    <h1 className="patek-cover-title">
                      <span className="patek-cover-brand">TWO SUDIRMAN</span>
                      <span className="patek-cover-subtitle">
                        {heroSec.title || 'Life at the'} <em>{heroSec.italic_part || 'Highest'}</em>{' '}
                        {heroSec.subtitle || 'Level'}
                      </span>
                    </h1>
                    <p className="patek-slide-lead">{desc}</p>
                  </>
                ) : (
                  <>
                    <p className="patek-slide-kicker">
                      <span>{slide.index || `0${idx + 1}`}</span>
                      <span className="kicker-dot" />
                      <span>{kicker}</span>
                    </p>
                    <h2 className="patek-slide-title">{slide.label}</h2>
                    <p className="patek-slide-desc">{desc}</p>
                    <a
                      href={ctaTarget}
                      onClick={(e) => jumpTo(e, ctaTarget)}
                      className="patek-slide-cta"
                    >
                      <span>{ctaLabel}</span>
                      <ArrowRight size={14} strokeWidth={1.6} />
                    </a>
                  </>
                )}
              </div>

              {isFirst && (
                <button
                  type="button"
                  className="patek-scroll-cue"
                  onClick={() => scrollToSlide(slides.length > 1 ? 1 : 0)}
                  aria-label="Scroll to continue"
                >
                  <span className="patek-scroll-cue-label">SCROLL TO EXPLORE</span>
                  <span className="patek-scroll-cue-line" />
                </button>
              )}
            </div>
          </article>
        );
      })}

      {/* Patek-style Sticky Right Vertical Slide Pagination */}
      {slides.length > 1 && (
        <div className="patek-sticky-box" aria-label="Hero Slide Navigation">
          <div className="patek-vertical-pagination">
            {slides.map((slide, idx) => (
              <button
                key={slide.id || idx}
                type="button"
                className={`patek-vertical-dot ${activeSlide === idx ? 'is-active' : ''}`}
                onClick={() => scrollToSlide(idx)}
                aria-label={`Scroll to ${slide.label}`}
                aria-current={activeSlide === idx ? 'true' : undefined}
                title={`${slide.index || `0${idx + 1}`} · ${slide.label}`}
              />
            ))}
          </div>
        </div>
      )}
    </section>
  );
}
