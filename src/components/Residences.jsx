import React, { useState, useRef } from 'react';
import { ArrowRight } from 'lucide-react';
import { useCms } from '../context/CmsContext';
import { useInViewReveal } from '../utils/scrollParallax';

const QUICK_FILTERS = ['Any Type', '2 Bedroom', '3 Bedroom', '4 Bedroom', 'Penthouse'];

function pickFourFeatured(listings) {
  const explicitlyFeatured = listings.filter((item) => item.isFeatured);
  if (explicitlyFeatured.length >= 4) {
    return explicitlyFeatured.slice(0, 4);
  }

  const featured = [...explicitlyFeatured];
  const seenCategories = new Set(featured.map((f) => f.category));

  for (const item of listings) {
    if (!seenCategories.has(item.category)) {
      seenCategories.add(item.category);
      featured.push(item);
    }
    if (featured.length === 4) break;
  }
  if (featured.length < 4) {
    for (const item of listings) {
      if (!featured.some((f) => f.id === item.id)) {
        featured.push(item);
      }
      if (featured.length === 4) break;
    }
  }
  return featured;
}

export default function Residences({ filterState, onFilterChange, onOpenDetail }) {
  const { curatedListings, settings, sections } = useCms();
  const portSec = sections?.portfolio || {};
  const [showAll, setShowAll] = useState(false);
  const sectionRef = useRef(null);
  const isInView = useInViewReveal(sectionRef, 0.1);

  const filtered = curatedListings.filter((item) => {
    if (filterState.type !== 'Any Type' && item.category !== filterState.type) return false;
    if (filterState.zone !== 'Any Zone' && item.zoneKey !== filterState.zone) return false;
    if (filterState.price === 'Under 20M' && item.priceNum >= 20) return false;
    if (filterState.price === '20M - 35M' && (item.priceNum < 20 || item.priceNum > 35)) return false;
    if (filterState.price === '35M+' && item.priceNum <= 35) return false;
    return true;
  });

  const isDefaultAll =
    filterState.type === 'Any Type' &&
    filterState.zone === 'Any Zone' &&
    filterState.price === 'Any Price';

  const displayedListings =
    !showAll && isDefaultAll ? pickFourFeatured(filtered) : filtered;

  return (
    <section
      ref={sectionRef}
      className={`book-page book-roomtypes-page colossus-featured-section ${isInView ? 'is-in-view' : ''}`}
      id="page-3"
      aria-label="Page 3: Featured Room Types Collection"
    >
      <div className="colossus-container book-foreground-layer">
        <div className="colossus-section-head">
          <div>
            <p className="colossus-eyebrow">{portSec.eyebrow || 'THE CURRENT PORTFOLIO'}</p>
            <h2 className="colossus-heading-lg">
              Featured <em>Room Types</em>
            </h2>
          </div>

          {filtered.length > 4 && isDefaultAll && (
            <button
              type="button"
              className="colossus-link-arrow"
              onClick={() => setShowAll((prev) => !prev)}
            >
              <span>{showAll ? 'SHOW 4 FEATURED' : `VIEW ALL (${filtered.length})`}</span>
              <ArrowRight size={16} strokeWidth={1.5} />
            </button>
          )}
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
                onClick={() => {
                  setShowAll(false);
                  onFilterChange({ ...filterState, type: cat });
                }}
              >
                {cat === 'Any Type' ? 'FEATURED' : cat.toUpperCase()}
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
        </div>
      </div>

      {displayedListings.length === 0 ? (
        <div className="colossus-container">
          <div className="colossus-empty-state">
            <p>No residences match the selected filter.</p>
            <button
              type="button"
              className="colossus-outline-dark-btn"
              onClick={() => onFilterChange({ type: 'Any Type', zone: 'Any Zone', price: 'Any Price' })}
            >
              SHOW FEATURED ROOM TYPES
            </button>
          </div>
        </div>
      ) : (
        <div className="apple-bento-grid">
          {displayedListings.map((item, idx) => {
            const targetSlug = item.slug || item.id || item.unitSlug;
            const detailUrl = `/residences/${encodeURIComponent(targetSlug)}`;
            const waMsg = `Halo, saya ingin melihat detail & ketersediaan Room Type ${item.title} (${item.size}) di Two Sudirman.`;
            const waUrl = `https://wa.me/${settings.whatsappNumber}?text=${encodeURIComponent(waMsg)}`;

            return (
              <article
                key={item.id}
                className="apple-bento-tile"
                style={{ transitionDelay: `${Math.min(idx, 5) * 75}ms` }}
                onClick={() => onOpenDetail && onOpenDetail(targetSlug)}
              >
                <div className="apple-tile-media">
                  <img
                    src={item.image}
                    alt={item.title}
                    loading="lazy"
                  />
                </div>
                <div className="apple-tile-fade" aria-hidden="true" />

                <div className="apple-tile-header">
                  <h3 className="apple-tile-title">{item.title}</h3>
                  <p className="apple-tile-subtitle">
                    {item.size} &middot; {item.price}
                  </p>

                  <div className="apple-tile-actions">
                    <a
                      href={detailUrl}
                      className="apple-pill-primary"
                      onClick={(e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        if (onOpenDetail) onOpenDetail(targetSlug);
                      }}
                    >
                      View Detail
                    </a>
                    <a
                      href={waUrl}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="apple-pill-outline"
                      onClick={(e) => e.stopPropagation()}
                    >
                      Inquire
                    </a>
                  </div>
                </div>
              </article>
            );
          })}
        </div>
      )}
    </section>
  );
}
