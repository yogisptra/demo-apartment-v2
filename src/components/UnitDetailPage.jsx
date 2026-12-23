import React, { useState, useEffect, useMemo } from 'react';
import {
  ArrowLeft,
  ArrowRight,
  ChevronLeft,
  ChevronRight,
  BedDouble,
  Bath,
  Maximize,
  Compass,
  MessageCircle,
  CalendarCheck,
  MapPin,
} from 'lucide-react';
import { useCms } from '../context/CmsContext';

export default function UnitDetailPage({ unitSlug, onBack, onSelectUnit, onBookViewing }) {
  const { curatedListings, unitDetails, settings, developerPartners } = useCms();

  const listing = useMemo(() => {
    return (
      curatedListings.find(
        (item) =>
          item.slug === unitSlug ||
          item.id === unitSlug ||
          item.unitSlug === unitSlug
      ) || curatedListings[0]
    );
  }, [curatedListings, unitSlug]);

  const detail = useMemo(() => {
    const key = listing?.slug || listing?.unitSlug || unitSlug;
    return (
      unitDetails[key] ||
      unitDetails[listing?.unitSlug] ||
      unitDetails[unitSlug] ||
      Object.values(unitDetails)[0] ||
      {}
    );
  }, [unitDetails, listing, unitSlug]);

  const gallery = useMemo(() => {
    if (Array.isArray(detail.gallery) && detail.gallery.length) return detail.gallery;
    return [{ src: listing?.image || '/assets/images/show-units/2br/2br_01.jpg', label: listing?.title || 'Show Unit' }];
  }, [detail.gallery, listing]);

  const floorplans = useMemo(() => {
    if (Array.isArray(detail.floorplans) && detail.floorplans.length) return detail.floorplans;
    return [{ name: listing?.size || 'Typical Floor Plan', src: listing?.image || '/assets/images/floorplans/2br-type-a-175sqm.jpg' }];
  }, [detail.floorplans, listing]);

  const specs = Array.isArray(detail.specs) ? detail.specs : [];
  const [galIdx, setGalIdx] = useState(0);
  const [fpIdx, setFpIdx] = useState(0);

  useEffect(() => {
    setGalIdx(0);
    setFpIdx(0);
    window.scrollTo({ top: 0, behavior: 'auto' });
  }, [unitSlug]);

  useEffect(() => {
    const onKeyDown = (e) => {
      if (e.key === 'ArrowLeft') setGalIdx((prev) => (prev - 1 + gallery.length) % gallery.length);
      if (e.key === 'ArrowRight') setGalIdx((prev) => (prev + 1) % gallery.length);
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [gallery.length]);

  const title = listing?.title || detail.title || 'Private Residence';
  const size = listing?.size || detail.size || '';
  const price = listing?.price || detail.startingPrice || '';
  const zoneLabel = listing?.zoneLabel || detail.zone || 'SUDIRMAN CBD';
  const facing = listing?.facing || detail.viewLabel || '';
  const status = listing?.status || 'Available';
  const description =
    detail.description ||
    'Refined private residence crafted with acoustic floor-to-ceiling glazing, private lift access, and bespoke European finishes.';

  const waMsg = `Halo, saya tertarik menjadwalkan Private Viewing untuk unit ${title} (${size}) di Two Sudirman. Mohon informasi ketersediaan dan jadwal kunjungan.`;
  const waUrl = `https://wa.me/${settings.whatsappNumber}?text=${encodeURIComponent(waMsg)}`;

  const otherUnits = curatedListings
    .filter((item) => (item.slug || item.id) !== (listing?.slug || listing?.id))
    .slice(0, 3);

  return (
    <main className="unit-detail-page">
      {/* Top Hero Overview */}
      <section className="unit-detail-hero">
        <div className="colossus-container">
          <div className="unit-detail-topbar">
            <a
              href="/#page-3"
              className="unit-back-link"
              onClick={(e) => {
                e.preventDefault();
                if (onBack) onBack();
              }}
            >
              <ArrowLeft size={15} strokeWidth={1.6} />
              <span>Back to Featured Room Types</span>
            </a>

            <span className="unit-detail-status-pill">{status}</span>
          </div>

          <div className="unit-detail-intro-grid">
            <div className="unit-detail-intro-main">
              <p className="colossus-eyebrow">
                {listing?.code ? `${listing.code} · ` : ''}
                {zoneLabel}
              </p>
              <h1 className="unit-detail-title">{title}</h1>
              <p className="unit-detail-desc">{description}</p>

              <div className="unit-detail-specs-strip">
                {listing?.beds && (
                  <span>
                    <BedDouble size={15} strokeWidth={1.5} />
                    {listing.beds} Bedrooms
                  </span>
                )}
                {listing?.baths && (
                  <span>
                    <Bath size={15} strokeWidth={1.5} />
                    {listing.baths} Bathrooms
                  </span>
                )}
                {size && (
                  <span>
                    <Maximize size={14} strokeWidth={1.5} />
                    {size}
                  </span>
                )}
                {facing && (
                  <span>
                    <Compass size={15} strokeWidth={1.5} />
                    {facing}
                  </span>
                )}
              </div>
            </div>

            <div className="unit-detail-price-box">
              <span className="unit-price-label">STARTING INVESTMENT</span>
              <div className="unit-price-value">{price}</div>
              <div className="unit-price-address">
                <MapPin size={13} strokeWidth={1.5} />
                <span>{settings.officeAddress}</span>
              </div>

              <div className="unit-detail-cta-stack">
                <button
                  type="button"
                  className="apple-pill-primary unit-cta-btn"
                  onClick={() => onBookViewing && onBookViewing()}
                >
                  <CalendarCheck size={15} strokeWidth={1.6} />
                  <span>Schedule Private Viewing</span>
                </button>
                <a
                  href={waUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="apple-pill-outline unit-cta-btn"
                >
                  <MessageCircle size={15} strokeWidth={1.6} />
                  <span>Inquire via WhatsApp</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Show Unit Gallery Section */}
      <section className="unit-detail-section">
        <div className="colossus-container">
          <div className="unit-section-header">
            <div>
              <p className="colossus-eyebrow">INTERIOR ARCHITECTURE</p>
              <h2 className="unit-section-title">
                Show Unit <em>Gallery</em>
              </h2>
            </div>
            <span className="unit-gallery-counter">
              {String(galIdx + 1).padStart(2, '0')} / {String(gallery.length).padStart(2, '0')}
            </span>
          </div>

          <div className="unit-gallery-stage">
            <img
              src={gallery[galIdx]?.src}
              alt={gallery[galIdx]?.label || title}
              className="uniform-graded-media"
            />
            <div className="unit-gallery-caption-bar">
              <span>{gallery[galIdx]?.label || title}</span>
            </div>
            {gallery.length > 1 && (
              <>
                <button
                  type="button"
                  className="stage-arrow stage-arrow-prev"
                  onClick={() => setGalIdx((prev) => (prev - 1 + gallery.length) % gallery.length)}
                  aria-label="Previous Photo"
                >
                  <ChevronLeft size={20} />
                </button>
                <button
                  type="button"
                  className="stage-arrow stage-arrow-next"
                  onClick={() => setGalIdx((prev) => (prev + 1) % gallery.length)}
                  aria-label="Next Photo"
                >
                  <ChevronRight size={20} />
                </button>
              </>
            )}
          </div>

          {gallery.length > 1 && (
            <div className="unit-gallery-thumbs">
              {gallery.map((thumb, idx) => (
                <button
                  key={`${thumb.src}-${idx}`}
                  type="button"
                  className={`unit-thumb-btn ${galIdx === idx ? 'is-active' : ''}`}
                  onClick={() => setGalIdx(idx)}
                >
                  <img src={thumb.src} alt={thumb.label} loading="lazy" />
                </button>
              ))}
            </div>
          )}
        </div>
      </section>

      {/* Architectural Floor Plans + Skyline View & Specs */}
      <section className="unit-detail-section unit-detail-section--alt">
        <div className="colossus-container">
          <div className="unit-plan-specs-grid">
            {/* Floor Plan Column */}
            <div className="unit-plan-card">
              <p className="colossus-eyebrow">SPATIAL LAYOUT</p>
              <h2 className="unit-section-title">
                Architectural <em>Floor Plans</em>
              </h2>

              <div className="fp-plan-pills" style={{ marginTop: '18px' }}>
                {floorplans.map((fp, idx) => (
                  <button
                    key={`${fp.name}-${idx}`}
                    type="button"
                    className={`fp-plan-pill ${fpIdx === idx ? 'is-active' : ''}`}
                    onClick={() => setFpIdx(idx)}
                  >
                    {fp.name}
                  </button>
                ))}
              </div>

              <div className="unit-plan-canvas">
                <img
                  src={floorplans[fpIdx]?.src}
                  alt={floorplans[fpIdx]?.name || 'Floor Plan'}
                />
                <div className="unit-plan-caption">{floorplans[fpIdx]?.name}</div>
              </div>
            </div>

            {/* Skyline View & Technical Specs Column */}
            <div className="unit-specs-col">
              <p className="colossus-eyebrow">ORIENTATION &amp; CRAFTSMANSHIP</p>
              <h2 className="unit-section-title">
                Skyline View &amp; <em>Specifications</em>
              </h2>

              <div className="unit-view-card">
                <img
                  src={detail.viewImg || listing?.image}
                  alt={detail.viewLabel || facing || title}
                />
                <div className="unit-view-caption">
                  {detail.viewLabel || facing || 'Panoramic Sudirman Skyline Outlook'}
                </div>
              </div>

              {specs.length > 0 && (
                <div className="unit-specs-table">
                  {specs.map((spec) => (
                    <div key={spec.label} className="unit-spec-row">
                      <span>{spec.label}</span>
                      <strong>{spec.val}</strong>
                    </div>
                  ))}
                </div>
              )}
            </div>
          </div>
        </div>
      </section>

      {/* Explore Other Residences */}
      {otherUnits.length > 0 && (
        <section className="unit-detail-section">
          <div className="colossus-container">
            <div className="unit-section-header">
              <div>
                <p className="colossus-eyebrow">CONTINUE EXPLORING</p>
                <h2 className="unit-section-title">
                  Other <em>Residences</em>
                </h2>
              </div>
              <a
                href="/#page-3"
                className="colossus-link-arrow"
                onClick={(e) => {
                  e.preventDefault();
                  if (onBack) onBack();
                }}
              >
                <span>ALL ROOM TYPES</span>
                <ArrowRight size={15} strokeWidth={1.6} />
              </a>
            </div>

            <div className="unit-other-grid">
              {otherUnits.map((item) => {
                const targetSlug = item.slug || item.id || item.unitSlug;
                return (
                  <a
                    key={item.id}
                    href={`/residences/${targetSlug}`}
                    className="unit-other-card"
                    onClick={(e) => {
                      e.preventDefault();
                      if (onSelectUnit) onSelectUnit(targetSlug);
                    }}
                  >
                    <div className="unit-other-img">
                      <img src={item.image} alt={item.title} loading="lazy" />
                    </div>
                    <div className="unit-other-meta">
                      <span className="unit-other-size">{item.size} &middot; {item.zoneKey}</span>
                      <h3>{item.title}</h3>
                      <span className="unit-other-price">{item.price}</span>
                    </div>
                  </a>
                );
              })}
            </div>
          </div>
        </section>
      )}

      {/* Clean Footer Strip */}
      <footer className="page6-backcover-footer">
        <div className="colossus-container page6-footer-inner">
          <div className="page6-footer-left">
            <span className="colossus-footer-wordmark">{settings.brandName}</span>
            <span className="page6-footer-copy">{settings.copyrightText}</span>
          </div>

          <div className="page6-footer-logos">
            {developerPartners.map((dev) => (
              <img key={dev.name} src={dev.logo} alt={dev.name} />
            ))}
          </div>
        </div>
      </footer>
    </main>
  );
}
