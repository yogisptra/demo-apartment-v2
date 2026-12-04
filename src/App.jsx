import React, { useState } from 'react';
import Navbar from './components/Navbar';
import Hero from './components/Hero';
import Residences from './components/Residences';
import Amenities from './components/Amenities';
import PersonalAdvisory from './components/PersonalAdvisory';
import CtaEnquiry from './components/CtaEnquiry';
import Footer from './components/Footer';
import FloorplanModal from './components/FloorplanModal';
import FloatingWhatsApp from './components/FloatingWhatsApp';

export default function App() {
  const [filterState, setFilterState] = useState({
    type: 'Any Type',
    zone: 'Any Zone',
    price: 'Any Price',
  });
  const [modalOpen, setModalOpen] = useState(false);
  const [selectedUnitKey, setSelectedUnitKey] = useState('2br');
  const [modalTab, setModalTab] = useState('floorplans');

  const handleOpenFloorplan = (unitKey, tab = 'floorplans') => {
    setSelectedUnitKey(unitKey || '2br');
    setModalTab(tab || 'floorplans');
    setModalOpen(true);
  };

  return (
    <div className="landing-root">
      <Navbar />
      <main>
        <Hero filterState={filterState} onFilterChange={setFilterState} />
        <Residences
          filterState={filterState}
          onFilterChange={setFilterState}
          onOpenFloorplan={handleOpenFloorplan}
        />
        <Amenities />
        <PersonalAdvisory />
        <CtaEnquiry />
      </main>
      <Footer />
      <FloorplanModal
        isOpen={modalOpen}
        unitKey={selectedUnitKey}
        initialTab={modalTab}
        onClose={() => setModalOpen(false)}
      />
      <FloatingWhatsApp />
    </div>
  );
}
