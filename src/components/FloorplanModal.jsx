import React, { useState, useEffect } from 'react';
import { X, ChevronLeft, ChevronRight, Image, FileText, Layers, MessageCircle } from 'lucide-react';
import { useCms } from '../context/CmsContext';

export default function FloorplanModal({ isOpen, unitKey = '2br', initialTab = 'floorplans', onClose }) {
  const { unitDetails, settings } = useCms();
  const [activeTab, setActiveTab] = useState(initialTab || 'floorplans');
  const [galIdx, setGalIdx] = useState(0);
  const [fpIdx, setFpIdx] = useState(0);

  const unit = unitDetails[unitKey] || unitDetails['2br-a'] || unitDetails['2br'] || Object.values(unitDetails)[0];

  useEffect(() => {
    if (isOpen) {
      setActiveTab(initialTab || 'floorplans');
      setGalIdx(0);
      setFpIdx(0);
    }
  }, [isOpen, initialTab, unitKey]);

  useEffect(() => {
    const onKeyDown = (e) => {
      if (!isOpen) return;
      if (e.key === 'Escape') onClose();
      if (activeTab === 'gallery') {
        if (e.key === 'ArrowLeft') setGalIdx((prev) => (prev - 1 + unit.gallery.length) % unit.gallery.length);
        if (e.key === 'ArrowRight') setGalIdx((prev) => (prev + 1) % unit.gallery.length);
      }
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [isOpen, activeTab, unit.gallery.length, onClose]);

  if (!isOpen) return null;

  const waMsg = `Halo, saya tertarik menjadwalkan Private Viewing untuk unit ${unit.title} (${unit.size}) di Two Sudirman. Mohon informasi jadwal viewing dan unit yang tersedia.`;
  const waUrl = `https://wa.me/${settings.whatsappNumber}?text=${encodeURIComponent(waMsg)}`;

  return (
    <div
      className="fp-modal-overlay"
      role="dialog"
      aria-modal="true"
      aria-label={`${unit.title} Specifications`}
      onClick={(e) => {
        if (e.target.classList.contains('fp-modal-overlay')) onClose();
      }}
    >
      <div className="fp-modal-box">
        <button type="button" className="fp-modal-close" onClick={onClose} aria-label="Tutup Modal">
          <X size={18} />
        </button>

        <div className="fp-modal-header">
          <span className="colossus-eyebrow">TWO SUDIRMAN · PRIVATE RESIDENCES</span>
          <h3 className="fp-modal-title">{unit.title}</h3>
          <div className="fp-modal-tags">
            <span className="fp-size-tag">{unit.size}</span>
            <span className="fp-zone-tag">{unit.zone}</span>
          </div>
        </div>

        <div className="fp-modal-tabs">
          <button
            type="button"
            className={`fp-modal-tab ${activeTab === 'gallery' ? 'is-active' : ''}`}
            onClick={() => setActiveTab('gallery')}
          >
            <Image size={15} />
            <span>Show Unit Gallery</span>
          </button>
          <button
            type="button"
            className={`fp-modal-tab ${activeTab === 'floorplans' ? 'is-active' : ''}`}
            onClick={() => setActiveTab('floorplans')}
          >
            <FileText size={15} />
            <span>Architectural Floor Plans</span>
          </button>
          <button
            type="button"
            className={`fp-modal-tab ${activeTab === 'views' ? 'is-active' : ''}`}
            onClick={() => setActiveTab('views')}
          >
            <Layers size={15} />
            <span>Skyline Views &amp; Specs</span>
          </button>
        </div>

        {activeTab === 'gallery' && (
          <div className="fp-panel">
            <div className="fp-gallery-viewport">
              <img src={unit.gallery[galIdx]?.src} alt={unit.gallery[galIdx]?.label} />
              <div className="fp-gallery-caption">
                <span>{unit.gallery[galIdx]?.label}</span>
                <span>{galIdx + 1} / {unit.gallery.length}</span>
              </div>
              <button
                type="button"
                className="stage-arrow stage-arrow-prev"
                onClick={() => setGalIdx((prev) => (prev - 1 + unit.gallery.length) % unit.gallery.length)}
                aria-label="Previous Photo"
              >
                <ChevronLeft size={18} />
              </button>
              <button
                type="button"
                className="stage-arrow stage-arrow-next"
                onClick={() => setGalIdx((prev) => (prev + 1) % unit.gallery.length)}
                aria-label="Next Photo"
              >
                <ChevronRight size={18} />
              </button>
            </div>
            <div className="fp-thumbs-strip">
              {unit.gallery.map((thumb, idx) => (
                <button
                  key={thumb.src}
                  type="button"
                  className={`fp-thumb-item ${galIdx === idx ? 'is-active' : ''}`}
                  onClick={() => setGalIdx(idx)}
                >
                  <img src={thumb.src} alt={thumb.label} loading="lazy" />
                </button>
              ))}
            </div>
          </div>
        )}

        {activeTab === 'floorplans' && (
          <div className="fp-panel">
            <div className="fp-plan-pills">
              {unit.floorplans.map((fp, idx) => (
                <button
                  key={fp.name}
                  type="button"
                  className={`fp-plan-pill ${fpIdx === idx ? 'is-active' : ''}`}
                  onClick={() => setFpIdx(idx)}
                >
                  {fp.name}
                </button>
              ))}
            </div>
            <div className="fp-plan-viewport">
              <img src={unit.floorplans[fpIdx]?.src} alt={unit.floorplans[fpIdx]?.name} />
              <div className="fp-plan-label">{unit.floorplans[fpIdx]?.name}</div>
            </div>
          </div>
        )}

        {activeTab === 'views' && (
          <div className="fp-panel">
            <div className="fp-views-grid">
              <div className="fp-view-box">
                <img src={unit.viewImg} alt={unit.viewLabel} />
                <div className="fp-view-caption">{unit.viewLabel}</div>
              </div>
              <div className="fp-specs-box">
                <h4>Architectural Specifications</h4>
                <div className="fp-specs-list">
                  {unit.specs.map((spec) => (
                    <div key={spec.label} className="fp-spec-row">
                      <span>{spec.label}</span>
                      <strong>{spec.val}</strong>
                    </div>
                  ))}
                </div>
              </div>
            </div>
          </div>
        )}

        <div className="fp-modal-footer">
          <a href={waUrl} target="_blank" rel="noopener noreferrer" className="fp-modal-wa-btn">
            <MessageCircle size={16} />
            <span>SCHEDULE PRIVATE VIEWING FOR THIS UNIT</span>
          </a>
        </div>
      </div>
    </div>
  );
}
