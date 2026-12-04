import React, { useState } from 'react';
import { Phone, Mail, MessageCircle, CheckCircle2 } from 'lucide-react';
import { SITE_SETTINGS } from '../data/residenceData';

export default function CtaEnquiry() {
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [interest, setInterest] = useState('Buying · 2 Bedroom Residence');
  const [schedule, setSchedule] = useState('');
  const [toastVisible, setToastVisible] = useState(false);

  const handleSubmit = (e) => {
    e.preventDefault();
    if (!name || !phone) return;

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

    const waUrl = `https://wa.me/${SITE_SETTINGS.whatsapp_number}?text=${encodeURIComponent(lines.join('\n'))}`;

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

  return (
    <>
      {/* Colossus Full-Bleed Architectural Skyline Banner */}
      <section className="colossus-banner-break" aria-label="Jakarta CBD Skyline View">
        <img
          src="/assets/images/cta-bg-real.webp"
          alt="Two Sudirman Jakarta CBD Twilight Horizon"
          loading="lazy"
        />
        <div className="banner-break-scrim" />
        <div className="colossus-container banner-break-caption">
          <p className="colossus-eyebrow colossus-eyebrow--light">BESPOKE CBD LIVING</p>
          <h2>
            Serene Living Above <em>Jakarta&apos;s Horizon</em>
          </h2>
        </div>
      </section>

      {/* Colossus Minimal Editorial Private Consultation Form */}
      <section className="colossus-contact-section" id="contact">
        <div className="colossus-container">
          <div className="colossus-contact-grid">
            <div className="colossus-contact-left">
              <p className="colossus-eyebrow">PRIVATE CONSULTATION</p>
              <h2 className="colossus-heading-lg">
                Begin a<br />
                <em>Conversation</em>
              </h2>
              <p className="colossus-contact-sub">
                Confidential, and without obligation. Jadwalkan kunjungan privat Anda ke Marketing Gallery Two Sudirman atau diskusikan preferensi unit langsung melalui WhatsApp.
              </p>

              <div className="colossus-direct-links">
                <a href={`tel:${SITE_SETTINGS.office_phone.replace(/\s+/g, '')}`} className="direct-link-row">
                  <Phone size={15} strokeWidth={1.5} />
                  <span>{SITE_SETTINGS.office_phone}</span>
                </a>
                <a href={`mailto:${SITE_SETTINGS.official_email}`} className="direct-link-row">
                  <Mail size={15} strokeWidth={1.5} />
                  <span>{SITE_SETTINGS.official_email}</span>
                </a>
                <a
                  href={`https://wa.me/${SITE_SETTINGS.whatsapp_number}?text=${encodeURIComponent('Halo, saya ingin berkonsultasi mengenai portofolio Two Sudirman.')}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="direct-link-row"
                >
                  <MessageCircle size={15} strokeWidth={1.5} />
                  <span>{SITE_SETTINGS.whatsapp_display}</span>
                </a>
              </div>
            </div>

            <form onSubmit={handleSubmit} className="colossus-contact-form">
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
                  <label htmlFor="c-phone">WHATSAPP / PHONE</label>
                  <input
                    id="c-phone"
                    type="tel"
                    value={phone}
                    onChange={(e) => setPhone(e.target.value)}
                    placeholder="+62 812..."
                    required
                  />
                </div>
              </div>

              <div className="colossus-form-field">
                <label htmlFor="c-interest">I AM INTERESTED IN</label>
                <select
                  id="c-interest"
                  value={interest}
                  onChange={(e) => setInterest(e.target.value)}
                >
                  <option value="Buying · 2 Bedroom Residence">Buying · 2 Bedroom Residence (175–192 sqm)</option>
                  <option value="Buying · 3 Bedroom Executive">Buying · 3 Bedroom Executive (230–280 sqm)</option>
                  <option value="Buying · 4 Bedroom Apex">Buying · 4 Bedroom Apex (308–380 sqm)</option>
                  <option value="Buying · Presidential Sky Penthouse">Buying · Presidential Sky Penthouse</option>
                  <option value="Investment & Pre-Launch Advisory">Investment &amp; Private Advisory</option>
                </select>
              </div>

              <div className="colossus-form-field">
                <label htmlFor="c-msg">PREFERRED SCHEDULE / MESSAGE</label>
                <input
                  id="c-msg"
                  type="text"
                  value={schedule}
                  onChange={(e) => setSchedule(e.target.value)}
                  placeholder="Contoh: Sabtu 14:00 WIB — Mohon info floorplan high zone"
                />
              </div>

              <div className="colossus-form-submit-wrap">
                <button type="submit" className="colossus-submit-dark-pill">
                  REQUEST PRIVATE CONSULTATION
                </button>
              </div>
            </form>
          </div>
        </div>
      </section>

      <div className={`cta-toast ${toastVisible ? 'is-visible' : ''}`} role="status">
        <CheckCircle2 size={17} />
        <span>Membuka WhatsApp Official untuk konfirmasi jadwal private viewing...</span>
      </div>
    </>
  );
}
