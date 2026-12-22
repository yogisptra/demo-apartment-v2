import React, { createContext, useContext, useState, useEffect } from 'react';
import {
  SITE_SETTINGS,
  HERO_SLIDES,
  LOCATION_SLIDES,
  PAGE_1_TRIPTYCH,
  CURATED_LISTINGS,
  DISTRICT_SANCTUARY_CARDS,
  TRANSIT_MILESTONES,
  ADVISORY_PILLARS,
  GLOBAL_CREDENTIALS,
  UNIT_DETAILS,
} from '../data/residenceData';

const DEFAULT_SECTIONS = {
  hero: {
    eyebrow: 'JAKARTA CBD PORTFOLIO',
    title: 'Life at the',
    italic_part: 'Highest',
    subtitle: 'Level',
    cta_text: 'SEARCH RESIDENCES',
  },
  location: {
    eyebrow: 'SUDIRMAN GOLDEN TRIANGLE',
    title: 'The Epicenter of',
    italic_part: 'Sudirman CBD',
    subtitle:
      "Positioned directly at Kav. 2 with immediate walking access to Dukuh Atas multimodal transit (MRT, LRT, Airport Rail Link) and Jakarta's premier financial corridor.",
    image_path: '/assets/images/location-aerial.jpg',
  },
  portfolio: {
    eyebrow: 'THE CURRENT PORTFOLIO',
    title: 'Featured',
    italic_part: 'Residences',
    subtitle: 'Curated private residence portfolio at Two Sudirman Jakarta CBD.',
    cta_text: 'VIEW THE FULL COLLECTION',
  },
  sanctuary: {
    eyebrow: 'SUDIRMAN CBD SANCTUARY',
    title: 'Sanctuary &',
    italic_part: 'Facilities',
    subtitle:
      "Elevated private club lounges, 50-meter horizon lap pools, and 3.3 hectares of botanical serenity right in Jakarta's most prestigious business boulevard.",
  },
  advisory: {
    eyebrow: 'JOINT VENTURE & DESIGN CONSORTIUM',
    title: 'Project Team &',
    italic_part: 'Consultants',
    subtitle:
      'Engineered through an international alliance of world-renowned architectural, structural, interior, and botanical landscape practices.',
    cta_text: 'BOOK PRIVATE VIEWING',
  },
  banner_break: {
    eyebrow: 'BESPOKE CBD LIVING',
    title: 'Serene Living Above',
    italic_part: "Jakarta's Horizon",
    image_path: '/assets/images/cta-bg-real.webp',
  },
  contact: {
    eyebrow: 'PRIVATE CONSULTATION',
    title: 'Begin a',
    italic_part: 'Conversation',
    subtitle:
      'Confidential, and without obligation. Jadwalkan kunjungan privat Anda ke Marketing Gallery Two Sudirman atau diskusikan preferensi unit langsung melalui WhatsApp.',
    cta_text: 'REQUEST PRIVATE CONSULTATION',
  },
};

const DEFAULT_DEVELOPERS = [
  { name: 'Mitsubishi Estate', role: 'Lead JV Developer', darkLogo: '/assets/images/logo-mitsubishi-dark.svg', logo: '/assets/images/logo-mitsubishi-clean.svg' },
  { name: 'Taspen Properti Indonesia', role: 'JV Partner', darkLogo: '/assets/images/logo-taspen-dark.svg', logo: '/assets/images/logo-taspen-clean.svg' },
  { name: 'Benhil Property Development', role: 'Shareholder', darkLogo: '/assets/images/logo-benhil-dark.svg', logo: '/assets/images/logo-benhil-clean.svg' },
];

