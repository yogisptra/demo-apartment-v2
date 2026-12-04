import React, { useState } from 'react';
import { ChevronLeft, ChevronRight, X, ArrowUpRight } from 'lucide-react';
import { DISTRICT_SANCTUARY_CARDS, TRANSIT_MILESTONES } from '../data/residenceData';

export default function Amenities() {
  const [selectedCard, setSelectedCard] = useState(null);
  const [slideIdx, setSlideIdx] = useState(0);

  const openGallery = (card) => {
    setSelectedCard(card);
    setSlideIdx(0);
  };

  return (
    <section className="colossus-district-section" id="sanctuary">
      <div className="colossus-container">
        {/* Colossus Centered Editorial Heading */}
        <div className="district-header-center">
          <p className="colossus-eyebrow">SUDIRMAN CBD SANCTUARY</p>
          <h2 className="colossus-heading-lg">
            Sanctuary &amp; <em>Facilities</em>
          </h2>
          <p className="district-subtext">
            Elevated private club lounges, 50-meter horizon lap pools, and 3.3 hectares of botanical serenity right in Jakarta&apos;s most prestigious business boulevard.
          </p>
        </div>

        {/* 3-Column Tall Portrait Cards (Colossus District Expertise Layout) */}
        <div className="district-cards-grid">
          {DISTRICT_SANCTUARY_CARDS.map((card) => (
            <button
              key={card.id}
              type="button"
              className="district-portrait-card"
              onClick={() => openGallery(card)}
            >
              <img src={card.image} alt={card.title} loading="lazy" />
              <div className="district-card-scrim" />
              <div className="district-card-overlay">
                <span className="district-card-eyebrow">{card.countLabel}</span>
                <h3 className="district-card-title">{card.title}</h3>
                <p className="district-card-desc">{card.desc}</p>
                <span className="district-card-explore">VIEW GALLERY ({card.gallery.length} PHOTOS)</span>
              </div>
            </button>
          ))}
        </div>

        {/* Subtle Interactive Transit Connectivity Bar */}
        <div className="transit-strip-bar">
          {TRANSIT_MILESTONES.map((m) => (
            <a
              key={m.label}
              href={m.url}
              target="_blank"
              rel="noopener noreferrer"
              className="transit-strip-cell"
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

      {/* Inline Gallery Modal when clicking any Sanctuary Card */}
      {selectedCard && (
        <div
          className="fp-modal-overlay"
          role="dialog"
          aria-modal="true"
          onClick={(e) => {
            if (e.target.classList.contains('fp-modal-overlay')) setSelectedCard(null);
          }}
        >
          <div className="fp-modal-box">
            <button type="button" className="fp-modal-close" onClick={() => setSelectedCard(null)} aria-label="Tutup">
              <X size={18} />
            </button>
            <p className="colossus-eyebrow">{selectedCard.countLabel}</p>
            <h3 className="fp-modal-title" style={{ marginBottom: '16px' }}>
              {selectedCard.title}
            </h3>

            <div className="fp-gallery-viewport">
              <img src={selectedCard.gallery[slideIdx].src} alt={selectedCard.gallery[slideIdx].label} />
              <div className="fp-gallery-caption">
                <span>{selectedCard.gallery[slideIdx].label}</span>
                <span>
                  {slideIdx + 1} / {selectedCard.gallery.length}
                </span>
              </div>
              <button
                type="button"
                className="stage-arrow stage-arrow-prev"
                onClick={() => setSlideIdx((p) => (p - 1 + selectedCard.gallery.length) % selectedCard.gallery.length)}
                aria-label="Previous"
              >
                <ChevronLeft size={18} />
              </button>
              <button
                type="button"
                className="stage-arrow stage-arrow-next"
                onClick={() => setSlideIdx((p) => (p + 1) % selectedCard.gallery.length)}
                aria-label="Next"
              >
                <ChevronRight size={18} />
              </button>
            </div>

            <div className="fp-thumbs-strip">
              {selectedCard.gallery.map((g, idx) => (
                <button
                  key={g.src}
                  type="button"
                  className={`fp-thumb-item ${slideIdx === idx ? 'is-active' : ''}`}
                  onClick={() => setSlideIdx(idx)}
                >
                  <img src={g.src} alt={g.label} />
                </button>
              ))}
            </div>
          </div>
        </div>
      )}
    </section>
  );
}
