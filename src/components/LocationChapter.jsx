import React, { useRef } from 'react';
import { ArrowUpRight, MapPin } from 'lucide-react';
import { useCms } from '../context/CmsContext';
import { useScrollParallaxItems, useInViewReveal } from '../utils/scrollParallax';

export default function LocationChapter() {
  const { settings, sections, transitMilestones } = useCms();
  const locSec = sections?.location || {};
  const sectionRef = useRef(null);
  const imageRef = useRef(null);
  const isInView = useInViewReveal(sectionRef, 0.14);

  useScrollParallaxItems(
    () => [
      {
        container: sectionRef.current,
        media: imageRef.current,
        mediaRange: 18,
        scaleFrom: 1.12,
        scaleTo: 1.02,
      },
    ],
    []
  );

  const address = settings?.officeAddress || 'Jl. Jend. Sudirman Kav. 2, Jakarta Pusat 10220, Indonesia';
  const mapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`Two Sudirman ${address}`)}`;
  const visualImage = locSec.image_path || '/assets/images/location-aerial.jpg';

  return (
    <section
      ref={sectionRef}
      className={`book-page book-location-showcase ${isInView ? 'is-in-view' : ''}`}
      id="page-2"
      aria-label="Two Sudirman Location & Connectivity"
    >
      <div className="colossus-container location-showcase-grid">
        {/* Left: Framed Aerial Sudirman Axis Visual with Scroll Parallax */}
        <div className="location-visual-frame">
          <div className="location-visual-mask">
            <img
              ref={imageRef}
              src={visualImage}
              alt="Two Sudirman Aerial Location at Sudirman Kav. 2"
              className="uniform-graded-media"
              loading="lazy"
            />
          </div>
          <div className="location-visual-scrim" />

          <div className="location-visual-badge">
            <MapPin size={14} strokeWidth={1.6} />
            <span>{address}</span>
          </div>

          <a
            href={mapsUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="location-visual-map-cta"
          >
            <span>OPEN GOOGLE MAPS</span>
            <ArrowUpRight size={14} strokeWidth={1.6} />
          </a>
        </div>

        {/* Right: Editorial Heading & 2x2 Transit Connectivity Grid */}
        <div className="location-editorial-col">
          <div className="location-editorial-head">
            <p className="colossus-eyebrow colossus-eyebrow--light">
              {locSec.eyebrow || 'SUDIRMAN GOLDEN TRIANGLE'}
            </p>
            <h2 className="location-showcase-heading">
              {locSec.title || 'The Epicenter of'}{' '}
              <em>{locSec.italic_part || 'Sudirman CBD'}</em>
            </h2>
            <p className="location-showcase-copy">
              {locSec.subtitle ||
                "Positioned directly at Kav. 2 with immediate walking access to Dukuh Atas multimodal transit (MRT, LRT, Airport Rail Link) and Jakarta's premier financial corridor."}
            </p>
          </div>

          <div className="location-transit-grid">
            {transitMilestones.map((m, idx) => (
              <a
                key={m.label}
                href={m.url}
                target="_blank"
                rel="noopener noreferrer"
                className="location-transit-card"
                style={{ transitionDelay: `${idx * 75}ms` }}
              >
                <div className="location-transit-top">
                  <span className="transit-mins">{m.mins}</span>
                  <ArrowUpRight size={15} strokeWidth={1.5} className="transit-arrow" />
                </div>
                <span className="transit-place">{m.label}</span>
              </a>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}
