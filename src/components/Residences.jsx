import React, { useState, useRef, useEffect, useCallback } from 'react';
import { ArrowRight, BedDouble, Bath, Maximize, ChevronLeft, ChevronRight } from 'lucide-react';
import { CURATED_LISTINGS, SITE_SETTINGS } from '../data/residenceData';

const QUICK_FILTERS = ['Any Type', '2 Bedroom', '3 Bedroom', '4 Bedroom', 'Penthouse'];

export default function Residences({ filterState, onFilterChange, onOpenFloorplan }) {
  const [viewMode, setViewMode] = useState('slider'); // 'slider' | 'all'
  const [isHovered, setIsHovered] = useState(false);
  const [activeSlideIdx, setActiveSlideIdx] = useState(0);
  const trackRef = useRef(null);

  const filtered = CURATED_LISTINGS.filter((item) => {
    if (filterState.type !== 'Any Type' && item.category !== filterState.type) return false;
    if (filterState.zone !== 'Any Zone' && item.zoneKey !== filterState.zone) return false;
    if (filterState.price === 'Under 20M' && item.priceNum >= 20) return false;
    if (filterState.price === '20M - 35M' && (item.priceNum < 20 || item.priceNum > 35)) return false;
    if (filterState.price === '35M+' && item.priceNum <= 35) return false;
    return true;
  });

  // Reset scroll when filter changes
  useEffect(() => {
    setActiveSlideIdx(0);
    if (trackRef.current) {
      trackRef.current.scrollTo({ left: 0, behavior: 'smooth' });
    }
  }, [filterState.type, filterState.zone, filterState.price, viewMode]);

  const scrollTrack = useCallback((dir) => {
    const track = trackRef.current;
    if (!track) return;

    const firstCard = track.querySelector('.colossus-property-card');
    const stepWidth = firstCard ? firstCard.offsetWidth + 32 : 420;
    const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);

    if (dir > 0) {
      if (track.scrollLeft >= maxScroll - 12) {
        track.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        track.scrollBy({ left: stepWidth, behavior: 'smooth' });
      }
    } else {
      if (track.scrollLeft <= 12) {
        track.scrollTo({ left: maxScroll, behavior: 'smooth' });
      } else {
        track.scrollBy({ left: -stepWidth, behavior: 'smooth' });
      }
    }
  }, []);

  // Auto-play horizontal slider every 4 seconds (loops seamlessly back to start)
  useEffect(() => {
    if (viewMode !== 'slider' || isHovered || filtered.length <= 1) return;
    const timer = setInterval(() => {
      scrollTrack(1);
    }, 4000);
    return () => clearInterval(timer);
  }, [viewMode, isHovered, filtered.length, scrollTrack]);

  // Sync dot indicator while scrolling
  const handleTrackScroll = () => {
    const track = trackRef.current;
    if (!track || filtered.length <= 1) return;
    const maxScroll = Math.max(1, track.scrollWidth - track.clientWidth);
    const ratio = track.scrollLeft / maxScroll;
    const idx = Math.min(filtered.length - 1, Math.round(ratio * (filtered.length - 1)));
    setActiveSlideIdx(idx);
  };

  const jumpToCard = (idx) => {
    const track = trackRef.current;
    if (!track) return;
    const cards = track.querySelectorAll('.colossus-property-card');
    if (cards[idx]) {
      track.scrollTo({ left: cards[idx].offsetLeft, behavior: 'smooth' });
      setActiveSlideIdx(idx);
    }
  };

  return (
    <section className="colossus-featured-section" id="properties">
      <div className="colossus-container">
        {/* Colossus Header: Left Eyebrow + Display Title, Right Action Link */}
        <div className="colossus-section-head">
          <div>
            <p className="colossus-eyebrow">THE CURRENT PORTFOLIO</p>
            <h2 className="colossus-heading-lg">
              Featured <em>Residences</em>
            </h2>
          </div>

          <button
            type="button"
            className="colossus-link-arrow"
            onClick={() => setViewMode((prev) => (prev === 'slider' ? 'all' : 'slider'))}
          >
            <span>{viewMode === 'slider' ? 'VIEW THE FULL COLLECTION' : 'SWITCH TO SLIDER VIEW'}</span>
            <ArrowRight size={16} strokeWidth={1.5} />
          </button>
        </div>

        {/* Category Filter Strip + Slider Controls */}
        <div className="portfolio-controls-bar" id="listings">
          <div className="portfolio-filter-pills" role="tablist" aria-label="Filter Koleksi Apartemen">
            {QUICK_FILTERS.map((cat) => (
              <button
                key={cat}
                type="button"
                role="tab"
                aria-selected={filterState.type === cat}
                className={`colossus-filter-pill ${filterState.type === cat ? 'is-active' : ''}`}
                onClick={() => onFilterChange({ ...filterState, type: cat })}
              >
                {cat === 'Any Type' ? 'ALL RESIDENCES' : cat.toUpperCase()}
              </button>
            ))}

            {(filterState.zone !== 'Any Zone' || filterState.price !== 'Any Price') && (
              <button
                type="button"
                className="colossus-reset-pill"
                onClick={() => onFilterChange({ type: 'Any Type', zone: 'Any Zone', price: 'Any Price' })}
              >
                RESET FILTERS ({filtered.length})
              </button>
            )}
          </div>

          {viewMode === 'slider' && filtered.length > 1 && (
            <div className="portfolio-slider-arrows">
              <button type="button" onClick={() => scrollTrack(-1)} aria-label="Slide Kiri" className="slider-circle-arrow">
                <ChevronLeft size={16} strokeWidth={1.5} />
              </button>
              <button type="button" onClick={() => scrollTrack(1)} aria-label="Slide Kanan" className="slider-circle-arrow">
                <ChevronRight size={16} strokeWidth={1.5} />
              </button>
            </div>
          )}
        </div>

        {/* Property Cards: Auto-Sliding Horizontal Snap Track or Full Editorial Grid */}
        {filtered.length === 0 ? (
          <div className="colossus-empty-state">
            <p>Belum ada unit yang cocok dengan filter tersebut.</p>
            <button
              type="button"
              className="colossus-outline-dark-btn"
              onClick={() => onFilterChange({ type: 'Any Type', zone: 'Any Zone', price: 'Any Price' })}
            >
              TAMPILKAN SEMUA UNIT
            </button>
          </div>
        ) : (
          <div
            onMouseEnter={() => setIsHovered(true)}
            onMouseLeave={() => setIsHovered(false)}
            onTouchStart={() => setIsHovered(true)}
            onTouchEnd={() => setIsHovered(false)}
          >
            <div
              ref={trackRef}
              onScroll={handleTrackScroll}
              className={viewMode === 'slider' ? 'colossus-snap-track' : 'colossus-grid-all'}
            >
              {filtered.map((item) => {
                const waMsg = `Halo, saya tertarik dengan ${item.title} (${item.size} - ${item.price}) di Two Sudirman. Mohon informasi ketersediaan dan jadwal private viewing.`;
                const waUrl = `https://wa.me/${SITE_SETTINGS.whatsapp_number}?text=${encodeURIComponent(waMsg)}`;

                return (
                  <article key={item.id} className="colossus-property-card">
                    <div
                      className="colossus-card-media"
                      onClick={() => onOpenFloorplan && onOpenFloorplan(item.unitSlug, 'gallery')}
                    >
                      <img src={item.image} alt={item.title} loading="lazy" />
                      <span className="colossus-card-tag">{item.tag}</span>
                      <span className="colossus-card-status">{item.status}</span>
                    </div>

                    <div className="colossus-card-content">
                      <div className="colossus-card-price">{item.price}</div>
                      <h3 className="colossus-card-title">{item.title}</h3>
                      <div className="colossus-card-zone">{item.zoneLabel}</div>

                      <div className="colossus-card-specs">
                        <span>
                          <BedDouble size={14} strokeWidth={1.4} />
                          {item.beds} Beds
                        </span>
                        <span>
                          <Bath size={14} strokeWidth={1.4} />
                          {item.baths} Baths
                        </span>
                        <span>
                          <Maximize size={13} strokeWidth={1.4} />
                          {item.size}
                        </span>
                      </div>

                      <div className="colossus-card-actions">
                        <button
                          type="button"
                          className="card-action-link"
                          onClick={() => onOpenFloorplan && onOpenFloorplan(item.unitSlug, 'floorplans')}
                        >
                          FLOOR PLANS &amp; GALLERY
                        </button>
                        <a href={waUrl} target="_blank" rel="noopener noreferrer" className="card-action-wa">
                          INQUIRE <ArrowRight size={13} strokeWidth={1.5} />
                        </a>
                      </div>
                    </div>
                  </article>
                );
              })}
            </div>

            {viewMode === 'slider' && filtered.length > 1 && (
              <div className="portfolio-dots-row">
                <div className="portfolio-dots-list">
                  {filtered.map((item, idx) => (
                    <button
                      key={`dot-${item.id}`}
                      type="button"
                      aria-label={`Slide ke ${item.title}`}
                      className={`portfolio-dot ${activeSlideIdx === idx ? 'is-active' : ''}`}
                      onClick={() => jumpToCard(idx)}
                    />
                  ))}
                </div>
                <span className="portfolio-autoplay-tag">
                  0{activeSlideIdx + 1} / 0{filtered.length}
                </span>
              </div>
            )}
          </div>
        )}
      </div>
    </section>
  );
}
