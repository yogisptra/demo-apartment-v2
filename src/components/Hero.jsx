import React, { useState, useEffect, useCallback, useRef } from 'react';
import { ChevronDown, ChevronLeft, ChevronRight, Check } from 'lucide-react';
import { HERO_SLIDES } from '../data/residenceData';

const TYPE_OPTIONS = [
  { value: 'Any Type', label: 'Any Type' },
  { value: '2 Bedroom', label: '2 Bedroom' },
  { value: '3 Bedroom', label: '3 Bedroom' },
  { value: '4 Bedroom', label: '4 Bedroom' },
  { value: 'Penthouse', label: 'Penthouse' },
];

const ZONE_OPTIONS = [
  { value: 'Any Zone', label: 'Any Zone' },
  { value: 'Mid Zone', label: 'Mid Zone' },
  { value: 'High Zone', label: 'High Zone' },
  { value: 'Apex Zone', label: 'Apex Zone' },
];

const PRICE_OPTIONS = [
  { value: 'Any Price', label: 'Any Price' },
  { value: 'Under 20M', label: 'Under Rp 20 M' },
  { value: '20M - 35M', label: 'Rp 20 M – 35 M' },
  { value: '35M+', label: 'Above Rp 35 M' },
];

function LuxuryDropdown({ label, value, options, isOpen, onToggle, onSelect }) {
  const current = options.find((o) => o.value === value) || options[0];

  return (
    <div className={`luxury-select-wrap ${isOpen ? 'is-open' : ''}`}>
      <button
        type="button"
        className="luxury-select-trigger"
        aria-haspopup="listbox"
        aria-expanded={isOpen}
        aria-label={label}
        onClick={onToggle}
      >
        <span className="luxury-select-val">{current.label}</span>
        <ChevronDown size={13} strokeWidth={1.6} className="luxury-select-chevron" />
      </button>

      {isOpen && (
        <div className="luxury-select-menu" role="listbox" aria-label={label}>
          {options.map((opt) => {
            const active = opt.value === value;
            return (
              <button
                key={opt.value}
                type="button"
                role="option"
                aria-selected={active}
                className={`luxury-select-option ${active ? 'is-selected' : ''}`}
                onClick={() => onSelect(opt.value)}
              >
                <span>{opt.label}</span>
                {active && <Check size={13} strokeWidth={2} />}
              </button>
            );
          })}
        </div>
      )}
    </div>
  );
}

export default function Hero({ filterState, onFilterChange, onSearchSubmit }) {
  const [activeSlide, setActiveSlide] = useState(0);
  const [controlsHovered, setControlsHovered] = useState(false);
  const [openMenu, setOpenMenu] = useState(null); // 'type' | 'zone' | 'price' | null
  const searchRef = useRef(null);

  const nextSlide = useCallback(() => {
    setActiveSlide((prev) => (prev + 1) % HERO_SLIDES.length);
  }, []);

  const prevSlide = useCallback(() => {
    setActiveSlide((prev) => (prev - 1 + HERO_SLIDES.length) % HERO_SLIDES.length);
  }, []);

  // Auto-advance hero 3-slide building gallery every 5 seconds
  useEffect(() => {
    if (controlsHovered || openMenu) return;
    const timer = setInterval(nextSlide, 5000);
    return () => clearInterval(timer);
  }, [controlsHovered, openMenu, nextSlide]);

  // Close custom dropdown on click outside or Escape
  useEffect(() => {
    const onPointerDown = (e) => {
      if (searchRef.current && !searchRef.current.contains(e.target)) {
        setOpenMenu(null);
      }
    };
    const onKeyDown = (e) => {
      if (e.key === 'Escape') setOpenMenu(null);
    };
    document.addEventListener('mousedown', onPointerDown);
    window.addEventListener('keydown', onKeyDown);
    return () => {
      document.removeEventListener('mousedown', onPointerDown);
      window.removeEventListener('keydown', onKeyDown);
    };
  }, []);

  const handleSubmit = (e) => {
    e.preventDefault();
    setOpenMenu(null);
    if (onSearchSubmit) onSearchSubmit();
    const target = document.getElementById('properties');
    if (target) target.scrollIntoView({ behavior: 'smooth' });
  };

  return (
    <section className="colossus-hero" id="home">
      {/* 3-Slide Two Sudirman Building Background */}
      <div className="hero-bg-slides">
        {HERO_SLIDES.map((slide, idx) => (
          <div
            key={slide.id}
            className={`hero-slide-layer ${activeSlide === idx ? 'is-active' : ''}`}
            aria-hidden={activeSlide !== idx}
          >
            <img
              src={slide.image}
              alt={slide.label}
              style={{ objectPosition: slide.position || 'center center' }}
            />
          </div>
        ))}
        <div className="hero-vignette" />
      </div>

      {/* Colossus Editorial Hero Foreground */}
      <div className="colossus-container hero-content-wrap">
        <div className="hero-text-block">
          <h1 className="colossus-hero-title">
            Life at the
            <span>
              <em>Highest</em> Level
            </span>
          </h1>

          {/* Signature Colossus Frosted Glass Search Pill Bar with Custom Dropdowns */}
          <form
            ref={searchRef}
            className="colossus-search-pill-wrap"
            onSubmit={handleSubmit}
            onMouseEnter={() => setControlsHovered(true)}
            onMouseLeave={() => setControlsHovered(false)}
          >
            <div className="colossus-search-bar">
              <span className="search-phrase">I am looking for a</span>

              <LuxuryDropdown
                label="Property Type"
                value={filterState.type}
                options={TYPE_OPTIONS}
                isOpen={openMenu === 'type'}
                onToggle={() => setOpenMenu((m) => (m === 'type' ? null : 'type'))}
                onSelect={(val) => {
                  onFilterChange({ ...filterState, type: val });
                  setOpenMenu(null);
                }}
              />

              <span className="search-phrase">in</span>

              <LuxuryDropdown
                label="Tower Zone"
                value={filterState.zone}
                options={ZONE_OPTIONS}
                isOpen={openMenu === 'zone'}
                onToggle={() => setOpenMenu((m) => (m === 'zone' ? null : 'zone'))}
                onSelect={(val) => {
                  onFilterChange({ ...filterState, zone: val });
                  setOpenMenu(null);
                }}
              />

              <span className="search-phrase">at the price of</span>

              <LuxuryDropdown
                label="Price Range"
                value={filterState.price}
                options={PRICE_OPTIONS}
                isOpen={openMenu === 'price'}
                onToggle={() => setOpenMenu((m) => (m === 'price' ? null : 'price'))}
                onSelect={(val) => {
                  onFilterChange({ ...filterState, price: val });
                  setOpenMenu(null);
                }}
              />
            </div>

            <div className="hero-search-action-row">
              <button type="submit" className="colossus-ghost-btn">
                SEARCH RESIDENCES
              </button>
            </div>
          </form>
        </div>

        {/* Bottom 3-Slide Switcher Bar */}
        <div
          className="hero-bottom-switcher"
          onMouseEnter={() => setControlsHovered(true)}
          onMouseLeave={() => setControlsHovered(false)}
        >
          <div className="hero-slide-indicators" role="tablist" aria-label="Slide Gedung Two Sudirman">
            {HERO_SLIDES.map((slide, idx) => (
              <button
                key={slide.id}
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
    </section>
  );
}
