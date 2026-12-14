import React from 'react';
import { MessageCircle, CalendarCheck, Building2 } from 'lucide-react';
import { useCms } from '../context/CmsContext';

export default function FloatingWhatsApp({ activePage = 'page-1', onNavigate }) {
  const { settings } = useCms();
  const waUrl = `https://wa.me/${settings.whatsappNumber}?text=${encodeURIComponent(
    'Halo, saya tertarik dengan portofolio Two Sudirman Private Residences. Mohon informasi ketersediaan unit.'
  )}`;
  const bookUrl = settings.bookLinkUrl || '#page-6';
  const bookExternal = bookUrl.startsWith('http');
  const onBookPage = activePage === 'page-6';

  const handleNav = (e, target) => {
    if (target && target.startsWith('#') && onNavigate) {
      e.preventDefault();
      onNavigate(target);
    }
  };

  return (
    <>
      {/* Desktop: Slim single concierge WhatsApp pill bottom-right; cleanly hides on Page 6 */}
      <div className={`floating-concierge-dock ${onBookPage ? 'is-hidden-on-page6' : ''}`}>
        <a
          href={waUrl}
          className="floating-wa-btn"
          target="_blank"
          rel="noopener noreferrer"
          aria-label="WhatsApp Private Concierge"
        >
          <MessageCircle size={16} strokeWidth={1.6} />
          <span>WHATSAPP CONCIERGE</span>
        </a>
      </div>

      {/* Mobile Bottom Sticky Bar */}
      <div className="mobile-sticky-bar" aria-label="Quick Mobile Navigation">
        <a href="#page-3" onClick={(e) => handleNav(e, '#page-3')} className="mobile-bar-btn">
          <Building2 size={14} strokeWidth={1.6} />
          <span>Units</span>
        </a>
        <a
          href={bookExternal ? bookUrl : '#page-6'}
          target={bookExternal ? '_blank' : undefined}
          rel={bookExternal ? 'noopener noreferrer' : undefined}
          onClick={(e) => (!bookExternal ? handleNav(e, '#page-6') : undefined)}
          className="mobile-bar-btn"
        >
          <CalendarCheck size={14} strokeWidth={1.6} />
          <span>Book</span>
        </a>
        <a href={waUrl} target="_blank" rel="noopener noreferrer" className="mobile-bar-btn mobile-bar-btn--wa">
          <MessageCircle size={14} strokeWidth={1.6} />
          <span>WhatsApp</span>
        </a>
      </div>
    </>
  );
}
