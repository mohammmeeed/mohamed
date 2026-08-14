import React, { useState } from 'react';
import { MOCK_DATA } from '../services/api';

export const ReservationsPage = () => {
  const [reservations, setReservations] = useState(MOCK_DATA.reservations);
  const [showModal, setShowModal] = useState(false);
  const [newRes, setNewRes] = useState({
    customer_name: '',
    phone: '',
    guests: 2,
    date: new Date().toISOString().split('T')[0],
    time: '20:00',
    table_number: 'T-01',
  });

  const handleAddReservation = (e) => {
    e.preventDefault();
    const created = {
      id: Date.now(),
      ...newRes,
      status: 'confirmed',
    };
    setReservations([created, ...reservations]);
    setShowModal(false);
    setNewRes({ customer_name: '', phone: '', guests: 2, date: new Date().toISOString().split('T')[0], time: '20:00', table_number: 'T-01' });
  };

  return (
    <div className="reservations-page">
      {/* Header */}
      <div className="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
          <h4 className="fw-bold mb-1">Cahier de Réservations</h4>
          <p className="text-muted mb-0" style={{ fontSize: '0.86rem' }}>Planning des tables réservées pour les services du midi et du soir</p>
        </div>
        <button className="btn btn-primary rounded-pill px-4 shadow-sm" onClick={() => setShowModal(true)}>
          <i className="bi bi-calendar-plus me-1"></i> Nouvelle Réservation
        </button>
      </div>

      {/* Reservations Table */}
      <div className="card border-0 shadow-xs rounded-4 p-3 bg-white">
        <div className="table-responsive">
          <table className="table align-middle mb-0">
            <thead className="table-light text-muted small">
              <tr>
                <th>Nom du Client</th>
                <th>Téléphone</th>
                <th>Couverts</th>
                <th>Date & Heure</th>
                <th>Table Attribuée</th>
                <th>Statut</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {reservations.map((res) => (
                <tr key={res.id}>
                  <td className="fw-bold">{res.customer_name}</td>
                  <td><i className="bi bi-telephone text-muted me-1"></i>{res.phone}</td>
                  <td><span className="badge bg-light text-dark border px-2 py-1"><i className="bi bi-people me-1"></i>{res.guests} pers.</span></td>
                  <td>
                    <div className="fw-semibold">{res.time}</div>
                    <small className="text-muted">{res.date}</small>
                  </td>
                  <td><span className="fw-bold text-primary">{res.table_number}</span></td>
                  <td>
                    <span className={`badge rounded-pill ${res.status === 'confirmed' ? 'bg-success' : 'bg-warning text-dark'}`}>
                      {res.status === 'confirmed' ? 'Confirmée' : 'En attente'}
                    </span>
                  </td>
                  <td>
                    <button className="btn btn-sm btn-outline-danger rounded-circle p-1" title="Annuler" onClick={() => {
                      setReservations(reservations.filter(r => r.id !== res.id));
                    }}>
                      <i className="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {/* Add Modal */}
      {showModal && (
        <div className="modal d-block bg-dark bg-opacity-50 backdrop-blur z-3">
          <div className="modal-dialog modal-dialog-centered">
            <div className="modal-content rounded-4 border-0 shadow-2xl">
              <div className="modal-header border-0">
                <h5 className="modal-title fw-bold">Nouvelle Réservation</h5>
                <button className="btn-close" onClick={() => setShowModal(false)}></button>
              </div>

              <form onSubmit={handleAddReservation}>
                <div className="modal-body py-2">
                  <div className="mb-3">
                    <label className="form-label small fw-semibold">Nom du Client</label>
                    <input
                      type="text"
                      className="form-control"
                      placeholder="M. ou Mme Dupuis"
                      value={newRes.customer_name}
                      onChange={(e) => setNewRes({ ...newRes, customer_name: e.target.value })}
                      required
                    />
                  </div>

                  <div className="row g-2 mb-3">
                    <div className="col-6">
                      <label className="form-label small fw-semibold">Téléphone</label>
                      <input
                        type="tel"
                        className="form-control"
                        placeholder="06 12 34 56 78"
                        value={newRes.phone}
                        onChange={(e) => setNewRes({ ...newRes, phone: e.target.value })}
                        required
                      />
                    </div>
                    <div className="col-6">
                      <label className="form-label small fw-semibold">Nombre de personnes</label>
                      <input
                        type="number"
                        min="1"
                        max="20"
                        className="form-control"
                        value={newRes.guests}
                        onChange={(e) => setNewRes({ ...newRes, guests: parseInt(e.target.value) })}
                        required
                      />
                    </div>
                  </div>

                  <div className="row g-2 mb-3">
                    <div className="col-6">
                      <label className="form-label small fw-semibold">Date</label>
                      <input
                        type="date"
                        className="form-control"
                        value={newRes.date}
                        onChange={(e) => setNewRes({ ...newRes, date: e.target.value })}
                        required
                      />
                    </div>
                    <div className="col-6">
                      <label className="form-label small fw-semibold">Heure</label>
                      <input
                        type="time"
                        className="form-control"
                        value={newRes.time}
                        onChange={(e) => setNewRes({ ...newRes, time: e.target.value })}
                        required
                      />
                    </div>
                  </div>

                  <div className="mb-3">
                    <label className="form-label small fw-semibold">Table Attribuée</label>
                    <select
                      className="form-select"
                      value={newRes.table_number}
                      onChange={(e) => setNewRes({ ...newRes, table_number: e.target.value })}
                    >
                      {MOCK_DATA.tables.map(t => (
                        <option key={t.id} value={t.table_number}>{t.table_number} ({t.location} - {t.capacity}p)</option>
                      ))}
                    </select>
                  </div>
                </div>

                <div className="modal-footer border-0">
                  <button type="button" className="btn btn-light rounded-pill px-3" onClick={() => setShowModal(false)}>Annuler</button>
                  <button type="submit" className="btn btn-primary rounded-pill px-4">Valider la Réservation</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
