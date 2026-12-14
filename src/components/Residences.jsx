import React, { useState, useRef, useEffect, useCallback } from 'react';
import { ArrowRight, BedDouble, Bath, Maximize, ChevronLeft, ChevronRight, Image as ImageIcon } from 'lucide-react';
import { useCms } from '../context/CmsContext';

const QUICK_FILTERS = ['Any Type', '2 Bedroom', '3 Bedroom', '4 Bedroom', 'Penthouse'];

export default function Residences({ filterState, onFilterChange, onOpenFloorplan }) {
  const { curatedListings, settings, sections } = useCms();
  const portSec = sections?.portfolio || {};
  const [viewMode, setViewMode] = useState('slider'); // 'slider' | 'all'
  const [activeSlideIdx, setActiveSlideIdx] = useState(0);
  const trackRef = useRef(null);

  const filtered = curatedListings.filter((item) => {
    if (filterState.type !== 'Any Type' && item.category !== filterState.type) return false;
    if (filterState.zone !== 'Any Zone' && item.zoneKey !== filterState.zone) return false;
    if (filterState.price === 'Under 20M' && item.priceNum >= 20) return false;
    if (filterState.price === '20M - 35M' && (item.priceNum < 20 || item.priceNum > 35)) return false;
    if (filterState.price === '35M+' && item.priceNum <= 35) return false;
    return true;
  });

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
    const stepWidth = firstCard ? firstCard.offsetWidth + 28 : 420;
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
    <section className="book-page book-roomtypes-page colossus-featured-section" id="page-3" aria-label="Page 3: Room Types Collection">
      <div className="luxury-ambient luxury-ambient--light" aria-hidden="true">
        <span className="ambient-orb ambient-orb--champagne" />
        <span className="ambient-orb ambient-orb--pearl" />
        <span className="ambient-ring" />
      </div>

      <div className="colossus-container book-foreground-layer">
        <div className="colossus-section-head">
          <div>
            <p className="colossus-eyebrow">{portSec.eyebrow || 'THE RESIDENCES · CLICK ANY ROOM TYPE'}</p>
            <h2 className="colossus-heading-lg">
              Featured <em>Room Types</em>
            </h2>
          </div>

          <button
            type="button"
            className="colossus-link-arrow"
            onClick={() => setViewMode((prev) => (prev === 'slider' ? 'all' : 'slider'))}
          >
            <span>{viewMode === 'slider' ? 'VIEW ALL ROOM TYPES' : 'SWITCH TO SLIDER VIEW'}</span>
            <ArrowRight size={16} strokeWidth={1.5} />
          </button>
        </div>

        <div className="portfolio-controls-bar" id="listings">
          <div className="portfolio-filter-pills" role="tablist" aria-label="Filter Room Types">
            {QUICK_FILTERS.map((cat) => (
              <button
                key={cat}
                type="button"
                role="tab"
                aria-selected={filterState.type === cat}
                className={`colossus-filter-pill ${filterState.type === cat ? 'is-active' : ''}`}
                onClick={() => onFilterChange({ ...filterState, type: cat })}
              >
                {cat === 'Any Type' ? 'ALL ROOM TYPES' : cat.toUpperCase()}
              </button>
            ))}

            {(filterState.zone !== 'Any Zone' || filterState.price !== 'Any Price') && (
              <button
                type="button"
                className="colossus-reset-pill"
                onClick={() => onFilterChange({ type: 'Any Type', zone: 'Any Zone', price: 'Any Price' })}
              >
                RESET ({filtered.length})
              </button>
            )}
          </div>

          {viewMode === 'slider' && filtered.length > 1 && (
            <div className="portfolio-slider-arrows">
              <button type="button" onClick={() => scrollTrack(-1)} aria-label="Previous Room Type" className="slider-circle-arrow">
                <ChevronLeft size={16} strokeWidth={1.5} />
              </button>
              <button type="button" onClick={() => scrollTrack(1)} aria-label="Next Room Type" className="slider-circle-arrow">
                <ChevronRight size={16} strokeWidth={1.5} />
              </button>
            </div>
          )}
        </div>

        {filtered.length === 0 ? (
          <div className="colossus-empty-state">
            <p>No residences match the selected filter.</p>
            <button
              type="button"
              className="colossus-outline-dark-btn"
              onClick={() => onFilterChange({ type: 'Any Type', zone: 'Any Zone', price: 'Any Price' })}
            >
              SHOW ALL ROOM TYPES
            </button>
          </div>
        ) : (
          <div className="portfolio-stage-wrap">
            <div
              ref={trackRef}
              onScroll={handleTrackScroll}
              className={viewMode === 'slider' ? 'colossus-snap-track' : 'colossus-grid-all'}
            >
              {filtered.map((item) => {
                const waMsg = `Halo, saya ingin melihat gambar lengkap & ketersediaan Room Type ${item.title} (${item.size}) di Two Sudirman.`;
                const waUrl = `https://wa.me/${settings.whatsappNumber}?text=${encodeURIComponent(waMsg)}`;

                return (
                  <article key={item.id} className="colossus-property-card room-type-interactive-card">
                    <div
                      className="colossus-card-media"
                      role="button"
                      tabIndex={0}
                      onClick={() => onOpenFloorplan && onOpenFloorplan(item.unitSlug, 'gallery')}
                      onKeyDown={(e) => {
                        if (e.key === 'Enter' && onOpenFloorplan) onOpenFloorplan(item.unitSlug, 'gallery');
                      }}
                    >
                      <img src={item.image} alt={item.title} className="uniform-graded-media" loading="lazy" />
                      <span className="colossus-card-tag">{item.tag}</span>
                      <span className="colossus-card-status">{item.status}</span>
                      <span className="room-click-hint">
                        <ImageIcon size={13} strokeWidth={1.6} />
                        <span>CLICK TO VIEW PHOTOS &amp; PLAN</span>
                      </span>
                    </div>

                    <div className="colossus-card-content">
                      <div className="colossus-card-price">{item.price}</div>
                      <h3
                        className="colossus-card-title room-title-clickable"
                        onClick={() => onOpenFloorplan && onOpenFloorplan(item.unitSlug, 'gallery')}
                      >
                        {item.title}
                      </h3>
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
                          onClick={() => onOpenFloorplan && onOpenFloorplan(item.unitSlug, 'gallery')}
                        >
                          VIEW ROOM PHOTOS &amp; FLOOR PLAN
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
                      aria-label={`Select ${item.title}`}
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
