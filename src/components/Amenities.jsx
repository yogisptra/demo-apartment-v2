import React, { useState, useRef, useEffect, useCallback } from 'react';
import { ChevronLeft, ChevronRight, X, Maximize2 } from 'lucide-react';
import { useCms } from '../context/CmsContext';
import { useInViewReveal } from '../utils/scrollParallax';

const FACILITY_METRICS = [
  { metric: '50m', title: 'Olympic Horizon Pool', sub: 'Sky podium cantilevered lap deck' },
  { metric: '3.3 Ha', title: 'Botanical Track & Park', sub: 'Lush urban forest & sports courts' },
  { metric: 'Lv. 42', title: 'Residents Sky Club', sub: 'Private dining, salon & panoramic gym' },
];

export default function Amenities() {
  const { sections, facilityBarSlides } = useCms();
  const sanctuarySec = sections?.sanctuary || {};
  const allSlides = facilityBarSlides && facilityBarSlides.length ? facilityBarSlides : [];

  const [activePill, setActivePill] = useState('ALL');
  const [isPaused, setIsPaused] = useState(false);
  const [isDragging, setIsDragging] = useState(false);
  const [lightboxIdx, setLightboxIdx] = useState(null);
  const barTrackRef = useRef(null);
  const sectionRef = useRef(null);
  const isInView = useInViewReveal(sectionRef, 0.12);
  const dragRef = useRef({ active: false, startX: 0, startScroll: 0, moved: false });

  const facilityCategories = [
    { key: 'ALL', label: 'ALL FACILITIES' },
    { key: 'POOL', label: '50M HORIZON POOL' },
    { key: 'FITNESS', label: 'TECHNOGYM WELLNESS' },
    { key: 'JOGGING', label: 'JOGGING TRACK & PARK' },
    { key: 'LOUNGE', label: 'SKY LOUNGE LV. 42' },
    { key: 'DINING', label: 'PRIVATE DINING' },
  ];

  const matchesKeyword = (slide, key) => {
    if (key === 'ALL') return true;
    const txt = `${slide.label} ${slide.cardTitle} ${slide.category}`.toUpperCase();
    if (key === 'FITNESS') return txt.includes('GYM') || txt.includes('FITNESS') || txt.includes('WELLNESS');
    if (key === 'JOGGING') return txt.includes('JOGGING') || txt.includes('PARK') || txt.includes('SANCTUARY');
    if (key === 'DINING') return txt.includes('DINING') || txt.includes('BOARDROOM') || txt.includes('SALON');
    return txt.includes(key);
  };

  const baseSlides = allSlides.filter((s) => matchesKeyword(s, activePill));
  const slidesToShow = baseSlides.length ? baseSlides : allSlides;
  const loopedSlides = slidesToShow.length > 1 ? [...slidesToShow, ...slidesToShow] : slidesToShow;

  useEffect(() => {
    if (barTrackRef.current) {
      barTrackRef.current.scrollLeft = 0;
    }
  }, [activePill]);

  // Continuous automatic horizontal marquee immediately on load (pauses only while hovering or dragging)
  useEffect(() => {
    const track = barTrackRef.current;
    if (!track || isPaused || isDragging || lightboxIdx !== null || slidesToShow.length <= 1) return;

    let rafId;
    const step = () => {
      const halfWidth = track.scrollWidth / 2;
      if (halfWidth > 0) {
        track.scrollLeft += 0.72;
        if (track.scrollLeft >= halfWidth) {
          track.scrollLeft -= halfWidth;
        }
      }
      rafId = requestAnimationFrame(step);
    };

    rafId = requestAnimationFrame(step);
    return () => cancelAnimationFrame(rafId);
  }, [isPaused, isDragging, lightboxIdx, slidesToShow.length]);

  const handlePointerDown = (e) => {
    const track = barTrackRef.current;
    if (!track) return;
    dragRef.current = {
      active: true,
      startX: e.clientX,
      startScroll: track.scrollLeft,
      moved: false,
    };
    setIsDragging(true);
  };

  const handlePointerMove = (e) => {
    const track = barTrackRef.current;
    if (!dragRef.current.active || !track) return;
    const dx = e.clientX - dragRef.current.startX;
    if (Math.abs(dx) > 6) {
      dragRef.current.moved = true;
    }
    const halfWidth = track.scrollWidth / 2;
    let nextScroll = dragRef.current.startScroll - dx;
    if (halfWidth > 0) {
      if (nextScroll < 0) nextScroll += halfWidth;
      if (nextScroll >= halfWidth) nextScroll -= halfWidth;
    }
    track.scrollLeft = nextScroll;
  };

  const handlePointerEnd = () => {
    if (!dragRef.current.active) return;
    dragRef.current.active = false;
    setIsDragging(false);
    setTimeout(() => {
      dragRef.current.moved = false;
    }, 60);
  };

  const nudgeSlide = useCallback((dir) => {
    const track = barTrackRef.current;
    if (!track) return;
    const card = track.querySelector('.facility-modern-card');
    const step = card ? card.offsetWidth + 22 : 440;
    const halfWidth = track.scrollWidth / 2;

    if (dir < 0 && track.scrollLeft <= step && halfWidth > 0) {
      track.scrollLeft += halfWidth;
    }
    track.scrollBy({ left: dir * step, behavior: 'smooth' });
  }, []);

  return (
    <section
      ref={sectionRef}
      className={`book-page book-facility-page ${isInView ? 'is-in-view' : ''}`}
      id="page-4"
      aria-label="Page 4: Modern Facilities Auto-Slider"
    >
      {/* Subtle Animated Warm Architectural Background */}
      <div className="luxury-ambient luxury-ambient--light" aria-hidden="true">
        <span className="ambient-orb ambient-orb--champagne" />
        <span className="ambient-orb ambient-orb--pearl" />
        <span className="ambient-ring" />
      </div>

      <div className="colossus-container book-foreground-layer">
        <div className="facility-page-head">
          <div>
            <p className="colossus-eyebrow">{sanctuarySec.eyebrow || '3.3 HA URBAN SANCTUARY'}</p>
            <h2 className="colossus-heading-lg">
              {sanctuarySec.title || 'Sanctuary &'} <em>{sanctuarySec.italic_part || 'Facilities'}</em>
            </h2>
          </div>
          <p className="facility-head-desc">
            {sanctuarySec.subtitle ||
              "Elevated private club lounges, 50-meter horizon lap pools, Technogym wellness suites, and 3.3 hectares of botanical jogging trails in Jakarta's Golden Triangle."}
          </p>
        </div>

        {/* Clean Interactive Filter Toolbar + Slide Arrows (No Pause/Play button) */}
        <div className="facility-modern-toolbar" role="tablist" aria-label="Facility Categories">
          <div className="facility-bar-pills">
            {facilityCategories.map((cat) => (
              <button
                key={cat.key}
                type="button"
                role="tab"
                aria-selected={activePill === cat.key}
                className={`facility-bar-pill ${activePill === cat.key ? 'is-active' : ''}`}
                onClick={() => setActivePill(cat.key)}
              >
                {cat.label}
              </button>
            ))}
          </div>

          <div className="facility-toolbar-controls">
            <button type="button" onClick={() => nudgeSlide(-1)} className="slider-circle-arrow" aria-label="Previous Facility">
              <ChevronLeft size={16} strokeWidth={1.5} />
            </button>
            <button type="button" onClick={() => nudgeSlide(1)} className="slider-circle-arrow" aria-label="Next Facility">
              <ChevronRight size={16} strokeWidth={1.5} />
            </button>
          </div>
        </div>
      </div>

      {/* Seamless Auto-Gliding & Draggable Edge-to-Edge Horizontal Facility Slider */}
      <div
        className="facility-marquee-viewport book-foreground-layer"
        onMouseEnter={() => setIsPaused(true)}
        onMouseLeave={() => {
          setIsPaused(false);
          handlePointerEnd();
        }}
      >
        <div
          ref={barTrackRef}
          className={`facility-marquee-track ${isDragging ? 'is-dragging' : ''}`}
          onPointerDown={handlePointerDown}
          onPointerMove={handlePointerMove}
          onPointerUp={handlePointerEnd}
          onPointerCancel={handlePointerEnd}
        >
          {loopedSlides.map((item, idx) => {
            const realIdx = idx % slidesToShow.length;
            return (
              <button
                key={`${item.src}-${idx}`}
                type="button"
                className="facility-modern-card"
                onClick={() => {
                  if (!dragRef.current.moved) setLightboxIdx(realIdx);
                }}
              >
                <img src={item.src} alt={item.label} className="uniform-graded-media" loading="lazy" draggable="false" />
                <div className="facility-modern-scrim" />
                <span className="facility-card-index">0{realIdx + 1}</span>
                <div className="facility-modern-meta">
                  <span className="facility-slide-cat">{item.category}</span>
                  <h3>{item.label}</h3>
                  <span className="facility-slide-zoom">
                    <Maximize2 size={12} strokeWidth={1.6} /> EXPAND GALLERY
                  </span>
                </div>
              </button>
            );
          })}
        </div>
      </div>

      {/* Modern Highlight Metrics Bar */}
      <div className="colossus-container book-foreground-layer">
        <div className="facility-metrics-bar">
          {FACILITY_METRICS.map((m) => (
            <div key={m.title} className="facility-metric-pill">
              <span className="metric-num">{m.metric}</span>
              <div>
                <strong>{m.title}</strong>
                <span>{m.sub}</span>
              </div>
            </div>
          ))}
        </div>
      </div>

      {/* Lightbox Modal */}
      {lightboxIdx !== null && slidesToShow[lightboxIdx] && (
        <div
          className="fp-modal-overlay"
          role="dialog"
          aria-modal="true"
          onClick={(e) => {
            if (e.target.classList.contains('fp-modal-overlay')) setLightboxIdx(null);
          }}
        >
          <div className="fp-modal-box">
            <button type="button" className="fp-modal-close" onClick={() => setLightboxIdx(null)} aria-label="Close">
              <X size={18} />
            </button>
            <p className="colossus-eyebrow">{slidesToShow[lightboxIdx].category}</p>
            <h3 className="fp-modal-title" style={{ marginBottom: '16px' }}>
              {slidesToShow[lightboxIdx].label}
            </h3>

            <div className="fp-gallery-viewport">
              <img src={slidesToShow[lightboxIdx].src} alt={slidesToShow[lightboxIdx].label} />
              <div className="fp-gallery-caption">
                <span>{slidesToShow[lightboxIdx].cardTitle}</span>
                <span>
                  {lightboxIdx + 1} / {slidesToShow.length}
                </span>
              </div>
              <button
                type="button"
                className="stage-arrow stage-arrow-prev"
                onClick={() => setLightboxIdx((p) => (p - 1 + slidesToShow.length) % slidesToShow.length)}
                aria-label="Previous"
              >
                <ChevronLeft size={18} />
              </button>
              <button
                type="button"
                className="stage-arrow stage-arrow-next"
                onClick={() => setLightboxIdx((p) => (p + 1) % slidesToShow.length)}
                aria-label="Next"
              >
                <ChevronRight size={18} />
              </button>
            </div>
          </div>
        </div>
      )}
    </section>
  );
}
