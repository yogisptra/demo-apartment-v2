import React, { useState } from 'react';
import { Phone, Mail, MessageCircle, CheckCircle2, CalendarCheck, ArrowDown, ArrowRight } from 'lucide-react';
import { useCms, postApiEnquiry, postApiNewsletter } from '../context/CmsContext';

export default function CtaEnquiry({ onNavigate }) {
  const { settings, sections, developerPartners } = useCms();
  const contactSec = sections?.contact || {};
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [interest, setInterest] = useState('Buying · 2 Bedroom Residence');
  const [schedule, setSchedule] = useState('');
  const [toastVisible, setToastVisible] = useState(false);

  const [newsEmail, setNewsEmail] = useState('');
  const [subscribed, setSubscribed] = useState(false);

  const bookHref = settings.bookLinkUrl || '#booking-form';
  const bookExternal = bookHref.startsWith('http');
  const waHref = `https://wa.me/${settings.whatsappNumber}?text=${encodeURIComponent(
    'Halo, saya ingin menjadwalkan Private Viewing dan mendapatkan informasi portofolio Two Sudirman.'
  )}`;

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!name || !phone) return;

    await postApiEnquiry({
      name,
      email,
      phone,
      interest,
      preferred_schedule: schedule,
    });

    const lines = [
      '🏢 *Two Sudirman – Private Portfolio Inquiry*',
      '━━━━━━━━━━━━━━━━━━━━',
      `👤 *Nama:* ${name}`,
      `📱 *WhatsApp:* ${phone}`,
      email ? `✉️ *Email:* ${email}` : null,
      `🏠 *Minat Unit:* ${interest}`,
      schedule ? `📅 *Catatan / Jadwal:* ${schedule}` : null,
      '━━━━━━━━━━━━━━━━━━━━',
      'Mohon informasi ketersediaan unit dan jadwal private viewing di Marketing Gallery.',
    ].filter(Boolean);

    const waUrl = `https://wa.me/${settings.whatsappNumber}?text=${encodeURIComponent(lines.join('\n'))}`;

    setToastVisible(true);
    setTimeout(() => {
      window.open(waUrl, '_blank', 'noopener,noreferrer');
    }, 500);

    setTimeout(() => setToastVisible(false), 5000);

    setName('');
    setEmail('');
    setPhone('');
    setSchedule('');
  };

  const handleSubscribe = async (e) => {
    e.preventDefault();
    if (!newsEmail) return;
    await postApiNewsletter(newsEmail);
    setSubscribed(true);
    setNewsEmail('');
    setTimeout(() => setSubscribed(false), 4000);
  };

  const handleNavClick = (e, href) => {
    if (href && href.startsWith('#') && onNavigate) {
      e.preventDefault();
      onNavigate(href);
    }
  };

  return (
    <section className="book-page book-contact-page" id="page-6" aria-label="Page 6: Book Private Viewing & WhatsApp Concierge">
      <div className="luxury-ambient luxury-ambient--light" aria-hidden="true">
        <span className="ambient-orb ambient-orb--champagne" />
        <span className="ambient-orb ambient-orb--pearl" />
        <span className="ambient-ring" />
      </div>

      <div className="page6-fullframe book-foreground-layer">
        <div className="colossus-container page6-main-area">
          <div className="page6-spread-grid">
            {/* Left Column: Symmetrical Book Link + Aligned WhatsApp Concierge + Contact */}
            <div className="page6-left-col">
              <p className="colossus-eyebrow">{contactSec.eyebrow || 'PRIVATE CONSULTATION'}</p>
              <h2 className="colossus-heading-lg">
                {contactSec.title || 'Book Your'}<br />
                <em>{contactSec.italic_part || 'Private Viewing'}</em>
              </h2>
              <p className="colossus-contact-sub">
                {contactSec.subtitle ||
                  'Schedule an intimate private tour of the Two Sudirman Marketing Gallery or connect directly with our WhatsApp Concierge.'}
              </p>

              <div className="page6-action-pair">
                <a
                  href={bookExternal ? bookHref : '#booking-form'}
                  target={bookExternal ? '_blank' : undefined}
                  rel={bookExternal ? 'noopener noreferrer' : undefined}
                  onClick={(e) => {
                    if (!bookExternal) {
                      e.preventDefault();
                      const el = document.getElementById('c-name');
                      if (el) el.focus();
                    }
                  }}
                  className="page6-book-btn"
                >
                  <CalendarCheck size={15} strokeWidth={1.6} />
                  <span>BOOK APPOINTMENT</span>
                  <ArrowDown size={13} strokeWidth={1.6} />
                </a>

                <a
                  href={waHref}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="page6-wa-btn"
                >
                  <MessageCircle size={15} strokeWidth={1.7} />
                  <span>WHATSAPP CONCIERGE</span>
                </a>
              </div>

              <div className="colossus-direct-links">
                <a href={`tel:${settings.officePhone.replace(/\s+/g, '')}`} className="direct-link-row">
                  <Phone size={15} strokeWidth={1.5} />
                  <span>{settings.officePhone}</span>
                </a>
                <a href={`mailto:${settings.officialEmail}`} className="direct-link-row">
                  <Mail size={15} strokeWidth={1.5} />
                  <span>{settings.officialEmail}</span>
                </a>
                <a href={waHref} target="_blank" rel="noopener noreferrer" className="direct-link-row">
                  <MessageCircle size={15} strokeWidth={1.5} />
                  <span>{settings.whatsappDisplay} &bull; {settings.officeAddress}</span>
                </a>
              </div>
            </div>

            {/* Right Column: Private Viewing Form */}
            <form id="booking-form" onSubmit={handleSubmit} className="colossus-contact-form page6-form-card">
              <div className="colossus-form-field">
                <label htmlFor="c-name">FULL NAME</label>
                <input
                  id="c-name"
                  type="text"
                  value={name}
                  onChange={(e) => setName(e.target.value)}
                  placeholder="Bapak / Ibu..."
                  required
                />
              </div>

              <div className="colossus-form-row">
                <div className="colossus-form-field">
                  <label htmlFor="c-email">EMAIL</label>
                  <input
                    id="c-email"
                    type="email"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder="nama@domain.com"
                  />
                </div>
                <div className="colossus-form-field">
                  <label htmlFor="c-phone">WHATSAPP NUMBER</label>
                  <input
                    id="c-phone"
                    type="tel"
                    value={phone}
                    onChange={(e) => setPhone(e.target.value)}
                    placeholder="0812..."
                    required
                  />
                </div>
              </div>

              <div className="colossus-form-row">
                <div className="colossus-form-field">
                  <label htmlFor="c-interest">I&apos;M INTERESTED IN</label>
                  <select id="c-interest" value={interest} onChange={(e) => setInterest(e.target.value)}>
                    <option value="Buying · 2 Bedroom Residence">Buying · 2 Bedroom Residence</option>
                    <option value="Buying · 3 Bedroom Residence">Buying · 3 Bedroom Residence</option>
                    <option value="Buying · 4 Bedroom Apex Suite">Buying · 4 Bedroom Apex Suite</option>
                    <option value="Buying · Presidential Sky Penthouse">Buying · Presidential Sky Penthouse</option>
                    <option value="Private Gallery Tour">Private Gallery Viewing</option>
                  </select>
                </div>
                <div className="colossus-form-field">
                  <label htmlFor="c-schedule">PREFERRED DATE / TIME</label>
                  <input
                    id="c-schedule"
                    type="text"
                    value={schedule}
                    onChange={(e) => setSchedule(e.target.value)}
                    placeholder="Saturday 14:00 WIB / Flexible"
                  />
                </div>
              </div>

              <button type="submit" className="colossus-submit-dark-pill">
                {contactSec.cta_text || 'CONFIRM BOOKING & OPEN WHATSAPP'}
              </button>
            </form>
          </div>
        </div>

        {/* Sleek Integrated Book Back-Cover Footer Strip */}
        <footer className="page6-backcover-footer">
          <div className="colossus-container page6-footer-inner">
            <div className="page6-footer-left">
              <span className="colossus-footer-wordmark">{settings.brandName}</span>
              <span className="page6-footer-copy">{settings.copyrightText}</span>
            </div>

            <div className="page6-footer-nav">
              <a href="#page-1" onClick={(e) => handleNavClick(e, '#page-1')}>01 Cover</a>
              <a href="#page-2" onClick={(e) => handleNavClick(e, '#page-2')}>02 Location</a>
              <a href="#page-3" onClick={(e) => handleNavClick(e, '#page-3')}>03 Room Types</a>
              <a href="#page-4" onClick={(e) => handleNavClick(e, '#page-4')}>04 Facilities</a>
              <a href="#page-5" onClick={(e) => handleNavClick(e, '#page-5')}>05 Consultants</a>
            </div>

            <div className="page6-footer-right">
              <form onSubmit={handleSubscribe} className="page6-newsletter-mini">
                <input
                  type="email"
                  value={newsEmail}
                  onChange={(e) => setNewsEmail(e.target.value)}
                  placeholder="Market insights email..."
                  aria-label="Newsletter email"
                  required
                />
                <button type="submit" aria-label="Subscribe">
                  <ArrowRight size={14} strokeWidth={1.6} />
                </button>
              </form>
              {subscribed && <span className="page6-sub-done">Subscribed</span>}
              <div className="page6-footer-logos">
                {developerPartners.map((dev) => (
                  <img key={dev.name} src={dev.logo} alt={dev.name} />
                ))}
              </div>
            </div>
          </div>
        </footer>
      </div>

      {toastVisible && (
        <div className="toast-notify show" role="status">
          <CheckCircle2 size={18} />
          <span>Data tercatat. Menghubungkan Anda ke WhatsApp Concierge...</span>
        </div>
      )}
    </section>
  );
}
