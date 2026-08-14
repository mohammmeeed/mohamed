import React, { useState } from 'react';

export const SettingsPage = () => {
  const [settings, setSettings] = useState({
    name: 'Restaurant El Bahdja — Spécialités Algériennes',
    address: '14 Rue Larbi Ben M\'hidi, Alger Centre, Algérie',
    phone: '+213 21 63 45 90 / +213 550 12 34 56',
    email: 'contact@elbahdja-resto.dz',
    currency: 'DZD (DA)',
    taxRate: '5.0',
    receiptFooter: 'Saha Ftourkom ! Saha Aïchkom ! Merci de votre visite chez El Bahdja.',
  });

  const [saved, setSaved] = useState(false);

  const handleSubmit = (e) => {
    e.preventDefault();
    setSaved(true);
    setTimeout(() => setSaved(false), 3000);
  };

  return (
    <div className="settings-page" style={{ maxWidth: 800 }}>
      {/* Header */}
      <div className="mb-4">
        <h4 className="fw-bold mb-1 gradient-text-emerald">Paramètres du Restaurant El Bahdja</h4>
        <p className="text-muted mb-0" style={{ fontSize: '0.86rem' }}>Informations de l'établissement, monnaie en Dinar Algérien (DA) et taux de TVA</p>
      </div>

      {saved && (
        <div className="alert alert-success rounded-3 shadow-xs d-flex align-items-center gap-2 mb-4">
          <i className="bi bi-check-circle-fill fs-5"></i>
          <span>Modifications sauvegardées avec succès !</span>
        </div>
      )}

      <form onSubmit={handleSubmit} className="card border-0 shadow-xs rounded-4 p-4 bg-white hover-shadow-md">
        <h6 className="fw-bold mb-3 border-bottom pb-2">Informations Générales</h6>

        <div className="mb-3">
          <label className="form-label small fw-semibold">Nom de l'Établissement</label>
          <input
            type="text"
            className="form-control"
            value={settings.name}
            onChange={(e) => setSettings({ ...settings, name: e.target.value })}
            required
          />
        </div>

        <div className="row g-3 mb-3">
          <div className="col-12 col-md-6">
            <label className="form-label small fw-semibold">Email de Contact</label>
            <input
              type="email"
              className="form-control"
              value={settings.email}
              onChange={(e) => setSettings({ ...settings, email: e.target.value })}
              required
            />
          </div>
          <div className="col-12 col-md-6">
            <label className="form-label small fw-semibold">Téléphone Algérie</label>
            <input
              type="text"
              className="form-control"
              value={settings.phone}
              onChange={(e) => setSettings({ ...settings, phone: e.target.value })}
              required
            />
          </div>
        </div>

        <div className="mb-4">
          <label className="form-label small fw-semibold">Adresse à Alger</label>
          <input
            type="text"
            className="form-control"
            value={settings.address}
            onChange={(e) => setSettings({ ...settings, address: e.target.value })}
            required
          />
        </div>

        <h6 className="fw-bold mb-3 border-bottom pb-2">Fiscalité & Devise Monétaire</h6>

        <div className="row g-3 mb-4">
          <div className="col-12 col-md-6">
            <label className="form-label small fw-semibold">Taux de TVA (%)</label>
            <input
              type="number"
              step="0.1"
              className="form-control"
              value={settings.taxRate}
              onChange={(e) => setSettings({ ...settings, taxRate: e.target.value })}
              required
            />
          </div>
          <div className="col-12 col-md-6">
            <label className="form-label small fw-semibold">Devise principale</label>
            <select
              className="form-select"
              value={settings.currency}
              onChange={(e) => setSettings({ ...settings, currency: e.target.value })}
            >
              <option value="DZD (DA)">Dinar Algérien - DA (DZD)</option>
              <option value="EUR (€)">Euro (€)</option>
              <option value="USD ($)">Dollar US ($)</option>
            </select>
          </div>
        </div>

        <div className="mb-4">
          <label className="form-label small fw-semibold">Message bas de ticket (Impression Ticket DA)</label>
          <textarea
            className="form-control"
            rows="2"
            value={settings.receiptFooter}
            onChange={(e) => setSettings({ ...settings, receiptFooter: e.target.value })}
          ></textarea>
        </div>

        <div className="d-flex justify-content-end">
          <button type="submit" className="btn btn-success rounded-pill px-4 shadow-sm">
            Enregistrer les Modifications
          </button>
        </div>
      </form>
    </div>
  );
};
