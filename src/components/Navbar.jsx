import React, { useState, useEffect } from 'react';
import { Menu, X, MapPin, Clock, Phone } from 'lucide-react';
import { SITE_SETTINGS } from '../data/residenceData';

const NAV_LINKS = [
  { href: '#properties', label: 'PROPERTIES' },
  { href: '#sanctuary', label: 'SANCTUARY' },
  { href: '#advisory', label: 'ADVISORY' },
  { href: '#contact', label: 'CONTACT' },
];

export default function Navbar() {
  const [scrolled, setScrolled] = useState(false);
  const [scrollProgress, setScrollProgress] = useState(0);
  const [mobileOpen, setMobileOpen] = useState(false);

  useEffect(() => {
    const handleScroll = () => {
      const y = window.scrollY;
      setScrolled(y > 48);
      const docH = document.documentElement.scrollHeight - window.innerHeight;
      setScrollProgress(docH > 0 ? Math.min(100, Math.max(0, (y / docH) * 100)) : 0);
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  return (
    <header className={`colossus-header ${scrolled ? 'is-scrolled' : ''}`}>
      {/* Slim Architectural Top Utility Bar */}
      <div className="colossus-topbar">
        <div className="colossus-container colossus-topbar-inner">
          <div className="topbar-left">
            <span className="topbar-item">
              <MapPin size={11} strokeWidth={1.6} />
              <span>JL. JEND. SUDIRMAN KAV. 2 · JAKARTA CBD</span>
            </span>
            <span className="topbar-sep topbar-hide-sm" aria-hidden="true" />
            <span className="topbar-item topbar-hide-sm">
              <Clock size={11} strokeWidth={1.6} />
              <span>PRIVATE VIEWING BY APPOINTMENT</span>
            </span>
          </div>
          <a href={`tel:${SITE_SETTINGS.office_phone.replace(/\s+/g, '')}`} className="topbar-link">
            <Phone size={11} strokeWidth={1.6} />
            <span>{SITE_SETTINGS.office_phone}</span>
          </a>
        </div>
      </div>

      {/* Main Colossus Navigation */}
      <div className="colossus-nav-wrap">
        <div className="colossus-container colossus-nav-inner">
          <a href="#home" className="colossus-wordmark">
            TWO SUDIRMAN
          </a>

          <nav className="colossus-nav-links" aria-label="Main Navigation">
            {NAV_LINKS.map((item) => (
              <a key={item.href} href={item.href} className="colossus-nav-link">
                {item.label}
              </a>
            ))}
          </nav>

          <div className="colossus-nav-right">
            <a href="#properties" className="colossus-cta-pill">
              VIEW LISTINGS
            </a>
            <button
              type="button"
              className="colossus-hamburger"
              aria-label={mobileOpen ? 'Tutup Menu' : 'Buka Menu'}
              onClick={() => setMobileOpen((prev) => !prev)}
            >
              {mobileOpen ? <X size={20} strokeWidth={1.6} /> : <Menu size={20} strokeWidth={1.6} />}
            </button>
          </div>
        </div>

        {/* Fine Hairline Scroll Progress Bar */}
        <div className="colossus-progress-track" aria-hidden="true">
          <div className="colossus-progress-fill" style={{ width: `${scrollProgress}%` }} />
        </div>
      </div>

      {/* Mobile Drawer */}
      <div className={`colossus-mobile-drawer ${mobileOpen ? 'open' : ''}`}>
        <div className="colossus-container colossus-drawer-inner">
          {NAV_LINKS.map((item) => (
            <a
              key={item.href}
              href={item.href}
              className="colossus-drawer-link"
              onClick={() => setMobileOpen(false)}
            >
              {item.label}
            </a>
          ))}
          <a
            href="#properties"
            className="colossus-drawer-cta"
            onClick={() => setMobileOpen(false)}
          >
            VIEW LISTINGS
          </a>
        </div>
      </div>
    </header>
  );
}