function normalizeUnitDetails(rawDetails = {}) {
  const normalized = { ...UNIT_DETAILS };
  Object.entries(rawDetails).forEach(([slug, item]) => {
    const rawPhotos = Array.isArray(item.photos)
      ? item.photos
      : Array.isArray(item.gallery)
        ? item.gallery
        : [];
    const fallbackSrc = item.view?.src || item.viewImg || '/assets/images/show-units/2br/2br_01.jpg';
    const gallery = rawPhotos.length ? rawPhotos : [{ src: fallbackSrc, label: item.title || 'Residence Preview' }];

    const rawPlans = Array.isArray(item.floorPlans)
      ? item.floorPlans.map((fp) => ({ name: fp.name, src: fp.img || fp.src, size: fp.size }))
      : Array.isArray(item.floorplans)
        ? item.floorplans
        : [];
    const floorplans = rawPlans.length ? rawPlans : [{ name: item.size || 'Typical Floor Plan', src: fallbackSrc }];

    normalized[slug] = {
      title: item.title,
      size: item.size,
      startingPrice: item.startingPrice || '',
      zone: item.zoneLabel || item.zone,
      description: item.description || '',
      gallery,
      floorplans,
      viewImg: fallbackSrc,
      viewLabel: item.view?.label || item.viewLabel || item.facing || '',
      specs: Array.isArray(item.specs) ? item.specs : [],
    };
  });
  return normalized;
}

function flattenFacilitySlides(sanctuaryCards = []) {
  const flattened = [];
  sanctuaryCards.forEach((card) => {
    const badge = card.countLabel || card.title;
    if (Array.isArray(card.gallery) && card.gallery.length) {
      card.gallery.forEach((g) => {
        flattened.push({
          category: badge,
          cardTitle: card.title,
          src: g.src,
          label: g.label || card.title,
        });
      });
    } else if (card.image) {
      flattened.push({
        category: badge,
        cardTitle: card.title,
        src: card.image,
        label: card.title,
      });
    }
  });
  return flattened;
}

function buildStateFromPayload(payload) {
  const staticFallback = {
    settings: {
      brandName: SITE_SETTINGS.brand_name,
      whatsappNumber: SITE_SETTINGS.whatsapp_number,
      whatsappDisplay: SITE_SETTINGS.whatsapp_display,
      officePhone: SITE_SETTINGS.office_phone,
      officialEmail: SITE_SETTINGS.official_email,
      officeAddress: SITE_SETTINGS.office_address,
      viewingHours: SITE_SETTINGS.viewing_hours,
      copyrightText: SITE_SETTINGS.copyright_text,
      developerCredits: SITE_SETTINGS.developer_credits,
      footerInsightsTitle: 'Market Insights, Delivered',
      footerInsightsDesc:
        'Curated updates on Two Sudirman Jakarta CBD availability, private viewing openings, and exclusive pre-market releases.',
      navLocationLabel: 'LOCATION',
      navLocationUrl: '#page-2',
      navConceptLabel: 'CONCEPT',
      navConceptUrl: '#page-4',
      navUnitsLabel: 'UNITS',
      navUnitsUrl: '#page-3',
      bookLinkUrl: '#page-6',
    },
    sections: DEFAULT_SECTIONS,
    heroSlides: HERO_SLIDES,
    locationSlides: LOCATION_SLIDES,
    triptychItems: PAGE_1_TRIPTYCH,
    curatedListings: CURATED_LISTINGS,
    unitDetails: UNIT_DETAILS,
    sanctuaryCards: DISTRICT_SANCTUARY_CARDS,
    facilityBarSlides: flattenFacilitySlides(DISTRICT_SANCTUARY_CARDS),
    transitMilestones: TRANSIT_MILESTONES,
    advisoryPillars: ADVISORY_PILLARS,
    developerPartners: DEFAULT_DEVELOPERS,
    globalCredentials: GLOBAL_CREDENTIALS,
    seo: null,
  };

  if (!payload || typeof payload !== 'object') {
    return staticFallback;
  }

  const resolvedSanctuary =
    Array.isArray(payload.sanctuaryCards) && payload.sanctuaryCards.length
      ? payload.sanctuaryCards
      : staticFallback.sanctuaryCards;

  return {
    settings: { ...staticFallback.settings, ...(payload.settings || {}) },
    sections: { ...staticFallback.sections, ...(payload.sections || {}) },
    heroSlides: Array.isArray(payload.heroSlides) && payload.heroSlides.length ? payload.heroSlides : staticFallback.heroSlides,
    locationSlides:
      Array.isArray(payload.locationSlides) && payload.locationSlides.length
        ? payload.locationSlides
        : staticFallback.locationSlides,
    triptychItems: staticFallback.triptychItems,
    curatedListings: Array.isArray(payload.curatedListings) && payload.curatedListings.length ? payload.curatedListings : staticFallback.curatedListings,
    unitDetails: payload.unitDetails ? normalizeUnitDetails(payload.unitDetails) : staticFallback.unitDetails,
    sanctuaryCards: resolvedSanctuary,
    facilityBarSlides:
      Array.isArray(payload.facilityBarSlides) && payload.facilityBarSlides.length
        ? payload.facilityBarSlides
        : flattenFacilitySlides(resolvedSanctuary),
    transitMilestones: Array.isArray(payload.transitMilestones) && payload.transitMilestones.length ? payload.transitMilestones : staticFallback.transitMilestones,
    advisoryPillars: Array.isArray(payload.advisoryPillars) && payload.advisoryPillars.length ? payload.advisoryPillars : staticFallback.advisoryPillars,
    developerPartners: Array.isArray(payload.developerPartners) && payload.developerPartners.length ? payload.developerPartners : staticFallback.developerPartners,
    globalCredentials: Array.isArray(payload.globalCredentials) && payload.globalCredentials.length ? payload.globalCredentials : staticFallback.globalCredentials,
    seo: payload.seo || null,
  };
}

