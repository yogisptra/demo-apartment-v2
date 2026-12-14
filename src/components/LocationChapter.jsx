import React, { useState, useEffect, useCallback } from 'react';
import { ChevronLeft, ChevronRight, ArrowUpRight, MapPin } from 'lucide-react';
import { useCms } from '../context/CmsContext';

export default function LocationChapter() {
  const { locationSlides, transitMilestones } = useCms();
  const slides = locationSlides && locationSlides.length ? locationSlides : [];
  const [activeIdx, setActiveIdx] = useState(0);

  const next = useCallback(() => {
    setActiveIdx((p) => (slides.length ? (p + 1) % slides.length : 0));
  }, [slides.length]);

  const prev = useCallback(() => {
    setActiveIdx((p) => (slides.length ? (p - 1 + slides.length) % slides.length : 0));
  }, [slides.length]);

  useEffect(() => {
    if (slides.length <= 1) return;
    const timer = setInterval(next, 4500);
    return () => clearInterval(timer);
  }, [slides.length, activeIdx, next]);

  const current = slides[activeIdx] || {};

  return (
    <section
      className="book-page book-location-page"
      id="page-2"
      aria-label="Location Slideshow"
    >
      {/* Full-Bleed Location Slideshow with Uniform Grading matching Page 1 */}
      <div className="location-bg-slides">
        {slides.map((s, idx) => (
          <div
            key={s.id || idx}
            className={`hero-slide-layer ${activeIdx === idx ? 'is-active' : ''}`}
            aria-hidden={activeIdx !== idx}
          >
            <img
              src={s.image}
              alt={s.title}
              className="uniform-graded-media"
              style={{ objectPosition: s.position || 'center center' }}
              loading="lazy"
            />
          </div>
        ))}
        <div className="uniform-editorial-scrim" />
      </div>

      {/* Foreground Book Chapter Content */}
      <div className="colossus-container location-chapter-inner">
        <div className="location-chapter-top">
          <p className="colossus-eyebrow colossus-eyebrow--light">GOLDEN TRIANGLE LOCATION</p>

          <h2 className="location-chapter-heading">
            The Epicenter of <em>Sudirman CBD</em>
          </h2>
          <p className="location-chapter-caption">
            <MapPin size={14} strokeWidth={1.6} />
            <span>{current.title}</span>
            <span className="caption-divider">&bull;</span>
            <span className="caption-sub">{current.subtitle}</span>
          </p>
        </div>

        <div className="location-chapter-bottom">
          {/* Interactive Location Slide Selector Tabs + Arrows */}
          <div className="location-switcher-row">
            <div className="hero-slide-indicators" role="tablist" aria-label="Location Slides">
              {slides.map((s, idx) => (
                <button
                  key={s.id || idx}
                  type="button"
                  role="tab"
                  aria-selected={activeIdx === idx}
                  className={`hero-indicator-btn ${activeIdx === idx ? 'is-active' : ''}`}
                  onClick={() => setActiveIdx(idx)}
                >
                  <span className="indicator-num">{s.index || `0${idx + 1}`}</span>
                  <span className="indicator-label">{s.title}</span>
                  <span className="indicator-line">
                    <span key={`loc-${activeIdx}-${idx}`} className="indicator-line-fill" />
                  </span>
                </button>
              ))}
            </div>

            <div className="hero-slide-arrows">
              <button type="button" onClick={prev} className="hero-arrow-circle" aria-label="Previous Location Slide">
                <ChevronLeft size={16} strokeWidth={1.5} />
              </button>
              <button type="button" onClick={next} className="hero-arrow-circle" aria-label="Next Location Slide">
                <ChevronRight size={16} strokeWidth={1.5} />
              </button>
            </div>
          </div>

          {/* Transit Milestones Glass Strip */}
          <div className="location-transit-glass">
            {transitMilestones.map((m) => (
              <a
                key={m.label}
                href={m.url}
                target="_blank"
                rel="noopener noreferrer"
                className="location-transit-cell"
              >
                <span className="transit-mins">{m.mins}</span>
                <span className="transit-place">
                  {m.label}
                  <ArrowUpRight size={13} strokeWidth={1.5} />
                </span>
              </a>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}
