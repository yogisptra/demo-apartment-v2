import React, { useState } from 'react';
import { ArrowRight } from 'lucide-react';
import { useCms, postApiNewsletter } from '../context/CmsContext';

export default function Footer() {
  const { settings, developerPartners } = useCms();
  const [email, setEmail] = useState('');
  const [subscribed, setSubscribed] = useState(false);
  const leadDev = developerPartners[0];
  const subDevs = developerPartners.slice(1);

  const handleSubscribe = async (e) => {
    e.preventDefault();
    if (!email) return;
    await postApiNewsletter(email);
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
              {settings.footerInsightsDesc ||
                'Curated updates on Two Sudirman Jakarta CBD availability, private viewing openings, and exclusive pre-market releases.'}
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

          {/* Right: 4 Clean Uppercase Book Chapter & Contact Columns */}
          <div className="footer-columns-grid">
            <div>
              <h3 className="footer-col-label">CHAPTERS</h3>
              <ul className="footer-link-list">
                <li><a href="#page-1">01 · Cover</a></li>
                <li><a href="#page-2">02 · Location</a></li>
                <li><a href="#page-3">03 · Room Types</a></li>
                <li><a href="#page-4">04 · Facilities</a></li>
                <li><a href="#page-5">05 · Consultants</a></li>
                <li><a href="#page-6">06 · Book &amp; WA</a></li>
              </ul>
            </div>

            <div>
              <h3 className="footer-col-label">ROOM TYPES</h3>
              <ul className="footer-link-list">
                <li><a href="#page-3">2 Bedroom</a></li>
                <li><a href="#page-3">3 Bedroom</a></li>
                <li><a href="#page-3">4 Bedroom</a></li>
                <li><a href="#page-3">Sky Penthouse</a></li>
              </ul>
            </div>

            <div>
              <h3 className="footer-col-label">CONTACT &amp; BOOK</h3>
              <ul className="footer-info-list">
                <li>{settings.officeAddress}</li>
                <li>
                  <a href={`tel:${settings.officePhone.replace(/\s+/g, '')}`}>
                    {settings.officePhone}
                  </a>
                </li>
                <li>
                  <a href={`mailto:${settings.officialEmail}`}>
                    {settings.officialEmail}
                  </a>
                </li>
                <li>
                  <a href={settings.bookLinkUrl || '#page-6'}>
                    Book Private Viewing &rarr;
                  </a>
                </li>
              </ul>
            </div>

            <div>
              <h3 className="footer-col-label">DEVELOPERS</h3>
              <div className="footer-colossus-partners">
                {leadDev && (
                  <img
                    src={leadDev.logo}
                    alt={leadDev.name}
                    className="colossus-f-logo colossus-f-logo--lead"
                  />
                )}
                <div className="colossus-f-sub">
                  {subDevs.map((dev) => (
                    <img
                      key={dev.name}
                      src={dev.logo}
                      alt={dev.name}
                      className="colossus-f-logo"
                    />
                  ))}
                </div>
              </div>
            </div>
          </div>
        </div>

        {/* Bottom Hairline Legal Bar */}
        <div className="colossus-footer-bottom">
          <div className="footer-bottom-brand">
            <span className="colossus-footer-wordmark">{settings.brandName}</span>
            <span className="footer-copyright">{settings.copyrightText}</span>
          </div>
          <div className="footer-bottom-legal">
            <a href="#page-5">Project Team</a>
            <a href="#page-6">Book Consultation</a>
            <a href="#page-2">Jakarta CBD</a>
          </div>
        </div>
      </div>
    </footer>
  );
}