const CmsContext = createContext(null);

export function getApiBaseUrl() {
  const configured = import.meta.env.VITE_API_URL;
  if (configured) return configured.replace(/\/$/, '');
  return '';
}

export function CmsProvider({ children }) {
  const [cms, setCms] = useState(() => buildStateFromPayload(typeof window !== 'undefined' ? window.__INITIAL_CMS__ : null));

  useEffect(() => {
    // Skip duplicate fetch if already SSR-hydrated by Laravel Blade
    if (typeof window !== 'undefined' && window.__INITIAL_CMS__) return;

    const apiBase = getApiBaseUrl();
    // Skip unconfigured same-origin fetch when running pure static Vite dev server without VITE_API_URL
    if (import.meta.env.DEV && !apiBase) return;

    const controller = new AbortController();
    fetch(`${apiBase}/api/landing`, {
      headers: { Accept: 'application/json' },
      signal: controller.signal,
    })
      .then((res) => (res.ok ? res.json() : null))
      .then((data) => {
        if (data && data.curatedListings) {
          setCms(buildStateFromPayload(data));
          if (data.seo?.title) document.title = data.seo.title;
          if (data.seo?.description) {
            const meta = document.querySelector('meta[name="description"]');
            if (meta) meta.setAttribute('content', data.seo.description);
          }
        }
      })
      .catch(() => {
        // Offline / pure static Vercel deploy without backend: keep fallback data silently
      });

    return () => controller.abort();
  }, []);

  return <CmsContext.Provider value={cms}>{children}</CmsContext.Provider>;
}

export function useCms() {
  return useContext(CmsContext);
}

export async function postApiEnquiry(payload) {
  const apiBase = getApiBaseUrl();
  try {
    const res = await fetch(`${apiBase}/api/enquiry`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify(payload),
    });
    return res.ok;
  } catch {
    return false;
  }
}

export async function postApiNewsletter(email) {
  const apiBase = getApiBaseUrl();
  try {
    const res = await fetch(`${apiBase}/api/newsletter`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({ email }),
    });
    return res.ok;
  } catch {
    return false;
  }
}
