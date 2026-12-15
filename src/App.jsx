import React, { useState, useEffect, useCallback } from 'react';
import { CmsProvider } from './context/CmsContext';
import Navbar from './components/Navbar';
import Hero from './components/Hero';
import LocationChapter from './components/LocationChapter';
import Residences from './components/Residences';
import Amenities from './components/Amenities';
import PersonalAdvisory from './components/PersonalAdvisory';
import CtaEnquiry from './components/CtaEnquiry';
import UnitDetailPage from './components/UnitDetailPage';
import FloatingWhatsApp from './components/FloatingWhatsApp';

const PAGE_IDS = ['page-1', 'page-2', 'page-3', 'page-4', 'page-5', 'page-6'];

function parseDetailSlug(pathname) {
  const match = (pathname || '').match(/^\/residences\/([^/]+)\/?$/);
  return match ? decodeURIComponent(match[1]) : null;
}

export default function App() {
  const [filterState, setFilterState] = useState({
    type: 'Any Type',
    zone: 'Any Zone',
    price: 'Any Price',
  });
  const [currentPath, setCurrentPath] = useState(() =>
    typeof window !== 'undefined' ? window.location.pathname : '/'
  );
  const [activeIdx, setActiveIdx] = useState(0);
  const [scrollProgress, setScrollProgress] = useState(0);
  const [isScrolled, setIsScrolled] = useState(false);

  const detailSlug = parseDetailSlug(currentPath);

  useEffect(() => {
    const handlePopState = () => {
      setCurrentPath(window.location.pathname || '/');
    };
    window.addEventListener('popstate', handlePopState);
    return () => window.removeEventListener('popstate', handlePopState);
  }, []);

  const navigatePath = useCallback((nextPath) => {
    if (typeof window !== 'undefined' && window.location.pathname !== nextPath) {
      window.history.pushState({}, '', nextPath);
      setCurrentPath(nextPath);
    }
  }, []);

  const scrollToElement = useCallback((el) => {
    if (!el) return;
    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, []);

  const scrollToTargetId = useCallback(
    (cleanId) => {
      const found = PAGE_IDS.indexOf(cleanId);
      if (found !== -1) {
        setActiveIdx(found);
        scrollToElement(document.getElementById(PAGE_IDS[found]));
        return true;
      }
      if (cleanId === 'booking-form' || cleanId === 'contact') {
        setActiveIdx(5);
        scrollToElement(document.getElementById(PAGE_IDS[5]));
        setTimeout(() => {
          document.getElementById('c-name')?.focus({ preventScroll: true });
        }, 550);
        return true;
      }
      if (cleanId === 'listings' || cleanId === 'properties') {
        setActiveIdx(2);
        scrollToElement(document.getElementById(PAGE_IDS[2]));
        return true;
      }
      const fallbackEl = document.getElementById(cleanId);
      if (fallbackEl) {
        scrollToElement(fallbackEl);
        return true;
      }
      return false;
    },
    [scrollToElement]
  );

  const navigateByTarget = useCallback(
    (target) => {
      if (!target || !target.startsWith('#')) return false;
      const cleanId = target.slice(1);

      if (detailSlug) {
        navigatePath('/');
        setTimeout(() => {
          scrollToTargetId(cleanId);
        }, 80);
        return true;
      }

      return scrollToTargetId(cleanId);
    },
    [detailSlug, navigatePath, scrollToTargetId]
  );

  // Sync URL hash if opened directly on home
  useEffect(() => {
    if (detailSlug) return;
    const hash = window.location.hash;
    if (hash) {
      navigateByTarget(hash);
    }
  }, [detailSlug, navigateByTarget]);

  // Track vertical scroll progress & active section for Navbar theme and FloatingWhatsApp
  useEffect(() => {
    if (detailSlug) {
      setActiveIdx(2);
      setIsScrolled(true);
      setScrollProgress(0);
      return undefined;
    }

    let rafId = null;

    const updateScrollState = () => {
      rafId = null;
      const scrollY = window.scrollY || window.pageYOffset || 0;
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollY / docHeight) * 100)) : 0;

      setIsScrolled(scrollY > 36);
      setScrollProgress(pct);

      // If near the very bottom, activate final chapter (#page-6)
      if (docHeight > 0 && scrollY >= docHeight - 24) {
        setActiveIdx(PAGE_IDS.length - 1);
        return;
      }

      const headerProbeY = 88;
      let current = 0;
      for (let i = 0; i < PAGE_IDS.length; i += 1) {
        const el = document.getElementById(PAGE_IDS[i]);
        if (!el) continue;
        if (el.getBoundingClientRect().top <= headerProbeY) {
          current = i;
        }
      }
      setActiveIdx(current);
    };

    const handleScroll = () => {
      if (rafId !== null) return;
      rafId = window.requestAnimationFrame(updateScrollState);
    };

    updateScrollState();
    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', handleScroll, { passive: true });
    return () => {
      if (rafId !== null) window.cancelAnimationFrame(rafId);
      window.removeEventListener('scroll', handleScroll);
      window.removeEventListener('resize', handleScroll);
    };
  }, [detailSlug]);

  const handleOpenUnitDetail = useCallback(
    (unitSlug) => {
      const targetSlug = unitSlug || '2br-a';
      navigatePath(`/residences/${encodeURIComponent(targetSlug)}`);
    },
    [navigatePath]
  );

  return (
    <CmsProvider>
      <div className="fullpage-viewport">
        <Navbar
          activeIdx={detailSlug ? 2 : activeIdx}
          scrollProgress={detailSlug ? 0 : scrollProgress}
          isScrolled={detailSlug ? true : isScrolled}
          onNavigate={navigateByTarget}
        />

        {detailSlug ? (
          <UnitDetailPage
            unitSlug={detailSlug}
            onBack={() => navigateByTarget('#page-3')}
            onSelectUnit={handleOpenUnitDetail}
            onBookViewing={() => navigateByTarget('#page-6')}
          />
        ) : (
          <main className="fullpage-track">
            {/* PAGE 1: Seamless Vertical Hero Slides (Patek Carousel Style) */}
            <Hero onNavigate={navigateByTarget} />

            {/* PAGE 2: Luxury Editorial Location & Transit Showcase */}
            <LocationChapter />

            {/* PAGE 3: Featured Room Types Collection (Apple Full-Width 2x2) */}
            <Residences
              filterState={filterState}
              onFilterChange={setFilterState}
              onOpenDetail={handleOpenUnitDetail}
            />

            {/* PAGE 4: Facilities & Sanctuary Showcase */}
            <Amenities />

            {/* PAGE 5: Project Team, Consultants & Bento Advisory */}
            <PersonalAdvisory />

            {/* PAGE 6: Private Viewing Form, WhatsApp Concierge & Footer */}
            <CtaEnquiry onNavigate={navigateByTarget} />
          </main>
        )}

        <FloatingWhatsApp
          activePage={detailSlug ? 'detail' : PAGE_IDS[activeIdx]}
          onNavigate={navigateByTarget}
        />
      </div>
    </CmsProvider>
  );
}
