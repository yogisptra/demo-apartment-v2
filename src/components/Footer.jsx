import React, { useState } from 'react';
import { ArrowRight } from 'lucide-react';
import { SITE_SETTINGS } from '../data/residenceData';

export default function Footer() {
  const [email, setEmail] = useState('');
  const [subscribed, setSubscribed] = useState(false);

  const handleSubscribe = (e) => {
    e.preventDefault();
    if (!email) return;
    setSubscribed(true);
    setEmail('');
    setTimeout(() => setSubscribed(false), 4000);
  };

  return (
    <footer className="colossus-footer">
      <div className="colossus-container">
        <div className="colossus-footer-top">
          {/* Left: Market Insights, Delivered Newsletter */}
          <div className="footer-insights-col">
            <h2 className="footer-insights-title">
              Market<br />
              Insights,<br />
              <em>Delivered</em>
            </h2>
            <p className="footer-insights-desc">
              Curated updates on Two Sudirman Jakarta CBD availability, private viewing openings, and exclusive pre-market releases.
            </p>

            <form onSubmit={handleSubscribe} className="footer-newsletter-form">
              <input
                type="email"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                placeholder="Your email address"
                aria-label="Your email address"
                required
              />
              <button type="submit" aria-label="Subscribe">
                <ArrowRight size={17} strokeWidth={1.5} />
              </button>
            </form>
            {subscribed && (
              <p className="footer-subscribe-msg">Terima kasih — informasi pasar privat akan dikirimkan ke email Anda.</p>
            )}
          </div>

          {/* Right: 4 Clean Uppercase Columns */}
          <div className="footer-columns-grid">
            <div>
              <h3 className="footer-col-label">NAVIGATE</h3>
              <ul className="footer-link-list">
                <li><a href="#home">Home</a></li>
                <li><a href="#properties">Properties</a></li>
                <li><a href="#sanctuary">Sanctuary</a></li>
                <li><a href="#advisory">Advisory</a></li>
              </ul>
            </div>

            <div>
              <h3 className="footer-col-label">COLLECTION</h3>
              <ul className="footer-link-list">
                <li><a href="#listings">2 Bedroom</a></li>
                <li><a href="#listings">3 Bedroom</a></li>
                <li><a href="#listings">4 Bedroom</a></li>
                <li><a href="#listings">Sky Penthouse</a></li>
              </ul>
            </div>

            <div>
              <h3 className="footer-col-label">CONTACT</h3>
              <ul className="footer-info-list">
                <li>{SITE_SETTINGS.office_address}</li>
                <li>
                  <a href={`tel:${SITE_SETTINGS.office_phone.replace(/\s+/g, '')}`}>
                    {SITE_SETTINGS.office_phone}
                  </a>
                </li>
                <li>
                  <a href={`mailto:${SITE_SETTINGS.official_email}`}>
                    {SITE_SETTINGS.official_email}
                  </a>
                </li>
              </ul>
            </div>

            <div>
              <h3 className="footer-col-label">DEVELOPERS</h3>
              <div className="footer-colossus-partners">
                <img
                  src="/assets/images/logo-mitsubishi-clean.svg"
                  alt="Mitsubishi Estate"
                  className="colossus-f-logo colossus-f-logo--lead"
                />
                <div className="colossus-f-sub">
                  <img
                    src="/assets/images/logo-taspen-clean.svg"
                    alt="Taspen Properti Indonesia"
                    className="colossus-f-logo"
                  />
                  <img
                    src="/assets/images/logo-benhil-clean.svg"
                    alt="Benhil Property Development"
                    className="colossus-f-logo"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>

        {/* Bottom Hairline Legal Bar */}
        <div className="colossus-footer-bottom">
          <div className="footer-bottom-brand">
            <span className="colossus-footer-wordmark">TWO SUDIRMAN</span>
            <span className="footer-copyright">{SITE_SETTINGS.copyright_text}</span>
          </div>
          <div className="footer-bottom-legal">
            <a href="#advisory">Private Advisory</a>
            <a href="#contact">Terms &amp; Privacy</a>
            <a href="#sanctuary">Jakarta CBD</a>
          </div>
        </div>
      </div>
    </footer>
  );
}
