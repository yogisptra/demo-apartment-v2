import React, { useState } from 'react';
import { Menu, X } from 'lucide-react';
import { useCms } from '../context/CmsContext';
import { BOOK_CHAPTERS } from './BookPageRail';

export default function Navbar({ activeIdx = 0, scrollProgress, isScrolled, onNavigate }) {
  const { settings } = useCms();
  const [mobileOpen, setMobileOpen] = useState(false);

  const brandName = settings.brandName || 'TWO SUDIRMAN';
  const progressPct =
    typeof scrollProgress === 'number'
      ? scrollProgress
      : ((activeIdx + 1) / BOOK_CHAPTERS.length) * 100;
  const scrolled = typeof isScrolled === 'boolean' ? isScrolled : activeIdx > 0;
  const isLightPage = activeIdx === 2 || activeIdx === 3 || activeIdx === 5;

  const bubbles = [
    {
      label: settings.navLocationLabel || 'LOCATION',
      sub: 'Sudirman CBD',
      href: settings.navLocationUrl || '#page-2',
    },
    {
      label: settings.navConceptLabel || 'CONCEPT',
      sub: 'Masterplan · Facilities',
      href: settings.navConceptUrl || '#page-4',
    },
    {
      label: settings.navUnitsLabel || 'UNITS',
      sub: 'Room Types',
      href: settings.navUnitsUrl || '#page-3',
    },
  ];

  const handleLinkClick = (e, href) => {
    if (href && href.startsWith('#') && onNavigate) {
      e.preventDefault();
      onNavigate(href);
      setMobileOpen(false);
    } else {
      setMobileOpen(false);
    }
  };

  return (
    <header className={`patek-bubble-header ${isLightPage ? 'is-on-light' : ''} ${scrolled ? 'is-scrolled' : ''}`}>
      <div className="colossus-container patek-header-inner">
        <a href="#page-1" onClick={(e) => handleLinkClick(e, '#page-1')} className="patek-wordmark">
          {brandName}
        </a>

        {/* 3 Transparent Glass Bubble Nav Pills */}
        <nav className="bubble-nav-group" aria-label="3 Core Pillars Navigation">
          {bubbles.map((b) => {
            const isExternal = b.href && b.href.startsWith('http');
            return (
              <a
                key={b.label}
                href={b.href}
                target={isExternal ? '_blank' : undefined}
                rel={isExternal ? 'noopener noreferrer' : undefined}
                onClick={(e) => handleLinkClick(e, b.href)}
                className="transparent-bubble-pill"
              >
                <span className="bubble-main">{b.label}</span>
                <span className="bubble-sub">{b.sub}</span>
              </a>
            );
          })}
        </nav>

        <div className="patek-header-right">
          <a
            href={settings.bookLinkUrl || '#page-6'}
            onClick={(e) => handleLinkClick(e, settings.bookLinkUrl || '#page-6')}
            className="transparent-bubble-cta"
          >
            BOOK VIEWING
          </a>
          <button
            type="button"
            className="patek-hamburger"
            aria-label={mobileOpen ? 'Close Menu' : 'Open Menu'}
            onClick={() => setMobileOpen((prev) => !prev)}
          >
            {mobileOpen ? <X size={20} strokeWidth={1.6} /> : <Menu size={20} strokeWidth={1.6} />}
          </button>
        </div>
      </div>

      {/* Book Chapter Progress Indicator Bar */}
      <div className="colossus-progress-track" aria-hidden="true">
        <div className="colossus-progress-fill" style={{ width: `${progressPct}%` }} />
      </div>

      {/* Mobile Drawer */}
      <div className={`colossus-mobile-drawer ${mobileOpen ? 'open' : ''}`}>
        <div className="colossus-container colossus-drawer-inner">
          {BOOK_CHAPTERS.map((ch) => (
            <a
              key={ch.id}
              href={`#${ch.id}`}
              className="colossus-drawer-link"
              onClick={(e) => handleLinkClick(e, `#${ch.id}`)}
            >
              {ch.num} &middot; {ch.label.toUpperCase()}
            </a>
          ))}
        </div>
      </div>
    </header>
  );
}
