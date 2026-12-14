import React from 'react';
import { ChevronLeft, ChevronRight } from 'lucide-react';

export const BOOK_CHAPTERS = [
  { id: 'page-1', num: '01', label: 'Cover' },
  { id: 'page-2', num: '02', label: 'Location' },
  { id: 'page-3', num: '03', label: 'Room Types' },
  { id: 'page-4', num: '04', label: 'Facilities' },
  { id: 'page-5', num: '05', label: 'Consultants' },
  { id: 'page-6', num: '06', label: 'Book & WA' },
];

export default function BookPageRail({ activeIdx = 0, onSelectPage }) {
  const current = BOOK_CHAPTERS[activeIdx] || BOOK_CHAPTERS[0];
  const prevChapter = activeIdx > 0 ? BOOK_CHAPTERS[activeIdx - 1] : null;
  const nextChapter = activeIdx < BOOK_CHAPTERS.length - 1 ? BOOK_CHAPTERS[activeIdx + 1] : null;

  const handleSelect = (idx) => {
    if (onSelectPage) onSelectPage(idx);
  };

  return (
    <>
      {/* Left/Right Floating Book Page-Turn Edge Buttons (Horizontal Book Feel) */}
      {prevChapter && (
        <button
          type="button"
          className="book-side-arrow book-side-arrow--left"
          onClick={() => handleSelect(activeIdx - 1)}
          aria-label={`Previous Page: ${prevChapter.num} ${prevChapter.label}`}
          title={`${prevChapter.num} · ${prevChapter.label}`}
        >
          <ChevronLeft size={20} strokeWidth={1.7} />
        </button>
      )}

      {nextChapter && (
        <button
          type="button"
          className="book-side-arrow book-side-arrow--right"
          onClick={() => handleSelect(activeIdx + 1)}
          aria-label={`Next Page: ${nextChapter.num} ${nextChapter.label}`}
          title={`${nextChapter.num} · ${nextChapter.label}`}
        >
          <ChevronRight size={20} strokeWidth={1.7} />
        </button>
      )}

      {/* Bottom-Center Horizontal Interactive Book Switcher Bar */}
      <nav className="book-bottom-pager" aria-label="Full Page Switcher Bar">
        <button
          type="button"
          className="pager-step-btn"
          onClick={() => handleSelect(activeIdx - 1)}
          disabled={!prevChapter}
          aria-label="Previous Page"
        >
          <ChevronLeft size={14} strokeWidth={1.8} />
          <span>{prevChapter ? 'PREV' : 'START'}</span>
        </button>

        <span className="pager-current-label">
          <strong>{current.num}</strong> / 0{BOOK_CHAPTERS.length} &middot; {current.label}
        </span>

        <div className="pager-dots-group" role="tablist" aria-label="Switch Book Page">
          {BOOK_CHAPTERS.map((ch, idx) => (
            <button
              key={ch.id}
              type="button"
              role="tab"
              aria-selected={activeIdx === idx}
              aria-label={`Go to Page ${ch.num}: ${ch.label}`}
              className={`pager-dot-pill ${activeIdx === idx ? 'is-active' : ''}`}
              onClick={() => handleSelect(idx)}
            />
          ))}
        </div>

        <button
          type="button"
          className={`pager-step-btn pager-step-btn--next ${!nextChapter ? 'is-end' : ''}`}
          onClick={() => handleSelect(nextChapter ? activeIdx + 1 : 0)}
          aria-label={nextChapter ? `Next Page: ${nextChapter.label}` : 'Back to Page 01 Cover'}
        >
          <span>{nextChapter ? `NEXT: ${nextChapter.label.toUpperCase()}` : 'COVER ↺'}</span>
          {nextChapter && <ChevronRight size={14} strokeWidth={1.9} />}
        </button>
      </nav>
    </>
  );
}
