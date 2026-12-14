import React from 'react';
import { KeyRound, TrendingUp, Landmark, LineChart } from 'lucide-react';
import { useCms } from '../context/CmsContext';

function PillarIcon({ type }) {
  const props = { size: 18, strokeWidth: 1.5, className: 'bento-pillar-svg' };
  switch (type) {
    case 'key':
      return <KeyRound {...props} />;
    case 'trend':
      return <TrendingUp {...props} />;
    case 'landmark':
      return <Landmark {...props} />;
    default:
      return <LineChart {...props} />;
  }
}

export default function PersonalAdvisory() {
  const { sections, advisoryPillars, developerPartners, globalCredentials } = useCms();
  const advSec = sections?.advisory || {};

  return (
    <section className="book-page colossus-advisory-section" id="page-5" aria-label="Page 5: Project Team & Consultants">
      {/* Animated Dark Obsidian Architectural Aurora & Coordinate Grid */}
      <div className="luxury-ambient luxury-ambient--dark" aria-hidden="true">
        <span className="ambient-orb ambient-orb--gold" />
        <span className="ambient-orb ambient-orb--sapphire" />
        <span className="ambient-grid" />
        <span className="ambient-beam" />
      </div>

      <div className="colossus-container book-foreground-layer">
        <div className="team-header-row">
          <div>
            <p className="colossus-eyebrow">{advSec.eyebrow || 'JOINT VENTURE & DESIGN CONSORTIUM'}</p>
            <h2 className="colossus-heading-lg">
              Project Team &amp; <em>Consultants</em>
            </h2>
          </div>
          <p className="team-header-copy">
            Engineered through an international alliance of world-renowned architectural, structural, interior, and botanical landscape practices.
          </p>
        </div>

        {/* Modern Open Glass Showcase 1: Joint Venture Developers */}
        <div className="team-section-group">
          <div className="team-group-heading">
            <span className="consultants-bar-label">JOINT VENTURE DEVELOPERS &amp; SHAREHOLDERS</span>
            <span className="team-heading-line" />
          </div>
          <div className="developers-bento-grid">
            {developerPartners.map((partner) => (
              <div key={partner.name} className="dev-bento-pill">
                <div className="dev-bento-logo-wrap">
                  <img src={partner.logo || partner.darkLogo} alt={partner.name} />
                </div>
                <span className="dev-bento-role">{partner.role}</span>
              </div>
            ))}
          </div>
        </div>

        {/* Modern Open Glass Showcase 2: Global Design Consultants */}
        <div className="team-section-group" style={{ marginTop: '14px' }}>
          <div className="team-group-heading">
            <span className="consultants-bar-label">GLOBAL DESIGN CONSULTANTS &amp; PROJECT TEAM</span>
            <span className="team-heading-line" />
          </div>
          <div className="consultants-bento-grid">
            {globalCredentials.map((cred, idx) => (
              <div key={cred.name} className="consultant-bento-tile">
                <div className="consultant-tile-top">
                  <span className="consultant-idx">0{idx + 1}</span>
                  <span className="consultant-role-tag">{cred.tag}</span>
                </div>
                <strong className="consultant-firm">{cred.name}</strong>
              </div>
            ))}
          </div>
        </div>

        {/* Modern Silk-Glass Row 3: 4 Private Advisory Cards */}
        <div className="advisory-bento-grid">
          {advisoryPillars.map((item) => (
            <div key={item.id} className="advisory-bento-card">
              <div className="advisory-icon-badge">
                <PillarIcon type={item.icon} />
              </div>
              <h3>{item.title}</h3>
              <p>{item.desc}</p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
