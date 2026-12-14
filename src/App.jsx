import React, { useState, useEffect, useCallback, useRef } from 'react';
import { CmsProvider } from './context/CmsContext';
import Navbar from './components/Navbar';
import BookPageRail from './components/BookPageRail';
import Hero from './components/Hero';
import LocationChapter from './components/LocationChapter';
import Residences from './components/Residences';
import Amenities from './components/Amenities';
import PersonalAdvisory from './components/PersonalAdvisory';
import CtaEnquiry from './components/CtaEnquiry';
import FloorplanModal from './components/FloorplanModal';
import FloatingWhatsApp from './components/FloatingWhatsApp';

const PAGE_IDS = ['page-1', 'page-2', 'page-3', 'page-4', 'page-5', 'page-6'];

export default function App() {
  const [filterState, setFilterState] = useState({
    type: 'Any Type',
    zone: 'Any Zone',
    price: 'Any Price',
  });
  const [modalOpen, setModalOpen] = useState(false);
  const [selectedUnitKey, setSelectedUnitKey] = useState('2br');
  const [modalTab, setModalTab] = useState('gallery');
  const [activeIdx, setActiveIdx] = useState(0);

  const activeIdxRef = useRef(0);
  const lockRef = useRef(false);
  const flipTsRef = useRef(0);
  const lastWheelTsRef = useRef(0);
  const unlockTimerRef = useRef(null);
  const wheelAccumRef = useRef(0);
  const wheelResetTimerRef = useRef(null);
  const touchStartRef = useRef(null);

  useEffect(() => {
    activeIdxRef.current = activeIdx;
  }, [activeIdx]);

  const goToPage = useCallback((idx) => {
    const clamped = Math.max(0, Math.min(PAGE_IDS.length - 1, idx));
    activeIdxRef.current = clamped;
    setActiveIdx(clamped);
    const section = document.getElementById(PAGE_IDS[clamped]);
    if (section) {
      section.scrollTo({ top: 0, behavior: 'auto' });
    }
  }, []);

  const navigateByTarget = useCallback(
    (target) => {
      if (!target || !target.startsWith('#')) return false;
      const cleanId = target.slice(1);
      const found = PAGE_IDS.indexOf(cleanId);
      if (found !== -1) {
        goToPage(found);
        return true;
      }
      if (cleanId === 'booking-form' || cleanId === 'contact') {
        goToPage(5);
        setTimeout(() => {
          document.getElementById('c-name')?.focus();
        }, 650);
        return true;
      }
      if (cleanId === 'listings' || cleanId === 'properties') {
        goToPage(2);
        return true;
      }
      return false;
    },
    [goToPage]
  );

  // Sync URL hash if opened directly
  useEffect(() => {
    const hash = window.location.hash;
    if (hash) {
      navigateByTarget(hash);
    }
  }, [navigateByTarget]);

  // Smooth Wheel / Trackpad / Keyboard / Touch Page Turning (single stable binding)
  useEffect(() => {
    const canInnerScroll = (section, deltaY) => {
      if (!section) return false;
      const style = window.getComputedStyle(section);
      const isScrollableY = style.overflowY === 'auto' || style.overflowY === 'scroll';
      if (!isScrollableY || section.scrollHeight <= section.clientHeight + 4) {
        return false;
      }
      const atTop = section.scrollTop <= 2;
      const atBottom = section.scrollTop + section.clientHeight >= section.scrollHeight - 4;
      if (deltaY > 0 && !atBottom) return true;
      if (deltaY < 0 && !atTop) return true;
      return false;
    };

    const scheduleUnlock = (delay = 620) => {
      if (unlockTimerRef.current) clearTimeout(unlockTimerRef.current);
      unlockTimerRef.current = setTimeout(() => {
        lockRef.current = false;
        wheelAccumRef.current = 0;
      }, delay);
    };

    const triggerFlip = (dir) => {
      if (lockRef.current) return;
      const prev = activeIdxRef.current;
      const next = Math.max(0, Math.min(PAGE_IDS.length - 1, prev + dir));
      if (next === prev) {
        wheelAccumRef.current = 0;
        return;
      }
      lockRef.current = true;
      flipTsRef.current = performance.now();
      wheelAccumRef.current = 0;
      activeIdxRef.current = next;
      setActiveIdx(next);
      const sec = document.getElementById(PAGE_IDS[next]);
      if (sec) sec.scrollTop = 0;
      scheduleUnlock(640);
    };

    const handleWheel = (e) => {
      if (document.querySelector('.fp-modal-overlay') || document.querySelector('.colossus-mobile-drawer.open')) {
        return;
      }

      // Allow vertical scrolling freely inside "VIEW ALL ROOM TYPES" grid without turning pages
      const viewAllGrid = e.target.closest('.colossus-grid-all');
      if (viewAllGrid && Math.abs(e.deltaY) >= Math.abs(e.deltaX)) {
        return;
      }

      const horizontalDominant = Math.abs(e.deltaX) > Math.abs(e.deltaY);
      if (horizontalDominant) {
        const innerSlider = e.target.closest('.colossus-snap-track, .facility-marquee-track');
        if (innerSlider && innerSlider.scrollWidth > innerSlider.clientWidth + 4) {
          const atStart = innerSlider.scrollLeft <= 2;
          const atEnd = innerSlider.scrollLeft + innerSlider.clientWidth >= innerSlider.scrollWidth - 4;
          if ((e.deltaX > 0 && !atEnd) || (e.deltaX < 0 && !atStart)) return;
        }
      }

      const delta = horizontalDominant ? e.deltaX : e.deltaY;
      if (!horizontalDominant) {
        const currentSec = document.getElementById(PAGE_IDS[activeIdxRef.current]);
        if (canInnerScroll(currentSec, delta)) return;
      }

      e.preventDefault();

      const now = performance.now();
      const gapFromPrevTick = now - lastWheelTsRef.current;
      lastWheelTsRef.current = now;

      // While transition lock is active, absorb trackpad inertia without double-skipping
      if (lockRef.current) return;

      // Ignore lingering decaying inertia tails (<1050ms after flip unless fresh impulse or pause)
      if (now - flipTsRef.current < 1050 && gapFromPrevTick < 120 && Math.abs(delta) < 42) {
        return;
      }

      wheelAccumRef.current += delta;
      if (wheelResetTimerRef.current) clearTimeout(wheelResetTimerRef.current);
      wheelResetTimerRef.current = setTimeout(() => {
        wheelAccumRef.current = 0;
      }, 150);

      if (Math.abs(wheelAccumRef.current) >= 24) {
        triggerFlip(wheelAccumRef.current > 0 ? 1 : -1);
      }
    };

    const handleKeyDown = (e) => {
      if (document.querySelector('.fp-modal-overlay')) return;
      const tag = document.activeElement?.tagName;
      if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;

      if (e.key === 'ArrowDown' || e.key === 'ArrowRight' || e.key === 'PageDown') {
        e.preventDefault();
        triggerFlip(1);
      } else if (e.key === 'ArrowUp' || e.key === 'ArrowLeft' || e.key === 'PageUp') {
        e.preventDefault();
        triggerFlip(-1);
      }
    };

    const handleTouchStart = (e) => {
      if (e.touches.length === 1) {
        const insideSlider = Boolean(e.target.closest('.colossus-snap-track, .facility-marquee-track'));
        const insideGridAll = Boolean(e.target.closest('.colossus-grid-all'));
        touchStartRef.current = {
          x: e.touches[0].clientX,
          y: e.touches[0].clientY,
          insideSlider,
          insideGridAll,
        };
      }
    };

    const handleTouchEnd = (e) => {
      if (!touchStartRef.current || document.querySelector('.fp-modal-overlay')) return;
      const start = touchStartRef.current;
      touchStartRef.current = null;

      const deltaX = start.x - e.changedTouches[0].clientX;
      const deltaY = start.y - e.changedTouches[0].clientY;
      const absX = Math.abs(deltaX);
      const absY = Math.abs(deltaY);

      if (absX > absY && absX >= 48 && !start.insideSlider) {
        triggerFlip(deltaX > 0 ? 1 : -1);
        return;
      }

      if (absY >= 42 && absY >= absX) {
        if (start.insideGridAll) return;
        const currentSec = document.getElementById(PAGE_IDS[activeIdxRef.current]);
        if (canInnerScroll(currentSec, deltaY)) return;
        triggerFlip(deltaY > 0 ? 1 : -1);
      }
    };

    window.addEventListener('wheel', handleWheel, { passive: false });
    window.addEventListener('keydown', handleKeyDown);
    window.addEventListener('touchstart', handleTouchStart, { passive: true });
    window.addEventListener('touchend', handleTouchEnd, { passive: true });
    return () => {
      if (unlockTimerRef.current) clearTimeout(unlockTimerRef.current);
      if (wheelResetTimerRef.current) clearTimeout(wheelResetTimerRef.current);
      window.removeEventListener('wheel', handleWheel);
      window.removeEventListener('keydown', handleKeyDown);
      window.removeEventListener('touchstart', handleTouchStart);
      window.removeEventListener('touchend', handleTouchEnd);
    };
  }, []);

  const handleOpenFloorplan = (unitKey, tab = 'gallery') => {
    setSelectedUnitKey(unitKey || '2br');
    setModalTab(tab || 'gallery');
    setModalOpen(true);
  };

  return (
    <CmsProvider>
      <div className="fullpage-viewport">
        <Navbar activeIdx={activeIdx} onNavigate={navigateByTarget} />
        <BookPageRail activeIdx={activeIdx} onSelectPage={goToPage} />

        <main
          className="fullpage-track"
          style={{ transform: `translate3d(-${activeIdx * 100}%, 0, 0)` }}
        >
          {/* PAGE 1: Full-Viewport Cover (Patek 3-Part Layout + Transparent 3-Bubble Nav) */}
          <Hero onNavigate={navigateByTarget} />

          {/* PAGE 2: Full-Viewport Location Slideshow (Identical Film Grading) */}
          <LocationChapter />

          {/* PAGE 3: Full-Viewport Room Types Collection */}
          <Residences
            filterState={filterState}
            onFilterChange={setFilterState}
            onOpenFloorplan={handleOpenFloorplan}
          />

          {/* PAGE 4: Full-Viewport Facilities Continuous Moving Slider */}
          <Amenities />

          {/* PAGE 5: Full-Viewport Project Team, Consultants & Bento Advisory */}
          <PersonalAdvisory />

          {/* PAGE 6: Full-Viewport Back Cover — Book Link, WA, Form & Integrated Footer */}
          <CtaEnquiry onNavigate={navigateByTarget} />
        </main>

        <FloorplanModal
          isOpen={modalOpen}
          unitKey={selectedUnitKey}
          initialTab={modalTab}
          onClose={() => setModalOpen(false)}
        />
        <FloatingWhatsApp activePage={PAGE_IDS[activeIdx]} onNavigate={navigateByTarget} />
      </div>
    </CmsProvider>
  );
}
