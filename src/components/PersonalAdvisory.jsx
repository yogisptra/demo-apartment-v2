import React from 'react';
import { KeyRound, TrendingUp, Landmark, LineChart } from 'lucide-react';
import { ADVISORY_PILLARS, GLOBAL_CREDENTIALS } from '../data/residenceData';

function PillarIcon({ type }) {
  const props = { size: 22, strokeWidth: 1.4, className: 'advisory-pillar-icon' };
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
  return (
    <section className="colossus-advisory-section" id="advisory">
      <div className="colossus-container">
        {/* Colossus 2-Column Sticky Editorial Split */}
        <div className="colossus-advisory-grid">
          {/* Left Sticky Column */}
          <div className="colossus-advisory-left">
            <p className="colossus-eyebrow">PERSONAL PORTFOLIO &amp; ADVISORY</p>
            <h2 className="colossus-heading-lg">
              Acquisition &amp;<br />
              <em>Advisory</em>
            </h2>
            <p className="colossus-advisory-copy">
              Baik untuk memilih sky residence strategis maupun penthouse eksklusif di koridor Sudirman, layanan konsultasi personal kami memadukan kurasi arsitektural, analisis nilai investasi, dan penanganan transaksi yang sepenuhnya privat.
            </p>
            <a href="#contact" className="colossus-outline-pill-btn">
              BOOK PRIVATE VIEWING
            </a>
          </div>

          {/* Right Stacked Rows with Hairlines & Fine Bronze Icons */}
          <div className="colossus-advisory-list">
            {ADVISORY_PILLARS.map((item) => (
              <div key={item.id} className="colossus-advisory-row">
                <PillarIcon type={item.icon} />
                <div className="colossus-advisory-text">
                  <h3>{item.title}</h3>
                  <p>{item.desc}</p>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Architectural & Joint Venture Credentials Strip */}
        <div className="colossus-credentials-strip">
          <div className="credentials-left">
            <span className="colossus-eyebrow">JOINT VENTURE DEVELOPERS</span>
            <div className="dev-logos-hierarchy-colossus">
              <img
                src="/assets/images/logo-mitsubishi-dark.svg"
                alt="Mitsubishi Estate"
                className="colossus-dev-lead"
              />
              <div className="colossus-dev-sub">
                <img src="/assets/images/logo-taspen-dark.svg" alt="Taspen Properti Indonesia" />
                <img src="/assets/images/logo-benhil-dark.svg" alt="Benhil Property Development" />
              </div>
            </div>
          </div>

          <div className="credentials-right">
            <span className="colossus-eyebrow">GLOBAL DESIGN CONSORTIUM</span>
            <div className="consortium-pills-grid">
              {GLOBAL_CREDENTIALS.map((cred) => (
                <div key={cred.name} className="consortium-mini-item">
                  <strong>{cred.name}</strong>
                  <span>{cred.tag}</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
