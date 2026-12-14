import React, { useState, useEffect, useCallback } from 'react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import { useCms } from '../context/CmsContext';

export default function Hero({ onNavigate }) {
  const { heroSlides, sections, triptychItems } = useCms();
  const heroSec = sections?.hero || {};
  const slides = heroSlides && heroSlides.length ? heroSlides : [];
  const [activeSlide, setActiveSlide] = useState(0);

  const nextSlide = useCallback(() => {
    setActiveSlide((prev) => (slides.length ? (prev + 1) % slides.length : 0));
  }, [slides.length]);

  const prevSlide = useCallback(() => {
    setActiveSlide((prev) => (slides.length ? (prev - 1 + slides.length) % slides.length : 0));
  }, [slides.length]);

  useEffect(() => {
    if (slides.length <= 1) return;
    const timer = setInterval(nextSlide, 4500);
    return () => clearInterval(timer);
  }, [slides.length, activeSlide, nextSlide]);

  const jumpTo = (e, targetHref) => {
    if (targetHref && targetHref.startsWith('#') && onNavigate) {
      e.preventDefault();
      onNavigate(targetHref);
    }
  };

  return (
    <section
      className="book-page patek-cover-page"
      id="page-1"
      aria-label="Two Sudirman Front Cover"
    >
      {/* Part 2: Architectural Video-Feel Slideshow + Editorial Wordmark */}
      <div className="patek-hero-stage">
        <div className="hero-bg-slides">
          {slides.map((slide, idx) => (
            <div
              key={slide.id || idx}
              className={`hero-slide-layer ken-burns-layer ${activeSlide === idx ? 'is-active' : ''}`}
              aria-hidden={activeSlide !== idx}
            >
              <img
                src={slide.image}
                alt={slide.label}
                className="uniform-graded-media"
                style={{ objectPosition: slide.position || 'center center' }}
              />
            </div>
          ))}
          <div className="uniform-editorial-scrim" />
        </div>

        <div className="colossus-container patek-cover-foreground">
          <div className="patek-cover-center">
            <p className="patek-cover-eyebrow">
              <span>{heroSec.eyebrow || 'SUDIRMAN KAV. 2 · JAKARTA CBD'}</span>
            </p>

            <h1 className="patek-cover-title">
              TWO SUDIRMAN
              <span className="patek-cover-subtitle">
                {heroSec.title || 'Life at the'} <em>{heroSec.italic_part || 'Highest'}</em> {heroSec.subtitle || 'Level'}
              </span>
            </h1>
          </div>

          <div className="hero-bottom-switcher">
            <div className="hero-slide-indicators" role="tablist" aria-label="Hero Building Slides">
              {slides.map((slide, idx) => (
                <button
                  key={slide.id || idx}
                  type="button"
                  role="tab"
                  aria-selected={activeSlide === idx}
                  className={`hero-indicator-btn ${activeSlide === idx ? 'is-active' : ''}`}
                  onClick={() => setActiveSlide(idx)}
                >
                  <span className="indicator-num">{slide.index}</span>
                  <span className="indicator-label">{slide.label}</span>
                  <span className="indicator-line">
                    <span key={`${activeSlide}-${idx}`} className="indicator-line-fill" />
                  </span>
                </button>
              ))}
            </div>

            <div className="hero-slide-arrows">
              <button type="button" onClick={prevSlide} className="hero-arrow-circle" aria-label="Previous Building Photo">
                <ChevronLeft size={16} strokeWidth={1.5} />
              </button>
              <button type="button" onClick={nextSlide} className="hero-arrow-circle" aria-label="Next Building Photo">
                <ChevronRight size={16} strokeWidth={1.5} />
              </button>
            </div>
          </div>
        </div>
      </div>

      {/* Part 3: Patek-Style Bottom 3-Column Visual Strip */}
      <div className="patek-triptych-band">
        <div className="colossus-container patek-triptych-grid">
          {triptychItems.map((tile) => (
            <a
              key={tile.id}
              href={tile.target}
              onClick={(e) => jumpTo(e, tile.target)}
              className="patek-triptych-card"
            >
              <img src={tile.image} alt={tile.title} className="uniform-graded-media" loading="lazy" />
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
    </section>
  );
}
