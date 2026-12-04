import React from 'react';
import { MessageCircle, CalendarCheck, Building2 } from 'lucide-react';
import { SITE_SETTINGS } from '../data/residenceData';

export default function FloatingWhatsApp() {
  const waUrl = `https://wa.me/${SITE_SETTINGS.whatsapp_number}?text=${encodeURIComponent(
    'Halo, saya tertarik dengan portofolio Two Sudirman Private Residences. Mohon informasi ketersediaan unit.'
  )}`;

  return (
    <>
      <a
        href={waUrl}
        className="floating-wa-btn"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="WhatsApp Private Concierge"
      >
        <MessageCircle size={20} strokeWidth={1.6} />
        <span>PRIVATE CONCIERGE</span>
      </a>

      <div className="mobile-sticky-bar" aria-label="Quick Mobile Navigation">
        <a href="#properties" className="mobile-bar-btn">
          <Building2 size={15} strokeWidth={1.6} />
          <span>Listings</span>
        </a>
        <a href="#contact" className="mobile-bar-btn">
          <CalendarCheck size={15} strokeWidth={1.6} />
          <span>Schedule</span>
        </a>
        <a href={waUrl} target="_blank" rel="noopener noreferrer" className="mobile-bar-btn mobile-bar-btn--wa">
          <MessageCircle size={15} strokeWidth={1.6} />
          <span>WhatsApp</span>
        </a>
      </div>
    </>
  );
}
